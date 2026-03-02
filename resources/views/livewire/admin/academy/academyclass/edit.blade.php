<div>

    @php
    $disabled = $errors->any() || empty($this->val->classname) ? true : false;
    @endphp

    {{-- begin::Add User Button --}}



            <button wire:click="openModalToUpdate" wire:loading.attr='disabled' type="button"
                            class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-l-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">

            <i class="fa-solid fa-pen-to-square"></i>
            </button>




    {{-- end::Add User Button --}}




    <x-jet-dialog-modal wire:model='openModal'>

        <x-slot name='title'>
            {{ __('Class Name Edit') }}
        </x-slot>

        <x-slot name='content'>
            <div class="w-full mx-auto space-y-4 mt-5 p-4">


                <form wire:submit.prevent='update' class="space-y-4">

                    {{-- begin::Class Alphabetic --}}
                    <div class="mb-3">
                        <x-jet-label class="mb-1" for="val.classname" value="{{ __('Class Name Alphabetic') }}" />
                        <x-jet-input wire:model.debounce.10ms='val.classname' id="val.classname" class="form-control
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
                        focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none w-full" type="text" name="classname" autofocus />
                        <x-jet-input-error for='val.classname' />
                    </div>
                    {{-- end::Class Alphabetic --}}

                     {{-- begin::Class Numeric --}}
                     <div class="mb-3">
                        <x-jet-label class="mb-1" for="val.classnamenumeric" value="{{ __('Class Name Numeric') }}" />
                        <x-jet-input wire:model.debounce.10ms='val.classnamenumeric' id="val.classnamenumeric" class="form-control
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
                        focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none w-full" type="number" name="val.classnamenumeric" autofocus />
                        <x-jet-input-error for='val.classnamenumeric' />
                    </div>
                    {{-- end::Class Numeric --}}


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
