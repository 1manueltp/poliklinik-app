<?php

namespace Tests\Feature;

use App\Exports\ObatExport;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CapstoneFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_pasien_can_view_riwayat_pendaftaran_sorted_newest_and_detail_when_examined(): void
    {
        $poli = Poli::create([
            'nama_poli' => 'Poli Umum',
            'keterangan' => 'Pelayanan umum',
        ]);

        $dokter = User::factory()->create([
            'nama' => 'Dr. Andi Wijaya',
            'role' => 'dokter',
            'id_poli' => $poli->id,
        ]);

        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '11:00:00',
        ]);

        $pasien = User::factory()->create([
            'nama' => 'Budi Santoso',
            'role' => 'pasien',
            'no_rm' => '202612-001',
        ]);

        $otherPasien = User::factory()->create([
            'nama' => 'Siti Aminah',
            'role' => 'pasien',
            'no_rm' => '202612-002',
        ]);

        $obat1 = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kemasan' => 'Strip',
            'harga' => 12000,
            'stok' => 50,
        ]);

        $obat2 = Obat::create([
            'nama_obat' => 'Amoxicillin',
            'kemasan' => 'Kapsul',
            'harga' => 25000,
            'stok' => 30,
        ]);

        $olderDaftar = DaftarPoli::create([
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Demam tinggi',
            'no_antrian' => 1,
        ]);
        $olderDaftar->forceFill(['created_at' => now()->subDays(2)])->save();

        $periksa = Periksa::create([
            'id_daftar_poli' => $olderDaftar->id,
            'tgl_periksa' => now()->subDay(),
            'catatan' => 'Istirahat cukup dan minum obat teratur',
            'biaya_periksa' => 1037000,
        ]);

        DetailPeriksa::create(['id_periksa' => $periksa->id, 'id_obat' => $obat1->id]);
        DetailPeriksa::create(['id_periksa' => $periksa->id, 'id_obat' => $obat2->id]);

        $newerDaftar = DaftarPoli::create([
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Batuk ringan',
            'no_antrian' => 2,
        ]);
        $newerDaftar->forceFill(['created_at' => now()])->save();

        $response = $this->actingAs($pasien)->get(route('pasien.riwayat'));

        $response->assertStatus(200)
            ->assertSee('Poli Umum')
            ->assertSee('Dr. Andi Wijaya')
            ->assertSee('Senin')
            ->assertSee('Sudah Diperiksa')
            ->assertSee('Belum Diperiksa')
            ->assertSee(route('pasien.riwayat.detail', $olderDaftar->id))
            ->assertDontSee(route('pasien.riwayat.detail', $newerDaftar->id))
            ->assertSeeInOrder(['#2', '#1']);

        $detailResponse = $this->actingAs($pasien)->get(route('pasien.riwayat.detail', $olderDaftar->id));
        $detailResponse->assertStatus(200)
            ->assertSee('Istirahat cukup dan minum obat teratur')
            ->assertSee('Paracetamol')
            ->assertSee('Amoxicillin')
            ->assertSee('Rp 1.037.000');

        $unexaminedDetail = $this->actingAs($pasien)->get(route('pasien.riwayat.detail', $newerDaftar->id));
        $unexaminedDetail->assertRedirect(route('pasien.riwayat'))
            ->assertSessionHas('error');

        $this->actingAs($otherPasien)
            ->get(route('pasien.riwayat.detail', $olderDaftar->id))
            ->assertStatus(404);
    }

    public function test_admin_can_manage_obat_stok_and_export_excel_and_pdf(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $poli = Poli::create(['nama_poli' => 'Poli Gigi', 'keterangan' => 'Gigi']);
        User::factory()->create([
            'nama' => 'Dr. Clara',
            'role' => 'dokter',
            'id_poli' => $poli->id,
        ]);
        User::factory()->create([
            'nama' => 'Pasien Demo',
            'role' => 'pasien',
            'no_rm' => '202612-010',
        ]);

        $storeResponse = $this->actingAs($admin)->post(route('obat.store'), [
            'nama_obat' => 'Vitamin C',
            'kemasan' => 'Botol',
            'harga' => 45000,
            'stok' => 25,
        ]);
        $storeResponse->assertRedirect(route('obat.index'));

        $obat = Obat::where('nama_obat', 'Vitamin C')->firstOrFail();
        $this->assertSame(25, $obat->stok);

        $this->actingAs($admin)->put(route('obat.update', $obat->id), [
            'nama_obat' => 'Vitamin C 500mg',
            'kemasan' => 'Botol',
            'harga' => 50000,
            'stok' => 40,
        ])->assertRedirect(route('obat.index'));

        $this->assertDatabaseHas('obat', [
            'id' => $obat->id,
            'nama_obat' => 'Vitamin C 500mg',
            'harga' => 50000,
            'stok' => 40,
        ]);

        $obatExport = new ObatExport;
        $this->assertSame(['No', 'Nama Obat', 'Kemasan', 'Stok', 'Harga'], $obatExport->headings());
        $mappedRow = $obatExport->map($obat->fresh());
        $this->assertSame(40, $mappedRow[3]);
        $this->assertSame('Rp 50.000', $mappedRow[4]);

        foreach (['dokter.export.excel', 'pasien.export.excel', 'obat.export.excel'] as $routeName) {
            $excelResponse = $this->actingAs($admin)->get(route($routeName));
            $excelResponse->assertStatus(200);
            $this->assertStringContainsString('.xlsx', (string) $excelResponse->headers->get('content-disposition'));
        }

        foreach (['dokter.export.pdf', 'pasien.export.pdf', 'obat.export.pdf'] as $routeName) {
            $pdfResponse = $this->actingAs($admin)->get(route($routeName));
            $pdfResponse->assertStatus(200);
            $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
            $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());
        }

        $pasien = User::factory()->create(['role' => 'pasien']);
        $this->actingAs($pasien)->get(route('obat.export.excel'))->assertStatus(403);
        $this->actingAs($pasien)->get(route('obat.export.pdf'))->assertStatus(403);
    }

    public function test_all_roles_can_access_profile_and_change_password_with_validation(): void
    {
        foreach (['admin', 'dokter', 'pasien'] as $role) {
            $user = User::factory()->create([
                'role' => $role,
                'password' => Hash::make('oldpassword'),
            ]);

            $this->actingAs($user)
                ->get(route('profile.edit'))
                ->assertStatus(200)
                ->assertSee('Ganti Password');

            $this->actingAs($user)
                ->put(route('profile.password.update'), [
                    'current_password' => 'wrongpassword',
                    'password' => '123',
                    'password_confirmation' => '456',
                ])
                ->assertSessionHasErrors(['current_password', 'password', 'password_confirmation']);

            $this->assertTrue(Hash::check('oldpassword', $user->fresh()->password));

            $this->actingAs($user)
                ->put(route('profile.password.update'), [
                    'current_password' => 'oldpassword',
                    'password' => 'newsecret123',
                    'password_confirmation' => 'newsecret123',
                ])
                ->assertRedirect(route('profile.edit'))
                ->assertSessionHas('success');

            $this->assertTrue(Hash::check('newsecret123', $user->fresh()->password));
        }
    }
}
