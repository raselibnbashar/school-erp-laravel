{{-- begin::Page Title --}}
@section('pagetitle', 'Teachers & Staff Manage')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('teacher-and-staff-manage-active', '#4f46e5')
{{-- end::Page Select Color --}}

<div style="padding:0; width: 90%;">
    @php
    $disabled = $errors->any()
    || empty($this->name)
    || empty($this->designation)
    || empty($this->faculty)
    || empty($this->mobile)
    || empty($this->shift)
    || empty($this->shiftstart)
    || empty($this->shiftend)
    || empty($this->frontserial)
    || empty($this->address)

    ? true : false;
    @endphp


    <div class="w-full mt-2">
        <form class="" wire:submit.prevent='store' enctype="multipart/form-data">

            {{-- begin::Main Flex Wrapper-Official Information --}}
            <span class="text-lg font-consola font-light"><i class="fa-solid fa-square mr-1"></i> Official Information
            </span>
            <span class="text-xs font-semibold text-white">(N.B.: Fields marked with <i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i> are mandatory)</span>
            <div class="flex flex-wrap flex-col">

                <div class="md:flex">

                    {{-- begin::Images Upload --}}
                    <div class="md:w-2/12 md:p-1 mr-1">
                        <label style="width: 167px; height: 200px; margin-top: 5px;"
                            class="flex justify-center transition bg-white opacity-90 leading-5 shadow-xl shadow-black/5 hover:bg-slate-50 ring-2 ring-indigo-600 rounded-md appearance-none cursor-pointer hover:border-gray-400 focus:outline-none">
                            @if ($image)
                            <img class="rounded-md" width='167px' height='200px' src="{{ $image->temporaryUrl() }}">
                            @else
                            <div class="flex flex-col justify-center text-center px-4">

                                <i class="fa-solid fa-cloud-arrow-up"></i>
                                <span class="font-medium text-gray-600">

                                    Drop Images to Attach, or
                                    <span class="text-blue-600 underline">browse</span>
                                </span>
                                (591px * 709px)
                                <div class="text-xs" wire:loading wire:target="image">Uploading...</div>
                            </div>
                            @endif
                            <input wire:model='image' type="file" name="file_upload" class="hidden">

                        </label>
                        <x-jet-input-error for='image' />

                    </div>
                    {{-- end::Images Upload --}}

                    {{-- begin::Name, Designation, Faculty, Mobile --}}
                    <div class="md:w-4/12 md:p-1 ">

                        {{-- begin::Name --}}
                        <div class="mb-2">
                            <x-jet-label class="mb-1" for="name" value="{{ __('Full Name [en] (as on NID/Passport)') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                            <x-jet-input wire:model='name' placeholder="Full name in english..." class="form-control
                            block
                            w-full
                            px-3
                            py-1.5
                            text-base
                            font-normal
                            text-black
                            bg-gradient-to-l from-white to-gray-200 opacity-100
                            border border-solid border-gray-300
                            rounded
                            transition
                            ease-in-out
                            m-0
                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" autofocus/>
                            <x-jet-input-error for='name' />
                        </div>
                        {{-- end::Name --}}

                        {{-- begin::Designation, Faculty --}}
                        <div class="mb-2 flex flex-wrap flex-col">
                            <div class="md:flex">

                                    <div class="md:mr-1">
                                        <x-jet-label class="mb-1" for="designation" value="{{ __('Designation') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                        <select wire:model='designation'
                                            class="block appearance-none w-full bg-gradient-to-l from-white to-gray-200 opacity-100 border border-gray-200 text-gray-700 py-2 px-2 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                            <option value="">Select Designation</option>
                                            <option value="PRINCIPAL">PRINCIPAL</option>
                                            <option value="VICE PRINCIPAL">VICE PRINCIPAL</option>
                                            <option value="HEAD TEACHER">HEAD TEACHER</option>
                                            <option value="ASSISTANT HEAD TEACHER">ASSISTANT HEAD TEACHER</option>
                                            <option value="LECTURER">LECTURER</option>
                                            <option value="SENIOR TEACHER">SENIOR TEACHER</option>
                                            <option value="TEACHER">TEACHER</option>
                                            <option value="LAB ASSISTANT">LAB ASSISTANT</option>
                                            <option value="LIBRARIAN">LIBRARIAN</option>
                                            <option value="ACCOUNTANT">ACCOUNTANT</option>
                                            <option value="CASHIER">CASHIER</option>
                                            <option value="REGISTER">REGISTER</option>
                                            <option value="OFFICE ASSISTANT">OFFICE ASSISTANT</option>
                                            <option value="PEON">PEON</option>
                                            <option value="BOY">BOY</option>
                                            <option value="AYA">AYA</option>
                                            <option value="NIGHT GUARD">NIGHT GUARD</option>
                                            <option value="GUARD">GUARD</option>
                                            <option value="OTHER">OTHER</option>
                                        </select>
                                        <x-jet-input-error for='designation' />
                                    </div>

                                    <div class="md:ml-1">
                                        <x-jet-label class="mb-1" for="faculty" value="{{ __('Faculty/Department') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                        <select wire:model='faculty'
                                            class="block appearance-none w-full bg-gradient-to-l from-white to-gray-200 opacity-100 border border-gray-200 text-gray-700 py-2 px-2 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                            <option value="">Select Faculty</option>
                                            <option value="SCIENCE">SCIENCE</option>
                                            <option value="ARTS">ARTS</option>
                                            <option value="COMMERCE">COMMERCE</option>
                                            <option value="OFFICE MANAGEMENT">OFFICE MANAGEMENT</option>
                                            <option value="ICT">ICT</option>
                                            <option value="OTHERS">OTHERS</option>

                                        </select>
                                        <x-jet-input-error for='faculty' />
                                    </div>

                            </div>
                        </div>
                        {{-- end::Designation, Faculty --}}

                        {{-- begin::Mobile --}}
                        <div class="mb-2">
                            <x-jet-label class="mb-1" for="mobile" value="{{ __('Mobile Number') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                            <x-jet-input wire:model='mobile' class="form-control
                            block
                            w-full
                            px-3
                            py-1.5
                            text-base
                            font-normal
                            text-black
                            bg-gradient-to-l from-white to-gray-200 opacity-100
                            border border-solid border-gray-300
                            rounded
                            transition
                            ease-in-out
                            m-0
                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                            <x-jet-input-error for='mobile' />
                        </div>
                        {{-- end::Mobile --}}

                    </div>
                    {{-- end::Name, Designation, Faculty, Mobile --}}

                    {{-- begin::Is MPO, Shift --}}
                    <div class="md:w-4/12 md:p-1 ">

                        {{-- begin::Is MPO --}}
                        <div class="mb-2">
                            <x-jet-label class="mb-1" for="mpo" value="{{ __('Is MPO ?') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                            <ul class="items-center w-full text-sm font-medium text-gray-900 bg-white rounded opacity-100 border border-gray-200 sm:flex dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <li class="w-full border-gray-200 sm:border-b-0 sm:border-r dark:border-gray-600">
                                    <div class="flex items-center pl-3">
                                        <input wire:model='mpo' id="mpo-yes" type="radio" value="Yes" name="mpo" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                        <label for="mpo-yes" class="py-2 w-full text-sm font-medium pl-2 text-gray-900 dark:text-gray-300">Yes </label>
                                    </div>
                                </li>

                                <li class="w-full dark:border-gray-600">
                                    <div class="flex items-center pl-3">
                                        <input wire:model='mpo' id="mpo-no" type="radio" value="No" name="mpo" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                        <label for="mpo-no" class="py-2 pl-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">No</label>
                                    </div>
                                </li>
                            </ul>
                            <x-jet-input-error for='mpo' />
                        </div>
                        {{-- end::Is MPO --}}

                        {{-- begin::Shift & Is Full Time Teacher --}}
                        <div class="flex flex-wrap mb-2 flex-col">
                            <div class="md:flex">

                                    <div class="md:mr-1">
                                        <x-jet-label class="mb-1" for="shift" value="{{ __('Shift Name') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                        <select wire:model='shift'
                                            class="block appearance-none w-full bg-gradient-to-l from-white to-gray-200 opacity-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                            <option value="">Select Shift</option>
                                            @foreach ($academyshift as $val)
                                            <option value="{{ $val->shift }}">{{ $val->shift }}</option>
                                            @endforeach
                                        </select>
                                        <x-jet-input-error for='shift' />
                                    </div>


                                    <div class="md:ml-1">
                                        <x-jet-label class="mb-1" for="timestatus" value="{{ __('Is Full Time Teacher?') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                        <select wire:model='timestatus'
                                            class="block appearance-none w-full bg-gradient-to-l from-white to-gray-200 opacity-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                            <option value="">Select Option</option>
                                            <option value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                        <x-jet-input-error for='timestatus' />
                                    </div>


                            </div>
                        </div>
                        {{-- end::Shift & Is Full Time Teacher --}}

                        {{-- begin::Shift Start & End --}}
                        <div class="mb-2 flex flex-wrap flex-col ">
                            <div class="md:flex">

                                    <div class="md:mr-1">
                                        <x-jet-label class="mb-1" for="shiftstart" value="{{ __('Shift Start Time') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                        <x-jet-input wire:model='shiftstart' class="form-control
                                        block
                                        w-full
                                        px-3
                                        py-1.5
                                        text-base
                                        font-normal
                                        text-black
                                        bg-gradient-to-l from-white to-gray-200 opacity-100
                                        border border-solid border-gray-300
                                        rounded
                                        transition
                                        ease-in-out
                                        m-0
                                        focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="time" />
                                        <x-jet-input-error for='shiftstart' />
                                    </div>


                                    <div class="md:ml-1">
                                        <x-jet-label class="mb-1" for="shiftend" value="{{ __('Shift End Time') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                        <x-jet-input wire:model='shiftend' class="form-control
                                        block
                                        w-full
                                        px-3
                                        py-1.5
                                        text-base
                                        font-normal
                                        text-black
                                        bg-gradient-to-l from-white to-gray-200 opacity-100
                                        border border-solid border-gray-300
                                        rounded
                                        transition
                                        ease-in-out
                                        m-0
                                        focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="time" />
                                        <x-jet-input-error for='shiftend' />
                                    </div>


                            </div>
                        </div>
                        {{-- end::Shift Start & End --}}

                    </div>
                    {{-- end::Is MPO, Shift  --}}

                    {{-- begin::Experience, Active, NID --}}
                    <div class="md:w-4/12 md:p-1 ">

                        {{-- begin::Work Period Start & End --}}
                        <div class="mb-2 flex flex-wrap flex-col">
                            <div class="md:flex">

                                    <div class="md:mr-1">
                                        <x-jet-label class="mb-1" for="periodstart" value="{{ __('Work Period Start Date') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                                        <x-jet-input wire:model='periodstart' class="form-control
                                        block
                                        w-full
                                        px-3
                                        py-1.5
                                        text-base
                                        font-normal
                                        text-black
                                        bg-gradient-to-l from-white to-gray-200 opacity-100
                                        border border-solid border-gray-300
                                        rounded
                                        transition
                                        ease-in-out
                                        m-0
                                        focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="date" min="2001-01-01" max="2030-12-31"  autofocus />
                                        <x-jet-input-error for='periodstart' />
                                    </div>


                                    <div class="md:ml-1">
                                        <x-jet-label class="mb-1" for="periodend" value="{{ __('Work Period End Date') }}" />
                                        <x-jet-input wire:model='periodend' class="form-control
                                        block
                                        w-full
                                        px-3
                                        py-1.5
                                        text-base
                                        font-normal
                                        text-black
                                        bg-gradient-to-l from-white to-gray-200 opacity-100
                                        border border-solid border-gray-300
                                        rounded
                                        transition
                                        ease-in-out
                                        m-0
                                        focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="date" min="2001-01-01" max="2030-12-31"  autofocus />
                                        <x-jet-input-error for='periodend' />
                                    </div>


                            </div>
                        </div>
                        {{-- end::Work Period Start & End --}}

                        {{-- begin::Is Active --}}
                        <div class="mb-2">
                            <x-jet-label class="mb-1" for="active" value="{{ __('Is Active?') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                            <ul class="items-center w-full text-sm font-medium text-gray-900 bg-white rounded opacity-100 border border-gray-200 sm:flex dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <li class="w-full border-gray-200 sm:border-b-0 sm:border-r dark:border-gray-600">
                                    <div class="flex items-center pl-3">
                                        <input wire:model='active' id="active-yes" type="radio" value="1" name="active" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                        <label for="active-yes" class="py-2 w-full text-sm font-medium pl-2 text-gray-900 dark:text-gray-300">Yes </label>
                                    </div>
                                </li>

                                <li class="w-full dark:border-gray-600">
                                    <div class="flex items-center pl-3">
                                        <input wire:model='active' id="active-no" type="radio" value="0" name="active" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                        <label for="active-no" class="py-2 pl-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">No</label>
                                    </div>
                                </li>
                            </ul>
                            <x-jet-input-error for='active' />
                        </div>
                        {{-- end::Is Active --}}

                        {{-- begin::NID/Passport --}}
                        <div class="mb-2">
                            <x-jet-label class="mb-1" for="nid" value="{{ __('NID/Passport Number') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                            <x-jet-input wire:model='nid' class="form-control
                            block
                            w-full
                            px-3
                            py-1.5
                            text-base
                            font-normal
                            text-black
                            bg-gradient-to-l from-white to-gray-200 opacity-100
                            border border-solid border-gray-300
                            rounded
                            transition
                            ease-in-out
                            m-0
                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                            <x-jet-input-error for='nid' />
                        </div>
                        {{-- end::NID/Passport --}}

                    </div>
                    {{-- end::Experience, Active, NID --}}

                </div>

            </div>

            <div class="flex flex-wrap flex-col">
                <div class="md:flex">


                    {{-- begin::Address --}}
                    <div class="md:w-1/2 md:px-1 ">

                        {{-- begin::Address --}}
                        <div class="mb-2">
                            <x-jet-label class="mb-1" for="address" value="{{ __('Mailing Address') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                            <textarea id="teacher-staff-address" wire:model='address' class="form-control
                            block
                            w-full
                            px-3
                            py-1.5
                            text-base
                            font-normal
                            text-black
                            bg-gradient-to-l from-white to-gray-200 opacity-100
                            border border-solid border-gray-300
                            rounded
                            transition
                            ease-in-out
                            m-0
                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none">

                            </textarea>
                            <x-jet-input-error for='address' />
                        </div>
                        {{-- end::Address --}}

                    </div>
                    {{-- end::Address --}}

                     {{-- begin::About --}}
                     <div class="md:w-1/2 md:px-1 ">

                         {{-- begin::About --}}
                         <div class="mb-2">
                            <x-jet-label class="mb-1" for="about" value="{{ __('About the Teacher') }}" />
                            <textarea id="teacher-staff-about" wire:model='about' placeholder="" class="form-control
                            block
                            w-full
                            px-3
                            py-1.5
                            text-base
                            font-normal
                            text-black
                            bg-gradient-to-l from-white to-gray-200 opacity-100
                            border border-solid border-gray-300
                            rounded
                            transition
                            ease-in-out
                            m-0
                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none">

                            </textarea>
                            <x-jet-input-error for='about' />
                        </div>
                        {{-- end::About --}}
                    </div>
                    {{-- end::About --}}



                </div>

            </div>
            {{-- end::Main Flex Wrapper-Official Information --}}

            {{-- begin::Main Flex Wrapper-Student Personal Information --}}
            <h3 class="text-lg font-consola font-light mt-6">
                <i class="fa-solid fa-square mr-1"></i>
                Personal Information
            </h3>

            <div class="flex flex-wrap flex-col">

                <div class="md:flex">

                    {{-- begin::DOB, Gender, Bloodgroup --}}
                    <div class="md:w-3/12 md:p-1 ">

                        {{-- begin::DOB --}}
                        <div class="mb-2">
                            <x-jet-label class="mb-1" for="dob" value="{{ __('Date of Birth') }}" />
                            <x-jet-input wire:model.debounce.1ms='dob' class="form-control
                            block
                            w-full
                            px-3
                            py-1.5
                            text-base
                            font-normal
                            text-black
                            bg-gradient-to-l from-white to-gray-200 opacity-100
                            border border-solid border-gray-300
                            rounded
                            transition
                            ease-in-out
                            m-0
                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="date" min="1970-01-01" max="2030-12-31"  autofocus />
                            <x-jet-input-error for='dob' />
                        </div>
                        {{-- end::DOB --}}

                         {{-- begin::Gender --}}
                        <div class="mb-2">
                            <x-jet-label class="mb-1" for="gender" value="{{ __('Gender') }}" />
                            <ul class="items-center w-full text-sm font-medium text-gray-900 bg-white rounded opacity-100 border border-gray-200 sm:flex dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <li class="w-full border-gray-200 sm:border-b-0 sm:border-r dark:border-gray-600">
                                    <div class="flex items-center pl-3">
                                        <input wire:model='gender' id="gender-male" type="radio" value="ale" name="gender" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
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

                        {{-- begin::Blood Group --}}
                        <div class="mb-2">
                            <x-jet-label class="mb-1" for="bloodgroup" value="{{ __('Blood Group') }}" />
                            <select wire:model='bloodgroup'
                                class="block appearance-none w-full bg-gradient-to-l from-white to-gray-200 opacity-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                <option value="">Select Option</option>
                                @foreach ($bloodgroups as $val)
                                    <option value="{{ $val->bloodgroupname }}">{{ $val->bloodgroupname }}</option>
                                @endforeach

                            </select>
                            <x-jet-input-error for='bloodgroup' />
                        </div>
                        {{-- end::Blood Group --}}

                    </div>
                    {{-- end::DOB, Gender, Bloodgroup --}}

                    {{-- begin::Father, Mother, Marital Status --}}
                    <div class="md:w-3/12 md:p-1 ">

                        {{-- begin::Father's Name --}}
                        <div class="mb-2">
                            <x-jet-label class="mb-1" for="father" value="{{ __('Fathers Name') }}" />
                            <x-jet-input wire:model='father' class="form-control
                            block
                            w-full
                            px-3
                            py-1.5
                            text-base
                            font-normal
                            text-black
                            bg-gradient-to-l from-white to-gray-200 opacity-100
                            border border-solid border-gray-300
                            rounded
                            transition
                            ease-in-out
                            m-0
                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                            <x-jet-input-error for='father' />
                        </div>
                        {{-- end::Father's Name --}

                        {{-- begin::Mother's Name --}}
                        <div class="mb-2">
                            <x-jet-label class="mb-1" for="mother" value="{{ __('Mothers Name') }}" />
                            <x-jet-input wire:model='mother' class="form-control
                            block
                            w-full
                            px-3
                            py-1.5
                            text-base
                            font-normal
                            text-black
                            bg-gradient-to-l from-white to-gray-200 opacity-100
                            border border-solid border-gray-300
                            rounded
                            transition
                            ease-in-out
                            m-0
                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                            <x-jet-input-error for='mother' />
                        </div>
                        {{-- end::Mother's Name --}



                        {{-- begin::Gender --}}
                        <div class="mb-2">
                            <x-jet-label class="mb-1" for="maritalstatus" value="{{ __('Marital Status') }}" />
                            <ul class="items-center w-full text-xs font-medium text-gray-900 bg-white rounded opacity-100 border border-gray-200 sm:flex dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <li class="w-full border-gray-200 sm:border-b-0 sm:border-r dark:border-gray-600">
                                    <div class="flex items-center pl-3">
                                        <input wire:model='maritalstatus' id="maritalstatus-male" type="radio" value="Married" name="maritalstatus" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                        <label for="maritalstatus-male" class="py-2 w-full text-sm font-medium pl-2 text-gray-900 dark:text-gray-300">Married</label>
                                    </div>
                                </li>

                                <li class="w-full border-gray-200 sm:border-b-0 sm:border-r dark:border-gray-600">
                                    <div class="flex items-center pl-3">
                                        <input wire:model='maritalstatus' id="maritalstatus-female" type="radio" value="Unmarried" name="maritalstatus" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                        <label for="maritalstatus-female" class="py-2 w-full text-sm font-medium pl-2 text-gray-900 dark:text-gray-300">Unmarried</label>
                                    </div>
                                </li>

                                <li class="w-full dark:border-gray-600">
                                    <div class="flex items-center pl-3">
                                        <input wire:model='maritalstatus' id="maritalstatus-others" type="radio" value="Others" name="maritalstatus" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500">
                                        <label for="maritalstatus-others" class="py-2 pl-2 w-full text-sm font-medium text-gray-900 dark:text-gray-300">Others</label>
                                    </div>
                                </li>
                            </ul>
                            <x-jet-input-error for='maritalstatus' />
                        </div>
                        {{-- end::Gender --}}

                    </div>
                    {{-- end::Father, Mother, Marital Status --}}

                    {{-- begin::Spouse, Religion, Nationality --}}
                    <div class="md:w-3/12 md:p-1 ">

                        {{-- begin::Spouse Name --}}
                        <div class="mb-2">
                            <x-jet-label class="mb-1" for="spouse" value="{{ __('Spouse Name (if is married)') }}" />
                            <x-jet-input wire:model='spouse' placeholder="(optional)" class="form-control
                            block
                            w-full
                            px-3
                            py-1.5
                            text-base
                            font-normal
                            text-black
                            bg-gradient-to-l from-white to-gray-200 opacity-100
                            border border-solid border-gray-300
                            rounded
                            transition
                            ease-in-out
                            m-0
                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="text" />
                            <x-jet-input-error for='spouse' />
                        </div>
                        {{-- end::Spouse Name --}

                        {{-- begin::Religion --}}
                        <div class="mb-2">
                            <x-jet-label class="mb-1" for="religion" value="{{ __('Religion') }}" />
                            <select wire:model='religion'
                                class="block appearance-none w-full bg-gradient-to-l from-white to-gray-200 opacity-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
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
                            <x-jet-label class="mb-1" for="nationality" value="{{ __('Nationality') }}" />
                            <select wire:model='nationality'
                                class="block appearance-none w-full bg-gradient-to-l from-white to-gray-200 opacity-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                <option value="">Select Nationality</option>
                                @foreach ($nationalities as $val)
                                <option value="{{ $val->nationality }}">{{ $val->nationality }} ({{ $val->iso }})</option>
                                @endforeach

                            </select>
                            <x-jet-input-error for='nationality' />
                        </div>
                        {{-- end::Nationality --}}

                    </div>
                    {{-- end::Spouse, Religion, Nationality --}}

                    {{-- begin::Email, Signature --}}
                    <div class="md:w-3/12 md:p-1 ">

                        {{-- begin::Email --}}
                        <div class="mb-2">
                            <x-jet-label class="mb-1" for="email" value="{{ __('E-mail') }}" />
                            <x-jet-input wire:model='email' class="form-control
                            block
                            w-full
                            px-3
                            py-1.5
                            text-base
                            font-normal
                            text-black
                            bg-gradient-to-l from-white to-gray-200 opacity-100
                            border border-solid border-gray-300
                            rounded
                            transition
                            ease-in-out
                            m-0
                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="email" />
                            <x-jet-input-error for='email' />
                        </div>
                        {{-- end::Email --}


                         {{-- begin::Front Pages Serial --}}
                         <div class="mb-2">
                            <x-jet-label class="mb-1" for="frontserial" value="{{ __('Front in Showing Serial') }}" /><i style="font-size: 10px;" class="fa-solid fa-star-of-life text-red-500"></i>
                            <x-jet-input wire:model='frontserial' class="form-control
                            block
                            w-full
                            px-3
                            py-1.5
                            text-base
                            font-normal
                            text-black
                            bg-gradient-to-l from-white to-gray-200 opacity-100
                            border border-solid border-gray-300
                            rounded
                            transition
                            ease-in-out
                            m-0
                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="number" />
                            <x-jet-input-error class="text-xs" for='frontserial' />
                        </div>
                        {{-- end::Front Pages Serial --}



                        {{-- begin::Is Tribal --}}
                        <div class="mb-2">
                            <x-jet-label class="mb-1" for="email" value="{{ __('Signature Upload (300px * 80px)') }}" />
                            <label style="width: auto; height: 38px;"
                            class="flex justify-center transition bg-white opacity-90 leading-5 shadow-xl shadow-black/5 hover:bg-slate-50 ring-2 ring-indigo-600 rounded appearance-none cursor-pointer hover:border-gray-400 focus:outline-none">
                            @if ($signature)
                            <img width='auto' height='38px' src="{{ $signature->temporaryUrl() }}">
                            @else
                            <div class="flex flex-col justify-center text-center text-xs px-2">

                                {{-- <i class="fa-solid fa-cloud-arrow-up"></i> --}}
                                <span class="text-gray-600">

                                    Drop Signature to Attach, or
                                    <span class="text-blue-600 underline">browse</span> (300px * 80px)
                                </span>

                                <span class="text-xs" wire:loading wire:target="signature">Uploading...</span>
                            </div>
                            @endif
                            <input wire:model='signature' type="file" name="file_upload" class="hidden">

                            </label>
                            <x-jet-input-error for='signature' />

                        </div>
                        {{-- end::Is Tribal --}}








                    </div>
                    {{-- end::Email, Signature --}}

                </div>

            </div>
            {{-- end::Main Flex Wrapper-Student Personal Information --}}




            {{-- end::Main Flex Wrapper-Student Present Address --}}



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




