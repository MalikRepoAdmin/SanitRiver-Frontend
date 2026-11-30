<?php

namespace App\Http\Controllers;

use App\Services\SanitRiverApi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $summaryResponse = SanitRiverApi::client()->get('/dashboard-user');
        $summary = $summaryResponse->successful() ? $summaryResponse->json('data', []) : [];

        $latestResponse = SanitRiverApi::client()->get('/laporan-sungais/latest');
        $latestData = $latestResponse->successful() ? $latestResponse->json('data', []) : [];

        $data = [
            'sungaiCount'         => $summary['total_sungai'] ?? 0,
            'laporansungaiCount'  => $summary['total_laporan'] ?? 0,
            'userCount'           => $summary['total_user'] ?? 0,
            'laporansungaiLatest' => $latestData,
        ];

        if ($request->header('HX-Request')) {
            return view('spa.partials.index-content', $data);
        }

        return view('spa.index', $data);
    }
}