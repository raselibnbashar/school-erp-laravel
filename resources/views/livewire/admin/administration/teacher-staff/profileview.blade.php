{{-- begin::Page Title --}}
@section('pagetitle', $queryData['name'].' Profile View')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('teacher-and-staff-profile-active', '#4f46e5')
{{-- end::Page Select Color --}}


<div class="w-full mx-6">



    {{-- begin::Top Group Button --}}
    <div class="flex justify-between mx-2 mb-4">

        {{-- begin::Add User Button --}}
                    {{-- begin::Add User Button --}}
            <div class="">
                <div class="inline-flex rounded-lg shadow-sm" role="group">

                    <a href="{{ route('teacher-and-staff-manage') }}">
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
                    <img class="border border-indigo-500" style="border-radius:10%; z-index:100; position: absolute; margin:auto; left:0; right:0; text-align:center; padding:2px" width="100" src="{{ asset('storage/'.$queryData['image']) }}" alt="no images">
                </div>
                {{-- end::Profile Image --}}

                {{-- begin::Name --}}
                <div style="margin-top: -50px; height:110px; z-index:1" class="bg-blue-50 rounded-lg">
                    <div class="text-center">
                        <br><br>
                        <p class=""><b>{{ $queryData['name'] }}</b></p>
                        <p class="text-xs">
                            {{ Str::title($queryData['designation']) }}

                                @if ($queryData['active'] === 1)
                                <b class="text-green-500 text-xs pl-1">
                                Current
                                </b>
                                @else
                                <b class="text-red-500 text-xs pl-1">
                                    Ex
                                </b>
                                @endif

                        </p>
                    </div>
                </div>
                {{-- end::Name --}}

                {{-- begin::Demographics --}}
                <div class="mt-2">
                    <table class="w-full text-xs">
                        <tr>
                            <td colspan="2" class="text-sm"><b>Personal Information</b></td>
                        </tr>
                        <tr>
                            <td class="text-left text-gray-400">Gender</td>
                            <td class="text-right">{{ $queryData['gender'] }}</td>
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
                            <td class="text-left text-gray-400">Father's Name</td>
                            <td class="text-right">{{ $queryData['father'] }}</td>
                        </tr>
                        <tr>
                            <td class="text-left text-gray-400">Mother's Name</td>
                            <td class="text-right">{{ $queryData['mother'] }}</td>
                        </tr>
                        <tr>
                            <td class="text-left text-gray-400">Blood Group</td>
                            <td class="text-right">{{ $queryData['bloodgroup'] }}</td>
                        </tr>
                        <tr>
                            <td class="text-left text-gray-400">Marital Status</td>
                            <td class="text-right">{{ $queryData['maritalstatus'] }}</td>
                        </tr>

                        @if ($queryData['maritalstatus'] == 'Married')
                        <tr>
                            <td class="text-left text-gray-400">Spouse Name</td>
                            <td class="text-right">{{ $queryData['spouse'] }}</td>
                        </tr>
                        @endif

                        <tr>
                            <td class="text-left text-gray-400">Religion</td>
                            <td class="text-right">{{ Str::title($queryData['religion']) }}</td>
                        </tr>

                        <tr>
                            <td class="text-left text-gray-400">NID/Passport</td>
                            <td class="text-right">{{ $queryData['nid'] }}</td>
                        </tr>

                        <tr>
                            <td class="text-left text-gray-400">Nationality</td>
                            <td class="text-right">{{ Str::title($queryData['nationality']) }}</td>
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
                            <i class="fa-regular fa-address-book p-4 m-4 bg-indigo-200 hover:bg-black hover:text-white rounded-lg text-indigo-500 text-3xl"></i>
                        </div>

                        <div class="flex flex-col justify-center text-sm text-bold">
                            <p><b>{{ $queryData['mobile'] }}</b></p>
                            <p><b>{{ $queryData['email'] }}</b></p>

                        </div>

                    </div>

                    <div class="md:w-1/3 bg-white rounded-lg md:ml-2 mb-4 flex hover:bg-pink-600 hover:text-white cursor-pointer">
                        <div class="">

                            <i class="fa-solid fa-clock p-4 m-4 bg-pink-200 hover:bg-black hover:text-white rounded-lg text-pink-500 text-3xl"></i>
                        </div>

                        <div class="flex flex-col justify-center text-sm text-bold">
                            <p>Shift Schedule</p>
                            <p>
                                <b>
                                    {{ \Carbon\Carbon::parse($queryData['shiftstart'])->format('h:i a') }}
                                    -
                                    {{ \Carbon\Carbon::parse($queryData['shiftend'])->format('h:i a') }}
                                </b>
                            </p>

                        </div>

                    </div>


                    @if ($queryData['active'] === 1)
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


            </div>
            {{-- end::right side top three wraper --}}

            {{--  begin::Right side bottom main content  --}}
            <div class="w-full">

                {{-- begin::Group Button --}}
                <div class="mb-4 bg-white rounded-lg border-gray-200 dark:border-gray-700">
                    <ul class="flex flex-wrap -mb-px px-2 text-sm font-medium text-center" id="myTab" data-tabs-toggle="#myTabContent" role="tablist">
                        <li class="" role="presentation">
                            <button class="inline-block p-3 border-b text-blue-600 hover:text-blue-600 dark:text-blue-500 dark:hover:text-blue-500" id="salary-tab" data-tabs-target="#salary" type="button" role="tab" aria-controls="salary" aria-selected="true">
                                Salary
                            </button>
                        </li>
                        <li class="" role="presentation">
                            <button class="inline-block p-3 border-b hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 text-gray-500 dark:text-gray-400" id="education-tab" data-tabs-target="#education" type="button" role="tab" aria-controls="education" aria-selected="false">
                                Education
                            </button>
                        </li>
                        <li class="" role="presentation">
                            <button class="inline-block p-3 border-b hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 text-gray-500 dark:text-gray-400" id="shift-tab" data-tabs-target="#shift" type="button" role="tab" aria-controls="shift" aria-selected="false">
                                Shift Schedule
                            </button>
                        </li>
                        <li role="presentation">
                            <button class="inline-block p-3 border-b hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 text-gray-500 dark:text-gray-400" id="publication-tab" data-tabs-target="#publication" type="button" role="tab" aria-controls="publication" aria-selected="false">
                                Publication
                            </button>
                        </li>
                        <li role="presentation">
                            <button class="inline-block p-3 border-b hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 text-gray-500 dark:text-gray-400" id="research-tab" data-tabs-target="#research" type="button" role="tab" aria-controls="research" aria-selected="false">
                                Research
                            </button>
                        </li>

                        <li role="presentation">
                            <button class="inline-block p-3 border-b hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 text-gray-500 dark:text-gray-400" id="documents-tab" data-tabs-target="#documents" type="button" role="tab" aria-controls="documents" aria-selected="false">
                                Documents
                            </button>
                        </li>

                         <li role="presentation">
                            <button class="inline-block p-3 border-b hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 text-gray-500 dark:text-gray-400" id="joining-tab" data-tabs-target="#joining" type="button" role="tab" aria-controls="joining" aria-selected="false">
                                Joining
                            </button>
                        </li>

                        <li role="presentation">
                            <button class="inline-block p-3 border-b hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 text-gray-500 dark:text-gray-400" id="report-tab" data-tabs-target="#report" type="button" role="tab" aria-controls="report" aria-selected="false">
                                Report
                            </button>
                        </li>
                        <li role="presentation">
                            <button class="inline-block p-3 border-b hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 text-gray-500 dark:text-gray-400" id="contacts-tab" data-tabs-target="#contacts" type="button" role="tab" aria-controls="contacts" aria-selected="false">
                                Contacts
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
                            <div class="md:mr-2 md:w-7/12">

                                <div class="mb-4 bg-white rounded-lg border-gray-200 dark:border-gray-700">
                                    <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="myTabSalary" data-tabs-toggle="#myTabContentSalary" role="tablists">
                                        <li class="" role="presentations">
                                            <button class="inline-block p-3 border-b text-blue-600 hover:text-blue-600 dark:text-blue-500 dark:hover:text-blue-500" id="salarypay-tab" data-tabs-target="#salarypay" type="button" role="tab" aria-controls="salarypay" aria-selected="true">
                                                Salary Payment History
                                            </button>
                                        </li>
                                        <li class="" role="presentations">
                                            <button class="inline-block p-3 border-b hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 text-gray-500 dark:text-gray-400" id="advancedpay-tab" data-tabs-target="#advancedpay" type="button" role="tab" aria-controls="advancedpay" aria-selected="false">
                                                Advanced Pay
                                            </button>
                                        </li>
                                    </ul>

                                    {{-- begin::Tab Content --}}
                                    <div class="" id="myTabContentSalary">

                                        <div class="hidden p-5 bg-white rounded-lg dark:bg-gray-800" id="salarypay" role="tabpanels" aria-labelledby="salarypay-tab">
                                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                                This is the tab of Salary Pay
                                            </p>
                                        </div>

                                        <div class="hidden p-5 bg-white rounded-lg dark:bg-gray-800" id="advancedpay" role="tabpanels" aria-labelledby="advancedpay-tab">
                                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                                This is the tab of Advanced Pay
                                            </p>
                                        </div>

                                    </div>
                                </div>


                            </div>

                            {{-- begin::Increase Salary Wrap --}}
                            <div class="md:ml-2 md:w-5/12 bg-pink-100 rounded-lg">
                                    <div
                                        class="pointer-events-auto w-[25.625rem] rounded-lg  text-[0.8125rem]  text-slate-700 shadow-xl shadow-black/5  ">

                                        <div class="flex justify-between py-1 px-3.5 text-xs text-slate-400">
                                            <div class="py-1">Salary Increase History</div>


                                             <livewire:admin.administration.teacher-staff.salary-history.salarystore :data='$tid' />


                                        </div>

                                        <div class="border-t border-slate-400/20 py-3 px-3.5">
                                            {{-- <div class="mb-1.5 text-[0.6875rem] font-semibold text-slate-500">
                                                <button wire:click='hi'>Click</button>
                                            </div> --}}
                                            <livewire:admin.administration.teacher-staff.salary-history.salaryindex :data='$tid' />

                                        </div>






                                    </div>
                            </div>
                            {{-- end::Increase Salary Wrap --}}
                        </div>
                    </div>

                    <div class="hidden p-5 bg-white rounded-lg dark:bg-gray-800" id="education" role="tabpanel" aria-labelledby="education-tab">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            This is the tab of Education
                        </p>
                    </div>

                    <div class="hidden p-5 bg-white rounded-lg dark:bg-gray-800" id="shift" role="tabpanel" aria-labelledby="shift-tab">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            This is the tab of Shift Schedule
                        </p>
                    </div>

                    <div class="hidden p-5 bg-white rounded-lg dark:bg-gray-800" id="publication" role="tabpanel" aria-labelledby="publication-tab">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            This is some placeholder of publication
                        </p>
                    </div>

                    <div class="hidden p-5 bg-white rounded-lg dark:bg-gray-800" id="research" role="tabpanel" aria-labelledby="research-tab">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            This is some placeholder of Research
                        </p>
                    </div>

                    <div class="hidden p-5 bg-white rounded-lg dark:bg-gray-800" id="documents" role="tabpanel" aria-labelledby="documents-tab">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            This is some placeholder of Documents
                        </p>
                    </div>

                    <div class="hidden p-5 bg-white rounded-lg dark:bg-gray-800" id="joining" role="tabpanel" aria-labelledby="joining-tab">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            This is some placeholder of joining
                        </p>
                    </div>

                    <div class="hidden p-5 bg-white rounded-lg dark:bg-gray-800" id="report" role="tabpanel" aria-labelledby="report-tab">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            This is some placeholder of Report
                        </p>
                    </div>

                    <div class="hidden p-5 bg-white rounded-lg dark:bg-gray-800" id="contacts" role="tabpanel" aria-labelledby="contacts-tab">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            This is some placeholder of Contacts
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
