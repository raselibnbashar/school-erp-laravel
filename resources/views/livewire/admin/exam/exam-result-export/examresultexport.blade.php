{{-- begin::Page Title --}}
@section('pagetitle', 'Classwise Result Export')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('classwise-result-export-active', '#4f46e5')
{{-- end::Page Select Color --}}



{{-- begin::Main Page Wrapper --}}
<div style="width: 60%">


    {{-- begin::Page Section --}}
    <div class="w-full">

        {{-- begin::Title --}}
        <div class="flex justify-center mb-1">
            <span class="text-xl antialiased font-consola">
                Classwise Students Academic Transcript & Merit List Export
            </span>
        </div>
        {{-- end::Title --}}



        {{-- begin::Index View --}}
        <div>
            {{-- begin::View --}}
            <div class="overflow-x-auto relative shadow-md bg-white rounded-lg mt-5">

                {{-- begin::Search Bar --}}
                <div class="flex w-full p-2 space-x-2">

                    {{-- Session --}}
                    <div class="relative w-1/4">
                        <select wire:model.live="selectedSession" id="session"
                            class="relative w-full px-2 py-2 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                            <option value="">Select Session</option>
                            @foreach($sessions as $session)
                            <option value="{{ $session->year }}">{{ $session->year }}</option>
                            @endforeach
                        </select>
                        @error('selectedSession') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    {{-- class --}}
                    <div class="relative w-1/5">
                        <select wire:model.live="selectedClass" id="class"
                            class="relative w-full px-2 py-2 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                            <option value="{{ $class->classname }}">{{ $class->classname }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Section --}}
                    <div class="relative w-1/5">
                        <select wire:model.live="selectedSection" id="section"
                            class="relative w-full px-2 py-2 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                            <option value="">Select Section</option>
                            @foreach($sections as $section)
                            <option value="{{ $section->id }}">{{ $section->sectionnameeng }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Group --}}
                    <div class="relative w-1/5">
                        <select wire:model.live="selectedGroup" id="group"
                            class="relative w-full px-2 py-2 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                            <option value="">Select Group</option>
                            @foreach($groups as $group)
                            <option value="{{ $group->id }}">{{ $group->groupname }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Exam Term --}}
                    <div class="relative w-1/5">
                        <select wire:model.live="selectedExamTerm" id="examTerm"
                            class="relative w-full px-2 py-2 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                            <option value="">Select Term</option>
                            @foreach($examTerms as $term)
                            <option value="{{ $term->id }}">{{ $term->examname }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                {{-- end::Search Bar --}}

            </div>
            {{-- end::View --}}





            {{-- begin::Download Report --}}

            @if ($selectedSession && $selectedClass && $selectedGroup && $selectedSection && $selectedExamTerm)
            <div class="overflow-x-auto relative shadow-md bg-white rounded-lg mt-5 animate__bounceIn">
                <p class="border-b p-2">Report Download</p>
                <div class="text-center my-8">
                    <button wire:click="downloadClassMarkSheets" wire:loading.attr="disabled"
                        class="mr-2 text-gray-900 hover:text-white border border-gray-800 hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-xl px-5 py-2.5 text-center mr-2 mb-2 dark:border-gray-600 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-800">
                        <i class="fa-solid fa-spinner fa-spin" wire:loading wire:target="downloadClassMarkSheets"></i>
                        <i class="fa-solid fa-file-pdf" wire:loading.remove wire:target="downloadClassMarkSheets"></i>
                        Transcript
                    </button>



                    <button wire:click="downloadClassTabulationSheets" href="#" target="_blank"
                        class="ml-2 cursor-pointer text-gray-900 hover:text-white border border-gray-800 hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-xl px-5 py-2.5 text-center mr-2 mb-2 dark:border-gray-600 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-800">
                        <i class="fa-solid fa-file-pdf"></i>
                        Tabulation Sheet
                    </button>
                </div>
            </div>
            @endif
            {{-- end::Download Report --}}

            <script>
                document.addEventListener('livewire:load', function() {
                    window.livewire.on('open-pdf', data => {
                        if (data.url) {
                            window.open(data.url, '_blank');
                        }
                    });
                });
            </script>
        </div>
        {{-- end::Index View --}}

    </div>
    {{-- end::Page Section --}}

</div>
{{-- end::Main Page Wrapper --}}