<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    protected $table = 'unit_kerja';
    protected $guarded = [];

    public function getNamaAttribute(): string
    {
        return (string) ($this->attributes['nama_unit'] ?? ($this->attributes['nama'] ?? ''));
    }

    public function getNamaUnitAttribute(): string
    {
        return $this->nama;
    }

    public function getSingkatanAttribute(): string
    {
        return (string) ($this->attributes['singkatan'] ?? $this->nama);
    }

    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'unit_kerja_id');
    }

    /**
     * Return unit kerja options ordered consistently: Pimpinan, Tata Usaha, Penyelenggara.
     */
    public static function filterOptions(): Collection
    {
        $priority = [
            'pimpinan' => 1,
            'tata usaha' => 2,
            'penyelenggara' => 3,
        ];

        return static::all()
            ->sortBy(function (self $unit) use ($priority) {
                $key = mb_strtolower(trim($unit->nama));
                return sprintf('%d-%05d', $priority[$key] ?? 9, $unit->id);
            })
            ->values();
    }
}
