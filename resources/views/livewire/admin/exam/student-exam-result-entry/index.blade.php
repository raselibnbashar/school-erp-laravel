{{-- begin::View --}}
<div class="overflow-x-auto relative shadow-md bg-white rounded-lg mt-5">

    <form wire:submit.prevent='store' enctype="multipart/form-data">
        {{-- begin::Search Bar --}}
        <div class="flex w-full p-2 space-x-2">

            {{-- Search Box --}}
            <div class="w-1/4">
                <input wire:model='sid' type="text"
                    class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded shadow-inner outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100"
                    placeholder="Student ID...">
            </div>
            {{-- {{ $fetchdata }} --}}
            {{-- Session --}}
            <div class="relative w-1/4">
                <select wire:model='session' id=""
                    class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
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
            <div class="relative w-1/4">
                <select wire:model='class'
                    class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                    <option value="">Select Class</option>
                    @foreach ($academyclass as $val)
                    <option value="{{ $val->classname }}">{{ $val->classname }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Exam Term --}}
            <div class="relative w-1/4">
                <select wire:model='term' wire:click='resetField'
                    class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                    <option value="">Select Term</option>
                    @foreach ($examterm as $val)
                    <option value="{{ $val->examname }}">
                        {{ $val->examname }}
                    </option>
                    @endforeach
                </select>
            </div>




        </div>
        {{-- end::Search Bar --}}



        {{-- @if ($data->isNotEmpty()) --}}

        <table class="w-full text-sm text-center  text-black">
            <thead class="text-xs text-black font-semibold uppercase border-b border-gray-400 dark:text-white">
                @if (!empty($profile[0]))
                <tr class="py-2 bg-black hover:bg-green-500 text-white">
                    <td colspan="3" class="text-left px-2">
                        <span class="truncate">Student Name : <b>
                                {{ $profile[0]->nameen }}
                                @if($profile[0]->active == 1)
                                <span class="text-green-600">(active)</span>
                                @else
                                <span class="text-red-600">(inactive)</span>
                                @endif
                            </b></span><br>
                        <span class="truncate">Father's Name : <b>{{ $profile[0]->fathernameen }}</b></span>
                    </td>
                    <td colspan="2" class="text-left px-2">
                        <span class="truncate">Student ID & Session :
                            <b>{{ $profile[0]->sid }}({{ $profile[0]->session }})</b></span><br>
                        <span class="truncate">Class & Roll :
                            <b>{{ $profile[0]->class }}({{ $profile[0]->roll }})</b></span>
                    </td>

                    <td colspan="2" class="text-left px-2">
                        <span class="truncate">Shift : <b>{{ $profile[0]->shift }}</b></span><br>
                        <span class="truncate">Group / Section : <b>{{ $profile[0]->group }} /
                                {{ $profile[0]->section }}</b></span>
                    </td>

                    <td colspan="2" class="text-left px-2">
                        <span class="truncate">Guardian Name : <b>{{ $profile[0]->guardianname }}
                                ({{ $profile[0]->guardianmobile }})</b></span><br>
                        <span class="truncate">Guardian with relation : <b>{{ $profile[0]->relation }}</b></span>
                    </td>
                </tr>
                @php
                $this->classroll = $profile[0]->roll;
                $this->group = $profile[0]->groupid;
                $this->section = $profile[0]->sectionid;
                $this->shift = $profile[0]->shift;
                @endphp


                @endif
                <tr class="text-xs">
                    <th scope="col" class="py-2 px-6">
                        Subject
                    </th>
                    <th scope="col" class="py-2 px-6">
                        Present
                    </th>
                    <th scope="col" class="py-2 px-6">
                        Subjective Mark
                    </th>
                    <th scope="col" class="py-2 px-6">
                        MCQ Mark
                    </th>
                    <th scope="col" class="py-2 px-6">
                        Practical Mark
                    </th>
                    <th scope="col" class="py-2 px-6">
                        Assesment Mark
                    </th>
                    <th scope="col" class="py-2 px-6">
                        Total Marks
                    </th>
                    <th scope="col" class="py-2 px-6">
                        Grade
                    </th>
                    <th scope="col" class="py-2 px-6">
                        GPA
                    </th>

                </tr>
            </thead>
            <tbody>




                <tr class="border-b text-xs border-gray-400 text-black ">
                    <td class="py-2 px-6 font-medium">
                        <select wire:click='populate' wire:model='subjectname'
                            class="block w-28 text-xs bg-gray-100 border border-gray-200 text-gray-700 py-1 px-1 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                            <option value="">Select Subject</option>
                            @if (!is_null($subjectres))
                            @foreach ($subjectres as $v)
                            <option value="{{ $v->id }}">{{ $v->subjectname }}({{ $v->subjectcode }})</option>
                            @endforeach
                            @endif
                        </select>
                        <x-jet-input-error class="text-xs" for='subjectname' />
                    </td>

                    <td class="py-2 px-6 font-medium">

                        <input id="examstatus" wire:model="examstatus" type="checkbox" value="1"
                            class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <x-jet-input-error class="text-xs" for='examstatus' />
                    </td>

                    <td class="py-2 px-6 font-medium">
                        <x-jet-input wire:model='subjective' class="form-control
                                block
                                w-full
                                px-1
                                py-1
                                text-sm
                                font-medium
                                text-gray-700
                                bg-white
                                bg-clip-padding
                                border
                                border-solid
                                border-gray-300
                                rounded
                                transition
                                ease-in-out
                                m-0
                                focus:text-gray-700
                                focus:bg-white
                                font-sans
                                focus:border-blue-600
                                focus:outline-none" type="text" autofocus />
                        <x-jet-input-error class="text-xs" for='subjective' />
                    </td>

                    <td class="py-2 px-6 font-medium">
                        <x-jet-input wire:model='multiple' class="form-control
                                block
                                w-full
                                px-1
                                py-1
                                text-sm
                                font-medium
                                text-gray-700
                                bg-white
                                bg-clip-padding
                                border
                                border-solid
                                border-gray-300
                                rounded
                                transition
                                ease-in-out
                                m-0
                                focus:text-gray-700
                                focus:bg-white
                                font-sans
                                focus:border-blue-600
                                focus:outline-none" type="text" autofocus />
                        <x-jet-input-error class="text-xs" for='multiple' />
                    </td>

                    <td class="py-2 px-6 font-medium">
                        <x-jet-input wire:model='practical' class="form-control
                    block
                    w-full
                    px-1
                    py-1
                    text-sm
                    font-medium
                    text-gray-700
                    bg-white
                    bg-clip-padding
                    border
                    border-solid
                    border-gray-300
                    rounded
                    transition
                    ease-in-out
                    m-0
                    focus:text-gray-700
                    focus:bg-white
                    font-sans
                    focus:border-blue-600
                    focus:outline-none" type="text" autofocus />
                        <x-jet-input-error class="text-xs" for='practical' />
                    </td>

                    <td class="py-2 px-6 font-medium">
                        <x-jet-input wire:model='assessment' class="form-control
                    block
                    w-full
                    px-1
                    py-1
                    text-sm
                    font-medium
                    text-gray-700
                    bg-white
                    bg-clip-padding
                    border
                    border-solid
                    border-gray-300
                    rounded
                    transition
                    ease-in-out
                    m-0
                    focus:text-gray-700
                    focus:bg-white
                    font-sans
                    focus:border-blue-600
                    focus:outline-none" type="text" autofocus />
                    </td>

                    <td class="py-2 px-6 font-medium">
                        <x-jet-input wire:model='totalmark' class="text-xs" class="form-control
                    block
                    w-full
                    px-1
                    py-1
                    text-sm
                    font-medium
                    text-gray-700
                    bg-white
                    bg-clip-padding
                    border
                    border-solid
                    border-gray-300
                    rounded
                    transition
                    ease-in-out
                    m-0
                    focus:text-gray-700
                    focus:bg-white
                    font-sans
                    focus:border-blue-600
                    focus:outline-none" type="text" autofocus />
                        <x-jet-input-error class="text-xs" for='totalmark' />
                    </td>

                    <td class="py-2 px-6 font-medium">
                        <x-jet-input wire:model='grade' class="form-control
                    block
                    w-full
                    px-1
                    py-1
                    text-sm
                    font-medium
                    text-gray-700
                    bg-white
                    bg-clip-padding
                    border
                    border-solid
                    border-gray-300
                    rounded
                    transition
                    ease-in-out
                    m-0
                    focus:text-gray-700
                    focus:bg-white
                    font-sans
                    focus:border-blue-600
                    focus:outline-none" type="text" autofocus />
                        <x-jet-input-error class="text-xs" for='grade' />
                    </td>

                    <td class="py-2 px-6 font-medium">
                        <x-jet-input wire:model='gpa' class="form-control
                    block
                    w-full
                    px-1
                    py-1
                    text-sm
                    font-medium
                    text-gray-700
                    bg-white
                    bg-clip-padding
                    border
                    border-solid
                    border-gray-300
                    rounded
                    transition
                    ease-in-out
                    m-0
                    focus:text-gray-700
                    focus:bg-white
                    font-sans
                    focus:border-blue-600
                    focus:outline-none" type="text" autofocus />
                        <x-jet-input-error class="text-xs" for='gpa' />
                    </td>




                </tr>

                {{-- @endforeach --}}

                <tr class="hover:bg-black text-white bg-green-500 hover:text-green-500 ">
                    <td colspan="9" class="">

                        <button wire:target='store' type='submit' class="uppercase font-bold w-full py-2">
                            Confirm for Save <div class="inline-flex">
                                <x-alerts.message />
                            </div>


                        </button>
                    </td>
                </tr>
                {{-- {{ dd($data) }} --}}
                @foreach ($data as $list)
                <tr class="border-b border-gray-400 text-black hover:bg-green-700 hover:text-white hover:text-bold">
                    @php
                    $subjectname = App\Models\academicsubject::where('id', $list->subject)->get();
                    @endphp
                    <td>{{ $subjectname['0']->subjectname }}</td>
                    <td>
                        @if($list->examstatus === 1)
                        <span class="text-green-600 font-semibold">Present</span>
                        @else
                        <span class="text-red-500 font-semibold">Absent</span>
                        @endif
                    </td>
                    <td>
                        {{ $list->subjective }}
                    </td>
                    <td>
                        {{ $list->multiple }}
                    </td>
                    <td>
                        {{ $list->practical }}
                    </td>
                    <td>
                        {{ $list->assessment }}
                    </td>
                    <td>
                        {{ $list->totalmark }}
                    </td>
                    <td>
                        {{ $list->grade }}
                    </td>
                    <td>
                        {{ $list->gpa }}
                    </td>

                </tr>
                @endforeach



            </tbody>
        </table>
    </form>
    {{-- @endif --}}

</div>
{{-- end::View --}}