<?php

namespace App\Http\Livewire\Admin\Academy\GroupSectionShiftManage;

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
        return view('livewire.admin.academy.group-section-shift-manage.delete');
    }
}
