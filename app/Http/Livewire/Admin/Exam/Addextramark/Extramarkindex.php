<?php

namespace App\Http\Livewire\Admin\Exam\Addextramark;

use Livewire\Component;

use App\Models\academyclass;
use App\Models\academygroup;
use App\Models\academysession;
use App\Models\examterm;
use App\Models\academysection;
use App\Models\studentsubprofile;
use App\Models\totalmark;

use Illuminate\Support\Facades\DB;


class Extramarkindex extends Component
{
    public $sid = [];
    public $session;
    public $group;
    public $class;
    public $section;
    
    public $term;
    public $marks = []; // Store marks temporarily
    public $marksvalue = []; // Store marks temporarily
    

    
    public function mount()
    {
        $this->academysession = academysession::all()->sortByDesc('year');
        $this->academyclass = academyclass::all()->sortBy('id');
        $this->academysection = academysection::all()->sortBy('id');
        $this->academygroup = academygroup::all()->sortBy('id');
        $this->examterm = examterm::all()->sortBy('id');

        
        
    }

    public function resetField()
    {
    $this->sid = [];
    $this->session = "";
    $this->class = "";
    $this->section = "";
    $this->term = "";
    $this->marks = [];
    }

    public function store()
    {
        
    foreach ($this->marks as $key => $item) {
        totalmark::updateOrCreate(
            [
                'sid' => $this->sid[$key],
                'session' => $this->session,
                'class' => $this->class,
                'section' => $this->section,
                'term' => $this->term,
            ],
            [
                'sid' => $this->sid[$key],
                'session' => $this->session,
                'class' => $this->class,
                'section' => $this->section,
                'term' => $this->term,
                'totalmark' => $item,
            ]
        );
    }

    // Trigger a Livewire component refresh to update the input fields
    $this->emit('refreshComponent');

    session()->flash('success', 'Marks have been saved successfully.');

    // Add any other reset logic here
    $this->resetField();
}



    
    public function render()
    {

        // Initialize the $marks array
        //$this->marksvalue = [];

        $marksData = totalmark::where([
            'session' => $this->session,
            'class' => $this->class,
            'section' => $this->section,
            'term' => $this->term,
        ])->get();
    
            
        // Populate the $marks array using $key as the index
        foreach ($marksData as $key => $mark) {
            $this->marksvalue[$key] = $mark->totalmark;
        }
    
                  
        return view('livewire.admin.exam.addextramark.extramarkindex', [
            'data' => studentsubprofile::join('studentadmissions', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
            ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
            ->where([
                ['studentsubprofiles.session','=', $this->session],
                ['studentsubprofiles.class','=', $this->class],
                ['studentsubprofiles.section','=', $this->section],
                ['studentsubprofiles.active','=', 1]
                ])
            ->select(
                'studentsubprofiles.sid as sid',
                'studentsubprofiles.session as session',
                'studentsubprofiles.class as class',
                'studentsubprofiles.roll as roll',
                'academysections.sectionnameeng as section',
                'studentadmissions.studentimage as image',
                'studentadmissions.nameen as studentname',
                'studentadmissions.dob as dob',
                'studentadmissions.fathernameen as fathernameen',
                'studentadmissions.mothernameen as mothernameen',
            )
            ->get()
        ]);
    }
}