{{-- begin::Page Title --}}
@section('pagetitle', 'Exam Routine Manage')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('erm-active', '#4f46e5')
{{-- end::Page Select Color --}}

{{-- begin::Main Page Wrapper --}}
<div style="width: 90%">


    {{-- begin::Page Section --}}
    <div class="w-full">

        {{-- begin::Title --}}
        <div class="flex justify-center mb-1">
            <span class="text-xl antialiased font-consola">
                Exam Routine Manage
            </span>
        </div>
        {{-- end::Title --}}

        {{-- begin::Group Button --}}
        <div class="flex justify-between">

            {{-- begin::Add User Button --}}
            <livewire:admin.academy.exam-routine.store />
            {{-- end::Add User Button --}}

            {{-- begin::File Download Group Button --}}
            <div>
                <div class="inline-flex rounded-md shadow-sm" role="group">

                    <a href="{{ route('exam-routine-export-view') }}">
                        <button type="button"
                        class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                        <i class="fa-solid fa-file-export mr-1"></i> Routine Export <i class="fa-solid fa-chevron-right ml-1"></i>
                    </button>
                    </a>
                </div>
            </div>
            {{-- end::File Download Group Button --}}

        </div>
        {{-- end::Group Button --}}

        {{-- begin::Index View --}}
        <livewire:admin.academy.exam-routine.index />
        {{-- end::Index View --}}


    </div>
    {{-- end::Page Section --}}

</div>
{{-- end::Main Page Wrapper --}}


