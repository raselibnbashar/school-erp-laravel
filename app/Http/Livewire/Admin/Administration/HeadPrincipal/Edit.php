<?php

namespace App\Http\Livewire\Admin\Administration\HeadPrincipal;

use App\Models\HeadPrincipal;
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
        $queryData = HeadPrincipal::findOrFail($val->id);
        $this->aid = $queryData->id;
        $this->old_image = $queryData->image;
        $this->name = $queryData->name;
        $this->designation = $queryData->designation;
        $this->startdate = $queryData->startdate;
        $this->enddate = $queryData->enddate;
        $this->mobile = $queryData->mobile;
        $this->active = $queryData->active;
        $this->address = $queryData->address;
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
        $dataQuery =HeadPrincipal::findOrFail($this->aid);


        $imgfile = "";
        $destination=public_path('storage\\'.$dataQuery->image);
        if ($this->new_image != null) {
            if(File::exists($destination)){
                File::delete($destination);
            }
            $imgfile = $this->new_image->store('headPrincipal', 'public');
        } else {
            $imgfile = $this->old_image;
        }

        $dataQuery->name = $this->name;
        $dataQuery->designation = $this->designation;
        $dataQuery->startdate = $this->startdate;
        $dataQuery->enddate = $this->enddate;
        $dataQuery->mobile = $this->mobile;
        $dataQuery->active = $this->active;
        $dataQuery->address = $this->address;
        $dataQuery->image = $imgfile;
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
        return view('livewire.admin.administration.head-principal.edit');
    }
}
