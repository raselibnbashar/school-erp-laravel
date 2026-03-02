{{-- begin::Page Title --}}
@section('pagetitle', 'Classwise Result Export according to Merit List')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('result-export-meritlist-active', '#4f46e5')
{{-- end::Page Select Color --}}



{{-- begin::Main Page Wrapper --}}
<div style="width: 60%">


    {{-- begin::Page Section --}}
    <div class="w-full">

        {{-- begin::Title --}}
        <div class="flex justify-center mb-1">
            <span class="text-xl antialiased font-consola">
                Classwise Result Export According to Merit List
            </span>
        </div>
        {{-- end::Title --}}



        {{-- begin::Index View --}}
        <livewire:admin.exam.exam-result-export.meritlistindex />
        {{-- end::Index View --}}

    </div>
    {{-- end::Page Section --}}

</div>
{{-- end::Main Page Wrapper --}}
