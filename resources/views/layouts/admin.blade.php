<div class="flex">
  <aside class="w-64 bg-gray-900 text-white h-screen p-4">
    <h2 class="text-2xl font-semibold mb-6">Admin Panel</h2>
    <ul>
      <li><a href="/admin/routes" class="block py-2 hover:bg-gray-700">Routes</a></li>
      <li><a href="/admin/buses" class="block py-2 hover:bg-gray-700">Buses</a></li>
      <li><a href="/admin/drivers" class="block py-2 hover:bg-gray-700">Drivers</a></li>
      <li><a href="/admin/schedules" class="block py-2 hover:bg-gray-700">Schedules</a></li>
      <li><a href="/admin/fares" class="block py-2 hover:bg-gray-700">Fares</a></li>
    </ul>
  </aside>

  <main class="flex-1 p-6 bg-gray-100">
    {{ $slot }}
  </main>
</div>
