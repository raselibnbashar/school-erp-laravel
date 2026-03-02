{{-- Page Title --}}
@section('pagetitle', 'Result Calculate')
@push('result-calculate-active', '#4f46e5')

<div class="max-w-6xl mx-auto p-6">

    @if (session()->has('error'))
    <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg" role="alert">
        <span class="font-bold">Error!</span> {{ session('error') }}
    </div>
    @endif

    {{-- Toast Container --}}
    <div id="toast-container"></div>

    {{-- Tab Navigation --}}
    <div class="flex justify-center mb-4">
        <div class="inline-flex rounded-md shadow-sm">
            <button wire:click="setTab('calculate')"
                class="py-2 px-6 text-sm font-medium rounded-l-lg border {{ $tab === 'calculate' ? 'bg-gray-900 text-white' : 'bg-transparent text-gray-900 hover:bg-gray-900 hover:text-white' }}">
                <i class="fas fa-calculator mr-2"></i>
                <span>Calculate Result</span>
            </button>
            <button wire:click="setTab('final')"
                class="py-2 px-6 text-sm font-medium rounded-r-lg border {{ $tab === 'final' ? 'bg-gray-900 text-white' : 'bg-transparent text-gray-900 hover:bg-gray-900 hover:text-white' }}">
                <i class="fas fa-award mr-2"></i>
                <span>Final Result</span>
            </button>
        </div>
    </div>

    {{-- Search Bar --}}
    <div class="flex flex-wrap gap-2 mb-6 p-3 bg-gray-50 rounded-lg shadow-sm">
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

    {{-- Calculate Tab --}}
    @if($tab === 'calculate')
    <div class="text-center">
        @if ($selectedExamTerm == 12)
        <button wire:click="finalresult" wire:loading.attr="disabled"
            class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-2 rounded-md font-bold text-md shadow-lg hover:shadow-xl transition-all duration-300 ease-in-out flex items-center justify-center mx-auto mt-4">
            <span wire:loading.remove>
                <i class="fas fa-cogs mr-2"></i>Calculate Final Result
            </span>
            <span wire:loading>
                <i class="fas fa-spinner fa-spin mr-2"></i>Processing... Please wait
            </span>
        </button>
        @elseif(!empty($selectedExamTerm))
        <button wire:click="calculate" wire:loading.attr="disabled"
            class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-2 rounded-md font-bold text-md shadow-lg hover:shadow-xl transition-all duration-300 ease-in-out flex items-center justify-center mx-auto mt-4">
            <span wire:loading.remove>
                <i class="fas fa-cogs mr-2"></i>Calculate Results
            </span>
            <span wire:loading>
                <i class="fas fa-spinner fa-spin mr-2"></i>Processing... Please wait
            </span>
        </button>
        @endif
    </div>
    @endif

    {{-- Final Result Tab --}}
    @if($tab === 'final')



    <div class="bg-white rounded-xl shadow overflow-hidden" wire:loading.class="opacity-50">

        <!-- HEADER WITH STATISTICS -->
        <div class="p-6 border-b bg-gradient-to-r from-indigo-50 to-purple-50">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <h3 class="text-xl font-bold text-indigo-900">Result Summary</h3>

                <a href="{{ route('terminal-mark-entry') }}"
                    class="font-medium text-blue-600 dark:text-blue-500 hover:underline">
                    Termwise Mark Entry
                    <i class="fa-solid fa-arrow-right"></i>
                </a>


                <!-- STATISTICS CARDS -->
                @if($resultSummaries->isNotEmpty())
                <div class="flex flex-wrap gap-4 mt-4 lg:mt-0">
                    <!-- Total Students -->
                    <div class="bg-white px-6 py-3 rounded-lg shadow-sm border border-gray-200 flex-1 min-w-[180px]">
                        <div class="text-2xl font-bold text-gray-900">{{ $totalStudents }}</div>
                        <div class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total </div>
                    </div>

                    <!-- Passed -->
                    <div
                        class="bg-green-50 px-6 py-3 rounded-lg shadow-sm border border-green-200 flex-1 min-w-[140px]">
                        <div class="text-2xl font-bold text-green-700">{{ $passedStudents }}</div>
                        <div class="text-xs font-medium text-green-700 uppercase tracking-wider">Passed</div>
                    </div>

                    <!-- Failed -->
                    <div class="bg-red-50 px-6 py-3 rounded-lg shadow-sm border border-red-200 flex-1 min-w-[140px]">
                        <div class="text-2xl font-bold text-red-700">{{ $failedStudents }}</div>
                        <div class="text-xs font-medium text-red-700 uppercase tracking-wider">Failed</div>
                    </div>

                    <!-- Pass Rate -->
                    <div class="bg-blue-50 px-6 py-3 rounded-lg shadow-sm border border-blue-200 flex-1 min-w-[140px]">
                        <div class="text-2xl font-bold text-blue-700">{{ $passPercentage }}%</div>
                        <div class="text-xs font-medium text-blue-700 uppercase tracking-wider">Pass Rate</div>
                    </div>

                    <!-- EXPORT BUTTON (ENHANCED) -->
                    <div class="text-white bg-green-700 hover:bg-green-800 cursor-pointer px-6 py-3 rounded-lg shadow-sm border border-green-800 flex-1 min-w-[140px]"
                        wire:click="exportPdf">
                        <div class="text-2xl font-bold text-white"><i class="fa-solid fa-cloud-arrow-down"></i>
                        </div>
                        <div class="text-xs font-medium text-white uppercase tracking-wider">Export</div>


                    </div>


                </div>
                @endif
            </div>
        </div>

        @if($resultSummaries->isNotEmpty())


        <!-- SUMMARY TABLE -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Merit
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Student Info</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Present</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Absent</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Leave
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total
                            Marks</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">GPA
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($resultSummaries as $summary)
                    <tr class="{{ !$summary->is_passed ? 'bg-red-50' : '' }}">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $summary->merit_position ?? 'N/A' }}
                        </td>

                        <!-- Student Info with Photo, Name, ID, Roll -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="flex items-center space-x-3">
                                @if($summary->student?->studentimage)
                                <img src="{{ asset('storage/' . $summary->student->studentimage) }}"
                                    alt="{{ $summary->student->nameen }}"
                                    class="w-10 h-10 rounded-full object-cover border border-gray-300">
                                @else
                                <div
                                    class="w-10 h-10 rounded-full bg-gray-200 border-2 border-gray-300 flex items-center justify-center">
                                    <span class="text-xs text-gray-500">👤</span>
                                </div>
                                @endif

                                <div class="min-w-0 flex-1">
                                    <div class="font-medium text-gray-900 truncate">
                                        {{ $summary->student->nameen ?? 'N/A' }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        ID: {{ $summary->student_id ?? 'N/A' }}
                                        @if($roll = $summary->student->subProfiles->first()?->roll)
                                        | Roll: {{ $roll }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Attendance -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-green-600 font-medium">
                            {{ $summary->present }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-red-600 font-medium">
                            {{ $summary->absent }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-amber-600 font-medium">
                            {{ $summary->leave }}
                        </td>

                        <!-- Marks -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-mono">
                            {{ $summary->total_obtained_marks }} / {{ $summary->total_full_marks }}
                        </td>

                        <!-- GPA & Grade -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                            {{ number_format($summary->gpa, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-semibold">
                            {{ $summary->grade }}
                        </td>

                        <!-- Status -->
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if($summary->is_passed)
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



        @else
        <div class="p-6 text-center">
            <div class="text-gray-500">
                <p class="text-lg">📊 No final results to display</p>
                <p class="mt-2">Please select filters and calculate results first</p>
            </div>
            @if(session()->has('message'))
            <p class="text-green-500 mt-4 font-medium">{{ session('message') }}</p>
            @endif
        </div>
        @endif
    </div>
    @endif
</div>