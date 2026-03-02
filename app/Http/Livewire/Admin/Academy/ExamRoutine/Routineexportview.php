<?php

namespace App\Http\Livewire\Admin\Academy\ExamRoutine;

use App\Models\examterm;
use Livewire\Component;
use Livewire\WithPagination;
use App\Exports\examroutineExport;
use Maatwebsite\Excel\Facades\Excel;
class Routineexportview extends Component
{
    use WithPagination;
    public $perpage = 5;
    public $search = '';
    public $orderBy = 'id';
    public $orderAsc = true;

    public $checked;

    public function render()
    {
        return view('livewire.admin.academy.exam-routine.routineexportview',[
            'data' => examterm::search($this->search)
            ->orderBy($this->orderBy, $this->orderAsc ? 'asc' : 'desc')
            ->paginate($this->perpage)
        ])->layout('layouts.app');
    }

    public function exportSelected()
    {

        return (new examroutineExport($this->checked))->download('Routine.xlsx');
        // return (new examroutineExport($this->checked))->download('data.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }

}
