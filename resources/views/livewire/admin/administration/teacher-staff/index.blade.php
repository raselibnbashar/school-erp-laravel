{{-- begin::View --}}
<div class="overflow-x-auto bg-white relative shadow-md rounded-lg opacity-100 mt-8">

    {{-- begin::Search Bar --}}
    {{-- {{ dd($search) }} --}}
    <div class="flex w-full p-3 space-x-2">

        {{-- Search Box --}}
        <div class="w-2/6">
            <input wire:model='search' type="text"
                class="relative w-full px-3 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded shadow-inner outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100"
                placeholder="Search Here...">
        </div>


        {{-- Order Asc --}}
        <div class="relative w-2/6">
            <select wire:model='orderAsc' id=""
                class="relative w-full px-3 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                <option value="1">Asc</option>
                <option value="0">Desc</option>
            </select>
        </div>

        {{-- Per Page--}}
        <div class="relative w-2/6">
            <select wire:model='perpage' id=""
                class="relative w-full px-3 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                <option value="5">5</option>
                <option value="10">10</option>
                <option value="20">20</option>
                <option value="50">50</option>
            </select>
        </div>

    </div>
    {{-- end::Search Bar --}}

    <table class="w-full text-sm text-center  text-black">
        <thead class="text-xs text-black font-semibold uppercase border-b border-gray-200 dark:text-white">
            <tr>
                <th scope="col" class="py-2 px-6">
                    S/N
                </th>
                <th scope="col" class="py-2 px-6">
                    Name
                </th>

                <th scope="col" class="py-2 px-6">
                    Designation
                </th>
                <th scope="col" class="py-2 px-6">
                    Duration of work
                </th>
                <th scope="col" class="py-2 px-6">
                    Mobile
                </th>
                <th scope="col" class="py-2 px-6">
                    Shift (Start-End)
                </th>
                <th scope="col" class="py-2 px-6">
                    Images
                </th>
                <th scope="col" class="py-2 px-6">
                    View
                </th>
                <th scope="col" class="py-2 px-6">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>

            @php
            $i = 1;
            @endphp
            @foreach ($data as $val )

            <tr class="border-b border-gray-200 text-black hover:bg-gray-200">
                <td class="py-1 px-2 font-medium">
                    {{ $i++ }}
                </td>
                <td class="py-1 px-2 font-medium">
                    <b>{{ $val->name }}</b><b class="text-xs text-green-500">[{{ $val->id }}]</b>

                </td>

                <td class="py-1 px-2 font-medium">
                    {{ $val->designation }}
                    <b class="text-green-500 text-xs pl-1">
                        @if ($val->active === 1)
                        Current
                        @else
                        Ex
                        @endif
                    </b>
                </td>

                <td class="py-1 px-2 font-medium">
                    {{ \Carbon\Carbon::parse($val->periodstart)->format('d F, Y') }}
                    -
                    @if(!empty($val->periodend))
                    {{ \Carbon\Carbon::parse($val->periodend)->format('d F, Y') }}
                    @else
                    Until Now
                    @endif
                </td>

                <td class="py-1 px-2 font-medium">
                    {{ $val->mobile }}
                </td>

                <td class="py-1 px-2 font-medium">
                    <b>
                        {{ \Carbon\Carbon::parse($val->shiftstart)->format('h:i a') }}
                        -
                        {{ \Carbon\Carbon::parse($val->shiftend)->format('h:i a') }}
                    </b>
                </td>

                <td class="py-1 px-2 font-medium flex justify-center">
                    <img class="rounded-md" width='30px' src="{{ asset('storage/'.$val->image) }}" alt="no image">
                </td>

                <td class="py-1 px-2 font-medium text-center">

                        <a href="{{ url('teacher-and-staff-profile/'.$val->id) }}">
                            <i class="fa-solid fa-eye">
                                </i></a>


                </td>


                <td class="py-1 px-2 font-medium">
                    <div style="text-align: left;" class="inline-flex rounded-md shadow-sm" role="group">


                        {{-- begin::Add User Button --}}

                        <a href="{{ url('teacher-and-staff-edit/'.$val->id) }}"
                            class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-l-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">

                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>

                        {{-- end::Add User Button --}}



                        <livewire:admin.administration.teacher-staff.delete :val="$val"
                            :wire:key="'delete-data'. now() . $val->id " />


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






