{{-- begin::Page Title --}}
@section('pagetitle', 'Mission & Vision')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('mision-n-vision-active', '#99e')
{{-- end::Page Select Color --}}

<div>
    {{-- begin::Header --}}
    <div style="height:72px; " class="bg-pink-smart relative">
        <span style="font-family: consolas;" class="absolute text-4xl leading-8 font-bold text-white bottom-0">
            Mission & Vision
        </span>
    </div>
    {{-- end::Header --}}

    <div class="mt-8">

        <div style="font-family: Raleway;" class="text-xl text-pink-modify font-normal text-justify">
            <p style="font-family: Lato;" class="text-center underline bg-pink-smart text-white font-bold">Mission</p>
            <p style="font-family: Lato; color: #66686d;" class="mt-1 leading-relaxed text-justify text-lg">
                @if (!empty($data))
                    {!! $data[0]->mission !!}
                    {{-- {{ dd($data) }} --}}
                @endif




            </p>
        </div>

        <div style="font-family: Raleway;" class="text-xl text-pink-modify font-normal text-justify mt-8">
            <p style="font-family: Lato;" class="text-center underline bg-pink-smart text-white font-bold">Vision</p>
            <p style="font-family: Lato; color: #66686d;" class="mt-1 leading-relaxed text-justify text-lg">
                @if (!empty($data))
                {!! $data[0]->vision !!}
                    {{-- {{ dd($data) }} --}}
                @endif
            </p>
        </div>





    </div>

</div>
