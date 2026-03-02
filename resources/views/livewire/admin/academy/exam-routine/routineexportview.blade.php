{{-- begin::Page Title --}}
@section('pagetitle', 'Exam Routine View & Export')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('erev-active', '#4f46e5')
{{-- end::Page Select Color --}}


{{-- begin::Main Page Wrapper --}}
<div style="width: 90%">


    {{-- begin::Page Section --}}
    <div class="w-full">

        {{-- begin::Title --}}
        <div class="flex justify-center mb-1">
            <span class="text-xl antialiased font-consola">
                Exam Routine View & Export
            </span>
        </div>
        {{-- end::Title --}}

        {{-- begin::Group Button --}}
        <div class="flex justify-between">

            {{-- begin::Add User Button --}}
            <div>
                <div class="inline-flex rounded-md shadow-sm" role="group">

                    <a href="{{ route('exam-routine-manage') }}">
                        <button type="button"
                        class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                        <i class="fa-solid fa-chevron-left mr-1"></i> Back
                    </button>
                    </a>
                </div>
            </div>
            {{-- end::Add User Button --}}

            {{-- begin::Add User Button --}}
            {{-- <div>
                <div class="inline-flex rounded-md shadow-sm" role="group">

                    <a href="{{ route('exam-routine-export') }}">
                        <button type="button"
                        class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                        View
                    </button>
                    </a>
                </div>
            </div>
            end::Add User Button --}}


            {{-- begin::Add User Button --}}
            <div>
                <div class="inline-flex rounded-md shadow-sm" role="group">

                        <button wire:click="exportSelected" type="button"
                        class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                        <i class="fa-solid fa-cloud-arrow-down mr-1"></i> Download
                    </button>

                </div>
            </div>
            {{-- end::Add User Button --}}



        </div>
        {{-- end::Group Button --}}

        {{-- begin::Index View --}}

        {{-- begin::View --}}
<div class="overflow-x-auto  relative shadow-md bg-white rounded-lg mt-8">

    {{-- begin::Search Bar --}}
<div class="flex w-full p-3 space-x-2">

    {{-- Search Box --}}
    <div class="w-4/6">

        <input wire:model.debounce.1ms='search' type="text" class="relative w-full px-3 py-3 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded shadow-inner outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100" placeholder="Search Here...">
    </div>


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
                    Exam Term Name
                </th>

                <th scope="col" class="py-3 text-right px-6">
                    Select Routine
                </th>
            </tr>
        </thead>
        <tbody>


            <tr class="border-b border-gray-400 text-black hover:bg-gray-400">

                <td class="py-2 px-6 font-medium">

                    <select wire:model='checked'>
                        <option value="">Select Term</option>
                        @foreach ($data as $key => $val )
                        <option value="{{ $val->id }}">{{ $val->examname }}</option>
                        @endforeach
                    </select>
                </td>






            </tr>


           <tr>
               <td>
                   @php
                        if (!function_exists('str_ordinal')) {
    /**
     * Append an ordinal indicator to a numeric value.
     *
     * @param  string|int $value
     * @param  bool $superscript
     * @return string
     */
    function str_ordinal($value, $superscript = false)
    {
        $number = abs($value);

        if (class_exists('NumberFormatter')) {
            $nf = new \NumberFormatter('en_US', \NumberFormatter::ORDINAL);
            $ordinalized = $superscript ?
                number_format($number) .
                '<sup>' .
                substr($nf->format($number), -2) .
                '</sup>' :
                $nf->format($number);

            return $ordinalized;
        }


        $indicators = ['th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th'];

        $suffix = $superscript ? '<sup>' . $indicators[$number % 10] . '</sup>' : $indicators[$number % 10];
        if ($number % 100 >= 11 && $number % 100 <= 13) {
            $suffix = $superscript ? '<sup>th</sup>' : 'th';
        }

        return number_format($number) . $suffix;
    }
}
                   @endphp
                  {!! str_ordinal(1, true) !!} <br>
               </td>
           </tr>

        </tbody>
    </table>
    <div class="opacity-75 bg-gradient-to-l from-white to-gray-300 border-gray-400 w-full text-white">
        {{-- {{ $data->links() }} --}}
    </div>

</div>
{{-- end::View --}}

        {{-- end::Index View --}}


    </div>
    {{-- end::Page Section --}}

</div>
{{-- end::Main Page Wrapper --}}

