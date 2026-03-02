<?php

namespace App\Http\Livewire\Admin\FrontEnd\Others\Notice;

use Livewire\Component;

use App\Models\Notyse;

use Livewire\WithFileUploads;
use Illuminate\Support\Facades\File;

class Edit extends Component
{

    use WithFileUploads;

    public $val;
    public $openModal = false;


    public $old_file;
    public $new_file;

    public $title;
    
    public $processing = false;

    public $aid;


    public function mount($val)
    {

        //begin:: Data Retrieve
        $queryData = Notyse::findOrFail($val->id);
        $this->aid = $queryData->id;
        $this->old_file = $queryData->file;
        $this->title = $queryData->title;
       
        //end:: Data Retrieve

    }

    public function openModalToUpdate(){
        $this->resetErrorBag();
        $this->openModal = true;
    }

    protected $rules =[
        'new_file' => 'max:4000|mimes:png,jpg,jpeg,pdf',
        'old_file' => 'max:4000|mimes:png,jpg,jpeg,pdf',
        'title' => 'required|string'

   ];




    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }

    public function update()
    {
        // $validatedData = $this->validate();

        // dd($this->aid);
        $dataQuery =Notyse::findOrFail($this->aid);


        $pdffile = "";
        $destination=public_path('storage\\'.$dataQuery->file);
        if ($this->new_file != null) {
            if(File::exists($destination)){
                File::delete($destination);
            }
            $pdffile = $this->new_file->store('file', 'public');
        } else {
            $pdffile = $this->old_file;
        }

        $dataQuery->title = $this->title;

        $dataQuery->file = $pdffile;
        $result = $dataQuery->save();
        if ($result) {
            session()->flash('success', 'Update Successfully');
            $this->emit('saved');
            $this->reset();

            $this->processing = false;
        } else {
            session()->flash('error', 'Not Update!');
        }

    }

    public function render()
    {
        return view('livewire.admin.front-end.others.notice.edit');
    }
}
