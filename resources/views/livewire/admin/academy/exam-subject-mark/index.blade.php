


{{-- begin::View --}}
<div class="overflow-x-auto relative shadow-md bg-white rounded-lg mt-4">

    {{-- begin::Search Bar --}}
<div class="flex w-full p-1 space-x-2">


    {{-- Session --}}
    <div class="relative w-1/5">
        <select wire:model='session' id="" class="relative w-full px-3 py-1 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
            <option value="">Select Session</option>
            @foreach ($academysession as $val)
                <option value="{{ $val->year }}">
                    {{ $val->year }}
                    @if ($val->year == now()->year)
                    (Session Running)
                    @endif
                </option>
            @endforeach
        </select>
    </div>

    {{-- class --}}
    <div class="relative w-1/5">
        <select wire:model='class' id="" class="relative w-full px-3 py-1 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
            <option value="">Select Class</option>
            @foreach ($academyclass as $val)
            <option value="{{ $val->classname }}">{{ $val->classname }}</option>
            @endforeach
        </select>
    </div>

    {{-- Exam Term --}}
    <div class="relative w-1/5">
        <select wire:model='term' id="" class="relative w-full px-3 py-1 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
            <option value="">Select Term</option>
            @foreach ($examterm as $val)
                <option value="{{ $val->examname }}">
                    {{ $val->examname }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Order Asc --}}
    <div class="relative w-1/5">
        <select wire:model='orderAsc' id="" class="relative w-full px-1 py-1 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
            <option value="1">Asc</option>
            <option value="0">Desc</option>
        </select>
    </div>

    {{-- Per Page--}}
     <div class="relative w-1/5">
        <select wire:model='perpage' id="" class="relative w-full px-1 py-1 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
            <option value="5">5</option>
            <option value="10">10</option>
            <option value="20">20</option>
            <option value="500">All</option>
        </select>
    </div>

</div>
{{-- end::Search Bar --}}



    <table class="w-full text-xs text-center  text-black">
        <thead class="text-xs text-black font-semibold uppercase border-b border-gray-400 dark:text-white">
            <tr>
                <th scope="col" style="width: 9%;" class="py-1 px-1">
                    Session
                </th>
                <th scope="col" style="width: 9%;" class="py-1 px-1">
                    Class
                </th>
                <th scope="col" style="width: 19%;" class="py-1 px-1">
                    Term
                </th>
                <th scope="col" style="width: 9%;" class="py-1 px-1">
                    Subject
                </th>
                <th scope="col" style="width: 9%;" class="py-1 px-1">
                    Cr. Marks
                </th>
                <th scope="col" style="width: 9%;" class="py-1 px-1">
                    MCQ Marks
                </th>
                <th scope="col" style="width: 9%;" class="py-1 px-1">
                    Pr. Marks
                </th>
                <th scope="col" style="width: 9%;" class="py-1 px-1">
                    Ass. Marks
                </th>
                <th scope="col" style="width: 9%;" class="py-1 px-1">
                    Total Mark
                </th>
                <th scope="col" style="width: 9%;" class="py-1 px-1">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>

            @foreach ($data as $val )
            <tr class="border-b border-gray-400 text-black hover:bg-gray-100">
                <td class="px-1 font-medium">
                    {{ $val->session }}
                </td>

                <td class="px-1 font-medium">
                     <b class="text-red-500">{{ $val->class }}</b>
                </td>

                <td class="px-1 font-medium">
                    {{ $val->examname }}
                </td>

                <td class="px-1 font-medium">
                    {{ $val->subjectname }} <b>({{ $val->subjectcode }})</b>
                </td>

                <td class="px-1 font-medium">
                    {{ $val->subjectmark }} <b class="text-green-500">({{ $val->subjectpassmark }})</b>
                </td>

                <td class="px-1 font-medium">
                    {{ $val->objectivemark }} <b class="text-green-500">({{ $val->objectivepassmark }})</b>
                </td>

                <td class="px-1 font-medium">
                    {{ $val->practicalmark }} <b class="text-green-500">({{ $val->practicalpassmark }})</b>
                </td>

                <td class="px-1 font-medium">
                    {{ $val->assesmentmark }} <b class="text-green-500">({{ $val->assesmentpassmark }})</b>
                </td>

                <td class="px-1 font-medium">
                    <b class="text-red-500">{{ $val->totalmark }}</b>
                </td>


                <td class="px-1 font-medium">
                    <div style="text-align: left;" class="inline-flex rounded-md shadow-sm" role="group">

                        
                        <livewire:admin.academy.exam-subject-mark.delete :val="$val" :wire:key="'delete-data'. now() . $val->id " />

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


