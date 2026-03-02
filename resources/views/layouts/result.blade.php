<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="@yield('description')">
        
        <title>@yield('pagetitle')</title>

        <meta name="keywords" content="@yield('keywords')">
        <meta name="author" content="CHILD CARE HIGH SCHOOL">


        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Tiro+Bangla&display=swap" rel="stylesheet">
        <!-- Fonts -->

        <link rel="shortcut icon" href="{{ asset('storage/logo.svg') }}" type="image/x-icon">
        <link rel="stylesheet" media="screen" href="{{ asset('assets/css/all.css') }}">
        <link rel="stylesheet" media="screen" href="{{ asset('front-assets/css/style.css') }}">
        <link rel="stylesheet" media="screen" href="{{ asset('front-assets/css/animate.min.css') }}">
        <link rel="stylesheet" media="screen" href="{{ asset('assets/css/tailwind.min.css') }}">
        <link rel="stylesheet" href="{{ mix('css/app.css') }}">
        <script src="{{ mix('js/app.js') }}" defer></script>

        <script src="{{ asset('test/js/jssor.slider-28.1.0.min.js') }}" type="text/javascript"></script>

       


        <style>

                .tiro-bangla{
                    font-family: 'Tiro Bangla', serif;
                }

        </style>


    @livewireStyles

    </head>
    <body style="background-color: #EEEEEE;">

    {{-- begin:Main Wraper --}}
    <div class="lg:mx-72 bg-white pb-2 rounded-lg shadow-md">

        {{-- begin:Header --}}

        <div class="mx-3.5 my-1">
            <div class="flex justify-center ">
                <a href="{{ url('result') }}">
                    <img width="95" src="{{ asset('storage/logo.svg') }}" alt="logo">
                </a>
            </div>
            <div class="flex justify-center mt-1">
                <a href="{{ url('result') }}">
                    <img width="440" src="{{ asset('storage/school-name.svg') }}" alt="Child Care High School">
                </a>
            </div>
            <p class="text-center text-base text-sm">Baniarchala(Memberbari), Gazipur Sadar, Gazipur, Bangladesh</p>
            <p class="text-center text-blue-600 text-xs">Official Website of Child Care High School: <a href="{{ url('/') }}">
                www.childcarehighschool.com
                </a></p>
        </div>

        {{-- end:Header --}}

       




        <!-- begin:Main Slot -->
        <div class="mx-3.5">


            {{ $slot }}


         </div>
        <!-- end:Main Slot -->


        {{-- @livewire('front.footer') --}}



    </div>
    {{-- begin:Main Wraper --}}

    @livewireScripts

    
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@2.8.2/dist/alpine.min.js" defer></script>
    <script defer src="{{ asset('assets/js/all.js') }}"></script>
   

    </body>
</html>
