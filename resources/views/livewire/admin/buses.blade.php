<div class="p-4 text-white bg-gray-900 min-h-screen">
  <h2 class="text-2xl font-bold mb-4">Manage Buses</h2>

  <table class="w-full border border-gray-700">
    <thead>
      <tr class="bg-gray-800">
        <th class="p-2 border border-gray-700">Bus #</th>
        <th class="p-2 border border-gray-700">Route</th>
      </tr>
    </thead>
    <tbody>
      @foreach($buses as $bus)
        <tr>
          <td class="p-2 border border-gray-700">{{ $bus->bus_number }}</td>
          <td class="p-2 border border-gray-700">{{ $bus->route->route_name ?? 'N/A' }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
