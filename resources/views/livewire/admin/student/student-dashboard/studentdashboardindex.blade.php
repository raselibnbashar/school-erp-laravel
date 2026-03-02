{{-- begin::View --}}
<div class="relative p-2">
    <div
        class="pointer-events-auto w-full rounded-lg bg-white text-[0.8125rem] leading-5 text-slate-700 shadow-xl shadow-black/5 ring-1 ring-slate-700/10">
        <div class="flex items-center py-0 px-3.5 text-slate-400" x-data="{isTyped: false}">
            <i class="fa-solid fa-magnifying-glass font-xs text-gray-400 font-thin"></i>
            <input wire:model='search' type="text" class="inputBlank" placeholder="Search..." autofocus />




        </div>


    </div>

     

  
    <div class="mx-auto">
        <p class="text-center text-lg text-white font-semibold">Total Active Students: {{ $recordCount }}</p>
        <div class="grid grid-cols-12 gap-2">

            @foreach ($data as $val)
            <a href="{{ url('student-profile-view/'.$val->id) }}" target="_blank">
                     
            
          <!-- Card 1 -->
          <div class="rounded-lg shadow-md relative h-auto border-2 border-transparent hover:border-pink-500">
            <img src="{{ asset('storage/'.$val->studentimage) }}" alt="Photo 1" class="w-full h-auto rounded-t-lg">
            
            <div style="background-color:#ec4899!important;" class="absolute rounded-bl-lg top-0 right-0 truncate rounded-tr-lg">
              <p class="text-center text-xs truncate text-white px-1">{{ $val->id }}</p>
             
            </div>

            <div style="background-color:#ec4899!important;" class="rounded-b-lg bottom-0 left-0 truncate">
              
              <p class="text-center text-xs font-semibold truncate text-white px-1">{{ $val->nameen }}</p>
            </div>
            
          </div>
        </a>
          @endforeach
          
    
          <!-- ... Repeat for Cards 3 to 6 ... -->
        </div>

        <div class="w-full">
            {{ $data->links() }}
        </div>
    </div>
</div>
{{-- end::View --}}
