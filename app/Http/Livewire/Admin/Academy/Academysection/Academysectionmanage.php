<?php

namespace App\Http\Livewire\Admin\Academy\Academysection;

use Livewire\Component;

class Academysectionmanage extends Component
{
    public function render()
    {
        return view('livewire.admin.academy.academysection.academysectionmanage')
                ->layout('layouts.app');
    }
}
