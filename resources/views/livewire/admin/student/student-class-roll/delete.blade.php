<div>

   
    <button wire:click="openDeleteModal" type="button" class="ml-3 py-1 px-2 text-sm font-medium text-red-500 bg-transparent rounded-md hover:bg-red-500 hover:text-white focus:z-10 focus:ring-2 focus:ring-red-500 focus:bg-red-500 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-red-600 dark:focus:bg-red-600">
        <i class="fa-solid fa-trash-can"></i>
                                        </button>


<x-jet-dialog-modal style="margin-top: 20px;" wire:model='openModal'>
    <input hidden wire:model="aid">
    {{-- Title --}}
    <x-slot name="title">
        <span><b class="text-red-500">* Caution!</b><b class="text-green-500"> Delete,</b> Be Carefully.</span>
    </x-slot>

    {{-- Content --}}
    <x-slot name="content">
        {{ __("Are you sure want to delete?") }}

    </x-slot>

    {{-- Footer --}}
    <x-slot name="footer">
        {{-- Cancel Button --}}
        <x-jet-secondary-button wire:click="$toggle('openModal')" >
            {{ __('Nevermind') }}
        </x-jet-secondary-button>

        {{-- Delete Button --}}
        <x-jet-danger-button class="ml-1" wire:click="delete({{ $aid }})" wire:loading.attr='disabled' >
            {{ __('Delete') }}
        </x-jet-danger-button>



    </x-slot>


</x-jet-dialog-modal>


</div>
