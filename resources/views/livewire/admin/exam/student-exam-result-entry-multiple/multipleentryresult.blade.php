{{-- begin::Page Title --}}
@section('pagetitle', 'Student(Multiple) Subject Mark Manage')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('student-result-entry-multiple-active', '#4f46e5')
{{-- end::Page Select Color --}}



{{-- begin::Main Page Wrapper --}}
<div style="width: 95%">


    {{-- begin::Page Section --}}
    <div class="w-full">

        {{-- begin::Title --}}
        <div class="flex justify-center mb-1">
            <span class="text-xl antialiased font-consola">
                Student(Multiple) Subject Mark Manage
            </span>
        </div>
        {{-- end::Title --}}



        {{-- begin::Index View --}}
        <livewire:admin.exam.student-exam-result-entry-multiple.index />
        {{-- end::Index View --}}

    </div>
    {{-- end::Page Section --}}

</div>
{{-- end::Main Page Wrapper --}}
