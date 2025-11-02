<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\Bus;
use App\Models\Route;

class Buses extends Component
{
    public $bus_number, $route_id;
    public $buses, $routes;

    public function mount()
    {
        $this->routes = Route::all();
        $this->buses = Bus::with('route')->get();
    }

    public function render()
    {
        return view('livewire.admin.buses');
    }
}
