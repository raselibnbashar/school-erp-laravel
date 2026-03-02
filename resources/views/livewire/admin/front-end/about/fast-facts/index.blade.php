{{-- begin::View --}}
<div class="mt-8">

    <div class="md:flex flex-wrap justify-around mt-4">

        @foreach ($data as $value)
        <div class="bg-white rounded-lg md:w-2/12 m-3 p-3 relative">
            <img src="{{ asset('storage/'.$value->image) }}" alt="">

            <div class="inline-flex absolute right-0 top-0" role="group">



                <livewire:admin.front-end.about.fast-facts.edit :val="$value" :wire:key="'edit-data'. now() . $value->id " />



             <livewire:admin.front-end.about.fast-facts.delete :val='' :val="$value" :wire:key="'delete-data'. now() . $value->id " />



            </div>
        </div>
        @endforeach

    </div>


</div>
{{-- end::View --}}
