
<div>
    @php
    $disabled = $errors->any()
    || empty($this->schoolname)
    || empty($this->schoolphone)
    || empty($this->schoollogo)
    || empty($this->schoolemail)
    || empty($this->schooladdress)
    ? true : false;
    @endphp

    {{-- begin::Add User Button --}}
    <div class="">
        <div class="inline-flex rounded-md shadow-sm" role="group">

            <button wire:click="openModalPopUpBox" wire:loading.attr='disabled' type="button"
                    class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                    <i class="fa-solid fa-circle-plus mr-1"></i>
                    Add School Info.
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
                                <label style="width: 150px; height: 120px; margin-top: 5px;"
                                class="flex justify-center transition bg-white opacity-90 leading-5 shadow-xl shadow-black/5 hover:bg-slate-50 ring-1 ring-indigo-500 rounded-md appearance-none cursor-pointer hover:border-gray-400 focus:outline-none">
                                @if ($schoollogo)
                                <img class="rounded-md" src="{{ $schoollogo->temporaryUrl() }}">
                                @else
                                <div class="flex flex-col justify-center text-center px-4">

                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                    <span class="font-medium text-gray-600">
                                        <i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                        Drop Images, or
                                        <span class="text-blue-600 underline">browse</span>
                                    </span>
                                    <div class="text-xs text-center" wire:loading wire:target="schoollogo">Uploading...</div>
                                </div>
                                @endif
                                <input wire:model='schoollogo' type="file" name="file_upload" class="hidden">

                                </label>

                           </div>
                           <x-jet-input-error for='schoollogo' />

                        </div>
                        {{-- end::Images Upload --}}

                        {{-- begin::Name, Designation --}}
                        <div class="md:w-2/3 md:p-1 ">

                            {{-- begin::Name --}}
                            <div  class="mb-2">
                                <x-jet-label class="mb-1 text-xs" for="schoolname" value="{{ __('School Name') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>

                                    <x-jet-input wire:model='schoolname' class="form-control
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
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" autofocus />

                                <x-jet-input-error for='schoolname' />
                            </div>
                            {{-- end::Name --}}


                            {{-- begin::Phone/Mobile --}}
                            <div  class="mb-2">
                                <x-jet-label class="mb-1 text-xs" for="schoolphone" value="{{ __('School Phone/Mobile Number') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>

                                    <x-jet-input wire:model='schoolphone' class="form-control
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
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" autofocus />

                                <x-jet-input-error for='schoolphone' />
                            </div>
                            {{-- end::Phone/Mobile --}}





                        </div>
                        {{-- end::Name, Designation --}}



                    </div>
                    {{-- end::Group Drop Down 1 --}}

                    {{-- begin::Group Drop Down 2 --}}
                    <div class="">

                            {{-- begin::School Email --}}
                            <div  class="mb-2 md:px-1 md:flex">

                                <div class="md:w-1/2 md:mr-1">
                                    <x-jet-label class="mb-1 text-xs" for="schoolemail" value="{{ __('School Email Address  ') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>

                                    <x-jet-input wire:model='schoolemail' class="form-control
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
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" autofocus />

                                    <x-jet-input-error for='schoolemail' />
                                </div>

                                <div class="md:w-1/2 md:ml-1">
                                    <x-jet-label class="mb-1 text-xs" for="schoolurl" value="{{ __('School URL(optional)  ') }}" />

                                    <x-jet-input wire:model='schoolurl' placeholder="Example : www.school.com" class="form-control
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
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" autofocus />

                                    <x-jet-input-error for='schoolurl' />
                                </div>

                            </div>
                            {{-- end::School Email --}}

                            {{-- begin::Mailing Address --}}
                            <div class="w-full md:px-1 mb-3">

                                <x-jet-label class="mb-2 text-xs" for="schooladdress" value="{{ __('School Address') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                <textarea wire:model='schooladdress' class="form-control
                                block
                                w-full
                                px-2
                                py-1
                                h-16
                                text-sm
                                font-normal
                                text-gray-700
                                bg-white bg-clip-padding
                                border border-solid border-gray-300
                                rounded
                                transition
                                ease-in-out
                                m-0
                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" placeholder="Enter address here..."></textarea>
                                <x-jet-input-error for='schooladdress' />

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


@push('script')

@endpush
