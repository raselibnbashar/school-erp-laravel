
<div>
    @php
    foreach ($bill as $key => $data){
    $disabled = $errors->any() || empty($this->session) || empty($this->class) || empty($this->group)
    || empty($this->val[$key]) ? true : false;
    }
    @endphp

    {{-- begin::Add User Button --}}
    <div class="">
        <div class="inline-flex rounded-md shadow-sm" role="group">

            <button wire:click="openModalPopUpBox" wire:loading.attr='disabled' type="button"
                    class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                    <i class="fa-solid fa-circle-plus mr-1"></i>
                    Add Classswise Bill
                </button>~

        </div>


            <div class="inline-flex">
                <x-alerts.message />
            </div>


    </div>
    {{-- end::Add User Button --}}




    <x-jet-dialog-modal wire:model='openModal'>

        <x-slot name='title'>
            {{ __('Classwise Charged Bill') }}
        </x-slot>

        <x-slot name='content'>
            <div class="w-full mx-auto space-y-4 mt-5 p-4">


                <form wire:submit.prevent='store' class="space-y-4">

                    {{-- begin::Main Flex Wrapper --}}
                    <div class="flex flex-col">

                        {{-- begin::Group Drop Down 1 --}}
                        <div class="md:flex">

                            {{-- begin::Academic Session Name --}}
                            <div class="md:w-1/3 md:pr-1 mb-3">

                                <x-jet-label class="mb-1" for="session" value="{{ __('Academic Session/Year') }}" />
                                <select wire:model='session'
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
                                <x-jet-input-error for='year' />
                            </div>
                            {{-- end::Academic Session Name --}}


                            {{-- begin::Class --}}
                            <div class="md:w-1/3 md:px-1 mb-3">

                                <x-jet-label class="mb-1" for="class" value="{{ __('Class') }}" />
                                <select wire:model='class'
                                    class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-1 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                    <option value="">Select Class</option>
                                    @foreach ($academyclass as $val)
                                    <option value="{{ $val->classname }}">{{ $val->classname }}</option>
                                    @endforeach
                                </select>
                                <x-jet-input-error for='class' />
                            </div>
                            {{-- end::Class --}}

                            {{-- begin::Group Name --}}
                            <div class="md:w-1/3 md:px-1 mb-3">
                                <x-jet-label class="mb-1" for="group" value="{{ __('Group Name') }}" />
                                <select wire:model='group'
                                    class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-1 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                    <option value="">Select Group</option>
                                    @foreach ($academygroup as $val)
                                    <option value="{{ $val->groupname }}">{{ $val->groupname }}</option>
                                    @endforeach
                                </select>
                                <x-jet-input-error for='group' />
                            </div>
                            {{-- end::Group Name --}}


                        </div>
                        {{-- end::Group Drop Down 1 --}}

                        {{-- begin::Group Drop Down 2 --}}
                        <div class="flex flex-wrap">

                            @foreach ($bill as $key => $data)

                           @php
                                $this->billname[$key] = $data->billname;
                           @endphp
                            {{-- begin::Subjective Mark --}}
                            <div class="md:w-1/5 md:pr-1 mb-3">

                                <x-jet-label class="mb-1 text-xs" for="val.{{ $key }}" value="{{ __($data->billname) }}" />
                                <x-jet-input wire:model='val.{{ $key }}' class="form-control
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
                                <x-jet-input-error for='val.{{ $key }}' />

                            </div>
                            {{-- end::Subjective Mark --}}

                            @endforeach
                        </div>
                        {{-- end::Group Drop Down 2 --}}





                    </div>
                    {{-- begin::Main Flex Wrapper --}}



                    {{-- Submit Button --}}
                    <x-buttons.primary wire:target='store' wire:loading.attr='disabled' type='submit' :disabled='$disabled'>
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


