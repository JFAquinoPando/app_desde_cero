<?php

namespace App\Http\Controllers;

use App\Models\MunicipalArea;
use App\Models\ReportRoute;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Report::query()->with(['user', 'category', 'municipality', 'reportRoutes']);

        if ($user = request()->user('sanctum')) {
            $query->where('user_id', $user->id);
        }

        return response()->json($query->latest()->paginate(20));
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
            'municipality_id' => ['nullable', 'integer', 'exists:municipalities,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'address' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'description' => ['nullable', 'string'],
            'photo_path' => ['nullable', 'string', 'max:255'],
            'photo_file' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('photo_file')) {
            $data['photo_path'] = $request->file('photo_file')->store('reports', 'public');
        }

        if (empty($data['photo_path'])) {
            return response()->json(['message' => 'photo_file or photo_path is required.'], 422);
        }

        if ($request->user('sanctum')) {
            $data['user_id'] = $request->user('sanctum')->id;
        }

        $data['ticket'] = 'RTB-' . now()->format('Y') . '-' . Str::padLeft((string) (Report::query()->count() + 1), 4, '0');
        $data['status'] = 'pending';

        $report = Report::create($data);
        Log::info('Report created', ['report_id' => $report->id, 'user_id' => $data['user_id'] ?? null]);

        $municipalAreas = MunicipalArea::query()
            ->whereHas('categories', fn ($query) => $query->where('categories.id', $data['category_id']))
            ->when($data['municipality_id'] ?? null, fn ($query, $municipalityId) => $query->where('municipality_id', $municipalityId))
            ->get();

        foreach ($municipalAreas as $municipalArea) {
            ReportRoute::create([
                'report_id' => $report->id,
                'municipal_area_id' => $municipalArea->id,
                'recipient_email' => $municipalArea->email,
                'delivery_status' => 'pending',
            ]);
        }

        if ($municipalAreas->isNotEmpty()) {
            $report->update([
                'status' => 'sent_to_municipality',
                'routed_at' => now(),
            ]);
        }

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
