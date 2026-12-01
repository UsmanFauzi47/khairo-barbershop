<?php

namespace Database\Seeders;

use App\Models\Barber;
use App\Models\BarberPortfolio;
use App\Models\Booking;
use App\Models\Review;
use App\Models\Service;
use App\Models\Slot;
use App\Models\StoreSetting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KhairoSeeder extends Seeder
{
    public function run(): void
    {
        if (Service::count() > 0) {
            return;
        }

        StoreSetting::create([
            'store_name' => 'Khairo Barbershop — Karang Tengah',
            'base_area' => 'Karang Tengah, Tangerang',
            'shipping_base_fee' => 10000,
            'shipping_per_km_fee' => 3000,
            'free_shipping_radius_km' => 0,
            'store_latitude' => -6.2125000,
            'store_longitude' => 106.7120000,
        ]);

        $customer = User::create([
            'name' => 'Fauzi Rahman',
            'email' => 'fauzi@khairobarbershop.test',
            'phone' => '081234567890',
            'role' => 'customer',
            'address' => 'Jl. Raden Saleh No. 18, Karang Tengah, Kota Tangerang',
            'latitude' => -6.2180000,
            'longitude' => 106.7155000,
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Admin Store Khairo',
            'email' => 'admin@khairobarbershop.test',
            'phone' => '081111222333',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $services = [
            // Services / Treatment (Mulai dari harga, menyesuaikan panjang & pendeknya rambut)
            [
                'name' => 'Haircut',
                'slug' => 'haircut',
                'category' => 'service',
                'description' => 'Potong rambut presisi sesuai bentuk wajah dan konsultasi gaya. Harga menyesuaikan panjang & pendeknya rambut.',
                'duration_minutes' => 45,
                'price' => 30000,
                'is_starting_price' => true,
                'is_popular' => false,
                'sort_order' => 1,
            ],
            [
                'name' => 'Haircut & Wash',
                'slug' => 'haircut-wash',
                'category' => 'service',
                'description' => 'Potong rambut lengkap plus keramas bersih dan styling akhir. Harga menyesuaikan panjang & pendeknya rambut.',
                'duration_minutes' => 55,
                'price' => 40000,
                'is_starting_price' => true,
                'is_popular' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Colour Black',
                'slug' => 'colour-black',
                'category' => 'service',
                'description' => 'Pewarnaan rambut hitam alami untuk menutupi uban atau meratakan warna rambut.',
                'duration_minutes' => 45,
                'price' => 40000,
                'is_starting_price' => true,
                'is_popular' => false,
                'sort_order' => 3,
            ],
            [
                'name' => 'Full Colour',
                'slug' => 'full-colour',
                'category' => 'service',
                'description' => 'Pewarnaan rambut menyeluruh (bleaching & fashion color). Harga menyesuaikan panjang rambut.',
                'duration_minutes' => 90,
                'price' => 200000,
                'is_starting_price' => true,
                'is_popular' => false,
                'sort_order' => 4,
            ],
            [
                'name' => 'High Light Colour',
                'slug' => 'highlight-colour',
                'category' => 'service',
                'description' => 'Pewarnaan highlight berdimensi untuk tampilan modern tanpa mewarnai seluruh rambut.',
                'duration_minutes' => 75,
                'price' => 150000,
                'is_starting_price' => true,
                'is_popular' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'Creambath',
                'slug' => 'creambath',
                'category' => 'service',
                'description' => 'Perawatan nutrisi rambut dan pijat relaksasi kulit kepala agar rambut tetap sehat & lembut.',
                'duration_minutes' => 45,
                'price' => 45000,
                'is_starting_price' => true,
                'is_popular' => false,
                'sort_order' => 6,
            ],
            [
                'name' => 'Shaving',
                'slug' => 'shaving',
                'category' => 'service',
                'description' => 'Cukur rapi jenggot, kumis, dan jambang menggunakan pisau steril.',
                'duration_minutes' => 25,
                'price' => 15000,
                'is_starting_price' => true,
                'is_popular' => false,
                'sort_order' => 7,
            ],
            [
                'name' => 'Perming',
                'slug' => 'perming',
                'category' => 'service',
                'description' => 'Pengeritingan / wave styling rambut tahan lama. Harga menyesuaikan panjang & ketebalan rambut.',
                'duration_minutes' => 120,
                'price' => 300000,
                'is_starting_price' => true,
                'is_popular' => false,
                'sort_order' => 8,
            ],
            [
                'name' => 'Gimbal',
                'slug' => 'gimbal',
                'category' => 'service',
                'description' => 'Pengerjaan gaya rambut dreadlock / gimbal oleh spesialis. Harga menyesuaikan panjang rambut.',
                'duration_minutes' => 180,
                'price' => 800000,
                'is_starting_price' => true,
                'is_popular' => false,
                'sort_order' => 9,
            ],
            // Grooming & Styling Products (Add-on)
            [
                'name' => 'Hairtonic',
                'slug' => 'hairtonic',
                'category' => 'product',
                'description' => 'Hair tonic penyegar & penguat akar rambut untuk pemakaian harian.',
                'duration_minutes' => 0,
                'price' => 30000,
                'is_starting_price' => false,
                'is_popular' => false,
                'sort_order' => 10,
            ],
            [
                'name' => 'Powder Hair Styling',
                'slug' => 'powder-hair-styling',
                'category' => 'product',
                'description' => 'Bedak styling rambut untuk volume instan dan hasil matte natural.',
                'duration_minutes' => 0,
                'price' => 35000,
                'is_starting_price' => false,
                'is_popular' => false,
                'sort_order' => 11,
            ],
            [
                'name' => 'Pomade Spray',
                'slug' => 'pomade-spray',
                'category' => 'product',
                'description' => 'Pomade bentuk spray yang praktis, ringan, dan mudah diratakan.',
                'duration_minutes' => 0,
                'price' => 35000,
                'is_starting_price' => false,
                'is_popular' => false,
                'sort_order' => 12,
            ],
            [
                'name' => 'Pomade Matte Clay',
                'slug' => 'pomade-matte-clay',
                'category' => 'product',
                'description' => 'Clay dengan hold kuat dan hasil akhir dry matte tanpa kilap.',
                'duration_minutes' => 0,
                'price' => 40000,
                'is_starting_price' => false,
                'is_popular' => true,
                'sort_order' => 13,
            ],
            [
                'name' => 'Pomade Water Based',
                'slug' => 'pomade-water-based',
                'category' => 'product',
                'description' => 'Pomade berbasis air dengan kilau rapi dan mudah dibilas.',
                'duration_minutes' => 0,
                'price' => 30000,
                'is_starting_price' => false,
                'is_popular' => false,
                'sort_order' => 14,
            ],
        ];

        $createdServices = [];
        foreach ($services as $svc) {
            $createdServices[$svc['slug']] = Service::create($svc);
        }

        $rian = Barber::create([
            'name' => 'Mas Rian',
            'initials' => 'MR',
            'role_title' => 'Master Barber',
            'experience_years' => 6,
            'specialty' => 'Fade Master, Taper & French Crop',
            'bio' => 'Spesialis potongan Fade presisi, Taper, dan Scissor Work klasik di store Karang Tengah. Lebih dari 2.400 haircut terselesaikan.',
            'vehicle_model' => 'Honda Vario',
            'vehicle_plate' => 'B 4123 SKH',
            'status' => 'ready',
            'rating' => 4.90,
            'total_reviews' => 248,
            'total_cuts' => 2400,
            'latitude' => -6.2125000,
            'longitude' => 106.7120000,
            'is_active' => true,
        ]);

        $dimas = Barber::create([
            'name' => 'Mas Dimas',
            'initials' => 'MD',
            'role_title' => 'Senior Stylist',
            'experience_years' => 4,
            'specialty' => 'Classic Cut, Two-Block & Hot Shave',
            'bio' => 'Ahli classic barbering, two-block Korea, dan beard grooming rapi di area Karang Tengah & sekitar.',
            'vehicle_model' => 'Yamaha NMAX',
            'vehicle_plate' => 'B 5891 KHR',
            'status' => 'ready',
            'rating' => 4.80,
            'total_reviews' => 192,
            'total_cuts' => 1650,
            'latitude' => -6.2150000,
            'longitude' => 106.7105000,
            'is_active' => true,
        ]);

        $portfolios = [
            [$rian->id, 'Low Drop Fade', 'Fade', 'Gradasi halus di samping dengan volume natural di atas, rapi untuk harian maupun kerja.'],
            [$rian->id, 'Textured French Crop', 'Crop', 'Poni pendek bertekstur dengan taper bersih di sisi samping, cocok untuk rambut lurus/ikal.'],
            [$rian->id, 'Mid Taper & Line Up', 'Taper', 'Garis hairline tegas dengan transisi lembut di bagian pelipis dan tengkuk.'],
            [$dimas->id, 'Classic Side Part', 'Classic', 'Belah samping rapi ala gentleman modern, mudah ditata dengan pomade water-based.'],
            [$dimas->id, 'Two-Block Korean Cut', 'Modern', 'Layer ringan bagian atas dengan sisi samping tipis rapi, tampilan fresh dan muda.'],
            [$dimas->id, 'Executive Slick Back', 'Classic', 'Gaya sisir ke belakang dengan beard trim presisi untuk tampilan formal.'],
        ];

        foreach ($portfolios as [$barberId, $styleName, $category, $desc]) {
            BarberPortfolio::create([
                'barber_id' => $barberId,
                'style_name' => $styleName,
                'category' => $category,
                'description' => $desc,
            ]);
        }

        $timeSlots = [
            ['09:00:00', '09:45:00'],
            ['10:30:00', '11:15:00'],
            ['12:00:00', '12:45:00'],
            ['13:30:00', '14:15:00'],
            ['15:00:00', '15:45:00'],
            ['16:30:00', '17:15:00'],
            ['19:00:00', '19:45:00'],
            ['20:30:00', '21:15:00'],
        ];

        foreach ([$rian, $dimas] as $barber) {
            for ($d = 0; $d < 4; $d++) {
                $date = Carbon::today()->addDays($d)->format('Y-m-d');
                foreach ($timeSlots as [$start, $end]) {
                    $status = 'ready';
                    if ($start === '12:00:00') {
                        $status = 'break';
                    } elseif ($d === 0 && $barber->id === $rian->id && in_array($start, ['09:00:00', '19:00:00'])) {
                        $status = 'booked';
                    } elseif ($d === 0 && $barber->id === $rian->id && $start === '15:00:00') {
                        $status = 'trip';
                    }

                    Slot::create([
                        'barber_id' => $barber->id,
                        'date' => $date,
                        'start_time' => $start,
                        'end_time' => $end,
                        'status' => $status,
                    ]);
                }
            }
        }

        $sampleBooking1 = Booking::create([
            'booking_code' => 'KHR-20261127-001',
            'user_id' => $customer->id,
            'barber_id' => $rian->id,
            'service_id' => $createdServices['haircut-wash']->id,
            'booking_mode' => 'express',
            'booking_date' => Carbon::today()->subDays(2)->format('Y-m-d'),
            'slot_time' => '10:30:00',
            'customer_name' => 'Bambang S.',
            'customer_phone' => '081298765432',
            'customer_address' => 'Komplek Metro Permata, Karang Tengah, Tangerang',
            'address_notes' => 'Pagar putih',
            'distance_km' => 1.5,
            'transport_fee' => 14500,
            'service_price' => 40000,
            'addons' => [['id' => $createdServices['pomade-water-based']->id, 'name' => 'Pomade Water Based', 'price' => 30000]],
            'addons_price' => 30000,
            'total_price' => 84500,
            'payment_method' => 'cod',
            'payment_status' => 'paid',
            'order_status' => 'completed',
            'eta_minutes' => 0,
        ]);

        Review::create([
            'booking_id' => $sampleBooking1->id,
            'barber_id' => $rian->id,
            'user_id' => $customer->id,
            'customer_name' => 'Bambang S.',
            'rating' => 5,
            'badges' => ['Potongan Sangat Rapi', 'Tepat Waktu', 'Alat Bersih & Steril'],
            'comment' => 'Fade-nya rapi banget, persis kayak di store Karang Tengah. Datang tepat waktu dan bawa matras sendiri.',
        ]);

        $sampleBooking2 = Booking::create([
            'booking_code' => 'KHR-20261122-002',
            'user_id' => $customer->id,
            'barber_id' => $dimas->id,
            'service_id' => $createdServices['creambath']->id,
            'booking_mode' => 'favorite',
            'booking_date' => Carbon::today()->subDays(7)->format('Y-m-d'),
            'slot_time' => '16:30:00',
            'customer_name' => 'Adrian P.',
            'customer_phone' => '081311223344',
            'customer_address' => 'Jl. Ciledug Raya No. 8, Karang Tengah',
            'address_notes' => 'Rumah sudut taman',
            'distance_km' => 2.0,
            'transport_fee' => 16000,
            'service_price' => 45000,
            'addons_price' => 0,
            'total_price' => 61000,
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'order_status' => 'completed',
            'eta_minutes' => 0,
        ]);

        Review::create([
            'booking_id' => $sampleBooking2->id,
            'barber_id' => $dimas->id,
            'user_id' => $customer->id,
            'customer_name' => 'Adrian P.',
            'rating' => 5,
            'badges' => ['Alat Bersih & Steril', 'Ramah & Sopan'],
            'comment' => 'Shaving-nya enak banget, pake handuk hangat dan alatnya steril. Gak perlu macet ke barbershop.',
        ]);
    }
}
