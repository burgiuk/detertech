<?php

namespace App\Http\Controllers;

use App\Services\WeatherService;
use Illuminate\Http\Request;
use App\Models\Site;

class SiteController extends Controller
{

    public function __construct(
        public WeatherService $weatherService
    )
    {
    }

    public function index()
    {
        return view('pages.site.index', ['sites' => Site::all()]);
    }

    public function show(Site $site)
    {

        $weatherData = $this->weatherService->getWeatherData([
            'latitude' => $site->latitude,
            'longitude' => $site->longitude,
        ]);

        $weatherData['current']['corrected_wind_direction'] = $this->weatherService->correctedWindDirection($weatherData['current']['wind_direction_10m']);

        $site->weatherData = $weatherData;

        return view('pages.site.show', compact('site'));
    }

    public function create()
    {
        return view('pages.site.create');
    }

    public function store(){

    }

    public function edit(Site $site)
    {
        return view('pages.site.edit', compact('site'));
    }

    public function update(Site $site, Request $request)
    {
        // Logic to update the site with the provided data
    }
}
