<?php

namespace App\Http\Livewire\Admin\Academy\Chargedbill;

use App\Models\chargedbill;
use App\Models\academysession;
use App\Models\academyclass;
use App\Models\academygroup;
use App\Models\billname;
use Livewire\Component;

class Store extends Component
{
    public $billname = [];
    public $val = [];
    public $session;
    public $class;
    public $group;
    public $openModal = false;



   protected $rules =[
        'val.*.' => 'required',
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

    foreach($this->billname as $key => $dat){
        //   dd($this->idVal[$key]);
            // dd($this->val[$key]);
            chargedbill::updateOrCreate([
                //begin:: logic part
                'session' => $this->session,
                'class' => $this->class,
                'group' => $this->group,
                'billname' => $this->billname[$key],
                //end:: logic part
            ], [
                'session' => $this->session,
                'class' => $this->class,
                'group' => $this->group,
                'billname' => $this->billname[$key],
                'billamount' => $this->val[$key],
            ]);

        }

     session()->flash('success', 'Bill Name Save Successful');
     $this->emit('saved');
     $this->reset();
   }




   public $orderBy = 'id';
   public $orderAsc = true;

    public function render()
    {

        return view('livewire.admin.academy.chargedbill.store',[
            'academysession' => academysession::select('id', 'year', 'is_running')->orderBy($this->orderBy, $this->orderAsc ? 'desc' : 'asc')->get(),
            'academyclass' => academyclass::select('id','classname', 'classnamenumeric')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'academygroup' => academygroup::select('id','groupname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get(),
            'bill' => billname::select('id','billname')->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')->get()
        ]);
    }
}
