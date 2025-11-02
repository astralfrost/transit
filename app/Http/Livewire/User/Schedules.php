<?php

namespace App\Http\Livewire\User;

use Livewire\Component;
use App\Models\Schedule;

class Schedules extends Component
{
    public function render()
    {
        $schedules = Schedule::with(['bus.route'])->get();

        return view('user.schedules', [
            'schedules' => $schedules,
        ]);
    }
}
