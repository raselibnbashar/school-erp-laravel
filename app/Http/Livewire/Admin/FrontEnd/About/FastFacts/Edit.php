<?php

namespace App\Http\Livewire\Admin\FrontEnd\About\FastFacts;

use App\Models\FastFacts;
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


    public function mount($val)
    {

        //begin:: Data Retrieve
        $queryData =  FastFacts::findOrFail($val->id);
        $this->aid = $queryData->id;
        $this->old_image = $queryData->image;
        //end:: Data Retrieve

    }

    public function openModalToUpdate(){
        $this->resetErrorBag();
        $this->openModal = true;
    }

    protected $rules =[
        'new_image' => 'image|max:15|mimes:svg|dimensions:width=50,height=50',
        'old_image' => 'image|max:15|mimes:svg|dimensions:width=50,height=50',

   ];

//    protected $messages = [
//         'name.required' => 'Enter name...',
//         'name.regex' => 'Only Valid Uppercase.',
//         'designation.required' => 'Write Designation...',
//         'designation.regex' => 'Only Valid Uppercase, Comma, Fullstop..',
//         'mobile.required' => 'Mobile/Phone Number Please...',
//         'mobile.regex' => 'Only Valid Numeric.',
//         'address.required' => 'Write Mailing Address...'
//     ];


    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }

    public function update()
    {
        // $validatedData = $this->validate();

        // dd($this->aid);
        $dataQuery = FastFacts::findOrFail($this->aid);


        $imgfile = "";
        $destination=public_path('storage\\'.$dataQuery->image);
        if ($this->new_image != null) {
            if(File::exists($destination)){
                File::delete($destination);
            }
            $imgfile = $this->new_image->store('fastfacts', 'public');
        } else {
            $imgfile = $this->old_image;
        }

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
        return view('livewire.admin.front-end.about.fast-facts.edit');
    }
}
