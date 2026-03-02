<?php

namespace App\Http\Livewire\Admin\Exam\ExamResultExport;

use App\Exports\meritList;
use App\Models\academyclass;
use App\Models\academysession;
use App\Models\examterm;
use App\Models\academysection;
use App\Models\academygroup;
use App\Models\totalmark;
use App\Models\resultmerit;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class Index extends Component
{


    public $session;
    public $class;
    public $section;
    public $group;
    public $termName;
    public $terms;

    public $idVal = [];
    public $sessionVal = [];
    public $classVal = [];
    public $termVal = [];
    public $sectionVal = [];
    public $totalmarkVal = [];
    public $rclassmerit = [];

    public $sid = [];
    public $rmsession = [];
    public $rmclass = [];
    public $rmsection = [];
    public $rmtermname = [];
    public $rmavgresult = [];
    public $rmclassmerit = [];



    public function mount()
    {
        $this->academysession = academysession::all()->sortByDesc('year');
        $this->academyclass = academyclass::all()->sortBy('id');
        
        $this->examterm = examterm::query()
            ->whereIn('examname', ['1st Terminal Exam', '2nd Terminal Exam', 'Final Terminal Exam'])
            ->orderBy('id')
            ->get();
        $this->academysection = academysection::all()->sortBy('id');
        $this->academygroup = academygroup::all()->sortBy('id');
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
        $this->rclassmerit[] = '';

        $this->sid[] = '';
        $this->rmsession[] = '';
        $this->rmclass[] = '';
        $this->rmtermname[] = '';
        $this->rmavgresult[] = '';
        $this->rmclassmerit[] = '';
    }

    
    public function store()
    {
      
      $data = [];

    foreach ($this->sid as $key => $val) {
       
       
        // Your existing logic here

        $data[] = [
            'sid' => $this->idVal[$key],
            'session' => $this->sessionVal[$key],
            'class' => $this->classVal[$key],
            'section' => $this->sectionVal[$key],
            'termname' => $this->termVal[$key],
            'tmark' => $this->totalmarkVal[$key],
            'classmerit' => null, // Initialize with null, we'll assign the value later
        ];
    }

     // Sort the data by 'avgresult' in descending order
     $sortedData = collect($data)->sortByDesc('tmark')->values();

     // Use the map method to transform the collection
     $sortedDataWithMerits = $sortedData->map(function ($item, $key) {
         $item['classmerit'] = ordinal_suffix($key + 1);
         return $item;
     });


     // Now, update or create the records with sorted and assigned 'classmerit'
    foreach ($sortedDataWithMerits as $item) {

        //dd($sortedDataWithMerits);
        
        totalmark::updateOrCreate(
            
            // ... your conditions ...
            [
                //begin:: logic part
                'sid' => $item['sid'],        // Corrected index
                'session' => $item['session'],  // Corrected index
                'class' => $item['class'],      // Corrected index
                'section' => $item['section'],      // Corrected index
                'term' => $item['termname'], // Corrected index
                //end:: logic part
            ],
            [
                // ...
                'sid' => $item['sid'],
                'session' => $item['session'],
                'class' => $item['class'],
                'section' => $item['section'],
                'term' => $item['termname'],
                'totalmark' => $item['tmark'],
                'merit' => $item['classmerit']
            ]
        );
    }
        
      
      
      

     return redirect()->to('/classwise-result-export');
  

    }

    

    public function storeMerit()
{
    
    $data = [];

    foreach ($this->sid as $key => $val) {
       
       
        // Your existing logic here

        $data[] = [
            'sid' => $this->sid[$key],
            'session' => $this->rmsession[$key],
            'class' => $this->rmclass[$key],
            'section' => $this->rmsection[$key],
            'termname' => $this->rmtermname[$key],
            'avgresult' => $this->rmavgresult[$key],
            'classmerit' => null, // Initialize with null, we'll assign the value later
        ];
    }

    // Sort the data by 'avgresult' in descending order
    $sortedData = collect($data)->sortByDesc('avgresult')->values();

    // Use the map method to transform the collection
    $sortedDataWithMerits = $sortedData->map(function ($item, $key) {
        $item['classmerit'] = ordinal_suffix($key + 1);
        return $item;
    });

    
    // Now, update or create the records with sorted and assigned 'classmerit'
    foreach ($sortedDataWithMerits as $item) {
        
        resultmerit::updateOrCreate(
            
            // ... your conditions ...
            [
                //begin:: logic part
                'sid' => $item['sid'],        // Corrected index
                'session' => $item['session'],  // Corrected index
                'class' => $item['class'],      // Corrected index
                'section' => $item['section'],      // Corrected index
                'termname' => $item['termname'], // Corrected index
                //end:: logic part
            ],
            [
                // ...
                'sid' => $item['sid'],
                'session' => $item['session'],
                'class' => $item['class'],
                'section' => $item['section'],
                'termname' => $item['termname'],
                'avgresult' => $item['avgresult'],
                'classmerit' => $item['classmerit'],
            ]
        );
    }

    return redirect()->to('/classwise-result-export');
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
