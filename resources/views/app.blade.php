@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-950">
    <div
        data-report-app
        data-screen="onboarding"
        data-google-maps-key="{{ config('services.google.maps_key') }}"
        class="relative w-full min-h-screen overflow-hidden bg-white"
    >
        @include('app.screens.onboarding')
        @include('app.screens.dashboard')
        @include('app.screens.new-report')
        @include('app.screens.success')
        @include('app.screens.my-reports')
        @include('app.screens.settings')
    </div>
</div>
@endsection
