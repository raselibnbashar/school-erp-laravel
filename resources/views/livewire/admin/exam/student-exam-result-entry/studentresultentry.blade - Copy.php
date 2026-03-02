{{-- begin::Page Title --}}
@section('pagetitle', 'Marks Entry')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('student-result-entry-active', '#4f46e5')
{{-- end::Page Select Color --}}



{{-- begin::Main Page Wrapper --}}
<div style="width: 90%">


    {{-- begin::Page Section --}}
    <div class="w-full">

        {{-- begin::Title --}}
        <div class="flex justify-center mb-1">
            <span class="text-xl antialiased font-consola">
                Marks Entry
            </span>
        </div>
        {{-- end::Title --}}



        {{-- begin::Index View --}}


        <div>
            <h2 class="text-2xl font-bold mb-4">Subject-wise Mark Entry</h2>

            @if (session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div>
                    <label for="session" class="block text-sm font-medium text-gray-700">Session</label>
                    <select wire:model.live="selectedSession" id="session"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Select Session</option>
                        @foreach($sessions as $session)
                        <option value="{{ $session }}">{{ $session }}</option>
                        @endforeach
                    </select>
                    @error('selectedSession') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="class" class="block text-sm font-medium text-gray-700">Class</label>
                    <select wire:model.live="selectedClass" id="class"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Select Class</option>
                        @foreach($classes as $class)
                        <option value="{{ $class }}">{{ $class }}</option>
                        @endforeach
                    </select>
                    @error('selectedClass') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="group" class="block text-sm font-medium text-gray-700">Group</label>
                    <select wire:model.live="selectedGroup" id="group"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Select Group</option>
                        @foreach($groups as $group)
                        <option value="{{ $group->id }}">{{ $group->groupname }}</option>
                        @endforeach
                    </select>
                    @error('selectedGroup') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="section" class="block text-sm font-medium text-gray-700">Section</label>
                    <select wire:model.live="selectedSection" id="section"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Select Section</option>
                        @foreach($sections as $section)
                        <option value="{{ $section->id }}">{{ $section->sectionnameeng }}</option>
                        @endforeach
                    </select>
                    @error('selectedSection') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>


                <div>
                    <label for="examTerm" class="block text-sm font-medium text-gray-700">Exam Term</label>
                    <select wire:model.live="selectedExamTerm" id="examTerm"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Select Exam Term</option>
                        @foreach($examTerms as $term)
                        <option value="{{ $term->id }}">{{ $term->examname }}</option>
                        @endforeach
                    </select>
                    @error('selectedExamTerm') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="subject" class="block text-sm font-medium text-gray-700">Subject</label>
                    <select wire:model.live="selectedSubject" id="subject"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="">Select Subject</option>
                        @foreach($academicSubjects as $subject)
                        <option value="{{ $subject->id }}">{{ $subject->subjectname }} ({{ $subject->subjectcode }})
                        </option>
                        @endforeach
                    </select>
                    @error('selectedSubject') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>

            @if (count($students) > 0)
            <div class="overflow-x-auto">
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
                            <td class="px-6 py-4 whitespace-nowrap">
                                <input type="number" step="0.01" min="0" max="100"
                                    wire:model.debounce.500ms="students.{{ $index }}.written_marks"
                                    class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-24 sm:text-sm border-gray-300 rounded-md">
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

            <div class="mt-6">
                <button wire:click="saveMarks"
                    class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Save Marks
                </button>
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