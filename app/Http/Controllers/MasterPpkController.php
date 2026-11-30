<?php

namespace App\Http\Controllers;

use App\Models\MasterPpk;
use Illuminate\Http\Request;

class MasterPpkController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_if(! auth()->user()?->isAdmin(), 403, 'Halaman ini khusus untuk Administrator.');
    }

    public function index()
    {
        $this->authorizeAdmin();
        $ppks = MasterPpk::latest()->paginate(10);
        return view('admin.master-ppk.index', compact('ppks'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        return view('admin.master-ppk.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();
        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:50',
            'jabatan' => 'required|string|max:255',
        ]);

        MasterPpk::create($request->only(['nama', 'nip', 'jabatan']));

        if ($request->input('redirect_to') === 'pajokka-admin') {
            return redirect()->route('admin.pajokka.index', ['tab' => 'master-ppk'])->with('success', 'Master PPK berhasil ditambahkan.');
        }

        return redirect()->route('admin.master-ppk.index')->with('success', 'Master PPK berhasil ditambahkan.');
    }

    public function edit(MasterPpk $masterPpk)
    {
        $this->authorizeAdmin();
        return view('admin.master-ppk.edit', compact('masterPpk'));
    }

    public function update(Request $request, MasterPpk $masterPpk)
    {
        $this->authorizeAdmin();
        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:50',
            'jabatan' => 'required|string|max:255',
        ]);

        $masterPpk->update($request->only(['nama', 'nip', 'jabatan']));

        if ($request->input('redirect_to') === 'pajokka-admin') {
            return redirect()->route('admin.pajokka.index', ['tab' => 'master-ppk'])->with('success', 'Master PPK berhasil diperbarui.');
        }

        return redirect()->route('admin.master-ppk.index')->with('success', 'Master PPK berhasil diperbarui.');
    }

    public function destroy(Request $request, MasterPpk $masterPpk)
    {
        $this->authorizeAdmin();
        $masterPpk->delete();

        if ($request->input('redirect_to') === 'pajokka-admin') {
            return redirect()->route('admin.pajokka.index', ['tab' => 'master-ppk'])->with('success', 'Master PPK berhasil dihapus.');
        }

        return redirect()->route('admin.master-ppk.index')->with('success', 'Master PPK berhasil dihapus.');
    }
}
