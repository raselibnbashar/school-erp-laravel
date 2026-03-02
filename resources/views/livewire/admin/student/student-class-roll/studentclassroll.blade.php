{{-- begin::Page Title --}}
@section('pagetitle', 'Classwise Student Manage')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('studentrm-active', '#4f46e5')
{{-- end::Page Select Color --}}

{{-- begin::Main Page Wrapper --}}
<div style="width: 90%">


    {{-- begin::Page Section --}}
    <div class="w-full">

        {{-- begin::Title --}}
        <div class="flex justify-center mb-1">
            <span class="text-xl antialiased font-consola">
                Classwise Student Manage
            </span>
        </div>
        {{-- end::Title --}}



        {{-- begin::View --}}
        <div
            class="overflow-x-auto  relative shadow-md bg-white rounded-lg ring-1 ring-indigo-600 my-4">

            {{-- begin::Search Bar --}}
            <div class="flex w-full p-3 space-x-2">

                {{-- begin::Session/year --}}
                <div class="relative w-1/4">
                    <select wire:model='session' id="select2"
                        class="relative w-full px-3 py-3 pl-10 text-sm text-gray-700 placeholder-white bg-white ring-1 ring-indigo-600 rounded-lg focus:indigo-700 focus:shadow-outline focus:ring-2 focus:bg-indigo-100">
                        <option value="0">Select Session</option>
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
                {{-- end::Session/year --}}

                 {{-- begin::Class --}}
                 <div class="relative w-1/4">
                    <select wire:model='class' id=""
                        class="relative w-full px-3 py-3 pl-10 text-sm text-gray-700 placeholder-white bg-white ring-1 ring-indigo-600 rounded-lg focus:indigo-700 focus:shadow-outline focus:ring-2 focus:bg-indigo-100">
                        <option value="0">Select Class</option>
                        @foreach ($academyclass as $val)
                        <option value="{{ $val->classname }}">
                            {{ $val->classname }}

                        </option>
                        @endforeach
                    </select>
                </div>
                {{-- end::Class --}}

                

                {{-- begin::group --}}
                <div class="relative w-1/4">
                    <select wire:model='group' id=""
                        class="relative w-full px-3 py-3 pl-10 text-sm text-gray-700 placeholder-white bg-white ring-1 ring-indigo-600 rounded-lg focus:indigo-700 focus:shadow-outline focus:ring-2 focus:bg-indigo-100">
                        <option value="0">Select Group</option>
                        @foreach ($academygroup as $val)

                        <option value="{{ $val->id }}">
                            {{ $val->groupname }}
                        </option>
                        @endforeach
                    </select>
                </div>
                {{-- end::group --}}

                {{-- begin::Section --}}
                <div class="relative w-1/4">
                    <select wire:model='section' id=""
                        class="relative w-full px-3 py-3 pl-10 text-sm text-gray-700 placeholder-white bg-white ring-1 ring-indigo-600 rounded-lg focus:indigo-700 focus:shadow-outline focus:ring-2 focus:bg-indigo-100">
                        <option value="0">Select Section</option>
                        @foreach ($academysection as $val)

                        <option value="{{ $val->id }}">
                            {{ $val->sectionnameeng }}

                        </option>
                        @endforeach
                    </select>
                </div>
                {{-- end::Section --}}


            </div>
            {{-- end::Search Bar --}}

            @if ($data->isNotEmpty())
            {{-- {{ dd($data) }} --}}
            @php
                $activeCount = $data->where('active', 1)->count();
            @endphp


            
                
                
                {{-- begin::Group Button --}}
                <div class="flex justify-between mx-3 mb-2">
        
                    <div>
                        Total Active Students: {{ $activeCount }} - Total Students : {{ count($data) }}
                    </div>
        
                    {{-- begin::File Download Group Button --}}
                    <div>
                        <div class="inline-flex rounded-md shadow-sm" role="group">
                            <a href="{{ url('student-list-download-xlsx/'.$session.'/'.$class.'/'.$group.'/'.$section) }}" download>
                                <button type="button"
                                    class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-l-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
        
                                    <i class="fa-solid fa-file-excel mr-1"></i> XLSX
        
                                </button>
                            </a>
        
                            <a href="{{ url('student-list-download-pdf/'.$session.'/'.$class.'/'.$group.'/'.$section) }}" download>
                                <button type="button"
                                    class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent border-t border-b border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                                    <i class="fa-solid fa-file-pdf mr-1"></i> PDF
                                </button>
                            </a>
        
                            <a href="javascript:void(0)">
                                <button type="button"
                                    class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-r-md border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                                    <i class="fa-solid fa-file-csv mr-1"></i> CSV
                                </button>
                            </a>
                        </div>
                    </div>
                    {{-- end::File Download Group Button --}}
        
                </div>
                {{-- end::Group Button --}}
            


            <table class="w-full text-sm text-center  text-black">
                <thead class="text-xs text-black font-semibold uppercase bg-indigo-100 border-b border-indigo-100 dark:text-white">
                    <tr>
                        <th scope="col" class="py-3 px-6">
                            Delete
                        </th>
                        <th scope="col" class="py-3 px-6">
                            SL
                        </th>
                        <th scope="col" class="py-3 px-6">
                            SID
                        </th>
                        <th scope="col" class="py-3 px-6">
                            Student Personal Info.
                        </th>
                        <th scope="col" class="py-3 px-6">
                            Class Info.
                        </th>
                        
                       
                        <th scope="col" class="py-3 border-l-2 px-6">
                            Roll Edit
                        </th>
                        
                        <th scope="col" class="py-3 border-l-2 px-6">
                            Profile Edit
                        </th>
                        <th scope="col" class="py-3 border-l-2 px-6">
                            Status
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <form>
                        @php
                           $sn = 1;
                        @endphp
                    @foreach ($data as $val)
                        
                    <tr class="text-black hover:bg-indigo-600 hover:text-white border-b border-indigo-100 ">
                        <td class="py-2 px-6 font-medium">
                            <div style="text-align: center;" class="inline-flex rounded-md shadow-sm">
                                 
                                
                                <livewire:admin.student.student-class-roll.delete :val="$val" :wire:key="'delete-data'. now() . $val->id" />
                            </div>
                        </td>
                        <td class="py-2 px-6 font-medium">
                            {{ $sn++ }}
                        </td>
                        <td class="py-2 px-6 font-medium">
                            {{ $val->sid }}
                        </td>
                        <td class="py-2 px-6 font-medium flex items-center px-2 py-1 text-gray-900 whitespace-nowrap">
                            <img class="w-28 rounded mr-1"
                                                src="{{ asset('storage/' . $val->image) }}" alt="image">
                            <div class="p-2 m-1 bg-gray-100 rounded-md w-full">
                                <p class="flex justify-between">
                                    <b style="color: #006B55;">{{ $val->nameen }}</b>
                                    @if ($val->active == 1)
                                <b class="text-white bg-green-700 rounded p-1">Active</b>
                            @elseif ($val->active == 2)
                                Passed
                            @else
                                <b class="text-white bg-red-500 rounded p-1">Inactive</b>
                                
                            @endif
                                </p>
                                
                                
                                <p class="text-left">
                                    Blood Group: 
                                    <b style="color: #FF0000;">
                                    {{ $val->bloodgroup ?? 'Not identified' }}
                                    </b>
                                </p>
                                
                                
                                
                                <p class="text-left">
                                    {{ $val->fathernameen }} - {{ $val->fathermobile ?? "Not set Father's number"}} 
                                </p>
                               
                                
                                
                                 <p class="text-left">
                                    {{ $val->mothernameen }} - {{ $val->mothermobile ?? "Not set Mother's number"}}
                                </p>
                                <p class="text-left">
                                    {{ $val->dob }}
                                
                                </p>
                                 <p class="text-left">
                                {{ $val->age }}
                                </p>
                                
                            
                            </div>
                        </td>

                        <td class="py-2 px-6 font-medium">
                            <p>
                                Roll: <b style="color: #006B55;"> {{ $val->roll }}</b>
                            </p>
                            <p>
                                Section:  {{ $val->sectionnameeng }}
                            </p>
                            <p>
                                Group:  {{ $val->groupname }}
                            </p>
                            <p>
                                Group:   {{ $val->class }}
                            </p>
                            <p>
                                Session:  {{ $val->session }}
                            </p>
                            

                        </td>

                        

                    

                        <td class="py-2 border-l px-6 font-medium">
                            <div style="text-align: left;" class="inline-flex rounded-md shadow-sm">

                                <livewire:admin.student.student-class-roll.studentclassrolledit :val="$val" :wire:key="'edit-data'. now() . $val->id " />
                                </div>
                        </td>

                        

                         

                        <td class="py-2 border-l px-6 font-medium">
                            <div style="text-align: left;" class="inline-flex rounded-md shadow-sm">

                               <a href="{{ url('student-profile-view/'.$val->sid) }}" target="_blank" class="py-1 px-2 text-sm font-medium text-green-900 bg-transparent rounded-lg border border-green-900 hover:bg-green-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-green-500 focus:bg-green-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-green-700 dark:focus:bg-green-700">

                                    <i class="fa-solid fa-pen-to-square"></i>



                                </a>
                                        
                                        

                                </div>
                        </td> 

                        <td class="py-2 border-l px-6 font-medium">
                           
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input 
                                    type="checkbox" 
                                    wire:loading.attr="disabled"
                                    wire:click="toggleStatus({{ $val->id }})"
                                    {{ $val->active == 1 ? 'checked' : '' }}
                                    class="sr-only peer">

                                <div class="w-11 h-6 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 
                                            peer-focus:ring-indigo-300 rounded-full peer 
                                            peer-checked:after:translate-x-full 
                                            peer-checked:after:border-white 
                                            after:content-[''] after:absolute after:top-[2px] after:left-[2px] 
                                            after:bg-white after:border-gray-300 after:border after:rounded-full 
                                            after:h-5 after:w-5 after:transition-all 
                                            {{ $val->active == 1 ? 'bg-green-600' : 'bg-red-600' }}">

                                    <span wire:loading wire:target="toggleStatus({{ $val->id }})" 
                                        class="absolute inset-0 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </span>
                                </div>

                                <span class="ml-3 text-sm font-medium 
                                    {{ $val->active == 1 ? 'text-green-700' : 'text-red-700' }}">
                                    {{ $val->active == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </label>

                        </td> 

                    </tr>



                    @endforeach


                </tbody>
            </table>
            <div class="opacity-75 bg-gradient-to-l from-white to-gray-300 border-gray-400 w-full text-white">

            </div>

            @endif
        </div>
        {{-- end::View --}}

        {{-- end::Index View --}}


    </div>
    {{-- end::Page Section --}}

</div>
{{-- end::Main Page Wrapper --}}






@push('scripts')
<script>
    document.addEventListener('livewire:load', () => {
        Livewire.on('toast', (event) => {
            const toast = document.createElement('div');
            toast.className = `fixed bottom-4 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-y-full transition-transform duration-300`;
            toast.textContent = event.message;

            document.body.appendChild(toast);

            setTimeout(() => toast.classList.remove('translate-y-full'), 100);
            setTimeout(() => {
                toast.classList.add('translate-y-full');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        });
    });
</script>
@endpush