{{-- begin::Page Title --}}
@section('pagetitle', 'Academic Subject Manage')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('as-active', '#4f46e5')
{{-- end::Page Select Color --}}

{{-- begin::Main Page Wrapper --}}
<div style="width: 90%">

    <div class="inline-flex w-full">
        <x-alerts.message />
    </div>

    {{-- begin::Page Section --}}
    <div class="w-full">

        {{-- begin::Title --}}
        <div class="flex justify-center mb-1">
            <span class="text-xl antialiased font-consola">
                Academic Subject Manage
            </span>
        </div>
        {{-- end::Title --}}

        {{-- begin::Group Button --}}
        <div class="flex justify-between">

            {{-- begin::Add User Button --}}
            @php
            $disabled = $errors->any() || empty($this->academicyear) || empty($this->classname) ||
            empty($this->groupname) ||
            empty($this->subjectname) || empty($this->subjectcode) || empty($this->total_mark) ||
            empty($this->pass_total_mark);
            @endphp

            {{-- begin::Add User Button --}}
            <div class="">
                <div class="inline-flex rounded-md shadow-sm" role="group">

                    <button wire:click="openModalPopUpBox" wire:loading.attr='disabled' type="button"
                        class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                        <i class="fa-solid fa-circle-plus mr-1"></i>
                        Add Subject
                    </button>

                </div>

            </div>
            {{-- end::Add User Button --}}

            <x-jet-dialog-modal wire:model='openModal'>

                <x-slot name='title'>
                    {{ __('Add Subject') }}
                </x-slot>

                <x-slot name='content'>
                    <div class="w-full mx-auto space-y-4 mt-5 p-4">


                        <form wire:submit.prevent='store' class="space-y-4">

                            {{-- begin::Main Flex Wrapper --}}
                            <div class="flex flex-col">

                                {{-- begin::Group Drop Down --}}
                                <div class="md:flex">

                                    {{-- begin::Academic Session Name --}}
                                    <div class="md:w-1/2 md:pr-1 mb-3">

                                        <x-jet-label class="mb-1" for="academicyear"
                                            value="{{ __('Academic/Session Year') }}" />
                                        <select wire:model='academicyear'
                                            class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300"
                                            id="grid-state" name="role">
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
                                        <x-jet-input-error for='academicyear' />
                                    </div>
                                    {{-- end::Academic Session Name --}}

                                    {{-- begin::Class --}}
                                    <div class="md:w-1/2 md:pl-1 mb-3">

                                        <x-jet-label class="mb-1" for="classname" value="{{ __('Class') }}" />
                                        <select wire:model='classname'
                                            class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300"
                                            id="grid-state" name="role">
                                            <option value="">Select Class</option>
                                            @foreach ($academyclass as $val)
                                            <option value="{{ $val->classname }}">
                                                {{ $val->classname }}-{{ $val->classnamenumeric }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <x-jet-input-error for='classname' />
                                    </div>
                                    {{-- end::Class --}}

                                    {{-- begin::Group Name --}}
                                    <div class="md:w-1/2 md:pl-2 mb-3">

                                        <x-jet-label class="mb-1" for="groupname" value="{{ __('Group') }}" />
                                        <select wire:model='groupname'
                                            class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300"
                                            id="grid-state" name="role">
                                            <option value="">Select Group</option>
                                            @foreach ($academygroup as $val)
                                            <option value="{{ $val->groupname }}">{{ $val->groupname }}</option>
                                            @endforeach
                                        </select>
                                        <x-jet-input-error for='groupname' />
                                    </div>
                                    {{-- end::Group Name --}}

                                </div>
                                {{-- end::Group Drop Down --}}


                                {{-- begin::Subject Name --}}
                                <div class="w-full mb-3">
                                    <x-jet-label class="mb-1" for="subjectname" value="{{ __('Subject Name') }}" />
                                    <x-jet-input wire:model='subjectname' placeholder="Bangla" class="w-full"
                                        type="text" autofocus />
                                    <x-jet-input-error for='subjectname' />
                                </div>
                                {{-- end::Subject Name --}}


                                {{-- begin::Subject Code --}}
                                <div class="w-full mb-3">
                                    <x-jet-label class="mb-1" for="subjectcode" value="{{ __('Subject Code') }}" />
                                    <x-jet-input wire:model='subjectcode' placeholder="101" class="w-full"
                                        type="text" />
                                    <x-jet-input-error for='subjectcode' />
                                </div>
                                {{-- end::Subject Code --}}

                                {{-- begin::Subject Name Native --}}
                                <div class="w-full mb-3">
                                    <x-jet-label class="mb-1" for="subjectnative"
                                        value="{{ __('Subject Name (Native)') }}" />
                                    <x-jet-input wire:model='subjectnative' placeholder="বাংলা (Optional)"
                                        class="w-full" type="text" />
                                    <x-jet-input-error for='subjectnative' />
                                </div>
                                {{-- end::Subject Name Native --}}

                                {{-- Marks --}}
                                <div class="md:flex">
                                    <div class="md:w-1/2 md:pr-1 mb-3">
                                        <x-jet-label class="mb-1" for="total_mark" value="{{ __('Total Mark') }}" />
                                        <x-jet-input wire:model='total_mark' class="w-full" type="number" />
                                        <x-jet-input-error for='total_mark' />
                                    </div>
                                    <div class="md:w-1/2 md:pl-1 mb-3">
                                        <x-jet-label class="mb-1" for="written_pass_mark"
                                            value="{{ __('Written Pass Mark') }}" />
                                        <x-jet-input wire:model='written_pass_mark' class="w-full" type="number" />
                                        <x-jet-input-error for='written_pass_mark' />
                                    </div>
                                </div>
                                <div class="md:flex">
                                    <div class="md:w-1/2 md:pr-1 mb-3">
                                        <x-jet-label class="mb-1" for="mcq_pass_mark"
                                            value="{{ __('MCQ Pass Mark') }}" />
                                        <x-jet-input wire:model='mcq_pass_mark' class="w-full" type="number" />
                                        <x-jet-input-error for='mcq_pass_mark' />
                                    </div>
                                    <div class="md:w-1/2 md:pl-1 mb-3">
                                        <x-jet-label class="mb-1" for="practical_pass_mark"
                                            value="{{ __('Practical Pass Mark') }}" />
                                        <x-jet-input wire:model='practical_pass_mark' class="w-full" type="number" />
                                        <x-jet-input-error for='practical_pass_mark' />
                                    </div>
                                </div>

                                {{-- New Fields --}}
                                <div class="md:flex">
                                    <div class="md:w-1/2 md:pr-1 mb-3">
                                        <x-jet-label class="mb-1" for="pass_total_mark"
                                            value="{{ __('Pass Total Mark') }}" />
                                        <x-jet-input wire:model='pass_total_mark' class="w-full" type="number" />
                                        <x-jet-input-error for='pass_total_mark' />
                                    </div>
                                    <div class="md:w-1/2 md:pl-1 mb-3">
                                        <x-jet-label class="mb-1" for="subject_type" value="{{ __('Subject Type') }}" />
                                        <select wire:model='subject_type'
                                            class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                            <option value="compulsory">Compulsory</option>
                                            <option value="additional">Additional</option>
                                            <option value="optional">Optional</option>
                                        </select>
                                        <x-jet-input-error for='subject_type' />
                                    </div>
                                </div>

                                {{-- Options --}}
                                <div class="flex items-center mb-3">
                                    <x-jet-checkbox wire:model="optional_subject" id="optional_subject" />
                                    <label for="optional_subject"
                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">Is this an
                                        optional
                                        subject?</label>
                                    <x-jet-input-error for='optional_subject' />
                                </div>

                                <div class="flex items-center mb-3">
                                    <x-jet-checkbox wire:model="is_combined_parent" id="is_combined_parent" />
                                    <label for="is_combined_parent"
                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">Is this a
                                        combined
                                        parent subject?</label>
                                    <x-jet-input-error for='is_combined_parent' />
                                </div>

                                <div class="flex items-center mb-3">
                                    <x-jet-checkbox wire:model="require_component_pass" id="require_component_pass" />
                                    <label for="require_component_pass"
                                        class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">Require
                                        component pass?</label>
                                    <x-jet-input-error for='require_component_pass' />
                                </div>

                                @if(!$is_combined_parent)
                                <div class="w-full mb-3">
                                    <x-jet-label class="mb-1" for="combined_subject_id"
                                        value="{{ __('Parent Subject') }}" />
                                    <select wire:model='combined_subject_id'
                                        class="block appearance-none w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                        <option value="">Select Parent Subject</option>
                                        @foreach ($parentSubjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->subjectname }}</option>
                                        @endforeach
                                    </select>
                                    <x-jet-input-error for='combined_subject_id' />
                                </div>
                                @endif

                            </div>
                            {{-- begin::Main Flex Wrapper --}}

                            {{-- Submit Button --}}
                            <x-buttons.primary wire:target='store' wire:loading.attr='disabled' type='submit'
                                :disabled='$disabled'>
                                {{ __('Confirm') }}
                            </x-buttons.primary>


                        </form>

                    </div>
                </x-slot>

                <x-slot name='footer'>
                    {{-- Cancel Button --}}
                    <x-jet-secondary-button wire:click="$toggle('openModal')">
                        {{ __('Nevermind') }}
                    </x-jet-secondary-button>
                </x-slot>

            </x-jet-dialog-modal>
            {{-- end::Add User Button --}}

            {{-- begin::File Download Group Button --}}
            <div>
                <div class="inline-flex rounded-md shadow-sm" role="group">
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
        {{-- end::Group Button --}}

        {{-- begin::Index View --}}
        <livewire:admin.academy.academic-subject.index />
        {{-- end::Index View --}}

    </div>
    {{-- end::Page Section --}}

</div>
{{-- end::Main Page Wrapper --}}