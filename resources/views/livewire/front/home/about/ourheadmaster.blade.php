{{-- begin::Page Title --}}
@section('pagetitle', 'Fajar Ali | Director & Headmaster of Child Care High School in Gazipur')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('chairman-message-active', '#99e')
{{-- end::Page Select Color --}}

<div>
    {{-- begin::Header --}}
    <div style="height:72px; " class="bg-pink-smart relative">
        <span style="font-family: consolas;" class="absolute text-4xl leading-8 font-bold text-white bottom-0">
            Chairman Message
        </span>
    </div>
    {{-- end::Header --}}

    <div class="mt-4">

        <div style="font-family: Raleway;" class="text-xl text-pink-modify font-normal text-justify">
            {{ $data[0]->headline }}
        </div>


        <p style="font-family: Roboto, sans-serif; color: #000000;font-size: 16px;line-height: 20px;" class="mt-4 leading-relaxed text-justify">
            <img style="width:320px;margin:0 15px 0 0;" class="float-left " src="{{ asset('storage/'.$data[0]->image) }}">
            {!! $data[0]->message !!}
        </p>

        <div  style="font-family: Lato; color: #66686d;" class="leading-relaxed mt-4">
            <p>
                <b>{{ $dataHead[0]->name }}</b>
            </p>
            <p style="font-weight: bold;">Director & Headmaster</p>
            <p>Child Care High School</p>
            <p>Baniarchala(Memberbari), Gazipur Sadar, Gazipur</p>
        </div>

    </div>

</div>
