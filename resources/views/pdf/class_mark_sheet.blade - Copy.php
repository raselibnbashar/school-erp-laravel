<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Download</title>
    <style>
        @font-face {
            font-family: 'Consolas';
            src: url("{{ public_path('assets/fonts/consolas.ttf') }}") format("truetype");
            font-weight: normal;
            font-style: normal;
        }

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

        body {
            font-family: 'Consolas', sans-serif;
            margin: 30px;
            position: relative;
        }

        .header {
            text-align: center;
        }

        img {
            width: 10%;
        }

        .main {
            border: 1px dashed #333;
            padding: 20px;
            page-break-inside: avoid;
        }

        #table-personal-info td {
            font-size: 20px;
        }

        #table-2 td {
            border: 1px dashed #333;
            font-size: 16px;
            text-align: center;
        }

        #table-3 td {
            border: 1px dashed #333;
            font-size: 17px;
        }


        .marks-table td {
            border: 1px dashed #000;
            padding: 4px;
            text-align: center;
        }
    </style>
</head>

<body>

    {{-- {{ dd($result->toArray()) }} --}}
    @php
    $schoolinfo = App\Models\Schoolinfo::all();
    @endphp

    {{-- Start main logic --}}




    @foreach ($students as $student)
    <div class="main" @if(!$loop->first) style="page-break-before: always;" @endif>
        {{-- start: school logo,name,address --}}
        <div class="header">
            <table style="width: 100%;">
                <tr>
                    <td style="width: 25%; text-align: left; vertical-align: top;">
                        {{-- Student Image --}}
                        <img style="margin-left: 30px; width:160px;  border-radius: 8px;"
                            src="{{ public_path('storage/'.$student['studentimage']) }}" alt="">
                    </td>
                    <td style="width: 50%; text-align: center; vertical-align: top;">
                        {{-- School Logo, Name, Address --}}
                        <img src="{{ public_path('storage/'.$schoolinfo[0]->schoollogo) }}" alt="">
                        <h3 style="letter-spacing: 3px; color: #000080;">{{ Str::upper($schoolinfo[0]->schoolname) }}
                        </h3>
                        <p style="font-size: 18px; margin-bottom:12px;">{{ Str::title($schoolinfo[0]->schooladdress) }}
                        </p>

                        <h5 style="margin-top:14px 0;">

                            {{ $examTermName }} - {{ $session }}

                        </h5>
                        <p style="text-decoration: underline; text-transform: uppercase; font-size:17px;">
                            Academic Transcript
                        </p>
                    </td>
                    <td style="width: 25%; text-align: right; vertical-align: top;">
                        {{-- Grading Table --}}
                        <div style="margin: 0px 30px; border: 1px dashed #333; padding: 10px;">
                            <table id="table-2" style="width: 100%; border-collapse: collapse; border:1px dashed #333;">
                                <tr style="border: 1px dashed #333;">
                                    <td style="border: 1px dashed #333; padding:0 4px;">Grade</td>
                                    <td style="border: 1px dashed #333;">Class Interval</td>
                                    <td style="border: 1px dashed #333;">Grade Point</td>
                                </tr>
                                @php
                                $grade = App\Models\examgrading::all();
                                @endphp
                                @foreach ($grade as $val)
                                <tr style="border: 1px dashed #333;">
                                    <td style="border: 1px dashed #333;">{{ $val->grade }}</td>
                                    <td style="border: 1px dashed #333;">{{ $val->markbegin }}-{{ $val->markend }}</td>
                                    <td style="border: 1px dashed #333;">{{ $val->gpa }}</td>
                                </tr>
                                @endforeach
                            </table>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
        {{-- end: school logo,name,address --}}

        {{-- start: student info --}}
        <div>
            <table id="table-personal-info" style="width: 100%; margin: 10px 30px 0;">
                <tr>
                    <td style="width:25%;">
                        Name of Student
                    </td>

                    <td style="width:75%;">
                        : <b>{{ $student['nameen'] }}</b>
                    </td>
                </tr>

                <tr>
                    <td style="width:25%;">
                        Father's Name
                    </td>

                    <td style="width:70%;">
                        : <b>{{ $student['fathernameen'] }}</b>

                    </td>
                </tr>

                <tr>
                    <td style="width:25%;">
                        Mother's Name
                    </td>

                    <td style="width:70%;">
                        : <b>{{ $student['mothernameen'] }}</b>
                    </td>
                </tr>

                <tr>
                    <td style="width:25%;">
                        Date of Birth
                    </td>

                    <td style="width:70%;">
                        : <b>{{ \Carbon\Carbon::parse($student['dob'])->format('d F, Y') }}</b>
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
                        : <b>{{ $session }}</b>
                    </td>

                    <td style="width:25%;">
                        Student ID
                    </td>

                    <td style="width:25%;">
                        : <b>{{ $student['student_id'] }}</b>
                    </td>
                </tr>

                <tr>
                    <td style="width:25%;">
                        Class
                    </td>

                    <td style="width:25%;">
                        : <b>{{ $class }}</b>
                    </td>

                    <td style="width:25%;">
                        Class Roll
                    </td>

                    <td style="width:25%;">
                        : <b>{{ $student['roll'] }}</b>
                    </td>
                </tr>

                <tr>
                    <td style="width:25%;">
                        Group
                    </td>

                    <td style="width:25%;">
                        : <b>{{ $groupName }}</b>
                    </td>

                    <td style="width:25%;">
                        Section
                    </td>

                    <td style="width:25%;">
                        : <b>{{ $sectionName }}</b>
                    </td>
                </tr>
            </table>
        </div>
        {{-- end: student info --}}



        {{-- start: student exam summary --}}
        <div style="margin: 10px 30px;">

            <table id="table-personal-info" style="width: 100%; border: 1px dashed #333; border-collapse: collapse;">
                <tr style="border: 1px dashed #333;">
                    <td style="width:20%; border: 1px dashed #333; padding-left:5px;">
                        <b>Total Marks</b>
                    </td>

                    <td style="width:20%; border: 1px dashed #333;padding-left:5px;">
                        : <b>
                            {{ $student['totalPossibleMarks'] }}
                        </b>
                    </td>

                    <td style="width:20%; border: 1px dashed #333;padding-left:5px;">
                        <b>Obtained Marks</b>
                    </td>

                    <td style="width:20%; border: 1px dashed #333;padding-left:5px;">
                        : <b>{{ $student['totalMarksObtained'] }}</b>
                    </td>

                    <td style="width:20%; border: 1px dashed #333;padding-left:5px;">
                        <b><strong>Result Status</strong></b>
                    </td>

                    <td style="width:20%; border: 1px dashed #333;padding-left:5px;">
                        : @if($student['hasFailed'])
                        <span style="color: red;">Failed</span>
                        @else
                        <span style="color: green;">Passed</span>
                        @endif
                    </td>


                </tr>

                <tr style="border: 1px dashed #333;">
                    <td style="width:20%; border: 1px dashed #333;padding-left:5px;">
                        <b>Overall GPA</b>
                    </td>

                    <td style="width:20%; border: 1px dashed #333;padding-left:5px;">
                        : {{ $student['overallGpa'] }}

                    </td>

                    <td style="width:20%; border: 1px dashed #333;padding-left:5px;">
                        <b>Overall Grade</b>
                    </td>


                    <td style="width:20%; border: 1px dashed #333;padding-left:5px;">
                        : <b>{{ $student['overallGrade'] }}</b>
                    </td>

                    <td style="width:20%;text-align:left;font-size: 20px; border: 1px dashed #333;padding-left:5px;">
                        <b>Exam Merit</b>
                    </td>

                    <td style="width:20%;text-align:left;font-size: 25px; border: 1px dashed #333;padding-left:5px;">
                        @if(isset($student['merit_position']))
                        : <b>{{ $student['merit_position'] }}</b>
                        @else
                        : <b></b>
                        @endif
                    </td>
                </tr>

                <tr style="border: 1px dashed #333;">
                    @php
                                           $academicdays = $student['examResultSummary']->academic_days;
                                           $academicpresent = $student['examResultSummary']->present;
                                           $academicabsent = $student['examResultSummary']->absent;
                                            
                                        @endphp
                    <td style="width:20%; border: 1px dashed #333;padding-left:5px;">
                        <b>Academic Days</b>
                    </td>

                    <td style="width:20%; border: 1px dashed #333;padding-left:5px;">
                        : {{ $academicdays }}

                    </td>

                    <td style="width:20%; border: 1px dashed #333;padding-left:5px;">
                        <b>Present</b>
                    </td>


                    <td style="width:20%; border: 1px dashed #333;padding-left:5px;">
                        : <b>{{ $academicpresent }}</b>
                    </td>

                    <td style="width:20%;text-align:left;font-size: 20px; border: 1px dashed #333;padding-left:5px;">
                        <b>Absent</b>
                    </td>

                    <td style="width:20%;text-align:left;font-size: 25px; border: 1px dashed #333;padding-left:5px;">
                       
                        : <b>{{ $academicabsent }}</b>
                        
                    </td>
                </tr>



            </table>
        </div>
        {{-- end: student exam summary --}}

        {{-- begin::Mark Sheet --}}
        <div style=" margin: 10px 30px 10px 30px; border: 1px dashed #333; padding: 10px;">
            <table id="table-personal-info" class="marks-table"
                style="width: 100%; width: 100%; border-collapse: collapse; border:1px solid #000; font-size: 18px; font-weight:bold;">
                {{-- begin::Mark Sheet Table Head --}}

                <tr style="border: 1px solid;">
                    <td style="border: 1px solid #000; text-align:center; ">
                        SN
                    </td>

                    <td style="width:35%; border: 1px solid #000; text-align:left;  padding-left:5px;">
                        Subject Name
                    </td>

                    <td style="border: 1px solid #000; text-align:center; ">
                        Full Marks
                    </td>

                    <td style="border: 1px solid #000; text-align:center; ">
                        Max. Marks
                    </td>

                    <td style="border: 1px solid #000; text-align:center; ">
                        Written
                    </td>

                    <td style="border: 1px solid #000; text-align:center; ">
                        MCQ
                    </td>

                    <td style="border: 1px solid #000; text-align:center; ">
                        Practical
                    </td>

                    <td style="border: 1px solid #000; text-align:center; ">
                        Obt. Marks
                    </td>

                    <td style="border: 1px solid #000; text-align:center; ">
                        Combined Avg.
                    </td>

                    <td style="border: 1px solid #000; text-align:center; ">
                        100% Marks
                    </td>

                    <td style="border: 1px solid #000; text-align:center; ">
                        Grade
                    </td>

                    <td style="border: 1px solid #000; text-align:center; ">
                        GPA
                    </td>
                </tr>

                <tbody>
                    @php $sn = 1; @endphp
                    @foreach($student['markSheetData'] as $subjectResult)
                    @if($subjectResult['is_combined'])
                    @foreach($subjectResult['subjects'] as $idx => $part)
                    <tr>
                        @if($loop->first)
                        <td rowspan="{!! $subjectResult['rowspan'] !!}">{{ $sn++ }}</td>
                        @endif
                        <td class="subject-name">{{ $part['subject_name'] }}</td>
                        <td>{{ $part['total_possible_marks'] }}</td>
                        <td>{{ $part['highest_mark'] }}</td>
                        <td>{{ $part['written_marks'] }}</td>
                        <td>{{ $part['mcq_marks'] }}</td>
                        <td>{{ $part['practical_marks'] }}</td>
                        @if($loop->first)
                        <td rowspan="{!! $subjectResult['rowspan'] !!}">{{ $subjectResult['total_obtained'] }}</td>
                        <td rowspan="{!! $subjectResult['rowspan'] !!}">{{ $subjectResult['combined_average'] }}</td>
                        <td rowspan="{!! $subjectResult['rowspan'] !!}">{{ $subjectResult['marks_in_100'] }}</td>
                        <td rowspan="{!! $subjectResult['rowspan'] !!}">{{ $subjectResult['grade'] }}</td>
                        <td rowspan="{!! $subjectResult['rowspan'] !!}">{{ $subjectResult['gpa'] }}</td>
                        @endif
                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td>{{ $sn++ }}</td>
                        <td class="subject-name">{{ $subjectResult['subject_name'] }}</td>
                        <td>{{ $subjectResult['total_possible_marks'] }}</td>
                        <td>{{ $subjectResult['highest_mark'] }}</td>
                        <td>{{ $subjectResult['written_marks'] }}</td>
                        <td>{{ $subjectResult['mcq_marks'] }}</td>
                        <td>{{ $subjectResult['practical_marks'] }}</td>
                        <td>{{ $subjectResult['total_marks'] }}</td>
                        <td>-</td> {{-- No combined average for single subjects --}}
                        <td>{{ $subjectResult['marks_in_100'] }}</td>
                        <td>{{ $subjectResult['grade'] }}</td>
                        <td>{{ $subjectResult['gpa'] }}</td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>



            </table>

        </div>
        {{-- end::Mark Sheet --}}

        {{-- begin::All Exam Summary --}}
            
               @if($examTermId == 3)
                <div style="margin: 10px 30px; ">
                

                    <!-- Two Tables Side by Side -->
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <!-- LEFT TABLE: 3 Columns -->
                            <td style="width: 60%; vertical-align: top; padding-right: 15px;">
                                <table style="width: 100%; border-collapse: collapse; font-size: 16px; ">
                                    <thead>
                                        <tr style="background-color: #e8f5e8;">
                                            <th style="border: 1px dashed #333; padding: 6px; text-align: center;">Exam Term</th>
                                            <th style="border: 1px dashed #333; padding: 6px; text-align: center;">Marks Obtained</th>
                                            <th style="border: 1px dashed #333; padding: 6px; text-align: center;">% Contribution</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php

                                            
                                            $preTest = $student['allExamSummary']->firstWhere('exam_term_id', 12);
                                            $preTestMarks = $preTest?->total_obtained_marks;
                                            $preTestMerit = $preTest?->merit_position;
                                        @endphp

                                        @foreach([1, 2, 3] as $termId)
                                            @php
                                                $summary = $student['allExamSummary']->firstWhere('exam_term_id', $termId);
                                                $examName = $summary?->examTerm?->examname ?? 'N/A';
                                                $obtained = $summary?->total_obtained_marks ?? 0;
                                                $weight = $termId == 3 ? 50 : 25;
                                                $converted = $obtained > 0 ? round(($obtained / 100) * $weight, 2) : 0;
                                            @endphp

                                            <tr style="height: 70px;">
                                                <td style="border: 1px dashed #555; padding: 6px; text-align: center; vertical-align: middle; font-weight: bold;">
                                                    {{ $examName }}
                                                </td>
                                                <td style="border: 1px dashed #555; padding: 6px; text-align: center; vertical-align: middle;">
                                                    {{ $obtained > 0 ? $obtained : '-' }}
                                                </td>
                                                <td style="border: 1px dashed #555; padding: 6px; text-align: center; vertical-align: middle; color: #c0392b;">
                                                    {{ $converted }} <small>({{ $weight }}%)</small>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </td>

                            <!-- RIGHT TABLE: 2 Columns (Big & Highlighted) -->
                            <td style="width: 40%; vertical-align: middle;">
                                <table style="width: 100%; border-collapse: collapse; font-size: 18px;">
                                    <thead>
                                        <tr style="background-color: #fff3e0;">
                                            <th style="border: 1px dashed #e67e22; padding: 8px; text-align: center; font-size: 16px;">
                                                Total Marks
                                            </th>
                                            <th style="border: 1px dashed #8e44ad; padding: 8px; text-align: center; font-size: 16px;">
                                                Merit Position
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr style="height: 210px;"> <!-- Matches 3 rows height -->
                                            <td style="
                                                border: 1px dashed #e67e22;
                                                padding: 20px;
                                                text-align: center;
                                                vertical-align: middle;
                                                font-size: 42px;
                                                font-weight: bold;
                                                color: #e74c3c;
                                                background-color: #fff8f8;
                                            ">
                                                @if($preTestMarks !== null)
                                                    {{ $preTestMarks }}
                                            
                                                @endif
                                            </td>
                                            <td style="
                                                border: 1px dashed #8e44ad;
                                                padding: 20px;
                                                text-align: center;
                                                vertical-align: middle;
                                                font-size: 52px;
                                                font-weight: bold;
                                                color: #8e44ad;
                                                background-color: #f8f4ff;
                                            ">
                                                @if($preTestMerit)
                                                    {{ $preTestMerit }}
                                                
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </table>
                </div>
               @endif
            
            
        {{-- end::All Exam Summary --}}






        {{-- start: QR code --}}
        <div style="margin: 0 45%;margin-top: 20px;">
            {!! DNS2D::getBarcodeHTML($student['student_id'].'/'.$student['nameen'].'/'.($student['overallGpa']),
            'QRCODE',6,6,'#000080') !!}
        </div>
        {{-- end: QR code --}}

        {{-- start: footer details --}}
        <div style="margin:60px 30px 0;">
            <table id="table-personal-info" style="width: 100%; border: 1px dashed #333; border-collapse: collapse; padding: 10px;">
                <tr style="border: 1px dashed #333;">
                    <td style="width: 25%; text-align: center; border: 1px dashed #333;">
                        <b>




                            @if ($student['overallGpa']==5.00)
                            Outstanding
                            @elseif ($student['overallGpa']>= 4.00)
                            Excellent
                            @elseif ($student['overallGpa'] >= 3.50)
                            Very Good
                            @elseif ($student['overallGpa'] >= 3.00)
                            Good
                            @elseif ($student['overallGpa'] >= 2.00)
                            Satisfactory
                            @elseif ($student['overallGpa'] >= 1.00)
                            Needs Improvement
                            @elseif ($student['overallGpa'] >= 0.00)
                            Unsatisfactory
                            @endif



                        </b>
                        <p style="border-top: 1px solid #000;">Remarks</p>
                    </td>

                    <td style="width: 50%; text-align: center; border: 1px dashed #333;">
                        <p style="font-size:15px;">This is automatically computer generated result, if any mistake will
                            be considerable.</p>
                    </td>
                    <td style="width: 25%;height:auto; text-align: center; border: 1px dashed #333;">
                        <span>
                            <img style="width:80px;" src="{{ public_path('assets/sign.svg') }}">
                        </span>
                        <p style="border-top: 1px solid #000;">Principal/Director</p>
                    </td>
                </tr>
            </table>
        </div>
        {{-- end: footer details --}}

        <img style="position: absolute;top: 37%;left: 50%;width: 500px;margin-left: -250px; opacity: 0.1;"
            src="{{ public_path('storage/'.$schoolinfo[0]->schoollogo) }}">
    </div>
    @endforeach






    {{-- End main logic --}}




</body>

</html>