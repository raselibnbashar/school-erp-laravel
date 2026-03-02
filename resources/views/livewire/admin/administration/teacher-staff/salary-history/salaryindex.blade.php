<div>

    @if (is_array($salaryData) || is_object($salaryData))
                                        @php
                                            $i = 1;
                                        @endphp
                                        @foreach ($salaryData as $val)


                                        {{-- @endfor ($data as $val ) --}}
                                        <div class="flex items-center rounded-md p-1.5 cursor-pointer hover:bg-indigo-600 hover:text-white">

                                            <div class="w-3/12">
                                                 <span class="mr-1">{{ $i++ }}.</span>

                                                 @if ($val->active === 1)
                                                 <b class="text-xs text-green-500 text-bold">{{ $val->salary }}</b>
                                                 @else
                                                    <b class="text-red-500 text-xs">{{ $val->salary }}</b>
                                                 @endif
                                            </div>

                                            <div class="w-8/12 text-right">
                                                {{-- {{ Str::title($val->designation) --}}
                                                <sapn class="text-xs">
                                                {{ \Carbon\Carbon::parse($val->startdate)->format('d F, Y') }}
                                                    -
                                                @if(!empty($val->enddate))
                                                {{ \Carbon\Carbon::parse($val->enddate)->format('d F, Y') }}
                                                @else
                                                Until Now
                                                @endif
                                                </sapn>
                                            </div>



                                            <div class="w-1/12">
                                                @livewire('admin.administration.teacher-staff.salary-history.salaryedit', ['val' => $val->id, 'page' => request()->fullUrl()])
                                            </div>

                                        </div>
                                        @endforeach
                                        @endif


                                            {{ $salaryData->links() }}


</div>
