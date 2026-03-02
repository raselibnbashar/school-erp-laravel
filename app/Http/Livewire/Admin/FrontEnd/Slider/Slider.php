<?php

namespace App\Http\Livewire\Admin\FrontEnd\Slider;

use Livewire\Component;

class Slider extends Component
{
    public function render()
    {
        return view('livewire.admin.front-end.slider.slider')->layout('layouts.app');
    }
}
