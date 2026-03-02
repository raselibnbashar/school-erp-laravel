<?php

namespace App\Http\Livewire\Front\Home\About;

use App\Models\History as ModelsHistory;
use Livewire\Component;

class History extends Component
{

    public function mount()
    {
        $this->data = ModelsHistory::all();
        // dd($this->data[0]);
    }

    public function render()
    {
        return view('livewire.front.home.about.history')->layout('layouts.front');
    }
}
