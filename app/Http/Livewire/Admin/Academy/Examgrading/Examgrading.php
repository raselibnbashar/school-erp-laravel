<?php

namespace App\Http\Livewire\Admin\Academy\Examgrading;

use Livewire\Component;

class Examgrading extends Component
{
    public function render()
    {
        return view('livewire.admin.academy.examgrading.examgrading')
                ->layout('layouts.app');
    }
}
