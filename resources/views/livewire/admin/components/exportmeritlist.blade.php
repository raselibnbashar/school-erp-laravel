
<table>

    <tbody>



    @if(!empty($result))

    @php
        $schoolinfo = App\Models\Schoolinfo::all();
    @endphp

        
        <tr>
            <td colspan="16" style="text-align:center; color:#B714C4;font-weight:bold; font-size:18px">{{ Str::upper($schoolinfo[0]->schoolname) }}</td>
        </tr>
        <tr>
            <td colspan="16" style="text-align:center;">{{ Str::upper($schoolinfo[0]->schooladdress) }}</td>
        </tr>

        <tr>
            <td colspan="16" style="text-align:center;font-weight:bold; font-size:12px">{{ $termName }}</td>
        </tr>

        <tr>
            <td colspan="16" style="text-align:center;font-weight:bold;">Session/Year: {{ $result[0]->session }} - Class: {{ $result[0]->class }} - Section: {{ $result[0]->section }} </td>
           
        </tr>




        @php
        $sid = $result[0]->sid;
        $session = $result[0]->session;
        $class = $result[0]->class;
        $term = $termName;

        $subject_name = App\Models\StudentTermSet::where([
                                ['sid', '=', $sid],
                                ['session', '=', $session],
                                ['class', '=', $class],
                                ['term', '=', $term],
                            ])->orderBy('subject', true ? 'asc' : 'desc')->get();
        $sn = 1;
        @endphp
        <tr style="border: 1px solid #000;">
            <td style="border: 1px solid #000;">SN</td>
            <td style="border: 1px solid #000;">Name</td>
            <td style="border: 1px solid #000;">Roll</td>

            @foreach ($subject_name as $name)
            
                                @php
                                    $subName = App\Models\academicsubject::where([
                                ['id', '=', $name->subject]
                                    ])->get();
                                @endphp
                                
                <td style="border: 1px solid #000;">{{ $subName[0]->subjectname }}</td>
            @endforeach
            <td style="border: 1px solid #000;">Total Marks</td>
            <td style="border: 1px solid #000;">GPA</td>
            <td style="border: 1px solid #000;">Grade</td>
            <td style="border: 1px solid #000;">Merit List</td>
        </tr>


    @foreach ($result as $value)




    <tr style="border: 1px solid #000;">

        <td style="border: 1px solid #000;">{{ $sn++ }}</td>
        <td style="border: 1px solid #000;">{{ $value->studentname }} ({{ $value->sid }})</td>
        <td style="border: 1px solid #000;">{{ $value->roll }}</td>




        @php
            $sid = $value->sid;
            $session = $value->session;
            $class = $value->class;
            $section = $value->section;
            $term = $termName;
            $classvalid = $value->class;

            $grade_marks = App\Models\StudentTermSet::where([
                                    ['sid', '=', $sid],
                                    ['session', '=', $session],
                                    ['class', '=', $class],
                                    ['term', '=', $term],
                                ])->orderBy('subject', true ? 'asc' : 'desc')->get();
            
            $meritRank = App\Models\resultmerit::where([
                                ['sid', '=', $sid],
                                ['session', '=', $session],
                                ['class', '=', $class],
                                ['termname', '=', $term],
                            ])->get();

                            
                            if (!empty($meritRank) && isset($meritRank[0])) {
                                // Record found
                                $firstRecord = $meritRank[0];

                                $id = $firstRecord['id'] ?? null;
                                $sid = $firstRecord['sid'] ?? null;
                                $session = $firstRecord['session'] ?? null;
                                $class = $firstRecord['class'] ?? null;
                                $term = $firstRecord['termname'] ?? null;
                                $avgResult = $firstRecord['avgresult'] ?? null;
                                $classMerit = $firstRecord['classmerit'] ?? null;

                                // Access other properties as needed
                            }
                          
                            
            $snb = 1;
            $tmark = 0;
            $totalgpa = 0;
            $alltotalmark = 0;

            
                        
                        
            $sumGpa = 0;
            
            $gpacheck = [];
        @endphp



        @foreach ($grade_marks as $mark_value)
            @php
                if (!empty($mark_value->totalmark)) {


                    $tmark += ($mark_value->totalmark);

                    $grade = App\Models\examgrading::where([
                        ['markbegin', '<=', (int)$mark_value->totalmark],
                        ['markend', '>=', (int)$mark_value->totalmark]
                    ])->get();

                   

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
                                
                                 if($subName[0]->subjectname == "Cleanliness"){
                                    $grade[0]->gpa = 0;
                                }
                                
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

                $snb++;

            }
            @endphp



            <td style="border: 1px solid #000;">{{ $mark_value->totalmark }}</td>

        @endforeach

        {{-- Total Marks Sum --}}
        <td style="border: 1px solid #000;">{{ $grade_marks->sum('totalmark') }}</td>


        {{-- GPA Average --}}
        <td style="border: 1px solid #000;">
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
                                   if ($classvalid == 'Play' || $classvalid == 'Nursery' || $classvalid == 'One' || $classvalid == 'Two' || $classvalid == 'Four' || $classvalid == 'Five'){
                                    $num = 2;
                                } elseif ($classvalid == 'Six' || $classvalid == 'Seven' || $classvalid == 'Eight' || $classvalid == 'Nine'){
                                        $num = 1;
                                    }elseif ($classvalid == 'Three'){
                                        $num = 3;
                                    }else{
                                        $num = 0;
                                    }
                                @endphp
                            <b>{{ number_format(($totalgpa/($snb-$num)), 2, '.', ',') }}</b>
                            @endif
        </td>



        {{-- Grade --}}
        <td style="border: 1px solid #000;">
            @php
            
                                   if ($classvalid == 'Play' || $classvalid == 'Nursery' || $classvalid == 'One' || $classvalid == 'Two' || $classvalid == 'Four' || $classvalid == 'Five'){
                                    $num = 2;
                                } elseif ($classvalid == 'Six' || $classvalid == 'Seven' || $classvalid == 'Eight' || $classvalid == 'Nine'){
                                        $num = 1;
                                    }elseif ($classvalid == 'Three'){
                                        $num = 3;
                                    }else{
                                        $num = 0;
                                    }
                                
                $va= number_format(($totalgpa/($snb-$num)), 2, '.', ',');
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

        </td>

        <td style="border: 1px solid #000;">
               <!-- {{ $classMerit ?? '' }}-->
        </td>
    </tr>


    @endforeach


@endif




    </tbody>
</table>
