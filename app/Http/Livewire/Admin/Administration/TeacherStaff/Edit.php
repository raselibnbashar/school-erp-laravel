<?php

namespace App\Http\Livewire\Admin\Administration\TeacherStaff;

use App\Models\academyshift;
use App\Models\bloodgroup;
use App\Models\country;
use App\Models\religion;
use App\Models\TeacherStaff;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\File;

class Edit extends Component
{
    use WithFileUploads;

    public $new_image;
    public $old_image;

    public $new_signature;
    public $old_signature;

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

    public function mount(TeacherStaff $id)
    {
       //begin:: Data Retrieve
    //    $queryData = TeacherStaff::findOrFail($id->id);
        $this->uid = $id->id;
        $this->old_image = $id->image;
        $this->old_signature = $id->signature;
        $this->frontserial = $id->frontserial;
        $this->name = $id->name;
        $this->mobile = $id->mobile;
        $this->designation = $id->designation;
        $this->gender = $id->gender;
        $this->dob = $id->dob;
        $this->faculty = $id->faculty;
        $this->mpo = $id->mpo;
        $this->timestatus = $id->timestatus;
        $this->shift = $id->shift;
        $this->active = $id->active;
        $this->periodstart = $id->periodstart;
        $this->periodend = $id->periodend;
        $this->shiftstart = $id->shiftstart;
        $this->shiftend = $id->shiftend;
        $this->about = $id->about;
        $this->father = $id->father;
        $this->mother = $id->mother;
        $this->maritalstatus = $id->maritalstatus;
        $this->spouse = $id->spouse;
        $this->bloodgroup = $id->bloodgroup;
        $this->nationality = $id->nationality;
        $this->nid = $id->nid;
        $this->email = $id->email;
        $this->religion = $id->religion;
        $this->address = $id->address;

    }

    protected $rules =[
        'new_image' => 'image|max:220|mimes:png,jpg,jpeg|dimensions:width=591,height=709',
        'new_signature' => 'image|max:50|mimes:png,jpg,jpeg|dimensions:width=300,height=80',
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



    public function store()
    {
        // $validatedData = $this->validate();

        // dd($this->aid);
        $dataQuery = TeacherStaff::findOrFail($this->uid);


        $imgfile = "";
        $signfile = "";
        $destination=public_path('storage\\'.$dataQuery->image);
        if ($this->new_image != null) {
            if(File::exists($destination)){
                File::delete($destination);
            }
            $imgfile = $this->new_image->store('teachers', 'public');
        } else {
            $imgfile = $this->old_image;
        }

        $destinationSign=public_path('storage\\'.$dataQuery->image);
        if ($this->new_signature != null) {
            if(File::exists($destinationSign)){
                File::delete($destinationSign);
            }
            $signfile = $this->new_signature->store('teachers', 'public');
        } else {
            $signfile = $this->old_signature;
        }

        $dataQuery->image = $imgfile;
        $dataQuery->signature = $signfile;

        $dataQuery->frontserial = $this->frontserial;
        $dataQuery->name = $this->name;
        $dataQuery->mobile = $this->mobile;
        $dataQuery->designation = $this->designation;
        $dataQuery->gender = $this->gender;
        $dataQuery->dob = $this->dob;
        $dataQuery->faculty = $this->faculty;
        $dataQuery->mpo = $this->mpo;
        $dataQuery->timestatus = $this->timestatus;
        $dataQuery->periodstart = $this->periodstart;
        $dataQuery->periodend = $this->periodend;
        $dataQuery->shift = $this->shift;
        $dataQuery->active = $this->active;
        $dataQuery->shiftstart = $this->shiftstart;
        $dataQuery->shiftend = $this->shiftend;
        $dataQuery->about = $this->about;
        $dataQuery->father = $this->father;
        $dataQuery->mother = $this->mother;
        $dataQuery->maritalstatus = $this->maritalstatus;
        $dataQuery->spouse = $this->spouse;
        $dataQuery->bloodgroup = $this->bloodgroup;
        $dataQuery->nationality = $this->nationality;
        $dataQuery->nid = $this->nid;
        $dataQuery->email = $this->email;
        $dataQuery->religion = $this->religion;
        $dataQuery->address = $this->address;


        $result = $dataQuery->save();
        if ($result) {
            $this->emit('saved');
             return redirect()->route('teacher-and-staff-manage')->with('success', 'Update Successfully');
        $this->reset();
        } else {
            session()->flash('error', 'Not Update!');
        }

    }



    public function render()
    {
        return view('livewire.admin.administration.teacher-staff.edit',[
            'academyshift' => academyshift::select('id','shift')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'nationalities' => country::select('id','country','nationality','iso')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'religions' => religion::select('id','religionname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'bloodgroups' => bloodgroup::select('id','bloodgroupname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get()
        ])->layout('layouts.app');
    }
}
