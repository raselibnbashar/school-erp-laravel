<?php

namespace App\Http\Livewire\Admin\Dashboard\SchoolInfo;

use App\Models\Schoolinfo;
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

    public $schoolname;
    public $schoolphone;
    public $schoolemail;
    public $schooladdress;
    public $schoolurl;


    public $aid;


    public function mount($val)
    {

        //begin:: Data Retrieve
        $queryData = Schoolinfo::findOrFail($val->id);
        $this->aid = $queryData->id;
        $this->old_image = $queryData->schoollogo;
        $this->schoolname = $queryData->schoolname;
        $this->schoolphone = $queryData->schoolphone;
        $this->schoolemail = $queryData->schoolemail;
        $this->schoolurl = $queryData->schoolurl;
        $this->schooladdress = $queryData->schooladdress;
        //end:: Data Retrieve

    }

    public function openModalToUpdate(){
        $this->resetErrorBag();
        $this->openModal = true;
    }

    protected $rules =[
        'new_image' => 'nullable|image|max:150|mimes:png,svg',
        'old_image' => 'nullable|image|max:150|mimes:png,svg',
        'schoolname' => 'required|string|max:100',
        'schoolphone' => 'required|string|max:50',
        'schoolemail' => 'required|string|max:40',
        'schoolurl' => 'nullable|string|max:40',
        'schooladdress' => 'required|string|max:200'

   ];




    public function updated($propertyName){
        $this->validateOnly($propertyName);
    }

    public function update()
    {
        // $validatedData = $this->validate();

        // dd($this->aid);
        $dataQuery =Schoolinfo::findOrFail($this->aid);


        $imgfile = "";
        $destination=public_path('storage\\'.$dataQuery->image);
        if ($this->new_image != null) {
            if(File::exists($destination)){
                File::delete($destination);
            }
            $imgfile = $this->new_image->store('schoolinfo', 'public');
        } else {
            $imgfile = $this->old_image;
        }

        $dataQuery->schoolname = $this->schoolname;
        $dataQuery->schoolphone = $this->schoolphone;
        $dataQuery->schoolemail = $this->schoolemail;
        $dataQuery->schoolurl = $this->schoolurl;
        $dataQuery->schooladdress = $this->schooladdress;


        $dataQuery->schoollogo = $imgfile;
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
        return view('livewire.admin.dashboard.school-info.edit');
    }
}
