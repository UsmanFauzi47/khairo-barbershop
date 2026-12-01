<?php

namespace Tests\Feature;

use App\Models\Barber;
use App\Models\Service;
use Database\Seeders\KhairoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KhairoApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_official_pricelist_barbers_portfolios_and_karang_tengah_settings(): void
    {
        $this->seed(KhairoSeeder::class);

        $this->getJson('/api/settings')
            ->assertOk()
            ->assertJsonPath('data.base_area', 'Karang Tengah, Tangerang')
            ->assertJsonPath('data.shipping_base_fee', 10000);

        $this->getJson('/api/services')
            ->assertOk()
            ->assertJsonCount(14, 'data')
            ->assertJsonPath('data.0.name', 'Haircut')
            ->assertJsonPath('data.0.price', 30000);

        $this->getJson('/api/barbers')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonCount(3, 'data.0.portfolios');

        $rian = Barber::where('name', 'Mas Rian')->firstOrFail();

        $this->getJson("/api/barbers/{$rian->id}/availability")
            ->assertOk()
            ->assertJsonCount(8, 'data');
    }

    public function test_custom_shipping_addons_admin_portfolio_booking_and_review_flow(): void
    {
        $this->seed(KhairoSeeder::class);

        $adminLogin = $this->postJson('/api/auth/login', [
            'email' => 'admin@khairobarbershop.test',
            'password' => 'password',
        ])->assertOk();

        $adminToken = $adminLogin->json('data.token');

        $this->withToken($adminToken)->patchJson('/api/admin/settings', [
            'base_area' => 'Karang Tengah, Tangerang',
            'shipping_base_fee' => 5000,
            'shipping_per_km_fee' => 2000,
            'free_shipping_radius_km' => 0,
        ])->assertOk()
            ->assertJsonPath('data.shipping_base_fee', 5000);

        $rian = Barber::where('name', 'Mas Rian')->firstOrFail();
        $this->withToken($adminToken)->postJson("/api/admin/barbers/{$rian->id}/portfolios", [
            'style_name' => 'Burst Fade',
            'category' => 'Fade',
            'description' => 'Gradasi melingkar di sekitar telinga.',
        ])->assertCreated()
            ->assertJsonPath('data.style_name', 'Burst Fade');

        $regRes = $this->postJson('/api/auth/register', [
            'name' => 'Andi Wijaya',
            'email' => 'andi@khairobarbershop.test',
            'phone' => '081233445566',
            'address' => 'Jl. Raden Saleh No. 15, Karang Tengah',
            'password' => 'secret123',
        ])->assertCreated();

        $customerToken = $regRes->json('data.token');
        $service = Service::where('slug', 'haircut')->firstOrFail();
        $pomade = Service::where('slug', 'pomade-matte-clay')->firstOrFail();

        // Haircut 30k + Pomade Matte Clay 40k + Ongkir (5k + 2*2k = 9k) = 79k
        $createRes = $this->withToken($customerToken)->postJson('/api/bookings', [
            'service_id' => $service->id,
            'addon_ids' => [$pomade->id],
            'booking_mode' => 'express',
            'customer_name' => 'Andi Wijaya',
            'customer_phone' => '081233445566',
            'customer_address' => 'Jl. Raden Saleh No. 15, Karang Tengah',
            'distance_km' => 2.0,
            'payment_method' => 'cod',
        ])->assertCreated()
            ->assertJsonPath('data.service_price', 30000)
            ->assertJsonPath('data.addons_price', 40000)
            ->assertJsonPath('data.transport_fee', 9000)
            ->assertJsonPath('data.total_price', 79000);

        $bookingCode = $createRes->json('data.booking_code');

        // Customer sends message -> Admin replies
        $this->withToken($customerToken)->postJson("/api/bookings/{$bookingCode}/messages", [
            'message' => 'Mas, pagar rumah warna hitam ya.',
        ])->assertCreated()
            ->assertJsonPath('data.sender_role', 'customer');

        $this->withToken($adminToken)->postJson("/api/bookings/{$bookingCode}/messages", [
            'message' => 'Siap Mas Andi, sebentar lagi meluncur.',
        ])->assertCreated()
            ->assertJsonPath('data.sender_role', 'admin');

        $this->withToken($customerToken)->getJson("/api/bookings/{$bookingCode}/messages")
            ->assertOk()
            ->assertJsonCount(3, 'data');

        $this->withToken($adminToken)->patchJson("/api/bookings/{$bookingCode}/status", [
            'order_status' => 'completed',
        ])->assertOk()
            ->assertJsonPath('data.order_status', 'completed');

        $this->withToken($customerToken)->postJson("/api/bookings/{$bookingCode}/review", [
            'rating' => 5,
            'badges' => ['Potongan Sangat Rapi'],
            'comment' => 'Mantap di Karang Tengah.',
        ])->assertCreated();
    }
}
