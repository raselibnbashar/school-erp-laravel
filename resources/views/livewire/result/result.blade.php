{{-- begin::Page Title --}}
@section('pagetitle', 'Result of Child Care High School | Child Care High School in Gazipur')
@section('description', 'Result of Child Care High School. Child Care High School" is located at the residence of the Gazipur Sadar Upazila member in Gazipur district')
@section('keywords', 'Child Care High School, CHILD CARE HIGH SCHOOL, Child Care High School in Gazipur, Child Care High School in Bangladesh, Child Care High School in Dhaka, Child Care High School Gazipur, Bagher Bazar, চাইল্ড কেয়ার উচ্চ বিদ্যালয়, চাইল্ড কেয়ার উচ্চ বিদ্যালয় গাজীপুর, চাইল্ড কেয়ার')
{{-- end::Page Title --}}


    {{-- Title Start Here --}}
    {{-- <x-slot name="title">
        {{ __('.:Child Care School a Creative School, Gazipur') }}
    </x-slot> --}}
    {{-- Title End Here --}}



     <div>
    @if (!$formHidden)
        <form wire:submit.prevent="submitForm">
            <div style="height: 360px;" class="md:m-16 border-2 px-8 py-4 rounded border-blue-600">

                <table width="100%" border="0" cellpadding="3" cellspacing="0">
                    <tbody>

                        <tr>
                            <td width="30%" align="left">Year</td>
                            <td width="5%" align="left">:</td>

                            <td width="45%" align="left">
                                <div class="mb-2">
                                    <select wire:model="session"
                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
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
                            </td>
                        </tr>

                        <tr>
                            <td width="30%" align="left">Class</td>
                            <td width="5%" align="left">:</td>

                            <td width="45%" align="left">
                                <div class="mb-2">
                                    <select wire:model="class"
                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                        <option value="">Select Class</option>
                                        @foreach ($academyclass as $val)
                                        <option value="{{ $val->classname }}">
                                            {{ $val->classname }}
                
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                        </tr>
                        
                        <tr>
                            <td width="30%" align="left">Section</td>
                            <td width="5%" align="left">:</td>

                            <td width="45%" align="left">
                                <div class="mb-2">
                                    <select wire:model="section"
                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                        <option value="">Select Section</option>
                                        
                                        @foreach ($academysection as $val)
                
                                        <option value="{{ $val->id }}">
                                            {{ $val->sectionnameeng }}
                
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                        </tr>
                        
                        <tr>
                            <td width="30%" align="left">Group</td>
                            <td width="5%" align="left">:</td>

                            <td width="45%" align="left">
                                <div class="mb-2">
                                    <select wire:model="group"
                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                        <option value="">Select Group</option>
                                        @foreach ($academygroup as $val)

                                        <option value="{{ $val->id }}">
                                            {{ $val->groupname }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td width="30%" align="left">Examination</td>
                            <td width="5%" align="left">:</td>

                            <td width="45%" align="left">
                                <div class="mb-2">
                                    <select wire:model="examination"
                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:max-w-xs sm:text-sm sm:leading-6">
                                        <option value="">Select Examination</option>
                                        
                                        <option value="1st Terminal Exam">1st Terminal Exam</option>
                                        
                                        <option value="Final Terminal Exam">Final Terminal Exam</option>
                                    </select>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td width="30%" align="left">Student Roll</td>
                            <td width="5%" align="left">:</td>

                            <td width="45%" align="left">
                                <div class="mb-2">
                                    <input type="number" wire:model="roll"
                                        class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" />
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <td width="30%" align="left">&nbsp;</td>
                            <td width="5%" align="left">&nbsp;</td>

                            <td width="45%" align="left">
                                <div class="flex items-center justify-end gap-x-6">
                                   
                                    <button type="submit"
                                        class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Submit</button>
                                </div>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>
        </form>
        <script>
          document.addEventListener('livewire:load', function () {
              Livewire.on('hide-form', function () {
                  document.querySelector('[x-data="{ showForm: true }"]').style.display = 'none';
              });
          });
      </script>
    @else

 
        <!-- Display the fetched data here -->
        @if(isset($resultData["\x00*\x00items"][0]))
            @php
                $student = $resultData["\x00*\x00items"][0];
            @endphp
            <div>
                <p class="text-center text-lg font-bold my-2">
                    Final Terminal Examination Result 2023
                </p>

                <table class="text-xs border-white" width="100%" border="1" cellspacing="0" cellpadding="0">
                    <tbody><tr>
                      <td align="center" valign="middle"><table width="100%" border="1" cellpadding="3" cellspacing="1" class="black12">
                        <tbody>
                        <tr>
                          <td class="border border-solid border-white" width="12%" align="left" valign="middle" bgcolor="#EEEEEE">Student ID</td>
                          <td class="border border-solid border-white" width="27%" align="left" valign="middle" bgcolor="#EEEEEE">{{ $student->sid }}</td>
                          <td class="border border-solid border-white" width="22%" align="left" valign="middle" bgcolor="#EEEEEE">Name</td>
                          <td class="border border-solid border-white" width="39%" align="left" valign="middle" bgcolor="#EEEEEE">{{ strtoupper($student->nameen) }}</td>
                        </tr>
                        <tr>
                          <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">Class Roll</td>
                          <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">{{ $student->roll }}</td>
                          <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">Father's Name</td>
                          <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">{{ strtoupper($student->fathername) }}
</td>
                        </tr>
                        <tr>
                          <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">Class</td>
                    <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">{{ strtoupper($student->class) }}</td>
                          <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">Mother's Name</td>
                          <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">{{ strtoupper($student->mothername) }}</td>
                        </tr>
                        
                        <tr>
                          <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">Section</td>
                          <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">{{ strtoupper($student->sectionnameeng) }}</td>
                          <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">Date of Birth</td>
                          <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">{{ \Carbon\Carbon::parse($student['dob'])->format('d F, Y') }}</td>
                        </tr>
                        <tr>
                          <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">Group</td>
                          <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE" class="black12bold">{{ strtoupper($student->groupname) }}</td>
                          <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">Result</td>
                          <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">
                              
                              
                        
        @php
            $storedSubMarks = []; // Initialize an array to store values
        
            foreach ($subData["\x00*\x00items"] as $data) {
                $subfullmark = App\Models\subjectmark::join('academicsubjects', 'academicsubjects.id', '=', 'subjectmarks.subject')
                    ->where([
                        ['subjectmarks.session', '=', $student->session],
                        ['subjectmarks.class', '=', $student->class],
                        ['subjectmarks.term', '=', $data->term],
                        ['subjectmarks.subject', '=', $data->subjectid]
                    ])->select(
                        // ... your select statement here
                    )->get();
        
                $subMark = ($data->totalmark * 100) / ($subfullmark[0]->totalmark);
        
                // Store each calculated value in the array
                $storedSubMarks[] = $subMark;
            }
            $targetValue = 33;
        @endphp
                                    
       
                        
            
            @if (min($storedSubMarks) <= $targetValue)
                Failed
            @else
                Passed
            @endif
                         
                         
                                  
                                          
                                            
                       
                              
                          </td>
                        </tr>
                        <tr>
                          <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">Merit Place</td>
                          <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE" class="black12bold" colspan="3">
                            
                                @php
                                    
                                    $totalMark = App\Models\totalmark::where([
                                        ['sid', '=', $student->sid],
                                        ['session', '=', $student->session],
                                        ['section', '=', $student->sectionen],
                                        ['class', '=', $student->class],
                                        ['term', '=', 'Final Terminal Exam']
                                        ])->get();
                                        
                                    @endphp
                             <b>{{ $totalMark[0]->merit }}</b>
                            
                          </td>
                        </tr>
                      </tbody></table></td>
                    </tr>
                    <tr>
                      <td height="40" align="center" valign="middle">
                        <span  class="text-lg font-bold">Grade Sheet</span></td>
                    </tr>
                    <tr>
                      <td align="center" valign="middle"><table width="100%" border="0" cellpadding="3" cellspacing="1" class="black12">
                        <tbody><tr class="black12bold">
                          <td class="border border-solid border-white" width="19%" align="left" valign="middle" bgcolor="#AFB7BE">Code</td>
                          <td class="border border-solid border-white" width="66%" align="left" valign="middle" bgcolor="#AFB7BE">Subject</td>
                          <td class="border border-solid border-white" width="15%" align="left" valign="middle" bgcolor="#AFB7BE">Grade</td>
                        </tr>
                        
                        @foreach ($subData["\x00*\x00items"] as $data)
                        <tr>
                                      <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">{{ $data->subjectcode }}</td>
                                      <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">{{ $data->subjectname }}</td>
                                      @php
                                        
                                        $subfullmark = App\Models\subjectmark::join('academicsubjects', 'academicsubjects.id', '=', 'subjectmarks.subject')
                                    ->where([
                                    ['subjectmarks.session', '=', $student->session],
                                    ['subjectmarks.class', '=', $student->class],
                                    ['subjectmarks.term', '=', $data->term],
                                    ['subjectmarks.subject', '=', $data->subjectid]
                                ])->select(
                                            'academicsubjects.subjectname as subjectname',
                                            'academicsubjects.subjectcode as subjectcode',
                                            'subjectmarks.id as id',
                                            'subjectmarks.session as session',
                                            'subjectmarks.term as term',
                                            'subjectmarks.class as class',
                                            'subjectmarks.subject as subject',
                                            'subjectmarks.subjectmark as subjectmark',
                                            'subjectmarks.subjectpassmark as subjectpassmark',
                                            'subjectmarks.objectivemark as objectivemark',
                                            'subjectmarks.objectivepassmark as objectivepassmark',
                                            'subjectmarks.practicalmark as practicalmark',
                                            'subjectmarks.practicalpassmark as practicalpassmark',
                                            'subjectmarks.assesmentmark as assesmentmark',
                                            'subjectmarks.assesmentpassmark as assesmentpassmark',
                                            'subjectmarks.totalmark as totalmark'
                                            )->get();
                                            
        $subMark = ($data->totalmark*100)/($subfullmark[0]->totalmark);
                                        
                                      @endphp
                                      
                                      <td class="border border-solid border-white" align="left" valign="middle" bgcolor="#EEEEEE">
                                          
                                            @if ($subMark >= 80)
                                            A+
                                            @elseif ($subMark >= 70)
                                            A
                                            @elseif ($subMark >= 60)
                                            A-
                                            @elseif ($subMark >= 50)
                                            B
                                            @elseif ($subMark >= 40)
                                            C
                                            @elseif ($subMark >= 33)
                                            D
                                            @elseif ($subMark >= 0)
                                            F
                                            @endif
                                            
                                           
                                            
                                            
                                      </td>
                                    </tr>
                       @endforeach
                                    
                      </tbody></table></td>
                    </tr>
                  </tbody>
                </table>
                
                
              
            </div>
        @else
            <p>No data found.</p>
        @endif
  @endif
</div>











