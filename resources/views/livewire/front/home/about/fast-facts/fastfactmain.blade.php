{{-- begin::Page Title --}}
@section('pagetitle', 'Fast Facts of Child Care High School')
@section('description', 'Fast Facts of Child Care High School')
@section('keywords', 'Child Care High School, CHILD CARE HIGH SCHOOL, Child Care High School in Gazipur, Child Care High School in Bangladesh, Child Care High School in Dhaka, Child Care High School Gazipur, Bagher Bazar, চাইল্ড কেয়ার উচ্চ বিদ্যালয়, চাইল্ড কেয়ার উচ্চ বিদ্যালয় গাজীপুর, চাইল্ড কেয়ার')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('fast-facts-active', '#99e')
{{-- end::Page Select Color --}}

<div>
    {{-- begin::Header --}}
    <div style="height:72px;" class="bg-pink-smart relative">
        <span style="font-family: consolas;" class="absolute text-4xl leading-8 font-bold text-white bottom-0">Fast Facts</span>
    </div>
    {{-- end::Header --}}

    <div class="flex md:flex flex-wrap mt-4">

        @foreach ($data as $value)
        <div class="w-1/2 md:w-3/12 p-6">
            <img src="{{ asset('storage/'.$value->image) }}" alt="">
        </div>
        @endforeach

    </div>

</div>
