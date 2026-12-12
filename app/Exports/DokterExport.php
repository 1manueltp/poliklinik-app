<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DokterExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    private int $rowNumber = 0;

    public function collection(): Enumerable
    {
        return User::where('role', 'dokter')
            ->with('poli')
            ->orderBy('nama')
            ->get();
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'No',
            'Nama Dokter',
            'Email',
            'No. KTP',
            'No. HP',
            'Alamat',
            'Poli',
        ];
    }

    /**
     * @param  User  $row
     * @return array<int, mixed>
     */
    public function map(mixed $row): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $row->nama,
            $row->email,
            $row->no_ktp ? (string) $row->no_ktp : '-',
            $row->no_hp ? (string) $row->no_hp : '-',
            $row->alamat ?? '-',
            $row->poli->nama_poli ?? 'Belum Dipilih',
        ];
    }

    /**
     * @return array<int|string, array<string, mixed>>
     */
    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
