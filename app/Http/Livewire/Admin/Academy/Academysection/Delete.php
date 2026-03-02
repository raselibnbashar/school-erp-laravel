<?php

namespace App\Http\Livewire\Admin\Academy\Academysection;

use Livewire\Component;

class Delete extends Component
{
    public $val;

    public function delete()
    {
        $this->val->delete();

        $this->emit('saved');

        $this->reset();

    }

    public function render()
    {
        return view('livewire.admin.academy.academysection.delete');
    }
}
