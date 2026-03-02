{{-- begin::View --}}
<div class="relative p-2">
    <div
        class="pointer-events-auto w-full rounded-lg bg-white text-[0.8125rem] leading-5 text-slate-700 shadow-xl shadow-black/5 ring-1 ring-slate-700/10">
        <div class="flex items-center py-0 px-3.5 text-slate-400" x-data="{isTyped: false}">
            <i class="fa-solid fa-magnifying-glass font-xs text-gray-400 font-thin"></i>
            <input wire:model='search' type="text" class="inputBlank" placeholder="Search..." autofocus />




        </div>


    </div>

     <div class="border-t mt-4 rounded-lg bg-white border-slate-400/20">

                    @foreach ($data as $val)
                    <a href="{{ url('student-profile-view/'.$val->id) }}" target="_blank">
                    <div class="flex items-center py-1.5 px-4 hover:bg-pink-600 hover:text-white">


                        <div class="w-1/2">
                             <b>{{ $val->nameen }}</b> <b>[{{ $val->id }}]</b>
                        </div>

                    </div>
                    </a>
                    @endforeach



            <div class="w-full">
                {{ $data->links() }}
            </div>

    </div>

  
    <div class="container mx-auto p-4">
        <div class="grid grid-cols-6 gap-4">

            @foreach ($data as $val)
            <a href="{{ url('student-profile-view/'.$val->id) }}" target="_blank">
                     
            
          <!-- Card 1 -->
          <div class="bg-white rounded-lg shadow-md p-4">
            <img src="{{ asset('storage/'.$val->studentimage) }}" alt="Photo 1" class="w-full h-auto rounded-lg mb-2">
            <p class="text-center font-semibold">{{ $val->nameen }} <b>[{{ $val->id }}]</b></p>
          </div>
        </a>
          @endforeach
          
    
          <!-- ... Repeat for Cards 3 to 6 ... -->
        </div>
    </div>
</div>
{{-- end::View --}}
