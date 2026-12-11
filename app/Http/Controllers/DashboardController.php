<?php

namespace App\Http\Controllers;

use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Total registered users
        $totalUsers = User::count();

        // User registration trend - last 6 months
        $registrationTrend = [];

        for ($i = 5; $i >= 0; $i--) {

            $date = now()->subMonths($i);

            $total = User::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            $registrationTrend[] = [
                'month' => $date->format('M'),
                'total' => $total,
            ];
        }

        // Latest 10 registered users
        $recentUsers = User::latest('created_at')
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'totalUsers',
            'registrationTrend',
            'recentUsers'
        ));
    }
}