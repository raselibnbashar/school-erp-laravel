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
        font-family: 'Roboto', sans-serif;
        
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
                    <div style="border:5px groove #B714C4; height:38mm; padding: 5px;">
                        <p style="text-align: center;color: #B714C4; font-weight:bold; font-size:18px;margin-top:4px;">{{ Str::upper($schoolinfo[0]->schoolname) }}</p>
                        <p style="text-align: center; font-size:15px;margin-top: 2px;">{{ $term }} {{ $value['session'] }}</p>

                        
                            <p style="text-align: center; font-weight:bold;font-size:22px;margin:10px 0; border: 1px solid #000; 
                                         padding:3px; 
                                         border-radius:5px;
                                         text-transform: uppercase;
                                         white-space: nowrap; 
                                         overflow: hidden;
                                         text-overflow: ellipsis;
                                         ">
                                {{ $value['studentname']  }}
                            </span>
                        
                        <table style="width:100%;">
                            
                            <td style="text-align: left;width:67%;font-size:20px;">

                                <p>Class: <b>{{ $value['class'] }}</b></p>
                                <p>
                                    Class Roll: <b style="font-weight:bold;">{{ $value['roll'] }}</b>
                                </p>
                                </p>
                                <p">Group: <b>{{ $value['group'] }}</b></p>
                                <p>Section: <b>{{ $value['section'] }}</b></p>
                                <p>Student ID: <b>{{ $value['sid'] }}</b></p>
                                
                            </td>
                            
                            <td class="relative" style="text-align: center;width:33%; bottom:0;">
                                <div class="main-sec" style="border: 1px solid #B714C4; border-radius: 8px; padding:2px;width:95px;">
                                    <img class="" style="border-radius: 8px ;" width="95" src="{{ public_path('storage/'.$value['image']) }}" alt="">
                                </div>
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
