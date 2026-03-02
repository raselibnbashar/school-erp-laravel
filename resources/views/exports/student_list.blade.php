<table style="width: 100%; border-collapse: collapse;">
    <thead>
        <tr>
            <th style="border: 1px solid black; text-align: center; padding: 8px;">SN</th>
           
            <th style="border: 1px solid black; text-align: center; padding: 8px;">Student's Name</th>
            <th style="border: 1px solid black; text-align: center; padding: 8px;">Date of Birth</th>
            <th style="border: 1px solid black; text-align: center; padding: 8px;">Father's Name</th>
            <th style="border: 1px solid black; text-align: center; padding: 8px;">Father's Mobile</th>
            <th style="border: 1px solid black; text-align: center; padding: 8px;">Mother's Name</th>
            <th style="border: 1px solid black; text-align: center; padding: 8px;">Mother's Mobile</th>
            <th style="border: 1px solid black; text-align: center; padding: 8px;">Session</th>
            <th style="border: 1px solid black; text-align: center; padding: 8px;">Class</th>
            <th style="border: 1px solid black; text-align: center; padding: 8px;">Section</th>
            <th style="border: 1px solid black; text-align: center; padding: 8px;">Student ID</th>
            <th style="border: 1px solid black; text-align: center; padding: 8px;">Roll</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $key => $student)
            <tr>
                <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $key + 1 }}</td>
               
                <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $student->studentname }}</td>
                <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $student->dob }} ({{ $student->age }} y)</td>
                <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $student->fathernameen }}</td>
                <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $student->fathermobile }}</td>
                <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $student->mothernameen }}</td>
                <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $student->mothermobile }}</td>
                <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $student->session }}</td>
                <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $student->class }}</td>
                <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $student->section }}</td>
                <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $student->studentid }}</td>
                <td style="border: 1px solid black; text-align: center; padding: 8px;">{{ $student->roll }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
