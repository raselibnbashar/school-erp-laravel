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

        {{-- begin::Main Slider Function --}}
        <script type="text/javascript">
            window.jssor_1_slider_init = function() {

                var jssor_1_SlideoTransitions = [
                [{b:-1,d:1,ls:0.5},{b:0,d:1000,y:5,e:{y:6}}],
                [{b:-1,d:1,ls:0.5},{b:200,d:1000,y:25,e:{y:6}}],
                [{b:-1,d:1,ls:0.5},{b:400,d:1000,y:45,e:{y:6}}],
                [{b:-1,d:1,ls:0.5},{b:600,d:1000,y:65,e:{y:6}}],
                [{b:-1,d:1,ls:0.5},{b:800,d:1000,y:85,e:{y:6}}],
                [{b:-1,d:1,ls:0.5},{b:500,d:1000,y:195,e:{y:6}}],
                [{b:0,d:2000,y:30,e:{y:3}}],
                [{b:-1,d:1,rY:-15,tZ:100},{b:0,d:1500,y:30,o:1,e:{y:3}}],
                [{b:-1,d:1,rY:-15,tZ:-100},{b:0,d:1500,y:100,o:0.8,e:{y:3}}],
                [{b:500,d:1500,o:1}],
                [{b:0,d:1000,y:380,e:{y:6}}],
                [{b:300,d:1000,x:80,e:{x:6}}],
                [{b:300,d:1000,x:330,e:{x:6}}],
                [{b:-1,d:1,r:-110,sX:5,sY:5},{b:0,d:2000,o:1,r:-20,sX:1,sY:1,e:{o:6,r:6,sX:6,sY:6}}],
                [{b:0,d:600,x:150,o:0.5,e:{x:6}}],
                [{b:0,d:600,x:1140,o:0.6,e:{x:6}}],
                [{b:-1,d:1,sX:5,sY:5},{b:600,d:600,o:1,sX:1,sY:1,e:{sX:3,sY:3}}]
                ];

                var jssor_1_options = {
                $AutoPlay: 1,
                $LazyLoading: 1,
                $CaptionSliderOptions: {
                    $Class: $JssorCaptionSlideo$,
                    $Transitions: jssor_1_SlideoTransitions
                },
                $ArrowNavigatorOptions: {
                    $Class: $JssorArrowNavigator$
                },
                $BulletNavigatorOptions: {
                    $Class: $JssorBulletNavigator$,
                    $SpacingX: 20,
                    $SpacingY: 20
                }
                };

                var jssor_1_slider = new $JssorSlider$("jssor_1", jssor_1_options);

                /*#region responsive code begin*/

                var MAX_WIDTH = 1600;

                function ScaleSlider() {
                    var containerElement = jssor_1_slider.$Elmt.parentNode;
                    var containerWidth = containerElement.clientWidth;

                    if (containerWidth) {

                        var expectedWidth = Math.min(MAX_WIDTH || containerWidth, containerWidth);

                        jssor_1_slider.$ScaleWidth(expectedWidth);
                    }
                    else {
                        window.setTimeout(ScaleSlider, 40);
                    }
                }

                ScaleSlider();

                $Jssor$.$AddEvent(window, "load", ScaleSlider);
                $Jssor$.$AddEvent(window, "resize", ScaleSlider);
                $Jssor$.$AddEvent(window, "orientationchange", ScaleSlider);
                /*#endregion responsive code end*/
            };
        </script>
        {{-- end::Main Slider Function --}}

        {{-- begin::Second Slider Function --}}
        <script type="text/javascript">
            window.jssor_2_slider_init = function() {

                var jssor_2_SlideshowTransitions = [
                {$Duration:500,$Delay:12,$Cols:10,$Rows:5,$Opacity:2,$Clip:15,$SlideOut:true,$Formation:$JssorSlideshowFormations$.$FormationStraightStairs,$Assembly:2049,$Easing:$Jease$.$OutQuad},
                {$Duration:500,$Delay:40,$Cols:10,$Rows:5,$Opacity:2,$Clip:15,$SlideOut:true,$Easing:$Jease$.$OutQuad},
                {$Duration:1000,x:-0.2,$Delay:20,$Cols:16,$SlideOut:true,$Formation:$JssorSlideshowFormations$.$FormationStraight,$Assembly:260,$Easing:{$Left:$Jease$.$InOutExpo,$Opacity:$Jease$.$InOutQuad},$Opacity:2,$Outside:true,$Round:{$Top:0.5}},
                {$Duration:1600,y:-1,$Delay:40,$Cols:24,$SlideOut:true,$Formation:$JssorSlideshowFormations$.$FormationStraight,$Easing:$Jease$.$OutJump,$Round:{$Top:1.5}},
                {$Duration:1200,x:0.2,y:-0.1,$Delay:16,$Cols:10,$Rows:5,$Opacity:2,$Clip:15,$During:{$Left:[0.3,0.7],$Top:[0.3,0.7]},$Formation:$JssorSlideshowFormations$.$FormationStraightStairs,$Assembly:260,$Easing:{$Left:$Jease$.$InWave,$Top:$Jease$.$InWave,$Clip:$Jease$.$OutQuad},$Round:{$Left:1.3,$Top:2.5}},
                {$Duration:1500,x:0.3,y:-0.3,$Delay:20,$Cols:10,$Rows:5,$Opacity:2,$Clip:15,$During:{$Left:[0.2,0.8],$Top:[0.2,0.8]},$Formation:$JssorSlideshowFormations$.$FormationStraightStairs,$Assembly:260,$Easing:{$Left:$Jease$.$InJump,$Top:$Jease$.$InJump,$Clip:$Jease$.$OutQuad},$Round:{$Left:0.8,$Top:2.5}},
                {$Duration:1500,x:0.3,y:-0.3,$Delay:20,$Cols:10,$Rows:5,$Opacity:2,$Clip:15,$During:{$Left:[0.1,0.9],$Top:[0.1,0.9]},$SlideOut:true,$Formation:$JssorSlideshowFormations$.$FormationStraightStairs,$Assembly:260,$Easing:{$Left:$Jease$.$InJump,$Top:$Jease$.$InJump,$Clip:$Jease$.$OutQuad},$Round:{$Left:0.8,$Top:2.5}}
                ];

                var jssor_2_options = {
                $AutoPlay: 1,
                $SlideshowOptions: {
                    $Class: $JssorSlideshowRunner$,
                    $Transitions: jssor_2_SlideshowTransitions,
                    $TransitionsOrder: 1
                },
                $ArrowNavigatorOptions: {
                    $Class: $JssorArrowNavigator$
                },
                $BulletNavigatorOptions: {
                    $Class: $JssorBulletNavigator$,
                    $SpacingX: 16,
                    $SpacingY: 16
                }
                };

                var jssor_2_slider = new $JssorSlider$("jssor_2", jssor_2_options);

                /*#region responsive code begin*/

                var MAX_WIDTH = 690;

                function ScaleSlider() {
                    var containerElement = jssor_2_slider.$Elmt.parentNode;
                    var containerWidth = containerElement.clientWidth;

                    if (containerWidth) {

                        var expectedWidth = Math.min(MAX_WIDTH || containerWidth, containerWidth);

                        jssor_2_slider.$ScaleWidth(expectedWidth);
                    }
                    else {
                        window.setTimeout(ScaleSlider, 50);
                    }
                }

                ScaleSlider();

                $Jssor$.$AddEvent(window, "load", ScaleSlider);
                $Jssor$.$AddEvent(window, "resize", ScaleSlider);
                $Jssor$.$AddEvent(window, "orientationchange", ScaleSlider);
                /*#endregion responsive code end*/
            };
        </script>
        {{-- end::Second Slider Function --}}


        <style>

                .tiro-bangla{
                    font-family: 'Tiro Bangla', serif;
                }

                /* jssor slider loading skin spin css */
                .jssorl-009-spin img {
                    animation-name: jssorl-009-spin;
                    animation-duration: 1.6s;
                    animation-iteration-count: infinite;
                    animation-timing-function: linear;
                }

                @keyframes jssorl-009-spin {
                    from {
                        transform: rotate(0deg);
                    }

                    to {
                        transform: rotate(360deg);
                    }
                }


                /*jssor slider bullet skin 132 css*/
                .jssorb132 {position:absolute;}
                .jssorb132 .i {position:absolute;cursor:pointer;}
                .jssorb132 .i .b {fill:#fff;fill-opacity:0.8;stroke:#000;stroke-width:1600;stroke-miterlimit:10;stroke-opacity:0.7;}
                .jssorb132 .i:hover .b {fill:#000;fill-opacity:.7;stroke:#fff;stroke-width:2000;stroke-opacity:0.8;}
                .jssorb132 .iav .b {fill:#000;stroke:#fff;stroke-width:2400;fill-opacity:0.8;stroke-opacity:1;}
                .jssorb132 .i.idn {opacity:0.3;}

                .jssora051 {display:block;position:absolute;cursor:pointer;}
                .jssora051 .a {fill:none;stroke:#fff;stroke-width:360;stroke-miterlimit:10;}
                .jssora051:hover {opacity:.8;}
                .jssora051.jssora051dn {opacity:.5;}
                .jssora051.jssora051ds {opacity:.3;pointer-events:none;}


        </style>


    @livewireStyles

    </head>
    <body>

    {{-- begin:Main Wraper --}}
    <div class="lg:mx-44">

        {{-- begin:Header --}}

        <div class="flex justify-between mx-3.5 my-1">
            <div class="">
                <a href="{{ url('/') }}">
                    <img width="300" src="{{ asset('front-assets/img/pink.svg') }}" alt="logo">
                </a>
            </div>

            <div class="align-middle">
                <a href="{{ route('login') }}" target="_blank">
                    <i style="color:#000080;" class="fa-solid fa-right-to-bracket text-2xl"></i>
                </a>
            </div>

        </div>

        {{-- end:Header --}}

        {{-- begin:Navbar --}}
        <div class="mx-3.5 sticky top-0 z-50">

            <nav style="background-color: #000080;" class="z-50 " x-data="{navbarOpen:false}">
                <div class="flex flex-wrap mx-auto">

                    <button @click="navbarOpen = !navbarOpen" class="lg:hidden inline-flex items-center justify-center h-10 w-10 text-white rounded-md outline-none focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
                        </svg>
                    </button>

                    <div class="w-full lg:inline-flex lg:w-auto mt-2 lg:mt-0 z-50" :class="{'hidden':!navbarOpen,'flex':navbarOpen}">
                        <ul class="w-full lg:w-auto flex text-white  lg:text-xs font-raleway font-bold flex-col lg:mx-3 lg:flex-row space-y-2 lg:space-y-0 lg:space-x-2">

                            <li @click.away="aboutBTN = false" class="relative align-middle" x-data="{ aboutBTN: false}">
                                <button @click="aboutBTN = !aboutBTN" class="flex px-1.5 py-2 outline-none w-full lg:w-auto align-middle"
                                style="color:
                                @stack('fast-facts-active')
                                @stack('chairman-message-active')
                                @stack('mision-n-vision-active')
                                @stack('history-active')
                                ">
                                    About <i class="fa-solid fa-caret-down ml-0.5 mt-0.5"></i>
                                </button>
                                <div :class="{'hidden':!aboutBTN, 'flex flex-col':aboutBTN}" class="lg:absolute lg:mt-1 bg-pink-modify left-0 rounded-md">
                                    <ul class="space-y-2 py-1 lg:w-48">

                                        <li class="px-2 py-1 font-medium text-white hover:bg-white hover:text-pink-500" style="color:
                                        @stack('fast-facts-active')
                                        ">
                                            <a class="block" href="{{ url('fast-facts') }}">Fast Facts</a>
                                        </li>

                                        <li class="px-2 py-1 font-medium text-white hover:bg-white hover:text-pink-500" style="color:
                                        @stack('mision-n-vision-active')">
                                            <a class="block" href="{{ url('mission-and-vision') }}">Mission & Vision</a>
                                        </li>

                                        <li class="px-2 py-1 font-medium text-white hover:bg-white hover:text-pink-500" style="color:
                                        @stack('history-active')">
                                            <a class="block" href="{{ url('history') }}">History</a>
                                        </li>

                                        <li class="px-2 py-1 font-medium text-white hover:bg-white hover:text-pink-500" style="color:
                                        @stack('chairman-message-active')">
                                            <a class="block" href="{{ url('chairman-message') }}">Head of School and Chairperson</a>
                                        </li>
                                    
                                                                        

                                    </ul>
                                </div>
                            </li>

                            <li class="lg:block hidden">
                                <a class="flex leading-normal py-2  ">|</a>
                            </li>

                            <li @click.away="isOpen = false" class="relative align-middle" x-data="{ isOpen: false}" >
                                <button @click="isOpen = !isOpen" class="flex px-1.5 py-2 outline-none w-full lg:w-auto align-middle" 
                                style="color:
                                @stack('why-cchs-active')
                                @stack('how-to-apply-active')
                                @stack('campus-tour-active')
                                ">
                                    Admission <i class="fa-solid fa-caret-down ml-0.5 mt-0.5"></i>
                                </button>
                                <div :class="{'hidden':!isOpen, 'flex flex-col':isOpen}" class="lg:absolute lg:mt-1 bg-pink-modify left-0 rounded-md">
                                    <ul class="space-y-2 py-1 lg:w-48">
                                        <li class="
                                        px-2
                                        py-1
                                        font-medium
                                        text-white
                                        hover:bg-white
                                        hover:text-pink-500
                                        " style="color:
                                        @stack('why-cchs-active')
                                        ">
                                            <a class="block" href="{{ url('why-child-care-high-school') }}">Why Child Care</a>
                                        </li>

                                        <li class="
                                        px-2
                                        py-1
                                        font-medium
                                        text-white
                                        hover:bg-white
                                        hover:text-pink-500
                                        "  style="color:
                                        @stack('how-to-apply-active')
                                        ">
                                            <a class="block" href="{{ url('how-to-apply') }}">How to Apply</a>
                                        </li>

                                        <li class="
                                        px-2
                                        py-1
                                        font-medium
                                        text-white
                                        hover:bg-white
                                        hover:text-pink-500
                                        " style="color:
                                        @stack('campus-tour-active')
                                        ">
                                            <a class="block" href="{{ url('campus-tour') }}">Campus Tour</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="lg:block hidden">
                                <a class="flex leading-normal py-2  ">|</a>
                            </li>

                            <li @click.away="academicsBTN = false" class="relative align-middle" x-data="{ academicsBTN: false}" >
                                <button @click="academicsBTN = !academicsBTN" class="flex px-1.5 py-2 outline-none w-full lg:w-auto align-middle" style="color:
                                @stack('curriculum-active')
                                @stack('classroom-active')
                                @stack('science-lab-active')
                                @stack('academic-services-active')
                                @stack('policies-active')
                                ">
                                    Academics <i class="fa-solid fa-caret-down ml-0.5 mt-0.5"></i>
                                </button>
                                <div :class="{'hidden':!academicsBTN, 'flex flex-col':academicsBTN}" class="lg:absolute lg:mt-1 bg-pink-modify left-0 rounded-md">
                                    <ul class="space-y-2 py-1 lg:w-48">

                                        <li class="px-2 py-1 font-medium text-white hover:bg-white hover:text-pink-500" style="color:
                                        @stack('curriculum-active')
                                        ">
                                            <a class="block" href="{{ url('curriculum') }}">Curriculum</a>
                                        </li>

                                        <li class="px-2 py-1 font-medium text-white hover:bg-white hover:text-pink-500" style="color:
                                        @stack('classroom-active')
                                        ">
                                            <a class="block" href="{{ url('classroom') }}">Classroom</a>
                                        </li>

                                        
                                        <li class="px-2 py-1 font-medium text-white hover:bg-white hover:text-pink-500" style="color:
                                        @stack('science-lab-active')
                                        ">
                                            <a class="block" href="{{ url('science-lab') }}">Science Lab</a>
                                        </li>

                                        <li class="px-2 py-1 font-medium text-white hover:bg-white hover:text-pink-500" style="color:
                                        @stack('academic-services-active')
                                        ">
                                            <a class="block" href="{{ url('academic-services') }}">Academic Services</a>
                                        </li>
                                        <li class="px-2 py-1 font-medium text-white hover:bg-white hover:text-pink-500" style="color:
                                        @stack('policies-active')
                                        ">
                                            <a class="block" href="{{ url('policies') }}">Policies</a>
                                        </li>

                                    </ul>
                                </div>
                            </li>

                            <li class="lg:block hidden">
                                <a class="flex leading-normal py-2  ">|</a>
                            </li>


                            <li @click.away="studentBTN = false" class="relative align-middle" x-data="{ studentBTN: false}" >
                                <button @click="studentBTN = !studentBTN" class="flex px-1.5 py-2 outline-none w-full lg:w-auto align-middle" style="color:
                                @stack('arts-active')
                                @stack('sports-active')
                                @stack('spiritual-life-active')
                                @stack('clubs-active')
                                @stack('activities-active')
                                @stack('security-active')
                                ">
                                    Campus Life <i class="fa-solid fa-caret-down ml-0.5 mt-0.5"></i>
                                </button>
                                <div :class="{'hidden':!studentBTN, 'flex flex-col':studentBTN}" class="lg:absolute lg:mt-1 bg-pink-modify left-0 rounded-md">
                                    <ul class="space-y-2 py-1 lg:w-48">

                                        <li class="px-2 py-1 font-medium text-white hover:bg-white hover:text-pink-500" style="color:
                                        @stack('arts-active')
                                        ">
                                            <a class="block" href="{{ url('arts') }}">Arts</a>
                                        </li>

                                        <li class="px-2 py-1 font-medium text-white hover:bg-white hover:text-pink-500" style="color:
                                        @stack('sports-active')
                                        ">
                                            <a class="block" href="{{ url('sports') }}">Sports</a>
                                        </li>

                                        <li class="px-2 py-1 font-medium text-white hover:bg-white hover:text-pink-500" style="color:
                                        @stack('spiritual-life-active')
                                        ">
                                            <a class="block" href="{{ url('spiritual-life') }}">Spiritual Life</a>
                                        </li>

                                        <li class="px-2 py-1 font-medium text-white hover:bg-white hover:text-pink-500" style="color:
                                        @stack('clubs-active')
                                        ">
                                            <a class="block" href="{{ url('clubs-and-rganizations') }}">Clubs & Organizations</a>
                                        </li>

                                        <li class="px-2 py-1 font-medium text-white hover:bg-white hover:text-pink-500" style="color:
                                        @stack('activities-active')
                                        ">
                                            <a class="block" href="{{ url('activities') }}">Activities</a>
                                        </li>

                                        <li class="px-2 py-1 font-medium text-white hover:bg-white hover:text-pink-500" style="color:
                                        @stack('security-active')
                                        ">
                                            <a class="block" href="{{ url('security-and-safety') }}">Security & Safety</a>
                                        </li>

                                    </ul>
                                </div>
                            </li>


                            <li class="lg:block hidden">
                                <a class="flex leading-normal py-2  ">|</a>
                            </li>

                            
                            <li style="color:
                            @stack('result-active')">
                                <a href="{{ url('result') }}" target="_blank" class="flex px-1.5 py-2  ">Result</a>
                            </li>

                            <li class="lg:block hidden">
                                <a class="flex leading-normal py-2  ">|</a>
                            </li>

                            
                            <li style="color:
                            @stack('contact-us-active')">
                                <a href="{{ url('contact-us') }}" class="flex px-1.5 py-2  ">Contact Us</a>
                            </li>
                        </ul>
                    </div>

                </div>
            </nav>

        </div>
        {{-- end:Navbar --}}




        <!-- begin:Main Slot -->
        <div class="mx-3.5">


            {{ $slot }}


        </div>
        <!-- end:Main Slot -->


        {{-- @livewire('front.footer') --}}



    </div>
    {{-- begin:Main Wraper --}}

    @livewireScripts

    {{-- begin:Carousel Script --}}
    <script type="text/javascript">jssor_1_slider_init();
    </script>


    <script type="text/javascript">jssor_2_slider_init();
    </script>
    {{-- end:Carousel Script --}}






    <script defer src="{{ asset('assets/js/all.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/gh/livewire/turbolinks@v0.1.x/dist/livewire-turbolinks.js" data-turbolinks-eval="false" data-turbo-eval="false"></script>



    </body>
</html>
