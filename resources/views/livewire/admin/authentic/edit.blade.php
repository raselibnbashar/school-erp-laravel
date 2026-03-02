<div>

    @php
    $disabled = $errors->any() || empty($this->val->name) || empty($this->val->email) || empty($this->val->password) || empty($this->val->role) ? true : false;
    @endphp

    {{-- begin::Add User Button --}}



            <button wire:click="openModalToUpdate" wire:loading.attr='disabled' type="button"
                            class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-l-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">

            <i class="fa-solid fa-pen-to-square"></i>
            </button>







    {{-- end::Add User Button --}}




    <x-jet-dialog-modal wire:model='openModal'>

        <x-slot name='title'>
            {{ __('Edit User Form') }}
        </x-slot>

        <x-slot name='content'>
            <div class="w-full mx-auto space-y-4 mt-5 p-4">


                <form wire:submit.prevent='update' class="space-y-4">

                    {{-- begin::Name --}}
                    <div class="mb-3">
                        <x-jet-label class="mb-1" for="val.name" value="{{ __('Name') }}" />
                        <x-jet-input wire:model.debounce.10ms='val.name' id="name" class="form-control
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
                        focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none w-full" type="text" name="name" autofocus />
                        <x-jet-input-error for='val.name' />
                    </div>
                    {{-- end::Name --}}

                    {{-- begin::Email --}}
                    <div class="mb-3">
                        <x-jet-label class="mb-1" for="val.email" value="{{ __('Email') }}" />
                        <x-jet-input wire:model.debounce.10ms='val.email' id="email" class="form-control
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
                        focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none w-full" type="email" name="email" autofocus />
                        <x-jet-input-error for='val.email' />
                    </div>
                    {{-- end::Email --}}

                    {{-- begin::Password --}}
                    <div class="mb-3">
                        <x-jet-label class="mb-1" for="val.plainpass" value="{{ __('Password') }}" />
                        <x-jet-input wire:model.debounce.10ms='val.plainpass' id="password" class="form-control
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
                        focus:text-gray-700 focus:bg-white focus:border-blue-600 focus:outline-none w-full" type="text" name="password" autofocus />
                        <x-jet-input-error for='val.plainpass' />
                    </div>
                    {{-- end::Password --}}

                    {{-- begin::Role --}}
                    <div class="mb-3">
                        <x-jet-label class="mb-1" for="val.role" value="{{ __('Role') }}" />
                        <select wire:model='val.role' id="role" class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300" id="grid-state" name="role">
                            <option value="">Select</option>
                            <option value="Admin">Admin</option>
                            <option value="Editor">Editor</option>
                            <option value="Moderator">Moderator</option>
                          </select>
                    </div>
                    {{-- end::Role --}}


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
