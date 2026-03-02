<?php

namespace App\Http\Livewire\Admin\Student\StudentDashboard;

use App\Models\studentadmission;
use App\Models\studentsubprofile;
use Livewire\Component;

use Livewire\WithPagination;
class Studentdashboardindex extends Component
{

    use WithPagination;
    public $perpage = 36;
    public $search = '';
    public $orderBy = 'id';
    public $orderAsc = true;

    public $recordCount;

    public function mount()
    {
        
        // Fetch data from the database and count the records with the given condition
        $this->recordCount = studentsubprofile::where('active', 1)->count(); 
    }



    public function render()
    {
        return view('livewire.admin.student.student-dashboard.studentdashboardindex',[
            'data' => studentadmission::search($this->search)
            ->inRandomOrder()
            ->paginate($this->perpage)
        ]);
    }
}