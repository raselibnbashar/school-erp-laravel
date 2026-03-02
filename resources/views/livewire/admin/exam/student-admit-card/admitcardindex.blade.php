<div>
    {{-- begin::View --}}
    <div class="overflow-x-auto relative shadow-md bg-white rounded-lg mt-5">


        {{-- begin::Search Bar --}}
        <div class="flex w-full p-2 space-x-2">

            {{-- Session --}}
            <div class="relative w-1/5">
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
            <div class="relative w-1/5">
                <select wire:model='class' class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                    <option value="">Select Class</option>
                    @foreach ($academyclass as $val)
                    <option value="{{ $val->classname }}">{{ $val->classname }}</option>
                    @endforeach
                </select>
            </div>
            
            {{-- section --}}
            <div class="relative w-1/5">
                <select wire:model='section' class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                    <option value="">Select Section</option>
                    @foreach ($academysection as $val)
                    <option value="{{ $val->id }}">
                        {{ $val->sectionnameeng }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- group --}}
            <div class="relative w-1/5">
                <select wire:model='group' class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                    <option value="">Select Group</option>
                    @foreach ($academygroup as $val)
                    <option value="{{ $val->id }}">
                        {{ $val->groupname }}
                    </option>
                    @endforeach
                </select>
            </div>

                {{-- Exam Term --}}
                <div class="relative w-1/5">
                    <select wire:model='termName' class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                        <option value="">Select Term</option>
                        @foreach ($examterm as $val)
                            <option value="{{ $val->examname }}">
                                {{ $val->examname }}
                            </option>
                        @endforeach
                    </select>
                </div>


        </div>
        {{-- end::Search Bar --}}

    </div>
    {{-- end::View --}}
    @php
    $terms = str_replace(' ', '-', $termName);
    @endphp

    @if (!empty($session) && !empty($class) && !empty($section) && !empty($group) && !empty($terms))

    <div class="overflow-x-auto relative shadow-md bg-white rounded-lg mt-5 animate__bounceIn">

    <p class="border-b p-2">Student Admit Card Download</p>

        <div class="text-center my-8">
            <a target="_blank" href="{{ url('student-admit-card-bulk/'.$session.'/'.$class.'/'.$section.'/'.$group.'/'.$terms) }}" class="text-gray-900 hover:text-white border border-gray-800 hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-xl px-5 py-2.5 text-center mr-2 mb-2 dark:border-gray-600 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-800">
                <i class="fa-solid fa-file-pdf"></i>
                Admit Card Export
            </a>

        </div>
    </div>
    @endif

    </div>
