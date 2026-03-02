{{-- begin::View --}}
<div class="overflow-x-auto  relative shadow-md bg-white rounded-lg mt-8">
    <table class="w-full text-sm text-center  text-black">
        <thead class="text-xs text-black font-semibold uppercase border-b border-gray-400 dark:text-white">
            <tr>
                <th scope="col" class="py-3 px-6">
                    S/N
                </th>
                <th scope="col" class="py-3 px-6">
                    Class Name
                </th>
                <th scope="col" class="py-3 px-6">
                    Group Name
                </th>
                <th scope="col" class="py-3 px-6">
                    Section Name
                </th>
                <th scope="col" class="py-3 px-6">
                    Shift Name
                </th>
                <th scope="col" class="py-3 px-6">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>

            @foreach ($data as $val )
            <tr class="border-b border-gray-400 text-black hover:bg-gray-400">
                <td class="py-2 px-6 font-medium">
                    {{ $val->id }}
                </td>
                <td class="py-2 px-6 font-medium">
                    {{ $val->class }}
                </td>
                <td class="py-2 px-6 font-medium">
                    {{ $val->group }}
                </td>
                <td class="py-2 px-6 font-medium">
                    {{ $val->section }}
                </td>

                <td class="py-2 px-6 font-medium">
                    {{ $val->shiftname }}
                </td>

                <td class="py-2 px-6 font-medium">
                    <div style="text-align: left;" class="inline-flex rounded-md shadow-sm" role="group">

                        <livewire:admin.academy.group-section-shift-manage.edit :val='' :val="$val" :wire:key="'edit-data'. now() . $val->id " />



                        <livewire:admin.academy.group-section-shift-manage.delete :val="$val" :wire:key="'delete-data'. now() . $val->id " />


                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="opacity-75 bg-gradient-to-l from-white to-gray-300 border-gray-400 w-full text-white">
        {{ $data->links() }}
    </div>

</div>
{{-- end::View --}}
