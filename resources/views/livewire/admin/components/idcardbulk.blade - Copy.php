<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ID Card</title>
    <style>
         * {
        margin: 0;
        padding: 0;
        border: 0;
        box-sizing: border-box;
        }

       body{
        margin:30px auto;
        position: relative;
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
        
        .student-info {
    display: flex; 
    justify-content: space-between; 
}

.column {
    width: 48%; /* Adjust width as needed */
}
    </style>
</head>
<body>

@if(!empty($result))

    @php
        $schoolinfo = App\Models\Schoolinfo::all();
    @endphp
 @foreach ($result as $value)

 <div style="height: 1650px;">
    <div>
        <img style="position: absolute;top: 23.5%;left: 50%;width: 200px;margin-left: -100px; opacity: 0.1;"  src="{{ public_path('storage/'.$schoolinfo[0]->schoollogo) }}">
    </div>
        <div class="main">
            <div style="width: 2.0in; height:2.85in;">
                <div class="relative" style="height:60%;">
                    <div class="header">
                            <img  src="{{ public_path('storage/'.$schoolinfo[0]->schoollogo) }}" alt="">
                            <h3 style="color: #000080; font-size:18px;">{{ Str::upper($schoolinfo[0]->schoolname) }}</h3>
                            
                    </div>

                    <div class="main-sec" style="">
                    <img class="" style="" width="162" src="{{ public_path('storage/'.$value['image']) }}" alt="">
                    </div>
                </div>
                <div class="relative" style="height: 30%;">

                    <p style="font-size: 20px; text-align: center; background-color: #B714C4; margin:0px 5px 4px; color: #ffffff; border-radius: 6px;"><b>{{ strtoupper($value['studentname']) }}</b></p>

                  
                   <div style="text-align: center; margin: 1px 2px;">
                        <p style="display: inline-block; width: 44%; font-size: 15px; background-color: #006B55; margin: 1px 2px 0px; color: #ffffff; border-radius: 5px; padding: 2px; text-align: center;">
                            <b>
                               Roll No. : {{ $value['roll'] }} 
                            </b>
                            
                        </p>
                        
                        <p style="display: inline-block; width: 44%; font-size: 15px; background-color: #B00B69; margin: 1px 2px 0px; color: #ffffff; border-radius: 5px; padding: 2px; text-align: center;">
                            <b>
                                ID No. : {{ $value['studentid'] }}
                            </b>
                            
                        </p>
                    </div>

                    
                    <div style="text-align: center; margin: 1px 2px">
                        <p style="display: inline-block; width: 44%; font-size: 15px; background-color: #B00B69; margin: 1px 2px 0px; color: #ffffff; border-radius: 5px; padding: 2px; text-align: center;">
                                <b>
                                    Class: {{ $value['class'] }}
                                </b>
                            
                            </p>
                        
                        <p style="display: inline-block; width: 44%; font-size: 15px; background-color: #006B55; margin: 1px 2px 0px; color: #ffffff; border-radius: 5px; padding: 2px; text-align: center;">
                                <b>
                                    Section: {{ $value['section'] }}
                                </b>
                            </p>
                    </div>
                    
                    
                    <div style="text-align: center; margin: 1px 2px 0px;">
                        <p style="display: inline-block; width: 44%; font-size: 15px; background-color: #006B55; margin: 1px 2px 0px; color: #ffffff; border-radius: 5px; padding: 2px; text-align: center;">
                            <b>
                                 Group: {{ $value['group'] }}
                            </b>
                           
                        </p>
                        
                        <p style="display: inline-block; width: 44%;  font-size: 15px; background-color: #B00B69; margin: 1px 2px 0px; color: #ffffff; border-radius: 5px; padding: 2px; text-align: center;">
                            <b>
                                Session: {{ $value['session'] }}
                            </b>
                        </p>
                    </div>
                    
                   
                    
                    
                    
                    
                     <p style="font-size: 17px; text-align: center; font-weight: bold;">
                         Blood Group:    
                           
                            <b style="color: #FF0000;">
                                {{ $value['bloodgroup'] ?? 'Not identified' }}
                            </b>
                            
                            
                        
 
                    </p>
                    
                    
                    <p style="font-size:18px;color:#000080; text-align: center; ">{{ $schoolinfo[0]->schoolurl }}</p>
                      
       
                    

    

                </div>
                    

            </div>
        </div>


</div>

    {{-- <div style="page-break-after: always;"></div> --}}
    @endforeach
@endif
</body>
</html>
