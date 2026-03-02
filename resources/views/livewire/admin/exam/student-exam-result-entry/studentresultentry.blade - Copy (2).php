 {{-- begin::Page Title --}}
 @section('pagetitle', 'পরিক্ষার নম্বর এন্ট্রি')
 {{-- end::Page Title --}}

 {{-- begin::Page Select Color --}}
 @push('student-result-entry-active', '#4f46e5')
 {{-- end::Page Select Color --}}

 {{-- begin::Main Page Wrapper --}}
 <div class="w-full mx-auto p-4 md:p-6 lg:p-8">

     {{-- Page Title --}}
     <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
         <h1 class="text-2xl md:text-3xl font-bold text-gray-800">
             পরিক্ষা’র বিষয় ভিত্তক নম্বর এন্ট্রি করুন
         </h1>
         @if (session()->has('message'))
         <div class="mt-2 sm:mt-0 bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-md relative"
             role="alert">
             <span class="block sm:inline">{{ session('message') }}</span>
         </div>
         @endif
     </div>



     {{-- begin::Search Bar --}}
     <div class="flex gap-2 mb-1 p-2 bg-gray-50 rounded-md shadow-sm overflow-x-auto">


         {{-- Session --}}
         <div class="flex-grow">
             <select wire:model.live="selectedSession" id="session"
                 class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                 <option value="">Select Session</option>
                 @foreach($sessions as $session)
                 <option value="{{ $session }}">{{ $session }}</option>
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
                 <option value="{{ $class }}">{{ $class }}</option>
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

     {{-- Results Section --}}
     <div class="relative">
         {{-- Loading Overlay --}}
         <div wire:loading.flex class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center z-10">
             <div class="animate-spin rounded-full h-16 w-16 border-t-2 border-b-2 border-indigo-500"></div>
         </div>

         {{-- Table Card --}}
         <div class="bg-white rounded-lg shadow-md overflow-hidden">
             @if (count($students) > 0)
             <div class="w-full bg-gray-50 border-t">
                 <button wire:click="saveMarks" wire:loading.attr="disabled" wire:target="saveMarks"
                     class="w-full items-center justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50">
                     <svg wire:loading wire:target="saveMarks" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white"
                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                         <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                         </circle>
                         <path class="opacity-75" fill="currentColor"
                             d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                         </path>
                     </svg>
                     Save Marks
                 </button>
             </div>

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
                                 $calculated = $this->calculateGradeGpa($student['written_marks'],
                                 $student['mcq_marks'],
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
             <div class="text-center p-12">
                 <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                         d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                 </svg>
                 <h3 class="mt-2 text-sm font-medium text-gray-900">No Students Found</h3>
                 <p class="mt-1 text-sm text-gray-500">No students were found for the selected criteria.</p>
             </div>
             @else
             <div class="text-center p-12">
                 <svg class="mx-auto h-12 w-12 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                         d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h6a1 1 0 001-1v-6a1 1 0 00-1-1h-6z" />
                 </svg>
                 <h3 class="mt-2 text-sm font-medium text-gray-900">Select Filters to Begin</h3>
                 <p class="mt-1 text-sm text-gray-500">Please select all criteria to load the student list.</p>
             </div>
             @endif
         </div>
     </div>
 </div>
 {{-- end::Main Page Wrapper --}}