<div style="padding:0; width: 100%;">
            @php
            $disabled = $errors->any()
            || empty($this->studentimage)
            || empty($this->session)
            || empty($this->class)
            || empty($this->group)
            || empty($this->section)
            || empty($this->nameen)

            ? true : false;
            @endphp

<div class="">
    <x-alerts.message />
</div>

            <div class="w-full mt-2">
                <form class="" wire:submit.prevent='store' enctype="multipart/form-data">

                    {{-- begin::Main Flex Wrapper-Admission Information --}}
                    <span class="text-lg font-consola font-light"><i class="fa-solid fa-square mr-1"></i> Academic Admission Information
                    </span>
                    <span class="text-xs font-semibold text-white">(N.B.: Fields marked with <i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i> are mandatory)</span>
                    <div class="flex flex-wrap flex-col">

                        <div class="md:flex">

                            {{-- begin::Student Images Upload --}}
                            <div class="md:w-2/12 md:p-1 mb-2 mr-1">
                                <label style="width: 167px; height: 200px; margin-top: 5px;"
                                    class="flex justify-center transition bg-white leading-5 shadow-xl shadow-black/5 hover:bg-slate-50 ring-2 ring-indigo-600 rounded-md appearance-none cursor-pointer hover:border-gray-400 focus:outline-none">
                                    @if ($studentimage)
                                    <img width='167px' height='200px' src="{{ $studentimage->temporaryUrl() }}">
                                    @else
                                    <div class="flex flex-col justify-center text-center px-4">

                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                        <span class="font-medium text-gray-600">

                                            <i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i> Drop Student Images to Attach, or
                                            <span class="text-blue-600 underline">browse</span>
                                        </span>
                                        <span class="text-xs">(591px * 709px)</span>
                                    <span class="text-xs">150kb Max.</span>
                                    </div>
                                    @endif
                                    <input wire:model='studentimage' type="file" name="file_upload" class="hidden">

                                </label>
                                <x-jet-input-error for='studentimage' />
                                <div wire:loading wire:target="studentimage">Uploading...</div>
                            </div>
                            {{-- end::Student Images Upload --}}

                            {{-- begin::Session, Class, Group --}}
                            <div class="md:w-5/12 md:p-1 ">

                                {{-- begin::Academic Session/Year --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="session" value="{{ __('Academic Session/Year') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                    <select wire:model='session'
                                        class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                        <option value="">Select Year</option>
                                        @foreach ($academysession as $val)
                                        <option value="{{ $val->year }}">
                                            {{ $val->year }}
                                            @if ($val->is_running === '1')
                                                (Session Running)
                                            @endif
                                        </option>
                                        @endforeach
                                    </select>
                                    <x-jet-input-error for='session' />
                                </div>
                                {{-- end::Academic Session/Year --}}

                                {{-- begin::Admission Class & Shift --}}
                                <div class="flex flex-wrap flex-col">
                                    <div class="md:flex">

                                           
                                            <div class="w-1/2 mb-2 mr-1">
                                                <x-jet-label class="mb-1" for="section" value="{{ __('Section') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                                <select wire:model='section'
                                                    class="block w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                                    <option value="">Select Section</option>
                                                    @foreach ($academysection as $val)
                                                    <option value="{{ $val->id  }}">{{ $val->sectionnameeng  }}</option>
                                                    @endforeach
            
                                                </select>
                                                <x-jet-input-error for='section' />
                                            </div>

                                            <div class="w-1/2 mb-2 ml-1">
                                                <x-jet-label class="mb-1" for="shift" value="{{ __('Admission Shift') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                                <select wire:model='shift'
                                                    class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                                    <option value="">Select Shift</option>
                                                    @foreach ($academyshift as $val)
                                                    <option value="{{ $val->shift }}">{{ $val->shift }}</option>
                                                    @endforeach
                                                </select>
                                                <x-jet-input-error for='shift' />
                                            </div>

                                    </div>
                                </div>
                                {{-- end::Admission Class & Shift --}}

                                {{-- begin::Group --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="group" value="{{ __('Group') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                    <select wire:model='group'
                                    class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                    <option value="">Select Group</option>
                                    @foreach ($academygroup as $val)
                                    <option value="{{ $val->id }}">{{ $val->groupname }}</option>
                                    @endforeach
                                    </select>
                                    <x-jet-input-error for='group' />
                                </div>
                                {{-- end::Group --}}

                            </div>
                            {{-- end::Session, Class, Group --}}

                            {{-- begin::Section, Unique Id, Admission Date --}}
                            <div class="md:w-5/12 md:p-1 ">

                                {{-- begin::Section --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="class" value="{{ __('Admission Class') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                    <select wire:model='class'
                                        class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                        <option value="">Select Class</option>
                                        @foreach ($academyclass as $val)
                                        <option value="{{ $val->classname }}">{{ $val->classname }}</option>
                                        @endforeach
                                    </select>
                                    <x-jet-input-error for='class' />
                                </div>
                                {{-- end::Section --}}

                                {{-- begin::Student Unique ID --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="uniqueid" value="{{ __('Student Unique ID') }}" />
                                    <x-jet-input wire:model='uniqueid' placeholder="Student unique id number..." class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='uniqueid' />
                                </div>
                                {{-- end::Student Unique ID --}}

                                {{-- begin::Admission Date --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="admissiondate" value="{{ __('Student Admission Date') }}" />
                                    <x-jet-input wire:model='admissiondate' class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-2
                                    text-sm
                                    font-normal
                                    text-gray-700
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="date" min="2001-01-01" max="2030-12-31"   />
                                    <x-jet-input-error for='admissiondate' />
                                </div>
                                {{-- end::Admission Date --}}

                            </div>
                            {{-- end::Section, Unique Id, Admission Date --}}


                        </div>

                    </div>
                    {{-- end::Main Flex Wrapper-Admission Information --}}


                    {{-- begin::Main Flex Wrapper-Student Personal Information --}}
                    <h3 class="text-lg font-consola font-light">
                        <i class="fa-solid fa-square mr-1"></i>
                        Student Personal Information
                    </h3>

                    <div class="flex flex-wrap flex-col">

                        <div class="md:flex">

                            {{-- begin::Student Name en & bn, Date of Birth --}}
                            <div class="md:w-3/12 md:p-1 ">

                                {{-- begin::Student Name English --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="nameen" value="{{ __('Full Name [en] (as on BRC/NID)') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                    <x-jet-input wire:model='nameen' placeholder="Full name in english..." class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='nameen' />
                                </div>
                                {{-- end::Student Name English --}}

                                 {{-- begin::Student Name Bangla --}}
                                 <div class="mb-2">

                                    <x-jet-label class="mb-1" for="namebn" value="{{ __('Full Name [bn] (as on BRC/NID)') }}" />
                                    <x-jet-input wire:model='namebn' value="" placeholder="(Optional)" class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='namebn' />

                                </div>
                                {{-- end::Student Name Bangla --}

                                {{-- begin::Student Date of Birth --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="dob" value="{{ __('Date of Birth (as on BRC/NID)') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                    <x-jet-input wire:model='dob' class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-2
                                    text-sm
                                    font-normal
                                    text-gray-700
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="date" min="1995-01-01" max="2030-12-31" />
                                    <x-jet-input-error for='dob' />
                                </div>
                                {{-- end::Student Date of Birth --}}

                            </div>
                            {{-- end::Student Name en & bn, Date of Birth --}}

                            {{-- begin::BRC Number, District of Birth, Gender --}}
                            <div class="md:w-3/12 md:p-1 ">

                                {{-- begin::Birth Registraton Number --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="brn" value="{{ __('Birth Registration/Passport Number') }}" />
                                    <x-jet-input wire:model='brn' placeholder="BRC/Passport Number..." class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='brn' />
                                </div>
                                {{-- end::Birth Registraton Number --}

                                {{-- begin::District of Birth --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="distbirth" value="{{ __('District of Birth') }}" />
                                    <select wire:model='distbirth'
                                        class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                        <option value="">Select District</option>
                                        @foreach ($districts as $val)
                                        <option value="{{ $val->districten }}">{{ $val->districten }}</option>
                                        @endforeach
                                    </select>
                                    <x-jet-input-error for='distbirth' />
                                </div>
                                {{-- end::District of Birth --}}

                                {{-- begin::Gender --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="gender" value="{{ __('Gender') }}" />
                                    <ul class="items-center w-full text-sm font-medium text-gray-900 bg-white rounded border border-gray-200 sm:flex dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                        <li class="w-full border-gray-200 sm:border-b-0 sm:border-r dark:border-gray-600">
                                            <div class="flex items-center pl-3">
                                                <input wire:model='gender' id="gender-male" type="radio" value="male" name="gender" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                                <label for="gender-male" class="py-2 w-full text-sm font-medium pl-2 text-gray-900 dark:text-gray-300">Male</label>
                                            </div>
                                        </li>

                                        <li class="w-full border-gray-200 sm:border-b-0 sm:border-r dark:border-gray-600">
                                            <div class="flex items-center pl-3">
                                                <input wire:model='gender' id="gender-female" type="radio" value="Female" name="gender" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                                <label for="gender-female" class="py-2 w-full text-sm font-medium pl-2 text-gray-900 dark:text-gray-300">Female</label>
                                            </div>
                                        </li>

                                        <li class="w-full dark:border-gray-600">
                                            <div class="flex items-center pl-3">
                                                <input wire:model='gender' id="gender-others" type="radio" value="Others" name="gender" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                                <label for="gender-others" class="py-2 pl-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">Others</label>
                                            </div>
                                        </li>
                                    </ul>
                                    <x-jet-input-error for='gender' />
                                </div>
                                {{-- end::Gender --}}

                            </div>
                            {{-- end::BRC Number, District of Birth, Gender --}}

                            {{-- begin::Religion, Nationality, Bloodgroup --}}
                            <div class="md:w-3/12 md:p-1 ">

                                {{-- begin::Religion --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="religion" value="{{ __('Religion') }}" />
                                    <select wire:model='religion'
                                        class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                        <option value="">Select Religion</option>
                                        @foreach ($religions as $val)
                                        <option value="{{ $val->religionname }}">{{ $val->religionname }}</option>
                                        @endforeach

                                    </select>
                                    <x-jet-input-error for='religion' />
                                </div>
                                {{-- end::Religion --}}

                                {{-- begin::Nationality --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="studentnationality" value="{{ __('Nationality') }}" />
                                    <select wire:model='studentnationality'
                                        class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                        <option value="">Select Nationality</option>
                                        @foreach ($nationalities as $val)
                                        <option value="{{ $val->nationality }}">{{ $val->nationality }} ({{ $val->iso }})</option>
                                        @endforeach

                                    </select>
                                    <x-jet-input-error for='studentnationality' />
                                </div>
                                {{-- end::Nationality --}}

                                {{-- begin::Blood Group --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="bloodgroup" value="{{ __('Blood Group') }}" />
                                    <select wire:model='bloodgroup'
                                        class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                        <option value="">Select Section</option>
                                        @foreach ($bloodgroups as $val)
                                            <option value="{{ $val->bloodgroupname }}">{{ $val->bloodgroupname }}</option>
                                        @endforeach

                                    </select>
                                    <x-jet-input-error for='bloodgroup' />
                                </div>
                                {{-- end::Blood Group --}}

                            </div>
                            {{-- end::Religion, Nationality, Bloodgroup --}}

                            {{-- begin::Disabilities, Tribal, Orphan --}}
                            <div class="md:w-3/12 md:p-1 ">

                                {{-- begin::Disabilities/Handicap --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="disabilities" value="{{ __('Is Disability ?') }}" />
                                    <select wire:model='disabilities'
                                        class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                        <option value="">Select Section</option>
                                        @foreach ($disabilitydata as $val)
                                        <option value="{{ $val->disabilitiestype }}">{{ $val->disabilitiestype }}</option>
                                        @endforeach
                                    </select>
                                    <x-jet-input-error for='disabilities' />
                                </div>
                                {{-- end::Disabilities/Handicap --}}

                                {{-- begin::Is Tribal --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="istribal" value="{{ __('Is Tribal ?') }}" />
                                    <ul class="items-center w-full text-sm font-medium text-gray-900 bg-white rounded border border-gray-200 sm:flex dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                        <li class="w-full border-gray-200 sm:border-b-0 sm:border-r dark:border-gray-600">
                                            <div class="flex items-center pl-3">
                                                <input wire:model='istribal' id="istribal-yes" type="radio" value="Yes" name="istribal" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                                <label for="istribal-yes" class="py-2 w-full text-sm font-medium pl-2 text-gray-900 dark:text-gray-300">Yes</label>
                                            </div>
                                        </li>

                                        <li class="w-full dark:border-gray-600">
                                            <div class="flex items-center pl-3">
                                                <input wire:model='istribal' id="istribal-no" type="radio" value="No" name="istribal" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                                <label for="istribal-no" class="py-2 pl-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">No</label>
                                            </div>
                                        </li>
                                    </ul>
                                    <x-jet-input-error for='istribal' />
                                </div>
                                {{-- end::Is Tribal --}}

                                {{-- begin::Is Orphan --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="isorphan" value="{{ __('Is Orphan ?') }}" />
                                    <ul class="items-center w-full text-sm font-medium text-gray-900 bg-white rounded border border-gray-200 sm:flex dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                        <li class="w-full border-gray-200 sm:border-b-0 sm:border-r dark:border-gray-600">
                                            <div class="flex items-center pl-3">
                                                <input wire:model='isorphan' id="isorphan-yes" type="radio" value="Yes" name="isorphan" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                                <label for="isorphan-yes" class="py-2 w-full text-sm font-medium pl-2 text-gray-900 dark:text-gray-300">Yes</label>
                                            </div>
                                        </li>

                                        <li class="w-full dark:border-gray-600">
                                            <div class="flex items-center pl-3">
                                                <input wire:model='isorphan' id="isorphan-no" type="radio" value="No" name="isorphan" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                                <label for="isorphan-no" class="py-2 pl-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">No</label>
                                            </div>
                                        </li>
                                    </ul>
                                    <x-jet-input-error for='isorphan' />
                                </div>
                                {{-- end::Is Orphan --}}



                            </div>
                            {{-- end::Disabilities, Tribal, Orphan --}}

                        </div>

                    </div>
                    {{-- end::Main Flex Wrapper-Student Personal Information --}}


                    {{-- begin::Main Flex Wrapper-Student Present Address --}}
                    <span class="text-lg font-consola font-light">
                        <i class="fa-solid fa-square mr-1"></i>
                        Student Present Address
                    </span>

                    <div class="flex flex-wrap flex-col">


                        <div class="md:flex">

                            {{-- begin::Village --}}
                            <div class="md:w-2/12 md:p-1 ">

                                {{-- begin::Village --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="presentvillage" value="{{ __('Village/House/City') }}" />
                                    <x-jet-input wire:model='presentvillage' placeholder="" class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='presentvillage' />
                                </div>
                                {{-- end::Village --}}

                            </div>
                            {{-- end::Village --}}

                             {{-- begin::Road --}}
                             <div class="md:w-2/12 md:p-1 ">

                                 {{-- begin::Road --}}
                                 <div class="mb-2">
                                    <x-jet-label class="mb-1" for="presentroad" value="{{ __('Road/Block/Sector') }}" />
                                    <x-jet-input wire:model='presentroad' placeholder="" class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='presentroad' />
                                </div>
                                {{-- end::Road --}}
                            </div>
                            {{-- end::Road --}}

                            {{-- begin::Post Office --}}
                            <div class="md:w-2/12 md:p-1 ">

                                {{-- begin::Post Office --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="presentpo" value="{{ __('Post Office') }}" />
                                    <x-jet-input wire:model='presentpo' placeholder="" class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='presentpo' />
                                </div>
                                {{-- end::Post Office --}}

                            </div>
                            {{-- end::Post Office --}}

                            {{-- begin::Post Code --}}
                            <div class="md:w-2/12 md:p-1 ">

                                 {{-- begin::Post Code --}}
                                 <div class="mb-2">
                                    <x-jet-label class="mb-1" for="presentpc" value="{{ __('Post Code') }}" />
                                    <x-jet-input wire:model='presentpc' placeholder="" class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='presentpc' />
                                </div>
                                {{-- end::Post Code --}}
                            </div>
                            {{-- end::Post Code --}}

                            {{-- begin::Police Station --}}
                            <div class="md:w-2/12 md:p-1 ">

                                {{-- begin::Police Station --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="presentps" value="{{ __('Police Station') }}" />
                                    <x-jet-input wire:model='presentps' placeholder="" class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='presentps' />
                                </div>
                                {{-- end::Police Station --}}

                            </div>
                            {{-- end::Police Station --}}

                            {{-- begin::District --}}
                            <div class="md:w-2/12 md:p-1 ">

                                 {{-- begin::District --}}
                                 <div class="mb-2">
                                    <x-jet-label class="mb-1" for="presentdist" value="{{ __('District') }}" />
                                    <x-jet-input wire:model='presentdist' placeholder="" class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='presentdist' />
                                </div>
                                {{-- end::District --}}
                            </div>
                            {{-- end::District --}}

                        </div>

                    </div>
                    {{-- end::Main Flex Wrapper-Student Present Address --}}



                    {{-- begin::Main Flex Wrapper-Student Permanent Address --}}
                    <div class=" mt-8">
                    <span class="text-lg font-consola font-light mr-3">
                        <i class="fa-solid fa-square mr-1"></i>
                        Student Permanent Address
                    </span>
                    <span class="">

                        <input wire:click="addressCopy" id="address-copy" type="checkbox" value="" class="w-4 h-4 text-blue-600 bg-gray-100 rounded border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label for="address-copy" class="ml-1 text-sm font-medium text-white dark:text-gray-300">Permanent address is the same as Present </label>

                    </span>
                    </div>

                    <div class="flex flex-wrap flex-col">


                        <div class="md:flex">

                            {{-- begin::Village --}}
                            <div class="md:w-2/12 md:p-1 ">

                                {{-- begin::Village --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="permanentvillage" value="{{ __('Village/House/City') }}" />
                                    <x-jet-input wire:model='permanentvillage' placeholder="" class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='permanentvillage' />
                                </div>
                                {{-- end::Village --}}

                            </div>
                            {{-- end::Village --}}

                             {{-- begin::Road --}}
                             <div class="md:w-2/12 md:p-1 ">

                                 {{-- begin::Road --}}
                                 <div class="mb-2">
                                    <x-jet-label class="mb-1" for="permanentroad" value="{{ __('Road/Block/Sector') }}" />
                                    <x-jet-input wire:model='permanentroad' placeholder="" class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='permanentroad' />
                                </div>
                                {{-- end::Road --}}
                            </div>
                            {{-- end::Road --}}

                            {{-- begin::Post Office --}}
                            <div class="md:w-2/12 md:p-1 ">

                                {{-- begin::Post Office --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="permanentpo" value="{{ __('Post Office') }}" />
                                    <x-jet-input wire:model='permanentpo' placeholder="" class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='permanentpo' />
                                </div>
                                {{-- end::Post Office --}}

                            </div>
                            {{-- end::Post Office --}}

                            {{-- begin::Post Code --}}
                            <div class="md:w-2/12 md:p-1 ">

                                 {{-- begin::Post Code --}}
                                 <div class="mb-2">
                                    <x-jet-label class="mb-1" for="permanentpc" value="{{ __('Post Code') }}" />
                                    <x-jet-input wire:model='permanentpc' placeholder="" class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='permanentpc' />
                                </div>
                                {{-- end::Post Code --}}
                            </div>
                            {{-- end::Post Code --}}

                            {{-- begin::Police Station --}}
                            <div class="md:w-2/12 md:p-1 ">


                                {{-- begin::Police Station --}}
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="permanentps" value="{{ __('Police Station') }}" />
                                    <x-jet-input wire:model='permanentps' placeholder="" class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='permanentps' />
                                </div>
                                {{-- end::Police Station --}}

                            </div>
                            {{-- end::Police Station --}}

                            {{-- begin::District --}}
                            <div class="md:w-2/12 md:p-1 ">

                                 {{-- begin::District --}}
                                 <div class="mb-2">
                                    <x-jet-label class="mb-1" for="permanentdist" value="{{ __('District') }}" />
                                    <x-jet-input wire:model='permanentdist' placeholder="" class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='permanentdist' />
                                </div>
                                {{-- end::District --}}
                            </div>
                            {{-- end::District --}}

                        </div>

                    </div>
                    {{-- end::Main Flex Wrapper-Student Permanent Address --}}



                    {{-- begin::Student Parental Information --}}
                    <h3 class="text-lg font-consola font-light mt-7">
                        <i class="fa-solid fa-square mr-1"></i>
                        Student Parental Information
                    </h3>
                    <div class="flex flex-wrap flex-col">


                        <div class="md:flex">

                            {{-- begin::Father's Information --}}
                            <div class="md:w-1/2 md:p-1 flex flex-wrap flex-col">
                                <div class="md:flex">

                                    <div class="md:w-1/2 lg:pr-1">

                                        {{-- begin::Father Name English --}}
                                        <div class="mb-2">
                                            <x-jet-label class="mb-1" for="fathernameen" value="{{ __('Fathers Name [en] (as on BRC/NID)') }}" />
                                            <x-jet-input wire:model='fathernameen' placeholder="" class="form-control
                                            block
                                            w-full
                                            px-3
                                            py-1.5
                                            text-base
                                            font-normal
                                            text-black
                                            bg-white
                                            border border-solid border-gray-300
                                            rounded
                                            transition
                                            ease-in-out
                                            m-0
                                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                            <x-jet-input-error for='fathernameen' />
                                        </div>
                                        {{-- end::Father Name English --}}

                                         {{-- begin::Father Name Bangla --}}
                                         <div class="mb-2">
                                            <x-jet-label class="mb-1" for="fathernamebn" value="{{ __('Fathers Name [bn] (as on BRC/NID)') }}" />
                                            <x-jet-input wire:model='fathernamebn' placeholder="" class="form-control
                                            block
                                            w-full
                                            px-3
                                            py-1.5
                                            text-base
                                            font-normal
                                            text-black
                                            bg-white
                                            border border-solid border-gray-300
                                            rounded
                                            transition
                                            ease-in-out
                                            m-0
                                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                            <x-jet-input-error for='fathernamebn' />
                                        </div>
                                        {{-- end::Father Name Bangla --}}

                                         {{-- begin::Father's Mobile Number --}}
                                         <div class="mb-2">
                                            <x-jet-label class="mb-1" for="fathermobile" value="{{ __('Fathers Mobile Number') }}" />
                                            <x-jet-input wire:model='fathermobile' placeholder="" class="form-control
                                            block
                                            w-full
                                            px-3
                                            py-1.5
                                            text-base
                                            font-normal
                                            text-black
                                            bg-white
                                            border border-solid border-gray-300
                                            rounded
                                            transition
                                            ease-in-out
                                            m-0
                                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                            <x-jet-input-error for='fathermobile' />
                                        </div>
                                        {{-- end::Father's Mobile Number --}}

                                         {{-- begin::Father's NID/Passport --}}
                                         <div class="mb-2">
                                            <x-jet-label class="mb-1" for="fathernid" value="{{ __('Fathers NID/Passport Number') }}" />
                                            <x-jet-input wire:model='fathernid' placeholder="" class="form-control
                                            block
                                            w-full
                                            px-3
                                            py-1.5
                                            text-base
                                            font-normal
                                            text-black
                                            bg-white
                                            border border-solid border-gray-300
                                            rounded
                                            transition
                                            ease-in-out
                                            m-0
                                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                            <x-jet-input-error for='fathernid' />
                                        </div>
                                        {{-- end::Father's NID/Passport --}}
                                    </div>

                                    <div class="md:w-1/2 lg:pl-1">


                                            {{-- begin::Father's Nationality --}}
                                            <div class="mb-2">
                                                <x-jet-label class="mb-1" for="fathernationality" value="{{ __('Fathers Nationality') }}" />
                                                <select wire:model='fathernationality'
                                                    class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                                    <option value="">Select Nationality</option>
                                                    @foreach ($nationalities as $val)
                                                    <option value="{{ $val->nationality }}">{{ $val->nationality }} ({{ $val->iso }})</option>
                                                    @endforeach
                                                </select>
                                                <x-jet-input-error for='fathernationality' />
                                            </div>
                                            {{-- end::Father's Nationality --}}

                                            {{-- begin::Father's Education --}}
                                            <div class="mb-2">
                                                <x-jet-label class="mb-1" for="fatheredu" value="{{ __('Fathers Education') }}" />
                                                <select wire:model='fatheredu'
                                                    class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                                    <option value="">Select Education</option>
                                                    @foreach ($education as $val)
                                                    <option class="uppercase" value="{{ $val->education }}">{{ $val->education }}</option>
                                                    @endforeach
                                                </select>
                                                <x-jet-input-error for='fatheredu' />
                                            </div>
                                            {{-- end::Father's Education --}}

                                            {{-- begin::Father's Profession --}}
                                            <div class="mb-2">
                                                <x-jet-label class="mb-1" for="fatherprofession" value="{{ __('Fathers Profession') }}" />
                                                <select wire:model='fatherprofession'
                                                    class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                                    <option value="">Select Profession</option>
                                                    @foreach ($prof as $val)
                                                    <option value="{{ $val->profession }}">{{ $val->profession }}</option>
                                                    @endforeach
                                                </select>
                                                <x-jet-input-error for='fatherprofession' />
                                            </div>
                                            {{-- end::Father's Profession --}}

                                            {{-- begin::Father's Yearly Income --}}
                                            <div class="mb-2">
                                                <x-jet-label class="mb-1" for="fatherincome" value="{{ __('Fathers Yearly Income (in taka)') }}" />
                                                <x-jet-input wire:model='fatherincome' placeholder="" class="form-control
                                                block
                                                w-full
                                                px-3
                                                py-1.5
                                                text-base
                                                font-normal
                                                text-black
                                                bg-white
                                                border border-solid border-gray-300
                                                rounded
                                                transition
                                                ease-in-out
                                                m-0
                                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                                <x-jet-input-error for='fatherincome' />
                                            </div>
                                            {{-- end::Father's Yearly Income --}}
                                    </div>

                                </div>
                            </div>
                            {{-- end::Father's Information --}}

                             {{-- begin::Mother's Information --}}
                            <div class="md:w-1/2 md:p-1 flex flex-wrap flex-col">
                                <div class="md:flex">

                                    <div class="md:w-1/2 lg:pr-1">

                                        {{-- begin::Mother Name English --}}
                                        <div class="mb-2">
                                            <x-jet-label class="mb-1" for="mothernameen" value="{{ __('Mothers Name [en] (as on BRC/NID)') }}" />
                                            <x-jet-input wire:model='mothernameen' placeholder="" class="form-control
                                            block
                                            w-full
                                            px-3
                                            py-1.5
                                            text-base
                                            font-normal
                                            text-black
                                            bg-white
                                            border border-solid border-gray-300
                                            rounded
                                            transition
                                            ease-in-out
                                            m-0
                                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                            <x-jet-input-error for='mothernameen' />
                                        </div>
                                        {{-- end::Mother Name English --}}

                                         {{-- begin::Mother Name Bangla --}}
                                         <div class="mb-2">
                                            <x-jet-label class="mb-1" for="mothernamebn" value="{{ __('Mothers Name [bn] (as on BRC/NID)') }}" />
                                            <x-jet-input wire:model='mothernamebn' placeholder="" class="form-control
                                            block
                                            w-full
                                            px-3
                                            py-1.5
                                            text-base
                                            font-normal
                                            text-black
                                            bg-white
                                            border border-solid border-gray-300
                                            rounded
                                            transition
                                            ease-in-out
                                            m-0
                                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                            <x-jet-input-error for='mothernamebn' />
                                        </div>
                                        {{-- end::Mother Name Bangla --}}

                                         {{-- begin::Mother's Mobile Number --}}
                                         <div class="mb-2">
                                            <x-jet-label class="mb-1" for="mothermobile" value="{{ __('Mothers Mobile Number') }}" />
                                            <x-jet-input wire:model='mothermobile' placeholder="" class="form-control
                                            block
                                            w-full
                                            px-3
                                            py-1.5
                                            text-base
                                            font-normal
                                            text-black
                                            bg-white
                                            border border-solid border-gray-300
                                            rounded
                                            transition
                                            ease-in-out
                                            m-0
                                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                            <x-jet-input-error for='mothermobile' />
                                        </div>
                                        {{-- end::Mother's Mobile Number --}}

                                         {{-- begin::Mother's NID/Passport --}}
                                         <div class="mb-2">
                                            <x-jet-label class="mb-1" for="mothernid" value="{{ __('Mothers NID/Passport Number') }}" />
                                            <x-jet-input wire:model='mothernid' placeholder="" class="form-control
                                            block
                                            w-full
                                            px-3
                                            py-1.5
                                            text-base
                                            font-normal
                                            text-black
                                            bg-white
                                            border border-solid border-gray-300
                                            rounded
                                            transition
                                            ease-in-out
                                            m-0
                                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                            <x-jet-input-error for='mothernid' />
                                        </div>
                                        {{-- end::Mother's NID/Passport --}}
                                    </div>

                                    <div class="md:w-1/2 lg:pl-1">

                                            {{-- begin::Mother's Nationality --}}
                                            <div class="mb-2">
                                                <x-jet-label class="mb-1" for="mothernationality" value="{{ __('Mothers Nationality') }}" />
                                                <select wire:model='mothernationality'
                                                    class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                                    <option value="">Select Nationality</option>
                                                    @foreach ($nationalities as $val)
                                                    <option value="{{ $val->nationality }}">{{ $val->nationality }} ({{ $val->iso }})</option>
                                                    @endforeach
                                                </select>
                                                <x-jet-input-error for='mothernationality' />
                                            </div>
                                            {{-- end::Mother's Nationality --}}

                                            {{-- begin::Mother's Education --}}
                                            <div class="mb-2">
                                                <x-jet-label class="mb-1" for="motheredu" value="{{ __('Mothers Education') }}" />
                                                <select wire:model='motheredu'
                                                    class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                                    <option value="">Select Education</option>
                                                    @foreach ($education as $val)
                                                    <option class="uppercase" value="{{ $val->education }}">{{ $val->education }}</option>
                                                    @endforeach
                                                </select>
                                                <x-jet-input-error for='motheredu' />
                                            </div>
                                            {{-- end::Mother's Education --}}

                                            {{-- begin::Mother's Profession --}}
                                            <div class="mb-2">
                                                <x-jet-label class="mb-1" for="motherprofession" value="{{ __('Mothers Profession') }}" />
                                                <select wire:model='motherprofession'
                                                    class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                                    <option value="">Select Profession</option>
                                                    @foreach ($prof as $val)
                                                    <option value="{{ $val->profession }}">{{ $val->profession }}</option>
                                                    @endforeach
                                                </select>
                                                <x-jet-input-error for='motherprofession' />
                                            </div>
                                            {{-- end::Mother's Profession --}}

                                            {{-- begin::Mother's Yearly Income --}}
                                            <div class="mb-2">
                                                <x-jet-label class="mb-1" for="motherincome" value="{{ __('Mothers Yearly Income (in taka)') }}" />
                                                <x-jet-input wire:model='motherincome' placeholder="" class="form-control
                                                block
                                                w-full
                                                px-3
                                                py-1.5
                                                text-base
                                                font-normal
                                                text-black
                                                bg-white
                                                border border-solid border-gray-300
                                                rounded
                                                transition
                                                ease-in-out
                                                m-0
                                                focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                                <x-jet-input-error for='motherincome' />
                                            </div>
                                            {{-- end::Mother's Yearly Income --}}
                                    </div>

                                </div>
                            </div>
                            {{-- end::Mother's Information --}}

                        </div>

                    </div>
                    {{-- end::Student Parental Information --}}


                    {{-- begin::Guardian Information --}}
                    <h3 class="text-lg font-consola font-light">
                        <i class="fa-solid fa-square mr-1"></i>
                        Student Guardian Information
                    </h3>
                    <div class="flex flex-wrap flex-col">


                        <div class="md:flex">

                            {{-- begin::Guardian Name --}}
                            <div class="md:w-2/12 md:p-1 ">
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="guardianname" value="{{ __('Guardian Name') }}" />
                                    <x-jet-input wire:model='guardianname' placeholder="" class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='guardianname' />
                                </div>
                            </div>
                            {{-- end::Guardian Name --}}

                             {{-- begin::Guardian with relation --}}
                             <div class="md:w-2/12 md:p-1 ">
                                 <div class="mb-2">
                                    <x-jet-label class="mb-1" for="relation" value="{{ __('Guardian with Relation') }}" />
                                    <select wire:model='relation'
                                        class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                        <option value="">Select Reationship</option>
                                        @foreach ($relations as $val)
                                        <option value="{{ $val->relationship }}">{{ $val->relationship }}</option>
                                        @endforeach
                                    </select>
                                    <x-jet-input-error for='relation' />
                                </div>
                            </div>
                            {{-- end::Guardian with relation --}}

                            {{-- begin::Guardian Mobile Number --}}
                            <div class="md:w-2/12 md:p-1 ">
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="guardianmobile" value="{{ __('Guardian Mobile Number') }}" />
                                    <x-jet-input wire:model='guardianmobile' placeholder="" class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='guardianmobile' />
                                </div>
                            </div>
                            {{-- end::Guardian Mobile Number --}}

                            {{-- begin::Guardian NID/Passport --}}
                            <div class="md:w-2/12 md:p-1 ">
                                 <div class="mb-2">
                                    <x-jet-label class="mb-1" for="guardiannid" value="{{ __('Guardian NID/Passport') }}" />
                                    <x-jet-input wire:model='guardiannid' placeholder="" class="form-control
                                    block
                                    w-full
                                    px-3
                                    py-1.5
                                    text-base
                                    font-normal
                                    text-black
                                    bg-white
                                    border border-solid border-gray-300
                                    rounded
                                    transition
                                    ease-in-out
                                    m-0
                                    focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                                    <x-jet-input-error for='guardiannid' />
                                </div>
                            </div>
                            {{-- end::Guardian NID/Passport --}}

                            {{-- begin::Guardian Nationality --}}
                            <div class="md:w-2/12 md:p-1 ">
                                <div class="mb-2">
                                    <x-jet-label class="mb-1" for="guardiannationality" value="{{ __('Guardian Nationality') }}" />
                                    <select wire:model='guardiannationality'
                                        class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                        <option value="">Select Nationality</option>
                                        @foreach ($nationalities as $val)
                                            <option value="{{ $val->nationality }}">{{ $val->nationality }} ({{ $val->iso }})</option>
                                        @endforeach
                                    </select>
                                    <x-jet-input-error for='guardiannationality' />
                                </div>
                            </div>
                            {{-- end::Guardian Nationality --}}

                            {{-- begin::Guardian Profession --}}
                            <div class="md:w-2/12 md:p-1 ">
                                 <div class="mb-2">
                                    <x-jet-label class="mb-1" for="guardianprof" value="{{ __('Guardian Profession') }}" />
                                    <select wire:model='guardianprof'
                                        class="block appearance-none w-full bg-white border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                        <option value="">Select Profession</option>
                                        @foreach ($prof as $val)
                                        <option value="{{ $val->profession }}">{{ $val->profession }}</option>
                                        @endforeach
                                    </select>
                                    <x-jet-input-error for='guardianprof' />
                                </div>
                            </div>
                            {{-- end::Guardian Profession --}}

                        </div>

                    </div>
                    {{-- end::Guardian Information --}}



<br>

                    {{-- Submit Button --}}
                    <x-buttons.primary style="display: block;" class="w-full text-center" wire:target='store' wire:loading.attr='disabled' type='submit'
                        :disabled='$disabled'>
                        Save Data in Database
                    </x-buttons.primary>
<br>
                </form>
            </div>

</div>
