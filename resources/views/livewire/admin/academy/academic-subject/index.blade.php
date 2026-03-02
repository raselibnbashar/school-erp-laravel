


{{-- begin::View --}}
<div class="overflow-x-auto  relative shadow-md bg-white rounded-lg mt-8">

    {{-- begin::Search Bar --}}
<div class="flex w-full p-3 space-x-2">

    {{-- Search Box --}}
    <div class="w-3/6">
        <input wire:model.debounce.1ms='search' type="text" class="relative w-full px-3 py-3 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded shadow-inner outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100" placeholder="Search Here...">
    </div>

    {{-- Filter Year --}}
    <div class="relative w-1/6">
        <select wire:model='filterYear' class="relative w-full px-3 py-3 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
            <option value="">All Years</option>
            @foreach($academicSessions as $session)
                <option value="{{ $session->year }}">{{ $session->year }}</option>
            @endforeach
        </select>
    </div>

    {{-- Filter Class --}}
    <div class="relative w-1/6">
        <select wire:model='filterClass' class="relative w-full px-3 py-3 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
            <option value="">All Classes</option>
            @foreach($academicClasses as $class)
                <option value="{{ $class->classname }}">{{ $class->classname }}</option>
            @endforeach
        </select>
    </div>

    {{-- Order Asc --}}
    <div class="relative w-1/6">
        <select wire:model='orderAsc' id="" class="relative w-full px-3 py-3 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
            <option value="1">Asc</option>
            <option value="0">Desc</option>
        </select>
    </div>

    {{-- Per Page--}}
     <div class="relative w-1/6">
        <select wire:model='perpage' id="" class="relative w-full px-3 py-3 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
            <option value="5">5</option>
            <option value="10">10</option>
            <option value="20">20</option>
            <option value="500">All</option>
        </select>
    </div>

</div>
{{-- end::Search Bar --}}



    <table class="w-full text-sm text-center  text-black">
        <thead class="text-xs text-black font-semibold uppercase border-b border-gray-400 dark:text-white">
            <tr>
                <th scope="col" class="py-3 px-6">
                    Academic Year
                </th>
                <th scope="col" class="py-3 px-6">
                    Class
                </th>
                <th scope="col" class="py-3 px-6">
                    Group
                </th>
                <th scope="col" class="py-3 px-6">
                    Subject Name
                </th>
                <th scope="col" class="py-3 px-6">
                    Subject Code
                </th>
                <th scope="col" class="py-3 px-6">
                    Optional
                </th>
                <th scope="col" class="py-3 px-6">
                    Type
                </th>
                <th scope="col" class="py-3 px-6">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>

            @foreach ($data as $val )
            <tr class="border-b border-gray-400 text-black hover:bg-gray-400">
                <td class="py-2 px-6 font-medium">
                    {{ $val->academicyear }}
                </td>
                <td class="py-2 px-6 font-medium">
                    {{ $val->classname }}
                </td>
                <td class="py-2 px-6 font-medium">
                    {{ $val->groupname }}
                </td>
                <td class="py-2 px-6 font-medium">
                    {{ $val->subjectname }}
                </td>

                <td class="py-2 px-6 font-medium">
                    {{ $val->subjectcode }}
                </td>

                <td class="py-2 px-6 font-medium">
                    {{ $val->optional_subject ? 'Yes' : 'No' }}
                </td>

                <td class="py-2 px-6 font-medium">
                    @if($val->is_combined_parent)
                        <span class="bg-green-500 text-white text-xs font-semibold mr-2 px-2.5 py-0.5 rounded">Parent</span>
                    @elseif($val->combined_subject_id)
                        <span class="bg-blue-500 text-white text-xs font-semibold mr-2 px-2.5 py-0.5 rounded">Child of {{ $val->parentSubject->subjectname ?? 'N/A' }}</span>
                    @else
                        <span class="bg-gray-500 text-white text-xs font-semibold mr-2 px-2.5 py-0.5 rounded">Regular</span>
                    @endif
                </td>

                <td class="py-2 px-6 font-medium">
                    <div style="text-align: left;" class="inline-flex rounded-md shadow-sm" role="group">

                        <livewire:admin.academy.academic-subject.edit :val="$val" :wire:key="'edit-data-'.$val->id" />

                        <livewire:admin.academy.academic-subject.delete :val="$val" :wire:key="'delete-data-'.$val->id" />

                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="opacity-75 bg-gradient-to-l from-white to-gray-300 border-gray-400 w-full text-white">
        {{ $data->links() }}
    </div>

</div>
{{-- end::View --}}
