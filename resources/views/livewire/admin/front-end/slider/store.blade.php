
<div>
    @php
    $disabled = $errors->any()
    || empty($this->image)
    || empty($this->caption)
    || empty($this->sort)
    ? true : false;
    @endphp

    {{-- begin::Add User Button --}}
    <div class="">
        <div class="inline-flex rounded-md shadow-sm" role="group">

            <button wire:click="openModalPopUpBox" wire:loading.attr='disabled' type="button"
                    class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                    <i class="fa-solid fa-circle-plus mr-1"></i>
                    Add Slider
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
            <div class="w-full mx-auto space-y-2 mt-5 p-4">


                <form wire:submit.prevent='store' class="space-y-1">

                      {{-- begin::Group Drop Down 1 --}}
                      <div class="flex justify-center">

                        {{-- begin::Images Upload --}}
                        <div class="md:p-1 mb-1 mr-1 flex flex-col ">
                           <div class="flex justify-center">
                                <label style="width: 428.5714285714286px; height: 150px; margin-top: 5px;"
                                class="flex justify-center transition bg-white opacity-90 leading-5 shadow-xl shadow-black/5 hover:bg-slate-50 ring-1 ring-indigo-500 rounded-md appearance-none cursor-pointer hover:border-gray-400 focus:outline-none">
                                @if ($image)
                                <img class="rounded-md" src="{{ $image->temporaryUrl() }}">
                                @else
                                <div class="flex flex-col justify-center text-center px-4">

                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                    <span class="font-medium text-gray-600">

                                        Drop Slider Image, or
                                        <span class="text-blue-600 underline">browse</span>
                                    </span>

                                (1600px * 560px)

                                    <div class="text-xs text-center" wire:loading wire:target="image">Uploading...</div>
                                </div>
                                @endif
                                <input wire:model='image' type="file" name="file_upload" class="hidden">

                                </label>

                           </div>
                           <x-jet-input-error for='image' />

                        </div>
                        {{-- end::Images Upload --}}

                    </div>
                    {{-- end::Group Drop Down 1 --}}


                    <div class="flex">
                        {{-- begin::Name, Designation --}}
                        <div class="w-full md:p-1 ">

                            {{-- begin::Sort --}}
                            <div  class="">
                                <x-jet-label class="mb-1 text-xs" for="sort" value="{{ __('Sorting') }}" />
                                <x-jet-input wire:model='sort' class="form-control
                                block
                                w-full
                                px-2
                                py-1
                                text-sm
                                font-normal
                                text-gray-700
                                bg-white bg-clip-padding
                                border border-solid border-gray-300
                                rounded
                                transition
                                ease-in-out
                                m-0
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text"  autofocus />
                                <x-jet-input-error for='sort' />
                            </div>
                            {{-- end::Sort --}}




                        </div>
                        {{-- end::Name, Designation --}}
                    </div>


                    {{-- begin::Group Drop Down 2 --}}
                    <div class="flex">

                        {{-- begin::Caption --}}
                        <div class="w-full md:px-1 mb-3">

                            <x-jet-label class="mb-1 text-xs" for="caption" value="{{ __('Caption') }}" />
                            <textarea wire:model='caption' class="form-control
                            block
                            w-full
                            px-2
                            py-1
                            h-24
                            text-sm
                            font-normal
                            text-gray-700
                            bg-white bg-clip-padding
                            border border-solid border-gray-300
                            rounded
                            transition
                            ease-in-out
                            m-0
                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" placeholder="Enter text here..."></textarea>
                            <x-jet-input-error for='caption' />

                        </div>
                        {{-- end::Caption --}}

                    </div>
                    {{-- end::Group Drop Down 2 --}}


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


