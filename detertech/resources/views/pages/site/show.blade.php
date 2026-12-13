@extends('layouts.app')

@section('title', $site->name)

@section('content')
    <div class="mb-6">
        <a href="{{ route('sites.index') }}" class="text-sm text-slate-600 hover:text-slate-900">&larr; Back to sites</a>
        <h1 class="mt-3 text-3xl font-semibold">{{ $site->name }}</h1>
    </div>

    <div class="flex">
        <div id="map" class="h-96 w-full rounded-lg"></div>

        <div class="flex justify-center items-center w-2/3 h-64 ">
            <dl class="max-w-xl divide-y divide-slate-200 rounded-lg border border-slate-200 bg-white px-6">
                <div class="flex justify-between gap-4 py-4">
                    <dt class="font-medium">Latitude</dt>
                    <dd class="text-slate-600">{{ $site->latitude }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-4">
                    <dt class="font-medium">Longitude</dt>
                    <dd class="text-slate-600">{{ $site->longitude }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-4">
                    <dt class="font-medium">Temperature</dt>
                    <dd class="text-slate-600">{{ $site->weatherData['current']['temperature_2m'] }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-4">
                    <dt class="font-medium">Precipitation Probability</dt>
                    <dd class="text-slate-600">{{ $site->weatherData['current']['precipitation_probability'] }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-4">
                    <dt class="font-medium">Visibility</dt>
                    <dd class="text-slate-600">{{ $site->weatherData['current']['visibility'] }} {{ $site->weatherData['current_units']['visibility'] }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-4">
                    <dt class="font-medium">Cloud cover</dt>
                    <dd class="text-slate-600">{{ $site->weatherData['current']['cloud_cover'] }} {{ $site->weatherData['current_units']['cloud_cover'] }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-4">
                    <dt class="font-medium">Wind Speed</dt>
                    <dd class="text-slate-600">{{ $site->weatherData['current']['wind_speed_10m'] }} {{ $site->weatherData['current_units']['wind_speed_10m'] }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-4">
                    <dt class="font-medium">Wind Direction</dt>
                    <dd class="text-slate-600">
                    {{ $site->weatherData['current']['wind_direction_10m'] }}
                    {{ $site->weatherData['current_units']['wind_direction_10m'] }}

                    <x-heroicon-o-arrow-up class="h-5 w-5 text-red-500 rotate-{{ $site->weatherData['current']['corrected_wind_direction'] }}" />
                    </dd>
                </div>
            </dl>
        </div>
    </div>
    <a href="{{ route('sites.edit', $site) }}"
        class="mt-6 inline-flex rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
        Edit site
    </a>

    <script>
document.addEventListener('DOMContentLoaded', () => {
    const lat = {{ $site->latitude }};
    const lng = {{ $site->longitude }};

    const map = L.map('map').setView([lat, lng], 14);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    L.marker([lat, lng]).addTo(map);
});
</script>
@endsection