<?php

namespace Tests\Feature;

use App\Models\Instansi;
use App\Models\Kegiatan;
use App\Models\KategoriKegiatan;
use App\Models\Kehadiran;
use App\Models\LogAktivitas;
use App\Models\Peserta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

/**
 * Skenario uji fungsional TC-01 s.d. TC-14 (Tabel 3.6 laporan magang).
 * TC-15 (tampilan ponsel) diuji manual pada peramban.
 */
class PengujianSihadirTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $pegawai;
    private User $pimpinan;
    private KategoriKegiatan $kategori;
    private Instansi $instansi;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-10 09:00:00');
        Storage::fake('public');

        $this->admin = User::create(['nama_lengkap' => 'Admin', 'username' => 'admin', 'password' => 'admin123', 'role' => 'admin', 'status_aktif' => true]);
        $this->pegawai = User::create(['nama_lengkap' => 'Pegawai', 'username' => 'pegawai', 'password' => 'pegawai123', 'role' => 'operator', 'status_aktif' => true]);
        $this->pimpinan = User::create(['nama_lengkap' => 'Pimpinan', 'username' => 'pimpinan', 'password' => 'pimpinan123', 'role' => 'pimpinan', 'status_aktif' => true]);
        $this->kategori = KategoriKegiatan::create(['nama_kategori' => 'Rapat']);
        $this->instansi = Instansi::create(['nama_instansi' => 'Diskominfo']);
    }

    private function kegiatan(array $o = []): Kegiatan
    {
        return Kegiatan::create($o + [
            'id_user' => $this->pegawai->id_user, 'id_kategori' => $this->kategori->id_kategori,
            'nama_kegiatan' => 'Rapat Koordinasi', 'tanggal' => '2026-11-10', 'jam_mulai' => '08:30', 'jam_selesai' => '11:00',
            'lokasi' => 'Aula', 'kode_unik' => Kegiatan::buatKodeUnik(), 'status' => 'aktif', 'tanda_tangan_wajib' => true,
        ]);
    }

    private function ttd(): string
    {
        // Gambar coretan acak 200x80 agar ukurannya melewati batas minimal tanda tangan.
        $im = imagecreatetruecolor(200, 80);
        imagefill($im, 0, 0, imagecolorallocate($im, 255, 255, 255));
        $hitam = imagecolorallocate($im, 0, 0, 0);
        mt_srand(7);
        for ($i = 0; $i < 25; $i++) {
            imageline($im, mt_rand(0, 200), mt_rand(0, 80), mt_rand(0, 200), mt_rand(0, 80), $hitam);
        }
        ob_start();
        imagepng($im);

        return 'data:image/png;base64,'.base64_encode(ob_get_clean());
    }

    private function dataHadir(array $o = []): array
    {
        return $o + ['nama' => 'Budi Santoso', 'instansi' => 'Diskominfo', 'jabatan' => 'Staf', 'tanda_tangan' => $this->ttd()];
    }

    public function test_login_benar_berhasil_untuk_tiga_peran(): void
    {
        foreach ([['admin', 'admin123'], ['pegawai', 'pegawai123'], ['pimpinan', 'pimpinan123']] as [$u, $p]) {
            $this->post('/login', ['username' => $u, 'password' => $p])->assertRedirect('/dashboard');
            $this->assertAuthenticated();
            $this->post('/logout');
        }
    }

    public function test_tc01_login_kata_sandi_salah(): void
    {
        $this->post('/login', ['username' => 'admin', 'password' => 'salah'])->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_tc02_pegawai_membuka_halaman_pengguna_lewat_alamat_langsung(): void
    {
        $this->actingAs($this->pegawai)->get('/pengguna')->assertForbidden();
        $this->actingAs($this->pimpinan)->get('/pengguna')->assertForbidden();
        $this->actingAs($this->admin)->get('/pengguna')->assertOk();
    }

    public function test_tc03_kegiatan_nama_kosong_ditolak(): void
    {
        $this->actingAs($this->pegawai)->post('/kegiatan', [
            'nama_kegiatan' => '', 'id_kategori' => $this->kategori->id_kategori, 'tanggal' => '2026-11-10',
            'jam_mulai' => '08:00', 'jam_selesai' => '10:00', 'lokasi' => 'Aula',
        ])->assertSessionHasErrors('nama_kegiatan');
        $this->assertSame(0, Kegiatan::count());
    }

    public function test_tc04_jam_selesai_lebih_awal_ditolak(): void
    {
        $this->actingAs($this->pegawai)->post('/kegiatan', [
            'nama_kegiatan' => 'Uji', 'id_kategori' => $this->kategori->id_kategori, 'tanggal' => '2026-11-10',
            'jam_mulai' => '10:00', 'jam_selesai' => '08:00', 'lokasi' => 'Aula',
        ])->assertSessionHasErrors('jam_selesai');
    }

    public function test_tc05_kegiatan_lengkap_tersimpan_dengan_kode_unik_dan_qr(): void
    {
        $this->actingAs($this->pegawai)->post('/kegiatan', [
            'nama_kegiatan' => 'Apel Pagi', 'id_kategori' => $this->kategori->id_kategori, 'tanggal' => '2026-11-10',
            'jam_mulai' => '07:30', 'jam_selesai' => '08:00', 'lokasi' => 'Halaman Kantor', 'tanda_tangan_wajib' => 1,
        ])->assertRedirect();
        $k = Kegiatan::firstOrFail();
        $this->assertSame('draft', $k->status);
        $this->assertSame(10, strlen($k->kode_unik));
        $this->actingAs($this->pegawai)->get(route('kegiatan.qr', $k))->assertOk();
    }

    public function test_tc06_presensi_dalam_rentang_waktu_tersimpan(): void
    {
        $k = $this->kegiatan();
        $this->post('/hadir/'.$k->kode_unik, $this->dataHadir())
            ->assertRedirect(route('presensi.berhasil', $k->kode_unik));
        $this->assertSame(1, Kehadiran::where('id_kegiatan', $k->id_kegiatan)->count());
        $this->get(route('presensi.berhasil', $k->kode_unik))->assertOk();
    }

    public function test_tc07_presensi_sebelum_mulai_atau_setelah_selesai_ditolak(): void
    {
        $k = $this->kegiatan();
        Carbon::setTestNow('2026-11-10 07:00:00');
        $this->get('/hadir/'.$k->kode_unik)->assertSee('Presensi hanya dapat diisi');
        $this->post('/hadir/'.$k->kode_unik, $this->dataHadir());
        $this->assertSame(0, Kehadiran::count());

        Carbon::setTestNow('2026-11-10 12:00:00');
        $this->get('/hadir/'.$k->kode_unik)->assertSee('sudah selesai');
        $this->post('/hadir/'.$k->kode_unik, $this->dataHadir());
        $this->assertSame(0, Kehadiran::count());
    }

    public function test_tc08_kode_tidak_dikenal(): void
    {
        $this->get('/hadir/KODEXXXXXX')->assertNotFound();
    }

    public function test_tc09_peserta_yang_sama_dua_kali_ditolak(): void
    {
        config(['sihadir.batasi_perangkat' => false]);
        $k = $this->kegiatan();
        $this->post('/hadir/'.$k->kode_unik, $this->dataHadir())->assertRedirect();
        $this->post('/hadir/'.$k->kode_unik, $this->dataHadir())->assertSessionHasErrors('nama');
        $this->assertSame(1, Kehadiran::count());
    }

    public function test_tc09b_satu_perangkat_dibatasi_dengan_cookie(): void
    {
        config(['sihadir.batasi_perangkat' => true]);
        $k = $this->kegiatan();
        $cookie = 'hadir_'.$k->kode_unik;
        $this->post('/hadir/'.$k->kode_unik, $this->dataHadir())->assertCookie($cookie);
        $this->withCookie($cookie, '1')
            ->post('/hadir/'.$k->kode_unik, $this->dataHadir(['nama' => 'Orang Lain']))
            ->assertSessionHasErrors('nama');
        $this->assertSame(1, Kehadiran::count());
    }

    public function test_tc10_nama_atau_instansi_kosong_ditolak(): void
    {
        $k = $this->kegiatan();
        $this->post('/hadir/'.$k->kode_unik, $this->dataHadir(['nama' => '', 'instansi' => '']))
            ->assertSessionHasErrors(['nama', 'instansi']);
        $this->assertSame(0, Kehadiran::count());
    }

    public function test_tc11_tambah_manual_lalu_batalkan_tercatat_di_log(): void
    {
        $k = $this->kegiatan();
        $this->actingAs($this->pegawai)->post(route('kehadiran.manual', $k), ['nama' => 'Tamu', 'instansi' => 'Umum', 'jabatan' => 'Tamu'])->assertRedirect();
        $h = Kehadiran::firstOrFail();
        $this->assertSame('tercatat', $h->status);
        $this->actingAs($this->pegawai)->post(route('kehadiran.batal', $h))->assertRedirect();
        $this->assertSame('dibatalkan', $h->fresh()->status);
        $this->assertGreaterThanOrEqual(2, LogAktivitas::count());
    }

    public function test_tc12_impor_pegawai_excel_dengan_baris_salah(): void
    {
        $s = new Spreadsheet();
        $l = $s->getActiveSheet();
        $l->fromArray([
            ['NIP/NIK', 'Nama', 'Jabatan', 'Instansi', 'No HP', 'Email'],
            ['198001', 'Ani', 'Staf', 'Diskominfo', '0812', 'ani@mail.test'],
            ['198002', '', 'Staf', 'Diskominfo', '', ''],
        ]);
        $path = tempnam(sys_get_temp_dir(), 'imp').'.xlsx';
        (new Xlsx($s))->save($path);
        $berkas = new UploadedFile($path, 'peserta.xlsx', null, null, true);

        $r = $this->actingAs($this->pegawai)->post(route('peserta.impor.proses'), ['berkas' => $berkas]);
        $r->assertRedirect();
        $this->assertSame(1, Peserta::count());
        $this->assertStringContainsString('Baris 3', json_encode(session()->all()));
    }

    public function test_tc13_laporan_kegiatan_pdf_dan_excel(): void
    {
        $k = $this->kegiatan();
        $this->post('/hadir/'.$k->kode_unik, $this->dataHadir());
        $this->actingAs($this->admin)->get(route('laporan.kegiatan', $k))->assertOk();
        $pdf = $this->actingAs($this->admin)->get(route('laporan.kegiatan', [$k, 'format' => 'pdf']));
        $pdf->assertOk();
        $this->assertStringContainsString('application/pdf', $pdf->headers->get('Content-Type'));
        $x = $this->actingAs($this->admin)->get(route('laporan.kegiatan', [$k, 'format' => 'xlsx']));
        $x->assertOk();
        $this->assertStringContainsString('spreadsheetml', $x->headers->get('Content-Type'));
    }

    public function test_tc14_dashboard_setelah_beberapa_presensi(): void
    {
        $k = $this->kegiatan();
        config(['sihadir.batasi_perangkat' => false]);
        foreach (['A', 'B', 'C'] as $n) {
            $this->post('/hadir/'.$k->kode_unik, $this->dataHadir(['nama' => 'Peserta '.$n]));
        }
        $this->assertSame(3, Kehadiran::where('status', 'tercatat')->count());
        $this->actingAs($this->admin)->get('/dashboard')->assertOk();
        $this->actingAs($this->pimpinan)->get('/dashboard')->assertOk();
    }

    public function test_pegawai_hanya_dapat_mengubah_kegiatan_miliknya_dan_pimpinan_hanya_membaca(): void
    {
        $lain = User::create(['nama_lengkap' => 'Pegawai 2', 'username' => 'pegawai2', 'password' => 'x12345678', 'role' => 'operator', 'status_aktif' => true]);
        $k = $this->kegiatan(['id_user' => $lain->id_user]);
        $this->actingAs($this->pegawai)->get(route('kegiatan.edit', $k))->assertForbidden();
        $this->actingAs($this->pimpinan)->get(route('kegiatan.create'))->assertForbidden();
        $this->actingAs($this->pimpinan)->get(route('laporan.index'))->assertOk();
    }

    public function test_kegiatan_yang_sudah_punya_kehadiran_dibatalkan_bukan_dihapus(): void
    {
        $k = $this->kegiatan();
        $this->post('/hadir/'.$k->kode_unik, $this->dataHadir());
        $this->actingAs($this->pegawai)->delete(route('kegiatan.destroy', $k));
        $this->assertSame('dibatalkan', $k->fresh()->status);
    }
}
