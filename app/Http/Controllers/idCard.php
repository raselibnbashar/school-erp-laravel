<?php

namespace App\Http\Controllers;

use App\Models\studentadmission;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
class idCard extends Controller
{
    public function studentID($sid)
    {

    // dd($request->session);
    $examTerm =1;
    // $sid = str_replace('-', ' ', $sid);
    $filename = $sid;


        $data = studentadmission::where('id', '=', $sid)
                                    ->get();

        $pdf = Pdf::loadView('livewire.admin.components.idcard', ['data' => $data]);
        return $pdf->download($filename.'.pdf');
    }
}
