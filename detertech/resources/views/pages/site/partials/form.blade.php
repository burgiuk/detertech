<div>
    <label for="name" class="mb-1 block text-sm font-medium">Name</label>
    <input id="name" name="name" type="text" value="{{ old('name', $site->name ?? '') }}" required
        class="w-full rounded-md border border-slate-300 px-3 py-2">
</div>

<div>
    <label for="latitude" class="mb-1 block text-sm font-medium">Latitude</label>
    <input id="latitude" name="latitude" type="number" step="any" value="{{ old('latitude', $site->latitude ?? '') }}" required
        class="w-full rounded-md border border-slate-300 px-3 py-2">
</div>

<div>
    <label for="longitude" class="mb-1 block text-sm font-medium">Longitude</label>
    <input id="longitude" name="longitude" type="number" step="any" value="{{ old('longitude', $site->longitude ?? '') }}" required
        class="w-full rounded-md border border-slate-300 px-3 py-2">
</div>
