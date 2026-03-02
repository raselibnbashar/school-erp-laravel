


{{-- begin::View --}}
<div class="overflow-x-auto  relative shadow-md bg-white rounded-lg mt-8">

    {{-- begin::Search Bar --}}
<div class="flex w-full p-3 space-x-2">

    {{-- Search Box --}}
    <div class="w-4/6">

        <input wire:model.debounce.1ms='search' type="text" class="relative w-full px-3 py-3 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded shadow-inner outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100" placeholder="Search Here...">
    </div>

    {{-- Order By --}}
     {{-- <div class="relative w-1/6">
        <select wire:model='academicyear' id="" class="relative w-full px-3 py-3 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
            <option value="2022">2022</option>
            <option value="2021">2021</option>
            <option value="2020">2020</option>
        </select>
    </div> --}}

    {{-- Order Asc --}}
    <div class="relative w-2/6">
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
                    Exam Term
                </th>
                <th scope="col" class="py-3 px-6">
                    Class
                </th>
                <th scope="col" class="py-3 px-6">
                    Exam Subject
                </th>
                <th scope="col" class="py-3 px-6">
                    Exam Date
                </th>
                <th scope="col" class="py-3 px-6">
                    Exam Start Time
                </th>
                <th scope="col" class="py-3 px-6">
                    Exam End Time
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
                    {{ $val->term }}
                </td>

                <td class="py-2 px-6 font-medium">
                    {{ $val->class }}
                </td>

                <td class="py-2 px-6 font-medium">
                    {{ $val->subjectname }} <b class="text-red-500"> ({{ $val->subjectcode }})</b>
                </td>
                <td class="py-2 px-6 font-medium">
                    {{-- {{ $val->date }} <b class="text-red-500"> ({{ $val->day }})</b> --}}
                    {{-- {{ $val->date->format('l Y-m-d') }} --}}
                    {{ Carbon\Carbon::parse($val->date)->format('l, jS F, Y') }}
                </td>
                <td class="py-2 px-6 font-medium">
                    {{ $val->starttime }}
                </td>

                <td class="py-2 px-6 font-medium">
                    {{ $val->endtime }}
                </td>


                <td class="py-2 px-6 font-medium">
                    <div style="text-align: left;" class="inline-flex rounded-md shadow-sm" role="group">

                        <livewire:admin.academy.exam-routine.edit :val="$val" :wire:key="'edit-data'. now() . $val->id " />



                        <livewire:admin.academy.exam-routine.delete :val="$val" :wire:key="'delete-data'. now() . $val->id " />


                    </div>
                </td>
            </tr>
            @endforeach


        </tbody>
    </table>
    <div class="bg-white border-gray-400 w-full text-white">
        {{ $data->links() }}
    </div>

</div>
{{-- end::View --}}
{{--
<div>
   {{-- @foreach ($academicsubject as $val )
       {{ $val->subjectname }} -
       {{ $val->subjectcode }}
   @endforeach --}}

   {{-- @php
       dd($data);
   @endphp --}}

{{-- </div> --}}


