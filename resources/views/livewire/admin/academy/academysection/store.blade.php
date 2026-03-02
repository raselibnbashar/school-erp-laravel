
<div>
    @php
    $disabled = $errors->any() || empty($this->sectionname)  ? true : false;
    @endphp

    {{-- begin::Add User Button --}}
    <div class="">
        <div class="inline-flex rounded-md shadow-sm" role="group">

            <button wire:click="openModalPopUpBox" wire:loading.attr='disabled' type="button"
                    class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                    <i class="fa-solid fa-circle-plus mr-1"></i>
                    Add Section Name
                </button>

        </div>


            <div class="inline-flex">
                <x-alerts.message />
            </div>


    </div>
    {{-- end::Add User Button --}}




    <x-jet-dialog-modal wire:model='openModal'>

        <x-slot name='title'>
            {{ __('Section Name Add Form') }}
        </x-slot>

        <x-slot name='content'>
            <div class="w-full mx-auto space-y-4 mt-5 p-4">


                <form wire:submit.prevent='store' class="space-y-4">

                    {{-- begin::Section Name Eng --}}
                    <div class="mb-3">
                        <x-jet-label class="mb-1" for="sectionname" value="{{ __('Section Name (Engish)') }}" />
                        <x-jet-input wire:model.debounce.10ms='sectionname' id="sectionname" placeholder="A, B or others..." class="form-control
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
                        focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none w-full" type="text" name="sectionname" autofocus />
                        <x-jet-input-error for='sectionname' />
                    </div>
                    {{-- end::Section Name Eng Name --}}

                    {{-- begin::Section Name Native --}}
                    <div class="mb-3">
                        <x-jet-label class="mb-1" for="sectionnamenative" value="{{ __('Section Name (Native)') }}" />
                        <x-jet-input wire:model.debounce.10ms='sectionnamenative' id="sectionnamenative" placeholder="ক, খ/عربى (optional)" class="form-control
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
                        focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none w-full" type="text" name="sectionnamenative" autofocus />
                        <x-jet-input-error for='sectionnamenative' />
                    </div>
                    {{-- end::Section Name Native Name --}}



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


