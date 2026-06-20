<?php

namespace App\Http\Controllers;

use App\Models\Gedung;
use App\Models\Lantai;
use App\Models\Booking;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $recentBookings = Booking::with([
            'user',
            'gedung',
            'lantai'
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'rejected' => Booking::where('status', 'rejected')->count(),
            'totalUser' => User::count(),
            'totalLantai' => Lantai::count(),
            'totalBooking' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'approved' => Booking::where('status', 'approved')->count(),
            'recentBookings' => $recentBookings
        ]);
    }

    public function pelanggan()
    {
        $pelanggans = User::where('role', 'pelanggan')
            ->withCount('bookings')
            ->latest()
            ->get();

        return view('admin.pelanggan', compact('pelanggans'));
    }

    public function laporan()
    {
        $bookings        = Booking::with('user', 'gedung', 'lantai')->latest()->get();
        $totalPendapatan = Booking::with('lantai')->where('status', 'approved')->get()->sum(fn($b) => $b->lantai->harga);
        $approved        = Booking::where('status', 'approved')->count();
        $rejected        = Booking::where('status', 'rejected')->count();
        $pending         = Booking::where('status', 'pending')->count();

        return view('admin.laporan', compact('bookings', 'totalPendapatan', 'approved', 'rejected', 'pending'));
    }

    public function pengaturan()
    {
        return view('admin.pengaturan');
    }
}
