<div>

    @php
    $disabled = $errors->any()
   //  || empty($this->val->session)
   //  || empty($this->val->term)
   //  || empty($this->val->class)
   //  || empty($this->val->subject)
   //  || empty($this->val->subjectmark)
   //  || empty($this->val->subjectpassmark)
   //  || empty($this->val->objectivemark)
   //  || empty($this->val->objectivepassmark)
   //  || empty($this->val->totalmark)
    ? true : false;
    @endphp

     {{-- begin::Add User Button --}}
    <button wire:click="openModalToUpdate" wire:loading.attr='disabled' type="button"
                    class="inline-flex items-center py-1 px-2 text-sm font-medium text-gray-900 bg-transparent rounded-md border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
        <i class="fa-solid fa-pen-to-square"></i>
    </button>
     {{-- end::Add User Button --}}


     <x-jet-dialog-modal wire:model='openModal'>

        <x-slot name='title'>
           <span><b class="text-red-500">*Caution!</b><b class="text-green-500"> Update,</b> Be Carefully.</span>
        </x-slot>

        <x-slot name='content'>
            <div class="w-full mx-auto space-y-4 mt-5 p-4">


                <form wire:submit.prevent='update' class="space-y-2">

                   <input hidden wire:model='aid' />


                    {{-- begin::Main Flex Wrapper --}}
                    <div class="flex flex-col">


                        {{-- begin::Group Drop Down 2 --}}
                        <div class="md:flex">

                            {{-- begin::Subjective Mark --}}
                            <div class="md:w-1/4 md:pr-1 mb-3">

                                <x-jet-label class="mb-1 text-xs" for="subjective" value="{{ __('Subjective/PI Mark') }}" />
                                <x-jet-input wire:model='subjective' class="form-control
                                block
                                w-full
                                px-2
                                py-1
                                text-sm
                                font-normal
                                text-gray-700
                                bg-white bg-clip-padding
                                border border-solid border-gray-300
                                rounded-
                                transition
                                ease-in-out
                                m-0
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text"  autofocus />
                                <x-jet-input-error for='subjective' />

                            </div>
                            {{-- end::Subjective Mark --}}

                            {{-- begin::Subjective Passing Mark --}}
                            <div class="md:w-1/4 md:px-1 mb-3">

                                <x-jet-label class="mb-1 text-xs" for="multiple" value="{{ __('Multiple/PI Mark') }}" />
                                <x-jet-input wire:model='multiple' placeholder="" class="form-control
                                block
                                w-full
                                px-2
                                py-1
                                text-sm
                                font-normal
                                text-gray-700
                                bg-white bg-clip-padding
                                border border-solid border-gray-300
                                rounded-
                                transition
                                ease-in-out
                                m-0
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" autofocus />
                                <x-jet-input-error for='multiple' />

                            </div>
                            {{-- end::Subjective Passing Mark --}}

                            {{-- begin::Objective Mark --}}
                            <div class="md:w-1/4 md:px-1 mb-3">

                                <x-jet-label class="mb-1 text-xs" for="practical" value="{{ __('Practical Mark') }}" />
                                <x-jet-input wire:model='practical' placeholder="" class="form-control
                                block
                                w-full
                                px-2
                                py-1
                                text-sm
                                font-normal
                                text-gray-700
                                bg-white bg-clip-padding
                                border border-solid border-gray-300
                                rounded-
                                transition
                                ease-in-out
                                m-0
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" autofocus />
                                <x-jet-input-error for='practical' />

                            </div>
                            {{-- end::Objective Mark --}}

                            {{-- begin::Objective Passing Mark --}}
                            <div class="md:w-1/4 md:pl-1 mb-3">

                                <x-jet-label class="mb-1 text-xs" for="assessment" value="{{ __('Assessment Mark') }}" />
                                <x-jet-input wire:model='assessment' placeholder="" class="form-control
                                block
                                w-full
                                px-2
                                py-1
                                text-sm
                                font-normal
                                text-gray-700
                                bg-white bg-clip-padding
                                border border-solid border-gray-300
                                rounded-
                                transition
                                ease-in-out
                                m-0
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" autofocus />
                                <x-jet-input-error for='assessment' />

                            </div>
                            {{-- end::Objective Passing Mark --}}





                        </div>
                        {{-- end::Group Drop Down 2 --}}

                        {{-- begin::Group Drop Down 3 --}}
                        <div class="md:flex">

                            {{-- begin::Practical Mark --}}
                            <div class="md:w-1/2 md:mr-1 mb-3">

                                <x-jet-label class="mb-1 text-xs" for="totalmark" value="{{ __('Total Mark') }}" />
                                <x-jet-input wire:model='totalmark' class="form-control
                                block
                                w-full
                                px-2
                                py-1
                                text-sm
                                font-normal
                                text-gray-700
                                bg-white bg-clip-padding
                                border border-solid border-gray-300
                                rounded-
                                transition
                                ease-in-out
                                m-0
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text"  autofocus />
                                <x-jet-input-error for='totalmark' />

                            </div>
                            {{-- end::Practical Mark --}}

                            {{-- begin::Practical Mark --}}
                            <div class="md:w-1/2 md:mr-1 mb-3">


                                <x-jet-label class="mb-1" for="examstatus" value="{{ __('Exam Attendance') }}" />
                                <ul class="items-center w-full text-sm font-medium text-gray-900 bg-white rounded opacity-100 border border-gray-200 sm:flex dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    <li class="w-full border-gray-200 sm:border-b-0 sm:border-r dark:border-gray-600">
                                        <div class="flex items-center pl-3">
                                            <input wire:model='examstatus' id="examstatus-yes" type="radio" value="1" name="examstatus" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                            <label for="examstatus-yes" class="py-1 w-full text-sm font-medium pl-2 text-gray-900 dark:text-gray-300">Yes </label>
                                        </div>
                                    </li>

                                    <li class="w-full dark:border-gray-600">
                                        <div class="flex items-center pl-3">
                                            <input wire:model='examstatus' id="examstatus-no" type="radio" value="0" name="examstatus" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                            <label for="examstatus-no" class="py-1 pl-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">No</label>
                                        </div>
                                    </li>
                                </ul>
                                <x-jet-input-error for='examstatus' />



                            </div>
                            {{-- end::Practical Mark --}}

                        </div>
                        {{-- end::Group Drop Down 3 --}}


                        {{-- begin::Group Drop Down 4 --}}
                        <div class="md:flex">


                            {{-- begin::Total Mark --}}
                            <div class="md:w-1/2 md:mr-1 mb-3">

                                <x-jet-label class="mb-1" for="grade" value="{{ __('Grade') }}" />

                                <x-jet-input disabled wire:model='grade' placeholder="" class="form-control
                                block
                                w-full
                                px-2
                                py-1
                                text-sm
                                font-normal
                                text-gray-700
                                bg-white bg-clip-padding
                                border border-solid border-gray-300
                                rounded-
                                transition
                                ease-in-out
                                m-0
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" autofocus />
                                <x-jet-input-error for='grade' />

                            </div>
                            {{-- end::Total Mark --}}


                            {{-- begin::Total Mark --}}
                            <div class="md:w-1/2 md:ml-1 mb-3">

                                <x-jet-label class="mb-1" for="gpa" value="{{ __('GPA') }}" />
                                <x-jet-input disabled wire:model='gpa' placeholder="" class="form-control
                                block
                                w-full
                                px-2
                                py-1
                                text-sm
                                font-normal
                                text-gray-700
                                bg-white bg-clip-padding
                                border border-solid border-gray-300
                                rounded-
                                transition
                                ease-in-out
                                m-0
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" autofocus />
                                <x-jet-input-error for='gpa' />

                            </div>
                            {{-- end::Total Mark --}}



                        </div>

                        {{-- end::Group Drop Down 4 --}}



                    </div>
                    {{-- begin::Main Flex Wrapper --}}


                    {{-- Submit Button --}}
                    <x-buttons.primary wire:target='update' wire:loading.attr='disabled' type='submit' :disabled='$disabled'>
                        {{ __('Confirm') }}
                    </x-buttons.primary>


                </form>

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

