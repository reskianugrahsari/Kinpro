<?php

namespace App\Http\Requests\Auth;

use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials using email, username, or NIP.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $login = trim((string) $this->input('email'));
        $password = (string) $this->input('password');
        $remember = $this->boolean('remember');

        $authenticated = false;
        foreach ($this->findCandidateUsers($login) as $user) {
            if (Auth::attempt(['id' => $user->id, 'password' => $password], $remember)) {
                $authenticated = true;
                break;
            }
        }

        if (! $authenticated) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Resolve candidate users matching email, username, or pegawai NIP.
     *
     * @return \Illuminate\Support\Collection<int, User>
     */
    protected function findCandidateUsers(string $login)
    {
        if ($login === '') {
            return collect();
        }

        $lowerLogin = Str::lower($login);
        $hasUserUsername = Schema::hasColumn('users', 'username');
        $hasPegawaiUsername = Schema::hasColumn('pegawai', 'username');
        $hasPegawaiEmail = Schema::hasColumn('pegawai', 'email');
        $normalizedNip = preg_replace('/[\s.-]+/', '', $login);

        // 1. Direct match on users table (email, username, name)
        $directUsers = User::query()
            ->where(function ($q) use ($lowerLogin, $hasUserUsername) {
                $q->whereRaw('LOWER(email) = ?', [$lowerLogin])
                    ->orWhereRaw('LOWER(name) = ?', [$lowerLogin]);
                if ($hasUserUsername) {
                    $q->orWhereRaw('LOWER(username) = ?', [$lowerLogin]);
                }
            })
            ->get();

        // 2. Match via pegawai table (NIP, username, email)
        $pegawaiUserIds = Pegawai::query()
            ->whereNotNull('user_id')
            ->where(function ($q) use ($login, $lowerLogin, $normalizedNip, $hasPegawaiUsername, $hasPegawaiEmail) {
                $q->where('nip', $login);
                if ($normalizedNip !== '' && $normalizedNip !== $login) {
                    $q->orWhere('nip', $normalizedNip);
                }
                if ($hasPegawaiUsername) {
                    $q->orWhereRaw('LOWER(username) = ?', [$lowerLogin]);
                }
                if ($hasPegawaiEmail) {
                    $q->orWhereRaw('LOWER(email) = ?', [$lowerLogin]);
                }
            })
            ->pluck('user_id');

        $pegawaiUsers = $pegawaiUserIds->isNotEmpty()
            ? User::whereIn('id', $pegawaiUserIds)->get()
            : collect();

        $candidates = $directUsers->merge($pegawaiUsers)->unique('id');

        // 3. If input has no '@', also match email/username prefix before '@' (e.g., "hasbiahsyam" -> "hasbiahsyam@pu.go.id")
        if ($candidates->isEmpty() && ! str_contains($lowerLogin, '@')) {
            $prefixPattern = $lowerLogin . '@%';
            $prefixUsers = User::whereRaw('LOWER(email) LIKE ?', [$prefixPattern])->get();
            if ($hasPegawaiUsername) {
                $prefixPegIds = Pegawai::whereNotNull('user_id')
                    ->whereRaw('LOWER(username) LIKE ?', [$prefixPattern])
                    ->pluck('user_id');
                if ($prefixPegIds->isNotEmpty()) {
                    $prefixUsers = $prefixUsers->merge(User::whereIn('id', $prefixPegIds)->get());
                }
            }
            $candidates = $candidates->merge($prefixUsers)->unique('id');
        }

        return $candidates->values();
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
