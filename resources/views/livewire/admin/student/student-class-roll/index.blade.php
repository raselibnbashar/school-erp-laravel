<div>

  

@php
$disabled = $errors->any() || empty($this->selectedSubjects) || empty($this->selectedTerms) ? true : false;
@endphp

    {{-- begin::Add User Button --}}

            <button wire:click="openModalToUpdate" wire:loading.attr='disabled' type="button"
                            class="inline-flex items-center py-1 px-2 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">

                            <i class="fa-solid fa-pen-to-square"></i>
            </button>

    {{-- end::Add User Button --}}




    <x-jet-dialog-modal wire:model='openModal'>

        <x-slot name='title'>
            <span><b class="text-red-500">*Caution!</b><b class="text-green-500"> Save,</b> Be Carefully.</span>
        </x-slot>

        <x-slot name='content'>
            <div class="w-full mx-auto space-y-4 mt-5 p-4">


               

                <div>
                    <form wire:submit.prevent='subsave' class="space-y-4">
                        <!-- ... other hidden inputs ... -->
                        <input wire:model="sid" hidden />
                        <input wire:model="session" hidden />
                        <input wire:model="class" hidden />
                        <input wire:model="classroll" hidden />
                        <input wire:model="group" hidden />
                        <input wire:model="section" hidden />
                        <input wire:model="shift" hidden />
                
                        

                        <div class="flex flex-col">
                            <!-- Select All Subjects -->
                            <div class="mb-3">
                                <x-jet-label class="mb-1" for="select-all-subjects" value="{{ __('Select All Subjects') }}" />
                                <input id="select-all-subjects" wire:model="selectAllSubjects" wire:click="toggleSelectAllSubjects" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                            </div>
                
                            <!-- Subject List -->
                            <div class="md:flex">
                                <div class="md:w-1/2 pr-1 mb-3">
                                    <ul class="w-full text-sm font-medium text-gray-900 bg-white rounded-lg border border-gray-200 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                        @if (is_array($sub) || is_object($sub))
                                            @foreach ($sub as $key => $classlist)
                                                <li class="w-full rounded-t-lg border-b border-gray-200 dark:border-gray-600">
                                                    <div class="flex items-center pl-3">
                                                        <input id="subject_{{ $classlist->id }}" wire:model='selectedSubjects' value="{{ $classlist->id }}" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                                        <label for="subject_{{ $classlist->id }}" class="py-1 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">{{ $classlist->subjectname }}</label>
                                                    </div>
                                                </li>
                                            @endforeach
                                        @endif
                                    </ul>
                                    <x-jet-input-error for='selectedSubjects' />
                                </div>
                
                                <!-- Exam Term List -->
                                <div class="md:w-1/2 pl-1 mb-3">
                                    <x-jet-label class="mb-1" for="term" value="{{ __('Exam Term') }}" />
                                    <ul class="w-full text-sm font-medium text-gray-900 bg-white rounded-lg border border-gray-200 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                        @if (is_array($examTerm) || is_object($examTerm))
                                            @foreach ($examTerm as $key => $val)
                                                <li class="w-full rounded-t-lg border-b border-gray-200 dark:border-gray-600">
                                                    <div class="flex items-center pl-3">
                                                        <input id="{{ $val->examname }}" wire:model="selectedTerms" value="{{ $val->examname }}" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                                        <label for="{{ $val->examname }}" class="py-1 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">{{ $val->examname }}</label>
                                                    </div>
                                                </li>
                                            @endforeach
                                        @endif
                                    </ul>
                                    <x-jet-input-error for='selectedTerms' />
                                </div>
                            </div>
                        </div>
                
                        <!-- Submit Button -->
                        <x-buttons.primary wire:target='subsave' wire:loading.attr='disabled' type='submit' :disabled='$disabled'>
                            {{ __('Confirm for Save') }}
                        </x-buttons.primary>
                    </form>
                </div>
                

            </div>
        </x-slot>

        <x-slot name='footer'>
            {{-- Cancel Button --}}
            <x-jet-secondary-button wire:click="$toggle('openModal')">
                {{ __('Nevermind') }}
            </x-jet-secondary-button>
        </x-slot>

    </x-jet-dialog-modal>



</div>

