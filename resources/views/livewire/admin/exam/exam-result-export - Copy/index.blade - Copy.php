<div>
{{-- begin::View --}}
    <div class="overflow-x-auto relative shadow-md bg-white rounded-lg mt-5">

        {{-- begin::Search Bar --}}
        <div class="flex w-full p-2 space-x-2">

            {{-- Session --}}
            <div class="relative w-1/3">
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
            <div class="relative w-1/3">
                <select wire:model='class' class="relative w-full px-2 py-2 pl-10 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                    <option value="">Select Class</option>
                    @foreach ($academyclass as $val)
                    <option value="{{ $val->classname }}">{{ $val->classname }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Exam Term --}}
            <div class="relative w-1/3">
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

        @php
        $terms = str_replace(' ', '-', $termName);
        @endphp


        {{-- begin::Calculate Button --}}
        @if (!empty($session) && !empty($class) && !empty($termName))
            <div class="w-full flex text-center px-2">
                {{-- begin::Calculate Result Termwise --}}
                <div class="w-1/2 pr-1">
                    <form wire:submit.prevent='store'>
                            @php

                            $result = App\Models\studentsubprofile::join('studentadmissions', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
                            ->join('academygroups', 'academygroups.id', '=', 'studentsubprofiles.group')
                            ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
                            ->where([
                                ['studentsubprofiles.session','=', $session],
                                ['studentsubprofiles.class','=', $class],
                                ['studentsubprofiles.active','=', 1]
                                ])
                            ->select(
                                'studentsubprofiles.sid as sid',
                                'studentsubprofiles.session as session',
                                'studentsubprofiles.class as class',
                                'studentsubprofiles.roll as roll',
                                'academysections.sectionnameeng as section',
                                'academygroups.groupname as group',
                                'studentadmissions.studentimage as image',
                                'studentadmissions.nameen as studentname',
                                'studentadmissions.dob as dob',
                                'studentadmissions.fathernameen as fathernameen',
                                'studentadmissions.mothernameen as mothernameen',
                            )
                            ->get();

                        @endphp

                        @foreach ($result as $key => $value)


                            @php
                            $sid = $value->sid;
                            $session = $value->session;
                            $class = $value->class;


                            $grade_marks = App\Models\StudentTermSet::where([
                                                    ['sid', '=', $sid],
                                                    ['session', '=', $session],
                                                    ['class', '=', $class],
                                                    ['term', '=', $termName],
                                                ])->orderBy('subject', true ? 'asc' : 'desc')->get();
                                                $this->idVal[$key] = $sid;
                                                $this->sessionVal[$key] = $session;
                                                $this->classVal[$key] = $class;
                                                $this->termVal[$key] = $termName;
                                                $this->totalmarkVal[$key] = $grade_marks->sum('totalmark');
                            @endphp

                        @endforeach


                        <button wire:target="store" type='submit' class="w-full text-white bg-gray-800 hover:bg-gray-900 focus:outline-none focus:ring-4 focus:ring-gray-300 font-semibold rounded-lg uppercase text-lg px-5 py-2.5 mr-2 mb-2 dark:bg-gray-800 dark:hover:bg-gray-700 dark:focus:ring-gray-700 dark:border-gray-700">
                            Calculate Result
                        </button>

                    </form>
                </div>
                {{-- end::Calculate Result Termwise --}}

                {{-- begin::Calculate Merit Place --}}
                <div class="w-1/2 pl-1">
                    <form wire:submit.prevent='storeMerit'>
                        @if ($termName == '1st Terminal Exam 2023')
                            @php
                                $result = App\Models\studentsubprofile::join('studentadmissions', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
                                    ->join('academygroups', 'academygroups.id', '=', 'studentsubprofiles.group')
                                    ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
                                    ->where([
                                        ['studentsubprofiles.session','=', $session],
                                        ['studentsubprofiles.class','=', $class],
                                        ['studentsubprofiles.active','=', 1]
                                        ])
                                    ->select(
                                        'studentsubprofiles.sid as sid',
                                        'studentsubprofiles.session as session',
                                        'studentsubprofiles.class as class',
                                        'studentsubprofiles.roll as roll',
                                        'academysections.sectionnameeng as section',
                                        'academygroups.groupname as group',
                                        'studentadmissions.studentimage as image',
                                        'studentadmissions.nameen as studentname',
                                        'studentadmissions.dob as dob',
                                        'studentadmissions.fathernameen as fathernameen',
                                        'studentadmissions.mothernameen as mothernameen',
                                    )
                                ->get();

                            @endphp

                            @foreach ($result as $key => $value)
                                @php

                                        $sid = $value->sid;
                                        $session = $value->session;
                                        $class = $value->class;

                                        $totalMark = App\Models\totalmark::where([
                                        ['sid', '=', $sid],
                                        ['session', '=', $session],
                                        ['class', '=', $class]
                                        ])
                                        ->whereIn('term', ['1st Terminal Exam 2023'])
                                        ->get();

                                        $amark = 0;

                                        foreach ($totalMark as $d) {
                                            if ($d->term == '1st Terminal Exam 2023') {
                                            $mark = (($d->totalmark*25)/100);
                                            }elseif ($d->term == '1st MT 1st Terminal Exam') {
                                                $mark = (($d->totalmark*75)/100);
                                            }
                                            $amark += $mark;
                                        }
                                        $this->sid[$key] = $value->sid;
                                        $this->rmsession[$key] = $session;
                                        $this->rmclass[$key] = $class;
                                        $this->rmtermname[$key] = $termName;
                                        $this->rmavgresult[$key] = $amark;
                                        $this->rmclassmerit[$key] = ($key+1);

                                @endphp

                            @endforeach

                        @endif

                        <button wire:target="storeMerit" type='submit' class="w-full text-white bg-gray-800 hover:bg-gray-900 focus:outline-none focus:ring-4 focus:ring-gray-300 font-semibold rounded-lg uppercase text-lg px-5 py-2.5 mr-2 mb-2 dark:bg-gray-800 dark:hover:bg-gray-700 dark:focus:ring-gray-700 dark:border-gray-700">
                            Calculate Merit Place
                        </button>

                    </form>
                </div>
                 {{-- end::Calculate Merit Place --}}
            </div>
        @endif
        {{-- begin::Calculate Button --}}

    </div>
    {{-- end::View --}}
 {{-- begin::Download Report --}}
 @php
 $terms = str_replace(' ', '-', $termName);
 @endphp
 @if (!empty($session) && !empty($class) && !empty($terms))
 <div class="overflow-x-auto relative shadow-md bg-white rounded-lg mt-5 animate__bounceIn">
     <p class="border-b p-2">Report Download</p>
     <div class="text-center my-8">
         <a target="_blank" href="{{ url('pdf/'.$session.'/'.$class.'/'.$terms) }}" class="mr-2 text-gray-900 hover:text-white border border-gray-800 hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-xl px-5 py-2.5 text-center mr-2 mb-2 dark:border-gray-600 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-800">
             <i class="fa-solid fa-file-pdf"></i>
             Transcript
         </a>

         <a wire:click.prevent="meritList()" class="ml-2 cursor-pointer text-gray-900 hover:text-white border border-gray-800 hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-xl px-5 py-2.5 text-center mr-2 mb-2 dark:border-gray-600 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-800">
             <i class="fa-solid fa-file-excel"></i>
             Merit List
         </a>
     </div>
 </div>
 @endif
 {{-- end::Download Report --}}


</div>
