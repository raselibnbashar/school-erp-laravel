<div>
    <button wire:click="openDeleteModal" wire:loading.attr='disabled' type="button"
        class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-r-md border-r border-t border-b border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
        <i class="fa-solid fa-trash-can"></i>
    </button>

    <x-jet-confirmation-modal wire:model="openModal">
        <x-slot name="title">
            {{ __('Delete Subject') }}
        </x-slot>

        <x-slot name="content">
            {{ __('Are you sure you want to delete this subject? Once deleted, all of its resources and data will be permanently removed.') }}
        </x-slot>

        <x-slot name="footer">
            <x-jet-secondary-button wire:click="$toggle('openModal')" wire:loading.attr="disabled">
                {{ __('Cancel') }}
            </x-jet-secondary-button>

            <x-jet-danger-button class="ml-2" wire:click="delete" wire:loading.attr="disabled">
                {{ __('Delete Subject') }}
            </x-jet-danger-button>
        </x-slot>
    </x-jet-confirmation-modal>
</div>
