{{-- begin::Page Title --}}
@section('pagetitle', 'History of CCS')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('history-active', '#99e')
{{-- end::Page Select Color --}}


<div>
    {{-- begin::Header --}}
    <div style="height:72px; " class="bg-pink-smart relative">
        <span style="font-family: consolas;" class="absolute text-4xl leading-8 font-bold text-white bottom-0">
            History
        </span>
    </div>
    {{-- end::Header --}}

    <div class="mt-4">

        <div style="font-family: Raleway;" class="text-xl text-pink-modify font-normal text-justify">
            {{ $data[0]->headline }}
        </div>


        <p style="font-family: Lato; color: #66686d;" class="mt-4 leading-relaxed text-justify text-lg">
            {!! $data[0]->history !!}
        </p>



    </div>

</div>
