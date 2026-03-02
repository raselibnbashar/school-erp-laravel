<?php

namespace App\Http\Livewire\Front\Home\Carousel;

use App\Models\Slider;
use Livewire\Component;

class Carouselmain extends Component
{

    public function mount()
    {
        $this->data = Slider::orderBy('sort', true ? 'asc' : 'desc')->get();
    }

    public function render()
    {
        return view('livewire.front.home.carousel.carouselmain');
    }
}
