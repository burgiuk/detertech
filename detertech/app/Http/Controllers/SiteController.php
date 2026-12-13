<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Site;

class SiteController extends Controller
{
    public function index()
    {
        return view('pages.site.index', ['sites' => Site::all()]);
    }

    public function show(Site $site)
    {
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
