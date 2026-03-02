<?php

namespace App\Http\Livewire\Admin\FrontEnd\About\History;

use App\Models\History;
use Livewire\Component;

class Store extends Component
{

    public $headline;
    public $history;
    public $openModal = false;

   protected $rules =[
        'headline' => 'required|string|max:360',
        'history' => 'required|string|max:3000'

   ];

//    protected $messages = [
//         'name.required' => 'Enter name...',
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

            History::create([
                'headline' => $this->headline,
                'history' => $this->history
            ]);


    $this->emit('saved');
    session()->flash('success', 'Save Successfully');
    $this->reset();
    // dd($this->year, $this->is_running);
   }


    public function render()
    {
        return view('livewire.admin.front-end.about.history.store');
    }
}
