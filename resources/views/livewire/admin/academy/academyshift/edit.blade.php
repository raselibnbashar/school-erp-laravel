<div>

    @php
    $disabled = $errors->any() || empty($this->val->shift) || empty($this->val->starttime) || empty($this->val->endtime) ? true : false;
    @endphp

    {{-- begin::Add User Button --}}



            <button wire:click="openModalToUpdate" wire:loading.attr='disabled' type="button"
                            class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-l-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">

            <i class="fa-solid fa-pen-to-square"></i>
            </button>




    {{-- end::Add User Button --}}




    <x-jet-dialog-modal wire:model='openModal'>

        <x-slot name='title'>
            {{ __('Shift Edit') }}
        </x-slot>

        <x-slot name='content'>
            <div class="w-full mx-auto space-y-4 mt-5 p-4">


                <form wire:submit.prevent='update' class="space-y-4">

                       {{-- begin::Shift Name --}}
                       <div class="mb-3">
                        <x-jet-label class="mb-1" for="val.shift" value="{{ __('Shift Name') }}" />
                        <x-jet-input wire:model.debounce.10ms='val.shift' name="val.shift" placeholder="Day, Mornning Etc..." class="form-control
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
                        <x-jet-input-error for='val.shift' />
                    </div>
                    {{-- end::Shift Name --}}

                    {{-- begin::Start Time --}}
                    <div class="mb-3">
                        <x-jet-label class="mb-1" for="val.starttime" value="{{ __('Start Time') }}" />
                        <x-jet-input wire:model.debounce.10ms='val.starttime' name="val.starttime" placeholder="9:00 am" class="form-control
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
                        <x-jet-input-error for='val.starttime' />
                    </div>
                    {{-- end::Start Time --}}

                     {{-- begin::End Time --}}
                     <div class="mb-3">
                        <x-jet-label class="mb-1" for="val.endtime" value="{{ __('End Time') }}" />
                        <x-jet-input wire:model.debounce.10ms='val.endtime' name="val.endtime" placeholder="4:00 pm" class="form-control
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
                        <x-jet-input-error for='val.endtime' />
                    </div>
                    {{-- end::End Time --}}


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
