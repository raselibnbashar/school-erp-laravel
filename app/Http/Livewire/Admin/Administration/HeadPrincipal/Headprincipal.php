<?php

namespace App\Http\Livewire\Admin\Administration\HeadPrincipal;

use Livewire\Component;

class Headprincipal extends Component
{
    public function render()
    {
        return view('livewire.admin.administration.head-principal.headprincipal')->layout('layouts.app');
    }
}
