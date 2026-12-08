<?php

namespace App\Http\Controllers;

use App\Services\SanitRiverApi;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $client = SanitRiverApi::client();

        // 1. Panggil endpoint statistik admin sesuai routes/api.php Backend
        $resAdmin = $client->get('/admin/dashboard-admin');

        if ($resAdmin->successful()) {
            $data = $resAdmin->json('data', []);

            return view('admin.dashboard', [
                'totalUsers'    => $data['total_user'] ?? 0,
                'totalSungai'   => $data['total_sungai'] ?? 0,
                'totalTercemar' => $data['total_laporan'] ?? 0,
            ]);
        }
    }
}