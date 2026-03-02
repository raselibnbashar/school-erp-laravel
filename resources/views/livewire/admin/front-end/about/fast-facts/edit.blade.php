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
     class="inline-flex items-center py-1 px-2 text-sm font-medium text-gray-900 bg-transparent  hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">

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





                        {{-- begin::Group Drop Down 1 --}}
                     <div class="flex justify-center">

                        {{-- begin::Images Upload --}}
                        <div class="w-full">
                           <div class="flex justify-center">
                                <label style="width: 200px; height: 200px; margin-top: 5px;"
                                class="flex justify-center transition bg-white opacity-90 leading-5 shadow-xl shadow-black/5 hover:bg-slate-50 ring-1 ring-indigo-500 rounded-md appearance-none cursor-pointer hover:border-gray-400 focus:outline-none">
                                @if ($new_image)
                                <img class="rounded-md" src="{{ $new_image->temporaryUrl() }}">
                                @else
                                <img class="rounded-md" src="{{ asset('storage') }}/{{$old_image}}" alt="no image">
                                @endif
                                <input wire:model='new_image' type="file" name="file_upload" class="hidden">
                                <input type="hidden" wire:model='old_image' name="" id="">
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
                        <x-buttons.primary wire:target='update' wire:loading.attr='disabled' type='submit' :disabled='$disabled'>
                            {{ __('Confirm') }}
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

