<div class="p-6">
  <h2 class="text-xl font-bold mb-4">Manage Routes</h2>
  
  <form wire:submit.prevent="addRoute" class="grid grid-cols-2 gap-4">
    <input type="text" wire:model="route_name" placeholder="Route Name" class="p-2 border rounded">
    <input type="text" wire:model="start_location" placeholder="Start Location" class="p-2 border rounded">
    <input type="text" wire:model="end_location" placeholder="End Location" class="p-2 border rounded">
    <input type="number" wire:model="base_fare" placeholder="Base Fare" class="p-2 border rounded">
    <button class="col-span-2 bg-blue-600 text-white p-2 rounded">Add Route</button>
  </form>

  <table class="w-full mt-4 border-collapse">
    <thead><tr><th>Route</th><th>Start</th><th>End</th><th>Fare</th></tr></thead>
    <tbody>
      @foreach($routes as $r)
        <tr>
          <td>{{ $r->route_name }}</td>
          <td>{{ $r->start_location }}</td>
          <td>{{ $r->end_location }}</td>
          <td>{{ $r->base_fare }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
