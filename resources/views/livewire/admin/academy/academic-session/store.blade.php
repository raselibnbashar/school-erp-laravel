
<div>
    @php
    $disabled = $errors->any() || empty($this->year) || empty($this->is_running) ? true : false;
    @endphp

    {{-- begin::Add User Button --}}
    <div class="">
        <div class="inline-flex rounded-md shadow-sm" role="group">

            <button wire:click="openModalPopUpBox" wire:loading.attr='disabled' type="button"
                    class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                    <i class="fa-solid fa-circle-plus mr-1"></i>
                    Add Year
                </button>

        </div>


            <div class="inline-flex">
                <x-alerts.message />
            </div>


    </div>
    {{-- end::Add User Button --}}




    <x-jet-dialog-modal wire:model='openModal'>

        <x-slot name='title'>
            {{ __('Academic Year Form') }}
        </x-slot>

        <x-slot name='content'>
            <div class="w-full mx-auto space-y-4 mt-5 p-4">


                <form wire:submit.prevent='store' class="space-y-4">

                    {{-- begin::Year --}}
                    <div class="mb-3">
                        <x-jet-label class="mb-1" for="year" value="{{ __('Year') }}" />
                        <x-jet-input wire:model.debounce.10ms='year' id="year" class="form-control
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
                        focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none w-full" type="number" name="year" autofocus />
                        <x-jet-input-error for='year' />
                    </div>
                    {{-- end::Name --}}


                    {{-- begin::Is it Running Year --}}
                    <div class="mb-3">
                        <x-jet-label class="mb-1" for="year" value="{{ __('Is it running year?') }}" />


                        <ul class="items-center w-full text-sm font-medium text-gray-900 bg-white rounded border border-gray-200 sm:flex dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <li class="w-full border-b border-gray-200 sm:border-b-0 sm:border-r dark:border-gray-600">
                                <div class="flex items-center pl-3">
                                    <input wire:model='is_running' id="horizontal-list-radio-license" type="radio" value="1" name="is_running" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                    <label for="horizontal-list-radio-license" class="py-3 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">Yes</label>
                                </div>
                            </li>

                            <li class="w-full dark:border-gray-600">
                                <div class="flex items-center pl-3">
                                    <input wire:model='is_running' id="horizontal-list-radio-passport" type="radio" value="2" name="is_running" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                    <label for="horizontal-list-radio-passport" class="py-3 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">No</label>
                                </div>
                            </li>
                        </ul>

                    </div>
                    {{-- end::Is it Running Year --}}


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


