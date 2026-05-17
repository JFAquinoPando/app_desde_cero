<?php

namespace App\Http\Controllers;

use App\Models\ReportRoute;
use Illuminate\Http\Request;

class ReportRouteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(ReportRoute::query()->with(['report', 'municipalArea'])->latest()->paginate(20));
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
            'report_id' => ['required', 'integer', 'exists:reports,id'],
            'municipal_area_id' => ['nullable', 'integer', 'exists:municipal_areas,id'],
            'recipient_email' => ['required', 'email', 'max:255'],
            'delivery_status' => ['sometimes', 'required', 'string', 'in:pending,sent,failed'],
            'sent_at' => ['nullable', 'date'],
            'error_message' => ['nullable', 'string'],
        ]);

        $reportRoute = ReportRoute::create($data);

        return response()->json($reportRoute->load(['report', 'municipalArea']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(ReportRoute $reportRoute)
    {
        return response()->json($reportRoute->load(['report', 'municipalArea']));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ReportRoute $reportRoute)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ReportRoute $reportRoute)
    {
        $data = $request->validate([
            'report_id' => ['sometimes', 'required', 'integer', 'exists:reports,id'],
            'municipal_area_id' => ['nullable', 'integer', 'exists:municipal_areas,id'],
            'recipient_email' => ['sometimes', 'required', 'email', 'max:255'],
            'delivery_status' => ['sometimes', 'required', 'string', 'in:pending,sent,failed'],
            'sent_at' => ['nullable', 'date'],
            'error_message' => ['nullable', 'string'],
        ]);

        $reportRoute->update($data);

        return response()->json($reportRoute->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReportRoute $reportRoute)
    {
        $reportRoute->delete();

        return response()->noContent();
    }
}
