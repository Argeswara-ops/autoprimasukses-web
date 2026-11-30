<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\HomepageSetting;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApsFullstackTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_homepage_settings_and_it_renders_on_public_home(): void
    {
        $user = User::factory()->create();
        $setting = HomepageSetting::current();

        $response = $this->actingAs($user)->put(route('homepage.update'), [
            'hero_badge' => 'Distributor Cat Otomotif Terpercaya',
            'hero_title' => 'SOLUSI CAT OTOMOTIF,',
            'hero_title_highlight' => 'KUALITAS TERBAIK.',
            'hero_description' => 'Deskripsi beranda baru dari admin.',
            'hero_primary_cta_text' => 'Buka Katalog',
            'hero_secondary_cta_text' => 'Email Kami',
            'contact_email' => 'sales@autoprimasukses.com',
            'whatsapp_number' => '628123456789',
            'highlights' => $setting->highlights,
            'philosophy_label' => $setting->philosophy_label,
            'philosophy_quote' => $setting->philosophy_quote,
            'philosophy_subquote' => $setting->philosophy_subquote,
            'vision_label' => $setting->vision_label,
            'vision_text' => $setting->vision_text,
            'mission_label' => $setting->mission_label,
            'mission_title' => $setting->mission_title,
            'mission_subtitle' => $setting->mission_subtitle,
            'missions' => $setting->missions,
            'values_label' => $setting->values_label,
            'values_title' => $setting->values_title,
            'values_subtitle' => $setting->values_subtitle,
            'core_values' => $setting->core_values,
            'cta_badge' => $setting->cta_badge,
            'cta_title' => $setting->cta_title,
            'cta_description' => $setting->cta_description,
            'cta_button_text' => $setting->cta_button_text,
            'catalog_badge' => 'Katalog Resmi',
            'catalog_title' => 'Katalog Cat Otomotif Baru',
            'catalog_description' => 'Deskripsi katalog terbaru.',
            'company_name' => 'PT Auto Prima Sukses Jaya',
            'company_tagline' => 'Trusted Partner',
            'footer_quote' => 'Slogan Footer Baru',
            'website_domain' => 'aps.co.id',
            'office_address' => 'Surabaya, Jawa Timur',
            'footer_copyright' => 'PT Auto Prima Sukses Jaya. All rights reserved.',
        ]);

        $response->assertRedirect(route('homepage.edit'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('SOLUSI CAT OTOMOTIF,')
            ->assertSee('KUALITAS TERBAIK.')
            ->assertSee('https://wa.me/628123456789')
            ->assertSee('Surabaya, Jawa Timur')
            ->assertSee('Slogan Footer Baru');

        $this->get(route('catalog'))
            ->assertOk()
            ->assertSee('Katalog Cat Otomotif Baru')
            ->assertSee('Surabaya, Jawa Timur');
    }

    public function test_product_stores_default_category_image_and_filters_by_brand_category_size(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('products.store'), [
            'sku' => 'TST-001',
            'name' => 'Huber Clear Test 1 Lt',
            'category' => 'Clearcoats',
            'brand' => 'Huber',
            'size' => '1 Lt',
            'price_unit' => 'Liter',
            'stock' => 12,
            'box_content' => 6,
            'selling_price' => 150000,
            'purchase_price' => 120000,
        ])->assertRedirect(route('products.index'));

        $product = Product::where('sku', 'TST-001')->firstOrFail();
        $this->assertSame('images/catalog-huber/page-10.png', $product->image);

        $this->actingAs($user)
            ->get(route('products.index', ['brand' => 'Huber', 'category' => 'Clearcoats', 'size' => '1 Lt']))
            ->assertOk()
            ->assertSee('Huber Clear Test 1 Lt');
    }

    public function test_dashboard_renders_with_consistent_stock_and_chart_metrics(): void
    {
        $user = User::factory()->create();

        Product::create([
            'sku' => 'STK-SAFE',
            'name' => 'Produk Aman',
            'category' => 'Clearcoats',
            'brand' => 'Huber',
            'size' => '1 Lt',
            'price_unit' => 'Liter',
            'stock' => 12,
            'box_content' => 6,
            'unit_per_box' => 6,
            'selling_price' => 100000,
            'purchase_price' => 80000,
        ]);

        Product::create([
            'sku' => 'STK-LOW',
            'name' => 'Produk Menipis',
            'category' => 'Primer',
            'brand' => 'Huber',
            'size' => '0.8 Lt',
            'price_unit' => 'Liter',
            'stock' => 4,
            'box_content' => 6,
            'unit_per_box' => 6,
            'selling_price' => 90000,
            'purchase_price' => 70000,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Stok vs Suggest PO per Kategori (Dus)')
            ->assertSee('Produk Menipis');
    }

    public function test_customer_can_be_saved_from_invoice_and_selected_on_repeat_order(): void
    {
        $user = User::factory()->create();

        $product = Product::create([
            'sku' => 'INV-001',
            'name' => 'Huber Clear Test',
            'category' => 'Clearcoats',
            'brand' => 'Huber',
            'size' => '1 Lt',
            'price_unit' => 'Liter',
            'stock' => 20,
            'box_content' => 6,
            'unit_per_box' => 6,
            'selling_price' => 100000,
            'purchase_price' => 80000,
        ]);

        $this->actingAs($user)->post(route('invoices.store'), [
            'save_customer' => 1,
            'customer_type' => 'Bengkel',
            'customer_name' => 'Bengkel Cat Maju Jaya',
            'customer_phone' => '08123456789',
            'customer_address' => 'Jl. Ahmad Yani No. 10, Surabaya',
            'sales_person' => 'Budi',
            'transaction_date' => now()->toDateString(),
            'status' => 'Belum Lunas',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2, 'price' => 100000],
            ],
        ])->assertRedirect();

        $customer = Customer::where('name', 'Bengkel Cat Maju Jaya')->firstOrFail();
        $this->assertSame('Bengkel', $customer->type);
        $this->assertDatabaseHas('invoices', [
            'customer_id' => $customer->id,
            'customer_name' => 'Bengkel Cat Maju Jaya',
        ]);

        $this->actingAs($user)
            ->get(route('invoices.create'))
            ->assertOk()
            ->assertSee('Bengkel Cat Maju Jaya (Bengkel)');

        $invoice = \App\Models\Invoice::where('customer_id', $customer->id)->firstOrFail();

        $this->actingAs($user)
            ->get(route('invoices.receipt', $invoice))
            ->assertOk()
            ->assertSee('Cetak Struk Thermal (58mm / 80mm)')
            ->assertSee('Hubungkan Printer ESC/POS')
            ->assertSee('Bengkel Cat Maju Jaya');
    }

    public function test_admin_can_add_brand_and_update_product_image_in_catalog_manager(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('catalog_manager.brands.store'), [
            'name' => 'Nippon',
            'description' => 'Cat otomotif Nippon Paint',
        ])->assertRedirect(route('catalog_manager.index'));

        $product = Product::create([
            'sku' => 'NPP-001',
            'name' => 'Nippon Nax Clear 1 Lt',
            'category' => 'Clearcoats',
            'brand' => 'Nippon',
            'size' => '1 Lt',
            'price_unit' => 'Liter',
            'stock' => 10,
            'box_content' => 6,
            'unit_per_box' => 6,
            'selling_price' => 150000,
            'purchase_price' => 120000,
        ]);

        $file = \Illuminate\Http\UploadedFile::fake()->image('nippon-clear.jpg');

        $this->actingAs($user)->patch(route('catalog_manager.products.image', $product), [
            'image' => $file,
        ])->assertRedirect();

        $product->refresh();
        $this->assertStringStartsWith('products/', $product->image);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($product->image);

        $this->get(route('catalog', ['brand' => 'Nippon']))
            ->assertOk()
            ->assertSee('Nippon Nax Clear 1 Lt')
            ->assertSee('storage/'.$product->image)
            ->assertSee(route('catalog.show', $product), false);

        $product->update([
            'description' => 'Clearcoat 2K kilap tinggi untuk pengecatan bodi mobil.',
            'product_knowledge' => 'Rasio campuran 2:1 dengan hardener dan 10% thinner.',
        ]);

        $this->get(route('catalog.show', $product))
            ->assertOk()
            ->assertSee('Clearcoat 2K kilap tinggi untuk pengecatan bodi mobil.')
            ->assertSee('Rasio campuran 2:1 dengan hardener dan 10% thinner.')
            ->assertSee('Saran Pasangan Produk')
            ->assertSee('Urutan Lapisan Pengecatan');
    }

    public function test_only_super_admin_can_manage_admin_users_while_regular_admin_can_manage_operations(): void
    {
        $superAdmin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        $regularAdmin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        // Admin Utama bisa buka Kelola User Admin dan tambah admin baru
        $this->actingAs($superAdmin)
            ->get(route('admin_users.index'))
            ->assertOk()
            ->assertSee('Kelola User Admin');

        $this->actingAs($superAdmin)
            ->post(route('admin_users.store'), [
                'name' => 'Admin Operasional',
                'email' => 'ops@autoprimasukses.com',
                'role' => 'admin',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
            ])
            ->assertRedirect(route('admin_users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'ops@autoprimasukses.com',
            'role' => 'admin',
        ]);

        // Admin Biasa bisa akses semua operasional, tapi dilarang buka Kelola User Admin
        $this->actingAs($regularAdmin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Kelola User Admin');

        $this->actingAs($regularAdmin)
            ->get(route('products.index'))
            ->assertOk();

        $this->actingAs($regularAdmin)
            ->get(route('admin_users.index'))
            ->assertForbidden();
    }

    public function test_google_user_requires_super_admin_approval_before_accessing_dashboard(): void
    {
        $superAdmin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);

        $socialiteUser = \Mockery::mock(\Laravel\Socialite\Two\User::class);
        $socialiteUser->shouldReceive('getId')->andReturn('google-123456');
        $socialiteUser->shouldReceive('getName')->andReturn('Calon Admin Google');
        $socialiteUser->shouldReceive('getEmail')->andReturn('calon@gmail.com');
        $socialiteUser->shouldReceive('getAvatar')->andReturn('https://example.com/avatar.jpg');

        \Laravel\Socialite\Facades\Socialite::shouldReceive('driver->redirectUrl->user')->andReturn($socialiteUser);

        // 1. Login Google pertama kali -> dibuat pending, belum bisa masuk dashboard
        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('login'));

        $pendingUser = User::where('email', 'calon@gmail.com')->firstOrFail();
        $this->assertSame(User::ROLE_ADMIN, $pendingUser->role);
        $this->assertSame(User::APPROVAL_PENDING, $pendingUser->approval_status);
        $this->assertFalse($pendingUser->isApproved());

        // 2. Jika mencoba akses dashboard saat masih pending -> ditolak & diarahkan ke login
        $this->actingAs($pendingUser)
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));

        // 3. Admin Utama menyetujui akun Google menjadi Admin Biasa
        $this->actingAs($superAdmin)
            ->patch(route('admin_users.approve', $pendingUser))
            ->assertRedirect(route('admin_users.index'));

        $pendingUser->refresh();
        $this->assertTrue($pendingUser->isApproved());

        // 4. Setelah disetujui, bisa masuk dashboard sebagai Admin Biasa (tetap tidak bisa kelola user)
        $this->actingAs($pendingUser)
            ->get(route('dashboard'))
            ->assertOk();

        $this->actingAs($pendingUser)
            ->get(route('admin_users.index'))
            ->assertForbidden();
    }

    public function test_manual_registration_requires_super_admin_approval(): void
    {
        $superAdmin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);

        $this->post(route('register'), [
            'name' => 'Pendaftar Baru',
            'email' => 'baru@autoprimasukses.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect(route('login'));

        $this->assertGuest();

        $registered = User::where('email', 'baru@autoprimasukses.com')->firstOrFail();
        $this->assertSame(User::ROLE_ADMIN, $registered->role);
        $this->assertSame(User::APPROVAL_PENDING, $registered->approval_status);

        $this->actingAs($superAdmin)
            ->patch(route('admin_users.approve', $registered))
            ->assertRedirect(route('admin_users.index'));

        $registered->refresh();
        $this->assertTrue($registered->isApproved());
    }

    public function test_invoice_supports_percentage_and_nominal_discounts_on_create_and_edit(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        $product = Product::create([
            'sku' => 'DSC-001',
            'name' => 'Huber Clear Diskon',
            'category' => 'Clearcoats',
            'brand' => 'Huber',
            'size' => '1 Lt',
            'price_unit' => 'Liter',
            'stock' => 20,
            'box_content' => 6,
            'unit_per_box' => 6,
            'selling_price' => 100000,
            'purchase_price' => 80000,
        ]);

        // Buat faktur dengan diskon 10% dari subtotal 200.000 => diskon 20.000, grand total 180.000 (harga sudah termasuk PPN)
        $this->actingAs($user)->post(route('invoices.store'), [
            'customer_name' => 'Toko Diskon',
            'transaction_date' => now()->toDateString(),
            'discount_type' => 'percent',
            'discount' => 10,
            'status' => 'Belum Lunas',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2, 'price' => 100000],
            ],
        ])->assertRedirect();

        $invoice = \App\Models\Invoice::where('customer_name', 'Toko Diskon')->firstOrFail();
        $this->assertEquals(20000, (float) $invoice->discount);
        $this->assertEquals(180000, (float) $invoice->grand_total);

        // Edit faktur ubah diskon ke nominal Rp 50.000 => grand total 150.000
        $this->actingAs($user)->put(route('invoices.update', $invoice), [
            'customer_name' => 'Toko Diskon',
            'transaction_date' => now()->toDateString(),
            'discount_type' => 'nominal',
            'discount' => 50000,
            'status' => 'Belum Lunas',
        ])->assertRedirect(route('invoices.show', $invoice));

        $invoice->refresh();
        $this->assertEquals(50000, (float) $invoice->discount);
        $this->assertEquals(150000, (float) $invoice->grand_total);

        // Buka halaman edit faktur dan ubah barang (qty 3, harga 90.000)
        $this->actingAs($user)->get(route('invoices.edit', $invoice))->assertOk();
        $this->actingAs($user)->put(route('invoices.update', $invoice), [
            'customer_name' => 'Toko Diskon',
            'transaction_date' => now()->toDateString(),
            'discount_type' => 'nominal',
            'discount' => 20000,
            'status' => 'Belum Lunas',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 3, 'price' => 90000],
            ],
        ])->assertRedirect(route('invoices.show', $invoice));

        $invoice->refresh();
        $this->assertEquals(270000, (float) $invoice->subtotal);
        $this->assertEquals(250000, (float) $invoice->grand_total);
    }
}
