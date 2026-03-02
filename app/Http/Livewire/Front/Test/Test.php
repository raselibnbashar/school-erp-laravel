<?php

namespace App\Http\Livewire\Front\Test;

use Livewire\Component;

class Test extends Component
{
    public function render()
    {
        return view('livewire.front.test.test')->layout('layouts.front');
    }
}
