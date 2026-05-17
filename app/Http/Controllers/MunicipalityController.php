<?php

namespace App\Http\Controllers;

use App\Models\Municipality;
use Illuminate\Http\Request;

class MunicipalityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Municipality::query()->orderBy('name')->get());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'region_name' => ['nullable', 'string', 'max:255'],
            'country_code' => ['sometimes', 'string', 'size:2'],
            'boundary_geojson' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $municipality = Municipality::create($data);

        return response()->json($municipality, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Municipality $municipality)
    {
        return response()->json($municipality->load('municipalAreas', 'reports'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Municipality $municipality)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Municipality $municipality)
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'region_name' => ['nullable', 'string', 'max:255'],
            'country_code' => ['sometimes', 'string', 'size:2'],
            'boundary_geojson' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $municipality->update($data);

        return response()->json($municipality->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Municipality $municipality)
    {
        $municipality->delete();

        return response()->noContent();
    }
}
