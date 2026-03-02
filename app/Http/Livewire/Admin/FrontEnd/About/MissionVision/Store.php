<?php

namespace App\Http\Livewire\Admin\FrontEnd\About\MissionVision;

use App\Models\MissionAndVision;
use Livewire\Component;

class Store extends Component
{

    public $mission;
    public $vision;
    public $active;
    public $openModal = false;

   protected $rules =[

        'mission' => 'required|string|max:1000',
        'vision' => 'required|string|max:1000',
        'active' => 'required'

   ];

//    protected $visions = [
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


            MissionAndVision::create([
                'mission' => $this->mission,
                'vision' => $this->vision,
                'active' => $this->active
            ]);


    $this->emit('saved');
    session()->flash('success', 'Save Successfully');
    $this->reset();
    // dd($this->year, $this->is_running);
   }

    public function render()
    {
        return view('livewire.admin.front-end.about.mission-vision.store');
    }
}
