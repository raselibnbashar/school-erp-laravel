
<div>
    @php
    $disabled = $errors->any()
    || empty($this->name)
    || empty($this->startdate)
    || empty($this->mobile)
    || empty($this->address)
    || empty($this->designation)
    ? true : false;
    @endphp

    {{-- begin::Add User Button --}}
    <div class="">
        <div class="inline-flex rounded-md shadow-sm" role="group">

            <button wire:click="openModalPopUpBox" wire:loading.attr='disabled' type="button"
                    class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                    <i class="fa-solid fa-circle-plus mr-1"></i>
                    Add Headmaster/Principal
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
                     <div class="md:flex">

                        {{-- begin::Images Upload --}}
                        <div class="md:w-1/3 md:p-1 mb-2 mr-1 flex flex-col ">
                           <div class="flex justify-center">
                                <label style="width: 120px; height: 120px; margin-top: 5px;"
                                class="flex justify-center transition bg-white opacity-90 leading-5 shadow-xl shadow-black/5 hover:bg-slate-50 ring-1 ring-indigo-500 rounded-md appearance-none cursor-pointer hover:border-gray-400 focus:outline-none">
                                @if ($image)
                                <img class="rounded-md" src="{{ $image->temporaryUrl() }}">
                                @else
                                <div class="flex flex-col justify-center text-center px-4">

                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                    <span class="font-medium text-gray-600">

                                        Drop Images, or
                                        <span class="text-blue-600 underline">browse</span>
                                    </span>
                                </div>
                                @endif
                                <input wire:model='image' type="file" name="file_upload" class="hidden">

                                </label>
                                <x-jet-input-error for='image' />
                           </div>
                           <div class="text-xs text-center" wire:loading wire:target="image">Uploading...</div>
                        </div>
                        {{-- end::Images Upload --}}

                        {{-- begin::Name, Designation --}}
                        <div class="md:w-1/3 md:p-1 ">

                            {{-- begin::Name --}}
                            <div class="mb-2">
                                <x-jet-label class="mb-1 text-xs" for="name" value="{{ __('Authority Member Name') }}" />
                                <x-jet-input wire:model='name' class="form-control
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
                                <x-jet-input-error for='name' />
                            </div>
                            {{-- end::Name --}}


                            {{-- begin::Designation --}}
                            <div class="mb-2">
                                <x-jet-label class="mb-1 text-xs" for="designation" value="{{ __('Authority Member Designation') }}" />
                                <x-jet-input wire:model='designation' class="form-control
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
                                <x-jet-input-error for='designation' />
                            </div>
                            {{-- end::Designation --}}

                        </div>
                        {{-- end::Name, Designation --}}

                        {{-- begin::Work Period Start & End Date --}}
                        <div class="md:w-1/3 md:p-1 ">

                            {{-- begin::Name --}}
                            <div class="mb-2">
                                <x-jet-label class="mb-1 text-xs" for="startdate" value="{{ __('Work Period Start Date') }}" />
                                <x-jet-input wire:model='startdate' class="form-control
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
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="date" min="2001-01-01" max="2030-12-31"  autofocus />
                                <x-jet-input-error for='startdate' />


                            </div>
                            {{-- end::Name --}}


                            {{-- begin::Designation --}}
                            <div class="mb-2">
                                <x-jet-label class="mb-1 text-xs" for="enddate" value="{{ __('Work Period End Date') }}" />
                                <x-jet-input wire:model='enddate' placeholder="YYYY-MM-DD" class="form-control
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
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" autofocus />
                                <x-jet-input-error for='enddate' />
                            </div>
                            {{-- end::Designation --}}

                        </div>
                        {{-- end::Work Period Start & End Date --}}

                    </div>
                    {{-- end::Group Drop Down 1 --}}

                    {{-- begin::Group Drop Down 2 --}}
                    <div class="md:flex">

                            {{-- begin::Mobile/Phone --}}
                            <div class="md:w-1/2 md:pr-1 mb-3">

                                <x-jet-label class="mb-1 text-xs" for="mobile" value="{{ __('Mobile/Phone') }}" />
                                <x-jet-input wire:model='mobile' class="form-control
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
                                <x-jet-input-error for='mobile' />

                                <x-jet-label class="mb-1 mt-2" for="active" value="{{ __('Is Active/Inactive') }}" />
                                <ul class="w-full text-sm font-medium text-gray-900 bg-white rounded-lg border border-gray-200 dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                                    <li class="w-full rounded-t-lg border-b border-gray-200 dark:border-gray-600">
                                        <div class="flex items-center pl-3">
                                            <input id="active" wire:model="active" type="checkbox" value="1" class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                            <label for="active" class="py-1 ml-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">If active (click here)</label>
                                        </div>
                                    </li>


                                </ul>
                                <x-jet-input-error for='active' />

                            </div>
                            {{-- end::Mobile/Phone --}}

                            {{-- begin::Mailing Address --}}
                            <div class="md:w-1/2 md:px-1 mb-3">

                                <x-jet-label class="mb-1 text-xs" for="address" value="{{ __('Mailing Address') }}" />
                                <textarea wire:model='address' class="form-control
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
                                <x-jet-input-error for='address' />

                            </div>
                            {{-- end::Mailing Address --}}

                    </div>
                    {{-- end::Group Drop Down 2 --}}


                    {{-- Submit Button --}}
                    <x-buttons.primary wire:target='store' wire:loading.attr='disabled' type='submit' :disabled='$disabled'>
                        {{ __('Confirm for Save') }}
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


