<div>
    @php
    $disabled = $errors->any() || empty($this->grade) || empty($this->gpa) || empty($this->markend) ? true : false;
    @endphp

    {{-- begin::Add User Button --}}
    <div class="">
        <div class="inline-flex rounded-md shadow-sm" role="group">

            <button wire:click="openModalPopUpBox" wire:loading.attr='disabled' type="button"
                class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                <i class="fa-solid fa-circle-plus mr-1"></i>
                Add Grading Item
            </button>

        </div>


        <div class="inline-flex">
            <x-alerts.message />
        </div>


    </div>
    {{-- end::Add User Button --}}

    <x-jet-dialog-modal wire:model='openModal'>

        <x-slot name='title'>
            {{ __('Add Grading System') }}
        </x-slot>

        <x-slot name='content'>
            <div class="w-full mx-auto space-y-4 mt-5 p-4">


                <form wire:submit.prevent='store' class="space-y-4">

                    {{-- begin::Main Flex Wrapper --}}
                    <div class="flex flex-col">


                        {{-- begin::Grade --}}
                        <div class="w-full mb-3">

                            <x-jet-label class="mb-1" for="grade" value="{{ __('Grade') }}" />
                            <x-jet-input wire:model.debounce.10ms='grade' placeholder="example: A+" class="form-control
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
                            <x-jet-input-error for='grade' />

                        </div>
                        {{-- end::Grade Name --}}

                        {{-- begin::Grading Point Average --}}
                        <div class="w-full mb-3">

                            <x-jet-label class="mb-1" for="gpa" value="{{ __('Grading Point Average') }}" />
                            <x-jet-input wire:model='gpa' placeholder="example: 5.00" class="form-control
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
                            <x-jet-input-error for='gpa' />

                        </div>
                        {{-- end::Grading Point Average --}}

                        {{-- begin::Mark Begin --}}
                        <div class="w-full mb-3">

                            <x-jet-label class="mb-1" for="markbegin" value="{{ __('Mark Begin') }}" />
                            <x-jet-input wire:model.debounce.10ms='markbegin' placeholder="example: 80" class="form-control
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
                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none w-full" type="number" autofocus />
                            <x-jet-input-error for='markbegin' />

                        </div>
                        {{-- end::Mark Begin --}}

                        {{-- begin::Mark End --}}
                        <div class="w-full mb-3">

                            <x-jet-label class="mb-1" for="markend" value="{{ __('Mark End') }}" />
                            <x-jet-input wire:model.debounce.10ms='markend' placeholder="example: 100" class="form-control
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
                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none w-full" type="number" autofocus />
                            <x-jet-input-error for='markend' />

                        </div>
                        {{-- end::Mark End --}}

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
