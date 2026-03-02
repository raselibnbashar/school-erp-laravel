<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Classwise Result - {{ $examTitle }}</title>
    <style>
        @page {
            margin: 1.5cm;
            size: A4 landscape;
        }

        body {
            font-family: serif;
            font-size: 11px;
            color: #000;
            line-height: 1.4;
        }

        .container {
            width: 100%;
        }

        /* === HEADER === */
        .header {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .header h1 {
            font-size: 22px;
            font-weight: bold;
            margin: 0;
            letter-spacing: 1px;
        }

        .header p {
            font-size: 16px;
            margin: 5px 0 0;
            font-style: italic;
        }

        /* === EXAM INFO === */
        .exam-info {
            text-align: center;
            margin-bottom: 15px;
            padding: 8px;
            border: 1px dashed #555;
            background-color: #f9f9f9;
        }

        .exam-info h2 {
            font-size: 16px;
            margin: 0 0 5px;
            text-decoration: underline;
            font-weight: bold;
        }

        .exam-info p {
            font-size: 18px;
            margin: 3px 0;
        }

        /* === STATS === */
        .stats {
            display: table;
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
            font-size: 10px;
        }

        .stats .stat {
            display: table-cell;
            width: 20%;
            text-align: center;
            border: 1px dashed #777;
            padding: 8px 4px;
        }

        .stats .stat strong {
            display: block;
            font-size: 22px;
            font-weight: bold;
        }

        .stats .stat span {
            display: block;
            font-size: 20px;
            text-transform: uppercase;
            color: #444;
            margin-top: 3px;
        }

        /* === TABLE === */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 18px;
        }

        th {
            background-color: #eee;
            font-weight: bold;
            text-transform: uppercase;
            padding: 6px 4px;
            border: 1px solid #000;
            text-align: center;
            font-size: 18px;
        }

        td {
            padding: 5px 4px;
            border: 1px dashed #999;
            text-align: center;
            vertical-align: middle;
        }

        tr:nth-child(even) {
            background-color: #f8f8f8;
        }

        .failed {
            background-color: #ffe6e6 !important;
        }

        .status-pass {
            color: #006400;
            font-weight: bold;
        }

        .status-fail {
            color: #8B0000;
            font-weight: bold;
        }

        .merit {
            color: #000080;
            font-weight: bold;
        }

        /* === FOOTER === */
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 2px double #000;
            text-align: center;
            font-size: 15px;
            color: #555;
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- HEADER -->
        <div class="header">
            <h1>{{ $schoolName }}</h1>
            <p>{{ $address }}</p>
        </div>

        <!-- EXAM INFO -->
        <div class="exam-info">
            <h2>{{ $examTitle }}</h2>
            <p>
                <strong>Class:</strong> {{ $className }} |
                <strong>Section:</strong> {{ $sectionName }} |
                <strong>Group:</strong> {{ $groupName }} |
                <strong>Session:</strong> {{ $session }}
            </p>
        </div>

        <!-- STATISTICS -->
        <div class="stats">
            <div class="stat">
                <strong>{{ $totalStudents }}</strong>
                <span>Total Students</span>
            </div>
            <div class="stat" style="background-color:#e6f7e6;">
                <strong>{{ $passedStudents }}</strong>
                <span>Passed</span>
            </div>
            <div class="stat" style="background-color:#ffe6e6;">
                <strong>{{ $failedStudents }}</strong>
                <span>Failed</span>
            </div>
            <div class="stat" style="background-color:#e6f3ff;">
                <strong>{{ $passPercentage }}%</strong>
                <span>Pass Rate</span>
            </div>
            <div class="stat">
                <strong>{{ now()->format('d M Y') }}</strong>
                <span>Generated</span>
            </div>
        </div>

        <!-- RESULT TABLE -->
        <table>
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="20%">Student Name</th>
                    <th width="8%">Roll</th>
                    <th width="8%">Present</th>
                    <th width="8%">Absent</th>
                    <th width="8%">Leave</th>
                    <th width="12%">Marks</th>
                    <th width="8%">GPA</th>
                    <th width="8%">Grade</th>
                    <th width="10%">Status</th>
                    <th width="8%">Merit</th>
                </tr>
            </thead>
            <tbody>
                @forelse($resultSummaries as $summary)
                <tr class="{{ !$summary->is_passed ? 'failed' : '' }}">
                    <td>{{ $loop->iteration }}</td>
                    <td style="text-align:left; padding-left:8px;">
                        {{ $summary->student->nameen ?? '—' }} ({{ $summary->student_id }})
                    </td>
                    <td>{{ $summary->student->subProfiles->first()?->roll ?? '—' }}</td>
                    <td>{{ $summary->present }}</td>
                    <td>{{ $summary->absent }}</td>
                    <td>{{ $summary->leave }}</td>
                    <td>{{ $summary->total_obtained_marks }}</td>
                    <td><strong>{{ number_format($summary->gpa, 2) }}</strong></td>
                    <td><strong>{{ $summary->grade }}</strong></td>
                    <td>
                        <span class="{{ $summary->is_passed ? 'status-pass' : 'status-fail' }}">
                            {{ $summary->is_passed ? 'PASSED' : 'FAILED' }}
                        </span>
                    </td>
                    <td class="merit">
                        {{ $summary->merit_position ? '#' . $summary->merit_position : '—' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" style="text-align:center; padding:12px; color:#777;">
                        No results found for the selected criteria.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- FOOTER -->
        <div class="footer">
            Software Development by Rasel Ibn Bashar (01721404101)
        </div>

    </div>

</body>

</html>