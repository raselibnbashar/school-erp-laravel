{{-- begin::Page Title --}}
@section('pagetitle', 'Classwise Result Export')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('classwise-result-export-active', '#4f46e5')
{{-- end::Page Select Color --}}



{{-- begin::Main Page Wrapper --}}
<div style="width: 60%">


    {{-- begin::Page Section --}}
    <div class="w-full">

        {{-- begin::Title --}}
        <div class="flex justify-center mb-1">
            <span class="text-xl antialiased font-consola">
                Classwise Students Academic Transcript & Merit List Export
            </span>
        </div>
        {{-- end::Title --}}



        {{-- begin::Index View --}}
        <livewire:admin.exam.exam-result-export.index />
        {{-- end::Index View --}}

    </div>
    {{-- end::Page Section --}}

</div>
{{-- end::Main Page Wrapper --}}
