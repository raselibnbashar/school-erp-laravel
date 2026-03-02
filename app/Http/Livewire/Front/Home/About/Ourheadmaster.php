<?php

namespace App\Http\Livewire\Front\Home\About;

use App\Models\AboutHeadmaster;
use App\Models\HeadPrincipal;
use Livewire\Component;

class Ourheadmaster extends Component
{


    public function mount()
    {
        $this->data = AboutHeadmaster::all();
        $this->dataHead = HeadPrincipal::all();
        // dd($this->data[0]);
    }

    public function render()
    {
        return view('livewire.front.home.about.ourheadmaster')->layout('layouts.front');
    }
}
