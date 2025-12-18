<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function getWeather(Request $request)
    {
        $user = $request->user(); 
        $lat = $request->lat;
        $lon = $request->lon;

        $apiKey = config('weather.key');
        $units = config('weather.units', 'metric');

        if ($lat && $lon) {
            $url = "https://api.openweathermap.org/data/2.5/weather?lat=$lat&lon=$lon&appid=$apiKey&units=$units";
        } else {
            
            $city = trim($user?->city ?? '');
            if ($city === '') {
                $city = config('weather.city');
            }

            $url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=$units";
        }

        $http = Http::when(app()->environment('local'), fn ($http) => $http->withoutVerifying());
        $response = $http->get($url);

        if ($response->failed()) {
            return response()->json(['error' => 'Unable to fetch weather data.'], 500);
        }

        $data = $response->json();

        $city = $data['name'] ?? $city;

        return [
            'city'  => $city,
            'temp'  => round($data['main']['temp']),
            'feels' => round($data['main']['feels_like']),
            'desc'  => $data['weather'][0]['description'],
            'icon'  => $data['weather'][0]['icon'],
        ];
    }

}

