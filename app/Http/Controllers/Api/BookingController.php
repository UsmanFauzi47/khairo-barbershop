<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use App\Models\Booking;
use App\Models\BookingMessage;
use App\Models\Review;
use App\Models\Service;
use App\Models\Slot;
use App\Models\StoreSetting;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function settings(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => StoreSetting::current(),
        ]);
    }

    public function expressMatch(Request $request): JsonResponse
    {
        $setting = StoreSetting::current();
        $distanceKm = $request->filled('distance_km')
            ? max(0.5, (float) $request->query('distance_km'))
            : null;

        $lat = (float) $request->query('latitude', -6.2180);
        $lng = (float) $request->query('longitude', 106.7155);

        $barber = Barber::query()
            ->where('is_active', true)
            ->where('status', 'ready')
            ->with('portfolios')
            ->orderByDesc('rating')
            ->first();

        if (! $barber) {
            return response()->json([
                'status' => 'error',
                'message' => 'Saat ini belum ada kapster yang berstatus ready.',
            ], 404);
        }

        if ($distanceKm === null) {
            $distanceKm = $this->calculateDistanceKm(
                $lat,
                $lng,
                $barber->latitude ?? $setting->store_latitude,
                $barber->longitude ?? $setting->store_longitude
            );
        }

        $transportFee = $this->calculateTransportFee($distanceKm, $setting);
        $etaMinutes = max(10, (int) round($distanceKm * 6 + 5));

        return response()->json([
            'status' => 'success',
            'data' => [
                'barber' => $barber,
                'store' => $setting,
                'distance_km' => $distanceKm,
                'transport_fee' => $transportFee,
                'eta_minutes' => $etaMinutes,
            ],
        ]);
    }

    public function myBookings(Request $request): JsonResponse
    {
        $bookings = Booking::with(['barber:id,name,initials', 'service:id,name,price', 'review'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $bookings,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'addon_ids' => ['nullable', 'array'],
            'addon_ids.*' => ['integer', 'exists:services,id'],
            'barber_id' => ['nullable', 'exists:barbers,id'],
            'booking_mode' => ['required', Rule::in(['express', 'favorite'])],
            'booking_date' => ['nullable', 'date'],
            'slot_time' => ['nullable', 'string'],
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_address' => ['required', 'string'],
            'address_notes' => ['nullable', 'string'],
            'distance_km' => ['nullable', 'numeric', 'min:0.5', 'max:50'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'payment_method' => ['required', Rule::in(['cod', 'qris'])],
            'user_id' => ['nullable', 'exists:users,id'],
        ]);

        $setting = StoreSetting::current();
        $service = Service::findOrFail($validated['service_id']);
        $bookingDate = $validated['booking_date'] ?? Carbon::today()->format('Y-m-d');
        $slotTime = $validated['slot_time'] ?? Carbon::now()->addMinutes(15)->format('H:i:00');
        $authUserId = $request->user()?->id;

        return DB::transaction(function () use ($validated, $service, $bookingDate, $slotTime, $authUserId, $setting) {
            if ($validated['booking_mode'] === 'express' && empty($validated['barber_id'])) {
                $barber = Barber::query()
                    ->where('is_active', true)
                    ->where('status', 'ready')
                    ->orderByDesc('rating')
                    ->first();

                if (! $barber) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Tidak ada kapster ready untuk pemesanan express saat ini.',
                    ], 422);
                }
            } else {
                $barber = Barber::findOrFail($validated['barber_id']);
            }

            if (! empty($validated['slot_time'])) {
                $slot = Slot::query()
                    ->where('barber_id', $barber->id)
                    ->whereDate('date', $bookingDate)
                    ->where('start_time', $slotTime)
                    ->lockForUpdate()
                    ->first();

                if ($slot && $slot->status !== 'ready') {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Slot waktu yang dipilih sudah tidak tersedia.',
                    ], 422);
                }

                if ($slot) {
                    $slot->update(['status' => 'booked']);
                }
            }

            $distanceKm = isset($validated['distance_km'])
                ? round((float) $validated['distance_km'], 2)
                : $this->calculateDistanceKm(
                    (float) ($validated['latitude'] ?? -6.2180),
                    (float) ($validated['longitude'] ?? 106.7155),
                    $barber->latitude ?? $setting->store_latitude,
                    $barber->longitude ?? $setting->store_longitude
                );

            $addonItems = [];
            $addonsPrice = 0;
            if (! empty($validated['addon_ids'])) {
                $products = Service::whereIn('id', $validated['addon_ids'])
                    ->where('category', 'product')
                    ->get();
                foreach ($products as $prod) {
                    $addonItems[] = [
                        'id' => $prod->id,
                        'name' => $prod->name,
                        'price' => $prod->price,
                    ];
                    $addonsPrice += $prod->price;
                }
            }

            $transportFee = $this->calculateTransportFee($distanceKm, $setting);
            $totalPrice = $service->price + $addonsPrice + $transportFee;
            $etaMinutes = max(10, (int) round($distanceKm * 6 + 5));

            $bookingCode = 'KHR-' . Carbon::now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            $booking = Booking::create([
                'booking_code' => $bookingCode,
                'user_id' => $authUserId ?? ($validated['user_id'] ?? null),
                'barber_id' => $barber->id,
                'service_id' => $service->id,
                'booking_mode' => $validated['booking_mode'],
                'booking_date' => $bookingDate,
                'slot_time' => $slotTime,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_address' => $validated['customer_address'],
                'address_notes' => $validated['address_notes'] ?? null,
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'distance_km' => $distanceKm,
                'transport_fee' => $transportFee,
                'service_price' => $service->price,
                'addons' => $addonItems,
                'addons_price' => $addonsPrice,
                'total_price' => $totalPrice,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'unpaid',
                'order_status' => 'received',
                'eta_minutes' => $etaMinutes,
            ]);

            BookingMessage::create([
                'booking_id' => $booking->id,
                'sender_id' => null,
                'sender_role' => 'admin',
                'sender_name' => $barber->name . ' (Khairo)',
                'message' => 'Pesanan diterima! Saya sedang menyiapkan alat steril sebelum berangkat ke lokasi Anda.',
            ]);

            $booking->load(['barber', 'service']);

            return response()->json([
                'status' => 'success',
                'message' => 'Pemesanan Khairo Home Service berhasil dibuat.',
                'data' => $booking,
            ], 201);
        });
    }

    public function show(string $bookingCode): JsonResponse
    {
        $booking = Booking::query()
            ->with(['barber', 'service', 'review'])
            ->where('booking_code', $bookingCode)
            ->firstOrFail();

        return response()->json([
            'status' => 'success',
            'data' => $booking,
        ]);
    }

    public function updateStatus(Request $request, string $bookingCode): JsonResponse
    {
        $validated = $request->validate([
            'order_status' => ['required', Rule::in(['received', 'on_trip', 'arrived', 'completed', 'cancelled'])],
            'eta_minutes' => ['nullable', 'integer', 'min:0'],
            'payment_status' => ['nullable', Rule::in(['unpaid', 'paid'])],
        ]);

        $booking = Booking::where('booking_code', $bookingCode)->firstOrFail();
        $booking->update($validated);

        if ($validated['order_status'] === 'on_trip') {
            $booking->barber->update(['status' => 'on_trip']);
        } elseif (in_array($validated['order_status'], ['completed', 'cancelled'])) {
            $booking->barber->update(['status' => 'ready']);
            if ($validated['order_status'] === 'completed') {
                $booking->barber->increment('total_cuts');
                $booking->update(['payment_status' => 'paid', 'eta_minutes' => 0]);
            }
        }

        return response()->json([
            'status' => 'success',
            'data' => $booking->fresh(['barber', 'service']),
        ]);
    }

    public function submitReview(Request $request, string $bookingCode): JsonResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'badges' => ['nullable', 'array'],
            'badges.*' => ['string', 'max:60'],
            'comment' => ['nullable', 'string', 'max:1000'],
            'is_favorite' => ['nullable', 'boolean'],
        ]);

        $booking = Booking::with('barber')->where('booking_code', $bookingCode)->firstOrFail();

        if ($booking->review) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ulasan untuk pesanan ini sudah dikirim sebelumnya.',
            ], 422);
        }

        $review = DB::transaction(function () use ($validated, $booking) {
            $review = Review::create([
                'booking_id' => $booking->id,
                'barber_id' => $booking->barber_id,
                'user_id' => $booking->user_id,
                'customer_name' => $booking->customer_name,
                'rating' => $validated['rating'],
                'badges' => $validated['badges'] ?? [],
                'comment' => $validated['comment'] ?? null,
            ]);

            $barber = $booking->barber;
            $newTotal = $barber->total_reviews + 1;
            $newAvg = (($barber->rating * $barber->total_reviews) + $validated['rating']) / $newTotal;
            $barber->update([
                'rating' => round($newAvg, 2),
                'total_reviews' => $newTotal,
            ]);

            if (! empty($validated['is_favorite']) && $booking->user_id) {
                $booking->user->favoriteBarbers()->syncWithoutDetaching([$barber->id]);
            }

            return $review;
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Terima kasih atas ulasan Anda.',
            'data' => $review,
        ], 201);
    }

    public function messages(Request $request, string $bookingCode): JsonResponse
    {
        $booking = Booking::where('booking_code', $bookingCode)->firstOrFail();
        $user = $request->user();

        if (! $this->canAccessBooking($user, $booking)) {
            return response()->json(['status' => 'error', 'message' => 'Akses chat ditolak.'], 403);
        }

        $messages = $booking->messages()->orderBy('created_at')->get();

        return response()->json([
            'status' => 'success',
            'data' => $messages,
        ]);
    }

    public function sendMessage(Request $request, string $bookingCode): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $booking = Booking::where('booking_code', $bookingCode)->firstOrFail();
        $user = $request->user();

        if (! $this->canAccessBooking($user, $booking)) {
            return response()->json(['status' => 'error', 'message' => 'Akses chat ditolak.'], 403);
        }

        $msg = BookingMessage::create([
            'booking_id' => $booking->id,
            'sender_id' => $user->id,
            'sender_role' => $user->role,
            'sender_name' => $user->name,
            'message' => trim($validated['message']),
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $msg,
        ], 201);
    }

    private function canAccessBooking($user, Booking $booking): bool
    {
        if (! $user) {
            return false;
        }
        if (in_array($user->role, ['admin', 'barber'], true)) {
            return true;
        }

        return $booking->user_id === null || $booking->user_id === $user->id;
    }

    private function calculateDistanceKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round(max(0.5, $earthRadius * $c), 2);
    }

    private function calculateTransportFee(float $distanceKm, StoreSetting $setting): int
    {
        if ($setting->free_shipping_radius_km > 0 && $distanceKm <= $setting->free_shipping_radius_km) {
            return 0;
        }

        return (int) ($setting->shipping_base_fee + round($distanceKm * $setting->shipping_per_km_fee));
    }
}
