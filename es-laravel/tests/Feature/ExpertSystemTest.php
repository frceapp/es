<?php

namespace Tests\Feature;

use App\Models\Aturan;
use App\Models\Gangguan;
use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Services\CertaintyFactorService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpertSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_seeded_case_1_and_case_2_match_excel_certainty_factor(): void
    {
        $k1 = Konsultasi::query()->where('kode_kasus', 'K01')->with('hasil.gangguan')->firstOrFail();
        $k1P01 = $k1->hasil->firstWhere('gangguan.kode', 'P01');
        $k1P02 = $k1->hasil->firstWhere('gangguan.kode', 'P02');

        $this->assertEqualsWithDelta(0.9807974216, $k1P01->nilai_cf_akhir, 0.000001);
        $this->assertEquals(98.08, $k1P01->persentase);
        $this->assertSame('Risiko Sangat Tinggi', $k1P01->tingkat_risiko);
        $this->assertSame('GANGGUAN DOMINAN (UTAMA)', $k1P01->status_diagnosa);

        $this->assertEqualsWithDelta(0.6858454400, $k1P02->nilai_cf_akhir, 0.000001);
        $this->assertEquals(68.58, $k1P02->persentase);
        $this->assertSame('Risiko Sedang', $k1P02->tingkat_risiko);

        $k2 = Konsultasi::query()->where('kode_kasus', 'K02')->with('hasil.gangguan')->firstOrFail();
        $k2P01 = $k2->hasil->firstWhere('gangguan.kode', 'P01');
        $k2P02 = $k2->hasil->firstWhere('gangguan.kode', 'P02');

        $this->assertEqualsWithDelta(0.6686248000, $k2P01->nilai_cf_akhir, 0.000001);
        $this->assertEquals(66.86, $k2P01->persentase);

        $this->assertEqualsWithDelta(0.9922797229, $k2P02->nilai_cf_akhir, 0.000001);
        $this->assertEquals(99.23, $k2P02->persentase);
        $this->assertSame('GANGGUAN DOMINAN (UTAMA)', $k2P02->status_diagnosa);
    }

    public function test_cf_combine_handles_negative_and_mixed_signs(): void
    {
        $service = app(CertaintyFactorService::class);

        $this->assertEqualsWithDelta(-0.64, $service->combine(-0.4, -0.4), 0.0001);
        $this->assertEqualsWithDelta(0.50, $service->combine(0.7, -0.4), 0.0001);
    }

    public function test_diagnosa_create_update_and_delete_crud_flow(): void
    {
        $gejalaIds = Gejala::query()->pluck('id', 'kode');
        $jawaban = [];
        foreach ($gejalaIds as $kode => $id) {
            $jawaban[$id] = $kode === 'G01' ? '1.00' : '0.00';
        }

        $response = $this->post(route('diagnosa.store'), [
            'nama_pekerja' => 'Andi Wijaya',
            'peran_pekerjaan' => 'QA Engineer',
            'durasi_wfh_jam' => 8.5,
            'catatan_keluhan' => 'Uji diagnosa',
            'jawaban' => $jawaban,
        ]);

        $created = Konsultasi::query()->where('nama_pekerja', 'Andi Wijaya')->firstOrFail();
        $response->assertRedirect(route('konsultasi.show', $created));
        $this->assertEquals(80.00, $created->persentase_dominan);

        $this->get(route('konsultasi.show', $created))
            ->assertOk()
            ->assertSee('Andi Wijaya')
            ->assertSee('80.00%');

        $jawaban[$gejalaIds['G07']] = '1.00';
        $jawaban[$gejalaIds['G08']] = '1.00';
        $jawaban[$gejalaIds['G01']] = '0.00';

        $this->put(route('konsultasi.update', $created), [
            'nama_pekerja' => 'Andi Wijaya Updated',
            'peran_pekerjaan' => 'Lead QA',
            'durasi_wfh_jam' => 9,
            'catatan_keluhan' => 'Diubah ke LBP',
            'jawaban' => $jawaban,
        ])->assertRedirect(route('konsultasi.show', $created));

        $created->refresh();
        $this->assertSame('Andi Wijaya Updated', $created->nama_pekerja);
        $this->assertSame('P02', $created->gangguanDominan->kode);

        $this->delete(route('konsultasi.destroy', $created))
            ->assertRedirect(route('konsultasi.index'));
        $this->assertDatabaseMissing('konsultasi', ['id' => $created->id]);
    }

    public function test_master_data_crud_gangguan_gejala_and_aturan(): void
    {
        // Gangguan CRUD
        $this->post(route('gangguan.store'), [
            'kode' => 'p03',
            'nama' => 'Cervical Syndrome',
            'deskripsi_klinis' => 'Nyeri leher akibat posisi monitor rendah.',
            'saran_penanganan' => 'Naikkan layar sejajar mata.',
            'aktif' => '1',
        ])->assertRedirect(route('gangguan.index'));

        $p03 = Gangguan::query()->where('kode', 'P03')->firstOrFail();
        $this->put(route('gangguan.update', $p03), [
            'kode' => 'P03',
            'nama' => 'Cervical Syndrome (Leher)',
            'deskripsi_klinis' => 'Nyeri leher akibat layar rendah.',
            'saran_penanganan' => 'Gunakan stand laptop.',
            'aktif' => '1',
        ])->assertRedirect(route('gangguan.index'));
        $this->assertSame('Cervical Syndrome (Leher)', $p03->fresh()->nama);

        // Gejala CRUD
        $this->post(route('gejala.store'), [
            'kode' => 'g15',
            'deskripsi' => 'Nyeri otot leher bagian belakang',
            'kategori' => 'Faktor Risiko Bersama',
            'urutan' => 15,
            'aktif' => '1',
        ])->assertRedirect(route('gejala.index'));
        $g15 = Gejala::query()->where('kode', 'G15')->firstOrFail();

        $this->put(route('gejala.update', $g15), [
            'kode' => 'G15',
            'deskripsi' => 'Nyeri otot leher dan bahu atas',
            'kategori' => 'Faktor Risiko Bersama',
            'urutan' => 15,
            'aktif' => '1',
        ])->assertRedirect(route('gejala.index'));

        // Aturan CRUD
        $this->post(route('aturan.store'), [
            'kode' => 'r17',
            'gangguan_id' => $p03->id,
            'gejala_id' => $g15->id,
            'urutan' => 1,
            'bobot_mb' => 0.85,
            'bobot_md' => 0.10,
            'aktif' => '1',
        ])->assertRedirect(route('aturan.index'));

        $r17 = Aturan::query()->where('kode', 'R17')->firstOrFail();
        $this->assertEqualsWithDelta(0.75, $r17->nilai_cf_pakar, 0.0001);

        $this->post(route('aturan.recalculate'))->assertRedirect(route('aturan.index'));

        $this->delete(route('aturan.destroy', $r17))->assertRedirect(route('aturan.index'));
        $this->delete(route('gejala.destroy', $g15))->assertRedirect(route('gejala.index'));
        $this->delete(route('gangguan.destroy', $p03))->assertRedirect(route('gangguan.index'));
    }

    public function test_public_pages_render_cleanly_without_db_migration_mentions(): void
    {
        $routes = [
            route('diagnosa.index'),
            route('konsultasi.index'),
            route('gangguan.index'),
            route('gejala.index'),
            route('aturan.index'),
            route('panduan.index'),
        ];

        foreach ($routes as $url) {
            $res = $this->get($url);
            $res->assertOk();
            $body = mb_strtolower($res->getContent());
            $this->assertStringNotContainsString('postgres', $body);
            $this->assertStringNotContainsString('oracle', $body);
        }
    }
}
