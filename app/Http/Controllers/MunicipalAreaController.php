<?php

namespace App\Http\Controllers;

use App\Models\MunicipalArea;
use Illuminate\Http\Request;

class MunicipalAreaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(MunicipalArea::query()->with('municipality')->orderBy('name')->get());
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
            'municipality_id' => ['required', 'integer', 'exists:municipalities,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $municipalArea = MunicipalArea::create($data);

        return response()->json($municipalArea, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(MunicipalArea $municipalArea)
    {
        return response()->json($municipalArea->load('municipality', 'categories', 'reportRoutes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MunicipalArea $municipalArea)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MunicipalArea $municipalArea)
    {
        $data = $request->validate([
            'municipality_id' => ['sometimes', 'required', 'integer', 'exists:municipalities,id'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'slug' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $municipalArea->update($data);

        return response()->json($municipalArea->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MunicipalArea $municipalArea)
    {
        $municipalArea->delete();

        return response()->noContent();
    }
}
