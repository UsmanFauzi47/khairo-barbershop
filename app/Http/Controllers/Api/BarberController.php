<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BarberController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Barber::query()
            ->where('is_active', true)
            ->with([
                'reviews' => fn ($q) => $q->latest()->limit(2),
                'portfolios' => fn ($q) => $q->latest(),
            ]);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $barbers = $query->orderByDesc('rating')->get();

        return response()->json([
            'status' => 'success',
            'data' => $barbers,
        ]);
    }

    public function show(Barber $barber): JsonResponse
    {
        $barber->load([
            'reviews' => fn ($q) => $q->latest()->limit(10),
            'portfolios' => fn ($q) => $q->latest(),
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $barber,
        ]);
    }

    public function availability(Request $request, Barber $barber): JsonResponse
    {
        $date = $request->query('date', Carbon::today()->format('Y-m-d'));

        $slots = $barber->slots()
            ->whereDate('date', $date)
            ->orderBy('start_time')
            ->get();

        return response()->json([
            'status' => 'success',
            'barber' => $barber->only(['id', 'name', 'initials', 'role_title', 'status']),
            'date' => $date,
            'data' => $slots,
        ]);
    }

    public function reviews(Barber $barber): JsonResponse
    {
        $reviews = $barber->reviews()->latest()->get();

        return response()->json([
            'status' => 'success',
            'barber_id' => $barber->id,
            'rating' => $barber->rating,
            'total_reviews' => $barber->total_reviews,
            'data' => $reviews,
        ]);
    }
}
