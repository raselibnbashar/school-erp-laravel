<?php

namespace App\Http\Livewire\Admin\Academy\Examgrading;

use App\Models\academyclass;
use App\Models\examgrading;
use Livewire\Component;

class Store extends Component
{

    public $grade;
    public $gpa;
    public $markbegin;
    public $markend;



    public $openModal = false;

   protected $rules =[

        'grade' => 'required',
        'gpa' => 'required|numeric',
        'markbegin' => 'required|numeric',
        'markend' => 'required|numeric'

   ];

   public function updated($propertyName){
       $this->validateOnly($propertyName);
   }

   public function openModalPopUpBox(){
    $this->resetErrorBag();
    $this->openModal = true;
   }


   public function store()
   {
    examgrading::create([
        'grade' => $this->grade,
        'gpa' => $this->gpa,
        'markbegin' => $this->markbegin,
        'markend' => $this->markend
       ]);


    $this->emit('saved');
    session()->flash('success', 'Exam Grade Add Successfully');
    $this->reset();
    // dd($this->year, $this->is_running);
   }

   public $orderBy = 'id';
    public $orderAsc = true;

    public function render()
    {
        return view('livewire.admin.academy.examgrading.store');
    }
}
