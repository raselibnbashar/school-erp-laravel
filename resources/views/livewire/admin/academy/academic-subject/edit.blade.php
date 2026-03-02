<div>

    @php
    $disabled = $errors->any() ||
    empty($this->val->academicyear) ||
    empty($this->val->classname) ||
    empty($this->val->groupname) ||
    empty($this->val->subjectname) ||
    empty($this->val->subjectcode) ||
    empty($this->val->total_mark) ||
    empty($this->val->pass_total_mark);
    @endphp

    {{-- Edit Button --}}
    <button wire:click="openModalToUpdate" wire:loading.attr='disabled' type="button"
        class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-l-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
        <i class="fa-solid fa-pen-to-square"></i>
    </button>

    <x-jet-dialog-modal wire:model='openModal'>

        <x-slot name='title'>
            {{ __('Edit Academic Subject') }}
        </x-slot>

        <x-slot name='content'>
            <div class="w-full mx-auto space-y-4 mt-5 p-4">
                <form wire:submit.prevent='update' class="space-y-4">

                    {{-- Year, Class, Group --}}
                    <div class="md:flex gap-2">
                        <div class="md:w-1/3 mb-3">
                            <x-jet-label for="val.academicyear" value="{{ __('Academic Year') }}" />
                            <select wire:model='val.academicyear'
                                class="block w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                <option value="">Select Year</option>
                                @foreach ($academysession as $item)
                                <option value="{{ $item->year }}">
                                    {{ $item->year }} @if($item->is_running) (Running) @endif
                                </option>
                                @endforeach
                            </select>
                            <x-jet-input-error for='val.academicyear' />
                        </div>

                        <div class="md:w-1/3 mb-3">
                            <x-jet-label for="val.classname" value="{{ __('Class') }}" />
                            <select wire:model='val.classname'
                                class="block w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                <option value="">Select Class</option>
                                @foreach ($academyclass as $item)
                                <option value="{{ $item->classname }}">
                                    {{ $item->classname }}-{{ $item->classnamenumeric }}
                                </option>
                                @endforeach
                            </select>
                            <x-jet-input-error for='val.classname' />
                        </div>

                        <div class="md:w-1/3 mb-3">
                            <x-jet-label for="val.groupname" value="{{ __('Group') }}" />
                            <select wire:model='val.groupname'
                                class="block w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                <option value="">Select Group</option>
                                @foreach ($academygroup as $item)
                                <option value="{{ $item->groupname }}">{{ $item->groupname }}</option>
                                @endforeach
                            </select>
                            <x-jet-input-error for='val.groupname' />
                        </div>
                    </div>

                    {{-- Subject Name & Code --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-jet-label for="val.subjectname" value="{{ __('Subject Name') }}" />
                            <x-jet-input wire:model='val.subjectname' class="w-full" type="text" />
                            <x-jet-input-error for='val.subjectname' />
                        </div>
                        <div>
                            <x-jet-label for="val.subjectcode" value="{{ __('Subject Code') }}" />
                            <x-jet-input wire:model='val.subjectcode' class="w-full" type="text" />
                            <x-jet-input-error for='val.subjectcode' />
                        </div>
                    </div>

                    <div>
                        <x-jet-label for="val.subjectnative" value="{{ __('Subject Name (Native)') }}" />
                        <x-jet-input wire:model='val.subjectnative' class="w-full" type="text" />
                        <x-jet-input-error for='val.subjectnative' />
                    </div>

                    {{-- Marks --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-jet-label for="val.total_mark" value="{{ __('Total Mark') }}" />
                            <x-jet-input wire:model='val.total_mark' class="w-full" type="number" />
                            <x-jet-input-error for='val.total_mark' />
                        </div>
                        <div>
                            <x-jet-label for="val.pass_total_mark" value="{{ __('Pass Total Mark') }}" />
                            <x-jet-input wire:model='val.pass_total_mark' class="w-full" type="number" />
                            <x-jet-input-error for='val.pass_total_mark' />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <x-jet-label for="val.written_pass_mark" value="{{ __('Written Pass') }}" />
                            <x-jet-input wire:model='val.written_pass_mark' class="w-full" type="number" />
                            <x-jet-input-error for='val.written_pass_mark' />
                        </div>
                        <div>
                            <x-jet-label for="val.mcq_pass_mark" value="{{ __('MCQ Pass') }}" />
                            <x-jet-input wire:model='val.mcq_pass_mark' class="w-full" type="number" />
                            <x-jet-input-error for='val.mcq_pass_mark' />
                        </div>
                        <div>
                            <x-jet-label for="val.practical_pass_mark" value="{{ __('Practical Pass') }}" />
                            <x-jet-input wire:model='val.practical_pass_mark' class="w-full" type="number" />
                            <x-jet-input-error for='val.practical_pass_mark' />
                        </div>
                    </div>

                    {{-- Subject Type & Options --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-jet-label for="val.subject_type" value="{{ __('Subject Type') }}" />
                            <select wire:model='val.subject_type'
                                class="block w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                                <option value="compulsory">Compulsory</option>
                                <option value="additional">Additional</option>
                                <option value="optional">Optional</option>
                            </select>
                            <x-jet-input-error for='val.subject_type' />
                        </div>
                        <div class="flex items-center space-x-6 mt-6">
                            <div class="flex items-center">
                                <x-jet-checkbox wire:model="val.optional_subject" id="optional_subject_{{ $formId }}" />
                                <label for="optional_subject_{{ $formId }}" class="ml-2 text-sm">Optional?</label>
                            </div>
                            <div class="flex items-center">
                                <x-jet-checkbox wire:model="val.require_component_pass"
                                    id="require_component_{{ $formId }}" />
                                <label for="require_component_{{ $formId }}" class="ml-2 text-sm">Require Component
                                    Pass?</label>
                            </div>
                        </div>
                    </div>

                    {{-- Combined Subject --}}
                    <div class="flex items-center space-x-6">
                        <div class="flex items-center">
                            <x-jet-checkbox wire:model="val.is_combined_parent" id="is_combined_parent_{{ $formId }}" />
                            <label for="is_combined_parent_{{ $formId }}" class="ml-2 text-sm">Combined Parent?</label>
                        </div>
                    </div>

                    @if(!$val->is_combined_parent)
                    <div class="mt-3">
                        <x-jet-label for="val.combined_subject_id" value="{{ __('Parent Subject') }}" />
                        <select wire:model='val.combined_subject_id'
                            class="block w-full bg-gray-100 border border-gray-200 text-gray-700 py-2 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-teal-300">
                            <option value="">None</option>
                            @foreach ($parentSubjects as $subject)
                            <option value="{{ $subject->id }}">
                                {{ $subject->subjectname }} ({{ $subject->classname }})
                            </option>
                            @endforeach
                        </select>
                        <x-jet-input-error for='val.combined_subject_id' />
                    </div>
                    @endif

                    <div class="mt-6">
                        <x-buttons.primary type="submit" :disabled="$disabled" wire:loading.attr="disabled">
                            {{ __('Update Subject') }}
                        </x-buttons.primary>
                    </div>
                </form>
            </div>
        </x-slot>

        <x-slot name='footer'>
            <x-jet-secondary-button wire:click="$toggle('openModal')">
                {{ __('Cancel') }}
            </x-jet-secondary-button>
        </x-slot>
    </x-jet-dialog-modal>
</div>