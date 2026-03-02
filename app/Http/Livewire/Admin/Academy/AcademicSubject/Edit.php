<?php

namespace App\Http\Livewire\Admin\Academy\AcademicSubject;

use App\Models\academyclass;
use App\Models\academygroup;
use App\Models\academysession;
use App\Models\AcademicSubject;
use Livewire\Component;

class Edit extends Component
{
    public AcademicSubject $val;
    public $openModal = false;
    public $formId;

    public function mount(AcademicSubject $val)
    {
        $this->val = $val;
        $this->formId = $val->id;
    }

    protected function rules()
    {
        return [
            'val.academicyear' => 'required',
            'val.classname' => 'required',
            'val.groupname' => 'required',
            'val.subjectname' => 'required|max:40',
            'val.subjectcode' => 'required|max:4',
            'val.subjectnative' => 'nullable|max:40',
            'val.optional_subject' => 'required|boolean',
            'val.total_mark' => 'required|numeric|min:0',
            'val.written_pass_mark' => 'nullable|numeric|min:0',
            'val.mcq_pass_mark' => 'nullable|numeric|min:0',
            'val.practical_pass_mark' => 'nullable|numeric|min:0',
            'val.pass_total_mark' => 'required|numeric|min:0',
            'val.require_component_pass' => 'required|boolean',
            'val.subject_type' => 'required|in:compulsory,additional,optional',
            'val.is_combined_parent' => 'required|boolean',
            'val.combined_subject_id' => 'nullable|exists:academicsubjects,id',
        ];
    }

    public function updated($property)
    {
        $this->validateOnly($property);
    }

    public function openModalToUpdate()
    {
        $this->resetErrorBag();
        $this->openModal = true;
    }

    public function update()
    {
        $this->validate();

        // Reset combined_subject_id if this is a parent
        if ($this->val->is_combined_parent) {
            $this->val->combined_subject_id = null;
        }

        if ($this->val->combined_subject_id === '') {
            $this->val->combined_subject_id = null;
        }

        $this->val->save();

        session()->flash('success', 'Academic Subject Updated Successfully.');
        $this->emit('saved');
        $this->openModal = false;
    }

    public function render()
    {
        $parentSubjects = AcademicSubject::where('is_combined_parent', true)
            ->where('id', '!=', $this->val->id)
            ->get();

        return view('livewire.admin.academy.academic-subject.edit', [
            'academysession' => academysession::select('id', 'year', 'is_running')
                ->orderBy('id', 'desc')->get(),
            'academyclass' => academyclass::select('id', 'classname', 'classnamenumeric')
                ->orderBy('id', 'asc')->get(),
            'academygroup' => academygroup::select('id', 'groupname')
                ->orderBy('id', 'asc')->get(),
            'parentSubjects' => $parentSubjects,
        ]);
    }
}
