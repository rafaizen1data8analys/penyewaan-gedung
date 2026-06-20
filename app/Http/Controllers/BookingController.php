<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Gedung;
use App\Models\Lantai;

class BookingController extends Controller
{

    // tampil form booking
    public function create($id)
    {
        $lantai = Lantai::with('gedung')->findOrFail($id);

        return view('booking.create', compact('lantai'));
    }

    // simpan booking
    public function store(Request $request)
    {
        Booking::create([
            'user_id' => auth()->id(),
            'gedung_id' => $request->gedung_id,
            'lantai_id' => $request->lantai_id,
            'tanggal' => $request->tanggal,
            'status' => 'pending'
        ]);


        return redirect('/my-bookings')
            ->with(
                'success',
                'Booking berhasil! Menunggu konfirmasi admin.'
            );
    }

    // pelanggan lihat booking aktif (pending/approved)
    public function myBookings()
    {
        $bookings = Booking::with(['gedung', 'lantai'])
            ->where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'approved'])
            ->latest()
            ->get();

        return view('booking.my-bookings', compact('bookings'));
    }

    // riwayat booking (semua)
    public function riwayat()
    {
        $bookings = Booking::with('gedung')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('booking.riwayat', compact('bookings'));
    }

    // admin lihat semua booking
    public function index()
    {
        $bookings = Booking::with([
            'user',
            'gedung',
            'lantai'
        ])->latest()->get();

        return view(
            'admin.booking',
            compact('bookings')
        );
    }

    public function approve($id)
    {
        $booking = Booking::findOrFail($id);

        $booking->status = 'approved';

        $booking->save();

        return back()
            ->with(
                'success',
                'Booking berhasil diapprove'
            );
    }

    public function reject($id)
    {
        $booking = Booking::findOrFail($id);

        $booking->status = 'rejected';

        $booking->save();

        return back()
            ->with(
                'success',
                'Booking berhasil ditolak'
            );
    }
}
