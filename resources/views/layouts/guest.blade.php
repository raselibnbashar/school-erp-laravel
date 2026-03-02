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


    <link rel="stylesheet" href="{{ mix('css/app.css') }}">

    <script src="{{ mix('js/app.js') }}" defer></script>


    <!-- Styles -->
    @livewireStyles


</head>

<body class="">

    <!-- begin::particles.js container -->
    <div class="fixed " style="background-color: #000080;" id="particles-js"></div>
    <!-- end::particles.js container -->


    <!-- begin::Main Div -->
    <div class="flex">

        {{-- @livewire('admin.navbar.secondary') --}}
        <!-- begin::Body -->
        <div style="" class="relative w-full">
            <div class="flex justify-center">
                        {{-- <div style="width: 5%"></div> --}}
                        <div style="width: 90%">
                            {{ $slot }}
                        </div>
                        {{-- <div style="width: 5%"></div> --}}

            </div>
        </div>
        <!-- end::Body -->
    </div>
    <!-- end::Main Div -->







    @stack('modals')

    @livewireScripts
    <script src="https://cdn.jsdelivr.net/gh/livewire/turbolinks@v0.1.x/dist/livewire-turbolinks.js"
        data-turbolinks-eval="false" data-turbo-eval="false"></script>

 <!-- begin::scripts -->
 <script defer src="{{ asset('assets/js/particles.js') }}"></script>
 <script defer src="{{ asset('assets/js/all.js') }}"></script>
 <script defer src="{{ asset('assets/js/app.js') }}"></script>
 {{-- <script defer src="{{ asset('assets/js/alpinejs.min.js') }}"></script> --}}




 <script>
     var count_particles, stats, update;
     stats = new Stats;
     stats.setMode(0);
     stats.domElement.style.position = 'absolute';
     stats.domElement.style.left = '0px';
     stats.domElement.style.top = '0px';
     document.body.appendChild(stats.domElement);
     count_particles = document.querySelector('.js-count-particles');
     update = function() {
         stats.begin();
         stats.end();
         if (window.pJSDom[0].pJS.particles && window.pJSDom[0].pJS.particles.array) {
             count_particles.innerText = window.pJSDom[0].pJS.particles.array.length;
         }
         requestAnimationFrame(update);
     };
     requestAnimationFrame(update);
 </script>

 <script type="text/javascript">
 document.addEventListener("turbolinks:load", function() { window.livewire.start() });
     const audio = new Audio();
     audio.src = "{{ asset('assets/sounds/click.mp3') }}";
 </script>

 <!-- end::scripts -->
</body>

</html>
