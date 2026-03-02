
<div>
    @php
    $disabled = $errors->any()
    // || empty($this->name)
    // || empty($this->startdate)
    // || empty($this->mobile)
    // || empty($this->address)
    // || empty($this->designation)
    ? true : false;
    @endphp

    {{-- begin::Add User Button --}}
    <div class="">
        <div class="inline-flex rounded-md shadow-sm" role="group">

            <button wire:click="openModalPopUpBox" wire:loading.attr='disabled' type="button"
                    class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                    <i class="fa-solid fa-circle-plus mr-1"></i>
                    Add Fast Facts
                </button>

        </div>


            <div class="inline-flex">
                <x-alerts.message />
            </div>


    </div>
    {{-- end::Add User Button --}}




    <x-jet-dialog-modal wire:model='openModal'>

        <x-slot name='title'>
            <span><b class="text-red-500">*Caution!</b><b class="text-green-500"> Save,</b> Be Carefully.</span>
        </x-slot>

        <x-slot name='content'>
            <div class="w-full mx-auto space-y-4 mt-5 p-4">


                <form wire:submit.prevent='store' class="space-y-4">

                     {{-- begin::Group Drop Down 1 --}}
                     <div class="flex justify-center">

                        {{-- begin::Images Upload --}}
                        <div class="w-full">
                           <div class="flex justify-center">
                                <label style="width: 200px; height: 200px; margin-top: 5px;"
                                class="flex justify-center transition bg-white opacity-90 leading-5 shadow-xl shadow-black/5 hover:bg-slate-50 ring-1 ring-indigo-500 rounded-md appearance-none cursor-pointer hover:border-gray-400 focus:outline-none">
                                @if ($image)
                                <img class="rounded-md" src="{{ $image->temporaryUrl() }}">
                                @else
                                <div class="flex flex-col justify-center text-center px-4">

                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                    <span class="font-medium text-gray-600">

                                        Drop SVG Images, or
                                        <span class="text-blue-600 underline">browse svg</span>
                                    </span>
                                    (50px * 50px)
                                <div class="text-xs" wire:loading wire:target="image">Uploading...</div>
                                </div>
                                @endif
                                <input wire:model='image' type="file" name="file_upload" class="hidden">
                                </label>

                           </div>

                           <x-jet-input-error class="text-center pt-1" for='image' />
                        </div>
                        {{-- end::Images Upload --}}

                    </div>
                    {{-- end::Group Drop Down 1 --}}


                    {{-- begin::Group Drop Down 1 --}}
                    <div class="flex justify-center">

                        {{-- Submit Button --}}
                        <x-buttons.primary wire:target='store' wire:loading.attr='disabled' type='submit' :disabled='$disabled'>
                            {{ __('Confirm for Save') }}
                        </x-buttons.primary>



                    </div>
                    {{-- end::Group Drop Down 1 --}}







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


