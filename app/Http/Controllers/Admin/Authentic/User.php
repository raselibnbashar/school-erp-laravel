<?php

namespace App\Http\Controllers\Admin\Authentic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;

class User extends Controller
{
    public function exportXlsx()
    {
        return Excel::download(new UsersExport, 'authentic-users-list.xlsx');
    }

    public function exportCsv()
    {
        return Excel::download(new UsersExport, 'authentic-users-list.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    public function exportPdf()
    {
       return Excel::download(new UsersExport, 'authentic-users-list.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }




}
