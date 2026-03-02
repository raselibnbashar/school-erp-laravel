<div>
    @php
    $disabled = $errors->any() || empty($this->year) || empty($this->class) || empty($this->group) || empty($this->section) || empty($this->term) || empty($this->subject) || empty($this->date) || empty($this->starttime) || empty($this->endtime) ? true : false;
    @endphp

    {{-- begin::Add User Button --}}
    <div class="">
        <div class="inline-flex rounded-md shadow-sm" role="group">

            <button wire:click="openModalPopUpBox" wire:loading.attr='disabled' type="button"
                class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                <i class="fa-solid fa-circle-plus mr-1"></i>
                Add Exam Details
            </button>

        </div>


        <div class="inline-flex">
            <x-alerts.message />
        </div>


    </div>
    {{-- end::Add User Button --}}

    <x-jet-dialog-modal wire:model='openModal'>

        <x-slot name='title'>
            {{ __('Add Exam Details') }}
        </x-slot>

        <x-slot name='content'>
            <div class="w-full mx-auto space-y-4 mt-5 p-4">


                <form wire:submit.prevent='store' class="space-y-4">

                    {{-- begin::Main Flex Wrapper --}}
                    <div class="flex flex-col">

                        {{-- begin::Group Drop Down 1 --}}
                        <div class="md:flex">

                            {{-- begin::Academic Session Name --}}
                            <div class="md:w-1/2 md:pr-1 mb-3">

                                <x-jet-label class="mb-1" for="year" value="{{ __('Academic Session/Year') }}" />
                                <select wire:model='year'
                                    class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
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
                                <x-jet-input-error for='year' />
                            </div>
                            {{-- end::Academic Session Name --}}

                            {{-- begin::Class --}}
                            <div class="md:w-1/2 md:pl-1 mb-3">

                                <x-jet-label class="mb-1" for="class" value="{{ __('Class') }}" />
                                <select wire:model='class'
                                    class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                    <option value="">Select Class</option>
                                    @foreach ($academyclass as $val)
                                    <option value="{{ $val->classname }}">{{ $val->classname }}</option>
                                    @endforeach
                                </select>
                                <x-jet-input-error for='class' />
                            </div>
                            {{-- end::Class --}}

                            {{-- begin::Group Name --}}
                            <div class="md:w-1/2 md:pl-2 mb-3">

                                <x-jet-label class="mb-1" for="group" value="{{ __('Group') }}" />
                                <select wire:model='group'
                                    class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                    <option value="">Select Group</option>
                                    @foreach ($academygroup as $val)
                                    <option value="{{ $val->id }}">{{ $val->groupname }}</option>
                                    @endforeach
                                </select>
                                <x-jet-input-error for='group' />
                            </div>
                            {{-- end::Group Name --}}

                        </div>
                        {{-- end::Group Drop Down 1 --}}

                        {{-- begin::Group Drop Down 2 --}}
                        <div class="md:flex">

                            {{-- begin::Section Name --}}
                            <div class="md:w-1/2 md:pr-1 mb-3">

                                <x-jet-label class="mb-1" for="section" value="{{ __('Section Name') }}" />
                                <select wire:model='section'
                                    class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                    <option value="">Select Section</option>
                                    @foreach ($academysection as $val)
                                    <option value="{{ $val->id }}">
                                        {{ $val->sectionnameeng }}
                                    </option>
                                    @endforeach
                                </select>
                                <x-jet-input-error for='section' />
                            </div>
                            {{-- end::section Name --}}

                            {{-- begin::Exam Term --}}
                            <div class="md:w-1/2 md:pl-1 mb-3">

                                <x-jet-label class="mb-1" for="term" value="{{ __('Term Name') }}" />
                                <select wire:model='term'
                                    class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                    <option value="">Select Class</option>
                                    @foreach ($examterm as $val)
                                    <option value="{{ $val->examname }}">{{ $val->examname }}</option>
                                    @endforeach
                                </select>
                                <x-jet-input-error for='term' />
                            </div>
                            {{-- end::Exam Term --}}

                            {{-- begin::Subject--}}
                            <div class="md:w-1/2 md:pl-2 mb-3">

                                <x-jet-label class="mb-1" for="subject" value="{{ __('Subject Name') }}" />
                                <select wire:model='subject'
                                    class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                    <option value="">Select Subject</option>
                                    @if (!is_null($subjectres))
                                    @foreach ($subjectres as $val)
                                    <option value="{{ $val->id }}">{{ $val->subjectname }} - {{ $val->subjectcode }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <x-jet-input-error for='subject' />
                                {{-- {{ $subject }} --}}
                            </div>
                            {{-- end::Subject --}}

                        </div>
                        {{-- end::Group Drop Down 2 --}}

                        {{-- begin::Group Drop Down 3 --}}
                        <div class="md:flex">

                            {{-- begin::Exam Date --}}
                            <div class="w-full mb-3 relative">

                                <x-jet-label class="mb-1" for="date" value="{{ __('Exam Date') }}" />
                                <x-jet-input wire:model='date' placeholder="y-m-d" class="form-control
                                block
                                w-full
                                px-3
                                py-1.5
                                text-base
                                font-normal
                                text-gray-700
                                bg-white bg-clip-padding
                                border border-solid border-gray-300
                                rounded
                                transition
                                ease-in-out
                                m-0
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" autofocus />
                                <x-jet-input-error for='date' />

                            </div>
                            {{-- end::Exam Date --}}

                        </div>
                        {{-- end::Group Drop Down 3 --}}

                        {{-- begin::Group Drop Down 4 --}}
                        <div class="md:flex">

                            {{-- begin::Exam Start Time --}}
                            <div class="md:w-1/2 md:pr-1 mb-3">

                                <x-jet-label class="mb-1" for="starttime" value="{{ __('Exam Start Time') }}" />
                                <x-jet-input wire:model='starttime' placeholder="Example: 10:00 AM" class="form-control
                                block
                                w-full
                                px-3
                                py-1.5
                                text-base
                                font-normal
                                text-gray-700
                                bg-white bg-clip-padding
                                border border-solid border-gray-300
                                rounded
                                transition
                                ease-in-out
                                m-0
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none w-full" type="text" autofocus />
                                <x-jet-input-error for='starttime' />

                            </div>
                            {{-- end::Exam Start Time --}}

                            {{-- begin::Exam End Time --}}
                            <div class="md:w-1/2 md:pl-1 mb-3">

                                <x-jet-label class="mb-1" for="endtime" value="{{ __('Exam End Time') }}" />
                                <x-jet-input wire:model='endtime' placeholder="Example: 01:00 PM" class="form-control
                                block
                                w-full
                                px-3
                                py-1.5
                                text-base
                                font-normal
                                text-gray-700
                                bg-white bg-clip-padding
                                border border-solid border-gray-300
                                rounded
                                transition
                                ease-in-out
                                m-0
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none w-full" type="text" autofocus />
                                <x-jet-input-error for='endtime' />

                            </div>
                            {{-- end::Exam End Time --}}

                        </div>
                        {{-- end::Group Drop Down 4 --}}

                    </div>
                    {{-- begin::Main Flex Wrapper --}}




                    {{-- Submit Button --}}
                    <x-buttons.primary wire:target='store' wire:loading.attr='disabled' type='submit'
                        :disabled='$disabled'>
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
