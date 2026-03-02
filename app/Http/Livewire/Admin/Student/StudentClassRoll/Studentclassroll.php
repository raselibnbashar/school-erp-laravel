<?php

namespace App\Http\Livewire\Admin\Student\StudentClassRoll;

use App\Models\academyclass;
use App\Models\academygroup;
use App\Models\academysection;
use App\Models\academysession;
use App\Models\academyshift;
use App\Models\studentadmission;
use App\Models\studentsubprofile;
use Livewire\Component;
use Carbon\Carbon;
class Studentclassroll extends Component
{

    public $session = 0;
    public $class = 0;
    public $group = 0;
    public $section = 0;
    // public $shift = 0;
    public $academysession;
    public $academyclass;
    public $academygroup;
    public $academysection;
    // public $academyshift;
    public $roll;

    public $active;

 // for update data with emit
 
 protected $listeners = ['saved' => '$refresh', 'toggleStatus'];

    public function mount()
    {
        $this->academysession = academysession::all()->sortByDesc('year');
        $this->academyclass = academyclass::all()->sortBy('id');
        $this->academygroup = academygroup::all()->sortBy('id');
        $this->academysection = academysection::all()->sortBy('id');
        // $this->academyshift = academyshift::all()->sortBy('id');
    }


    public function toggleStatus($subprofileId)
{
    $subprofile = \App\Models\studentsubprofile::findOrFail($subprofileId);

    // Toggle between 1 (Active) and 0 (Inactive)
    $subprofile->active = $subprofile->active == 1 ? 0 : 1;
    $subprofile->save();

    // Optional: flash message
    $this->dispatchBrowserEvent('toast', [
        'type' => 'success',
        'message' => 'Student status updated!'
    ]);
}

    public function render()
    {
        return view('livewire.admin.student.student-class-roll.studentclassroll',[
            'data' => studentsubprofile::join('studentadmissions', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
                                        ->join('academygroups', 'academygroups.id', '=', 'studentsubprofiles.group')
                                        ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
                                        ->select(
                                            'studentsubprofiles.id as id',
                                            'studentsubprofiles.sid as sid',
                                            'studentsubprofiles.session as session',
                                            'studentsubprofiles.class as class',
                                            'studentsubprofiles.group as group',
                                            'studentsubprofiles.section as section',
                                            'studentsubprofiles.shift as shift',
                                            'studentsubprofiles.roll as roll',
                                            'studentsubprofiles.active as active',
                                            'studentadmissions.nameen as nameen',
                                            'studentadmissions.studentimage as image',
                                            'studentadmissions.bloodgroup as bloodgroup',
                                        'studentadmissions.dob as dob',
                                        'studentadmissions.fathernameen as fathernameen',
                                        'studentadmissions.fathermobile as fathermobile',
                                        'studentadmissions.mothernameen as mothernameen',
                                        'studentadmissions.mothermobile as mothermobile',
                                            'academygroups.groupname as groupname',
                                            'academysections.sectionnameeng as sectionnameeng'
                                        )
                                        ->where([
                                        ['studentsubprofiles.session', '=', $this->session],
                                        ['studentsubprofiles.class', '=', $this->class],
                                        ['studentsubprofiles.group', '=', $this->group],
                                        ['studentsubprofiles.section', '=', $this->section]
                                        ])
                                        ->orderBy('studentsubprofiles.roll', 'asc')
                                        ->get()
                                        ->map(function ($student) {
                                             // Format the date of birth
                                            $dob = Carbon::parse($student->dob);
                                            $student->dob = $dob->format('d F, Y'); // Format: 18 January, 2013
                                        
                                            // Calculate the exact age
                                            $now = Carbon::now();
                                            $diff = $dob->diff($now);
                                            $student->age = "{$diff->y} years, {$diff->m} months, {$diff->d} days"; // Format the age
                                        
                                            // Extract abbreviated blood group (e.g., B+ from "B positive (B+)")
                                            if (preg_match('/\((.*?)\)/', $student->bloodgroup, $matches)) {
                                                $student->bloodgroup = $matches[1]; // Extract content inside parentheses
                                            }
                                        
                                            return $student;
                                        })
        ])->layout('layouts.app');
    }

    // ->join('contacts', 'users.id', '=', 'contacts.user_id')
    // ->join('orders', 'users.id', '=', 'orders.user_id')
    // ->select('users.*', 'contacts.phone', 'orders.price')
}
