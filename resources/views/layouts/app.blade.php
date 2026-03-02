<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="turbolinks-cache-control" content="no-cache">
    <title>@yield('pagetitle')</title>

    <link rel="shortcut icon" href="{{ asset('storage/logo.svg') }}" type="image/x-icon">
    <link rel="stylesheet" media="screen" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" media="screen" href="{{ asset('assets/css/tailwind.min.css') }}">
    <link rel="stylesheet" media="screen" href="{{ asset('assets/css/all.css') }}">
    <link rel="stylesheet" media="screen" href="{{ asset('front-assets/css/animate.min.css') }}">


    <style>
    @font-face {
        font-family: 'SolaimanLipi';
        src: url('/fonts/SolaimanLipi.ttf') format('truetype');
        font-weight: normal;
        font-style: normal;
    }

    .banglaSolaiman {
        font-family: 'SolaimanLipi', Arial, sans-serif;
    }
    </style>

    <link rel="stylesheet" href="{{ mix('css/app.css') }}">


    <script src="{{ mix('js/app.js') }}" defer></script>





    <!-- Styles -->
    @livewireStyles


</head>

<body onload="setbackground();">

    <!-- begin::particles.js container -->
    <div class="fixed"></div>
    <!-- end::particles.js container -->
    @livewire('admin.navbar.primary')

    <!-- begin::Main Div -->
    <div class="flex mt-4">

        <!-- begin::Body -->
        <div style="padding-top: 55px" class="relative w-full">
            <div class="flex justify-center">
                <!-- begin::Main Slot -->
                {{ $slot }}
                <!-- end::Main Slot -->
            </div>
        </div>
        <!-- end::Body -->

    </div>
    <!-- end::Main Div -->


    @stack('modals')

    @livewireScripts
    @stack('script')
    @stack('extramarks-scripts')

    <script src="https://cdn.jsdelivr.net/gh/livewire/turbolinks@v0.1.x/dist/livewire-turbolinks.js"
        data-turbolinks-eval="false" data-turbo-eval="false"></script>


    {{-- Top Nav --}}

    <script>

    </script>



    <!-- begin::scripts -->

    <script defer src="{{ asset('assets/js/flowbite.js') }}"></script>
    <script defer src="{{ asset('assets/js/all.js') }}"></script>
    <script defer src="{{ asset('assets/js/app.js') }}"></script>
    {{-- <script defer src="{{ asset('assets/js/alpinejs.min.js') }}"></script> --}}
    {{-- <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script> --}}




    <script type="text/javascript">
    document.addEventListener("turbolinks:load", function() {
        window.livewire.start()
    });
    const audio = new Audio();
    audio.src = "{{ asset('assets/sounds/click.mp3') }}";



    document.addEventListener('DOMContentLoaded', () => {
        window.addEventListener('open-pdf-download', event => {
            const url = event.detail.url;
            const link = document.createElement('a');
            link.href = url;
            link.target = '_blank';
            link.rel = 'noopener';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    });
    </script>




    <!-- end::scripts -->
</body>

</html>