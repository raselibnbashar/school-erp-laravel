<?php

namespace App\Http\Livewire\Admin\Administration\TeacherStaff;

use App\Models\academyshift;
use App\Models\bloodgroup;
use App\Models\country;
use App\Models\religion;
use App\Models\TeacherStaff;
use Livewire\Component;
use Livewire\WithFileUploads;

class Store extends Component
{

    use WithFileUploads;



    public $image;
    public $signature;
    public $frontserial;
    public $name;
    public $mobile;
    public $designation;
    public $gender;
    public $dob;
    public $faculty;
    public $mpo;
    public $timestatus;
    public $shift;
    public $active;
    public $periodstart;
    public $periodend;
    public $shiftstart;
    public $shiftend;
    public $about;
    public $father;
    public $mother;
    public $maritalstatus;
    public $spouse;
    public $bloodgroup;
    public $nationality;
    public $nid;
    public $email;
    public $religion;
    public $address;


    public $orderBy = 'id';
    public $orderAsc = true;

    protected $rules =[
        'image' => 'nullable|image|max:220|mimes:png,jpg,jpeg|dimensions:width=591,height=709',
        'signature' => 'nullable|image|max:50|mimes:png,jpg,jpeg|dimensions:width=300,height=80',
        'name' => 'required|regex:/^[a-zA-Z\s]+$/',
        // 'name' => 'required|regex:/^[a-zA-Z0-9]+$/',
        'designation' => 'required',
        'faculty' => 'required',
        'mpo' => 'required',
        'periodstart' => 'required',
        'frontserial' => 'required|regex:/^[0-9]+$/|unique:teacher_staff,frontserial',
        'shift' => 'required',
        'shiftstart' => 'required',
        'shiftend' => 'required',
        'timestatus' => 'required',
        'active' => 'required',
        'nid' => 'required',
        'mobile' => 'required|regex:/^[0-9]+$/',
        'address' => 'required'

   ];

   protected $messages = [
        'name.required' => 'Enter name...',
        'nid.required' => 'Must be required NID/Passport Number',
        'frontserial.required' => 'Must be required',
        'periodstart.required' => 'Work period start date required',
        'frontserial.regex' => 'Only valid Numeric.',
        'frontserial.unique' => 'The front in showing serial has already been taken.',
        'name.regex' => 'Only valid alpha.',
        'designation.required' => 'Select Designation...',
        'faculty.required' => 'Select Faculty/Department...',
        'shift.required' => 'Select Shift...',
        'shiftstart.required' => 'Select shift start time...',
        'shiftend.required' => 'Select shift end time...',
        'active.required' => 'Is active or inactive?',
        'timestatus.required' => 'Is full time teacher?',

        'mobile.required' => 'Mobile/Phone Number Please...',
        'mobile.regex' => 'Only valid Numeric.',
        'address.required' => 'Write Mailing Address...'
    ];


    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }

   public function openModalPopUpBox(){
    $this->resetErrorBag();
    $this->openModal = true;
   }

    public function store()
    {
        $validatedData = $this->validate();

        // images store public in authority. The 'public' parent folder of 'authority'.
        $image = $this->image ? $this->image->store('teachers', 'public') : 'teachers/no-image.png';
        $signature = $this->signature ? $this->signature->store('teachers', 'public') : 'teachers/no-image.png';
        TeacherStaff::create([
            'image' => $image,
            'signature' => $signature,
            'frontserial' => $this->frontserial,
            'name' => $this->name,
            'mobile' => $this->mobile,
            'designation' => $this->designation,
            'gender' => $this->gender,
            'dob' => $this->dob,
            'faculty' => $this->faculty,
            'mpo' => $this->mpo,
            'timestatus' => $this->timestatus,
            'periodstart' => $this->periodstart,
            'periodend' => $this->periodend,
            'shift' => $this->shift,
            'active' => $this->active,
            'shiftstart' => $this->shiftstart,
            'shiftend' => $this->shiftend,
            'about' => $this->about,
            'father' => $this->father,
            'mother' => $this->mother,
            'maritalstatus' => $this->maritalstatus,
            'spouse' => $this->spouse,
            'bloodgroup' => $this->bloodgroup,
            'nationality' => $this->nationality,
            'nid' => $this->nid,
            'email' => $this->email,
            'religion' => $this->religion,
            'address' => $this->address

        ]);


        $this->emit('saved');
        return redirect()->route('teacher-and-staff-manage')->with('success', 'Save Successfully');
        $this->reset();
        // session()->flash('success', 'Save Successfully');
    }

    public function render()
    {
        return view('livewire.admin.administration.teacher-staff.store',[
            'academyshift' => academyshift::select('id','shift')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'nationalities' => country::select('id','country','nationality','iso')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'religions' => religion::select('id','religionname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'bloodgroups' => bloodgroup::select('id','bloodgroupname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get()
        ])->layout('layouts.app');
    }
}
