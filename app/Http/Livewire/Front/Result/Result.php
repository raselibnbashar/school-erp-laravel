<?php

namespace App\Http\Livewire\Front\Result;

use Livewire\Component;

class Result extends Component
{
    public function render()
    {
        return view('livewire.front.result.result')->layout('layouts.front');
    }
}