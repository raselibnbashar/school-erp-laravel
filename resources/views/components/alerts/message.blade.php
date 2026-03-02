@if (session()->has('success'))
<div class="flex items-center space-x-2 text-green-500" x-data="{open: true}" x-init="setTimeout(() => {open = false}, 5000)" x-show="open" x-transition:enter="transition duration-500 transform ease-out" x-transition:enter-start="opacity-1" x-transition:leave="transition duration-500 transform ease-in" x-transition:leave-end="opacity-0">
    <i class="fa-solid fa-square-check text-green-500"></i>
    <span>
        {{ session('success') }}
    </span>
</div>
@endif
