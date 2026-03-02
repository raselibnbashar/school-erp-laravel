<?php

namespace App\Http\Livewire\Admin\Navbar;

use Livewire\Component;

class Secondary extends Component
{
    public function render()
    {
        return view('livewire.admin.navbar.secondary')
           ->layout('layouts.app');
    }
}
