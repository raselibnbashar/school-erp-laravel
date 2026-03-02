<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admit Card</title>


    <style>



         * {
        margin: 0;
        padding: 0;
        border: 0;
        box-sizing: border-box;
        }

       body{
        margin:5mm;
        position: relative;
        font-family: 'Roboto', sans-serif;
    }

        .relative{
           position: relative;
       }

        .main{
        margin: 0;
        position: absolute;
        top: 20%;
        left: 50%;
        -ms-transform: translate(-50%, -50%);
        transform: translate(-50%, -50%);
        /* height: 3.375in;
        width: 2.175in; */
        }

        .main-2{
        margin: 0;
        position: absolute;
        top: 55%;
        left: 50%;
        -ms-transform: translate(-50%, -50%);
        transform: translate(-50%, -50%);
        z-index: 1000;
        /* height: 3.375in;
        width: 2.175in; */
        }

        .main-sec{
        margin: 0;
        position: absolute;
        bottom: 0;
        left: 50%;
        -ms-transform: translate(-50%, -0);
        transform: translate(-50%, -0);
        /* height: 3.375in;
        width: 2.175in; */
        }

        .center{
        margin: 0;
        position: absolute;
        top: 50%;
        left: 50%;
        -ms-transform: translate(-50%, -50);
        transform: translate(-50%, -50);
        /* height: 3.375in;
        width: 2.175in; */
        }

        .header {
        text-align: center;
        margin-top: 4px;
        }
        .text-center{
            text-align: center;
        }
        .w-full{
            width: 100%;
        }


    </style>
</head>
<body>
<table style="width: 100%;">

    @if(!empty($result))

    @php
        $schoolinfo = App\Models\Schoolinfo::all();
    @endphp


        @foreach (array_chunk($result, 1) as $row)
        <tr style="margin: 10px 0px;">
        @foreach ($row as $value)



            <td style="width: 50%; padding:10px; text-align:center; height:132mm;">
                <div style="border:8px groove #000080; height:132mm; padding: 5px; position: relative;">
                    <img width="70%" style="opacity: 0.1;position: absolute;top: 50%;left: 50%;transform: translate(-50%, -50%);"  src="{{ public_path('storage/'.$schoolinfo[0]->schoollogo) }}">
                     <table class="w-full">
                        <tr>
                            <td style="width: 25%; text-align:center;">
                                <img width="45%" src="{{ public_path('storage/'.$schoolinfo[0]->schoollogo) }}">

                            </td>
                            <td style="width: 50%; text-align:center;">
                                <p style="color: #000080; font-size:35px;font-weight:bold;">{{ Str::upper($schoolinfo[0]->schoolname) }}</p>
                                <p style="font-size: 18px;">{{ Str::title($schoolinfo[0]->schooladdress) }}</p>

                            </td>
                            <td style="width: 25%; text-align:center;">

                                    <img style="border-radius: 8px; margin-top:10px;" width="35%" src="{{ public_path('storage/'.$value['image']) }}" alt="">

                            </td>
                        </tr>
                    </table>

                    <div style="margin:0 30px;">
                        <table class="w-full" style="font-size: 20px;">
                            <tr>
                                <td style="width: 20%">{!! DNS1D::getBarcodeHTML($value['studentid'], 'C39E') !!}</td>
                                <td style="width: 60%; text-align:center;">
                                    <span><b style="font-size: 22px">Admit Card</b></span>
                                    <p>{{ $term }} {{ $value['session'] }}</p>
                                </td>
                                <td style="width: 20%"></td>
                            </tr>
                        </table>
                    </div>


                    <div style="margin:10px 30px;">

                        <table class="w-full" style="font-size:17px; border:1px dotted #000;">

                                <tr>
                                    <td style="width: 20%;">
                                        Examinee's Name
                                    </td>
                                    <td style="width: 30%;">
                                        : <b>{{ $value['studentname'] }}</b>
                                    </td>
                                    <td style="width: 20%;">
                                        Class Roll
                                    </td>
                                    <td style="width: 30%;">
                                        : <b>{{ $value['roll'] }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;">
                                        Father's Name
                                    </td>
                                    <td style="width: 30%;">
                                        : <b>{{ $value['fathernameen'] }}</b>
                                    </td>
                                    <td style="width: 20%;">
                                        Class
                                    </td>
                                    <td style="width: 30%;">
                                        : <b>{{ $value['class'] }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;">
                                        Mother's Name
                                    </td>
                                    <td style="width: 30%;">
                                        : <b>{{ $value['mothernameen'] }}</b>
                                    </td>
                                    <td style="width: 20%;">
                                        Group
                                    </td>
                                    <td style="width: 30%;">
                                        : <b>{{ $value['group'] }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;">
                                        Date of Birth
                                    </td>
                                    <td style="width: 30%;">
                                        : 
                                    </td>
                                    <td style="width: 20%;">
                                        Section
                                    </td>
                                    <td style="width: 30%;">
                                        : <b>{{ $value['section'] }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 20%;">
                                        Student ID
                                    </td>
                                    <td style="width: 30%;">
                                        : <b>{{ $value['studentid'] }}</b>
                                    </td>
                                    <td style="width: 20%;">
                                        Session
                                    </td>
                                    <td style="width: 30%;">
                                        : <b>{{ $value['session'] }}</b>
                                    </td>
                                </tr>
                        </table>

                    </div>

                    @php
                        $examroutine = App\Models\examroutine::join('academicsubjects', 'academicsubjects.id', '=', 'examroutines.subject')
                                                                ->where([
                                                                        ['examroutines.year', '=', $value['session']],
                                                                        ['examroutines.class', '=', $value['class']],
                                                                        ['examroutines.section', '=', $section],
                                                                        ['examroutines.group', '=', $group],

                                        ['examroutines.term', '=', $term]
                                                                ])->select(
                                                                    'academicsubjects.subjectname as subject',
                                                                    'academicsubjects.subjectcode as subjectcode',
                                                                    'examroutines.date as date',
                                                                    'examroutines.starttime as starttime',
                                                                    'examroutines.endtime as endtime'
                                                                )->orderBy('examroutines.date', true ? 'asc' : 'desc')
                                                                ->get();
                        $i = 1;
                    @endphp

                    <div style="margin:0 30px;">
                        <table class="w-full text-center" style="border: 1px solid black; border-collapse: collapse;">
                            <thead style="font-size: 18px; font-weight:bold;">
                                <tr style="border:none;">
                                    <th colspan="4" style="border:none;">
                                        Exam Routine
                                    </th>
                                </tr>
                                <tr>
                                    <th style="border: 1px solid black; border-collapse: collapse;">SN</th>
                                    <th style="border: 1px solid black; border-collapse: collapse;">Subject</th>
                                    <th style="border: 1px solid black; border-collapse: collapse;">Examination Date</th>
                                    <th style="border: 1px solid black; border-collapse: collapse;">Timing</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 17px;">
                            @foreach ($examroutine as $examdata)
                            <tr>
                                <td style="border: 1px solid black; border-collapse: collapse;">{{ $i++ }}</td>
                                <td style="border: 1px solid black; border-collapse: collapse;">{{ $examdata->subject }} ({{ $examdata->subjectcode }})</td>
                                <td style="border: 1px solid black; border-collapse: collapse;">{{ Carbon\Carbon::parse($examdata->date)->format('l, jS F, Y') }}</td>
                                <td style="border: 1px solid black; border-collapse: collapse;">{{ Str::upper($examdata->starttime) }} to {{ Str::upper($examdata->endtime) }}</td>

                            </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>

                    <div style="position: absolute; width:100%; bottom:8px; margin:5px 10px;">
                        <table class="w-full">
                            <tr>
                                <td colspan="4" style="width:18%;">

                                    <img width="" src="{{ public_path('assets/01.svg') }}">
                                </td>




                                <td style="width:20%;vertical-align: bottom;">
                                    <span>
                                          <img style="margin-left:48px" width="42%" src="{{ public_path('assets/sign.png') }}">
                                    </span>
                                    <span style="border-top: 1px solid #000;">Principal/Director</span>
                                </td>
                            </tr>
                        </table>
                    </div>

                    </div>





                </div>
            </td>


        @endforeach
        </tr>
        @endforeach


    @endif
</table>
</body>
</html>
