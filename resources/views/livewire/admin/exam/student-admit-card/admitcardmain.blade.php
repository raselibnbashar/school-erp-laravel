{{-- begin::Page Title --}}
@section('pagetitle', 'Student Admit Card Export')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('student-admit-card-export-active', '#4f46e5')
{{-- end::Page Select Color --}}



{{-- begin::Main Page Wrapper --}}
<div style="width: 60%">


    {{-- begin::Page Section --}}
    <div class="w-full">

        {{-- begin::Title --}}
        <div class="flex justify-center mb-1">
            <span class="text-xl antialiased font-consola">
                Student Admit Card Export
            </span>
        </div>
        {{-- end::Title --}}



        {{-- begin::Index View --}}
        <livewire:admin.exam.student-admit-card.admitcardindex />
        {{-- end::Index View --}}

    </div>
    {{-- end::Page Section --}}

</div>
{{-- end::Main Page Wrapper --}}
