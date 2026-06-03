<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        return view('booking');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_booking' => 'required|date',
            'jam_booking' => 'required',
            'catatan' => 'nullable|string',
            'nama_customer' => 'required|string|max:255',
            'no_wa' => 'required|string|max:15',
            'email' => 'nullable|email',
            'provinsi' => 'required|string',
            'kota' => 'required|string',
            'kecamatan' => 'required|string',
            'kelurahan' => 'required|string',
            'kode_pos' => 'required|string|max:10',
            'alamat_lengkap' => 'required|string',
            'google_maps' => 'nullable|url',
        ]);

        try {
            // Jika user tidak login, gunakan user_id 1 (atau null)
            $validated['user_id'] = Auth::id() ?? null;
            $validated['status'] = 'pending';

            $booking = Booking::create($validated);

            return redirect()->route('booking.detail', $booking->id)
                ->with('success', 'Data booking berhasil disimpan');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function detail($id)
    {
        $booking = Booking::findOrFail($id);
        return view('booking_detail', compact('booking'));
    }

    public function payment(Request $request)
    {
        $request->validate([
            'metode_pembayaran' => 'required',
        ]);

        $metode = $request->metode_pembayaran;

        return redirect()->route('booking.success')
            ->with('metode', $metode);
    }

    public function success()
    {
        return view('booking_success');
    }
}