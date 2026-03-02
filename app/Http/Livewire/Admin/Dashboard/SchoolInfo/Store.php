<?php

namespace App\Http\Livewire\Admin\Dashboard\SchoolInfo;

use App\Models\Schoolinfo;
use Livewire\Component;
use Livewire\WithFileUploads;
class Store extends Component
{

    use WithFileUploads;

    public $schoollogo;
    public $schoolname;
    public $schoolphone;
    public $schoolemail;
    public $schooladdress;
    public $schoolurl;
    public $openModal = false;

   protected $rules =[
        'schoollogo' => 'nullable|image|max:150|mimes:png,svg',
        'schoolname' => 'required|string|max:100',
        'schoolphone' => 'required|string|max:50',
        'schoolemail' => 'required|string|max:40',
        'schoolurl' => 'nullable|string|max:40',
        'schooladdress' => 'required|string|max:200'

   ];

//    protected $messages = [
//         'name.required' => 'Enter name...',
//         'name.regex' => 'Only Valid Uppercase.',
//         'designation.required' => 'Write Designation...',
//         'designation.regex' => 'Only Valid Uppercase, Comma, Fullstop.',
//         'mobile.required' => 'Mobile/Phone Number Please...',
//         'mobile.regex' => 'Only Valid Numeric.',
//         'address.required' => 'Write Mailing Address...'
//     ];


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
    // images store public in schoolinfo. The 'public' parent folder of 'schoolinfo'.
    $image = $this->schoollogo ? $this->schoollogo->store('schoolinfo', 'public') : 'schoolinfo/no-image.png';
            Schoolinfo::create([
                'schoollogo' => $image,
                'schoolname' => $this->schoolname,
                'schoolphone' => $this->schoolphone,
                'schoolemail' => $this->schoolemail,
                'schoolurl' => $this->schoolurl,
                'schooladdress' => $this->schooladdress
            ]);


    $this->emit('saved');
    session()->flash('success', 'Save Successfully');
    $this->reset();
    // dd($this->year, $this->is_running);
   }

    public function render()
    {
        return view('livewire.admin.dashboard.school-info.store');
    }
}
