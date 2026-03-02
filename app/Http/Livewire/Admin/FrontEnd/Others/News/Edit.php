<?php

namespace App\Http\Livewire\Admin\FrontEnd\Others\News;

use Livewire\Component;
use App\Models\news;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\File;

class Edit extends Component
{

    use WithFileUploads;

    public $val;
    public $openModal = false;


    public $old_image;
    public $new_image;

    public $title;
    public $description;


    public $aid;


    public function mount($val)
    {

        //begin:: Data Retrieve
        $queryData = news::findOrFail($val->id);
        $this->aid = $queryData->id;
        $this->old_image = $queryData->image;
        $this->title = $queryData->title;
        $this->description = $queryData->description;
        //end:: Data Retrieve

    }

    public function openModalToUpdate(){
        $this->resetErrorBag();
        $this->openModal = true;
    }

    protected $rules =[
        'new_image' => 'image|max:250|mimes:png,jpg,jpeg',
        'old_image' => 'image|max:250|mimes:png,jpg,jpeg',
        'title' => 'required|string|max:360',
        'description' => 'required|string'

   ];




    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }

    public function update()
    {
        // $validatedData = $this->validate();

        // dd($this->aid);
        $dataQuery =news::findOrFail($this->aid);


        $imgfile = "";
        $destination=public_path('storage\\'.$dataQuery->image);
        if ($this->new_image != null) {
            if(File::exists($destination)){
                File::delete($destination);
            }
            $imgfile = $this->new_image->store('news', 'public');
        } else {
            $imgfile = $this->old_image;
        }

        $dataQuery->title = $this->title;
        $dataQuery->description = $this->description;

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
        return view('livewire.admin.front-end.others.news.edit');
    }
}
