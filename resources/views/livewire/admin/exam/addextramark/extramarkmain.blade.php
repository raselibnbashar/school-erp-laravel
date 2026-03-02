{{-- begin::Page Title --}}
@section('pagetitle', 'Add Class Test & Tutorial Marks')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('extra-marks-active', '#4f46e5')
{{-- end::Page Select Color --}}


{{-- begin::Main Page Wrapper --}}
<div style="width: 90%">

    {{-- begin::Title --}}
    <div class="bg-pink-500 rounded-lg h-7 w-auto font-bold text-xl text-white text-center antialiased font-consola">
            Class Test & Tutorial Marks Manage
    </div>
    {{-- end::Title --}}

{{-- begin::Index View --}}
<livewire:admin.exam.addextramark.extramarkindex />
{{-- end::Index View --}}

</div>
{{-- end::Main Page Wrapper --}}
