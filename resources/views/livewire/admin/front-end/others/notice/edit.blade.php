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
                    <div class="">

                        {{-- begin::Images Upload --}}
                        <div class="w-full md:p-1 mb-2 mr-1 flex flex-col ">
                           
                           <div class="">
                            <x-jet-label class="mb-2 text-xs" for="title" value="{{ __('Attached PDF File') }}" />
                            <i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                            
                            <input wire:model='new_file' type="file" name="file_upload">
                            <input type="hidden" wire:model='old_fle' name="" id="">
                        
                            @if ($processing)
                                <div class="text-xs text-gray-600">Uploading file...</div>
                            @elseif ($new_file)
                                <div class="text-xs text-green-600">File uploaded successfully.</div>
                            @endif
                        </div>

                           <x-jet-input-error for='new_file' />

                        </div>
                        {{-- end::Images Upload --}}

                        {{-- begin::Name, Designation --}}
                        <div class="w-full md:p-1 ">

                            {{-- begin::Name --}}
                            <div  class="mb-2">
                                <x-jet-label class="mb-1 text-xs" for="title" value="{{ __('Title') }}" />
                                <textarea wire:model='title' class="form-control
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
                                <x-jet-input-error for='title' />
                            </div>
                            {{-- end::Name --}}




                        </div>
                        {{-- end::Name, Designation --}}



                    </div>
                    {{-- end::Group Drop Down 1 --}}

                  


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

