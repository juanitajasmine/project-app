<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hotel;

class HotelController extends Controller
{
    public function index()
    {
        // Ambil semua hotel beserta detailnya
        $hotels = Hotel::with('detail')->get();

        return view('hotel', compact('hotels'));
    }

    public function show($id)
    {
        // Ambil hotel berdasarkan id + relasi detail
        $hotel = Hotel::with('detail')->findOrFail($id);

        // Ambil 4 hotel lain (untuk rekomendasi di detail)
        $nearbyHotels = Hotel::with('detail')
                            ->where('id', '!=', $hotel->id)
                            ->limit(4)
                            ->get();

        return view('detail', compact('hotel', 'nearbyHotels'));
    }
}
