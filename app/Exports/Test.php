<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
class Test implements FromQuery, WithHeadings
{

    use Exportable;

    private $columns = ['id','name','email','role'];

    public function query()
    {
        return User::query($this->columns)->select()->where('id', '=', 1);
    }

    public function headings(): array
    {
        return $this->columns;
    }


}
