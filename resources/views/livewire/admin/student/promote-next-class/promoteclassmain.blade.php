{{-- begin::Page Title --}}
@section('pagetitle', 'Student Promote Next Class')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('promote-class-active', '#4f46e5')
{{-- end::Page Select Color --}}


{{-- begin::Main Page Wrapper --}}
<div style="width: 70%">

{{-- begin::Index View --}}
<livewire:admin.student.promote-next-class.promoteclassindex />
{{-- end::Index View --}}

</div>
{{-- end::Main Page Wrapper --}}
