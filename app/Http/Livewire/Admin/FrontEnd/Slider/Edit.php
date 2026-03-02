<?php

namespace App\Http\Livewire\Admin\FrontEnd\Slider;

use App\Models\Slider;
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

    public $caption;
    public $sort;


    public $aid;


    public function mount($val)
    {

        //begin:: Data Retrieve
        $queryData = Slider::findOrFail($val->id);
        $this->aid = $queryData->id;
        $this->old_image = $queryData->image;
        $this->caption = $queryData->caption;
        $this->sort = $queryData->sort;
        //end:: Data Retrieve

    }

    public function openModalToUpdate(){
        $this->resetErrorBag();
        $this->openModal = true;
    }

    protected $rules =[
        'new_image' => 'image|max:150|mimes:png,jpg,jpeg,svg',
        'old_image' => 'image|max:150|mimes:png,jpg,jpeg,svg',
        'caption' => 'required',
        'sort' => 'required'

   ];




    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }

    public function update()
    {
        // $validatedData = $this->validate();

        // dd($this->aid);
        $dataQuery =Slider::findOrFail($this->aid);


        $imgfile = "";
        $destination=public_path('storage\\'.$dataQuery->image);
        if ($this->new_image != null) {
            if(File::exists($destination)){
                File::delete($destination);
            }
            $imgfile = $this->new_image->store('slider', 'public');
        } else {
            $imgfile = $this->old_image;
        }

        $dataQuery->caption = $this->caption;
        $dataQuery->sort = $this->sort;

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
        return view('livewire.admin.front-end.slider.edit');
    }
}
