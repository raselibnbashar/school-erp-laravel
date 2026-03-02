<?php

namespace App\Http\Livewire\Admin\Authentic;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Store extends Component
{
    public $name;
    public $email;
    public $password;
    public $role;
    public $openModal = false;

   protected $rules =[
        'name' => ['required', 'min:2', 'max:30'],
        'email' => ['required', 'unique:users,email'],
        'password' => ['required', 'min:6', 'max:12'],
        'role' => ['required', 'min:4', 'max:12'],
   ];

   public function updated($propertyName){
       $this->validateOnly($propertyName);
   }

   public function openModalToCreateTag(){
    $this->resetErrorBag();
    $this->openModal = true;
   }


   public function store(){
    User::create([
        'name' => $this->name,
        'email' => $this->email,
        'password' => Hash::make($this->password),
        'plainpass' => $this->password,
        'role' => $this->role,
       ]);



    session()->flash('success', 'Dashboard User Access Record Save Successful');
    $this->emit('saved');
    $this->reset();
   }

    public function render()
    {
        return view('livewire.admin.authentic.store');
    }
}
