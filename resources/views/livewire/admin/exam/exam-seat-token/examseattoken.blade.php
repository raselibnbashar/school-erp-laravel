{{-- begin::Page Title --}}
@section('pagetitle', 'Exam Seat Token Export')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('exam-seat-token-active', '#4f46e5')
{{-- end::Page Select Color --}}



{{-- begin::Main Page Wrapper --}}
<div style="width: 60%">


    {{-- begin::Page Section --}}
    <div class="w-full">

        {{-- begin::Title --}}
        <div class="flex justify-center mb-1">
            <span class="text-xl antialiased font-consola">
                Exam Seat Token Export
            </span>
        </div>
        {{-- end::Title --}}



        {{-- begin::Index View --}}
        <livewire:admin.exam.exam-seat-token.examseattokenindex />
        {{-- end::Index View --}}

    </div>
    {{-- end::Page Section --}}

</div>
{{-- end::Main Page Wrapper --}}
