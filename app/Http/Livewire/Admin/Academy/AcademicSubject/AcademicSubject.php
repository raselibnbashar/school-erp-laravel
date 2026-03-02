<?php

namespace App\Http\Livewire\Admin\Academy\AcademicSubject;

use App\Models\academyclass;
use App\Models\academygroup;
use App\Models\academysession;
use App\Models\AcademicSubject as AcademicSubjectModel;
use Livewire\Component;

class AcademicSubject extends Component
{
    public $academicyear;
    public $classname;
    public $groupname;
    public $subjectname;
    public $subjectcode;
    public $subjectnative;
    public $optional_subject = false;
    public $total_mark;
    public $written_pass_mark;
    public $mcq_pass_mark;
    public $practical_pass_mark;
    public $pass_total_mark = '33';
    public $require_component_pass = false;
    public $subject_type = 'compulsory';
    public $combined_subject_id;
    public $is_combined_parent = false;
    public $openModal = false;

    protected function rules()
    {
        return [
            'academicyear' => 'required',
            'classname' => 'required',
            'groupname' => 'required',
            'subjectname' => 'required|max:40',
            'subjectcode' => 'required|max:4',
            'subjectnative' => 'nullable|max:40',
            'optional_subject' => 'required|boolean',
            'total_mark' => 'required|numeric|min:0',
            'written_pass_mark' => 'nullable|numeric|min:0',
            'mcq_pass_mark' => 'nullable|numeric|min:0',
            'practical_pass_mark' => 'nullable|numeric|min:0',
            'pass_total_mark' => 'required|numeric|min:0',
            'require_component_pass' => 'required|boolean',
            'subject_type' => 'required|in:compulsory,additional,optional',
            'is_combined_parent' => 'required|boolean',
            'combined_subject_id' => 'nullable|exists:academicsubjects,id',
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function openModalPopUpBox()
    {
        $this->resetErrorBag();
        $this->reset(['academicyear', 'classname', 'groupname', 'subjectname', 'subjectcode', 'subjectnative', 'optional_subject', 'total_mark', 'written_pass_mark', 'mcq_pass_mark', 'practical_pass_mark', 'pass_total_mark', 'require_component_pass', 'subject_type', 'combined_subject_id', 'is_combined_parent', 'openModal']);
        $this->pass_total_mark = '33';
        $this->require_component_pass = false;
        $this->subject_type = 'compulsory';
        $this->openModal = true;
    }

    public function store()
    {
        $this->validate();
        AcademicSubjectModel::create([
            'academicyear' => $this->academicyear,
            'classname' => $this->classname,
            'groupname' => $this->groupname,
            'subjectname' => $this->subjectname,
            'subjectcode' => $this->subjectcode,
            'subjectnative' => $this->subjectnative,
            'optional_subject' => $this->optional_subject,
            'total_mark' => $this->total_mark,
            'written_pass_mark' => $this->written_pass_mark,
            'mcq_pass_mark' => $this->mcq_pass_mark,
            'practical_pass_mark' => $this->practical_pass_mark,
            'pass_total_mark' => $this->pass_total_mark,
            'require_component_pass' => $this->require_component_pass,
            'subject_type' => $this->subject_type,
            'combined_subject_id' => $this->is_combined_parent ? null : $this->combined_subject_id,
            'is_combined_parent' => $this->is_combined_parent,
        ]);

        $this->emit('saved');
        session()->flash('success', 'Subject Save Successfully');
        $this->openModal = false;
    }

    public function render()
    {
        $parentSubjects = AcademicSubjectModel::where('is_combined_parent', true)->get();
        $academysession = academysession::select('id', 'year', 'is_running')->orderBy('id', 'desc')->get();
        $academyclass = academyclass::select('id', 'classname', 'classnamenumeric')->orderBy('id', 'asc')->get();
        $academygroup = academygroup::select('id', 'groupname')->orderBy('id', 'asc')->get();

        return view('livewire.admin.academy.academic-subject.academic-subject', [
            'academysession' => $academysession,
            'academyclass' => $academyclass,
            'academygroup' => $academygroup,
            'parentSubjects' => $parentSubjects,
        ])->layout('layouts.app');
    }
}
