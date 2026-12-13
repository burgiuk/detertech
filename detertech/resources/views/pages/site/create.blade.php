@extends('layouts.app')

@section('title', 'Add site')

@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-semibold">Add site</h1>
        <p class="mt-1 text-slate-600">Enter the site details below.</p>
    </div>

    <form action="{{ route('sites.store') }}" method="POST" class="max-w-xl space-y-5 rounded-lg border border-slate-200 bg-white p-6">
        @csrf
        @include('pages.site.partials.form')

        <div class="flex gap-3">
            <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Save site</button>
            <a href="{{ route('sites.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium hover:bg-slate-50">Cancel</a>
        </div>
    </form>
@endsection
