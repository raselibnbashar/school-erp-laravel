<?php

namespace App\Http\Livewire\Admin\Components;


use Livewire\Component;

class Exportpdf extends Component
{


    public function render()
    {
        return view('livewire.admin.components.exportpdf')->layout('layouts.app');
    }
}
