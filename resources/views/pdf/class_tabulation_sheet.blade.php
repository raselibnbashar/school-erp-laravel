<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Tabulation Sheet</title>
    <style>
    @font-face {
        font-family: 'Consolas';
        src: url("{{ public_path('assets/fonts/consolas.ttf') }}") format("truetype");
        font-weight: normal;
        font-style: normal;
    }

    @page {
        margin: 10px;
    }

    body {
        font-family: 'Consolas', sans-serif;
        margin: 5px;
        margin-top: 170px;
        /* Adjust as needed */
        margin-bottom: 50px;
        /* Adjust as needed */
    }

    .page-header {
        position: fixed;
        top: 5px;
        left: 5px;
        right: 5px;
    }

    .page-footer {
        position: fixed;
        bottom: 5px;
        left: 5px;
        right: 5px;
        height: 40px;
        font-size: 12px;
    }

    .header {
        text-align: center;
        margin-bottom: 10px;
    }

    .header h3 {
        margin: 0;
        font-size: 22px;
    }

    .header h4 {
        margin: 0;
        font-size: 18px;
    }

    .header p {
        margin: 0;
        font-size: 12px;
    }

    .info-table {
        width: 100%;
        margin-bottom: 10px;
        font-size: 14px;
        border-collapse: collapse;
    }

    .info-table td {
        padding: 3px 6px;
        border: 1px dashed #999;
    }

    .tabulation-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 16px;
        /* Compromise font size */
    }

    .tabulation-table thead {
        display: table-header-group;
    }

    .tabulation-table th,
    .tabulation-table td {
        border: 1px dashed #333;
        padding: 2px;
        text-align: center;
        vertical-align: top;
    }

    .tabulation-table thead th {
        background-color: #f2f2f2;
        vertical-align: middle;
        padding: 3px;
    }
    </style>
</head>

<body>
    @php
    $schoolinfo = App\Models\Schoolinfo::first();
    @endphp

    <div class="page-header">
        <div class="header">
            <h3>{{ $schoolinfo->schoolname ?? 'School Name' }}</h3>
            <p>{{ $schoolinfo->schooladdress ?? 'School Address' }}</p>
            <h4>Tabulation Sheet</h4>
        </div>

        <table class="info-table">
            <tr>

                <td><b>Class:</b> {{ $class }}</td>
                <td><b>Section:</b> {{ $sectionName }}</td>
                <td><b>Group:</b> {{ $groupName }}</td>
                <td><b>Session:</b> {{ $session }}</td>
                <td><b>Exam:</b> {{ $examTermName }}</td>
            </tr>
        </table>
    </div>

    <div class="page-footer">
        <div style="text-align: right;">
            <div style="border-top: 1px dashed black; width: 150px; text-align:center; display: inline-block;">
                Principal/Director
            </div>
        </div>
    </div>

    <table class="tabulation-table">
        <thead>
            <tr>
                <th>SN</th>
                <th>Roll</th>
                <th>Student Name</th>
                <th style="padding: 0; vertical-align: top;">
                    <div style="padding: 3px; border-bottom: 1px dashed #333; font-weight: bold; text-align: center;">
                        Subjects</div>
                    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                        <tr>
                            <th
                                style="border: none; padding: 2px; text-align: left; padding-left: 5px; width: 40%; font-weight: bold;">
                                Name</th>
                            <th style="border: none; padding: 2px; text-align: center; font-weight: bold;">W</th>
                            <th style="border: none; padding: 2px; text-align: center; font-weight: bold;">M</th>
                            <th style="border: none; padding: 2px; text-align: center; font-weight: bold;">P</th>
                            <th style="border: none; padding: 2px; text-align: center; font-weight: bold;">T</th>
                            <th style="border: none; padding: 2px; text-align: center; font-weight: bold;">G</th>
                            <th style="border: none; padding: 2px; text-align: center; font-weight: bold;">GP</th>
                        </tr>
                    </table>
                </th>
                <th>Grand Total</th>
                <th>Overall GPA</th>
                <th>Final Grade</th>
                <th>Exam Merit</th>
                 <th>Ovarall Mark</th>
                <th>Ovarall Merit</th>
             
                
            </tr>
        </thead>
        <tbody>
            @foreach($students as $index => $student)
             
                                         @php
                                         $term = $student['examTerminalId'];
                                            
                                         if($term == 3){
                                            $preTest = $student['allExamsummary']->firstWhere('exam_term_id', 12);
                                            $preTestMarks = $preTest?->total_obtained_marks;
                                            $preTestMerit = $preTest?->merit_position;
                                          }
                                        @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $student['roll'] }}</td>
                <td style="text-align: left; padding-left: 5px; font-weight:bold;">
                    {{ $student['nameen'] }}
                    ({{ $student['student_id'] }})
                </td>
                <td style="padding: 0;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                        @foreach($student['markSheetData'] as $result)
                        <tr @if(!$loop->last) style="border-bottom: 1px dashed #999;" @endif>
                            <td style="border: none; padding: 2px; text-align: left; padding-left: 5px; width: 40%;">
                                {{ $result['subject_name'] }}
                            </td>
                            <td style="border: none; padding: 2px; text-align: center;">
                                {{ $result['written_marks'] ?? '-' }}
                            </td>
                            <td style="border: none; padding: 2px; text-align: center;">
                                {{ $result['mcq_marks'] ?? '-' }}
                            </td>
                            <td style="border: none; padding: 2px; text-align: center;">
                                {{ $result['practical_marks'] ?? '-' }}
                            </td>
                            <td style="border: none; padding: 2px; text-align: center;">{{ $result['total_marks'] }}
                            </td>
                            <td style="border: none; padding: 2px; text-align: center;">{{ $result['grade'] }}</td>
                            <td style="border: none; padding: 2px; text-align: center;">
                                {{ number_format($result['gpa'], 2) }}
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </td>
                <td>{{ $student['totalMarksObtained'] }}</td>
                <td>{{ number_format($student['overallGpa'], 2) }}</td>
                <td>{{ $student['overallGrade'] }}</td>
                <td>
                    @if($student['hasFailed'])
                    <span style="color: red;">Failed</span>
                    @else
                    {{ $student['merit_position'] ?? 'Passed' }}
                    @endif
                </td>
                
                <td>
                   {{  $preTestMarks ?? '-'  }}
                </td>
                <td>
                    {{  $preTestMerit ?? '-' }}
                </td>
                
            </tr>
            @endforeach
        </tbody>
    </table>
    <script type="text/php">
        if (isset($pdf)) {
            $text = "Page {PAGE_NUM} of {PAGE_COUNT}";
            $font = $fontMetrics->get_font("Consolas", "normal");
            $size = 8;
            $pageWidth = $pdf->get_width();
            $pageHeight = $pdf->get_height();
            $x = 40;
            $y = $pageHeight - 25;
            $pdf->page_text($x, $y, $text, $font, $size);
        }
    </script>
</body>

</html>