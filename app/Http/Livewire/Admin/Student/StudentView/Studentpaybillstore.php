<?php

namespace App\Http\Livewire\Admin\Student\StudentView;
use App\Models\studentbillpay;
use App\Models\billname;
use Livewire\Component;

class Studentpaybillstore extends Component
{

    public $classQuery;
    public $sid;
    public $session;
    public $class;
    public $section;
    public $group;
    public $voucherno;


    public $billname, $billmonthfrom ,$billmonthto, $billamount, $discount, $givenamount;

    public $inputs = [];
    public $i = 0;

    public function addField($i)
    {
        // $this->i++;
        // $this->fields[] = [
        //     'id' => $this->i,
        //     'billname' => '',
        //     'billmonthfrom' => '',
        //     'billmonthto' => '',
        //     'billamount' => '',
        //     'discount' => '',
        //     'givenamount' => ''
        // ];

        $i = $i + 1;

        $this->i = $i;

        array_push($this->inputs ,$i);
    }

    public function removeField($i)
    {
        unset($this->inputs[$i]);
    }





    public $openModal = false;



    public function mount($classQuery)
    {

        $this->sid = $classQuery[0]->studentid;
        $this->session = $classQuery[0]->session;
        $this->class = $classQuery[0]->class;
        $this->section = $classQuery[0]->section;
        $this->group = $classQuery[0]->group;

        $studentbillpay = studentbillpay::orderBy('id', 'desc')->first();
        // ->latest()->value('id');
        $this->voucherno = $studentbillpay->id ?? 0;
        // dd($classQuery[0]);

        $this->billnameValue = billname::all()->sortBy('id');

    }

    private function resetInputFields(){
        $this->billname = '';
        $this->billmonthfrom = '';
        $this->billmonthto = '';
        $this->billamount = '';
        $this->discount = '';
        $this->givenamount = '';
    }

//    protected $rules =[
//         'billname.0' => 'required',
//         'billmonthfrom.0' => 'required',
//         'billmonthto.0' => 'required',
//         'billamount.0' => 'required',
//         'discount.0' => 'required',
//         'givenamount.0' => 'required',
//         'billname.*' => 'required',
//         'billmonthfrom.*' => 'required',
//         'billmonthto.*' => 'required',
//         'billamount.*' => 'required',
//         'discount.*' => 'required',
//         'givenamount.*' => 'required'
//    ];

//    public function updated($propertyName){
//        $this->validateOnly($propertyName);
//    }

    public function openModalPopUpBox(){
        $this->resetErrorBag();
        $this->openModal = true;
    }


   public function store()
   {

    $validatedDate = $this->validate([
        'billname.0' => 'required',
        'billmonthfrom.0' => 'required',
        'billmonthto.0' => 'required',
        'billamount.0' => 'required',
        'discount.0' => 'required',
        'givenamount.0' => 'required',
        'billname.*' => 'required',
        'billmonthfrom.*' => 'required',
        'billmonthto.*' => 'required',
        'billamount.*' => 'required',
        'discount.*' => 'required',
        'givenamount.*' => 'required',
    ],
    [
        'billname.0.required' => 'Bill Name field is required',
        'billmonthfrom.0.required' => 'Bill Month from field is required',
        'billmonthto.0.required' => 'Bill Month to field is required',
        'billamount.0.required' => 'Bill Amount field is required',
        'discount.0.required' => 'Discount field is required',
        'givenamount.0.required' => 'Given Amount field is required',
        'billname.*.required' => 'billname field is required',
        'billmonthfrom.*.required' => 'billmonthfrom field is required',
        'billmonthto.*.required' => 'billmonthto field is required',
        'billamount.*.required' => 'billamount field is required',
        'discount.*.required' => 'discount field is required',
        'givenamount.*.required' => 'givenamount field is required',

    ]
);
    // $validatedData = $this->validate();
    // dd($this->sid, ($this->voucherno + 1));
    // billname::create([
    //     'billname' => $this->billname,
    //     'type' => $this->type,
    //    ]);

    foreach ($this->billname as $key => $value) {
        if(!empty($this->billname[$key]) && !empty($this->billmonthfrom[$key]) && !empty($this->billmonthto[$key]) && !empty($this->discount[$key]) && !empty($this->givenamount[$key])){
        studentbillpay::create([
            'sid' => $this->sid,
            'session' => $this->session,
            'class' => $this->class,
            'section' => $this->section,
            'group' => $this->group,
            'billname' => $this->billname[$key],
            'voucherno' => ($this->voucherno + 1),
            'billmonth' => ($this->billmonthfrom[$key].'-'.$this->billmonthto[$key]),
            'billamount' => $this->billamount[$key],
            'discount' => $this->discount[$key],
            'givenamount' => $this->givenamount[$key],
        ]);
    }
    }


    session()->flash('success', 'Bill Name Save Successful');
    // $this->emit('saved');
    // $this->reset();

    $this->inputs = [];
    $this->resetInputFields();

    session()->flash('success', 'Bill Name Save Successful');
     $this->emit('saved');
     $this->openModal = false;


   }



    public function render()
    {
        return view('livewire.admin.student.student-view.studentpaybillstore');
    }
}
