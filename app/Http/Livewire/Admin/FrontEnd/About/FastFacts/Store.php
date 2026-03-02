<?php

namespace App\Http\Livewire\Admin\FrontEnd\About\FastFacts;

use App\Models\FastFacts;
use App\Models\HeadPrincipal;
use Livewire\Component;
use Livewire\WithFileUploads;

class Store extends Component
{
    use WithFileUploads;

    public $image;

    public $openModal = false;

   protected $rules =[
        'image' => 'image|max:15|mimes:svg|dimensions:width=50,height=50',
   ];

//    protected $messages = [
//         'name.required' => 'Enter name...'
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
    // );

    // images store public in authority. The 'public' parent folder of 'authority'.
    $image = $this->image ? $this->image->store('fastfacts', 'public') : 'fastfacts/no-image.png';
            FastFacts::create([
                'image' => $image
            ]);


    $this->emit('saved');
    session()->flash('success', 'Save Successfully');
    $this->reset();
    // dd($this->year, $this->is_running);
   }

    public function render()
    {
        return view('livewire.admin.front-end.about.fast-facts.store');
    }
}
