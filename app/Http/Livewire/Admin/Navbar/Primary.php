<?php

namespace App\Http\Livewire\Admin\Navbar;

use Livewire\Component;

class Primary extends Component
{
    public function render()
    {
        return view('livewire.admin.navbar.primary')
           ->layout('layouts.app');
    }
}
