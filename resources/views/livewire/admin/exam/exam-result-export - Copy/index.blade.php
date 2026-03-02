<div>
{{-- begin::View --}}
    <div class="overflow-x-auto relative shadow-md bg-white rounded-lg mt-5">

        {{-- begin::Search Bar --}}
        <div class="flex w-full p-2 space-x-2">

            {{-- Session --}}
            <div class="relative w-1/4">
                <select wire:model='session' id="" class="relative w-full px-2 py-2 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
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
                <select wire:model='class' class="relative w-full px-2 py-2 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                    <option value="">Select Class</option>
                    @foreach ($academyclass as $val)
                    <option value="{{ $val->classname }}">{{ $val->classname }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Section --}}
            <div class="relative w-1/5">
                <select wire:model='section' class="relative w-full px-2 py-2 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                    <option value="">Select Section</option>
                    @foreach ($academysection as $val)
                    <option value="{{ $val->id }}">{{ $val->sectionnameeng }}</option>
                    @endforeach
                </select>
            </div>
            
            {{-- Group --}}
            <div class="relative w-1/5">
                <select wire:model='group' class="relative w-full px-2 py-2 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                    <option value="">Select Group</option>
                    @foreach ($academygroup as $val)
                    <option value="{{ $val->id }}">{{ $val->groupname }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Exam Term --}}
            <div class="relative w-1/5">
                <select wire:model='termName' class="relative w-full px-2 py-2 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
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
        @if (!empty($session) && !empty($class) && !empty($section) && !empty($group) && !empty($termName))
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
                                ['studentsubprofiles.section','=', $section],
                                ['studentsubprofiles.active','=', 1]
                                ])
                            ->select(
                                'studentsubprofiles.sid as sid',
                                'studentsubprofiles.session as session',
                                'studentsubprofiles.class as class',
                                'studentsubprofiles.roll as roll',
                                'studentsubprofiles.section as sectionid',
                                'academysections.sectionnameeng as section',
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
                            $section = $value->sectionid;
                            

                            $grade_marks = App\Models\StudentTermSet::where([
                                                    ['sid', '=', $sid],
                                                    ['session', '=', $session],
                                                    ['class', '=', $class],
                                                    ['section', '=', $section],
                                                    ['term', '=', $termName],
                                                ])->orderBy('subject', true ? 'asc' : 'desc')->get();
                                                
                            $totalMark = App\Models\totalmark::where([
                                            ['sid', '=', $sid],
                                            ['session', '=', $session],
                                            ['class', '=', $class],
                                            ['section', '=', $section],
                                            ['term', '=', '1st Tutorial Exam']
                                            ])->get();
                            if(!empty($totalMark[0])){
                                $tutExam = (($totalMark[0]->totalmark*20)/100);
                            }
                                
                                            
                                                $this->idVal[$key] = $sid;
                                                $this->sessionVal[$key] = $session;
                                                $this->classVal[$key] = $class;
                                                $this->sectionVal[$key] = $section;
                                                $this->termVal[$key] = $termName;
                                                $this->totalmarkVal[$key] = ($grade_marks->sum('totalmark')+$tutExam);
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
                        @php
                                $result = App\Models\studentsubprofile::join('studentadmissions', 'studentadmissions.id', '=', 'studentsubprofiles.sid')
                                    ->join('academygroups', 'academygroups.id', '=', 'studentsubprofiles.group')
                                    ->join('academysections', 'academysections.id', '=', 'studentsubprofiles.section')
                                    ->where([
                                        ['studentsubprofiles.session','=', $session],
                                        ['studentsubprofiles.class','=', $class],
                                        ['studentsubprofiles.section','=', $section],
                                        ['studentsubprofiles.active','=', 1]
                                        ])
                                    ->select(
                                        'studentsubprofiles.sid as sid',
                                        'studentsubprofiles.session as session',
                                        'studentsubprofiles.class as class',
                                        'studentsubprofiles.roll as roll',
                                        'studentsubprofiles.section as sectionid',
                                        'academysections.sectionnameeng as section',
                                        'studentadmissions.studentimage as image',
                                        'studentadmissions.nameen as studentname',
                                        'studentadmissions.dob as dob',
                                        'studentadmissions.fathernameen as fathernameen',
                                        'studentadmissions.mothernameen as mothernameen',
                                    )
                                ->get();

                            @endphp

                        @if ($termName == '1st Terminal Exam')
                            @foreach ($result as $key => $value)
                                @php

                                        $sid = $value->sid;
                                        $session = $value->session;
                                        $class = $value->class;
                                        $section = $value->sectionid;
                                        

                                        $totalMark = App\Models\totalmark::where([
                                        ['sid', '=', $sid],
                                        ['session', '=', $session],
                                        ['class', '=', $class],
                                        ['section', '=', $section]
                                        ])
                                        ->whereIn('term', ['1st Terminal Exam'])
                                        ->get();
                                       

                                        $amark = 0;

                                        foreach ($totalMark as $d) {
                                         
                                          
                                                if ($d->term == '1st Terminal Exam')     {
                                                    $mark = $d->totalmark;
                                                }
                                                
                                                
                                                
                                              
                                                
                                            
                                            
                                            
                                            $amark += $mark;
                                            
                                        }
                                        
                                        $this->sid[$key] = $value->sid;
                                        $this->rmsession[$key] = $session;
                                        $this->rmclass[$key] = $class;
                                        $this->rmsection[$key] = $section;
                                        $this->rmtermname[$key] = $termName;
                                        $this->rmavgresult[$key] = $amark;
                                        $this->rmclassmerit[$key] = ($key+1);

                                @endphp

                            @endforeach
                        @elseif ($termName == '2nd Terminal Exam')
                                @foreach ($result as $key => $value)
                                @php

                                        $sid = $value->sid;
                                        $session = $value->session;
                                        $class = $value->class;
                                        $section = $value->sectionid;

                                        $totalMark = App\Models\totalmark::where([
                                        ['sid', '=', $sid],
                                        ['session', '=', $session],
                                        ['class', '=', $class],
                                        ['section', '=', $section]
                                        ])
                                        ->whereIn('term', ['2nd Terminal Exam'])
                                        ->get();

                                        $amark = 0;

                                        foreach ($totalMark as $d) {
                                            if ($d->term == '2nd Terminal Exam') {
                                            $mark = $d->totalmark;
                                            }
                                            $amark += $mark;
                                        }
                                        $this->sid[$key] = $value->sid;
                                        $this->rmsession[$key] = $session;
                                        $this->rmclass[$key] = $class;
                                        $this->rmsection[$key] = $section;
                                        $this->rmtermname[$key] = $termName;
                                        $this->rmavgresult[$key] = $amark;
                                        $this->rmclassmerit[$key] = ($key+1);

                                @endphp

                            @endforeach
                         @elseif ($termName == 'Pre Test Exam')
                                @foreach ($result as $key => $value)
                                @php

                                        $sid = $value->sid;
                                        $session = $value->session;
                                        $class = $value->class;
                                        $section = $value->sectionid;

                                        $totalMark = App\Models\totalmark::where([
                                        ['sid', '=', $sid],
                                        ['session', '=', $session],
                                        ['class', '=', $class],
                                        ['section', '=', $section]
                                        ])
                                        ->whereIn('term', ['Pre Test Exam'])
                                        ->get();

                                        $amark = 0;

                                        foreach ($totalMark as $d) {
                                            if ($d->term == 'Pre Test Exam') {
                                            $mark = $d->totalmark;
                                            }
                                            $amark += $mark;
                                        }
                                        $this->sid[$key] = $value->sid;
                                        $this->rmsession[$key] = $session;
                                        $this->rmclass[$key] = $class;
                                        $this->rmsection[$key] = $section;
                                        $this->rmtermname[$key] = $termName;
                                        $this->rmavgresult[$key] = $amark;
                                        $this->rmclassmerit[$key] = ($key+1);

                                @endphp

                            @endforeach
                        @elseif ('Final Terminal Exam')
                                @foreach ($result as $key => $value)
                                @php

                                        $sid = $value->sid;
                                        $session = $value->session;
                                        $class = $value->class;
                                        $section = $value->sectionid;

                                        $totalMark = App\Models\totalmark::where([
                                        ['sid', '=', $sid],
                                        ['session', '=', $session],
                                        ['class', '=', $class],
                                        ['section', '=', $section]
                                        ])
                                        ->whereIn('term', ['1st Terminal Exam', '2nd Terminal Exam','Final Terminal Exam'])
                                        ->get();

                                        $amark = 0;

                                        foreach ($totalMark as $d) {
                                            
                                            if ($d->term == '1st Terminal Exam') {
                                            $mark = (($d->totalmark*25)/100);
                                            }elseif ($d->term == '2nd Terminal Exam') {
                                                $mark = (($d->totalmark*25)/100);
                                            }elseif ($d->term == 'Final Terminal Exam') {
                                                $mark = (($d->totalmark*50)/100);
                                            }
                                            $amark += $mark;
                                        }
                                        $this->sid[$key] = $value->sid;
                                        $this->rmsession[$key] = $session;
                                        $this->rmclass[$key] = $class;
                                        $this->rmsection[$key] = $section;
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
 @if (!empty($session) && !empty($class) && !empty($section) && !empty($group) && !empty($terms))
 <div class="overflow-x-auto relative shadow-md bg-white rounded-lg mt-5 animate__bounceIn">
     <p class="border-b p-2">Report Download</p>
     <div class="text-center my-8">
         <a target="_blank" href="{{ url('pdf/'.$session.'/'.$class.'/'.$section.'/'.$group.'/'.$terms) }}" class="mr-2 text-gray-900 hover:text-white border border-gray-800 hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-xl px-5 py-2.5 text-center mr-2 mb-2 dark:border-gray-600 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-800">
             <i class="fa-solid fa-file-pdf"></i>
             Transcript
         </a>

         <a href="{{ url('tabulationsheet/'.$session.'/'.$class.'/'.$section.'/'.$group.'/'.$terms) }}" target="_blank" class="ml-2 cursor-pointer text-gray-900 hover:text-white border border-gray-800 hover:bg-gray-900 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-xl px-5 py-2.5 text-center mr-2 mb-2 dark:border-gray-600 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-800">
             <i class="fa-solid fa-file-excel"></i>
             Tabulation Sheet
         </a>
     </div>
 </div>
 
 
 @if ($class == 'Six' || $class == 'Seven')
 
 <div class="overflow-x-auto relative shadow-md bg-white rounded-lg mt-5 animate__bounceIn">
     <p class="border-b p-2">Performance Indicator Report Download</p>
     <div class="text-center my-8">
     
        <div class="inline-flex rounded-lg shadow-sm" role="group">
          <a target="_blank" href="{{ URL::to('pireport/'.$session.'/'.$class.'/'.$section.'/'.$terms.'/Bangla') }}" class="px-4 py-2 text-lg font-medium text-gray-900 bg-white border border-gray-200 rounded-s-lg hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-blue-500 dark:focus:text-white">
            Bangla
          </a>
          <a target="_blank" href="{{ URL::to('pireport/'.$session.'/'.$class.'/'.$section.'/'.$terms.'/English') }}"  class="px-4 py-2 text-lg font-medium text-gray-900 bg-white border-t border-b border-r border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-blue-500 dark:focus:text-white">
            English
          </a>
          <a target="_blank" href="{{ URL::to('pireport/'.$session.'/'.$class.'/'.$section.'/'.$terms.'/Mathematics') }}" class="px-4 py-2 text-lg font-medium text-gray-900 bg-white border-t border-b border-r border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-blue-500 dark:focus:text-white">
            Mathematics
          </a>
          
          <a target="_blank" href="{{ URL::to('pireport/'.$session.'/'.$class.'/'.$section.'/'.$terms.'/Science') }}" class="px-4 py-2 text-lg font-medium text-gray-900 bg-white border border-gray-200 rounded-e-lg hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-blue-500 dark:focus:text-white">
            Science
          </a>
        </div>
        
        
        <div class="rounded-lg shadow-sm mt-3" role="group">
          <a target="_blank" href="{{ URL::to('pireportview/'.$session.'/'.$class.'/'.$section.'/'.$terms.'/Bangla') }}" class="px-4 py-2 text-lg font-medium text-gray-900 bg-white border border-gray-200 rounded-s-lg hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-blue-500 dark:focus:text-white">
            <i class="fa-regular fa-eye"></i>
          </a>
          <a target="_blank" href="{{ URL::to('pireportview/'.$session.'/'.$class.'/'.$section.'/'.$terms.'/English') }}" type="button" class="px-4 py-2 text-lg font-medium text-gray-900 bg-white border-t border-b border-r border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-blue-500 dark:focus:text-white">
            <i class="fa-regular fa-eye"></i>
          </a>
          <a target="_blank" href="{{ URL::to('pireportview/'.$session.'/'.$class.'/'.$section.'/'.$terms.'/Mathematics') }}" class="px-4 py-2 text-lg font-medium text-gray-900 bg-white border-t border-b border-r border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-blue-500 dark:focus:text-white">
            <i class="fa-regular fa-eye"></i>
          </a>
          
          <a target="_blank" href="{{ URL::to('pireportview/'.$session.'/'.$class.'/'.$section.'/'.$terms.'/Science') }}" class="px-4 py-2 text-lg font-medium text-gray-900 bg-white border border-gray-200 rounded-e-lg hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-blue-500 dark:focus:text-white">
            <i class="fa-regular fa-eye"></i>
          </a>
        </div>
        
        
        
    

     </div>
     
 </div>
 @endif
 
 
 @endif
 {{-- end::Download Report --}}


</div>
