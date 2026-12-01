<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use App\Models\BarberPortfolio;
use App\Models\Booking;
use App\Models\StoreSetting;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard(): JsonResponse
    {
        $today = Carbon::today();

        $todayRevenue = (int) Booking::whereDate('booking_date', $today)
            ->where('order_status', 'completed')
            ->sum('total_price');

        $activeBookingsCount = Booking::whereIn('order_status', ['received', 'on_trip', 'arrived'])
            ->count();

        $readyBarbersCount = Barber::where('is_active', true)
            ->where('status', 'ready')
            ->count();

        $bookings = Booking::with(['barber:id,name,initials', 'service:id,name,duration_minutes'])
            ->withCount('messages')
            ->latest()
            ->limit(25)
            ->get();

        $barbers = Barber::where('is_active', true)
            ->with('portfolios')
            ->orderBy('id')
            ->get(['id', 'name', 'initials', 'role_title', 'status', 'rating', 'total_cuts']);

        return response()->json([
            'status' => 'success',
            'data' => [
                'stats' => [
                    'today_revenue' => $todayRevenue,
                    'active_bookings' => $activeBookingsCount,
                    'ready_barbers' => $readyBarbersCount,
                ],
                'settings' => StoreSetting::current(),
                'bookings' => $bookings,
                'barbers' => $barbers,
            ],
        ]);
    }

    public function updateBarberStatus(Request $request, Barber $barber): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['ready', 'on_trip', 'busy', 'off'])],
        ]);

        $barber->update(['status' => $validated['status']]);

        return response()->json([
            'status' => 'success',
            'data' => $barber,
        ]);
    }

    public function updateSettings(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'store_name' => ['sometimes', 'string', 'max:150'],
            'base_area' => ['sometimes', 'string', 'max:150'],
            'shipping_base_fee' => ['required', 'integer', 'min:0'],
            'shipping_per_km_fee' => ['required', 'integer', 'min:0'],
            'free_shipping_radius_km' => ['required', 'numeric', 'min:0', 'max:20'],
        ]);

        $setting = StoreSetting::current();
        $setting->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Pengaturan ongkir & store diperbarui.',
            'data' => $setting->fresh(),
        ]);
    }

    public function addPortfolio(Request $request, Barber $barber): JsonResponse
    {
        $validated = $request->validate([
            'style_name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:300'],
            'image_url' => ['nullable', 'url', 'max:500'],
        ]);

        $portfolio = BarberPortfolio::create([
            'barber_id' => $barber->id,
            ...$validated,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Model cukuran berhasil ditambahkan ke portofolio kapster.',
            'data' => $portfolio,
        ], 201);
    }
}
