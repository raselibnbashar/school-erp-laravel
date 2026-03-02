{{-- begin::Page Title --}}
@section('pagetitle', 'Subjectwise Student Mark Entry')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('student-result-entry-active', '#4f46e5')
{{-- end::Page Select Color --}}



{{-- begin::Main Page Wrapper --}}
<div style="width: 90%">


    {{-- begin::Page Section --}}
    <div class="w-full">

        {{-- begin::Title --}}
        <div class="flex justify-center mb-1 mt-3">
            <span class="text-xl antialiased font-consola">
                Subjectwise Students Mark Entry
            </span>
        </div>
        {{-- end::Title --}}



        {{-- begin::Index View --}}


        <div>

            @if (session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
            @endif

            {{-- begin::Search Bar --}}
            <div class="flex gap-2 mb-1 p-2 bg-gray-50 rounded-md shadow-sm overflow-x-auto">


                {{-- Session --}}
                <div class="flex-grow">
                    <select wire:model.live="selectedSession" id="session"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <option value="">Select Session</option>
                        @foreach($sessions as $session)
                        <option value="{{ $session->year }}">{{ $session->year }}</option>
                        @endforeach
                    </select>
                    @error('selectedSession') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Class --}}
                <div class="flex-grow">
                    <select wire:model.live="selectedClass" id="class"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <option value="">Select Class</option>
                        @foreach($classes as $class)
                        <option value="{{ $class->classname }}">{{ $class->classname }}</option>
                        @endforeach
                    </select>
                    @error('selectedClass') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror

                </div>

                {{-- Section --}}
                <div class="flex-grow">
                    <select wire:model.live="selectedSection" id="section"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <option value="">Select Section</option>
                        @foreach($sections as $section)
                        <option value="{{ $section->id }}">{{ $section->sectionnameeng }}</option>
                        @endforeach
                    </select>
                    @error('selectedSection') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror

                </div>

                {{-- Group --}}
                <div class="flex-grow">
                    <select wire:model.live="selectedGroup" id="group"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <option value="">Select Group</option>
                        @foreach($groups as $group)
                        <option value="{{ $group->id }}">{{ $group->groupname }}</option>
                        @endforeach
                    </select>
                    @error('selectedGroup') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>


                {{-- Exam Term --}}
                <div class="flex-grow">
                    <select wire:model.live="selectedExamTerm" id="examTerm"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <option value="">Select Exam Term</option>
                        @foreach($examTerms as $term)
                        <option value="{{ $term->id }}">{{ $term->examname }}</option>
                        @endforeach
                    </select>
                    @error('selectedExamTerm') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>


                {{-- Subject --}}
                <div class="flex-grow">
                    <select wire:model.live="selectedSubject" id="subject"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        <option value="">Select Subject</option>
                        @foreach($academicSubjects as $subject)
                        <option value="{{ $subject->id }}">{{ $subject->subjectname }} ({{ $subject->subjectcode }})
                        </option>
                        @endforeach
                    </select>
                    @error('selectedSubject') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>


            </div>
            {{-- end::Search Bar --}}

            @if (count($students) > 0)

            <div class="w-full my-2">
                <button wire:click="saveMarks"
                    class="w-full justify-center py-4 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Save Marks
                </button>
            </div>

            <div class="overflow-x-auto mb-3">


                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Roll</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Student
                                Name</th>
                            @if ($selectedSubjectName == 'Tutorial')
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Tutorial
                            </th>
                            @endif
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Written
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                MCQ
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Practical
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Grade
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                GPA</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($students as $index => $student)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $student['roll'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $student['nameen'] }}
                                ({{ $student['student_id'] }})</td>
                            @if ($selectedSubjectName == 'Tutorial')
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="number" step="0.01" min="0" max="300"
                                    wire:model.live="students.{{ $index }}.tutorial_marks"
                                    class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-24 sm:text-sm border-gray-300 rounded-md">
                            </td>
                            @endif
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="number" step="0.01" min="0" max="100"
                                    wire:model.debounce.500ms="students.{{ $index }}.written_marks"
                                    class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-24 sm:text-sm border-gray-300 rounded-md"
                                    @if ($selectedSubjectName=='Tutorial' ) readonly @endif>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="number" step="0.01" min="0" max="100"
                                    wire:model.debounce.500ms="students.{{ $index }}.mcq_marks"
                                    class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-24 sm:text-sm border-gray-300 rounded-md">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="number" step="0.01" min="0" max="100"
                                    wire:model.debounce.500ms="students.{{ $index }}.practical_marks"
                                    class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-24 sm:text-sm border-gray-300 rounded-md">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">

                                {{ $this->getTotalMarks($student) }}

                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @php
                                $calculated = $this->calculateGradeGpa($student['written_marks'], $student['mcq_marks'],
                                $student['practical_marks']);
                                @endphp
                                {{ $calculated['grade'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $calculated['gpa'] }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>


            @elseif ($selectedSession && $selectedClass && $selectedGroup && $selectedSection && $selectedExamTerm &&
            $selectedSubject)
            <p class="text-gray-600 mt-4">No students found for the selected criteria.</p>
            @else
            <p class="text-gray-600 mt-4">Please select all criteria to load students.</p>
            @endif
        </div>


        {{-- end::Index View --}}

    </div>
    {{-- end::Page Section --}}

</div>
{{-- end::Main Page Wrapper --}}