@extends('layouts.app')

@section('title', $site->name)

@section('content')
    <div class="mb-6">
        <a href="{{ route('sites.index') }}" class="text-sm text-slate-600 hover:text-slate-900">&larr; Back to sites</a>
        <h1 class="mt-3 text-3xl font-semibold">{{ $site->name }}</h1>
    </div>

    <dl class="max-w-xl divide-y divide-slate-200 rounded-lg border border-slate-200 bg-white px-6">
        <div class="flex justify-between gap-4 py-4">
            <dt class="font-medium">Latitude</dt>
            <dd class="text-slate-600">{{ $site->latitude }}</dd>
        </div>
        <div class="flex justify-between gap-4 py-4">
            <dt class="font-medium">Longitude</dt>
            <dd class="text-slate-600">{{ $site->longitude }}</dd>
        </div>
    </dl>

    <a href="{{ route('sites.edit', $site) }}" class="mt-6 inline-flex rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
        Edit site
    </a>
@endsection
