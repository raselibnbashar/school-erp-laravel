<?php

namespace App\Http\Livewire\Admin\Student\StudentClassRoll;

use App\Models\academicsubject;
use App\Models\examterm;
use App\Models\StudentTermSet;
use Livewire\Component;

class Index extends Component
{
    public $val;
    public $openModal = false;
    public $sid;
    public $session;
    public $class;
    public $classroll;
    public $shift;
    public $group;
    public $section;
    public $roll;
    public $active;
    public $sub;
    public $examTerm;
    public $in;
    public $selectedSubjects = [];
    public $selectedTerms = [];
    public $selectAllSubjects = false;

    protected $rules = [
        'selectedSubjects.*' => 'required',
        'selectedTerms.*' => 'required',
    ];

    public function mount($val)
    {
        $this->val = $val; // Store the provided value for further use
        
        // Initialize the component properties based on the provided value
        if ($val) {
            $this->sid = $val->sid;
            $this->session = $val->session;
            $this->class = $val->class;
            $this->shift = $val->shift;
            $this->group = $val->group;
            $this->section = $val->section;
            $this->classroll = $val->roll;
            // $this->active = $val->active;
        }

        // Load the list of subjects for the specified session and class
        $this->sub = academicsubject::where([
            ['academicyear', '=', $val->session],
            ['classname', '=', $val->class]
        ])->get();

        // Load the list of exam terms
       
         $this->examTerm = examterm::query()
            ->whereIn('examname', ['1st Terminal Exam', '2nd Terminal Exam', 'Final Terminal Exam'])
            ->orderBy('id')
            ->get();

        // Load the selected terms and subjects for the student
        $this->in = StudentTermSet::where([
            ['sid', '=', $val->sid],
            ['session', '=', $val->session],
            ['class', '=', $val->class]
        ])->get();

        // Initialize the selected terms and subjects arrays
        foreach ($this->in as $val) {
            $this->selectedTerms[] = $val->term;
            $this->selectedSubjects[] = $val->subject;
        }
    }

    public function toggleSelectAllSubjects()
    {
        if ($this->selectAllSubjects) {
            $this->selectedSubjects = $this->sub->pluck('id')->toArray();
        } else {
            $this->selectedSubjects = [];
        }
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

    public function subsave()
    {
        // Save the selected terms and subjects
        foreach ($this->selectedTerms as $keyTerm => $term) {
            foreach ($this->selectedSubjects as $keySubject => $subject) {
                // Update or create the record for each term and subject combination
                StudentTermSet::updateOrCreate([
                    'term' => $term,
                    'subject' => $subject,
                    'sid' => $this->sid,
                    'session' => $this->session,
                    'class' => $this->class,
                    'classroll' => $this->classroll,
                    'group' => $this->group,
                    'shift' => $this->shift,
                    'section' => $this->section,
                ]);
            }
        }

        // Emit the 'saved' event to notify the parent component or listener
        $this->emit('saved');

        // Reset the component properties after saving
        $this->reset();
    }

    public $orderBy = 'id';
    public $orderAsc = true;


    public function render()
    {
        return view('livewire.admin.student.student-class-roll.index');
    }
}
