<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSiteRequest;
use App\Http\Requests\UpdateSiteRequest;
use App\Models\Site;
use App\Services\WeatherService;
use App\Services\SiteStatusService;
use Illuminate\Http\RedirectResponse;

class SiteController extends Controller
{

    public function __construct(
        public WeatherService $weatherService,
        public SiteStatusService $siteStatusService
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

        $site->status = $this->siteStatusService->getSiteStatus($site);

        return view('pages.site.show', compact('site'));
    }

    public function create()
    {
        return view('pages.site.create');
    }

    public function store(StoreSiteRequest $request): RedirectResponse
    {
        Site::create($request->validated());

        return redirect()->route('sites.index');
    }

    public function edit(Site $site)
    {
        return view('pages.site.edit', compact('site'));
    }

    public function update(UpdateSiteRequest $request, Site $site): RedirectResponse
    {
        $site->update($request->validated());

        return redirect()->route('sites.index');
    }
}
