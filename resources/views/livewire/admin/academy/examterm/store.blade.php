<div>
    @php
    $disabled = $errors->any() || empty($this->examname) ? true : false;
    @endphp

    {{-- begin::Add User Button --}}
    <div class="">
        <div class="inline-flex rounded-md shadow-sm" role="group">

            <button wire:click="openModalPopUpBox" wire:loading.attr='disabled' type="button"
                class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                <i class="fa-solid fa-circle-plus mr-1"></i>
                Add Exam Term
            </button>

        </div>


        <div class="inline-flex">
            <x-alerts.message />
        </div>


    </div>
    {{-- end::Add User Button --}}

    <x-jet-dialog-modal wire:model='openModal'>

        <x-slot name='title'>
            {{ __('Add Exam Term') }}
        </x-slot>

        <x-slot name='content'>
            <div class="w-full mx-auto space-y-4 mt-5 p-4">


                <form wire:submit.prevent='store' class="space-y-4">

                    {{-- begin::Main Flex Wrapper --}}
                    <div class="flex flex-col">


                        {{-- begin::Exam Name --}}
                        <div class="w-full mb-3">

                            <x-jet-label class="mb-1" for="examname" value="{{ __('Exam Term Name') }}" />
                            <x-jet-input wire:model.debounce.10ms='examname' placeholder="1st Terminal Examination 2023" class="form-control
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
                            <x-jet-input-error for='examname' />

                        </div>
                        {{-- end::Exam Name --}}


                        {{-- begin::Exam Name Native  --}}
                        <div class="w-full mb-3">

                            <x-jet-label class="mb-1" for="examnamenative" value="{{ __('Exam Term Name(Optional)') }}" />
                            <x-jet-input wire:model.debounce.1ms='examnamenative' placeholder="১ম সাময়িক পরিক্ষা ২০২৩" class="form-control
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
                            <x-jet-input-error for='examnamenative' />

                        </div>
                        {{-- end::Exam Name Native  --}}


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
