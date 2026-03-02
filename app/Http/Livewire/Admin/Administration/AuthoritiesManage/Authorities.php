<?php

namespace App\Http\Livewire\Admin\Administration\AuthoritiesManage;

use Livewire\Component;

class Authorities extends Component
{
    public function render()
    {
        return view('livewire.admin.administration.authorities-manage.authorities')->layout('layouts.app');
    }
}
