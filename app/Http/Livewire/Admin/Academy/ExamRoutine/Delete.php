<?php

namespace App\Http\Livewire\Admin\Academy\ExamRoutine;

use Livewire\Component;

class Delete extends Component
{
    public $val;

    public $openModal = false;

    public function openDeleteModal()
    {
        $this->resetErrorBag();
        $this->openModal = true;
    }

    public function delete()
    {
        $this->val->delete();

        $this->emit('saved');

        $this->reset();

    }

    public function render()
    {
        return view('livewire.admin.academy.exam-routine.delete');
    }
}
