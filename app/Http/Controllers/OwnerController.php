<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lantai;
use App\Models\Gedung;
use App\Models\User;

class OwnerController extends Controller
{
    public function index()
    {
        $totalLantai   = Lantai::count();
        $totalBooking  = Booking::count();
        $approved      = Booking::where('status', 'approved')->count();
        $rejected      = Booking::where('status', 'rejected')->count();
        $recentBookings = Booking::with('user', 'gedung')->latest()->take(5)->get();

        return view('owner.dashboard', compact(
            'totalLantai',
            'totalBooking',
            'approved',
            'rejected',
            'recentBookings'
        ));
    }

    public function statistik()
    {
        $totalGedung = Gedung::count();

        $totalLantai = Lantai::count();

        $totalBooking = Booking::count();

        $bookingPending = Booking::where(
            'status',
            'pending'
        )->count();

        $bookingApproved = Booking::where(
            'status',
            'approved'
        )->count();

        $totalPendapatan = Booking::where(
            'status',
            'approved'
        )
            ->with('lantai')
            ->get()
            ->sum(function ($booking) {

                return $booking->lantai
                    ? $booking->lantai->harga
                    : 0;
            });

        return view(
            'owner.statistik',
            compact(
                'totalGedung',
                'totalLantai',
                'totalBooking',
                'bookingPending',
                'bookingApproved',
                'totalPendapatan'
            )
        );
    }

    public function laporanBooking()
    {
        $query = Booking::with([
            'user',
            'gedung',
            'lantai'
        ])->latest();

        if (request('status')) {
            $query->where('status', request('status'));
        }

        $bookings = $query->get();

        return view(
            'owner.laporan-booking',
            compact('bookings')
        );
    }

    public function laporanPendapatan()
    {
        $approvedBookings = Booking::with([
            'gedung',
            'lantai',
            'user'
        ])
            ->where('status', 'approved')
            ->get();

        $totalPendapatan = $approvedBookings->sum(function ($b) {
            return $b->lantai ? $b->lantai->harga : 0;
        });

        $totalApproved = $approvedBookings->count();

        $rataRata = $totalApproved > 0
            ? $totalPendapatan / $totalApproved
            : 0;

        $pendingBookings = Booking::with([
            'gedung',
            'lantai'
        ])
            ->where('status', 'pending')
            ->get();

        $pendapatanPending = $pendingBookings->sum(function ($b) {
            return $b->lantai ? $b->lantai->harga : 0;
        });

        $totalPending = $pendingBookings->count();

        $pendapatanPerLantai = Lantai::all()
            ->map(function ($l) {

                $approved = Booking::where(
                    'lantai_id',
                    $l->id
                )
                    ->where('status', 'approved')
                    ->count();

                return [
                    'nama'   => $l->nama,
                    'lantai' => $l->nomor_lantai,
                    'jumlah' => $approved,
                    'total'  => $approved * $l->harga
                ];
            })
            ->filter(function ($row) {
                return $row['jumlah'] > 0;
            });

        return view(
            'owner.laporan-pendapatan',
            compact(
                'totalPendapatan',
                'totalApproved',
                'rataRata',
                'pendapatanPending',
                'totalPending',
                'pendapatanPerLantai'
            )
        );
    }

    public function gedung()
    {
        $lantais = Lantai::withCount('bookings')->get();

        return view('owner.gedung', compact('lantais'));
    }
}
