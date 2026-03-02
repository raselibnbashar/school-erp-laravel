<div>

    <button wire:click="openModalPopUpBox" wire:loading.attr='disabled' type="button"
                                            class="inline-flex items-center py-1 px-2 text-xs text-gray-900 bg-transparent rounded-md border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                                            <i class="fa-solid fa-circle-plus mr-1"></i>
                                            Add New Increase Salary
                                        </button>

                                        {{-- begin::Add Modal --}}
                                        <x-jet-dialog-modal wire:model='addSalaryModal'>

                                            <x-slot name='title'>
                                                <span><b class="text-red-500">*Caution!</b><b class="text-green-500"> Save,</b> Be Carefully.</span>
                                            </x-slot>

                                            <x-slot name='content'>
                                                <div class="w-full mx-auto space-y-4 mt-5 p-4">


                                                    <form wire:submit.prevent='storeSalary' class="space-y-4">
                                                        @php
                                                        $disabled = $errors->any()
                                                        // || empty($this->name)
                                                        // || empty($this->startdate)
                                                        // || empty($this->mobile)
                                                        // || empty($this->address)
                                                        // || empty($this->designation)
                                                        ? true : false;
                                                        @endphp

                                                            <input hidden wire:model='tid'>

                                                            {{-- begin::payablesalary --}}
                                                            <div class="mb-2">
                                                                <x-jet-label class="mb-1" for="salary" value="{{ __('Total Payable Salary') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                                                <x-jet-input wire:model='salary' class="form-control
                                                                block
                                                                w-full
                                                                px-3
                                                                py-1.5
                                                                text-base
                                                                font-normal
                                                                text-black
                                                                bg-gradient-to-l from-white to-gray-200 opacity-100
                                                                border border-solid border-gray-300
                                                                rounded
                                                                transition
                                                                ease-in-out
                                                                m-0
                                                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" autofocus />
                                                                <x-jet-input-error for='salary' />
                                                            </div>
                                                            {{-- end::payablesalary --}}


                                                            {{-- begin::Salary Effective Date --}}
                                                            <div class="mb-2 md:flex">

                                                                        <div class="md:w-1/2 md:mr-1">
                                                                            <x-jet-label class="mb-1" for="startdate" value="{{ __('Salary Effective Start Date') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                                                            <x-jet-input wire:model='startdate' class="form-control
                                                                            block
                                                                            w-full
                                                                            px-3
                                                                            py-1.5
                                                                            text-base
                                                                            font-normal
                                                                            text-black
                                                                            bg-gradient-to-l from-white to-gray-200 opacity-100
                                                                            border border-solid border-gray-300
                                                                            rounded
                                                                            transition
                                                                            ease-in-out
                                                                            m-0
                                                                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="date" min="2001-01-01" max="2030-12-31"  autofocus />
                                                                            <x-jet-input-error for='startdate' />
                                                                        </div>


                                                                        <div class="md:w-1/2 md:ml-1">
                                                                            <x-jet-label class="mb-1" for="enddate" value="{{ __('Salary Effective End Date') }}" />
                                                                            <x-jet-input wire:model='enddate' class="form-control
                                                                            block
                                                                            w-full
                                                                            px-3
                                                                            py-1.5
                                                                            text-base
                                                                            font-normal
                                                                            text-black
                                                                            bg-gradient-to-l from-white to-gray-200 opacity-100
                                                                            border border-solid border-gray-300
                                                                            rounded
                                                                            transition
                                                                            ease-in-out
                                                                            m-0
                                                                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="date" min="2001-01-01" max="2030-12-31"  autofocus />
                                                                            <x-jet-input-error for='enddate' />
                                                                        </div>

                                                            </div>
                                                            {{-- end::Salary Effective Date --}}

                                                            {{-- begin::Is Active --}}
                                                            <div class="mb-2">
                                                                <x-jet-label class="mb-1" for="active" value="{{ __('Is It Running Salary?') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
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









                                                        {{-- Submit Button --}}
                                                        <x-buttons.primary wire:target='storeSalary' wire:loading.attr='disabled' type='submit' :disabled='$disabled'>
                                                            {{ __('Confirm for save') }}
                                                        </x-buttons.primary>


                                                    </form>

                                                </div>

                                            </x-slot>

                                            <x-slot name='footer'>
                                                {{-- Cancel Button --}}
                                                <x-jet-secondary-button wire:click="$toggle('addSalaryModal')" :disabled='$disabled'>
                                                    {{ __('Nevermind') }}
                                                </x-jet-secondary-button>
                                            </x-slot>

                                        </x-jet-dialog-modal>
                                         {{-- end::Add Modal --}}

</div>
