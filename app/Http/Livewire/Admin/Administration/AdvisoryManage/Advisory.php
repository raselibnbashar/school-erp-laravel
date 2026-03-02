<?php

namespace App\Http\Livewire\Admin\Administration\AdvisoryManage;

use Livewire\Component;

class Advisory extends Component
{
    public function render()
    {
        return view('livewire.admin.administration.advisory-manage.advisory')->layout('layouts.app');
    }
}
