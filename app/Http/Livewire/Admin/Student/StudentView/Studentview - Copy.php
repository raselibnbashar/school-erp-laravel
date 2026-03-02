<?php

namespace App\Http\Livewire\Admin\Student\StudentView;

use App\Models\Employee;
use Livewire\Component;
use Milon\Barcode\DNS1D;

class Studentview extends Component
{
    public $employees, $name, $email, $employee_id;
    public $updateMode = false;
    public $inputs = [];
    public $i = 1;
    public $selectVal;


    public $mountData;
    public $barcode;


    public function mount()
    {
        $this->mountData = Employee::all();
        // $this->barcode = DNS1D::getBarcodeSVG('1', 'C39E', 5, 55);
        // dd($this->barcode);
    }

    public function add($i)
    {

            $i = $i + 1;
            $this->i = $i;
            array_push($this->inputs , $i);

    }

    protected $rules =[
        'name.0' => 'max:2|numeric',
        'email.0' => 'unique:employees,email',
        'name.*' => 'max:2|numeric',
        'email.*' => 'unique:employees,email',
    ];

    protected $messages = [

        'name.0.numeric' => 'The Name Only Use Numeric.'

    ];

    public function updated($propertyName){
        $this->validateOnly($propertyName);
     }

    public function remove($i)
    {

            unset($this->inputs[$i]);


    }


    private function resetInputFields(){
        $this->name = '';
        $this->email = '';
    }

    public function store()
    {

        // dd($this->id);
        $validatedDate = $this->validate([
                'name.0' => 'required',
                'email.0' => 'required',
                'name.*' => 'required',
                'email.*' => 'required|email',
            ],
            [
                'name.0.required' => 'name field is required',
                'email.0.required' => 'email field is required',
            'email.0.email' => 'The email must be a valid email address.',
                'name.*.required' => 'name field is required',
                'email.*.required' => 'email field is required',
                'email.*.email' => 'The email must be a valid email address.',
            ]
        );

        foreach ($this->name as $key => $value) {
            Employee::create([
                'barcode' => $this->barcode = DNS1D::getBarcodeSVG($this->id[$key], 'C39E', 5, 55),
                'name' => $this->name[$key],
                'email' => $this->email[$key]
            ]);
        }

        $this->inputs = [];

        $this->resetInputFields();

        session()->flash('message', 'Employee Has Been Created Successfully.');
    }

    public function render()
    {
        return view('livewire.admin.student.student-view.studentview')->layout('layouts.app');
    }
}
