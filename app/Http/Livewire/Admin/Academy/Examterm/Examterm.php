<?php

namespace App\Http\Livewire\Admin\Academy\Examterm;

use Livewire\Component;

class Examterm extends Component
{
    public function render()
    {
        return view('livewire.admin.academy.examterm.examterm')
                ->layout('layouts.app');
    }
}
