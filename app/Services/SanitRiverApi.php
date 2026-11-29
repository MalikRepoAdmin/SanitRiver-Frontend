<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class SanitRiverApi
{
    public static function client(): PendingRequest
    {
        $request = Http::baseUrl(config('services.sanitriver.url'))
            ->acceptJson()
            ->timeout(15);

        if (session()->has('api_token')) {
            $request->withToken(session('api_token'));
        }

        return $request;
    }
}