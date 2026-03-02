<?php

namespace App\Exports;

use App\Models\examroutine;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class examroutineExport implements FromView, ShouldAutoSize, WithStyles
{

    use Exportable;

    public $orderBy = 'id';
    public $orderAsc = true;


    // public function collection()
    // {
    //     return examroutine::all();
    // }

    // protected $examroutines;


    public function __construct(int $checked)
    {
        $this->checked = $checked;
        // dd($this->examroutines);
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text.
            1    => ['font' => ['bold' => true]],

            // Styling a specific cell by coordinate.
            // 'B2' => ['font' => ['italic' => true]],

        ];
    }

    public function view(): View
    {
        return view('livewire.admin.academy.exam-routine.routineexport', [
            'examroutine' => examroutine::where('term', '=', $this->checked)->get()

        ])->layout('layouts.app');
    }




}
