<div>

    @php
    $disabled = $errors->any() || empty($this->val->class) || empty($this->val->group) || empty($this->val->section) || empty($this->val->shiftname) ? true : false;
    @endphp

    {{-- begin::Add User Button --}}

            <button wire:click="openModalToUpdate" wire:loading.attr='disabled' type="button"
                            class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-l-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">

            <i class="fa-solid fa-pen-to-square"></i>
            </button>

    {{-- end::Add User Button --}}




    <x-jet-dialog-modal wire:model='openModal'>

        <x-slot name='title'>
            {{ __('Section Name Edit') }}
        </x-slot>

        <x-slot name='content'>
            <div class="w-full mx-auto space-y-4 mt-5 p-4">


                <form wire:submit.prevent='update' class="space-y-4">

                    {{-- begin::Class Name --}}
                    <div class="mb-3">
                        <x-jet-label class="mb-1" for="val.class" value="{{ __('Class Name') }}" />
                        <select wire:model='val.class' class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300" id="grid-state" name="role">
                            <option value="">Select Class Name</option>
                            @foreach ($academyclass as $val)
                            <option value="{{ $val->classname }}">{{ $val->classname }}</option>
                            @endforeach
                          </select>
                    </div>
                    {{-- end::Class Name --}}

                    {{-- begin::Group Name --}}
                    <div class="mb-3">
                        <x-jet-label class="mb-1" for="val.group" value="{{ __('Group Name') }}" />
                        <select wire:model='val.group' class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300" id="grid-state" name="role">
                            <option value="">Select Group Name</option>
                            @foreach ($academygroup as $val)
                            <option value="{{ $val->groupname }}">{{ $val->groupname }}</option>
                            @endforeach
                          </select>
                    </div>
                    {{-- end::Group Name --}}

                    {{-- begin::Section Name --}}
                    <div class="mb-3">
                        <x-jet-label class="mb-1" for="val.section" value="{{ __('Section Name') }}" />
                        <select wire:model='val.section' class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300" id="grid-state" name="role">
                            <option value="">Select Section Name</option>
                            @foreach ($academysection as $val)
                            <option value="{{ $val->sectionnameeng }}">{{ $val->sectionnameeng }}</option>
                            @endforeach
                          </select>
                    </div>
                    {{-- end::Section Name --}}

                    {{-- begin::Shift Name --}}
                    <div class="mb-3">
                        <x-jet-label class="mb-1" for="val.shiftname" value="{{ __('Shift Name') }}" />
                        <select wire:model='val.shiftname' class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300" id="grid-state" name="role">
                            <option value="">Select Shift Name</option>
                            @foreach ($academyshift as $val)
                            <option value="{{ $val->shift }}">{{ $val->shift }}</option>
                            @endforeach
                          </select>
                    </div>
                    {{-- end::Shift Name --}}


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
