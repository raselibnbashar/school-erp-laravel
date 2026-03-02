<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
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
                        
                    <img width="8%" src="{{ public_path('storage/'.$schoolinfo[0]->schoollogo) }}" alt="">
                
            </td>
            </tr>

            <tr>
                <td style="width: 100%; text-align:center;color: #000080; font-size:30px;font-weight:bold;">
                    {{ Str::upper($schoolinfo[0]->schoolname) }}
                    
                </td>
            </tr>
            <tr>
                <td style="width: 100%; text-align:center;font-size:18px;font-weight:bold;">
                    
                    {{ Str::title($schoolinfo[0]->schooladdress) }}

                </td>
            </tr>
            
            


         </table>
        
        

            @if (!empty($result) && count($result) > 0)

              
            <table width="100%">
                
    
                <tr>
                    <td style="width: 100%; text-align:center;font-size:22px;font-weight:bold;">
                        
                        {{ $term }} - {{ $result[0]->session }} , Tabulation Sheet
    
                    </td>
                </tr>


             </table>

            <table width="100%" style="margin-bottom: 6px;">
                
    
                

                <tr>
                    <td style="width: 25%; text-align:center;font-size:22px;font-weight:bold;">
                        
                        Session/Year:
                        {{ $result[0]->session }}
    
                    </td>

                    <td style="width: 25%; text-align:center;font-size:22px;font-weight:bold;">
                        
                        Class: {{ $result[0]->class }}
    
                    </td>

                    <td style="width: 25%; text-align:center;font-size:22px;font-weight:bold;">
                        
                        Section: {{ $result[0]->section }}
    
                    </td>

                    <td style="width: 25%; text-align:center;font-size:22px;font-weight:bold;">
                        
                        Group: {{ $result[0]->group }}
    
                    </td>
                    
                    
                </tr>
                
    
    
             </table>
                







                
            <table width="100%" style="border-collapse: collapse; border: 1px solid">

      

                @php
                    $sid = $result[0]->sid;
                    $session = $result[0]->session;
                    $class = $result[0]->class;
                    $section = $result[0]->section;
                    $num = 0;

                    $subject_name = App\Models\StudentTermSet::where([['sid', '=', $sid], ['session', '=', $session], ['class', '=', $class], ['term', '=', $term]])
                        ->orderBy('subject', true ? 'asc' : 'desc')
                        ->get();
                        
                    $sn = 1;
                @endphp
                <tr style="border: 1px solid #000;">
                    <td style="border: 1px solid #000; text-align: center; padding: 2px;">SN</td>
                    <td style="border: 1px solid #000; text-align: center; padding: 2px;">Name</td>
                    <td style="border: 1px solid #000; text-align: center; padding: 2px;">Roll</td>

                    @foreach ($subject_name as $name)
                        @php
                            $subName = App\Models\academicsubject::where([['id', '=', $name->subject]])->get();
                        @endphp
`                       
                        <td style="border: 1px solid #000; text-align: center; padding: 2px;">{{ $subName[0]->subjectname }}</td>
                    @endforeach
                    <td style="border: 1px solid #000; text-align: center; padding: 2px;">Subjective Marks</td>
                    
                    <td style="border: 1px solid #000; text-align: center; padding: 2px;">Tutorial Marks</td>
                    
                    <td style="border: 1px solid #000; text-align: center; padding: 2px;">Total Marks</td>
                    
                    
                    <td style="border: 1px solid #000; text-align: center; padding: 2px;">GPA</td>
                    <td style="border: 1px solid #000; text-align: center; padding: 2px;">Grade</td>
                    
                    <td style="border: 1px solid #000; text-align: center; padding: 2px;">GT Mark</td>
                    
                    
                    <td style="border: 1px solid #000; text-align: center; padding: 2px;">Merit List</td>
                </tr>


                @foreach ($result as $value)
                    <tr style="border: 1px solid #000;">

                        <td style="border: 1px solid #000; text-align: center; padding: 2px;">{{ $sn++ }}</td>
                        <td style="border: 1px solid #000; text-align: left; padding: 5px;">{{ $value->studentname }} ({{ $value->sid }})</td>
                        <td style="border: 1px solid #000; text-align: center; padding: 2px;">{{ $value->roll }}</td>




                        @php
                            $sid = $value->sid;
                            $session = $value->session;
                            $class = $value->class;
                            $section = $value->section;

                            $grade_marks = App\Models\StudentTermSet::where([['sid', '=', $sid], ['session', '=', $session], ['class', '=', $class], ['term', '=', $term]])
                                ->orderBy('subject', true ? 'asc' : 'desc')
                                ->get();
                                
                                $meritplace = App\Models\resultmerit::where([
                                                ['sid', '=', $sid],
                                                ['session', '=', $session],
                                                ['class', '=', $class],
                                                ['termname', '=', $term]
                                                ])
                                                ->get();

                            $meritRank = App\Models\totalmark::where([['sid', '=', $sid], ['session', '=', $session], ['class', '=', $class], ['term', '=', $term]])->get();

                            if (!empty($meritRank) && isset($meritRank[0])) {
                                // Record found
                                $firstRecord = $meritRank[0];

                                $classMerit = $firstRecord['merit'] ?? null;

                                // Access other properties as needed
                            }

                            $snb = 1;
                            $counter = 0;
                            $tmark = 0;
                            $totalgpa = 0;
                            $alltotalmark = 0;

                            $sumGpa = 0;

                            $gpacheck = [];
                            $gpa = [];
                        @endphp



                        @foreach ($grade_marks as $mark_value)
                            @php
                                if (!empty($mark_value->totalmark)) {
                                    $tmark += $mark_value->totalmark;

                                    $grade = App\Models\examgrading::where([['markbegin', '<=', (int) $mark_value->totalmark], ['markend', '>=', (int) $mark_value->totalmark]])->get();

                                    $subfullmark = App\Models\subjectmark::join('academicsubjects', 'academicsubjects.id', '=', 'subjectmarks.subject')
                                        ->where([['subjectmarks.session', '=', $session], ['subjectmarks.class', '=', $class], ['subjectmarks.term', '=', $term], ['subjectmarks.subject', '=', $mark_value->subject]])
                                        ->select('academicsubjects.subjectname as subjectname', 'academicsubjects.subjectcode as subjectcode', 'subjectmarks.id as id', 'subjectmarks.session as session', 'subjectmarks.term as term', 'subjectmarks.class as class', 'subjectmarks.subject as subject', 'subjectmarks.subjectmark as subjectmark', 'subjectmarks.subjectpassmark as subjectpassmark', 'subjectmarks.objectivemark as objectivemark', 'subjectmarks.objectivepassmark as objectivepassmark', 'subjectmarks.practicalmark as practicalmark', 'subjectmarks.practicalpassmark as practicalpassmark', 'subjectmarks.assesmentmark as assesmentmark', 'subjectmarks.assesmentpassmark as assesmentpassmark', 'subjectmarks.totalmark as totalmark')
                                        ->get();
                                    $max_marks = App\Models\StudentTermSet::join('academicsubjects', 'academicsubjects.id', '=', 'student_term_sets.subject')
                                        ->where([['student_term_sets.session', '=', $session], ['student_term_sets.class', '=', $class], ['student_term_sets.term', '=', $term], ['student_term_sets.subject', '=', $mark_value->subject]])
                                        ->max('student_term_sets.totalmark');

                                    $subName = App\Models\academicsubject::where([['id', '=', $mark_value->subject]])->get();

                                    $markss = ($mark_value->totalmark * 100) / $subfullmark[0]->totalmark;

                                    $grade = App\Models\examgrading::where([['markbegin', '<=', (int) $markss], ['markend', '>=', (int) $markss]])->get();
                                    
                                    
                                    
                                    if (!empty($subfullmark[0]->totalmark)) {
                                        
                                        $alltotalmark += $subfullmark[0]->totalmark;
                                        
                                        

                                        if ($subName[0]->subjectname == 'Cleanliness') {
                                        
                                            $grade[0]->gpa = 0;
                                        }
                                        
                                        
                                        
                                         
                                        if ($subName[0]->subjectname == 'Drawing') {
                                            $grade[0]->gpa = 0;
                                        }
                                        if ($subName[0]->subjectname == 'Computer') {
                                            $grade[0]->gpa = 0;
                                        }
                                        
                                        $totalgpa += $grade[0]->gpa;
                                        
                                        
    
                                        
                                    }
                                        
                                    $subMark = ($mark_value->totalmark * 100) / $subfullmark[0]->totalmark;
                                   
                                    
                                    if ($subMark >= 80) {
                                        $sumGpa = 5.0;
                                    } elseif ($subMark >= 70) {
                                        $sumGpa = 4.0;
                                    } elseif ($subMark >= 60) {
                                        $sumGpa = 3.5;
                                    } elseif ($subMark >= 50) {
                                        $sumGpa = 3.0;
                                    } elseif ($subMark >= 40) {
                                        $sumGpa = 2.0;
                                    } elseif ($subMark >= 33) {
                                        $sumGpa = 1.0;
                                    } elseif ($subMark >= 0) {
                                        $sumGpa = 0.0;
                                    }
                                    $gpa[] = $markss;
                                    $sumGpa += $sumGpa;

                                    
                                    $gpacheck[] = $subMark;

                                    $snb++;
                                }
                                
                                 $totalMark = App\Models\totalmark::where([
                                        ['sid', '=', $sid],
                                        ['session', '=', $session],
                                        ['class', '=', $class],
                                        ['term', '=', '1st Tutorial Exam']
                                        ])->get();

                                        $tutExam = 0;
                                        
                                 if (!empty($totalMark[0])){
                                     $tutExam = (($totalMark[0]->totalmark*20)/100);
                                 }
                                        
                                        
                                            
                                               
                                            
                                           
                                    
                                                                     
                                    
                                   
                                        
                                   
                            @endphp

                
                                

                           
                                
                                <td style="border: 1px solid #000; text-align: center; padding: 2px;">
                                    <div style="text-align: center;">
                                        {{ $mark_value->totalmark }}
                                    </div>
                                    @if($mark_value->multiple || $mark_value->practical)
                                        <table style="width: 100%; border-collapse: collapse;">
                                            <tr>
                                                <td style="border: 1px solid #000; text-align: center; padding: 2px;">
                                                    {{ $mark_value->subjective }}
                                                </td>
                                                <td style="border: 1px solid #000; text-align: center; padding: 5px;">
                                                    @if($mark_value->multiple)
                                                        {{ $mark_value->multiple }}
                                                    @elseif($mark_value->practical)
                                                        {{ $mark_value->practical }}
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    @endif
                                </td>

                            @php
                            
                                $counter++;
                            @endphp
                        @endforeach

                       <td style="border: 1px solid #000; text-align: center; padding: 2px;">
                            
                            {{ $grade_marks->sum('totalmark') }}
                            
                            </td>
                       
                       <td style="border: 1px solid #000; text-align: center; padding: 2px;">
                            
                            {{ $tutExam }}
                           
                            </td>
                       

                        <td style="border: 1px solid #000; text-align: center; padding: 2px;">
                            
                            {{ ($grade_marks->sum('totalmark')+$tutExam) }}
                            
                            </td>

                        
                        
                        {{-- GPA Average --}}
                        <td style="border: 1px solid #000; text-align: center; padding: 2px;">
                            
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
                                 
                                <b>{{ number_format($totalgpa / ($counter - $num), 2, '.', ',') }}</b>
                            @endif
                        </td>



                        {{-- Grade --}}
                        <td style="border: 1px solid #000; text-align: center; padding: 2px;">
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

                                $va = number_format($totalgpa / ($counter - $num), 2, '.', ',');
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
                                F
                            @else
                                @if ($va == 5.0)
                                    A+
                                @elseif ($va >= 4.0)
                                    A
                                @elseif ($va >= 3.5)
                                    A-
                                @elseif ($va >= 3.0)
                                    B
                                @elseif ($va >= 2.0)
                                    C
                                @elseif ($va >= 1.0)
                                    D
                                @elseif ($va >= 0.0)
                                    F
                                @endif
                            @endif

                        </td>

                       <td style="border: 1px solid #000; text-align: center; padding: 2px;">
                           {{ $meritplace[0]->avgresult }}
                           
                        </td>

                        <td style="border: 1px solid #000; text-align: center; padding: 2px;">
                           
                        </td>
                    </tr>
                @endforeach
                 


            @endif





        </table>
    </div>


</body>

</html>
