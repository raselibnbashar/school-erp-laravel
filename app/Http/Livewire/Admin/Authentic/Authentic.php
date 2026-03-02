<?php

namespace App\Http\Livewire\Admin\Authentic;

use Livewire\Component;

class Authentic extends Component
{
    public function render()
    {
        return view('livewire.admin.authentic.authentic')
                ->layout('layouts.app');
    }
}
