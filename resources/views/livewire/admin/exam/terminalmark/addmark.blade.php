{{-- Page Title --}}
@section('pagetitle', 'Terminalwise Student Mark Entry')
@push('result-calculate-active', '#4f46e5')

<div class="max-w-6xl mx-auto p-6">

    {{-- begin::Title --}}
    <div class="flex justify-center mb-1 mt-1">
        <span class="text-xl antialiased font-consola">
            Terminalwise Students Mark Entry
        </span>
    </div>
    {{-- end::Title --}}

    {{-- Session Message --}}
    @if (session()->has('message'))
    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
        <span class="font-bold">Success!</span> {{ session('message') }}
    </div>
    @endif

    {{-- Search Bar --}}
    <div class="flex flex-wrap gap-3 mb-6 p-3 bg-gray-50 rounded-lg shadow-sm">

        {{-- Session --}}
        <div class="flex-1 min-w-[180px]">
            <select wire:model.live="selectedSession"
                class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                <option value="">Select Session</option>
                @foreach($sessions as $session)
                <option value="{{ $session->year }}">{{ $session->year }}</option>
                @endforeach
            </select>
            @error('selectedSession') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        {{-- Class --}}
        <div class="flex-1 min-w-[180px]">
            <select wire:model.live="selectedClass"
                class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                <option value="">Select Class</option>
                @foreach($classes as $class)
                <option value="{{ $class->classname }}">{{ $class->classname }}</option>
                @endforeach
            </select>
            @error('selectedClass') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        {{-- Section --}}
        <div class="flex-1 min-w-[180px]">
            <select wire:model.live="selectedSection"
                class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                <option value="">Select Section</option>
                @foreach($sections as $section)
                <option value="{{ $section->id }}">{{ $section->sectionnameeng }}</option>
                @endforeach
            </select>
            @error('selectedSection') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        {{-- Group --}}
        <div class="flex-1 min-w-[180px]">
            <select wire:model.live="selectedGroup"
                class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                <option value="">Select Group</option>
                @foreach($groups as $group)
                <option value="{{ $group->id }}">{{ $group->groupname }}</option>
                @endforeach
            </select>
            @error('selectedGroup') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        {{-- Exam Term --}}
        <div class="flex-1 min-w-[180px]">
            <select wire:model.live="selectedExamTerm"
                class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                <option value="">Select Exam Term</option>
                @foreach($examTerms as $term)
                <option value="{{ $term->id }}">{{ $term->examname }}</option>
                @endforeach
            </select>
            @error('selectedExamTerm') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
    </div>

    {{-- Table Section --}}
    @if (count($students) > 0)
    {{-- Save Marks Button --}}
    <div class="w-full my-4">
        <button wire:click="saveMarks" wire:loading.attr="disabled" wire:target="saveMarks"
            class="bg-gradient-to-r from-indigo-600 to-purple-600 w-full text-white py-3 rounded-md font-bold text-md shadow-md hover:shadow-lg transition-all duration-200">
            <span wire:loading.remove wire:target="saveMarks">
                <i class="fas fa-save mr-2"></i> Save Marks
            </span>
            <span wire:loading wire:target="saveMarks">
                <i class="fas fa-spinner fa-spin mr-2"></i> Saving...
            </span>
        </button>
    </div>

    {{-- Students Table --}}
    <div class="bg-white rounded-xl shadow overflow-hidden mb-4">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SN
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Student Info</th>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Present</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Absent</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Academic Days</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Obtained Marks</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">GPA
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($students as $index => $student)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm text-gray-900 font-medium">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-sm">
                            <div class="flex items-center space-x-3">
                                @if($student['studentimage'])
                                <img src="{{ asset('storage/' . $student['studentimage']) }}"
                                    alt="{{ $student['nameen'] }}"
                                    class="w-10 h-10 rounded-full object-cover border border-gray-300">
                                @else
                                <div
                                    class="w-10 h-10 rounded-full bg-gray-200 border-2 border-gray-300 flex items-center justify-center">
                                    <span class="text-xs text-gray-500">👤</span>
                                </div>
                                @endif

                                <div class="min-w-0 flex-1">
                                    <div class="font-medium text-gray-900 truncate">
                                        {{ $student['nameen'] ?? 'N/A' }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        ID: {{ $student['student_id'] ?? 'N/A' }}
                                        @if($student['roll'])
                                        | Roll: {{ $student['roll'] }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <input type="number" step="0.01" min="0"
                                wire:model.debounce.500ms="students.{{ $index }}.present"
                                class="block w-16 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm text-center">
                        </td>
                        <td class="px-6 py-4">
                            {{ $students[$index]['absent'] }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $students[$index]['academic_days'] }}
                        </td>
                        <td class="px-6 py-4">
                            <input type="number" step="0.01" min="0"
                                wire:model.debounce.500ms="students.{{ $index }}.total_obtained_marks"
                                class="block w-20 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm text-center">
                        </td>
                        <td class="px-6 py-4">
                            {{ $students[$index]['gpa'] }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $students[$index]['grade'] }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if($student['is_passed'])
                            <span
                                class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Passed
                            </span>
                            @else
                            <span
                                class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                Failed
                            </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Bottom Save Button --}}
    <div class="w-full my-4">
        <button wire:click="saveMarks" wire:loading.attr="disabled" wire:target="saveMarks"
            class="bg-gradient-to-r from-indigo-600 to-purple-600 w-full text-white py-3 rounded-md font-bold text-md shadow-md hover:shadow-lg transition-all duration-200">
            <span wire:loading.remove wire:target="saveMarks">
                <i class="fas fa-save mr-2"></i> Save Marks
            </span>
            <span wire:loading wire:target="saveMarks">
                <i class="fas fa-spinner fa-spin mr-2"></i> Saving...
            </span>
        </button>
    </div>

    @elseif ($selectedSession && $selectedClass && $selectedGroup && $selectedSection && $selectedExamTerm)
    <div class="text-center text-gray-500 py-10">
        <p class="text-lg">📋 No students found for the selected criteria.</p>
    </div>
    @else
    <div class="text-center text-gray-500 py-10">
        <p class="text-lg">Please select all criteria to load students.</p>
    </div>
    @endif
</div>