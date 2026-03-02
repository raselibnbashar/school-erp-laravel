<?php

namespace App\Http\Livewire\Admin\Authentic;

// use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Edit extends Component
{
    public $val;
    public $openModal = false;
    public $formId;

    public function mount($val){

        $this->formId = $val->id;

    }


    protected $rules =[
        'val.name' => ['required', 'min:2', 'max:30'],
        'val.email' => ['required', 'unique:users,email'],
        'val.plainpass' => ['required', 'min:6', 'max:12'],
        'val.role' => ['required', 'min:4', 'max:12'],
   ];

    public function updated($property){
        $this->validateOnly($property);
    }

    public function openModalToUpdate(){
        $this->resetErrorBag();
        $this->openModal = true;
    }

    public function update(){
        $this->val->update([
        'name' => $this->val->name,
        'email' => $this->val->email,
        'password' => Hash::make($this->val->plainpass),
        'plainpass' => $this->val->plainpass,
        'role' => $this->val->role,
        ]);

        session()->flash('success', 'Dashboard User Access Record Update Successful');

        $this->emit('saved');

        $this->reset();
    }

    public function render()
    {
        return view('livewire.admin.authentic.edit');
    }
}
