<?php

namespace Tests\Feature;

use App\Models\Food;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FoodCrudTest extends TestCase
{
    use RefreshDatabase;

    /**
     * PENGAMAN: RefreshDatabase menjalankan migrate:fresh (menghapus SEMUA tabel).
     * Hook ini dipanggil sebelum itu, jadi test berhenti jika koneksi aktif
     * bukan SQLite in-memory dan database asli (mis. MySQL cinema7b) tidak tersentuh.
     */
    protected function beforeRefreshingDatabase(): void
    {
        $koneksi = config('database.default');
        $driver  = config("database.connections.{$koneksi}.driver");
        $nama    = config("database.connections.{$koneksi}.database");

        if ($driver !== 'sqlite' || $nama !== ':memory:') {
            $this->fail(
                "Test dihentikan: koneksi '{$koneksi}' ({$driver}, database '{$nama}') akan dikosongkan oleh migrate:fresh. " .
                'Aktifkan DB_CONNECTION=sqlite dan DB_DATABASE=:memory: di phpunit.xml.'
            );
        }
    }

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function dataValid(array $override = []): array
    {
        return array_merge([
            'nama'     => 'Caramel Popcorn',
            'kategori' => 'popcorn',
            'harga'    => '25000',
            'stok'     => 10,
            'gambar'   => UploadedFile::fake()->image('popcorn.jpg', 300, 300),
        ], $override);
    }

    private function buatFood(array $override = []): Food
    {
        Storage::disk('public')->put('foodimage/lama.jpg', 'isi-gambar-lama');

        return Food::create(array_merge([
            'gambar'   => 'lama.jpg',
            'nama'     => 'Croissant',
            'kategori' => 'bakery',
            'harga'    => 18500,
            'stok'     => 3,
        ], $override));
    }

    public function test_model_memakai_tabel_food(): void
    {
        $this->assertSame('food', (new Food)->getTable());
    }

    public function test_index_menampilkan_daftar_food(): void
    {
        $this->buatFood();

        $this->get(route('admin-food.index'))
            ->assertOk()
            ->assertSee('Croissant')
            ->assertSee('Rp 18.500')
            ->assertSee('Bakery');
    }

    public function test_sidebar_memiliki_menu_food(): void
    {
        $this->get(route('admin-food.index'))
            ->assertOk()
            ->assertSee(route('admin-food.index'), false);
    }

    public function test_halaman_create_tampil(): void
    {
        $this->get(route('admin-food.create'))
            ->assertOk()
            ->assertSee('Tambah Food')
            ->assertSee('Popcorn')->assertSee('Bakery')->assertSee('Drink');
    }

    public function test_store_menyimpan_data_dan_file_gambar(): void
    {
        $response = $this->post(route('admin-food.store'), $this->dataValid());

        $response->assertRedirect(route('admin-food.index'))
                 ->assertSessionHas('success');

        $food = Food::firstOrFail();
        $this->assertSame('Caramel Popcorn', $food->nama);
        $this->assertSame('popcorn', $food->kategori);
        $this->assertSame('25000.00', $food->harga);
        $this->assertSame(10, $food->stok);
        Storage::disk('public')->assertExists('foodimage/' . $food->gambar);
    }

    public function test_store_validasi_gagal_jika_data_kosong(): void
    {
        $this->post(route('admin-food.store'), [])
            ->assertSessionHasErrors(['nama', 'kategori', 'harga', 'stok', 'gambar']);

        $this->assertDatabaseCount('food', 0);
    }

    #[DataProvider('dataTidakValid')]
    public function test_store_menolak_data_tidak_valid(string $field, mixed $nilai): void
    {
        $this->post(route('admin-food.store'), $this->dataValid([$field => $nilai]))
            ->assertSessionHasErrors($field);

        $this->assertDatabaseCount('food', 0);
    }

    public static function dataTidakValid(): array
    {
        return [
            'nama lebih dari 100 karakter' => ['nama', str_repeat('a', 101)],
            'kategori di luar enum'        => ['kategori', 'snack'],
            'harga negatif'                => ['harga', '-1'],
            'harga bukan angka'            => ['harga', 'gratis'],
            'harga 3 angka desimal'        => ['harga', '10.505'],
            'harga melebihi decimal(10,2)' => ['harga', '100000000'],
            'stok negatif'                 => ['stok', -5],
            'stok desimal'                 => ['stok', '2.5'],
        ];
    }

    public function test_store_menolak_file_bukan_gambar_dan_terlalu_besar(): void
    {
        $this->post(route('admin-food.store'), $this->dataValid([
            'gambar' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors('gambar');

        $this->post(route('admin-food.store'), $this->dataValid([
            'gambar' => UploadedFile::fake()->image('besar.jpg')->size(3000),
        ]))->assertSessionHasErrors('gambar');

        $this->assertDatabaseCount('food', 0);
    }

    public function test_stok_default_nol_di_database(): void
    {
        $id = \DB::table('food')->insertGetId([
            'gambar' => 'x.jpg', 'nama' => 'Cola', 'kategori' => 'drink', 'harga' => 8000,
        ]);

        $this->assertSame(0, (int) \DB::table('food')->where('id', $id)->value('stok'));
    }

    public function test_show_menampilkan_detail(): void
    {
        $food = $this->buatFood(['nama' => 'Es Teh', 'kategori' => 'drink', 'stok' => 0]);

        $this->get(route('admin-food.show', $food->id))
            ->assertOk()
            ->assertSee('Es Teh')
            ->assertSee('Habis')
            ->assertSee('Drink');
    }

    public function test_edit_menampilkan_form_terisi(): void
    {
        $food = $this->buatFood();

        $this->get(route('admin-food.edit', $food->id))
            ->assertOk()
            ->assertSee('value="Croissant"', false)
            ->assertSee('value="bakery" selected', false);
    }

    public function test_update_tanpa_gambar_baru_mempertahankan_gambar_lama(): void
    {
        $food = $this->buatFood();

        $this->put(route('admin-food.update', $food->id), [
            'nama' => 'Croissant Coklat', 'kategori' => 'bakery', 'harga' => '21000', 'stok' => 7,
        ])->assertRedirect(route('admin-food.index'))->assertSessionHas('success');

        $food->refresh();
        $this->assertSame('Croissant Coklat', $food->nama);
        $this->assertSame('21000.00', $food->harga);
        $this->assertSame(7, $food->stok);
        $this->assertSame('lama.jpg', $food->gambar);
        Storage::disk('public')->assertExists('foodimage/lama.jpg');
    }

    public function test_update_dengan_gambar_baru_mengganti_dan_menghapus_gambar_lama(): void
    {
        $food = $this->buatFood();

        $this->put(route('admin-food.update', $food->id), [
            'nama' => 'Croissant', 'kategori' => 'bakery', 'harga' => '18500', 'stok' => 3,
            'gambar' => UploadedFile::fake()->image('baru.png'),
        ])->assertRedirect(route('admin-food.index'));

        $food->refresh();
        $this->assertNotSame('lama.jpg', $food->gambar);
        Storage::disk('public')->assertExists('foodimage/' . $food->gambar);
        Storage::disk('public')->assertMissing('foodimage/lama.jpg');
    }

    public function test_update_validasi_gagal_tidak_mengubah_data(): void
    {
        $food = $this->buatFood();

        $this->put(route('admin-food.update', $food->id), [
            'nama' => '', 'kategori' => 'salah', 'harga' => 'abc', 'stok' => -1,
        ])->assertSessionHasErrors(['nama', 'kategori', 'harga', 'stok']);

        $this->assertSame('Croissant', $food->fresh()->nama);
    }

    public function test_destroy_menghapus_data_dan_file_gambar(): void
    {
        $food = $this->buatFood();

        $this->delete(route('admin-food.destroy', $food->id))
            ->assertRedirect(route('admin-food.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('food', ['id' => $food->id]);
        Storage::disk('public')->assertMissing('foodimage/lama.jpg');
    }

    public function test_id_tidak_ditemukan_menghasilkan_404(): void
    {
        $this->get(route('admin-food.show', 999))->assertNotFound();
        $this->get(route('admin-food.edit', 999))->assertNotFound();
        $this->delete(route('admin-food.destroy', 999))->assertNotFound();
    }

    public function test_format_harga_rupiah(): void
    {
        $this->assertSame('Rp 15.000', (new Food(['harga' => 15000]))->harga_rupiah);
        $this->assertSame('Rp 12.500,50', (new Food(['harga' => 12500.50]))->harga_rupiah);
        $this->assertSame('Rp 0', (new Food(['harga' => 0]))->harga_rupiah);
    }
}
