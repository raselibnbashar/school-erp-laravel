<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Students-List</title>
    <style>



    </style>
</head>

<body>
    <div>
        @php
        $schoolinfo = App\Models\Schoolinfo::all();
         @endphp
            
        <table width="100%">
                <tr>
                    <td width="100%" style="text-align: center;">
                            
                        <img width="4%" src="{{ public_path('storage/'.$schoolinfo[0]->schoollogo) }}" alt="">
                    
                </td>
                </tr>
    
                <tr>
                    <td style="width: 100%; text-align:center;color: #000080; font-size:30px;font-weight:bold;">
                        {{ Str::upper($schoolinfo[0]->schoolname) }}
                        
                    </td>
                </tr>
                <tr>
                    <td style="width: 100%; text-align:center;font-size:22px;font-weight:bold;">
                        
                        {{ Str::title($schoolinfo[0]->schooladdress) }}
    
                    </td>
                </tr>
            </table>
            
        <br/>
        
        @if (!empty($students) && count($students) > 0)

              
            <table width="100%">
                
    
                <tr>
                    <td style="width: 100%; text-align:center;font-size:30px;font-weight:bold;">
                        
                        Students List
    
                    </td>
                </tr>


             </table>

            <table width="100%" style="margin-bottom: 6px;">
                
    
                

                <tr>
                    <td style="width: 25%; text-align:center;font-size:22px;font-weight:bold;">
                        
                        Session:
                        {{ $students[0]->session }}
    
                    </td>

                    <td style="width: 25%; text-align:center;font-size:22px;font-weight:bold;">
                        
                        Class: {{ $students[0]->class }}
    
                    </td>

                    <td style="width: 25%; text-align:center;font-size:22px;font-weight:bold;">
                        
                        Section: {{ $students[0]->section }}
    
                    </td>

                    <td style="width: 25%; text-align:center;font-size:22px;font-weight:bold;">
                        
                        Section: {{ $students[0]->group }}
    
                    </td>
                    
                    
                </tr>
                
    
    
             </table>
             
        @endif
        
        <br/>

        <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="width:2%; border: 1px solid black; text-align: center; padding: 8px;">SN</th>
                        
                        <th style="width:5%; border: 1px solid black; text-align: center; padding: 8px;">Image</th>
                        
                        <th style="width:20%; border: 1px solid black; text-align: center; padding: 8px;">Student's Name</th>
                        
                        <th style="width:15%; border: 1px solid black; text-align: center; padding: 8px;">Date of Birth</th>
                        
                        <th style="width:4%; border: 1px solid black; text-align: center; padding: 8px;">Session</th>
                        
                        <th style="width:5%;border: 1px solid black; text-align: center; padding: 8px;">Class</th>
                        
                        <th style="width:5%;border: 1px solid black; text-align: center; padding: 8px;">Section</th>
                        
                        <th style="width:6%; border: 1px solid black; text-align: center; padding: 8px;">Student ID</th>
                        
                        <th style="width:3%;border: 1px solid black; text-align: center; padding: 8px;">Roll</th>
                        
                        <th style="width:5%;border: 1px solid black; text-align: center; padding: 8px;"></th>
                        
                        <th style="width:5%;border: 1px solid black; text-align: center; padding: 8px;"></th>
                        
                        <th style="width:5%;border: 1px solid black; text-align: center; padding: 8px;"></th>
                        
                        <th style="width:5%;border: 1px solid black; text-align: center; padding: 8px;"></th>
                        
                        <th style="width:5%;border: 1px solid black; text-align: center; padding: 8px;"></th>
                        
                        <th style="width:5%;border: 1px solid black; text-align: center; padding: 8px;"></th>
                        
                        <th style="width:5%;border: 1px solid black; text-align: center; padding: 8px;"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $key => $student)
                        <tr>
                            <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $key + 1 }}</td>
                              <td>
                                @if($student->image)
                                    <img src="{{ public_path('storage/' . $student->image) }}" alt="Student Image" style="width:110px;">
                                @else
                                    N/A
                                @endif
                            </td>
                            <td style="border: 1px solid black; text-align: center; padding: 8px;"> 
                                {{ $student->studentname }} <br/>
                                Blood Group: 
                                <b style="color: #FF0000;">
                                {{ $student->bloodgroup ?? 'Not identified' }}
                                </b>
                                
                              
                                <br/>
                                {{ $student->fathernameen }} ({{ $student->fathermobile }}) <br/>
                                {{ $student->mothernameen }} ({{ $student->mothermobile }})
                            </td>
                            <td style="border: 1px solid black; text-align: center; padding: 8px;">
                                {{ $student->dob }} <br/>
                                {{ $student->age }}
                            </td>
                          
                            
                            <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $student->session }}</td>
                            <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $student->class }}</td>
                            <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $student->section }}</td>
                            <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $student->studentid }}</td>
                            <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $student->roll }}</td>
                            
                            <td style="border: 1px solid black; text-align: center; padding: 8px;"></td>
                            
                            <td style="border: 1px solid black; text-align: center; padding: 8px;"></td>
                            
                            <td style="border: 1px solid black; text-align: center; padding: 8px;"></td>
                            
                            <td style="border: 1px solid black; text-align: center; padding: 8px;"></td>
                            
                            <td style="border: 1px solid black; text-align: center; padding: 8px;"></td>
                            
                            <td style="border: 1px solid black; text-align: center; padding: 8px;"></td>
                            
                            <td style="border: 1px solid black; text-align: center; padding: 8px;"></td>
                        </tr>
                    @endforeach
                </tbody>
        </table>

    </div>

</body>

</html>
