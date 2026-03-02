<?php

namespace App\Http\Livewire\Admin\Administration\AuthoritiesManage;

use App\Models\Authority;
use Livewire\Component;
use Livewire\WithFileUploads;

class Store extends Component
{

    use WithFileUploads;

    public $image;
    public $name;
    public $designation;
    public $address;
    public $mobile;
    public $active;
    public $startdate;
    public $enddate;
    public $openModal = false;

   protected $rules =[
        'image' => 'nullable|image|max:100|mimes:png,jpg,jpeg|dimensions:width=300,height=300',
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
        'designation.regex' => 'Only Valid Uppercase, Comma, Fullstop.',
        'mobile.required' => 'Mobile/Phone Number Please...',
        'mobile.regex' => 'Only Valid Numeric.',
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

    // dd(
        // $this->image,
        // $this->name,
        // $this->startdate,
        // $this->enddate,
        // $this->designation,
        // $this->address,
        // $this->mobile,
        // $this->active

    // );
    // images store public in authority. The 'public' parent folder of 'authority'.
    $image = $this->image ? $this->image->store('authority', 'public') : 'authority/no-image.png';
            Authority::create([
                'image' => $image,
                'name' => $this->name,
                'startdate' => $this->startdate,
                'enddate' => $this->enddate,
                'designation' => $this->designation,
                'address' => $this->address,
                'mobile' => $this->mobile,
                'active' => $this->active
            ]);


    $this->emit('saved');
    session()->flash('success', 'Authority Member Save Successfully');
    $this->reset();
    // dd($this->year, $this->is_running);
   }

    public function render()
    {
        return view('livewire.admin.administration.authorities-manage.store');
    }
}
