<?php

namespace App\Http\Controllers;

use App\Services\SanitRiverApi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $endpoint = $request->filled('search') ? '/laporan-sungais/search' : '/laporan-sungais';
        $response = SanitRiverApi::client()->get($endpoint, [
            'search' => $request->query('search'),
        ]);

        $rawData = $response->successful() ? $response->json('data', []) : [];
        // Tangani baik respons paginated (data.data) maupun array langsung (data)
        $laporansungais = isset($rawData['data']) && is_array($rawData['data'])
            ? $rawData['data']
            : (is_array($rawData) ? $rawData : []);

        $data = ['laporansungais' => $laporansungais];

        if ($request->header('HX-Request')) {
            return view('spa.partials.laporan-content', $data);
        }

        return view('spa.laporan-sungai', $data);
    }

    public function create(Request $request, $id)
    {
        $response = SanitRiverApi::client()->get("/sungais/{$id}");
        $apiSungai = $response->successful() ? $response->json('data', []) : [];

        $sungai = [
            'nama_sungai' => $apiSungai['nama_sungai'] ?? $request->query('nama', 'Aliran Sungai #' . $id),
            'alamat'      => $apiSungai['alamat'] ?? $request->query('alamat', 'Wilayah tidak diketahui'),
        ];

        $data = [
            'sungaiId' => $id,
            'sungai'   => $sungai,
        ];

        if ($request->header('HX-Request')) {
            return view('spa.partials.create-laporan-content', $data);
        }

        return view('spa.create-laporan', $data);
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $userId = session('auth_user.id') ?? session('auth_user.user_id');

        $response = SanitRiverApi::client()->post('/laporan-sungais', [
            'sungai_id' => $id,
            'user_id'   => $userId,
            'status'    => $request->input('status'),
        ]);

        if ($response->successful()) {
            session()->flash('success', 'Laporan sanitasi sungai berhasil dikirim!');

            if ($request->header('HX-Request')) {
                return response($this->index($request)->render())
                    ->header('HX-Push-Url', route('sungai.laporan'));
            }

            return redirect()->route('sungai.laporan');
        }

        $errorMsg = $response->json('message')
            ?? ('Server Backend merespons status ' . $response->status() . ': ' . $response->body());

        if ($request->header('HX-Request')) {
            $sungai = [
                'nama_sungai' => $request->input('nama_sungai', 'Aliran Sungai #' . $id),
                'alamat'      => $request->input('alamat', 'Wilayah tidak diketahui'),
            ];

            return view('spa.partials.create-laporan-content', [
                'sungaiId' => $id,
                'sungai'   => $sungai,
                'apiError' => $errorMsg,
            ]);
        }

        return back()->withErrors(['status' => $errorMsg])->withInput();
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|string']);

        SanitRiverApi::client()->patch("/laporan-sungais/{$id}", [
            'status' => $request->input('status'),
        ]);

        return $this->index($request);
    }

    public function destroy(Request $request, $id)
    {
        SanitRiverApi::client()->delete("/laporan-sungais/{$id}");

        return $this->index($request);
    }
}
