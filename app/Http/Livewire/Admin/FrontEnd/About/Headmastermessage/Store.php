<?php

namespace App\Http\Livewire\Admin\FrontEnd\About\Headmastermessage;

use App\Models\AboutHeadmaster;
use Livewire\Component;
use Livewire\WithFileUploads;

class Store extends Component
{

    use WithFileUploads;

    public $image;
    public $headline;
    public $message;
    public $openModal = false;

   protected $rules =[
        'image' => 'nullable|image|max:150|mimes:png,jpg,jpeg|dimensions:width=591,height=709',
        'headline' => 'required|string|max:1000',
        'message' => 'required|string|max:5000'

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
    $image = $this->image ? $this->image->store('headmastermessage', 'public') : 'headmastermessage/no-image.png';
            AboutHeadmaster::create([
                'image' => $image,
                'headline' => $this->headline,
                'message' => $this->message
            ]);


    $this->emit('saved');
    session()->flash('success', 'Save Successfully');
    $this->reset();
    // dd($this->year, $this->is_running);
   }

    public function render()
    {
        return view('livewire.admin.front-end.about.headmastermessage.store');
    }
}
