<?php

namespace App\Http\Controllers;

use App\Services\SanitRiverApi;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminSungaiController extends Controller
{
    public function index(Request $request)
    {
        $page    = max(1, (int) $request->query('page', 1));
        $perPage = 15;
        $search  = trim((string) $request->query('search', ''));

        $response = SanitRiverApi::client()->get('/sungais', [
            'page'   => $page,
            'search' => $search,
        ]);

        $rawData = $response->successful() ? $response->json('data', []) : [];

        // Cek apakah response Backend sudah berbentuk Paginator Laravel (punya key 'current_page' & 'data')
        if (isset($rawData['current_page'], $rawData['data'])) {
            $items   = $rawData['data'];
            $total   = $rawData['total'] ?? count($items);
            $perPage = $rawData['per_page'] ?? $perPage;
            $page    = $rawData['current_page'];
        } else {
            // Jika Backend mengembalikan seluruh array sekaligus, filter & paginasi di Frontend
            $allItems = is_array($rawData) ? $rawData : [];

            if ($search !== '') {
                $keyword  = mb_strtolower($search);
                $allItems = array_values(array_filter($allItems, function ($item) use ($keyword) {
                    $haystack = mb_strtolower(
                        ($item['nama_sungai'] ?? '') . ' ' .
                            ($item['alamat'] ?? $item['lokasi'] ?? '')
                    );
                    return str_contains($haystack, $keyword);
                }));
            }

            $total  = count($allItems);
            $offset = ($page - 1) * $perPage;
            $items  = array_slice($allItems, $offset, $perPage);
        }

        $sungais = (new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $page,
            [
                'path'  => $request->url(),
                'query' => $request->query(),
            ]
        ))->withQueryString();

        return view('admin.sungai.index', [
            'sungais' => $sungais,
            'search'  => $search,
        ]);
    }

    public function create()
    {
        return view('admin.sungai.create');
    }

    public function store(Request $request)
    {
        $response = SanitRiverApi::client()->post('/sungais', $request->except('_token'));

        if ($response->successful()) {
            return redirect()->route('admin.sungai.index')->with('success', 'Data sungai berhasil ditambahkan.');
        }

        return back()
            ->withInput()
            ->withErrors($response->json('errors', ['error' => $response->json('message', 'Gagal menambahkan data sungai.')]));
    }

    public function edit($id)
    {
        $response = SanitRiverApi::client()->get("/sungais/{$id}");
        $raw      = $response->successful() ? $response->json('data', []) : [];
        $sungai   = isset($raw['sungai']) && is_array($raw['sungai']) ? $raw['sungai'] : $raw;

        if (empty($sungai)) {
            $sungai = ['sungai_id' => $id];
        }

        return view('admin.sungai.edit', compact('sungai'));
    }

    public function update(Request $request, $id)
    {
        $response = SanitRiverApi::client()->patch("/sungais/{$id}", $request->except(['_token', '_method']));

        if ($response->successful()) {
            return redirect()->route('admin.sungai.index')->with('success', 'Data sungai berhasil diperbarui.');
        }

        return back()
            ->withInput()
            ->withErrors($response->json('errors', ['error' => $response->json('message', 'Gagal memperbarui data sungai.')]));
    }

    public function destroy($id)
    {
        $response = SanitRiverApi::client()->delete("/sungais/{$id}");

        if ($response->successful()) {
            return redirect()->route('admin.sungai.index')->with('success', 'Data sungai berhasil dihapus.');
        }

        return back()->withErrors(['error' => $response->json('message', 'Gagal menghapus data sungai.')]);
    }
}
