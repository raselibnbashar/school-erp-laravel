<?php

namespace App\Http\Livewire\Admin\Certificate;

use App\Models\Certificate;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $showAddModal = false;
    public $student_name, $fathers_name, $mothers_name, $date_of_birth, $class, $section, $roll, $session, $class_teacher_name, $contact_number, $issue_date;

    protected $rules = [
        'student_name' => 'required|string|max:255',
        'fathers_name' => 'required|string|max:255',
        'mothers_name' => 'required|string|max:255',
        'date_of_birth' => 'required|date',
        'class' => 'required|string|max:100',
        'section' => 'required|string|max:100',
        'roll' => 'required|string|max:50',
        'session' => 'required|string|max:50',
        'class_teacher_name' => 'nullable|string|max:255',
        'contact_number' => 'nullable|string|max:25',
    ];

    public function openAddModal()
    {
        $this->reset();
        $this->showAddModal = true;
    }

    public function saveCertificate()
    {
        $this->validate();

        Certificate::create([
            'student_name' => $this->student_name,
            'fathers_name' => $this->fathers_name,
            'mothers_name' => $this->mothers_name,
            'date_of_birth' => $this->date_of_birth,
            'class' => $this->class,
            'section' => $this->section,
            'roll' => $this->roll,
            'session' => $this->session,
            'class_teacher_name' => $this->class_teacher_name,
            'contact_number' => $this->contact_number,
        ]);

        $this->showAddModal = false;
        session()->flash('message', 'Certificate created successfully.');
    }

    public function deleteCertificate($id)
    {
        $certificate = Certificate::findOrFail($id);
        $certificate->delete();
        session()->flash('message', 'Certificate deleted successfully.');
    }

    public function render()
    {
        $certificates = Certificate::latest()->paginate(10);
        return view('livewire.admin.certificate.index', [
            'certificates' => $certificates,
        ])->layout('layouts.app');
    }
}
