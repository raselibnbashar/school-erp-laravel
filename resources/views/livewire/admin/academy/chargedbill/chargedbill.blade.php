{{-- begin::Page Title --}}
@section('pagetitle', 'Classwise Charged Bill Manage')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('ccbm-active', '#4f46e5')
{{-- end::Page Select Color --}}

{{-- begin::Main Page Wrapper --}}
<div style="width: 90%">

    {{-- begin::Page Section --}}
    <div class="w-full">

        {{-- begin::Title --}}
        <div class="flex justify-center mb-1">
            <span class="text-xl antialiased font-consola">
                Classwise Charged Bill Manage
            </span>
        </div>
        {{-- end::Title --}}

        {{-- begin::Group Button --}}
        <div class="flex justify-between">

            {{-- begin::Add User Button --}}
            <livewire:admin.academy.chargedbill.store />
            {{-- end::Add User Button --}}

            {{-- begin::File Download Group Button --}}
            <div>
                <div class="inline-flex rounded-md shadow-sm" role="group">
                    <a href="javascript:void(0)">
                        <button type="button"
                            class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-l-lg border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">

                            <i class="fa-solid fa-file-excel mr-1"></i> XLSX

                        </button>
                    </a>

                    <a href="javascript:void(0)">
                        <button type="button"
                            class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent border-t border-b border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                            <i class="fa-solid fa-file-pdf mr-1"></i> PDF
                        </button>
                    </a>

                    <a href="javascript:void(0)">
                        <button type="button"
                            class="inline-flex items-center py-2 px-4 text-sm font-medium text-gray-900 bg-transparent rounded-r-md border border-gray-900 hover:bg-gray-900 hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                            <i class="fa-solid fa-file-csv mr-1"></i> CSV
                        </button>
                    </a>
                </div>
            </div>
            {{-- end::File Download Group Button --}}

        </div>
        {{-- end::Group Button --}}

        {{-- begin::Index View --}}
        <livewire:admin.academy.billname.index />
        {{-- end::Index View --}}

    </div>
    {{-- end::Page Section --}}

</div>
{{-- end::Main Page Wrapper --}}
