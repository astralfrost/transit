@extends('layouts.app')

@section('content')
<div class="max-w-sm mx-auto mt-10 bg-gray-800 text-white p-4 rounded-2xl shadow-lg">
    <h2 class="text-center text-xl font-bold mb-4">Bus Schedules</h2>

    @forelse($schedules as $s)
        <div class="bg-gray-700 rounded-xl p-3 mb-2">
            <p><strong>Bus:</strong> {{ $s->bus->bus_number }}</p>
            <p><strong>Route:</strong> {{ $s->bus->route->route_name }}</p>
            <p><strong>Departure:</strong> {{ date('g:i A', strtotime($s->departure_time)) }}</p>
        </div>
    @empty
        <p class="text-center text-gray-300">No schedules available.</p>
    @endforelse
</div>
@endsection
