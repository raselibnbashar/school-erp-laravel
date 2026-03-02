<!-- begin::Top Navbar -->
<nav style="background-color: #000000;" class="fixed w-full top-0 px-2 md:px-4 py-1 text-white z-50 shadow-md">
    @php
    $schoolinfo = App\Models\Schoolinfo::all();
    @endphp
    <!-- begin::Primary Navbar -->
    <div class="flex flex-wrap justify-between items-center mx-auto max-w-screen-xl">
        @if ($schoolinfo->isNotEmpty())
        <a href="{{ route('dashboard') }}" class="flex items-center">

            <img src="{{ asset('storage/'.$schoolinfo[0]->schoollogo) }}" class="mr-3 h-3 sm:h-4 fill-white" alt="Logo">
            <span style="color: #ffffff;"
                class="self-center font-bold text-xl uppercase whitespace-nowrap">{{ Str::title($schoolinfo[0]->schoolname) }}</span>
        </a>
        @else
        Not Set School Logo & Name
        @endif
        <div class="flex items-center md:order-2">


            <span class="text-white mx-4 cursor-pointer">{{ Auth::user()->name }}</span>
            <span class="text-white mx-4 cursor-pointer">
                <form method="POST" action="{{ route('logout') }}" x-data>
                    @csrf

                    <a href="{{ route('logout') }}" @click.prevent="$root.submit();">
                        <i class="fa-solid fa-right-from-bracket fa-xl"></i>
                    </a>
                </form>

            </span>
        </div>

    </div>
    <!-- end::Primary Navbar -->

    <!-- begin::Secondary Navbar -->
    <div class="py-1 mx-auto max-w-screen-xl md:px-6">
        <div class="flex justify-center">

            <ul class="flex flex-row mt-0 space-x-5 cursor-pointer font-semibold nav-svg">


                <!-- begin::Dashboard -->
                <li @click.away="open = false" x-data="{ open: false }" class="relative align-middle">
                    <button @click="open = !open"
                        class="flex flex-col justify-center px-1 py-1 outline-none w-full lg:w-auto text-center"
                        title="Dashboard">

                        <span
                            style="color: @stack('au-active') @stack('dash-active') @stack('school-information-active')"
                            class="text-xs">Dashboard</span>
                    </button>


                    <div x-show="open" class="lg:absolute lg:mt-1 bg-white rounded-md shadow-md">
                        <ul class="text-xs py-1 lg:w-48">
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    href="{{ route('dashboard') }}" style="color: @stack('dash-active')">Dashboard</a>
                            </li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    href="{{ route('authentic-users') }}" style="color: @stack('au-active')">Authentic
                                    Users</a></li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    href="{{ route('school-information') }}"
                                    style="color: @stack('school-information-active')">School Info. Manage</a></li>
                        </ul>
                    </div>
                </li>
                <!-- end::Dashboard -->

                <!-- begin::Students Manage -->
                <li @click.away="open = false" x-data="{ open: false }" class="relative align-middle">
                    <button @click="open = !open" class="flex flex-col px-1 py-1 outline-none w-full lg:w-auto "
                        title="Students Archive">

                        <span style="color:

                        @stack('ans-active')
                        @stack('studentrm-active')
                        @stack('student-dashboard-active')
                        @stack('promote-class-active')
                        @stack('student-id-card-export-active')
                        " class="text-xs">Students Archive</span>
                    </button>
                    <div x-show="open" class="lg:absolute lg:mt-1 bg-white rounded-md shadow-md">
                        <ul class="text-xs py-1 lg:w-48">

                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('student-dashboard-active')"
                                    href="{{ route('student-dashboard') }}">Student Dashboard</a></li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('ans-active')"
                                    href="{{ route('admission-new-student') }}">Admission New Student</a></li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('studentrm-active')"
                                    href="{{ route('student-roll') }}">Classwise Student Manage</a></li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('promote-class-active')"
                                    href="{{ route('promote-class') }}">Promote to Next Class</a></li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('student-id-card-export-active')"
                                    href="{{ route('student-id-card') }}">Student ID Card Export</a></li>

                        </ul>
                    </div>

                </li>
                <!-- end::Students Manage -->

                <!-- begin::Academy Manage -->
                <li @click.away="open = false" x-data="{ open: false }" class="relative align-middle">
                    <button @click="open = !open" class="flex flex-col px-1 py-1 outline-none w-full lg:w-auto"
                        title="Academic Archive">

                        <span style="color:
                    @stack('asm-active')
                    @stack('acm-active')
                    @stack('acgm-active')
                    @stack('section-active')
                    @stack('shift-active')
                    @stack('gssm-active')
                    @stack('as-active')
                    @stack('etn-active')
                    @stack('eg-active')
                    @stack('erev-active')
                    @stack('erm-active')
                    @stack('bnm-active')
                    @stack('ccbm-active')
                    @stack('academic-day-active')
                    @stack('subject-mark-manage-active')" class="text-xs">Academic Archive</span>
                    </button>

                    <div x-show="open" class="lg:absolute lg:mt-1 bg-white rounded-md shadow-md">
                        <ul class="text-xs py-1 lg:w-48">
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('asm-active')"
                                    href="{{ route('academic-sesseion-manage') }}">Academic Session Manage</a></li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('acm-active')"
                                    href="{{ route('academic-class-manage') }}">Class Manage</a></li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('acgm-active')"
                                    href="{{ route('academic-group-manage') }}">Group Manage</a></li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('section-active')"
                                    href="{{ route('academic-section-manage') }}">Section Manage</a></li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('shift-active')"
                                    href="{{ route('academic-shift-manage') }}">Shift Manage</a></li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('gssm-active')"
                                    href="{{ route('group-section-shift-manage') }}">Group, Section, Shift Manage</a>
                            </li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('as-active')"
                                    href="{{ route('academic-subject-manage') }}">Academic Subject Manage</a></li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('etn-active')" href="{{ route('exam-term-name') }}">Exam Term
                                    Name</a></li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('subject-mark-manage-active')"
                                    href="{{ route('subject-mark-manage') }}">Subject Mark Scheme</a></li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('eg-active')" href="{{ route('exam-grade-manage') }}">Exam
                                    Grade Manage</a></li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('academic-day-active')"
                                    href="{{ route('academic-day-manage') }}">Academic Day Manage</a></li>
                            <li x-data="{ open: false }" class="relative align-middle">
                                <a @click="open = !open"
                                    class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('erm-active')  @stack('erev-active')"
                                    href="javascript:void(0)">Exam Routine Manage <i
                                        class="fa-solid fa-angle-down text-xs"></i></a>
                                <div x-show="open" class="text-xs">
                                    <a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-2 block"
                                        style="color: @stack('erm-active')"
                                        href="{{ route('exam-routine-manage') }}">Routine Manage</a>
                                    <a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-2 block"
                                        style="color: @stack('erev-active')"
                                        href="{{ route('exam-routine-export-view') }}">Routine Export</a>

                                </div>
                            </li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('bnm-active')" href="{{ route('bill-name-manage') }}">Bill Name
                                    Manage</a></li>

                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('ccbm-active')"
                                    href="{{ route('charged-bill-manage') }}">Classwise Charged Bill Manage</a></li>


                        </ul>
                    </div>

                </li>

                <!-- end::Academy Manage -->

                <!-- begin::Exam & Results -->
                <li @click.away="open = false" x-data="{ open: false }" class="relative align-middle">
                    <button @click="open = !open" class="flex flex-col px-1 py-1 outline-none w-full lg:w-auto "
                        title="Exam & Results">

                        <span style="color:
                    @stack('student-result-entry-active')
                    @stack('student-result-entry-multiple-active')
                    @stack('exam-record-active')
                    @stack('classwise-result-export-active')
                    @stack('result-export-meritlist-active')
                    @stack('exam-seat-token-active')
                    @stack('student-admit-card-export-active')
                    @stack('extra-marks-active')
                    @stack('result-calculate-active')
                    " class="text-xs">Exam & Results</span>
                    </button>
                    <div x-show="open" class="lg:absolute lg:mt-1 bg-white rounded-md shadow-md">
                        <ul class="text-xs py-1 lg:w-48">
                            <li><a class="py-1 font-bold truncate text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('student-result-entry-active')"
                                    href="{{ route('student-result-entry') }}">Subject Mark Entry</a></li>



                            <li><a class="py-1 font-bold truncate text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('result-calculate-active')"
                                    href="{{ route('result-calculate') }}">Result Calculate</a></li>

                            <!-- <li><a class="py-1 font-bold truncate text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('student-result-entry-multiple-active')"
                                    href="{{ route('student-result-entry-multiple') }}">Exam Mark Entry (Multiple)</a>
                            </li> -->

                            <!-- <li><a class="py-1 font-bold truncate text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('exam-record-active')"
                                    href="{{ route('student-examination-rec') }}">Exam Wise Subjects Record</a></li>

                            <li><a class="py-1 font-bold truncate text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('extra-marks-active')"
                                    href="{{ route('extra-marks-entry') }}">Add Class Test & Tutorial Marks</a></li> -->

                            <li><a class="py-1 font-bold truncate text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('classwise-result-export-active')"
                                    href="{{ route('classwise-result-export') }}">Transcript & Merit List Export</a>
                            </li>
                            <li><a class="py-1 font-bold truncate text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('student-admit-card-export-active')"
                                    href="{{ route('admit-card-download') }}">Export Admit Card</a></li>
                            <li><a class="py-1 font-bold truncate text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('exam-seat-token-active')"
                                    href="{{ route('exam-seat-token') }}">Export Exam Seat Token</a></li>


                        </ul>
                    </div>
                </li>
                <!-- end::Exam & Results -->



                <!-- begin::Accounts Manage
                <li @click.away="open = false" x-data="{ open: false }" class="relative align-middle">
                    <button @click="open = !open" class="flex px-1 py-1 outline-none w-full lg:w-auto align-middle" title="Accounts Manage">
                        <i class="fa-solid fa-money-bill-transfer fa-xl iclass"></i>
                    </button>

                    <div x-show="open" class="lg:absolute lg:mt-1 bg-white rounded-md shadow-md">
                    <ul class="text-xs py-1 lg:w-48">
                        <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block" style="color: @stack('student-result-entry-active')" class="truncate" href="{{ route('student-result-entry') }}">Accounts</a></li>
                    </ul>
                    </div>

                </li>
                 end::Accounts Manage -->

                <!-- bggin::Administration -->
                <li @click.away="open = false" x-data="{ open: false }" class="relative align-middle">
                    <button @click="open = !open" class="flex flex-col px-1 py-1 outline-none w-full lg:w-auto"
                        title="Administration">

                        <span style="color:
                    @stack('authorities-manage-active')
                    @stack('advisories-manage-active')
                    @stack('head-master-or-principal-active')
                    @stack('teacher-and-staff-manage-active')
                    @stack('teacher-and-staff-profile-active')

                    " class="text-xs">Administration</span>
                    </button>

                    <div x-show="open" class="lg:absolute lg:mt-1 bg-white rounded-md shadow-md">
                        <ul class="text-xs py-1 lg:w-48">
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('authorities-manage-active')"
                                    href="{{ route('authorities-manage') }}">Authorities Manage</a></li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('advisories-manage-active')"
                                    href="{{ route('advisories-manage') }}">Advisories Manage</a></li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('head-master-or-principal-active')"
                                    href="{{ route('head-master-or-principal') }}">Headmaster/Principal Manage</a></li>
                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color: @stack('teacher-and-staff-manage-active') @stack('teacher-and-staff-profile-active')"
                                    href="{{ route('teacher-and-staff-manage') }}">Teacher's & Staff Manage</a></li>

                        </ul>
                </li>
                <!-- end::Administration -->

                <!-- begin::Front Site Manage -->
                <li @click.away="open = false" x-data="{ open: false }" class="relative align-middle">
                    <button @click="open = !open" class="flex flex-col px-1 py-1 outline-none w-full lg:w-auto "
                        title="Front Site Manage">

                        <span style="color:
                        @stack('fast-facts-manage-active')
                        @stack('our-headmaster-manage-active')
                        @stack('slider-manage-active')
                        @stack('mission-vision-manage-active')
                        @stack('History-manage-active')
                        @stack('notice-manage-active')
                        @stack('news-manage-active')
                        " class="text-xs">Front Site Manage</span>
                    </button>

                    <div x-show="open" class="lg:absolute lg:mt-1 bg-white rounded-md shadow-md">
                        <ul class="text-xs py-1 lg:w-48">

                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    href="{{ route('notice-manage') }}"
                                    style="color: @stack('notice-manage-active')">Notice Manage</a>
                            </li>

                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    href="{{ route('news-manage') }}" style="color: @stack('news-manage-active')">News
                                    Manage</a>
                            </li>

                            <li><a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    href="{{ route('slider-manage') }}"
                                    style="color: @stack('slider-manage-active')">Slider</a>
                            </li>



                            <li x-data="{ open: false }" class="relative align-middle">
                                <a @click="open = !open"
                                    class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-1 block"
                                    style="color:
                                @stack('fast-facts-manage-active')
                                @stack('our-headmaster-manage-active')
                                @stack('mission-vision-manage-active')
                                @stack('History-manage-active')
                                " href="javascript:void(0)">About <i class="fa-solid fa-angle-down text-xs"></i></a>

                                <div x-show="open" class="text-xs">
                                    <a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-2 block"
                                        href="{{ route('fast-facts-manage') }}"
                                        style="color: @stack('fast-facts-manage-active')">Fast Facts Manage</a>
                                    <a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-2 block"
                                        href="{{ route('our-headmaster-manage') }}"
                                        style="color: @stack('our-headmaster-manage-active')">Chairman Message</a>
                                    <a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-2 block"
                                        href="{{ route('mission-and-vision-manage') }}"
                                        style="color: @stack('mission-vision-manage-active')">Mission & Vision
                                        Manage</a>
                                    <a class="py-1 font-bold text-gray-500 hover:bg-pink-200 hover:text-pink-600 px-2 block"
                                        href="{{ route('history-manage') }}"
                                        style="color: @stack('History-manage-active')">History Manage</a>

                                </div>
                            </li>



                        </ul>
                    </div>
                </li>
                <!-- end::Front Site Manage -->

            </ul>

        </div>
    </div>
    <!-- end::Secondary Navbar -->

</nav>
<!-- end::Top Navbar -->