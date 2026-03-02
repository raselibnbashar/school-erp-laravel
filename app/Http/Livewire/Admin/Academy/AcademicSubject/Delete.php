<?php

namespace App\Http\Livewire\Admin\Academy\AcademicSubject;

use App\Models\AcademicSubject;
use Livewire\Component;

class Delete extends Component
{
    public AcademicSubject $val;
    public $openModal = false;

    public function mount(AcademicSubject $val)
    {
        $this->val = $val;
    }

    public function openDeleteModal()
    {
        $this->openModal = true;
    }

    public function delete()
    {
        if ($this->val->is_combined_parent && AcademicSubject::where('combined_subject_id', $this->val->id)->exists()) {
            session()->flash('error', 'This subject cannot be deleted because it is a parent to other subjects.');
            $this->openModal = false;
            $this->emit('saved');
            return;
        }

        try {
            $this->val->delete();
            session()->flash('success', 'Academic Subject Deleted Successfully.');
        } catch (\Exception $e) {
            session()->flash('error', 'Something went wrong while deleting the subject.');
        }

        $this->emit('saved');
        $this->openModal = false;
    }


    public function render()
    {
        return view('livewire.admin.academy.academic-subject.delete');
    }
}
