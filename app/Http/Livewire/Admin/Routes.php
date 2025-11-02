<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\Route;

class Routes extends Component
{
    public $route_name, $start_location, $end_location, $base_fare;
    public $routes;

    public function mount()
    {
        $this->routes = Route::all();
    }

    public function addRoute()
    {
        Route::create([
            'route_name' => $this->route_name,
            'start_location' => $this->start_location,
            'end_location' => $this->end_location,
            'base_fare' => $this->base_fare
        ]);
        $this->reset();
        $this->mount();
    }

    public function render()
    {
        return view('livewire.admin.routes');
    }
}
