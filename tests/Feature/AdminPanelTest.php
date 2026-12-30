<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Ekspedisi;
use App\Models\Invoice;
use App\Models\Jabatan;
use App\Models\Kategori;
use App\Models\Pegawai;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create([
            'username' => 'tester',
            'role' => 'super_admin',
            'permissions' => ['dashboard', 'produks', 'kategoris', 'ekspedisis', 'jabatans', 'pegawais', 'customers', 'invoices', 'penggunas'],
        ]));
    }

    public function test_admin_spa_shell_can_be_rendered(): void
    {
        $this->get('/admin')
            ->assertOk()
            ->assertSee('admin-root');

        $this->get('/admin/produks')->assertOk();
        $this->get('/admin/kategoris')->assertOk();
        $this->get('/admin/customers')->assertOk();
        $this->get('/admin/invoices')->assertOk();
        $this->get('/admin/jabatans')->assertOk();
        $this->get('/admin/pegawais')->assertOk();
    }

    public function test_dashboard_api_returns_summary(): void
    {
        $kategori = Kategori::create(['kategori' => 'Herbisida']);

        Produk::create([
            'kode_produk' => 'PRD-0001',
            'tanggal_masuk' => '2026-12-29',
            'nama_produk' => 'Rexroot 480 SL',
            'satuan' => 'Botol',
            'id_kategori' => (string) $kategori->id,
            'stok' => '5',
            'harga_beli' => '50000',
            'harga_jual' => '65000',
        ]);

        Customer::create(['nama' => 'Budi', 'alamat' => 'Medan', 'nohp' => '0812']);

        $this->getJson('/api/admin/dashboard')
            ->assertOk()
            ->assertJsonPath('stats.total_produk', 1)
            ->assertJsonPath('stats.total_kategori', 1)
            ->assertJsonPath('stats.total_customer', 1)
            ->assertJsonPath('stats.total_stok', 5)
            ->assertJsonPath('stats.nilai_stok', 250000)
            ->assertJsonPath('produk_terbaru.0.nama_produk', 'Rexroot 480 SL')
            ->assertJsonPath('produk_stok_rendah.0.kode_produk', 'PRD-0001')
            ->assertJsonPath('customer_terbaru.0.nama', 'Budi');
    }

    public function test_category_can_be_created_updated_and_deleted_via_api(): void
    {
        $response = $this->postJson('/api/admin/kategoris', ['kategori' => 'Herbisida'])
            ->assertCreated()
            ->assertJsonPath('kategori.kategori', 'Herbisida');

        $kategoriId = $response->json('kategori.id');

        $this->putJson("/api/admin/kategoris/{$kategoriId}", ['kategori' => 'Insektisida'])
            ->assertOk()
            ->assertJsonPath('kategori.kategori', 'Insektisida');

        $this->deleteJson("/api/admin/kategoris/{$kategoriId}")->assertOk();

        $this->assertDatabaseMissing('kategoris', ['id' => $kategoriId]);
    }

    public function test_category_validation_rejects_duplicate_and_empty(): void
    {
        Kategori::create(['kategori' => 'Pupuk']);

        $this->postJson('/api/admin/kategoris', ['kategori' => 'Pupuk'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('kategori');

        $this->postJson('/api/admin/kategoris', ['kategori' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('kategori');
    }

    public function test_category_used_by_product_cannot_be_deleted(): void
    {
        $kategori = Kategori::create(['kategori' => 'Pupuk']);

        Produk::create([
            'kode_produk' => 'PRD-0001',
            'tanggal_masuk' => '2026-12-29',
            'nama_produk' => 'Rex Grow Urea',
            'satuan' => 'Karung',
            'id_kategori' => (string) $kategori->id,
            'stok' => '10',
            'harga_beli' => '100000',
            'harga_jual' => '120000',
        ]);

        $this->deleteJson("/api/admin/kategoris/{$kategori->id}")
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.');

        $this->assertModelExists($kategori);
    }

    public function test_product_can_be_created_updated_and_deleted_via_api(): void
    {
        $kategori = Kategori::create(['kategori' => 'Fungisida']);

        $response = $this->postJson('/api/admin/produks', [
            'kode_produk' => 'PRD-0001',
            'tanggal_masuk' => '2026-12-29',
            'nama_produk' => 'Eksazeb 80 WP',
            'satuan' => 'Sachet',
            'id_kategori' => (string) $kategori->id,
            'stok' => '25',
            'harga_beli' => '20000',
            'harga_jual' => '28000',
        ])->assertCreated()
            ->assertJsonPath('produk.nama_produk', 'Eksazeb 80 WP')
            ->assertJsonPath('produk.kategori.kategori', 'Fungisida');

        $produkId = $response->json('produk.id');

        $this->putJson("/api/admin/produks/{$produkId}", [
            'kode_produk' => 'PRD-0001',
            'tanggal_masuk' => '2026-12-30',
            'nama_produk' => 'Eksazeb 80 WP Baru',
            'satuan' => 'Sachet',
            'id_kategori' => (string) $kategori->id,
            'stok' => '30',
            'harga_beli' => '21000',
            'harga_jual' => '30000',
        ])->assertOk()
            ->assertJsonPath('produk.nama_produk', 'Eksazeb 80 WP Baru');

        $this->assertDatabaseHas('produks', [
            'id' => $produkId,
            'nama_produk' => 'Eksazeb 80 WP Baru',
            'stok' => '30',
        ]);

        $this->deleteJson("/api/admin/produks/{$produkId}")->assertOk();

        $this->assertDatabaseMissing('produks', ['id' => $produkId]);
    }

    public function test_product_create_endpoint_returns_suggested_defaults(): void
    {
        Kategori::create(['kategori' => 'Pupuk']);

        $this->getJson('/api/admin/produks/create')
            ->assertOk()
            ->assertJsonPath('produk.kode_produk', 'PRD-0001')
            ->assertJsonCount(1, 'kategoris');
    }

    public function test_product_validation_rejects_invalid_data(): void
    {
        $this->postJson('/api/admin/produks', [
            'kode_produk' => '',
            'tanggal_masuk' => 'bukan-tanggal',
            'nama_produk' => '',
            'satuan' => '',
            'id_kategori' => '999',
            'stok' => '-1',
            'harga_beli' => '-5',
            'harga_jual' => 'abc',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors([
                'kode_produk',
                'tanggal_masuk',
                'nama_produk',
                'satuan',
                'id_kategori',
                'stok',
                'harga_beli',
                'harga_jual',
            ]);
    }

    public function test_products_can_be_filtered_by_search_and_category(): void
    {
        $herbisida = Kategori::create(['kategori' => 'Herbisida']);
        $pupuk = Kategori::create(['kategori' => 'Pupuk']);

        Produk::create([
            'kode_produk' => 'PRD-0001',
            'tanggal_masuk' => '2026-12-29',
            'nama_produk' => 'Rexroot 480 SL',
            'satuan' => 'Botol',
            'id_kategori' => (string) $herbisida->id,
            'stok' => '10',
            'harga_beli' => '50000',
            'harga_jual' => '65000',
        ]);

        Produk::create([
            'kode_produk' => 'PRD-0002',
            'tanggal_masuk' => '2026-12-29',
            'nama_produk' => 'Rex Grow Urea',
            'satuan' => 'Karung',
            'id_kategori' => (string) $pupuk->id,
            'stok' => '20',
            'harga_beli' => '100000',
            'harga_jual' => '120000',
        ]);

        $this->getJson('/api/admin/produks?search=Rexroot')
            ->assertOk()
            ->assertJsonCount(1, 'produks.data')
            ->assertJsonPath('produks.data.0.nama_produk', 'Rexroot 480 SL');

        $this->getJson('/api/admin/produks?kategori='.$pupuk->id)
            ->assertOk()
            ->assertJsonCount(1, 'produks.data')
            ->assertJsonPath('produks.data.0.nama_produk', 'Rex Grow Urea');
    }

    public function test_customer_can_be_created_updated_and_deleted_via_api(): void
    {
        $response = $this->postJson('/api/admin/customers', [
            'nama' => 'Budi Santoso',
            'alamat' => 'Medan',
            'nohp' => '081234567890',
        ])->assertCreated()
            ->assertJsonPath('customer.nama', 'Budi Santoso');

        $customerId = $response->json('customer.id');

        $this->putJson("/api/admin/customers/{$customerId}", [
            'nama' => 'Budi Santoso Baru',
            'alamat' => 'Setiabudi, Medan',
            'nohp' => '081298765432',
        ])->assertOk()
            ->assertJsonPath('customer.nama', 'Budi Santoso Baru');

        $this->assertDatabaseHas('customers', [
            'id' => $customerId,
            'nama' => 'Budi Santoso Baru',
            'nohp' => '081298765432',
        ]);

        $this->deleteJson("/api/admin/customers/{$customerId}")->assertOk();

        $this->assertDatabaseMissing('customers', ['id' => $customerId]);
    }

    public function test_customers_can_be_searched(): void
    {
        Customer::create(['nama' => 'Budi', 'alamat' => 'Medan', 'nohp' => '0812']);
        Customer::create(['nama' => 'Siti', 'alamat' => 'Binjai', 'nohp' => '0899']);

        $this->getJson('/api/admin/customers?search=Siti')
            ->assertOk()
            ->assertJsonCount(1, 'customers.data')
            ->assertJsonPath('customers.data.0.nama', 'Siti');
    }

    public function test_customer_validation_rejects_empty_data(): void
    {
        $this->postJson('/api/admin/customers', [
            'nama' => '',
            'alamat' => '',
            'nohp' => '',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['nama', 'alamat', 'nohp']);
    }

    public function test_jabatan_can_be_created_updated_and_deleted_via_api(): void
    {
        $response = $this->postJson('/api/admin/jabatans', ['jabatan' => 'Manager'])
            ->assertCreated()
            ->assertJsonPath('jabatan.jabatan', 'Manager');

        $jabatanId = $response->json('jabatan.id');

        $this->putJson("/api/admin/jabatans/{$jabatanId}", ['jabatan' => 'Direktur'])
            ->assertOk()
            ->assertJsonPath('jabatan.jabatan', 'Direktur');

        $this->deleteJson("/api/admin/jabatans/{$jabatanId}")->assertOk();

        $this->assertDatabaseMissing('jabatans', ['id' => $jabatanId]);
    }

    public function test_jabatan_validation_rejects_duplicate_and_empty(): void
    {
        Jabatan::create(['jabatan' => 'Admin']);

        $this->postJson('/api/admin/jabatans', ['jabatan' => 'Admin'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('jabatan');

        $this->postJson('/api/admin/jabatans', ['jabatan' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('jabatan');
    }

    public function test_jabatan_used_by_pegawai_cannot_be_deleted(): void
    {
        $jabatan = Jabatan::create(['jabatan' => 'Manager']);

        Pegawai::create([
            'kode_pegawai' => 'PEG-0001',
            'nama' => 'Budi Santoso',
            'id_jabatan' => (string) $jabatan->id,
        ]);

        $this->deleteJson("/api/admin/jabatans/{$jabatan->id}")
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Jabatan tidak dapat dihapus karena masih digunakan oleh pegawai.');

        $this->assertModelExists($jabatan);
    }

    public function test_pegawai_can_be_created_updated_and_deleted_via_api(): void
    {
        $jabatan = Jabatan::create(['jabatan' => 'Manager']);

        $response = $this->postJson('/api/admin/pegawais', [
            'kode_pegawai' => 'PEG-0001',
            'nama' => 'Budi Santoso',
            'id_jabatan' => (string) $jabatan->id,
        ])->assertCreated()
            ->assertJsonPath('pegawai.nama', 'Budi Santoso')
            ->assertJsonPath('pegawai.jabatan.jabatan', 'Manager');

        $pegawaiId = $response->json('pegawai.id');

        $this->putJson("/api/admin/pegawais/{$pegawaiId}", [
            'kode_pegawai' => 'PEG-0001',
            'nama' => 'Budi Santoso Baru',
            'id_jabatan' => (string) $jabatan->id,
        ])->assertOk()
            ->assertJsonPath('pegawai.nama', 'Budi Santoso Baru');

        $this->assertDatabaseHas('pegawais', [
            'id' => $pegawaiId,
            'nama' => 'Budi Santoso Baru',
            'id_jabatan' => (string) $jabatan->id,
        ]);

        $this->deleteJson("/api/admin/pegawais/{$pegawaiId}")->assertOk();

        $this->assertDatabaseMissing('pegawais', ['id' => $pegawaiId]);
    }

    public function test_pegawai_create_endpoint_returns_suggested_code_and_jabatan_options(): void
    {
        Jabatan::create(['jabatan' => 'Manager']);

        $this->getJson('/api/admin/pegawais/create')
            ->assertOk()
            ->assertJsonPath('pegawai.kode_pegawai', 'PEG-0001')
            ->assertJsonCount(1, 'jabatans');
    }

    public function test_pegawai_can_be_searched_and_validation_rejects_invalid_data(): void
    {
        $jabatan = Jabatan::create(['jabatan' => 'Manager']);

        Pegawai::create(['kode_pegawai' => 'PEG-0001', 'nama' => 'Budi', 'id_jabatan' => (string) $jabatan->id]);
        Pegawai::create(['kode_pegawai' => 'PEG-0002', 'nama' => 'Siti', 'id_jabatan' => (string) $jabatan->id]);

        $this->getJson('/api/admin/pegawais?search=Siti')
            ->assertOk()
            ->assertJsonCount(1, 'pegawais.data')
            ->assertJsonPath('pegawais.data.0.nama', 'Siti');

        $this->getJson('/api/admin/pegawais?search=Manager')
            ->assertOk()
            ->assertJsonCount(2, 'pegawais.data');

        $this->postJson('/api/admin/pegawais', [
            'kode_pegawai' => '',
            'nama' => '',
            'id_jabatan' => '999',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['kode_pegawai', 'nama', 'id_jabatan']);
    }

    public function test_invoice_create_endpoint_returns_defaults_and_options(): void
    {
        $kategori = Kategori::create(['kategori' => 'Pupuk']);

        Produk::create([
            'kode_produk' => 'PRD-0001',
            'tanggal_masuk' => '2026-12-29',
            'nama_produk' => 'Rex Grow Urea',
            'satuan' => 'Karung',
            'id_kategori' => (string) $kategori->id,
            'stok' => '20',
            'harga_beli' => '100000',
            'harga_jual' => '120000',
        ]);

        Customer::create(['nama' => 'Budi', 'alamat' => 'Medan', 'nohp' => '0812']);

        $this->travelTo('2026-12-29 10:00:00');

        $this->getJson('/api/admin/invoices/create')
            ->assertOk()
            ->assertJsonPath('invoice.kode_invoice', 'INV-0001')
            ->assertJsonPath('invoice.tanggal', '2026-12-29')
            ->assertJsonCount(1, 'customers')
            ->assertJsonCount(1, 'produks');
    }

    public function test_invoice_can_be_created_with_items_and_deleted(): void
    {
        $kategori = Kategori::create(['kategori' => 'Pupuk']);
        $customer = Customer::create(['nama' => 'Budi', 'alamat' => 'Medan', 'nohp' => '0812']);

        $produkA = Produk::create([
            'kode_produk' => 'PRD-0001',
            'tanggal_masuk' => '2026-12-29',
            'nama_produk' => 'Rex Grow Urea',
            'satuan' => 'Karung',
            'id_kategori' => (string) $kategori->id,
            'stok' => '20',
            'harga_beli' => '100000',
            'harga_jual' => '120000',
        ]);

        $produkB = Produk::create([
            'kode_produk' => 'PRD-0002',
            'tanggal_masuk' => '2026-12-29',
            'nama_produk' => 'Rexroot 480 SL',
            'satuan' => 'Botol',
            'id_kategori' => (string) $kategori->id,
            'stok' => '10',
            'harga_beli' => '50000',
            'harga_jual' => '65000',
        ]);

        $response = $this->postJson('/api/admin/invoices', [
            'kode_invoice' => 'INV-0001',
            'id_customer' => (string) $customer->id,
            'tanggal' => '2026-12-29',
            'status_pembayaran' => 'Lunas',
            'termin' => 'Cash',
            'items' => [
                ['id_produk' => (string) $produkA->id, 'qty' => '2'],
                ['id_produk' => (string) $produkB->id, 'qty' => '3'],
            ],
        ])->assertCreated()
            ->assertJsonPath('invoice.kode_invoice', 'INV-0001')
            ->assertJsonPath('invoice.customer.nama', 'Budi')
            ->assertJsonPath('invoice.total_harga', '435000')
            ->assertJsonCount(2, 'invoice.items');

        $invoiceId = $response->json('invoice.id');

        $this->assertDatabaseHas('invoices', [
            'id' => $invoiceId,
            'kode_invoice' => 'INV-0001',
            'id_customer' => (string) $customer->id,
            'total_harga' => '435000',
            'tanggal' => '2026-12-29',
        ]);

        $this->assertDatabaseHas('list_invoices', [
            'kode_invoice' => 'INV-0001',
            'id_produk' => (string) $produkA->id,
            'nama_produk' => 'Rex Grow Urea',
            'qty' => '2',
            'harga' => '120000',
            'total_harga' => '240000',
        ]);

        $this->assertDatabaseHas('list_invoices', [
            'kode_invoice' => 'INV-0001',
            'id_produk' => (string) $produkB->id,
            'nama_produk' => 'Rexroot 480 SL',
            'qty' => '3',
            'harga' => '65000',
            'total_harga' => '195000',
        ]);

        $this->getJson('/api/admin/invoices')
            ->assertOk()
            ->assertJsonCount(1, 'invoices.data')
            ->assertJsonPath('invoices.data.0.kode_invoice', 'INV-0001');

        $this->getJson('/api/admin/invoices?search=Budi')
            ->assertOk()
            ->assertJsonCount(1, 'invoices.data');

        $this->getJson("/api/admin/invoices/{$invoiceId}")
            ->assertOk()
            ->assertJsonPath('invoice.kode_invoice', 'INV-0001')
            ->assertJsonCount(2, 'invoice.items');

        $this->deleteJson("/api/admin/invoices/{$invoiceId}")->assertOk();

        $this->assertDatabaseMissing('invoices', ['id' => $invoiceId]);
        $this->assertDatabaseMissing('list_invoices', ['kode_invoice' => 'INV-0001']);
    }

    public function test_invoice_validation_rejects_invalid_data(): void
    {
        $this->postJson('/api/admin/invoices', [
            'kode_invoice' => '',
            'id_customer' => '999',
            'tanggal' => 'bukan-tanggal',
            'items' => [
                ['id_produk' => '999', 'qty' => '0'],
            ],
        ])->assertUnprocessable()
            ->assertJsonValidationErrors([
                'kode_invoice',
                'id_customer',
                'tanggal',
                'items.0.id_produk',
                'items.0.qty',
            ]);
    }

    public function test_invoice_print_page_renders_dot_matrix_layout(): void
    {
        $kategori = Kategori::create(['kategori' => 'Pupuk']);
        $customer = Customer::create(['nama' => 'Budi', 'alamat' => 'Medan', 'nohp' => '0812']);

        $produk = Produk::create([
            'kode_produk' => 'PRD-0001',
            'tanggal_masuk' => '2026-12-29',
            'nama_produk' => 'Rex Grow Urea',
            'satuan' => 'Karung',
            'id_kategori' => (string) $kategori->id,
            'stok' => '20',
            'harga_beli' => '100000',
            'harga_jual' => '120000',
        ]);

        $invoice = Invoice::create([
            'kode_invoice' => 'INV-0001',
            'id_customer' => (string) $customer->id,
            'total_harga' => '240000',
            'tanggal' => '2026-12-29',
        ]);

        $invoice->items()->create([
            'kode_invoice' => 'INV-0001',
            'id_produk' => (string) $produk->id,
            'id_customer' => (string) $customer->id,
            'nama_produk' => 'Rex Grow Urea',
            'qty' => '2',
            'harga' => '120000',
            'total_harga' => '240000',
            'tanggal' => '2026-12-29',
        ]);

        $this->get("/admin/invoices/{$invoice->id}/print")
            ->assertOk()
            ->assertSee('@page', false)
            ->assertSee('21cm 14cm', false)
            ->assertSee('INV-0001')
            ->assertSee('Budi')
            ->assertSee('Rex Grow Urea')
            ->assertSee('240,000')
            ->assertSee('Kepada Yth')
            ->assertSee('Total Faktur')
            ->assertSee('CV. SINAR UTAMA NIAGA AGRO (SUN AGRO)-MEDAN')
            ->assertSee('Cetak');
    }

    public function test_invoice_with_ppn_adds_tax_to_total_and_print_page(): void
    {
        $kategori = Kategori::create(['kategori' => 'Pupuk']);
        $customer = Customer::create(['nama' => 'Budi', 'alamat' => 'Medan', 'nohp' => '0812']);

        $produk = Produk::create([
            'kode_produk' => 'PRD-0001',
            'tanggal_masuk' => '2026-12-29',
            'nama_produk' => 'Rex Grow Urea',
            'satuan' => 'Karung',
            'id_kategori' => (string) $kategori->id,
            'stok' => '20',
            'harga_beli' => '100000',
            'harga_jual' => '120000',
        ]);

        $response = $this->postJson('/api/admin/invoices', [
            'kode_invoice' => 'INV-0001',
            'id_customer' => (string) $customer->id,
            'tanggal' => '2026-12-29',
            'status_pembayaran' => 'Lunas',
            'termin' => 'Cash',
            'ppn' => '11',
            'items' => [
                ['id_produk' => (string) $produk->id, 'qty' => '2'],
            ],
        ])->assertCreated()
            ->assertJsonPath('invoice.ppn', '11')
            ->assertJsonPath('invoice.total_harga', '266400');

        $this->assertDatabaseHas('invoices', [
            'id' => $response->json('invoice.id'),
            'ppn' => '11',
            'total_harga' => '266400',
        ]);

        $this->get("/admin/invoices/{$response->json('invoice.id')}/print")
            ->assertOk()
            ->assertSee('PPN 11%')
            ->assertSee('26,400')
            ->assertSee('266,400');
    }

    public function test_surat_jalan_and_combined_print_pages_render(): void
    {
        $kategori = Kategori::create(['kategori' => 'Pupuk']);
        $customer = Customer::create(['nama' => 'Budi', 'alamat' => 'Medan', 'nohp' => '0812']);
        $ekspedisi = Ekspedisi::create(['nama_ekspedisi' => 'JNE', 'nohp' => '0813', 'alamat' => 'Medan']);

        $produk = Produk::create([
            'kode_produk' => 'PRD-0001',
            'tanggal_masuk' => '2026-12-29',
            'nama_produk' => 'Rex Grow Urea',
            'satuan' => 'Karung',
            'id_kategori' => (string) $kategori->id,
            'stok' => '20',
            'harga_beli' => '100000',
            'harga_jual' => '120000',
        ]);

        $invoice = Invoice::create([
            'kode_invoice' => 'INV-0001',
            'id_customer' => (string) $customer->id,
            'id_ekspedisi' => (string) $ekspedisi->id,
            'total_harga' => '240000',
            'tanggal' => '2026-12-29',
        ]);

        $invoice->items()->create([
            'kode_invoice' => 'INV-0001',
            'id_produk' => (string) $produk->id,
            'id_customer' => (string) $customer->id,
            'nama_produk' => 'Rex Grow Urea',
            'qty' => '2',
            'harga' => '120000',
            'total_harga' => '240000',
            'tanggal' => '2026-12-29',
        ]);

        $this->get("/admin/invoices/{$invoice->id}/print-surat-jalan")
            ->assertOk()
            ->assertSee('SURAT JALAN')
            ->assertSee('INV-0001')
            ->assertSee('JNE')
            ->assertSee('Rex Grow Urea')
            ->assertSee('Karung');

        $this->get("/admin/invoices/{$invoice->id}/print-kedua")
            ->assertOk()
            ->assertSee('INVOICE')
            ->assertSee('SURAT JALAN')
            ->assertSee('240,000');
    }

    public function test_invoice_can_be_updated_and_its_item_deleted(): void
    {
        $kategori = Kategori::create(['kategori' => 'Pupuk']);
        $customer = Customer::create(['nama' => 'Budi', 'alamat' => 'Medan', 'nohp' => '0812']);

        $produkA = Produk::create([
            'kode_produk' => 'PRD-0001',
            'tanggal_masuk' => '2026-12-29',
            'nama_produk' => 'Rex Grow Urea',
            'satuan' => 'Karung',
            'id_kategori' => (string) $kategori->id,
            'stok' => '20',
            'harga_beli' => '100000',
            'harga_jual' => '120000',
        ]);

        $produkB = Produk::create([
            'kode_produk' => 'PRD-0002',
            'tanggal_masuk' => '2026-12-29',
            'nama_produk' => 'Rexroot 480 SL',
            'satuan' => 'Botol',
            'id_kategori' => (string) $kategori->id,
            'stok' => '10',
            'harga_beli' => '50000',
            'harga_jual' => '65000',
        ]);

        $response = $this->postJson('/api/admin/invoices', [
            'kode_invoice' => 'INV-0001',
            'id_customer' => (string) $customer->id,
            'tanggal' => '2026-12-29',
            'status_pembayaran' => 'Lunas',
            'termin' => 'Cash',
            'items' => [
                ['id_produk' => (string) $produkA->id, 'qty' => '2'],
            ],
        ])->assertCreated();

        $invoiceId = $response->json('invoice.id');

        $this->getJson("/api/admin/invoices/{$invoiceId}/edit")
            ->assertOk()
            ->assertJsonPath('invoice.kode_invoice', 'INV-0001')
            ->assertJsonCount(1, 'invoice.items');

        $this->putJson("/api/admin/invoices/{$invoiceId}", [
            'kode_invoice' => 'INV-0001',
            'id_customer' => (string) $customer->id,
            'tanggal' => '2026-12-29',
            'status_pembayaran' => 'Lunas',
            'termin' => 'Cash',
            'ppn' => '11',
            'items' => [
                ['id_produk' => (string) $produkA->id, 'qty' => '2'],
                ['id_produk' => (string) $produkB->id, 'qty' => '1'],
            ],
        ])->assertOk()
            ->assertJsonPath('invoice.total_harga', '338550')
            ->assertJsonCount(2, 'invoice.items');

        $item = $response = $this->getJson("/api/admin/invoices/{$invoiceId}")
            ->assertOk()
            ->json('invoice.items.0');

        $this->deleteJson("/api/admin/invoices/{$invoiceId}/items/{$item['id']}")
            ->assertOk()
            ->assertJsonPath('invoice.total_harga', '72150')
            ->assertJsonCount(1, 'invoice.items');

        $this->assertDatabaseHas('invoices', [
            'id' => $invoiceId,
            'total_harga' => '72150',
        ]);
    }

    public function test_pengguna_can_be_created_updated_and_deleted(): void
    {
        $this->getJson('/api/admin/penggunas')
            ->assertOk()
            ->assertJsonPath('users.total', 1)
            ->assertJsonPath('roles.super_admin', 'Super Admin')
            ->assertJsonPath('permissions.invoices', 'Order');

        $response = $this->postJson('/api/admin/penggunas', [
            'username' => 'admin1',
            'role' => 'super_admin',
            'permissions' => ['dashboard', 'invoices'],
            'password' => 'secret123',
        ])->assertCreated()
            ->assertJsonPath('user.username', 'admin1')
            ->assertJsonPath('user.role', 'super_admin')
            ->assertJsonPath('user.permissions', ['dashboard', 'invoices'])
            ->assertJsonMissingPath('user.password');

        $userId = $response->json('user.id');

        $user = User::findOrFail($userId);
        $this->assertTrue(Hash::check('secret123', $user->password));

        $this->putJson("/api/admin/penggunas/{$userId}", [
            'username' => 'admin2',
            'role' => 'admin',
            'permissions' => ['customers'],
            'password' => null,
        ])->assertOk()
            ->assertJsonPath('user.username', 'admin2')
            ->assertJsonPath('user.role', 'admin')
            ->assertJsonPath('user.permissions', ['customers']);

        $this->assertTrue(Hash::check('secret123', $user->fresh()->password));

        $this->deleteJson("/api/admin/penggunas/{$userId}")->assertOk();
        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }
}
