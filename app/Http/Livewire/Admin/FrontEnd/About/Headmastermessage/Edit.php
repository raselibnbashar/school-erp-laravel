<?php

namespace App\Http\Livewire\Admin\FrontEnd\About\Headmastermessage;

use App\Models\AboutHeadmaster;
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

    public $headline;
    public $message;


    public $aid;


    public function mount($val)
    {

        //begin:: Data Retrieve
        $queryData = AboutHeadmaster::findOrFail($val->id);
        $this->aid = $queryData->id;
        $this->old_image = $queryData->image;
        $this->headline = $queryData->headline;
        $this->message = $queryData->message;
        //end:: Data Retrieve

    }

    public function openModalToUpdate(){
        $this->resetErrorBag();
        $this->openModal = true;
    }

    protected $rules =[
        'new_image' => 'image|max:150|mimes:png,jpg,jpeg|dimensions:width=591,height=709',
        'old_image' => 'image|max:150|mimes:png,jpg,jpeg',
        'headline' => 'required|string|max:1000',
        'message' => 'required|string|max:5000'

   ];




    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }

    public function update()
    {
        // $validatedData = $this->validate();

        // dd($this->aid);
        $dataQuery =AboutHeadmaster::findOrFail($this->aid);


        $imgfile = "";
        $destination=public_path('storage\\'.$dataQuery->image);
        if ($this->new_image != null) {
            if(File::exists($destination)){
                File::delete($destination);
            }
            $imgfile = $this->new_image->store('headmastermessage', 'public');
        } else {
            $imgfile = $this->old_image;
        }

        $dataQuery->headline = $this->headline;
        $dataQuery->message = $this->message;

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
        return view('livewire.admin.front-end.about.headmastermessage.edit');
    }
}
