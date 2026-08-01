<?php

namespace App\Http\Controllers;

use App\Models\category;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the dashboard view.
     */
    public function show(): View
    {
        // Get total fields
        $totalFields = category::count();
        
        // Get total bookings (simulasi dari booking field)
        $totalBookings = category::sum('booking') ?? 0;
        
        // Get today's bookings (simulasi)
        $bookingsToday = 0;
        
        // Get total revenue
        $totalRevenue = 'Rp ' . number_format(category::sum('harga_sewa') * 2 ?? 0, 0, ',', '.');
        
        // Get recent bookings (simulasi data)
        $recentBookings = [
            (object)[
                'field_name' => 'Lapangan A',
                'user_name' => 'Budi Santoso',
                'price' => 'Rp 150.000',
                'date' => now()->subDay()->format('d M')
            ],
            (object)[
                'field_name' => 'Lapangan B',
                'user_name' => 'Siti Nurhaliza',
                'price' => 'Rp 200.000',
                'date' => now()->subDay(2)->format('d M')
            ],
            (object)[
                'field_name' => 'Lapangan C',
                'user_name' => 'Ahmad Wijaya',
                'price' => 'Rp 180.000',
                'date' => now()->subDay(3)->format('d M')
            ],
        ];

        return view('dashboard', [
            'totalFields' => $totalFields,
            'totalBookings' => $totalBookings,
            'bookingsToday' => $bookingsToday,
            'totalRevenue' => $totalRevenue,
            'recentBookings' => $recentBookings,
        ]);
    }
}
