@extends('layouts.app')

@section('title', 'Sites')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-semibold">Sites</h1>
            <p class="mt-1 text-slate-600">Manage your sites.</p>
        </div>
        <a href="{{ route('sites.create') }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
            Add site
        </a>
    </div>

    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
        @forelse ($sites as $site)
            <div class="flex items-center justify-between gap-4 border-b border-slate-200 p-4 last:border-b-0">
                <div>
                    <a href="{{ route('sites.show', $site) }}" class="font-medium hover:underline">{{ $site->name }}</a>
                    <p class="mt-1 text-sm text-slate-600">
                        {{ $site->latitude }}, {{ $site->longitude }}
                    </p>
                </div>
                <a href="{{ route('sites.edit', $site) }}" class="text-sm text-slate-600 hover:text-slate-900">Edit</a>
            </div>
        @empty
            <p class="p-6 text-slate-600">No sites yet.</p>
        @endforelse
    </div>
@endsection
