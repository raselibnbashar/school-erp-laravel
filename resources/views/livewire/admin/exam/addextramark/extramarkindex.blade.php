<div>

    {{-- begin::View --}}
    <div class="overflow-x-auto relative shadow-md bg-white rounded-lg mt-2 mb-5">
        
        <div class="flex justify-center">
            <x-alerts.message />
        </div>
        
        <form wire:submit.prevent='store'>
            {{-- begin::Search Bar --}}
            <div class="flex w-full p-2 space-x-2">

                {{-- Session --}}
                <div class="relative w-1/4">
                    <select wire:model='session' id=""
                        class="relative w-full px-2 py-2 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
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
                    <select wire:model='class'
                        class="relative w-full px-2 py-2 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                        <option value="">Select Class</option>
                        @foreach ($academyclass as $val)
                            <option value="{{ $val->classname }}">{{ $val->classname }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- section --}}
                <div class="relative w-1/4">
                    <select wire:model='section'
                        class="relative w-full px-2 py-2 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                        <option value="">Select Section</option>
                        @foreach ($academysection as $val)
                            <option value="{{ $val->id }}">{{ $val->sectionnameeng }}</option>
                        @endforeach
                    </select>
                </div>

                
                {{-- Exam Term --}}
                <div class="relative w-1/4">
                    <select wire:model='term'
                        class="relative w-full px-2 py-2 text-sm text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none focus:shadow-outline focus:ring-0 focus:bg-indigo-100">
                        <option value="">Select Exam</option>

                        >
                        @foreach ($examterm as $val)
                            <option value="{{ $val->examname }}">
                                {{ $val->examname }}
                            </option>
                        @endforeach

                    </select>
                </div>
            </div>
            {{-- end::Search Bar --}}



            @if (!empty($session) && !empty($class) && !empty($section) && !empty($term))
            @if($data->isNotEmpty())
                <div>
                    <div class="text-center text-base pb-3">
                        Your Filter Students Total : {{ count($data) }}
                    </div>


                    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">

                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>

                                   
                                    <th scope="col" class="px-2 py-1">
                                        Name
                                    </th>
                                    <th scope="col" class="px-2 py-1 text-center">
                                        ID
                                    </th>
                                    <th scope="col" class="px-2 py-1 text-center">
                                        Obtained Marks
                                    </th>
                                    <th scope="col" class="px-2 py-1">
                                        Marks
                                    </th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                              
                                @foreach ($data as $key => $item)
                                    @php
                                        $this->sid[$key] = $item->sid;
                                        
                                        
                                    @endphp
                                    <tr
                                        class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                        
                                        <th scope="row"
                                            class="flex items-center px-2 py-1 text-gray-900 whitespace-nowrap dark:text-white">
                                            <img class="w-10 h-10 rounded-full"
                                                src="{{ asset('storage/' . $item->image) }}" alt="image">
                                            <div class="pl-3">
                                                <div class="text-base font-semibold">{{ $item->studentname }}</div>
                                                <div class="font-normal text-gray-500">
                                                    {{ $item->session }}
                                                    <i style="font-size: 6px;" class="fa-solid fa-circle text-green-400"></i>
                                                    {{ $item->class }}
                                                    <i style="font-size: 6px;" class="fa-solid fa-circle text-green-400"></i>
                                                    {{ $item->section }}
                                                    <i style="font-size: 6px;" class="fa-solid fa-circle text-green-400"></i>
                                                    
                                                    {{ $item->roll }}
                                                    
                                                </div>
                                            </div>
                                        </th>
                                        <td class="px-2 py-1 text-center">
                                            {{ $item->sid }} 
                                        </td>
                                        <td class="px-2 py-1 text-center">
                                           @if (!empty($marksvalue[$key]))
                                               
                                           {{ $marksvalue[$key] }}
                                           @else
                                           0
                                           @endif

                                        </td>
                                        <td class="px-2 py-1">
                                            <div class="">
                                                
                                                <input wire:model="marks.{{ $key }}" type="text"  class="bg-green-50 border border-green-500 text-green-900 dark:text-green-400 placeholder-green-700 dark:placeholder-green-500 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5 dark:bg-gray-700 dark:border-green-500" >
                                                
                                              </div>
                                        </td>
                                       
                                        
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>


                </div>

                <button class="w-full text-center bg-black text-white p-2" wire:target='store'
                     type='submit'>
                    {{ __('Confirm for Save') }}
                </button>
            @endif
            @endif
        </form>
    </div>

    @push('extramarks-scripts')
    <script>
       // Automatically refresh the Livewire component when the 'refreshComponent' event is emitted
    Livewire.on('refreshComponent', () => {
        window.livewire.emit('refresh');
    });
    </script>
    @endpush


</div>








