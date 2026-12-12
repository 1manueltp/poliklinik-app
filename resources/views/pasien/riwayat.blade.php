<x-layouts.app title="Riwayat Pendaftaran Poli">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Riwayat Pendaftaran Poli
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Daftar seluruh pendaftaran pemeriksaan poli Anda, diurutkan dari yang terbaru.
            </p>
        </div>

        <a href="{{ route('pasien.daftar') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#2d4499] hover:bg-[#1e2d6b] text-white text-sm font-semibold rounded-xl transition shadow-sm">
            <i class="fas fa-plus text-xs"></i>
            Daftar Poli Baru
        </a>
    </div>

    {{-- Card Table --}}
    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
        <div class="card-body p-0">

            <div class="overflow-x-auto">
                <table class="table w-full">

                    {{-- Table Head --}}
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4">No</th>
                            <th class="px-6 py-4">Poli</th>
                            <th class="px-6 py-4">Dokter</th>
                            <th class="px-6 py-4">Tanggal & Jadwal</th>
                            <th class="px-6 py-4">No. Antrian</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    {{-- Table Body --}}
                    <tbody class="text-sm text-slate-700">
                        @forelse($riwayats as $item)
                        @php
                            $jadwal = $item->jadwalPeriksa;
                            $dokter = $jadwal?->dokter;
                            $poli = $dokter?->poli;
                            $periksa = $item->periksas->first();
                        @endphp
                        <tr class="border-t border-slate-100 hover:bg-slate-50 transition">

                            <td class="px-6 py-4 text-slate-500 font-medium">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $poli->nama_poli ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-700">
                                {{ $dokter->nama ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                @if($jadwal)
                                    <div class="font-medium text-slate-800">
                                        {{ $jadwal->hari }}
                                        ({{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }})
                                    </div>
                                @endif
                                <div class="text-xs text-slate-400 mt-0.5">
                                    Didaftar: {{ $item->created_at?->format('d/m/Y H:i') ?? '-' }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    #{{ $item->no_antrian }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                @if($periksa)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                        <i class="fas fa-check-circle text-emerald-600"></i>
                                        Sudah Diperiksa
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                        <i class="fas fa-hourglass-half text-amber-600"></i>
                                        Belum Diperiksa
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                @if($periksa)
                                    <a href="{{ route('pasien.riwayat.detail', $item->id) }}"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition shadow-sm">
                                        <i class="fas fa-eye text-xs"></i>
                                        Detail
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400 italic">Menunggu pemeriksaan</span>
                                @endif
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-14 text-slate-400">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i class="fas fa-clipboard-list text-3xl"></i>
                                    <span>Belum ada riwayat pendaftaran poli</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</x-layouts.app>
