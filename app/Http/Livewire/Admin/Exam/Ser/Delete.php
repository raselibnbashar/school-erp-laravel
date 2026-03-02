<?php

namespace App\Http\Livewire\Admin\Exam\Ser;

use Livewire\Component;
use App\Models\StudentTermSet;

class Delete extends Component
{
    public StudentTermSet $studentTermSet;
    public bool $confirmingDelete = false;

    public function mount(StudentTermSet $studentTermSet)
    {
        $this->studentTermSet = $studentTermSet;
    }

    public function openDeleteModal()
    {
        $this->confirmingDelete = true;
    }

    public function closeModal()
    {
        $this->confirmingDelete = false;
    }

    public function deleteStudentTermSet()
    {
        $this->studentTermSet->delete();
        $this->emitUp('recordDeleted'); // Emit an event to the parent component
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.admin.exam.ser.delete');
    }
}