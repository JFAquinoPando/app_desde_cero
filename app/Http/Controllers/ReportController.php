<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Report::query()->with(['user', 'category', 'municipality', 'reportRoutes'])->latest()->paginate(20));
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
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'municipality_id' => ['nullable', 'integer', 'exists:municipalities,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'address' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'description' => ['nullable', 'string'],
            'photo_path' => ['required', 'string', 'max:2048'],
        ]);

        $data['ticket'] = 'RTB-' . now()->format('Y') . '-' . Str::padLeft((string) (Report::query()->count() + 1), 4, '0');
        $data['status'] = 'pending';

        $report = Report::create($data);

        return response()->json($report->load(['category', 'municipality', 'user']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Report $report)
    {
        return response()->json($report->load(['user', 'category', 'municipality', 'reportRoutes.municipalArea']));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Report $report)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Report $report)
    {
        $data = $request->validate([
            'municipality_id' => ['nullable', 'integer', 'exists:municipalities,id'],
            'category_id' => ['sometimes', 'required', 'integer', 'exists:categories,id'],
            'status' => ['sometimes', 'required', 'string', 'in:pending,sent_to_municipality,resolved'],
            'address' => ['sometimes', 'required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'description' => ['nullable', 'string'],
            'photo_path' => ['sometimes', 'required', 'string', 'max:2048'],
            'routed_at' => ['nullable', 'date'],
            'resolved_at' => ['nullable', 'date'],
        ]);

        $report->update($data);

        return response()->json($report->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Report $report)
    {
        $report->delete();

        return response()->noContent();
    }
}
