<!-- Header -->
<nav class="bg-indigo-600 z-50" x-data="{navbarOpen:false}">
    <div class="flex flex-wrap mx-auto">

        <button @click="navbarOpen = !navbarOpen" class="lg:hidden inline-flex items-center justify-center h-10 w-10 text-white rounded-md outline-none focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
  </svg>
        </button>

        <div class="w-full lg:inline-flex lg:w-auto mt-2 lg:mt-0 z-50" :class="{'hidden':!navbarOpen,'flex':navbarOpen}">
            <ul class="w-full lg:w-auto flex flex-col lg:mx-3 lg:flex-row space-y-2 lg:space-y-0 lg:space-x-2">
                <li>
                    <a href="{{ url('testing') }}" class="flex px-1.5 py-2 lg:text-xs text-white">About</a>
                </li>
                <li class="lg:block hidden">
                    <a class="flex leading-normal py-2 lg:text-xs text-white">|</a>
                </li>
                <li @click.away="isOpen = false" class="relative" x-data="{ isOpen: false}">
                    <button @click="isOpen = !isOpen" class="flex px-1.5 lg:text-xs py-2 outline-none w-full lg:w-auto text-white">
                    Admission <i class="fa-thin fa-caret-up"></i>
                </button>
                    <div :class="{'hidden':!isOpen, 'flex flex-col':isOpen}" class="lg:absolute bg-white left-0 rounded-md p-2">
                        <ul class="space-y-2 lg:w-48">
                            <li>
                                <a class="
                            flex
                            p-1
                            font-medium
                            mx-2
                            text-gray-600
                            rounded-md
                            hover:bg-gray-100
                            hover:text-black
                            " href="#">Link Of Brands</a>
                            </li>
                            <li>
                                <a class="
                            flex
                            p-1
                            font-medium
                            mx-2
                            text-gray-600
                            rounded-md
                            hover:bg-gray-100
                            hover:text-black
                            " href="#">Link 2</a>
                            </li>
                            <li>
                                <a class="
                            flex
                            p-1
                            font-medium
                            mx-2
                            text-gray-600
                            rounded-md
                            hover:bg-gray-100
                            hover:text-black
                            " href="#">Link 3</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="lg:block hidden">
                    <a class="flex leading-normal py-2 lg:text-xs text-white">|</a>
                </li>

                <li>
                    <a href="#" class="flex px-1.5 py-2 lg:text-xs text-white">Academics</a>
                </li>

                <li class="lg:block hidden">
                    <a class="flex leading-normal py-2 lg:text-xs text-white">|</a>
                </li>

                <li>
                    <a href="#" class="flex px-1.5 py-2 lg:text-xs text-white">Student Life</a>
                </li>

                <li class="lg:block hidden">
                    <a class="flex leading-normal py-2 lg:text-xs text-white">|</a>
                </li>

                <li>
                    <a href="#" class="flex px-1.5 py-2 lg:text-xs text-white">Alumni</a>
                </li>
            </ul>
        </div>

    </div>
</nav>
