<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ObatExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ObatController extends Controller
{
    public function index(): View
    {
        $obats = Obat::all();

        return view('admin.obat.index', compact('obats'));
    }

    public function create(): View
    {
        return view('admin.obat.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kemasan' => 'nullable|string|max:35',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        Obat::create([
            'nama_obat' => $request->nama_obat,
            'kemasan' => $request->kemasan,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data Obat berhasil dibuat');
    }

    public function edit(string $id): View
    {
        $obat = Obat::findOrFail($id);

        return view('admin.obat.edit', compact('obat'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kemasan' => 'nullable|string|max:35',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $obat = Obat::findOrFail($id);
        $obat->update([
            'nama_obat' => $request->nama_obat,
            'kemasan' => $request->kemasan,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data Obat berhasil diperbarui');
    }

    public function destroy(string $id): RedirectResponse
    {
        $obat = Obat::findOrFail($id);
        $obat->delete();

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data Obat berhasil dihapus');
    }

    public function exportExcel(): BinaryFileResponse
    {
        return Excel::download(new ObatExport, 'data-obat.xlsx');
    }

    public function exportPdf(): Response
    {
        $obats = Obat::orderBy('nama_obat')->get();
        $pdf = Pdf::loadView('admin.exports.obat-pdf', compact('obats'));

        return $pdf->download('data-obat.pdf');
    }
}
