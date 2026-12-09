<?php

namespace App\Http\Controllers;

use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class LocationLookupController extends Controller
{
    public function search(Request $request, RateLimiter $rateLimiter): JsonResponse
    {
        $query = trim($request->validate([
            'query' => ['required', 'string', 'min:3', 'max:160'],
        ])['query']);
        $cacheKey = 'location-geocode:search:'.hash('sha256', mb_strtolower($query));

        if (($cachedResults = Cache::get($cacheKey)) !== null) {
            return response()->json($cachedResults);
        }

        if (! $rateLimiter->attempt('location-geocode:nominatim', 1, static fn (): bool => true, 1)) {
            return response()->json(['message' => 'Address lookup is busy. Please wait a moment and try again.'], 429)
                ->header('Retry-After', (string) max(1, $rateLimiter->availableIn('location-geocode:nominatim')));
        }

        try {
            $response = Http::connectTimeout(3)
                ->timeout(5)
                ->withHeaders(['User-Agent' => 'NAPMonitoringSystem/1.0'])
                ->get('https://nominatim.openstreetmap.org/search', [
                    'format' => 'jsonv2',
                    'q' => $query,
                    'limit' => 5,
                ]);
        } catch (ConnectionException) {
            return response()->json(['message' => 'Address search is unavailable right now.'], 503);
        }

        if (! $response->successful()) {
            return response()->json(['message' => 'Address search is unavailable right now.'], 503);
        }

        $results = collect($response->json())
            ->map(fn (array $result): array => [
                'label' => $result['display_name'] ?? '',
                'latitude' => $result['lat'] ?? null,
                'longitude' => $result['lon'] ?? null,
            ])
            ->filter(fn (array $result): bool => $result['label'] !== '' && is_numeric($result['latitude']) && is_numeric($result['longitude']))
            ->values()
            ->all();

        Cache::put($cacheKey, $results, now()->addDays(30));

        return response()->json($results);
    }

    public function reverse(Request $request, RateLimiter $rateLimiter): JsonResponse
    {
        $coordinates = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);
        $latitude = number_format((float) $coordinates['latitude'], 6, '.', '');
        $longitude = number_format((float) $coordinates['longitude'], 6, '.', '');
        $cacheKey = "location-geocode:reverse:{$latitude}:{$longitude}";

        if (($cachedAddress = Cache::get($cacheKey)) !== null) {
            return response()->json(['address' => $cachedAddress]);
        }

        if (! $rateLimiter->attempt('location-geocode:nominatim', 1, static fn (): bool => true, 1)) {
            return response()->json(['message' => 'Address lookup is busy. Please wait a moment and try again.'], 429)
                ->header('Retry-After', (string) max(1, $rateLimiter->availableIn('location-geocode:nominatim')));
        }

        try {
            $response = Http::connectTimeout(3)
                ->timeout(5)
                ->withHeaders(['User-Agent' => 'NAPMonitoringSystem/1.0'])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'jsonv2',
                    'lat' => $latitude,
                    'lon' => $longitude,
                ]);
        } catch (ConnectionException) {
            return response()->json(['message' => 'Address lookup is unavailable right now.'], 503);
        }

        if (! $response->successful()) {
            return response()->json(['message' => 'Address lookup is unavailable right now.'], 503);
        }

        $address = $response->json('display_name');

        if (! is_string($address) || $address === '') {
            return response()->json(['message' => 'No address was found for this map location.'], 404);
        }

        Cache::put($cacheKey, $address, now()->addDays(30));

        return response()->json(['address' => $address]);
    }
}
