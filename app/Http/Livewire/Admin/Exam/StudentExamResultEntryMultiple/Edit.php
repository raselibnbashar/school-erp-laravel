<?php

namespace App\Http\Livewire\Admin\Exam\StudentExamResultEntryMultiple;

use App\Models\StudentTermSet;
use App\Models\examgrading;
use Livewire\Component;

class Edit extends Component
{

    public $val;
    public $openModal = false;

    public $subjective;
    public $multiple;
    public $practical;
    public $assessment;
    public $totalmark;
    public $grade;
    public $gpa;
    public $examstatus;


    public $aid;


    public function mount($val)
    {

        // dd($val);
        //begin:: Data Retrieve
        $queryData = StudentTermSet::findOrFail($val->id);
        $this->aid = $queryData->id;
        $this->subjective = $queryData->subjective;
        $this->multiple = $queryData->multiple;
        $this->practical = $queryData->practical;
        $this->assessment = $queryData->assessment;
        $this->totalmark = $queryData->totalmark;
        $this->grade = $queryData->grade;
        $this->gpa = $queryData->gpa;
        $this->examstatus = $queryData->examstatus;


        //end:: Data Retrieve

    }

    public function openModalToUpdate(){
        $this->resetErrorBag();
        $this->openModal = true;
    }

    protected $rules =[

        'subjective' => 'required',
        'multiple' => 'required',
        'practical' => 'required',
        'assessment' => 'required',
        'totalmark' => 'required',
        'grade' => 'required',
        'gpa' => 'required',
        'examstatus' => 'required'

   ];




    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }

    public function update()
    {
        // $validatedData = $this->validate();

        // dd($this->aid);
        $dataQuery =StudentTermSet::findOrFail($this->aid);


        $dataQuery->subjective = $this->subjective;
        $dataQuery->multiple = $this->multiple;
        $dataQuery->practical = $this->practical;
        $dataQuery->assessment = $this->assessment;
        $dataQuery->totalmark = $this->totalmark;
        $dataQuery->grade = $this->grade;
        $dataQuery->gpa = $this->gpa;
        $dataQuery->examstatus = $this->examstatus;

        $result = $dataQuery->save();
        if ($result) {
            session()->flash('success', 'Update Successfully');
            $this->emit('saved');
            $this->reset();
        } else {
            session()->flash('error', 'Not Update!');
        }

    }

    public function render()
    {

        $this->totalmark = (
            (double)($this->subjective) +
            (double)($this->multiple) +
            (double)($this->practical) +
            (double)($this->assessment)
        );

        $grade = Examgrading::where([
            ['markbegin', '<=', (int)$this->totalmark],
            ['markend', '>=', (int)$this->totalmark]
        ])->get();

        // Start: GPA Function
        $this->gpa = $grade[0]->gpa;
        // Start: GPA Function

        // Start: Grade Function
        $this->grade = $grade[0]->grade;
        // Start: Grade Function

        // $this->gpa = (double)(($this->totalmark) * (int)($this->grade)) / (100);

        return view('livewire.admin.exam.student-exam-result-entry-multiple.edit');
    }
}
