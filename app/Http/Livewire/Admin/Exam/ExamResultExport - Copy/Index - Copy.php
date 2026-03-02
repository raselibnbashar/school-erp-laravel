<?php

namespace App\Http\Livewire\Admin\Exam\ExamResultExport;

use App\Exports\meritList;
use App\Models\academyclass;
use App\Models\academysession;
use App\Models\examterm;
use App\Models\totalmark;
use App\Models\resultmerit;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class Index extends Component
{


    public $session;
    public $class;
    public $termName;
    public $terms;

    public $idVal = [];
    public $sessionVal = [];
    public $classVal = [];
    public $termVal = [];
    public $totalmarkVal = [];

    public $sid = [];
    public $rmsession = [];
    public $rmclass = [];
    public $rmtermname = [];
    public $rmavgresult = [];
    public $rmclassmerit = [];



    public function mount()
    {
        $this->academysession = academysession::all()->sortByDesc('year');
        $this->academyclass = academyclass::all()->sortBy('id');
        $this->examterm = examterm::all()->sortBy('id');
    }

    public function resetField()
    {
        $this->session = '';
        $this->class = '';
        $this->termName = '';

        $this->idVal[] = '';
        $this->sessionVal[] = '';
        $this->termVal[] = '';
        $this->classVal[] = '';
        $this->totalmarkVal[] = '';

        $this->sid[] = '';
        $this->rmsession[] = '';
        $this->rmclass[] = '';
        $this->rmtermname[] = '';
        $this->rmavgresult[] = '';
        $this->rmclassmerit[] = '';
    }

    public function store()
    {
        // dd($this->idVal);
        foreach($this->idVal as $key => $val){
            //   dd($this->idVal[$key]);
                // dd($val);
                totalmark::updateOrCreate([
                    //begin:: logic part
                    'sid' => $this->idVal[$key],
                    'session' => $this->sessionVal[$key],
                    'term' => $this->termVal[$key],
                    'class' => $this->classVal[$key],
                    //end:: logic part
                ], [
                    'sid' => $this->idVal[$key],
                    'session' => $this->sessionVal[$key],
                    'term' => $this->termVal[$key],
                    'class' => $this->classVal[$key],
                    'totalmark' => $this->totalmarkVal[$key]
                ]);
     }

    $this->resetField();

    }


    public function storeMerit()
    {

        
        foreach($this->sid as $key => $val){
        //   dd($this->idVal[$key]);
        //dd($this->rmavgresult);

      
                resultmerit::updateOrCreate([
                    //begin:: logic part
                    'sid' => $this->sid[$key],
                    'session' => $this->rmsession[$key],
                    'class' => $this->rmclass[$key],
                    'termname' => $this->rmtermname[$key],
                    //end:: logic part
                ], [
                    'sid' => $this->sid[$key],
                    'session' => $this->rmsession[$key],
                    'class' => $this->rmclass[$key],
                    'termname' => $this->rmtermname[$key],
                    'avgresult' => $this->rmavgresult[$key],
                    'classmerit' => $ordinal.''.$ordinalIndicator,
                ]);
     }


        $this->resetField();
    }


    public function render()
    {
        return view('livewire.admin.exam.exam-result-export.index');
    }


    public function meritList()
    {
        $terminalName = str_replace(' ', '-', $this->termName);
        $filename = $terminalName;

        return (new meritList($this->session, $this->class, $this->termName))->download($filename.'.xlsx');
    }



}
