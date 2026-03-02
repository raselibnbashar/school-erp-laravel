<div>

    @php
    $disabled = $errors->any()
    || empty($this->sessionPromote)
    || empty($this->classPromote)
    || empty($this->groupPromote)
    || empty($this->sectionPromote)
    || empty($this->shiftPromote)
    || empty($this->sidselected)

    ? true : false;
    @endphp

    {{-- begin::View --}}
    <div class="overflow-x-auto relative shadow-md bg-white rounded-lg mt-5">


        {{-- begin::Search Bar --}}
        <div class="flex w-full p-2 space-x-2">

            {{-- Session --}}
            <div class="relative w-1/4">
                <select wire:model='session' id="" class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                    <option value="">Select Session</option>
                    @foreach ($academysession as $val)
                        <option value="{{ $val->year }}">
                            {{ $val->year }}
                            @if ($val->year == now()->year)
                            (Session Running)
                            @endif
                        </option>
                    @endforeach
                </select>
            </div>


            {{-- class --}}
            <div class="relative w-1/4">
                <select wire:model='class' class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                    <option value="">Select Class</option>
                    @foreach ($academyclass as $val)
                    <option value="{{ $val->classname }}">{{ $val->classname }}</option>
                    @endforeach
                </select>
            </div>


            {{-- Section --}}
            <div class="relative w-1/4">
                <select wire:model='section' class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                    <option value="">Select Section</option>
                    @foreach ($academicsection as $val)
                    <option value="{{ $val->id }}">{{ $val->sectionnameeng }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Group --}}
            <div class="relative w-1/4">
                <select wire:model='group' class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                    <option value="">Select Group</option>
                    @foreach ($academicgroup as $val)
                    <option value="{{ $val->id }}">{{ $val->groupname }}</option>
                    @endforeach
                </select>
            </div>

            



        </div>
        {{-- end::Search Bar --}}


        @if($data->isNotEmpty())
        <div class="text-center"><span><b class="text-red-500">*Caution!</b><b class="text-green-500"> Save,</b> Be Carefully.</span></div>
        <form wire:submit.prevent='store'>
        <table class="w-full text-sm text-center  text-black">
            <thead class="text-xs text-black font-semibold uppercase border-b border-gray-400 dark:text-white">

                <tr class="text-xs">
                    <th class="py-1 px-3 text-left w-2/12">
                        <x-jet-checkbox id="sidselectedMultiple" wire:model="sidselectedMultiple" />
                        <label for="sidselectedMultiple" class="ml-2 font-medium text-gray-900 dark:text-gray-300">Select All</label>
                    </th>
                    <th class="py-1 px-3 w-1/12">
                        SID
                    </th>
                    <th class="py-1 px-3 w-3/12">
                        Student Image
                    </th>

                    <th class="py-1 px-3 w-3/12">
                        Student Name
                    </th>
                    <th class="py-1 px-3 w-3/12">
                        Class Roll
                    </th>

                </tr>
            </thead>
            <tbody>


        {{-- @json($sidselected) --}}
                        @foreach ($data as $key => $val)

                        {{-- {{ dd($data) }} --}}


                        <tr class="border-b text-xs border-gray-400 text-black hover:bg-green-100">

                            <td class="py-1 px-3 font-medium text-left">
                                <x-jet-checkbox wire:model="sidselected.{{ $key }}" value="{{ $val->sid }}" />
                            </td>

                            <td class="py-1 px-3 font-bold text-xl">
                                {{ $val->sid }}
                            </td>

                            <td class="py-1 px-3 font-medium flex justify-center">
                                <img class="rounded-md" width='30px' src="{{ asset('storage/'.$val->image) }}" alt="no image">
                            </td>

                            <td class="py-1 px-3 font-bold text-xl truncate">
                                {{ $val->studentname }}
                            </td>
                            <td class="py-1 px-3 font-bold text-xl">
                                {{ $val->roll }}
                            </td>


                        </tr>



                        @endforeach
                        <tr class="border-b text-xs border-gray-400 text-black hover:bg-green-100">
                            <td colspan="5" class="my-2">
                                <div class="text-sm">
                                    <p>Please select to which Session, Class, Group, Section, Shift you want to Promote your selected Students.</p>
                                </div>
                                <div class="flex w-full p-2 space-x-2">

                                    {{-- Session --}}
                                    <div class="relative w-1/5">
                                        <select wire:model='sessionPromote' id="" class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                                            <option value="">Select Session</option>
                                            @foreach ($academicsession as $val)
                                                <option value="{{ $val->year }}">
                                                    {{ $val->year }}
                                                    @if ($val->year == now()->year)
                                                    (Session Running)
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>


                                    {{-- class --}}
                                    <div class="relative w-1/5">
                                        <select wire:model='classPromote' class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                                            <option value="">Select Class</option>
                                            @foreach ($academicclass as $val)
                                            <option value="{{ $val->classname }}">{{ $val->classname }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Group --}}
                                    <div class="relative w-1/5">
                                        <select wire:model='groupPromote' class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                                            <option value="">Select Group</option>
                                            @foreach ($academicgroup as $val)
                                            <option value="{{ $val->id }}">{{ $val->groupname }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Section --}}
                                    <div class="relative w-1/5">
                                        <select wire:model='sectionPromote' class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                                            <option value="">Select Section</option>
                                            @foreach ($academicsection as $val)
                                            <option value="{{ $val->id }}">{{ $val->sectionnameeng }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Shift --}}
                                    <div class="relative w-1/5">
                                        <select wire:model='shiftPromote' class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                                            <option value="">Select Shift</option>
                                            @foreach ($academicshift as $val)
                                            <option value="{{ $val->shift }}">{{ $val->shift }}</option>
                                            @endforeach
                                        </select>
                                    </div>



                                </div>
                            </td>
                        </tr>
                        <tr class="border-b text-xs border-gray-400 text-black hover:bg-green-100">
                            <td colspan="5" class="my-4 text-center">

                                <x-buttons.primary class="w-full text-center border-none" wire:target='store' wire:loading.attr='disabled' type='submit' :disabled='$disabled'>
                                    {{ __('Confirm for Save') }}
                                </x-buttons.primary>
                            </td>
                        </tr>

                    </tbody>
                </table>
        </form>
        @endif

    </div>
    {{-- end::View --}}

    <div class="inline-flex">
        <x-alerts.message />
    </div>
</div>
