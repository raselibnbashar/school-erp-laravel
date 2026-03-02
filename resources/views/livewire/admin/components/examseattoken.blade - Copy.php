<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Exam Seat Token</title>

    <style>
        * {
        margin: 0;
        padding: 0;
        border: 0;
        box-sizing: border-box;
        }

       body{
           margin: 15px;
        position: relative;
    }

    .main-sec{
        margin: 0;
        position: absolute;
        top: 0;
        left: 50%;
        -ms-transform: translate(-50%, -0);
        transform: translate(-50%, -0);
        /* height: 3.375in;
        width: 2.175in; */
        }

        .relative{
           position: relative;
       }
    </style>
</head>

<body>

   <table style="width: 100%;">
    @php
    $schoolinfo = App\Models\Schoolinfo::all();
    @endphp


        @foreach (array_chunk($result, 3) as $row)
            <tr>
             @foreach ($row as $value)

                <td style="width: 50%; padding:10px; text-align:center; height:35mm;">
                    <div style="border:10px groove #B714C4; height:35mm; padding: 5px;">
                        <p style="text-align: center;color: #B714C4; font-weight:bold; font-size:15px;margin-top:4px;">{{ Str::upper($schoolinfo[0]->schoolname) }}</p>
                        <p style="text-align: center; font-size:12px;">{{ $term }} {{ $value['session'] }}</p>

                        <p style="text-align: center; font-weight:bold;font-size:16px;margin:15px 0;">
                            <span style="border: 1px solid green; padding:5px 15px; border-radius:12px; color:green;">
                                {{ $value['studentname']  }}
                            </span>
                        </p>
                        <table style="width:100%;">
                            <td class="relative" style="text-align: center;width:33%; bottom:0;">
                                <div class="main-sec" style="border: 1px solid #B714C4; border-radius: 8px; padding:2px;width:70px;">
                                    <img class="" style="border-radius: 8px ;" width="70" src="{{ public_path('storage/'.$value['image']) }}" alt="">
                                </div>
                            </td>
                            <td style="text-align: center;width:34%;">

                                <p style="text-align:center;font-size:14px;">Class: <b>{{ $value['class'] }}</b></p>
                                <p style="text-align: center;font-size: 14px;">
                                    Class Roll: <b style="font-weight:bold;">{{ $value['roll'] }}</b>
                                </p>
                                <p style="text-align:center;font-size:14px;">Student ID: <b>{{ $value['sid'] }}</b></p>
                                <p style="text-align:center;font-size:14px;">Group: <b>{{ $value['group'] }}</b></p>
                                <p style="text-align:center;font-size:14px;">Section: <b>{{ $value['section'] }}</b></p>
                                <p style="text-align:center;font-size:14px;">Session: <b>{{ $value['session'] }}</b></p>
                            </td>
                            <td style="text-align: center;width:33%;">
                                <img class="margin: 20px 0px 0px 0px;" width="60%" src="{{ public_path('storage/'.$schoolinfo[0]->schoollogo) }}" alt="">
                                <h3 style="color: #B714C4; font-size:10px;">{{ Str::upper($schoolinfo[0]->schoolname) }}</h3>
                            </td>
                        </table>
                    </div>
                </td>


            @endforeach
            </tr>
        @endforeach




   </table>


</body>
</html>
