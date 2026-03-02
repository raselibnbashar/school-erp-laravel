<div>

    @php
    $disabled = $errors->any()
    || empty($this->class)
    || empty($this->shift)
    || empty($this->group)
    || empty($this->section)
    || empty($this->roll)
    ? true : false;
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


                <form wire:submit.prevent='update' class="space-y-4">
                    <input wire:model="sid" hidden />
                    {{-- begin::Main Flex Wrapper --}}
                    <div class="flex flex-col">

                        {{-- begin::Group Drop Down 1 --}}
                        <div class="md:flex">

                            {{-- begin::Class --}}
                            <div class="md:w-1/2 pr-1 mb-3">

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

                             {{-- begin::Shift Name --}}
                             <div class="md:w-1/2 pl-1 mb-3">

                                <x-jet-label class="mb-1" for="shift" value="{{ __('Shift Name') }}" />
                                <select wire:model='shift'
                                    class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                    <option value="">Select Shift</option>
                                    @foreach ($academyshift as $val)
                                    <option value="{{ $val->shift }}">
                                        {{ $val->shift }}
                                    </option>
                                    @endforeach
                                </select>
                                <x-jet-input-error for='shift' />
                            </div>
                            {{-- end::Shift Name --}}


                        </div>
                        {{-- end::Group Drop Down 1 --}}

                        {{-- begin::Group Drop Down 2 --}}
                        <div class="md:flex">

                            {{-- begin::Group Name --}}
                            <div class="md:w-1/2 pr-1 mb-3">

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

                             {{-- begin::Section Name --}}
                             <div class="md:w-1/2 pl-1 mb-3">

                                <x-jet-label class="mb-1" for="section" value="{{ __('Section') }}" />
                                <select wire:model='section'
                                    class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                    <option value="">Select Section</option>
                                    @foreach ($academysection as $val)
                                    <option value="{{ $val->id }}">{{ $val->sectionnameeng }}</option>
                                    @endforeach
                                </select>
                                <x-jet-input-error for='section' />
                            </div>
                            {{-- end::Section Name --}}


                        </div>
                        {{-- end::Group Drop Down 2 --}}

                        {{-- begin::Group Drop Down 3 --}}
                        <div class="md:flex">

                            {{-- begin::Class Roll --}}
                            <div class="md:w-1/2 pr-1 mb-3">

                                <x-jet-label class="mb-1" for="roll" value="{{ __('Student Class Roll') }}" />
                                <x-jet-input wire:model='roll' placeholder="" class="form-control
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
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="number" autofocus />
                                <x-jet-input-error for='roll' />

                            </div>
                            {{-- end::Class Roll --}}

                            {{-- begin:: Student Active Status --}}

                            <div class="md:w-1/2 pl-1 mb-3">

                                <x-jet-label class="mb-1" for="active" value="{{ __('Active Status') }}" />
                                <select wire:model='active'
                                    class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                    <option value="">Select Active Status</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                    <option value="2">Passed</option>

                                </select>
                                <x-jet-input-error for='active' />
                            </div>

                            {{-- end:: Student Active Status --}}

                        </div>
                        {{-- end::Group Drop Down 3 --}}





                    </div>
                    {{-- begin::Main Flex Wrapper --}}



                    {{-- Submit Button --}}
                    <x-buttons.primary wire:target='update' wire:loading.attr='disabled' type='submit' :disabled='$disabled'>
                        {{ __('Confirm for Save') }}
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

