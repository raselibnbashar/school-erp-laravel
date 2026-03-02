{{-- Page Title --}}
@section('pagetitle', 'Academic Day Management')

{{-- Active Menu --}}
@push('academic-day-active', '#4f46e5')

<div class="max-w-6xl mx-auto p-6">

    {{-- begin::Title --}}
    <div class="flex justify-center mb-1 mt-1">
        <span class="text-xl antialiased font-consola">
            Academic Day Management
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

    {{-- Form for Academic Days --}}
    @if ($selectedSession && $selectedClass && $selectedExamTerm)
        <div class="mt-6 p-4 bg-white rounded-lg shadow-md">
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label for="academicDays" class="block text-sm font-medium text-gray-700">Academic Days</label>
                    <input wire:model.defer="academicDays" id="academicDays" type="number" min="0"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                        placeholder="Enter total academic days">
                    @error('academicDays')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="mt-4 flex justify-end">
                <button wire:click="save"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                    Save
                </button>
            </div>
        </div>
    @endif



</div>