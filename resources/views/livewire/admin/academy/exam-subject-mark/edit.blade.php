<div>

   @php
    $disabled = $errors->any()
    || empty($this->val->session)
    || empty($this->val->term)
    || empty($this->val->class)
    || empty($this->val->subject)
    || empty($this->val->subjectmark)
    || empty($this->val->subjectpassmark)
    || empty($this->val->objectivemark)
    || empty($this->val->objectivepassmark)
    || empty($this->val->totalmark)
    ? true : false;
    @endphp

    {{-- begin::Add User Button --}}

            <button wire:click="openModalToUpdate" wire:loading.attr='disabled' type="button"
                            class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-l-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">

            <i class="fa-solid fa-pen-to-square"></i>
            </button>

    {{-- end::Add User Button --}}




    <x-jet-dialog-modal wire:model='openModal'>

        <x-slot name='title'>
            {{ __('Exam Subject Mark Edit') }}
        </x-slot>

        <x-slot name='content'>
            <div class="w-full mx-auto space-y-4 mt-5 p-4">


                <form wire:submit.prevent='update' class="space-y-4">

                    {{-- begin::Main Flex Wrapper --}}
                    <div class="flex flex-col">

                        {{-- begin::Group Drop Down 1 --}}
                        <div class="md:flex">

                            {{-- begin::Academic Session Name --}}
                            <div class="md:w-1/4 md:pr-1 mb-3">

                                <x-jet-label class="mb-1" for="val.session" value="{{ __('Academic Session/Year') }}" />
                                <select wire:model='val.session'
                                    class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-1 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                    <option value="">Select Year</option>
                                    @foreach ($academysession as $val)
                                    <option value="{{ $val->year }}">
                                        {{ $val->year }}
                                        @if ($val->year == now()->year)
                                            (Session Running)
                                        @endif
                                    </option>
                                    @endforeach
                                </select>
                                <x-jet-input-error for='val.year' />
                            </div>
                            {{-- end::Academic Session Name --}}

                            {{-- begin::Exam Term --}}
                            <div class="md:w-1/4 md:px-1 mb-3">

                                <x-jet-label class="mb-1" for="val.term" value="{{ __('Term Name') }}" />
                                <select wire:model='val.term'
                                    class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-1 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                    <option value="">Select Term</option>
                                    @foreach ($examterm as $val)
                                    <option value="{{ $val->id }}">{{ $val->examname }}</option>
                                    @endforeach
                                </select>
                                <x-jet-input-error for='val.term' />
                            </div>
                            {{-- end::Exam Term --}}

                            {{-- begin::Class --}}
                            <div class="md:w-1/4 md:px-1 mb-3">

                                <x-jet-label class="mb-1" for="val.class" value="{{ __('Class') }}" />
                                <select wire:model='val.class'
                                    class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-1 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                    <option value="">Select Class</option>
                                    @foreach ($academyclass as $val)
                                    <option value="{{ $val->classname }}">{{ $val->classname }}</option>
                                    @endforeach
                                </select>
                                <x-jet-input-error for='val.class' />
                            </div>
                            {{-- end::Class --}}

                            {{-- begin::Subject--}}
                            <div class="md:w-1/4 md:pl-1 mb-3">

                                <x-jet-label class="mb-1" for="val.subject" value="{{ __('Subject Name') }}" />
                                <select wire:model='val.subject'
                                    class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-1 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                    <option value="">Select Subject</option>
                                    @if (!is_null($subjectres))
                                    @foreach ($subjectres as $val)
                                    <option value="{{ $val->id }}">{{ $val->subjectname }} - {{ $val->subjectcode }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <x-jet-input-error for='val.subject' />
                                {{-- {{ $subject }} --}}
                            </div>
                            {{-- end::Subject --}}

                        </div>
                        {{-- end::Group Drop Down 1 --}}

                        {{-- begin::Group Drop Down 2 --}}
                        <div class="md:flex">

                            {{-- begin::Subjective Mark --}}
                            <div class="md:w-1/4 md:pr-1 mb-3">

                                <x-jet-label class="mb-1 text-xs" for="val.subjectmark" value="{{ __('Subjective Mark') }}" />
                                <x-jet-input wire:model='val.subjectmark' class="form-control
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
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="number"  autofocus />
                                <x-jet-input-error for='val.subjectmark' />

                            </div>
                            {{-- end::Subjective Mark --}}

                            {{-- begin::Subjective Passing Mark --}}
                            <div class="md:w-1/4 md:px-1 mb-3">

                                <x-jet-label class="mb-1 text-xs" for="val.subjectpassmark" value="{{ __('Subjective Passing Mark') }}" />
                                <x-jet-input wire:model='val.subjectpassmark' placeholder="" class="form-control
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
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="number" autofocus />
                                <x-jet-input-error for='val.subjectpassmark' />

                            </div>
                            {{-- end::Subjective Passing Mark --}}

                            {{-- begin::Objective Mark --}}
                            <div class="md:w-1/4 md:px-1 mb-3">

                                <x-jet-label class="mb-1 text-xs" for="val.objectivemark" value="{{ __('Objective Mark') }}" />
                                <x-jet-input wire:model='val.objectivemark' placeholder="" class="form-control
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
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="number" autofocus />
                                <x-jet-input-error for='val.objectivemark' />

                            </div>
                            {{-- end::Objective Mark --}}

                            {{-- begin::Objective Passing Mark --}}
                            <div class="md:w-1/4 md:pl-1 mb-3">

                                <x-jet-label class="mb-1 text-xs" for="val.objectivepassmark" value="{{ __('Objective Pass Mark') }}" />
                                <x-jet-input wire:model='val.objectivepassmark' placeholder="" class="form-control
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
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="number" autofocus />
                                <x-jet-input-error for='val.objectivepassmark' />

                            </div>
                            {{-- end::Objective Passing Mark --}}





                        </div>
                        {{-- end::Group Drop Down 2 --}}

                        {{-- begin::Group Drop Down 3 --}}
                        <div class="md:flex">

                            {{-- begin::Practical Mark --}}
                            <div class="md:w-1/4 md:pr-1 mb-3">

                                <x-jet-label class="mb-1 text-xs" for="val.practicalmark" value="{{ __('Practical Mark') }}" />
                                <x-jet-input wire:model='val.practicalmark' class="form-control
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
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="number"  autofocus />
                                <x-jet-input-error for='val.practicalmark' />

                            </div>
                            {{-- end::Practical Mark --}}

                            {{-- begin::Practical Passing Mark --}}
                            <div class="md:w-1/4 md:px-1 mb-3">

                                <x-jet-label class="mb-1 text-xs" for="val.practicalpassmark" value="{{ __('Practical Passing Mark') }}" />
                                <x-jet-input wire:model='val.practicalpassmark' placeholder="" class="form-control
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
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="number" autofocus />
                                <x-jet-input-error for='val.practicalpassmark' />

                            </div>
                            {{-- end::Practical Passing Mark --}}

                            {{-- begin::Assesment Mark --}}
                            <div class="md:w-1/4 md:px-1 mb-3">

                                <x-jet-label class="mb-1 text-xs" for="val.assesmentmark" value="{{ __('Assesment Mark') }}" />
                                <x-jet-input wire:model='val.assesmentmark' placeholder="" class="form-control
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
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="number" autofocus />
                                <x-jet-input-error for='val.assesmentmark' />

                            </div>
                            {{-- end::Assesment Mark --}}

                            {{-- begin::Assesment Passing Mark --}}
                            <div class="md:w-1/4 md:pl-1 mb-3">

                                <x-jet-label class="mb-1 text-xs" for="val.assesmentpassmark" value="{{ __('Assesment Pass Mark') }}" />
                                <x-jet-input wire:model='val.assesmentpassmark' placeholder="" class="form-control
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
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="number" autofocus />
                                <x-jet-input-error for='val.assesmentpassmark' />

                            </div>
                            {{-- end::Assesment Passing Mark --}}





                        </div>
                        {{-- end::Group Drop Down 3 --}}


                        {{-- begin::Group Drop Down 4 --}}
                        <div class="md:flex">


                            {{-- begin::Total Mark --}}
                            <div class="md:w-full mb-3">

                                <x-jet-label class="mb-1" for="val.totalmark" value="{{ __('Subject Total Mark') }}" />
                                <x-jet-input wire:model='val.totalmark' placeholder="" class="form-control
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
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="number" autofocus />
                                <x-jet-input-error for='val.totalmark' />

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

