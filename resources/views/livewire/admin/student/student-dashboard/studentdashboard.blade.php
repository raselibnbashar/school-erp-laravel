{{-- begin::Page Title --}}
@section('pagetitle', 'Student Dashboard')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('student-dashboard-active', '#4f46e5')
{{-- end::Page Select Color --}}


{{-- begin::Main Page Wrapper --}}
<div style="width: 90%">

{{-- begin::Index View --}}
<livewire:admin.student.student-dashboard.studentdashboardindex />
{{-- end::Index View --}}

</div>
{{-- end::Main Page Wrapper --}}
