<div>

    <button wire:click="openDeleteModal" type="button"
    class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-r-md border-r border-t border-b border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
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
