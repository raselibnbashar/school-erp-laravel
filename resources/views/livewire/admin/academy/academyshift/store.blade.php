
<div>
    @php
    $disabled = $errors->any() || empty($this->shift) || empty($this->starttime) || empty($this->endtime)  ? true : false;
    @endphp

    {{-- begin::Add User Button --}}
    <div class="">
        <div class="inline-flex rounded-md shadow-sm" role="group">

            <button wire:click="openModalPopUpBox" wire:loading.attr='disabled' type="button"
                    class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                    <i class="fa-solid fa-circle-plus mr-1"></i>
                    Add Shift Name
                </button>

        </div>


            <div class="inline-flex">
                <x-alerts.message />
            </div>


    </div>
    {{-- end::Add User Button --}}




    <x-jet-dialog-modal wire:model='openModal'>

        <x-slot name='title'>
            {{ __('Shift Name Add Form') }}
        </x-slot>

        <x-slot name='content'>
            <div class="w-full mx-auto space-y-4 mt-5 p-4">


                <form wire:submit.prevent='store' class="space-y-4">

                    {{-- begin::Shift Name --}}
                    <div class="mb-3">
                        <x-jet-label class="mb-1" for="shift" value="{{ __('Shift Name') }}" />
                        <x-jet-input wire:model.debounce.10ms='shift' id="shift" placeholder="Day, Mornning Etc..." class="form-control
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
                        focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none w-full" type="text" name="shift" autofocus />
                        <x-jet-input-error for='shift' />
                    </div>
                    {{-- end::Shift Name --}}

                    {{-- begin::Start Time --}}
                    <div class="mb-3">
                        <x-jet-label class="mb-1" for="starttime" value="{{ __('Start Time') }}" />
                        <x-jet-input wire:model.debounce.10ms='starttime' id="starttime" placeholder="9:00 am" class="form-control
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
                        focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none w-full" type="text" name="starttime" autofocus />
                        <x-jet-input-error for='starttime' />
                    </div>
                    {{-- end::Start Time --}}

                     {{-- begin::End Time --}}
                     <div class="mb-3">
                        <x-jet-label class="mb-1" for="endtime" value="{{ __('End Time') }}" />
                        <x-jet-input wire:model.debounce.10ms='endtime' id="endtime" placeholder="4:00 pm" class="form-control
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
                        focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none w-full" type="text" name="endtime" autofocus />
                        <x-jet-input-error for='endtime' />
                    </div>
                    {{-- end::End Time --}}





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


