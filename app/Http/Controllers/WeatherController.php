<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\HttpClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function getWeather(Request $request)
    {
        $coordinates = $request->validate([
            'lat' => ['required_with:lon', 'numeric', 'between:-90,90'],
            'lon' => ['required_with:lat', 'numeric', 'between:-180,180'],
        ]);
        $city = trim($request->user()?->city ?? '') ?: config('weather.city');
        $unit = config('weather.units') === 'imperial' ? 'fahrenheit' : 'celsius';

        // The local PHP server handles one request at a time. Avoid repeatedly
        // waiting on an offline provider while other pages are waiting to load.
        $failureKey = 'weather:unavailable:'.sha1(json_encode([$city, $coordinates, $unit]));
        if (Cache::has($failureKey)) {
            return response()->json(['error' => 'Weather is temporarily unavailable.'], 503);
        }

        try {
            $place = isset($coordinates['lat'])
                ? ['name' => 'Current location', 'latitude' => $coordinates['lat'], 'longitude' => $coordinates['lon']]
                : $this->findCity($city);

            if (!$place) {
                return response()->json(['error' => 'City not found. Check your profile city.'], 422);
            }

            $key = 'weather:current:'.implode(':', [$place['latitude'], $place['longitude'], $unit]);
            $current = Cache::remember($key, now()->addMinutes(10), function () use ($place, $unit) {
                return Http::connectTimeout(1)->timeout(2)->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => $place['latitude'],
                    'longitude' => $place['longitude'],
                    'current' => 'temperature_2m,weather_code,is_day',
                    'temperature_unit' => $unit,
                ])->throw()->json('current');
            });
        } catch (HttpClientException $e) {
            Cache::put($failureKey, true, now()->addSeconds(20));
            report($e);
            return response()->json(['error' => 'Weather is temporarily unavailable.'], 503);
        }

        if (!is_numeric($current['temperature_2m'] ?? null)) {
            return response()->json(['error' => 'Weather is temporarily unavailable.'], 503);
        }

        [$description, $icon] = match ((int) ($current['weather_code'] ?? -1)) {
            0 => !empty($current['is_day']) ? ['Clear', '☀️'] : ['Clear', '🌙'],
            1, 2 => ['Partly cloudy', '🌤️'],
            3 => ['Overcast', '☁️'],
            45, 48 => ['Fog', '🌫️'],
            51, 53, 55, 56, 57 => ['Drizzle', '🌦️'],
            61, 63, 65, 66, 67, 80, 81, 82 => ['Rain', '🌧️'],
            71, 73, 75, 77, 85, 86 => ['Snow', '🌨️'],
            95, 96, 99 => ['Thunderstorms', '⛈️'],
            default => ['Current temperature', '🌡️'],
        };

        return response()->json([
            'city' => $place['name'],
            'temp' => round($current['temperature_2m']),
            'unit' => $unit === 'fahrenheit' ? '°F' : '°C',
            'desc' => $description,
            'icon' => $icon,
        ]);
    }

    private function findCity(string $city): ?array
    {
        return Cache::remember('weather:city:'.sha1(mb_strtolower($city)), now()->addDays(7), function () use ($city) {
            return Http::connectTimeout(1)->timeout(2)->get('https://geocoding-api.open-meteo.com/v1/search', [
                'name' => $city,
                'count' => 1,
                'language' => 'en',
            ])->throw()->json('results.0');
        });
    }
}
