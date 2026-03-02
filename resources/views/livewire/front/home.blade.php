{{-- begin::Page Title --}}
@section('pagetitle', 'Child Care High School | Child Care High School in Gazipur')
@section('description', 'Welcome to Child Care High School. Child Care High School" is located at the residence of the Gazipur Sadar Upazila member in Gazipur district')
@section('keywords', 'Child Care High School, CHILD CARE HIGH SCHOOL, Child Care High School in Gazipur, Child Care High School in Bangladesh, Child Care High School in Dhaka, Child Care High School Gazipur, Bagher Bazar, চাইল্ড কেয়ার উচ্চ বিদ্যালয়, চাইল্ড কেয়ার উচ্চ বিদ্যালয় গাজীপুর, চাইল্ড কেয়ার')
{{-- end::Page Title --}}


    {{-- Title Start Here --}}
    {{-- <x-slot name="title">
        {{ __('.:Child Care School a Creative School, Gazipur') }}
    </x-slot> --}}
    {{-- Title End Here --}}



        <div class="w-full">

            {{-- begin::Home Main Carousel --}}
            @livewire('front.home.carousel.carouselmain')
            {{-- end::Home Main Carousel --}}

            {{-- begin::Secondary Content --}}
            @livewire('front.home.sec-content.contentmain')
            {{-- end::Secondary Content --}}

            {{-- begin::Third Content --}}
            @livewire('front.home.third-content.contentmain')
            {{-- end::Third Content --}}





        </div>











