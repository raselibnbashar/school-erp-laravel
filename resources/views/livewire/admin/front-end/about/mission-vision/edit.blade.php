<div>

    @php
     $disabled = $errors->any()
    //  || empty($this->val->session)
    //  || empty($this->val->term)
    //  || empty($this->val->class)
    //  || empty($this->val->subject)
    //  || empty($this->val->subjectmark)
    //  || empty($this->val->subjectpassmark)
    //  || empty($this->val->objectivemark)
    //  || empty($this->val->objectivepassmark)
    //  || empty($this->val->totalmark)
     ? true : false;
     @endphp

     {{-- begin::Add User Button --}}

             <button wire:click="openModalToUpdate" wire:loading.attr='disabled' type="button"
                             class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-l-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">

             <i class="fa-solid fa-pen-to-square"></i>
             </button>

     {{-- end::Add User Button --}}




     <x-jet-dialog-modal wire:model='openModal'>

         <x-slot name='title'>
            <span><b class="text-red-500">*Caution!</b><b class="text-green-500"> Update,</b> Be Carefully.</span>
         </x-slot>

         <x-slot name='content'>
             <div class="w-full mx-auto space-y-4 mt-5 p-4">


                 <form wire:submit.prevent='update' class="space-y-4">

                    <input hidden wire:model='aid' />

                       {{-- begin::Group Drop Down 1 --}}
                       <div class="md:flex">

                        {{-- begin::Name, Designation --}}
                        <div class="w-full md:p-1 ">

                            {{-- begin::Name --}}
                            <div  class="mb-2">
                                <x-jet-label class="mb-1 text-xs" for="mission" value="{{ __('Mission') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                <textarea wire:model='mission' class="form-control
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
                                <x-jet-input-error for='mission' />
                            </div>
                            {{-- end::Name --}}




                        </div>
                        {{-- end::Name, Designation --}}



                    </div>
                    {{-- end::Group Drop Down 1 --}}

                    {{-- begin::Group Drop Down 2 --}}
                    <div class="md:flex">


                            {{-- begin::Mailing Address --}}
                            <div class="w-full md:px-1 mb-3">

                                <x-jet-label class="mb-1" for="vision" value="{{ __('Vision') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                <textarea wire:model='vision' class="form-control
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
                                <x-jet-input-error for='vision' />

                            </div>
                            {{-- end::Mailing Address --}}

                    </div>
                    {{-- end::Group Drop Down 2 --}}

                    <div class="flex">
                         {{-- begin::Is Active --}}
                         <div class="w-full md:px-1 mb-2">
                            <x-jet-label class="mb-1" for="active" value="{{ __('Is Active?') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                            <ul class="items-center w-full text-sm font-medium text-gray-900 bg-white rounded opacity-100 border border-gray-200 sm:flex dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <li class="w-full border-gray-200 sm:border-b-0 sm:border-r dark:border-gray-600">
                                    <div class="flex items-center pl-3">
                                        <input wire:model='active' id="active-yes" type="radio" value="1" name="active" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                        <label for="active-yes" class="py-2 w-full text-sm font-medium pl-2 text-gray-900 dark:text-gray-300">Yes </label>
                                    </div>
                                </li>

                                <li class="w-full dark:border-gray-600">
                                    <div class="flex items-center pl-3">
                                        <input wire:model='active' id="active-no" type="radio" value="0" name="active" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                        <label for="active-no" class="py-2 pl-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">No</label>
                                    </div>
                                </li>
                            </ul>
                            <x-jet-input-error for='active' />
                        </div>
                        {{-- end::Is Active --}}
                    </div>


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

