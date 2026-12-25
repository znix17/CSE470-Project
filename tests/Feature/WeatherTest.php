<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WeatherTest extends TestCase
{
    use RefreshDatabase;

    public function test_repeated_visits_during_a_provider_outage_skip_the_network_and_recover(): void
    {
        Http::fakeSequence()->pushStatus(503)->push(['current' => [
            'temperature_2m' => 24, 'weather_code' => 0, 'is_day' => 1,
        ]]);
        $this->actingAs(User::factory()->create());
        $url = '/weather?lat=23&lon=90';
        $this->getJson($url)->assertStatus(503);
        $this->getJson($url)->assertStatus(503);
        Http::assertSentCount(1);

        $this->travel(21)->seconds();
        $this->getJson($url)->assertOk()->assertJsonPath('temp', 24);
        Http::assertSentCount(2);
    }
}
