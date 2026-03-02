<?php

namespace App\Http\Livewire\Admin\FrontEnd\Others\Notice;

use Livewire\Component;

use App\Models\Notyse;

use Livewire\WithFileUploads;

class Store extends Component
{

    use WithFileUploads;

    public $file;
    public $title;
    
    public $processing = false;
    public $openModal = false;

   protected $rules =[
        'file' => 'max:4000|mimes:pdf,png,jpg',
        'title' => 'required|string'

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
       $this->processing = true; // Set processing flag to true
   
       $validatedData = $this->validate();
   
       $file = $this->file ? $this->file->store('file', 'public') : 'file/no-image.pdf';
       
       Notyse::create([
           'file' => $file,
           'title' => $this->title
       ]);
   
       $this->emit('saved');
       session()->flash('success', 'Save Successfully');
       $this->reset();
   
       $this->processing = false; // Set processing flag back to false after processing
   }
   

    public function render()
    {
        return view('livewire.admin.front-end.others.notice.store');
    }
}
