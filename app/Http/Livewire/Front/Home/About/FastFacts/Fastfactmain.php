<?php

namespace App\Http\Livewire\Front\Home\About\FastFacts;

use App\Models\FastFacts;
use Livewire\Component;

class Fastfactmain extends Component
{
    public function mount()
        {
            $this->data = FastFacts::all();
        }

    public function render()
    {

        return view('livewire.front.home.about.fast-facts.fastfactmain')->layout('layouts.front');
    }
}
