{{-- begin::View --}}
<div class="overflow-x-auto  relative shadow-md bg-white rounded-lg mt-8">
    <table class="w-full text-sm text-center  text-black">
        <thead class="text-xs text-black font-semibold uppercase border-b border-gray-400 dark:text-white">
            <tr>
                <th scope="col" class="py-3 px-6">
                    S/N
                </th>
                <th scope="col" class="py-3 px-6">
                    Name
                </th>
                <th scope="col" class="py-3 px-6">
                    Role
                </th>
                <th scope="col" class="py-3 px-6">
                    Email
                </th>
                <th scope="col" class="py-3 px-6">
                    Password
                </th>
                <th scope="col" class="py-3 px-6">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>

            @foreach ($data as $val )
            <tr class="border-b border-gray-400 text-black hover:bg-orange-50">
                <td class="py-4 px-6 font-medium">
                    {{ $val->id }}
                </td>
                <td class="py-4 px-6 font-medium">
                    {{ $val->name }}
                </td>
                <td class="py-4 px-6 font-medium">
                    {{ $val->role }}
                </td>
                <td class="py-4 px-6 font-medium">
                    {{ $val->email }}
                </td>
                <td class="py-4 px-6 font-medium">
                    {{ $val->plainpass }}
                </td>
                <td class="py-4 px-6 font-medium">
                    <div style="text-align: left;" class="inline-flex rounded-md shadow-sm" role="group">

                        <livewire:admin.authentic.edit :val="$val" :wire:key="'edit-data'. now() . $val->id " />



                        <livewire:admin.authentic.delete :val="$val" :wire:key="'delete-data'. now() . $val->id " />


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
