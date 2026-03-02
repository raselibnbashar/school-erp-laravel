{{-- begin::Page Title --}}
@section('pagetitle', 'Notice of Child Care High School')
@section('description', 'Notice of Child Care High School')
@section('keywords', 'Child Care High School, CHILD CARE HIGH SCHOOL, Child Care High School in Gazipur, Child Care High School in Bangladesh, Child Care High School in Dhaka, Child Care High School Gazipur, Bagher Bazar, চাইল্ড কেয়ার উচ্চ বিদ্যালয়, চাইল্ড কেয়ার উচ্চ বিদ্যালয় গাজীপুর, চাইল্ড কেয়ার, নোটিস')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('notice-active', 'navy')
{{-- end::Page Select Color --}}

<div>
    {{-- begin::Header --}}
    <div style="height:72px;" class="bg-pink-smart relative">
        <span style="font-family: consolas;" class="absolute text-4xl leading-8 font-bold text-white bottom-0">Notice</span>
    </div>
    {{-- end::Header --}}

   <div>
       {{-- begin::View --}}
<div class="overflow-x-auto bg-white relative shadow-md rounded-lg opacity-100 mt-8">


    <table class="w-full text-sm text-center  text-black">
        <thead class="text-xs text-black font-semibold uppercase border-b border-gray-200 dark:text-white">
            <tr>
                <th scope="col" class="py-2 px-6">
                    S/N
                </th>
                <th scope="col" class="py-2 px-6">
                    Title
                </th>
                

                <th scope="col" class="py-2 px-6">
                   Publish Date
                </th>

                <th scope="col" class="py-2 px-6">
                    Download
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
                
                <td class="py-1 px-2 text-center font-medium ">
                    {{ $val->title }}
                </td>

                <td class="py-1 px-2 text-center font-medium ">
                   
                     {{ Carbon\Carbon::parse($val->updated_at)->format('Y-m-d h:i:s A') }}
                </td>

                
                <td class="py-1 px-2 font-medium">
                    @if ($val->file)
                        <a href="{{ asset('storage/' . $val->file) }}" target="_blank" class="text-pink-modify hover:underline text-4xl">
                            <i class="fa-solid fa-file-pdf"></i>
                        </a>
                    @else
                        No PDF Available
                    @endif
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

   </div>

</div>
