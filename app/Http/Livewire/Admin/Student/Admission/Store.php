<?php

namespace App\Http\Livewire\Admin\Student\Admission;

use App\Models\academyclass;
use App\Models\academygroup;
use App\Models\academysection;
use App\Models\academysession;
use App\Models\academyshift;
use App\Models\barcode;
use App\Models\bloodgroup;
use App\Models\country;
use App\Models\disabilitie;
use App\Models\district;
use App\Models\edu;
use App\Models\pastexamrecord;
use App\Models\profession;
use App\Models\relation;
use App\Models\religion;
use App\Models\studentadmission;
use App\Models\studentsubprofile;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rules\File;
use App\Rules\Uppercase;
use Milon\Barcode\DNS1D;

class Store extends Component
{

    use WithFileUploads;

    // academic variable
    public $studentimage;
    public $session;
    public $class;
    public $group;
    public $section;
    public $shift;
    public $uniqueid;
    public $admissiondate;



    // personal variable
    public $nameen;
    public $namebn;
    public $dob;
    public $brn;
    public $distbirth;
    public $gender;
    public $religion;
    public $studentnationality;
    public $bloodgroup;
    public $disabilities;
    public $istribal;
    public $isorphan;

    // present address variable
    public $presentvillage;
    public $presentroad;
    public $presentpo;
    public $presentpc;
    public $presentps;
    public $presentdist;

    // permanent address variable
    public $permanentvillage;
    public $permanentroad;
    public $permanentpo;
    public $permanentpc;
    public $permanentps;
    public $permanentdist;

    // parental variable
    public $fathernameen;
    public $fathernamebn;
    public $fathermobile;
    public $fathernid;
    public $fathernationality;
    public $fatheredu;
    public $fatherprofession;
    public $fatherincome;

    public $mothernameen;
    public $mothernamebn;
    public $mothermobile;
    public $mothernid;
    public $mothernationality;
    public $motheredu;
    public $motherprofession;
    public $motherincome;

    // guardian variable
    public $guardianname;
    public $relation;
    public $guardianmobile;
    public $guardiannid;
    public $guardiannationality;
    public $guardianprof;

    public $active = 1;




public function addressCopy()
{
    $this->permanentvillage = $this->presentvillage;
    $this->permanentroad = $this->presentroad;
    $this->permanentpo = $this->presentpo;
    $this->permanentpc = $this->presentpc;
    $this->permanentps = $this->presentps;
    $this->permanentdist = $this->presentdist;

}


   protected $rules =[
    'studentimage' => 'required|image|max:150|mimes:png,jpg,jpeg|dimensions:max_width=591,max_height=709',
    'session' => 'required|numeric',
    'class' => 'required',
    'group' => 'required',
    'section' => 'required',
    'shift' => 'required',
    'nameen' => 'required'
   ];



public function updated($propertyName){
   $this->validateOnly($propertyName);
}



public function store()
{
    $validatedData = $this->validate();
    $studentimage = $this->studentimage ? $this->studentimage->store('posts', 'public') : 'posts/no-image.png';

$data = studentadmission::create([
    'studentimage' => $studentimage,
    'session' => $this->session,
    'uniqueid' => $this->uniqueid,
    'class' => $this->class,
    'group' => $this->group,
    'section' => $this->section,
    'shift' => $this->shift,
    'admissiondate' => $this->admissiondate,
    'nameen' => $this->nameen,
    'namebn' => $this->namebn,
    'dob' => $this->dob,
    'brn' => $this->brn,
    'distbirth' => $this->distbirth,
    'religion' => $this->religion,
    'gender' => $this->gender,
    'studentnationality' => $this->studentnationality,
    'bloodgroup' => $this->bloodgroup,
    'disabilities' => $this->disabilities,
    'istribal' => $this->istribal,
    'isorphan' => $this->isorphan,
    'presentvillage' => $this->presentvillage,
    'presentroad' => $this->presentroad,
    'presentpo' => $this->presentpo,
    'presentpc' => $this->presentpc,
    'presentps' => $this->presentps,
    'presentdist' => $this->presentdist,
    'permanentvillage' => $this->permanentvillage,
    'permanentroad' => $this->permanentroad,
    'permanentpo' => $this->permanentpo,
    'permanentpc' => $this->permanentpc,
    'permanentps' => $this->permanentps,
    'permanentdist' => $this->permanentdist,
    'fathernameen' => $this->fathernameen,
    'fathernamebn' => $this->fathernamebn,
    'fathermobile' => $this->fathermobile,
    'fatheredu' => $this->fatheredu,
    'fathernid' => $this->fathernid,
    'fathernationality' => $this->fathernationality,
    'fatherprofession' => $this->fatherprofession,
    'fatherincome' => $this->fatherincome,
    'mothernameen' => $this->mothernameen,
    'mothernamebn' => $this->mothernamebn,
    'mothermobile' => $this->mothermobile,
    'motheredu' => $this->motheredu,
    'mothernid' => $this->mothernid,
    'mothernationality' => $this->mothernationality,
    'motherprofession' => $this->motherprofession,
    'motherincome' => $this->motherincome,
    'guardianname' => $this->guardianname,
    'relation' => $this->relation,
    'guardianmobile' => $this->guardianmobile,
    'guardiannid' => $this->guardiannid,
    'guardiannationality' => $this->guardiannationality,
    'guardianprof' => $this->guardianprof
   ]);


   studentsubprofile::create([
    'sid' => $data->id,
    'session' => $this->session,
    'class' => $this->class,
    'group' => $this->group,
    'section' => $this->section,
    'shift' => $this->shift,
    'active' => $this->active
   ]);




$this->reset();
// $this->emit('saved');
// session()->flash('success', 'New Student Information Save Successfully');
return redirect()->to('/student-profile-view/'.$data->id);

//  dd( $data->id);
}


    public $orderBy = 'id';
    public $orderAsc = true;

    public function render()
    {
        return view('livewire.admin.student.admission.store',[
            'academysession' => academysession::select('id', 'year', 'is_running')->orderBy($this->orderBy, $this->orderAsc ? 'desc' : 'asc')->get(),
            'academyclass' => academyclass::select('id','classname', 'classnamenumeric')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academygroup' => academygroup::select('id','groupname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academysection' => academysection::select('id','sectionnameeng')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academyshift' => academyshift::select('id','shift')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'districts' => district::select('id','districten')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'nationalities' => country::select('id','country','nationality','iso')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'religions' => religion::select('id','religionname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'disabilitydata' => disabilitie::select('id','disabilitiestype')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'education' => edu::select('id','education')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'prof' => profession::select('id','profession')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'relations' => relation::select('id','relationship')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'bloodgroups' => bloodgroup::select('id','bloodgroupname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get()
        ]);
    }



}
