<?php

namespace App\Http\Controllers;

use App\Services\SanitRiverApi;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $response = SanitRiverApi::client()->get('/admin/users');
        $rawData  = $response->successful() ? $response->json('data', []) : [];
        $users    = $rawData['data'] ?? $rawData;

        // Filter pencarian di Frontend (nama, username, email, atau domisili)
        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $keyword = mb_strtolower($search);
            $users = array_values(array_filter($users, function ($user) use ($keyword) {
                $haystack = mb_strtolower(
                    ($user['nama_lengkap'] ?? $user['name'] ?? '') . ' ' .
                        ($user['username'] ?? '') . ' ' .
                        ($user['email'] ?? '') . ' ' .
                        ($user['domisili'] ?? '')
                );
                return str_contains($haystack, $keyword);
            }));
        }

        return view('admin.user.index', [
            'users'  => $users,
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $response = SanitRiverApi::client()->post('/admin/users', $request->except('_token'));

        if ($response->successful()) {
            return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
        }

        return back()
            ->withInput($request->except('password', 'password_confirmation'))
            ->withErrors($response->json('errors', ['error' => $response->json('message', 'Gagal menambahkan user.')]));
    }

    public function edit($id)
    {
        $client   = SanitRiverApi::client();
        $response = $client->get("/admin/users/{$id}");
        $user     = [];

        if ($response->successful()) {
            $raw  = $response->json('data', []);
            // Tangani berbagai kemungkinan struktur response (langsung array user atau nested di key 'user')
            $user = isset($raw['user']) && is_array($raw['user']) ? $raw['user'] : $raw;
        }

        // Fallback: jika GET /admin/users/{id} gagal atau kosong, cari dari daftar GET /admin/users
        if (empty($user) || (!isset($user['username']) && !isset($user['email']))) {
            $listRes  = $client->get('/admin/users');
            $rawList  = $listRes->successful() ? $listRes->json('data', []) : [];
            $userList = $rawList['data'] ?? $rawList;

            $found = collect($userList)->first(function ($item) use ($id) {
                return (string) ($item['user_id'] ?? $item['id'] ?? '') === (string) $id;
            });

            if ($found) {
                $user = $found;
            }
        }

        if (empty($user)) {
            $user = ['user_id' => $id];
        }

        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        // Hapus password dari payload jika dikosongkan saat edit
        $payload = array_filter(
            $request->except(['_token', '_method']),
            fn($val) => $val !== null && $val !== ''
        );

        $response = SanitRiverApi::client()->patch("/admin/users/{$id}", $payload);

        if ($response->successful()) {
            return redirect()->route('admin.users.index')->with('success', 'Data user berhasil diperbarui.');
        }

        return back()
            ->withInput($request->except('password', 'password_confirmation'))
            ->withErrors($response->json('errors', ['error' => $response->json('message', 'Gagal memperbarui data user.')]));
    }

    public function destroy($id)
    {
        $response = SanitRiverApi::client()->delete("/admin/users/{$id}");

        if ($response->successful()) {
            return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
        }

        return back()->withErrors(['error' => $response->json('message', 'Gagal menghapus user.')]);
    }
}
