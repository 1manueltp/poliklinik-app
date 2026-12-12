<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PasienExport;
use App\Http\Controllers\Controller;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PasienController extends Controller
{
    public function index(): View
    {
        $pasiens = User::where('role', 'pasien')->with('poli')->get();

        return view('admin.pasien.index', compact('pasiens'));
    }

    public function create(): View
    {
        return view('admin.pasien.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_ktp' => 'required|string|max:16|unique:users,no_ktp',
            'no_hp' => 'required|string|max:15',
            'email' => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $lastPasien = User::where('role', 'pasien')->orderBy('id', 'desc')->first();
        $lastId = $lastPasien ? $lastPasien->id + 1 : 1;
        $noRm = date('Ym').'-'.str_pad((string) $lastId, 3, '0', STR_PAD_LEFT);

        User::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_ktp' => $request->no_ktp,
            'no_hp' => $request->no_hp,
            'no_rm' => $noRm,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pasien',
        ]);

        return redirect()->route('pasien.index')
            ->with('success', 'Data Pasien berhasil di Tambah');
    }

    public function edit(User $pasien): View
    {
        return view('admin.pasien.edit', compact('pasien'));
    }

    public function update(Request $request, User $pasien): RedirectResponse
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_ktp' => 'required|string|max:16|unique:users,no_ktp,'.$pasien->id,
            'no_hp' => 'required|string|max:15',
            'email' => 'required|string|email|unique:users,email,'.$pasien->id,
            'password' => 'nullable|string|min:6',
        ]);

        $updateData = [
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_ktp' => $request->no_ktp,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $pasien->update($updateData);

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data Pasien berhasil di Ubah');
    }

    public function destroy(User $pasien): RedirectResponse
    {
        $pasien->delete();

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data Pasien berhasil dihapus');
    }

    public function exportExcel(): BinaryFileResponse
    {
        return Excel::download(new PasienExport, 'data-pasien.xlsx');
    }

    public function exportPdf(): Response
    {
        $pasiens = User::where('role', 'pasien')->orderBy('nama')->get();
        $pdf = Pdf::loadView('admin.exports.pasien-pdf', compact('pasiens'));

        return $pdf->download('data-pasien.pdf');
    }
}
