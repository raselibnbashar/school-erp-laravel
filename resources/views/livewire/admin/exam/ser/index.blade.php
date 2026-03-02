<div class="mt-3">
{{-- begin::Search Bar --}}
<div class="flex gap-2 p-2 bg-gray-50 rounded-md shadow-sm overflow-x-auto">

    {{-- Search SID --}}
    <div class="flex-grow">
        <input type="text" wire:model.debounce.300ms="search" placeholder="Search SID"
               class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
    </div>

    {{-- Session --}}
    <div class="flex-grow">
        <select wire:model='session' id="session"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
            <option value="">Select Session</option>
            @foreach ($academysession as $val)
                <option value="{{ $val->year }}">
                    {{ $val->year }}
                    @if ($val->year == now()->year)
                        (Running)
                    @endif
                </option>
            @endforeach
        </select>
    </div>

    {{-- Class --}}
    <div class="flex-grow">
        <select wire:model='class' id="class"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
            <option value="">Select Class</option>
            @foreach ($academyclass as $val)
                <option value="{{ $val->classname }}">{{ $val->classname }}</option>
            @endforeach
        </select>
    </div>

    {{-- Section --}}
    <div class="flex-grow">
        <select wire:model='section' id="section"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
            <option value="">Select Section</option>
            @foreach ($academysection as $val)
                <option value="{{ $val->id }}">{{ $val->sectionnameeng }}</option>
            @endforeach
        </select>
    </div>

    {{-- Exam Term --}}
    <div class="flex-grow">
        <select wire:model='term' id="term"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
            <option value="">Select Term</option>
            @foreach ($examterm as $val)
                <option value="{{ $val->examname }}">
                    {{ $val->examname }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Order Asc --}}
    <div class="flex-grow">
        <select wire:model='orderAsc' id="orderAsc"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
            <option value="1">Asc</option>
            <option value="0">Desc</option>
        </select>
    </div>

    {{-- Per Page --}}
    <div class="flex-grow">
        <select wire:model='perpage' id="perpage"
                class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md">
            <option value="20">20</option>
            <option value="200">200</option>
            <option value="500">500</option>
        </select>
    </div>

</div>
{{-- end::Search Bar --}}

<div class="overflow-x-auto relative shadow-md bg-white rounded-lg mt-4">
    <table class="w-full text-xs text-center text-black">
        <thead class="text-xs text-black font-semibold uppercase border-b border-gray-400 dark:text-white">
            <tr>
                <th scope="col" class="py-2 px-2">ID</th>
                <th scope="col" class="py-2 px-2">Session</th>
                <th scope="col" class="py-2 px-2">Class</th>
                <th scope="col" class="py-2 px-2">Section</th>
                <th scope="col" class="py-2 px-2">SID</th>
                <th scope="col" class="py-2 px-2">Class Roll</th>
                <th scope="col" class="py-2 px-2">Term</th>
                <th scope="col" class="py-2 px-2">Subject</th>
                <th scope="col" class="py-2 px-2">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($studentTermSets as $item)
                <tr class="{{ $loop->even ? 'bg-gray-50' : 'bg-white' }} hover:bg-indigo-100 border-b dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-600">
                    <td class="py-2 px-2">{{ $item->id }}</td>
                    <td class="py-2 px-2">{{ $item->session }}</td>
                    <td class="py-2 px-2">{{ $item->class }}</td>
                    <td class="py-2 px-2">
                         @if ($item->section == 1)
                            N/A
                        @elseif ($item->section == 2)
                            Shimul
                        @elseif ($item->section == 3)
                            Polash
                        
                        @endif
                    </td>
                    <td class="py-2 px-2">{{ $item->sid }}</td>
                    <td class="py-2 px-2">{{ $item->classroll }}</td>
                    <td class="py-2 px-2">{{ $item->term }}</td>
                    <td class="py-2 px-2">{{ $item->subject }}</td>
                    <td class="py-2 px-2">
                        
                        <livewire:admin.exam.ser.delete :studentTermSet="$item" :wire:key="'delete-data-' . $item->id" />
                    </td>
                </tr>
            @empty
        <tr>
            <td class="py-4 text-center" colspan="8">No records found.</td>
        </tr>
    @endforelse
</tbody>
    </table>
    <div class="py-2">
        {{ $studentTermSets->links() }}
    </div>
</div>

</div>