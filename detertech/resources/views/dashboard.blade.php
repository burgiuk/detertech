@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="space-y-4">
        <h1 class="text-3xl font-semibold">Dashboard</h1>
        <p class="text-slate-600">Welcome. Manage your sites from here.</p>
        <a href="{{ route('sites.index') }}" class="inline-flex rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">
            View sites
        </a>
    </div>
@endsection
