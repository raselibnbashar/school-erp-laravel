<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Download</title>
   <style>

        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        * {
        margin: 0;
        padding: 0;
        border: 0;
        box-sizing: border-box;
        }

       body{
        margin: 30px;
        position: relative;
        }

       .header {
        text-align: center;
        }

        img {
        width: 10%;
        }

        .main{
            border: 20px groove #000080;
            /* border: 20px groove #7239EA; */
            height: 1650px;
        }

        #table-personal-info td {
            font-size: 20px;
        }

        #table-2 td {
        border: 1px solid;
        font-size: 16px;
        text-align: center;
        }

        #table-3 td {
        border: 1px solid;
        font-size: 17px;
        }
   </style>
</head>
<body>

    {{-- {{ dd($result->toArray()) }} --}}
    @php
        $schoolinfo = App\Models\Schoolinfo::all();
    @endphp

    {{-- Start main logic --}}
    

        @if(!empty($result))
        

        @foreach ($result as $value)
        <div class="main">
                {{-- start: school logo,name,address --}}
                <div class="header">
                    {{-- start: school logo --}}
                    <img  src="{{ public_path('storage/'.$schoolinfo[0]->schoollogo) }}" alt="">
                    {{-- end: school logo --}}

                    {{-- start: school name --}}
                    <h3 style="letter-spacing: 3px; color: #000080;">{{ Str::upper($schoolinfo[0]->schoolname) }}</h3>
                    {{-- end: school name --}}

                    {{-- start: school address --}}
                    <p style="font-size: 18px;">{{ Str::title($schoolinfo[0]->schooladdress) }}</p>
                    {{-- end: school address --}}
                </div>
                {{-- end: school logo,name,address --}}

                {{-- start: student image, term name, grading table --}}
                <div style="margin-bottom: 8px;">
                    <table id="table-1" style="width: 100%;">
                        <tr>
                            {{-- start: student image --}}
                            <td style="width: 30%;">
                                
                                
                                
                                  @if ($value->image)
                                    @php
                                        $imagePath = public_path('storage/' . $value->image);
                                        if (file_exists($imagePath)) {
                                            $img = Image::make($imagePath)->resize(100, null, function ($constraint) {
                                                $constraint->aspectRatio();
                                            })->encode('data-url');
                                        } else {
                                            $img = ''; // Or a default image path
                                        }
                                    @endphp
                                    @if ($img)
                                        <img style="margin-left: 30px; width:100px; border-radius: 8px;" src="{{ $img }}" alt="">
                                   
                                    @endif
                                
                                @endif
                            </td>
                            {{-- end: student image --}}

                            {{-- start: term name --}}
                            <td style="width: 40%; text-align: center; vertical-align: middle;">

                                <h5 style="margin-bottom:8px;">
                                     @if($term == 'Final Terminal Exam')
                                        {{ 'Annual Examination '.$value->session }}
                                    @endif
                                </h5>
                                <p style="text-decoration: underline; text-transform: uppercase; font-size:17px;">
                                    Academic Transcript
                                </p>

                            </td>
                            {{-- end: term name --}}

                            {{-- start: grading table --}}
                            <td style="width: 30%;">
                                <div style="margin: 0px 30px;">

                                    <table id="table-2" style="width: 100%; border-collapse: collapse; border:1px solid #000;">
                                        <tr style="border: 1px solid;">

                                            <td style="border: 1px solid; padding:0 4px;">Grade</td>
                                            <td style="border: 1px solid;">Class Interval</td>
                                            <td style="border: 1px solid;">Grade Point</td>
                                        </tr>
                                            @php
                                            $grade = App\Models\examgrading::all();
                                            @endphp
                                        @foreach ($grade as $val)
                                        <tr style="border: 1px solid;">
                                            <td style="border: 1px solid;">{{ $val->grade }}</td>
                                            <td style="border: 1px solid;">{{ $val->markbegin }}-{{ $val->markend }}</td>
                                            <td style="border: 1px solid;">{{ $val->gpa }}</td>
                                        </tr style="border: 1px solid;">
                                        @endforeach
                                    </table>
                                </div>
                            </td>
                            {{-- end: grading table --}}

                        </tr>
                    </table>
                </div>
                {{-- end: student image, term name, grading table --}}

                {{-- start: student info --}}
                <div>
                    <table id="table-personal-info" style="width: 100%; margin: 20px 30px 0;">
                        <tr>
                            <td style="width:25%;">
                                Name of Student
                            </td>

                            <td style="width:75%;">
                                : <b>{{ $value->studentname }}</b>
                            </td>
                        </tr>

                        <tr>
                            <td style="width:25%;">
                                Father's Name
                            </td>

                            <td style="width:70%;">
                                : <b>{{ $value->fathernameen }}</b>
                            </td>
                        </tr>

                        <tr>
                            <td style="width:25%;">
                                Mother's Name
                            </td>

                            <td style="width:70%;">
                                : <b>{{ $value->mothernameen }}</b>
                            </td>
                        </tr>

                        <tr>
                            <td style="width:25%;">
                                Date of Birth
                            </td>

                            <td style="width:70%;">
                                : <b>{{ \Carbon\Carbon::parse($value->dob)->format('d F, Y') }}</b>
                            </td>
                        </tr>
                    </table>
                </div>

                <div>
                    <table id="table-personal-info" style="width: 100%; margin: 0 30px;">
                        <tr>
                            <td style="width:25%;">
                                Session/Year
                            </td>

                            <td style="width:25%;">
                                : <b>{{ $value->session }}</b>
                            </td>

                            <td style="width:25%;">
                                Student ID
                            </td>

                            <td style="width:25%;">
                                : <b>{{ $value->sid }}</b>
                            </td>
                        </tr>

                        <tr>
                            <td style="width:25%;">
                                Class
                            </td>

                            <td style="width:25%;">
                                : <b>{{ $value->class }}</b>
                            </td>

                            <td style="width:25%;">
                            Class Roll
                            </td>

                            <td style="width:25%;">
                                : <b>{{ $value->roll }}</b>
                            </td>
                        </tr>

                        <tr>
                            <td style="width:25%;">
                                Group
                            </td>

                            <td style="width:25%;">
                                : <b>{{ $value->group }}</b>
                            </td>

                            <td style="width:25%;">
                            Section
                            </td>

                            <td style="width:25%;">
                                : <b>{{ $value->section }}</b>
                            </td>
                        </tr>
                    </table>
                </div>
                {{-- end: student info --}}

                <br>

                {{-- begin::Mark Sheet --}}
                <div style=" margin: 40px 30px 20px 30px;">
                    <table id="table-personal-info" style="width: 100%; width: 100%; border-collapse: collapse; border:1px solid #000; font-size: 18px; font-weight:bold;">
                        {{-- begin::Mark Sheet Table Head --}}
                        <tr style="border: 1px solid;">
                            <td style="border: 1px solid #000; text-align:center; ">
                            SN
                            </td>

                            <td style="width:35%; border: 1px solid #000; text-align:left;  padding-left:5px;">
                            Name of Subjects
                            </td>

                            <td style="border: 1px solid #000; text-align:center; ">
                            Full Marks
                            </td>

                            <td style="border: 1px solid #000; text-align:center; ">
                            Max. Marks
                            </td>

                            <td style="border: 1px solid #000; text-align:center; ">
                                Cr. Marks
                            </td>

                            <td style="border: 1px solid #000; text-align:center; ">
                                MCQ Marks
                            </td>

                            <td style="border: 1px solid #000; text-align:center; ">
                                Pr. Marks
                            </td>

                            <td style="border: 1px solid #000; text-align:center; ">
                                Obt. Marks
                            </td>

                            <td style="border: 1px solid #000; text-align:center; ">
                            100% Marks
                            </td>

                            <td style="border: 1px solid #000; text-align:center; ">
                                Letter Grade
                            </td>

                            <td style="border: 1px solid #000; text-align:center; ">
                                Grade Point
                            </td>
                        </tr>
                        {{-- end::Mark Sheet Table Head --}}

                        {{-- begin::Mark Sheet Subjectwise Functon --}}
                        @php

                            $sid = $value->sid;
                            
                            $session = $value->session;
                            $class = $value->class;
                            $term = $term;
                            $num = 0;
                            $grade_marks = App\Models\StudentTermSet::where([
                                                    ['sid', '=', $sid],
                                                    ['session', '=', $session],
                                                    ['class', '=', $class],
                                                    ['term', '=', $term],
                                                ])->orderBy('sid', true ? 'asc' : 'desc')->get();
                            //dd($grade_marks);

                            $sn = 1;
                            $tmark = 0;
                            $totalgpa = 0;
                            $sumGpa = 0;
                            $alltotalmark = 0;
                            $gpacheck = [];
                            $counter = 0;
                        @endphp
                        {{-- end::Mark Sheet Subjectwise Functon --}}

                        {{-- begin::Mark Sheet Subject Print(Body) --}}
                        
                        @foreach ($grade_marks as $mark_value)
                            @php
                                if (!empty($mark_value->totalmark)) {

                                    $tmark += ($mark_value->totalmark);
                                    
                                    
                                    $subfullmark = App\Models\subjectmark::join('academicsubjects', 'academicsubjects.id', '=', 'subjectmarks.subject')
                                        ->where([
                                        ['subjectmarks.session', '=', $session],
                                        ['subjectmarks.class', '=', $class],
                                        ['subjectmarks.term', '=', $term],
                                        ['subjectmarks.subject', '=', $mark_value->subject]
                                    ])->select(
                                                'academicsubjects.subjectname as subjectname',
                                                'academicsubjects.subjectcode as subjectcode',
                                                'subjectmarks.id as id',
                                                'subjectmarks.session as session',
                                                'subjectmarks.term as term',
                                                'subjectmarks.class as class',
                                                'subjectmarks.subject as subject',
                                                'subjectmarks.subjectmark as subjectmark',
                                                'subjectmarks.subjectpassmark as subjectpassmark',
                                                'subjectmarks.objectivemark as objectivemark',
                                                'subjectmarks.objectivepassmark as objectivepassmark',
                                                'subjectmarks.practicalmark as practicalmark',
                                                'subjectmarks.practicalpassmark as practicalpassmark',
                                                'subjectmarks.assesmentmark as assesmentmark',
                                                'subjectmarks.assesmentpassmark as assesmentpassmark',
                                                'subjectmarks.totalmark as totalmark'
                                                )->get();
                                                
                                              
                                        
                                    $max_marks = App\Models\StudentTermSet::join('academicsubjects', 'academicsubjects.id', '=', 'student_term_sets.subject')
                                                            ->where([
                                                            ['student_term_sets.session', '=', $session],
                                                            ['student_term_sets.class', '=', $class],
                                                            ['student_term_sets.term', '=', $term],
                                                            ['student_term_sets.subject', '=', $mark_value->subject]
                                                        ])->max('student_term_sets.totalmark');
                                    $subName = App\Models\academicsubject::where([
                                    ['id', '=', $mark_value->subject]
                                        ])->get();
                                        
                                    $markss = ($mark_value->totalmark*100)/($subfullmark[0]->totalmark);

                                    $grade = App\Models\examgrading::where([
                                        ['markbegin', '<=', (int)$markss],
                                        ['markend', '>=', (int)$markss]
                                    ])->get();
                                    
                                    
                                    if (!empty($subfullmark[0]->totalmark)) {
                                    
                                         $alltotalmark += ($subfullmark[0]->totalmark);
                                    
                                    
                                       
                                        if ($subName[0]->subjectname == 'Cleanliness') {
                                            $grade[0]->gpa = 0;
                                        }
                                        
                                        
                                        
                                        
                                        if ($subName[0]->subjectname == 'Drawing') {
                                            $grade[0]->gpa = 0;
                                        }
                                        if ($subName[0]->subjectname == 'Computer') {
                                            $grade[0]->gpa = 0;
                                        }
                                        
                                    
                                        $totalgpa += ($grade[0]->gpa);
                                    }
                                    
                                    
                                    
                                    

                                    $subMark = ($mark_value->totalmark*100)/($subfullmark[0]->totalmark);
                                        if($subMark >= 80){
                                            $sumGpa = 5.00;
                                        }elseif ($subMark >= 70){
                                            $sumGpa = 4.00;
                                        }elseif ($subMark >= 60){
                                            $sumGpa = 3.50;
                                        }elseif ($subMark >= 50){
                                            $sumGpa = 3.00;
                                        }elseif ($subMark >= 40){
                                            $sumGpa = 2.00;
                                        }elseif ($subMark >= 33){
                                            $sumGpa = 1.00;
                                        }elseif ($subMark >= 0){
                                            $sumGpa = 0.00;
                                        }

                                        $sumGpa += $sumGpa;

                                    $gpacheck[] = $subMark;
                                
                                }
                            @endphp

                            <tr style="border: 1px solid;">
                                <td style="border: 1px solid #000; text-align:center;  font-weight: bold;">
                                    {{-- Serial --}}
                                        {{ $sn++ }}
                                </td>

                                <td style="border: 1px solid #000; text-align:left;  padding-left:5px; font-weight: bold;">
                                    {{-- Name of Subjects --}}
                                    @php
                                        $subName = App\Models\academicsubject::where([
                                    ['id', '=', $mark_value->subject]
                                        ])->get();
                                    @endphp
                                    {{ $subName[0]->subjectname }}
                                    
                                </td>

                                <td style="border: 1px solid #000; text-align:center;  font-weight: bold;">
                                    {{--  Full Marks --}}
                                    @if (!empty($subfullmark[0]->totalmark))
                                    {{ $subfullmark[0]->totalmark }}
                                    @endif

                                </td>

                                <td style="border: 1px solid #000; text-align:center;  font-weight: bold;">
                                    {{-- Max. Marks --}}
                                    @if (!empty($max_marks))
                                    {{ $max_marks }}
                                    @endif
                                </td>

                                <td style="border: 1px solid #000; text-align:center;  font-weight: bold;">
                                    {{-- Subjective. Marks --}}
                                
                                    {{ $mark_value->subjective }}
                                    
                                </td>

                                <td style="border: 1px solid #000; text-align:center;  font-weight: bold;">
                                    {{-- Multiple. Marks --}}
                                @if ($mark_value->multiple == 0)
                                    -
                                @else
                                {{ $mark_value->multiple }}
                                @endif
                                    
                                    
                                </td>

                                <td style="border: 1px solid #000; text-align:center;  font-weight: bold;">
                                    {{-- Multiple. Marks --}}
                                    @if ($mark_value->practical == 0)
                                    -
                                @else
                                    {{ $mark_value->practical }}
                                @endif
                                
                                    
                                </td>

                                <td style="border: 1px solid #000; text-align:center;  font-weight: bold;">
                                    {{-- Obt. Marks --}}
                                    {{ $mark_value->totalmark }}
                                </td>

                                <td style="border: 1px solid #000; text-align:center;  font-weight: bold;">
                                    {{-- 100% Marks --}}
                                    @if (!empty($subfullmark[0]->totalmark))
                                    
                                    {{ ($mark_value->totalmark*100)/($subfullmark[0]->totalmark) }}
                                    @endif

                                </td>

                                <td style="border: 1px solid #000; text-align:center;  font-weight: bold;">
                                    @if (!empty($subfullmark[0]->totalmark))
                                    @if ($subName[0]->subjectname == "Cleanliness")
                                    -
                                    @elseif ($subName[0]->subjectname == "Drawing")
                                    -
                                    @elseif ($subName[0]->subjectname == "Computer")
                                    -
                                    @else
                                    
                                        {{-- Letter Grade --}}
                                        @php
                                            
                                            $subMark = ($mark_value->totalmark*100)/($subfullmark[0]->totalmark);
                                        
                                            
                                        
                                        @endphp
        
                                        @if ($subMark >= 80)
                                        A+
                                        @elseif ($subMark >= 70)
                                        A
                                        @elseif ($subMark >= 60)
                                        A-
                                        @elseif ($subMark >= 50)
                                        B
                                        @elseif ($subMark >= 40)
                                        C
                                        @elseif ($subMark >= 33)
                                        D
                                        @elseif ($subMark >= 0)
                                        F
                                        @endif
                                    @endif
                                    @endif
                                </td>

                                <td style="border: 1px solid #000; text-align:center;  font-weight: bold;">
                                    
                                    @if (!empty($subfullmark[0]->totalmark))
                                    @if ($subName[0]->subjectname == "Cleanliness")
                                    -
                                    @elseif ($subName[0]->subjectname == "Drawing")
                                    -
                                    @elseif ($subName[0]->subjectname == "Computer")
                                    -
                                    @else
                                        {{-- Grade Point --}}
                                        @if ($subMark >= 80)
                                        5.00
                                        @elseif ($subMark >= 70)
                                        4.00
                                        @elseif ($subMark >= 60)
                                        3.50
                                        @elseif ($subMark >= 50)
                                        3.00
                                        @elseif ($subMark >= 40)
                                        2.00
                                        @elseif ($subMark >= 33)
                                        1.00
                                        @elseif ($subMark >= 0)
                                        0.00
                                        @endif
                                    @endif
                                    @endif
                                </td>

                            </tr>
                            @php
                                $counter++;
                            @endphp
                        @endforeach
                        {{-- end::Mark Sheet Subject Print(Body) --}}
                    </table>

                    {{-- begin::Extra Exam Number Add --}}
                    @if ($term == '1st Terminal Exam')
                
                                        @php
                                        
                                        $totalMark = App\Models\totalmark::where([
                                            ['sid', '=', $sid],
                                            ['session', '=', $session],
                                            ['class', '=', $class],
                                            ['term', '=', '1st Tutorial Exam']
                                            ])->get();

                                            $tutExam = 0;
                                        @endphp
                                        @if (!empty($totalMark[0]))
                                            
                                            @php
                                                
                                $tutExam = (($totalMark[0]->totalmark*20)/100);
                                                
                                                @endphp
                                        
                                                                        
                                            <span style="font-size: 19px;">
                                                
                                                *{{ $totalMark[0]->term }} {{ $value->session }} - {{ $totalMark[0]->totalmark }} * 20% = {{ $tutExam }}
                                                
                                                
                                                
                                            </span>
                                    
                                            
                                        @endif
                    @elseif ($term == '2nd Terminal Exam' || $term == 'Pre Test Exam')
                        
                        @php
                                        
                                        $totalMark = App\Models\totalmark::where([
                                            ['sid', '=', $sid],
                                            ['session', '=', $session],
                                            ['class', '=', $class],
                                            ['term', '=', '2nd Tutorial Exam']
                                            ])->get();

                                            $tutExam = 0;
                        @endphp
                        @if (!empty($totalMark[0]))
                                            
                                            @php
                                                
                                $tutExam = (($totalMark[0]->totalmark*20)/100);
                                                
                                                @endphp
                                        
                                                                        
                                            <span style="font-size: 19px;">
                                                
                                                *{{ $totalMark[0]->term }} {{ $value->session }} - {{ $totalMark[0]->totalmark }} * 20% = {{ $tutExam }}
                                                
                                                
                                                
                                            </span>
                                    
                                            
                                        @endif

                    @elseif ($term == 'Final Terminal Exam')
                        @php
                                            
                        $totalMark = App\Models\totalmark::where([
                                            ['sid', '=', $sid],
                                            ['session', '=', $session],
                                            ['class', '=', $class],
                                            ['term', '=', '3rd Tutorial Exam']
                                            ])->get();
                            $tutExam = 0;
                        @endphp
                        @if (!empty($totalMark))
                             @php
                                                
                                $tutExam = (($totalMark[0]->totalmark*20)/100);
                                                
                                                @endphp
                        
                        <span style="font-size: 19px;">
                                                
                                                *{{ $totalMark[0]->term }} {{ $value->session }} - {{ $totalMark[0]->totalmark }} * 20% = {{ $tutExam }}
                                                
                                                
                                                
                                            </span>

                        @endif
                                        
                    @endif
                    {{-- end::Extra Exam Number Add --}}
                </div>
                {{-- end::Mark Sheet --}}
                
                
                <br>

                <div style="margin-bottom: 40px;">
                    
                    <table id="table-personal-info" style="width: 100%; margin: 0 30px;">
                        <tr>
                            <td style="width:20%;">
                                <b>Total Marks</b>
                            </td>

                            <td style="width:20%;">
                                : <b>
                                    @php
                                    if ($class == 'Play' || $class == 'Nursery' || $class == 'One' || $class == 'Two'){
                                        $tutorial = (150*20)/100;
                                    }else{
                                        $tutorial = (300*20)/100;
                                    }
                                    @endphp
                                    
                                    {{ $alltotalmark+$tutorial }}
                                    
                                </b>
                            </td>

                            <td style="width:20%;">
                                <b>Subjective Marks</b>
                            </td>

                            <td style="width:20%;">
                                : <b>{{ $grade_marks->sum('totalmark') }}</b>
                            </td>
                            
                            <td style="width:20%;">
                                <b>Obtained Marks</b>
                            </td>

                            <td style="width:20%;">
                                : <b>{{ ($grade_marks->sum('totalmark')+$tutExam) }}</b>
                            </td>
                            
                            
                        </tr>

                        <tr style="">
                            <td style="width:20%;">
                                <b>GPA</b>
                            </td>

                            <td style="width:20%;">
                                :
                                @php
                                    $isSmallerThan33 = false;
                                @endphp
                                @foreach ($gpacheck as $data)
                                    @if ($data < 33)
                                        @php
                                            $isSmallerThan33 = true;
                                            break;
                                        @endphp
                                    @endif
                                @endforeach
                                @if ($isSmallerThan33)
                                <b>0.00</b>
                                @else
                                @php
                                    if ($class == 'Play' || $class == 'Nursery' || $class == 'One' || $class == 'Two' || $class == 'Four' || $class == 'Five'){
                                        $num = 2;
                                    } elseif ($class == 'Six' || $class == 'Seven' || $class == 'Eight' || $class == 'Nine' || $class == 'Ten'){
                                            $num = 1;
                                        }elseif ($class == 'Three'){
                                            $num = 3;
                                        }else{
                                            $num = 0;
                                        }
                                    @endphp
                                <b>{{ number_format(($totalgpa/($counter-$num)), 2, '.', ',') }}</b>
                                @endif
                                
                            </td>

                            <td style="width:20%;">
                                <b>Letter Grade</b>
                            </td>

                            @php
                            
                                    if ($class == 'Play' || $class == 'Nursery' || $class == 'One' || $class == 'Two' || $class == 'Four' || $class == 'Five'){
                                        $num = 2;
                                    } elseif ($class == 'Six' || $class == 'Seven' || $class == 'Eight' || $class == 'Nine' || $class == 'Ten'){
                                            $num = 1;
                                        }elseif ($class == 'Three'){
                                            $num = 3;
                                        }else{
                                            $num = 0;
                                        }
                                    
                                $va= number_format(($totalgpa/($counter-$num)), 2, '.', ',');
                            @endphp

                            <td style="width:20%;">
                                : <b>
                                    @foreach ($gpacheck as $data)
                                        @if ($data < 33)
                                            @php
                                                $isSmallerThan33 = true;
                                                break;
                                                
                                            @endphp
                                        @endif
                                    @endforeach

                                    @if ($isSmallerThan33)
                                        F
                                    @else
                                        
                                        @if ($va == 5.00)
                                        A+
                                        @elseif ($va >= 4.00)
                                        A
                                        @elseif ($va >= 3.50)
                                        A-
                                        @elseif ($va >= 3.00)
                                        B
                                        @elseif ($va >= 2.00)
                                        C
                                        @elseif ($va >= 1.00)
                                        D
                                        @elseif ($va >= 0.00)
                                        F
                                        @endif

                                    @endif
                                    
                                    

                                </b>
                            </td>
                            
                            <td style="width:20%;text-align:left;font-size: 20px;">
                                <b>-</b>
                            </td>
                         
                            <td style="width:20%;text-align:left;font-size: 25px;">
                                -
                            </td>
                        </tr>



                    </table>
                </div>
                
                

                {{-- begin::Final Term Result & Merit Place --}}
                @if ($term == 'Final Terminal Exam')
                    <div id="table-personal-info" style=" margin: 40px 30px 20px 30px;">
                        <table style="width: 100%;">
                            <tr>
                                <td style="width: 70%;">
                                    <table id="" style="width: 100%; width: 100%; border-collapse: collapse; border:1px solid #000;">
                                        <tr style="border: 1px solid;">
                                            <td style="border: 1px solid #000; text-align:center; ">
                                            Exam Name
                                            </td>

                                            <td style="border: 1px solid #000; text-align:left;  padding-left:5px;">
                                                Exam Mark
                                            </td>

                                            <td style="border: 1px solid #000; text-align:center; ">
                                            Percent
                                            </td>

                                            <td style="border: 1px solid #000; text-align:center; ">
                                            Added Mark
                                            </td>
                                        </tr>

                                        @php
                                        
                                        $totalMark = App\Models\totalmark::where([
                                            ['sid', '=', $sid],
                                            ['session', '=', $session],
                                            ['class', '=', $class]
                                            ])
                                            ->whereIn('term', ['1st Terminal Exam', '2nd Terminal Exam', 'Final Terminal Exam'])
                                            ->get();

                                            $amark = 0;
                                        @endphp

                                        @foreach ($totalMark as $index => $d)

                                        <tr style="border: 1px solid;">
                                            <td style="border: 1px solid #000; text-align:center;  font-weight: bold;">
                                                
                                                
                                                 @if($d->term == 'Final Terminal Exam')
                                        {{ 'Annual Examination '.$value->session }}
                                        @else
                                        {{ $d->term }} {{ $value->session }}
                                    @endif
                                                
                                            </td>

                                            <td style="border: 1px solid #000; text-align:center;  padding-left:5px; font-weight: bold;">
                                                @if ($d->term == '1st Terminal Exam')
                                                {{ $d->totalmark }}
                                                @elseif($d->term == '2nd Terminal Exam')
                                                {{ $d->totalmark }}
                                                @elseif($d->term == 'Final Terminal Exam')
                                                {{ $d->totalmark }}
                                                @endif
                                            </td>

                                            <td style="border: 1px solid #000; text-align:center;  font-weight: bold;">
                                                @if ($d->term == '1st Terminal Exam')
                                                25%
                                                @elseif($d->term == '2nd Terminal Exam')
                                                25%
                                                @elseif($d->term == 'Final Terminal Exam')
                                                50%
                                                @endif
                                            </td>

                                            <td style="border: 1px solid #000; text-align:center;  font-weight: bold;">
                                                @php
                                                    if ($d->term == '1st Terminal Exam') {
                                                        $mark = (($d->totalmark*25)/100);
                                                    }elseif ($d->term == '2nd Terminal Exam') {
                                                        $mark = (($d->totalmark*25)/100);
                                                
                                                    }elseif ($d->term == 'Final Terminal Exam') {
                                                        $mark = (($d->totalmark*50)/100);
                                                    }
                                                    $amark += $mark;
                                                @endphp

                                                @if ($d->term == '1st Terminal Exam')
                                                {{ (($d->totalmark*25)/100) }}
                                                @elseif($d->term == '2nd Terminal Exam')
                                                {{ (($d->totalmark*25)/100) }}
                                                @elseif($d->term == 'Final Terminal Exam')
                                                {{ (($d->totalmark*50)/100) }}
                                                @endif
                                            </td>



                                        </tr>

                                        @endforeach

                                    </table>
                                </td>

                                <td style="width: 30%;">
                                    <table id="" style="width: 100%; border-collapse: collapse; border:1px solid #000;">
                                        <tr style="border: 1px solid;">

                                            <td style="border: 1px solid #000; text-align:center; ">
                                                Grand Total Mark
                                            </td>

                                            <td style="border: 1px solid #000; text-align:center; color:#33A94A !important;">
                                                Merit Place
                                            </td>

                                        </tr>

                                        @php
                                            
                                                    $meritplace = App\Models\resultmerit::where([
                                                    ['sid', '=', $sid],
                                                    ['session', '=', $session],
                                                    ['class', '=', $class],
                                                    ['termname', '=', $term]
                                                    ])
                                                    ->get();
                                                    
                                                    
                                                @endphp

                                        <tr style="border: 1px solid;">
                                            <td style="border: 1px solid #000; text-align:center;  font-weight: bold;">
                                                
                                                    {{ $amark }}
                                                

                                            </td>
                                            <td style="border: 1px solid #000; text-align:center; color:#33A94A !important; font-size: 28px; font-weight: bold;">
                                            
                                                {{ $meritplace[0]->classmerit }}
                                                

                                            </td>
                                        </tr>



                                    </table>
                                </td>
                            </tr>
                        </table>
                    </div>
                @endif
                {{-- end::Final Term Result & Merit Place --}}


                
                <div style="margin: 0 45%;">
                    {!! DNS2D::getBarcodeHTML($value->sid.'/'.$value->studentname.'/'.($va), 'QRCODE',6,6,'#000080') !!}
                </div>
                <br>



                <div style="margin:60px 30px 0;">
                    <table id="table-personal-info" style="width: 100%;">
                        <tr>
                            <td style="width: 25%; text-align: center;">
                                <b>
                                    @foreach ($gpacheck as $data)
                                    @if ($data < 33)
                                        @php
                                            $isSmallerThan33 = true;
                                            break;
                                            
                                        @endphp
                                    @endif
                                @endforeach

                                    @if ($isSmallerThan33)
                                        Unsatisfactory
                                    @else
                                        
                                        @if ($va == 5.00)
                                        Outstanding
                                        @elseif ($va >= 4.00)
                                        Excellent
                                        @elseif ($va >= 3.50)
                                        Very Good
                                        @elseif ($va >= 3.00)
                                        Good
                                        @elseif ($va >= 2.00)
                                        Satisfactory
                                        @elseif ($va >= 1.00)
                                        Needs Improvement
                                        @elseif ($va >= 0.00)
                                        Unsatisfactory
                                        @endif

                                    @endif

                                </b>
                                <p style="border-top: 1px solid #000;">Remarks</p>
                            </td>

                            <td style="width: 50%; text-align: center;">
                                <p style="font-size:15px;">This is automatically computer generated result, if any mistake will be considerable.</p>
                            </td>
                            <td style="width: 25%;height:auto; text-align: center;">
                            <span>
                                            <img style="width:80px;" src="{{ public_path('assets/sign.svg') }}"> 
                            </span>
                                <p style="border-top: 1px solid #000;">Principal/Director</p>
                            </td>
                        </tr>
                    </table>
                </div>

                <img style="position: absolute;top: 37%;left: 50%;width: 500px;margin-left: -250px; opacity: 0.1;"  src="{{ public_path('storage/'.$schoolinfo[0]->schoollogo) }}">
        </div>
        @endforeach


        @endif


    
    {{-- End main logic --}}




</body>
</html>
