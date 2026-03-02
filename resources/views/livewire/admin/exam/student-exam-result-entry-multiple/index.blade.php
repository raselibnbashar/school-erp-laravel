

{{-- begin::View --}}
<div class="overflow-x-auto relative shadow-md bg-white rounded-lg my-5">


    {{-- begin::Search Bar --}}
    <div class="flex w-full p-2 space-x-2">

        {{-- Session --}}
        <div class="relative w-1/4">
            <select wire:model='session' id="" class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                <option value="">Select Session</option>
                @foreach ($academysession as $val)
                    <option value="{{ $val->year }}">
                        {{ $val->year }}
                        @if ($val->year == now()->year)
                        (Session Running)
                        @endif
                    </option>
                @endforeach
            </select>
        </div>
        
        {{-- class --}}
        <div class="relative w-1/6">
            <select wire:model='class' class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                <option value="">Select Class</option>
                @foreach ($academyclass as $val)
                <option value="{{ $val->classname }}">{{ $val->classname }}</option>
                @endforeach
            </select>
        </div>
        
        {{-- begin::Section --}}
                <div class="relative w-1/6">
                    <select wire:model='section' 
                        class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                        <option value="0">Select Section</option>
                        @foreach ($academysection as $val)

                        <option value="{{ $val->id }}">
                            {{ $val->sectionnameeng }}

                        </option>
                        @endforeach
                    </select>
                </div>
                {{-- end::Section --}}
                
        {{-- begin::group --}}
                <div class="relative w-1/6">
                    <select wire:model='group' id=""
                        class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                        <option value="0">Select Group</option>
                        @foreach ($academygroup as $val)

                        <option value="{{ $val->id }}">
                            {{ $val->groupname }}
                        </option>
                        @endforeach
                    </select>
                </div>
                {{-- end::group --}}

        {{-- Exam Term --}}
        <div class="relative w-1/6">
            <select wire:model='term' class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                <option value="">Select Term</option>
                @foreach ($examterm as $val)
                    <option value="{{ $val->examname }}">
                        {{ $val->examname }}
                    </option>
                @endforeach
            </select>
        </div>

        
        {{-- subject --}}
        <div class="relative w-1/6">
            <select wire:model='subjectname'
                class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                <option value="">Select Subject</option>
                @if (!is_null($subjectres))
                    @foreach ($subjectres as $v)
                    <option value="{{ $v->id }}">{{ $v->subjectname }}({{ $v->subjectcode }})</option>
                    @endforeach
                @endif
            </select>
            <x-jet-input-error class="text-xs" for='subjectname' />
        </div>



    </div>
    {{-- end::Search Bar --}}


        {{-- {{ $this->session.'-'.$this->term.'-'.$this->class.'-'.$this->subjectname }} --}}





    @if ($data->isNotEmpty())
    <table class="w-full text-sm text-center  text-black">
        <thead class="text-xs text-black font-semibold uppercase border-b border-gray-400 dark:text-white">

            <tr class="text-xs">
                <th class="py-1 px-3">
                    SID
                </th>
                <th class="py-1 px-3">
                    Name
                </th>
                <th class="py-1 px-3">
                    Image
                </th>
                <th class="py-1 px-3">
                    Subject
                </th>
                <th class="py-1 px-3">
                    Roll & Attendance
                </th>
                <th class="py-1 px-3">
                    Sub./PI Mark
                </th>
                <th class="py-1 px-3">
                    Mult./BI Mark
                </th>
                <th class="py-1 px-3">
                    Practical Mark
                </th>
                <th class="py-1 px-3">
                    Assesment Mark
                </th>
                <th class="py-1 px-3">
                    Total Marks
                </th>
                <th class="py-1 px-3">
                    Grade
                </th>
                <th class="py-1 px-3">
                    GPA
                </th>
                <th class="py-1 px-3">
                    Action
                </th>

            </tr>
        </thead>
        <tbody>



            @foreach ($data as $val)

            {{-- {{ dd($data) }} --}}


            <tr class="border-b text-xs border-gray-400 text-black hover:bg-green-100">
                <td class="py-1 px-3 font-medium">
                    {{ $val->sid }}
                </td>

                <td class="py-1 px-3 font-medium">
                    <b class="text-center">
                        {{ $val->nameen }}
                     </b>
                </td>

                <td class="py-1 px-3 font-medium flex justify-center">
                  {{--   <img class="rounded-md" width='30px' src="{{ asset('storage/'.$val->studentimage) }}" alt="no image"> --}}

                </td>

                <td class="py-1 px-3 font-medium">
                    @php
                        $subject = App\Models\academicsubject::where('id', $val->subject)->get();
                    @endphp
                    {{ $subject['0']->subjectname }}
                </td>


                <td class="py-1 px-3 font-medium">
                    <b class="text-white bg-indigo-500 rounded-sm p-1 mr-4">{{ $val->classroll }}</b>
                    @if ($val->examstatus == 1)
                    <b class="text-green-500 bg-green-300 bg-opacity-25 rounded-md p-1">Present</b>
                    @else
                    <b class="text-red-500 bg-pink-300 bg-opacity-25 rounded-md p-1">Absent</b>
                    @endif

                </td>


                <td class="py-1 px-3 font-medium">
                    {{ $val->subjective }}
                </td>

                <td class="py-1 px-3 font-medium">
                    {{ $val->multiple }}
                </td>

                <td class="py-1 px-3 font-medium">
                    {{ $val->practical }}
                </td>

                <td class="py-1 px-3 font-medium">
                    {{ $val->assessment }}
                </td>

                <td class="py-1 px-3 font-medium">
                    {{ $val->totalmark }}
                </td>

                <td class="py-1 px-3 font-medium">
                    @if ($val->grade == 'F')
                    <b class="text-red-500">{{ $val->grade }}</b>
                    @else
                    <b class="text-green-500">{{ $val->grade }}</b>
                    @endif
                </td>

                <td class="py-1 px-3 font-medium">
                    @if ($val->gpa == '0.00')
                    <b class="text-red-500">{{ $val->gpa }}</b>
                    @else
                    <b class="text-green-500">{{ $val->gpa }}</b>
                    @endif
                </td>

                <td class="py-1 px-3 font-medium">
                    <livewire:admin.exam.student-exam-result-entry-multiple.edit :val="$val" :wire:key="'edit-data'. now() . $val->id " />

                </td>



            </tr>


            @endforeach


        </tbody>
    </table>
    @endif



</div>
{{-- end::View --}}









