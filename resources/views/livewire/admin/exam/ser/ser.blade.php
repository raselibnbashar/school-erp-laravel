{{-- begin::Page Title --}}
@section('pagetitle', 'Students Subject wise Exam Record')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('exam-record-active', '#4f46e5')
{{-- end::Page Select Color --}}



{{-- begin::Main Page Wrapper --}}
<div style="width: 90%">


    {{-- begin::Page Section --}}
    <div class="w-full mb-3">

        {{-- begin::Title --}}
        <div class="flex justify-center mb-1 mt-3">
            <span class="text-xl antialiased font-consola">
                Students Subject wise Exam Record
            </span>
        </div>
        {{-- end::Title --}}

       

        {{-- begin::Index View --}}
         <livewire:admin.exam.ser.index /> 
        {{-- end::Index View --}}

    </div>
    {{-- end::Page Section --}}

</div>
{{-- end::Main Page Wrapper --}}
