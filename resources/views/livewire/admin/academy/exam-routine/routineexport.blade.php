
<table>
    <thead style="color:blueviolet; background-color:blue;">
        <tr>
            <th scope="col" class="py-3 px-6">
                Subject Name
            </th>
            <th scope="col" class="py-3 px-6">
                Subject Code
            </th>

            <th scope="col" class="py-3 px-6">
               Exam Date
            </th>

            <th scope="col" class="py-3 px-6">
                Exam Start
            </th>

            <th scope="col" class="py-3 px-6">
                Exam End
            </th>

            <th scope="col" class="py-3 px-6">
                Class
            </th>

            <th scope="col" class="py-3 px-6">
                Group
            </th>

            <th scope="col" class="py-3 px-6">
                Shift
            </th>

            <th scope="col" class="py-3 px-6">
                Exam Term
            </th>
        </tr>
    </thead>
    <tbody>
        {{-- {{ dd($examroutine) }} --}}
        @foreach($examroutine as $val)

        <tr class="border-b border-gray-400 text-black hover:bg-gray-400">
            <td class="py-2 px-6 font-medium">
                {{-- {{ $val->subjectname }} --}}
            </td>

            <td class="py-2 px-6 font-medium">
                {{-- {{ $val->subjectcode }} --}}
            </td>

            <td class="py-2 px-6 font-medium">
                {{ $val->date }}
            </td>

            <td class="py-2 px-6 font-medium">
                {{ $val->starttime }}
            </td>

            <td class="py-2 px-6 font-medium">
                {{ $val->endtime }}
            </td>

            <td class="py-2 px-6 font-medium">
                {{ $val->class }}
            </td>

            <td class="py-2 px-6 font-medium">
                {{ $val->group }}
            </td>

            <td class="py-2 px-6 font-medium">
                {{ $val->shift }}
            </td>

            <td class="py-2 px-6 font-medium">
                {{ $val->term }}
            </td>



        </tr>
        @endforeach


    </tbody>
</table>
