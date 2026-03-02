{{-- begin::Page Title --}}
@section('pagetitle', 'Student '.$queryData['nameen']. ' Profile View')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('student-dashboard-active', '#4f46e5')
{{-- end::Page Select Color --}}


<div class="w-full mx-6">



    {{-- begin::Top Group Button --}}
    <div class="flex justify-between mx-2 mb-4">

        {{-- begin::Add User Button --}}
                    {{-- begin::Add User Button --}}
            <div class="">
                <div class="inline-flex rounded-lg shadow-sm" role="group">

                    <a href="{{ route('student-dashboard') }}">
                        <button type="button"
                        class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                        <i class="fa-solid fa-chevron-left mr-1"></i> Back
                    </button>
                    </a>

                </div>


                    <div class="inline-flex">
                        <x-alerts.message />
                    </div>


            </div>
            {{-- end::Add User Button --}}
        {{-- end::Add User Button --}}

        {{-- begin::File Download Group Button --}}
        <div>
            <div class="inline-flex rounded-lg shadow-sm" role="group">
                <a href="javascript:void(0)">
                    <button type="button"
                        class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-l-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">

                        <i class="fa-solid fa-file-excel mr-1"></i> XLSX

                    </button>
                </a>



                <a href="javascript:void(0)">
                    <button type="button"
                        class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-r-lg border-t border-b border-r border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                        <i class="fa-solid fa-file-csv mr-1"></i> CSV
                    </button>
                </a>
            </div>
        </div>
        {{-- end::File Download Group Button --}}

    </div>
    {{-- end::Top Group Button --}}

    {{-- begin::Main Content --}}
    <div class="md:flex">

        {{-- begin::Left side Wraper --}}
        <div class="md:w-3/12 rounded-lg bg-white mx-2 mb-4">
            <div class="p-4">
                {{-- begin::Profile Image --}}
                <div class="h-32 z-50 relative">
                    <img class="border border-indigo-500" style="border-radius:10%; z-index:100; position: absolute; margin:auto; left:0; right:0; text-align:center; padding:2px" width="100" src="{{ asset('storage/'.$queryData['studentimage']) }}" alt="no images">
                </div>
                {{-- end::Profile Image --}}

                {{-- begin::Name --}}
                <div style="margin-top: -50px; height:110px; z-index:1" class="bg-blue-50 rounded-lg">
                    <div class="text-center">
                        <br><br>
                        <p class=""><b>{{ $queryData['nameen'] }}</b></p>

                    </div>
                </div>
                {{-- end::Name --}}

                {{-- begin::Demographics --}}
                <div class="mt-2">
                    <table class="w-full text-xs">

                        <tr>
                            <td class="text-sm">
                                <b>Basic Information</b>
                            </td>
                            <td class="text-sm text-right text-indigo-400">
                                <b>
                                    <a class="hover:underline" href="{{ url('student-profile-edit/'.$sid) }}">
                                        Edit
                                    </a>
                                </b>
                            </td>

                        </tr>

                        <tr>
                            <td class="text-left text-gray-400">DOB</td>
                            <td class="text-right">{{ \Carbon\Carbon::parse($queryData['dob'])->format('d F, Y') }}</td>
                        </tr>

                        <tr>
                            <td class="text-left text-gray-400">Age</td>
                            <td class="text-right">{{ \Carbon\Carbon::parse($queryData['dob'])->diff(\Carbon\Carbon::now())->format('%y years, %m months & %d days') }}</td>
                        </tr>

                        <tr>
                            <td class="text-left text-gray-400">Gender</td>
                            <td class="text-right">{{ Str::title($queryData['gender']) }}</td>
                        </tr>

                        <tr>
                            <td class="text-left text-gray-400">Blood Group</td>
                            <td class="text-right">{{ $queryData['bloodgroup'] }}</td>
                        </tr>

                        <tr>
                            <td class="text-left text-gray-400">Home District</td>
                            <td class="text-right">{{ Str::title($queryData['distbirth']) }}</td>
                        </tr>


                        <tr>
                            <td class="text-left text-gray-400">Disabilities</td>
                            <td class="text-right">{{ Str::title($queryData['disabilities']) }}</td>
                        </tr>

                        <tr>
                            <td class="text-left text-gray-400">Is Tribal</td>
                            <td class="text-right">{{ Str::title($queryData['istribal']) }}</td>
                        </tr>

                        <tr>
                            <td class="text-left text-gray-400">Is Orphan</td>
                            <td class="text-right">{{ Str::title($queryData['isorphan']) }}</td>
                        </tr>


                        <tr>
                            <td class="text-left text-gray-400">Religion</td>
                            <td class="text-right">{{ Str::title($queryData['religion']) }}</td>
                        </tr>

                        <tr>
                            <td class="text-left text-gray-400">BRN/Passport</td>
                            <td class="text-right">{{ $queryData['brn'] }}</td>
                        </tr>

                        <tr>
                            <td class="text-left text-gray-400">Nationality</td>
                            <td class="text-right">{{ Str::title($queryData['studentnationality']) }}</td>
                        </tr>

                        <tr>
                            <td class="text-left text-gray-400">Admission Date</td>
                            <td class="text-right">{{ \Carbon\Carbon::parse($queryData['admissiondate'])->format('d F, Y') }}</td>
                        </tr>

                    </table>

                </div>
                {{-- end::Demographics --}}




            </div>

        </div>
        {{-- end::Left side Wraper --}}

        {{-- begin::Rgiht Side Wraper --}}
        <div class="md:w-9/12 rounded-lg mx-2 mb-4">

            {{-- begin::right side top three wraper --}}
            <div class="md:flex">

                    <div class="md:w-1/3 bg-white rounded-lg md:mr-2 mb-4 flex hover:bg-indigo-600 hover:text-white cursor-pointer">
                        <div class="">
                            <i class="fa-solid fa-id-card p-4 m-4 bg-indigo-200 hover:bg-black hover:text-white rounded-lg text-indigo-500 text-3xl"></i>

                        </div>

                        <div class="flex flex-col justify-center text-sm text-bold">
                            @php
                                $classQuery = App\Models\studentsubprofile::join('academygroups', 'academygroups.id', '=', 'studentsubprofiles.group')
                                ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
                                   ->where([
                                    ['studentsubprofiles.sid', $sid],
                                    ['session', \Carbon\Carbon::now()->year]
                                    ])
                                    ->select(
                                        'studentsubprofiles.sid as studentid',
                                        'studentsubprofiles.session as session',
                                        'studentsubprofiles.class as class',
                                        'studentsubprofiles.shift as shift',
                                        'studentsubprofiles.roll as roll',
                                        'studentsubprofiles.active as active',
                                        'academygroups.groupname as group',
                                        'academysections.sectionnameeng as section',
                                    )
                                    ->get();
                           @endphp
                            <p class="text-2xl text-center">Student ID <b class="text-4xl">{{ $sid }}</b></p>



                        </div>

                    </div>

                    <div class="md:w-1/3 bg-white rounded-lg md:ml-2 mb-4 flex hover:bg-pink-600 hover:text-white cursor-pointer">
                        <div class="">

                            <i class="fa-solid fa-clock p-4 m-4 bg-pink-200 hover:bg-black hover:text-white rounded-lg text-pink-500 text-3xl"></i>
                        </div>
                        @if($classQuery->isNotEmpty())
                        <div class="flex flex-col justify-center text-sm text-bold w-full pr-3">
                            <table style="font-size: 12px;" class="w-full">
                                <tr>
                                    <td class="1/2">
                                        Session:<b class="ml-2">{{ $classQuery[0]->session }}</b>
                                    </td>
                                    <td class="1/2">
                                        Class:<b class="ml-2">{{ $classQuery[0]->class }}</b>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="1/2">
                                        Group:<b class="ml-2">{{ $classQuery[0]->group }}</b>
                                    </td>
                                    <td class="1/2">
                                        Section:<b class="ml-2">{{ $classQuery[0]->section }}</b>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="1/2">
                                        Shift:<b class="ml-2">{{ $classQuery[0]->shift }}</b>
                                    </td>
                                    <td class="1/2">
                                        Roll:<b class="ml-2">{{ $classQuery[0]->roll }}</b>
                                    </td>
                                </tr>

                            </table>
                        </div>
                        @else
                        <div class="flex flex-col justify-center text-sm text-bold w-full pr-3">
                            <b class="text-red-500">Session Data Will Appear on Next Year.</b>
                        </div>
                        @endif
                    </div>

                    @if($classQuery->isNotEmpty())
                        @if ($classQuery[0]->active == 1)
                        <div class="md:w-1/3 bg-white rounded-lg md:ml-4 mb-4 flex hover:bg-green-600 hover:text-white cursor-pointer">
                            <div class="">

                                <i class="fa-solid fa-circle-check p-4 m-4 bg-green-200 hover:bg-black hover:text-white rounded-lg text-green-500 text-3xl"></i>
                            </div>

                            <div class="flex flex-col justify-center text-sm text-bold">

                                <p>
                                    <b>

                                        Active

                                    </b>
                                </p>

                            </div>

                        </div>
                        @elseif ($classQuery[0]->active == 2)
                        <div class="md:w-1/3 bg-white rounded-lg md:ml-4 mb-4 flex hover:bg-green-600 hover:text-white cursor-pointer">
                            <div class="">

                                <i class="fa-solid fa-circle-check p-4 m-4 bg-green-200 hover:bg-black hover:text-white rounded-lg text-green-500 text-3xl"></i>
                            </div>

                            <div class="flex flex-col justify-center text-sm text-bold">

                                <p>
                                    <b>

                                        Passed

                                    </b>
                                </p>

                            </div>

                        </div>
                        @else
                        <div class="md:w-1/3 bg-white rounded-lg md:ml-4 mb-4 flex hover:bg-red-600 hover:text-white cursor-pointer">
                            <div class="">
                                <i class="fa-solid fa-xmark py-4 px-5 m-4 bg-red-200 hover:bg-black hover:text-white rounded-lg text-red-500 text-3xl"></i>
                            </div>

                            <div class="flex flex-col justify-center text-sm text-bold">

                                <p>
                                    <b>

                                        Inactive

                                    </b>
                                </p>

                            </div>

                        </div>
                        @endif

                    @else
                        <div class="md:w-1/3 bg-white rounded-lg md:ml-4 mb-4 flex hover:bg-red-600 hover:text-white cursor-pointer">
                            <div class="">
                                <i class="fa-solid fa-xmark py-4 px-5 m-4 bg-red-200 hover:bg-black hover:text-white rounded-lg text-red-500 text-3xl"></i>
                            </div>

                            <div class="flex flex-col justify-center text-sm text-bold">

                                <p>
                                    <b>

                                        Session not Running!

                                    </b>
                                </p>

                            </div>

                        </div>
                    @endif


            </div>
            {{-- end::right side top three wraper --}}

            {{--  begin::Right side bottom main content  --}}
            <div class="w-full">

                {{-- begin::Group Button --}}
                <div class="mb-4 bg-white rounded-lg border-gray-200 dark:border-gray-700">
                    <ul class="flex flex-wrap -mb-px px-2 text-sm font-medium text-center" id="myTab" data-tabs-toggle="#myTabContent" role="tablist">
                        <li class="" role="presentation">
                            <button class="inline-block p-3 border-b text-blue-600 hover:text-blue-600 dark:text-blue-500 dark:hover:text-blue-500" id="salary-tab" data-tabs-target="#salary" type="button" role="tab" aria-controls="salary" aria-selected="true">
                                Full Details
                            </button>
                        </li>

                        <li class="" role="presentation">
                            <button class="inline-block p-3 border-b hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 text-gray-500 dark:text-gray-400" id="shift-tab" data-tabs-target="#shift" type="button" role="tab" aria-controls="shift" aria-selected="false">
                                Account & Bills
                            </button>
                        </li>
        {{--
                        <li role="presentation">
                            <button class="inline-block p-3 border-b hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 text-gray-500 dark:text-gray-400" id="publication-tab" data-tabs-target="#publication" type="button" role="tab" aria-controls="publication" aria-selected="false">
                                Past Class Results
                            </button>
                        </li>
         --}}
                        <li role="presentation">
                            <button class="inline-block p-3 border-b hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 text-gray-500 dark:text-gray-400" id="research-tab" data-tabs-target="#research" type="button" role="tab" aria-controls="research" aria-selected="false">
                                ID Card
                            </button>
                        </li>

                        <li role="presentation">
                            <button class="inline-block p-3 border-b hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 text-gray-500 dark:text-gray-400" id="documents-tab" data-tabs-target="#documents" type="button" role="tab" aria-controls="documents" aria-selected="false">
                                Testimonial
                            </button>
                        </li>

                    </ul>


                </div>
                {{-- end::Group Button --}}

                {{-- begin::Tab Content --}}
                <div class="" id="myTabContent">

                    {{-- begin::Salary Content --}}


                    <div class="hidden" id="salary" role="tabpanel" aria-labelledby="salary-tab">
                        <div class="md:flex">
                            <div class="w-full">

                                <div class="mb-4 bg-white rounded-lg border-gray-200 dark:border-gray-700">
                                    <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="myTabSalary" data-tabs-toggle="#myTabContentSalary" role="tablists">
                                        <li class="" role="presentations">
                                            <button class="inline-block p-3 border-b text-blue-600 hover:text-blue-600 dark:text-blue-500 dark:hover:text-blue-500" id="salarypay-tab" data-tabs-target="#salarypay" type="button" role="tab" aria-controls="salarypay" aria-selected="true">
                                                Parental & Guardian Info.
                                            </button>
                                        </li>
                                        <li class="" role="presentations">
                                            <button class="inline-block p-3 border-b hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 text-gray-500 dark:text-gray-400" id="advancedpay-tab" data-tabs-target="#advancedpay" type="button" role="tab" aria-controls="advancedpay" aria-selected="false">
                                                Address
                                            </button>
                                        </li>
                                    </ul>

                                    {{-- begin::Tab Content --}}
                                    <div class="" id="myTabContentSalary">

                                        <div class="hidden p-5 bg-white rounded-lg dark:bg-gray-800" id="salarypay" role="tabpanels" aria-labelledby="salarypay-tab">
                                            <div class="md:flex">
                                                <div class="md:w-1/3">
                                                <p class="text-sm"><b>Father's Info.</b></p>
                                                    <table class="w-full text-xs">
                                                        <tr>
                                                            <td class="w-1/4">Name</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['fathernameen'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Mobile</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['fathermobile'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Education</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['fatheredu'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">NID/PP No.</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['fathernid'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Nationality</td>
                                                            <td class="w-3/4">: <b>{{ Str::title($queryData['fathernationality']) }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Profession</td>
                                                            <td class="w-3/4">: <b>{{ Str::title($queryData['fatherprofession']) }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Yearly Income</td>
                                                            <td class="w-3/4">: <b>{{ Str::title($queryData['fatherincome']) }} tk.</b></td>
                                                        </tr>
                                                    </table>
                                                </div>

                                                <div class="md:w-1/3">
                                                    <p class="text-sm"><b>Mother's Info.</b></p>
                                                    <table class="w-full text-xs">
                                                        <tr>
                                                            <td class="w-1/4">Name</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['mothernameen'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Mobile</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['mothermobile'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Education</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['fatheredu'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">NID/PP No.</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['mothernid'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Nationality</td>
                                                            <td class="w-3/4">: <b>{{ Str::title($queryData['mothernationality']) }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Profession</td>
                                                            <td class="w-3/4">: <b>{{ Str::title($queryData['motherprofession']) }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Yearly Income</td>
                                                            <td class="w-3/4">: <b>{{ Str::title($queryData['motherincome']) }} tk.</b></td>
                                                        </tr>
                                                    </table>
                                                </div>

                                                <div class="md:w-1/3">
                                                    <p class="text-sm"><b>Guardian's Info.</b></p>
                                                    <table class="w-full text-xs">
                                                        <tr>
                                                            <td class="w-1/4">Name</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['guardianname'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Mobile</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['guardianmobile'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Relation</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['relation'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">NID/PP No.</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['guardiannid'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Nationality</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['guardiannationality'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Profession</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['guardianprof'] }}</b></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="hidden p-5 bg-white rounded-lg dark:bg-gray-800" id="advancedpay" role="tabpanels" aria-labelledby="advancedpay-tab">
                                            <div class="md:flex">
                                                <div class="md:w-1/2">
                                                <p class="text-sm"><b>Present Address</b></p>
                                                    <table class="w-full text-xs">
                                                        <tr>
                                                            <td class="w-1/4">Village/House/City </td>
                                                            <td class="w-3/4">: <b>{{ $queryData['presentvillage'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Road/Block/Sector </td>
                                                            <td class="w-3/4">: <b>{{ $queryData['presentroad'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Post Office</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['presentpo'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Postal Code</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['presentpc'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Police Station</td>
                                                            <td class="w-3/4">: <b>{{ Str::title($queryData['presentps']) }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">District</td>
                                                            <td class="w-3/4">: <b>{{ Str::title($queryData['presentdist']) }}</b></td>
                                                        </tr>

                                                    </table>
                                                </div>

                                                <div class="md:w-1/2">
                                                    <p class="text-sm"><b>Permanent Address</b></p>
                                                    <table class="w-full text-xs">
                                                        <tr>
                                                            <td class="w-1/4">Village/House/City </td>
                                                            <td class="w-3/4">: <b>{{ $queryData['permanentvillage'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Road/Block/Sector </td>
                                                            <td class="w-3/4">: <b>{{ $queryData['permanentroad'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Post Office</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['permanentpo'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Postal Code</td>
                                                            <td class="w-3/4">: <b>{{ $queryData['permanentpc'] }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">Police Station</td>
                                                            <td class="w-3/4">: <b>{{ Str::title($queryData['permanentps']) }}</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-1/4">District</td>
                                                            <td class="w-3/4">: <b>{{ Str::title($queryData['permanentdist']) }}</b></td>
                                                        </tr>

                                                    </table>
                                                </div>


                                            </div>
                                        </div>

                                    </div>
                                </div>


                            </div>


                        </div>
                    </div>



                    <div class="hidden" id="shift" role="tabpanel" aria-labelledby="shift-tab">
                        <div class="md:flex">
                            <div class="w-full">

                                <div class="mb-4 bg-white rounded-lg">
                                    <ul class="flex flex-wrap bg-white rounded-lg border-gray-200 dark:border-gray-700 -mb-px text-sm font-medium text-center" id="myTabSalary" data-tabs-toggle="#myTabContentSalary" role="tablists">
                                        <li class="" role="presentations">
                                            <button class="inline-block p-3 border-b text-blue-600 hover:text-blue-600 dark:text-blue-500 dark:hover:text-blue-500" id="billpayhis-tab" data-tabs-target="#billpayhis" type="button" role="tab" aria-controls="billpayhis" aria-selected="true">
                                                Bill Pay History
                                            </button>
                                        </li>
                                        <li class="" role="presentations">
                                            <button class="inline-block p-3 border-b hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 text-gray-500 dark:text-gray-400" id="advancedpay-tab" data-tabs-target="#advancedpay" type="button" role="tab" aria-controls="advancedpay" aria-selected="false">
                                                Money Receipt
                                            </button>
                                        </li>
                                    </ul>



                                    {{-- begin::Tab Content --}}
                                    <div class="" id="myTabContentSalary">

                                        <div class="hidden mt-2 rounded-lg dark:bg-gray-800" id="billpayhis" role="tabpanels" aria-labelledby="billpayhis-tab">

                                            <div class="relative overflow-x-auto sm:rounded-lg">

                                                <div style="height: 70px;" class="ml-2 md:w-3/12">
                                                    
                                                </div>




                                               

                                            </div>

                                        </div>

                                        <div class="hidden p-5 bg-white rounded-lg dark:bg-gray-800" id="advancedpay" role="tabpanels" aria-labelledby="advancedpay-tab">
                                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                                This is the tab of Advanced Pay
                                            </p>
                                        </div>

                                    </div>
                                </div>


                            </div>


                        </div>
                    </div>
{{--
                    <div class="hidden p-5 bg-white rounded-lg dark:bg-gray-800" id="publication" role="tabpanel" aria-labelledby="publication-tab">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            This is some placeholder of publication
                        </p>
                    </div>
 --}}
                    <div class="hidden p-2 bg-white rounded-lg dark:bg-gray-800" id="research" role="tabpanel" aria-labelledby="research-tab">
                        <p class="border-b">ID Card Download</p>

                                <div class="text-center my-4">
                                    <a target="_blank" href="{{ url('idcard/'.$sid) }}" class="text-gray-900 hover:text-white border border-gray-800 hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-xl px-4 py-2 text-center mr-2 mb-2 dark:border-gray-600 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-800">
                                        <i class="fa-solid fa-file-pdf"></i>
                                        ID Card
                                    </a>
                                </div>


                    </div>

                    <div class="hidden p-5 bg-white rounded-lg dark:bg-gray-800" id="documents" role="tabpanel" aria-labelledby="documents-tab">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            This is some placeholder of Documents
                        </p>
                    </div>

                </div>
                {{-- end::Tab Content --}}

            </div>
            {{--  end::Right side bottom main content  --}}

        </div>
        {{-- end::Right Side Wraper --}}





    </div>
    {{-- begin::Main Content --}}







</div>
