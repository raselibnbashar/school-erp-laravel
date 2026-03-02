<?php

namespace App\Http\Livewire\Admin\FrontEnd\Slider;

use App\Models\Slider;
use Livewire\Component;
use Livewire\WithFileUploads;

class Store extends Component
{

    use WithFileUploads;

    public $image;
    public $caption;
    public $sort;
    public $openModal = false;

   protected $rules =[
        'image' => 'image|max:150|mimes:png,jpg,jpeg,svg|dimensions:width=1600,height=560',
        'caption' => 'required',
        'sort' => 'required'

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


    // images store public in authority. The 'public' parent folder of 'authority'.
    $image = $this->image ? $this->image->store('slider', 'public') : 'slider/no-image.png';
            Slider::create([
                'image' => $image,
                'caption' => $this->caption,
                'sort' => $this->sort
            ]);


    $this->emit('saved');
    session()->flash('success', 'Save Successfully');
    $this->reset();
    // dd($this->year, $this->is_running);
   }

    public function render()
    {
        return view('livewire.admin.front-end.slider.store');
    }
}
