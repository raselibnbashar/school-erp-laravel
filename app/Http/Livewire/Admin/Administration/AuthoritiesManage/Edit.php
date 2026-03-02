<?php

namespace App\Http\Livewire\Admin\Administration\AuthoritiesManage;

use App\Models\Authority;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\File;

class Edit extends Component
{

    use WithFileUploads;

    public $val;
    public $openModal = false;


    public $old_image;
    public $new_image;



    public $aid;
    public $name;
    public $designation;
    public $address;
    public $mobile;
    public $active;
    public $startdate;
    public $enddate;

    public function mount($val)
    {

        //begin:: Data Retrieve
        $authorityData = Authority::findOrFail($val->id);
        $this->aid = $authorityData->id;
        $this->old_image = $authorityData->image;
        $this->name = $authorityData->name;
        $this->designation = $authorityData->designation;
        $this->startdate = $authorityData->startdate;
        $this->enddate = $authorityData->enddate;
        $this->mobile = $authorityData->mobile;
        $this->active = $authorityData->active;
        $this->address = $authorityData->address;
        //end:: Data Retrieve

    }

    public function openModalToUpdate(){
        $this->resetErrorBag();
        $this->openModal = true;
    }

    protected $rules =[
        'new_image' => 'image|max:100|mimes:png,jpg,jpeg|dimensions:width=300,height=300',
        'old_image' => 'image|max:100|mimes:png,jpg,jpeg|dimensions:width=300,height=300',
        'name' => 'required|regex:/^[A-Z\s]+$/',
        // 'name' => 'required|regex:/^[a-zA-Z0-9]+$/',
        'designation' => 'required|regex:/^(.?,?[A-Z\s])+$/',
        'mobile' => 'required|regex:/^[0-9]+$/',
        'startdate' => 'required',
        'address' => 'required'

   ];

   protected $messages = [
        'name.required' => 'Enter name...',
        'name.regex' => 'Only Valid Uppercase.',
        'designation.required' => 'Write Designation...',
        'designation.regex' => 'Only Valid Uppercase, Comma, Fullstop..',
        'mobile.required' => 'Mobile/Phone Number Please...',
        'mobile.regex' => 'Only Valid Numeric.',
        'address.required' => 'Write Mailing Address...'
    ];


    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }

    public function update()
    {
        // $validatedData = $this->validate();

        // dd($this->aid);
        $authorityQuery =Authority::findOrFail($this->aid);


        $imgfile = "";
        $destination=public_path('storage\\'.$authorityQuery->image);
        if ($this->new_image != null) {
            if(File::exists($destination)){
                File::delete($destination);
            }
            $imgfile = $this->new_image->store('authority', 'public');
        } else {
            $imgfile = $this->old_image;
        }

        $authorityQuery->name = $this->name;
        $authorityQuery->designation = $this->designation;
        $authorityQuery->startdate = $this->startdate;
        $authorityQuery->enddate = $this->enddate;
        $authorityQuery->mobile = $this->mobile;
        $authorityQuery->active = $this->active;
        $authorityQuery->address = $this->address;
        $authorityQuery->image = $imgfile;
        $result = $authorityQuery->save();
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
        return view('livewire.admin.administration.authorities-manage.edit');
    }
}
