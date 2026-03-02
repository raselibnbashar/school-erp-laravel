{{-- begin::View --}}
<div class="overflow-x-auto bg-white relative shadow-md rounded-lg mt-8">

@if ($data->isNotEmpty())


    <table class="w-full text-sm text-center  text-black">
        <thead class="text-xs text-black font-semibold uppercase border-b border-gray-200 dark:text-white">
            <tr>

                <th scope="col" class="py-2 px-6">
                   School Logo
                </th>
                <th scope="col" class="py-2 px-6">
                    School Name
                </th>
                <th scope="col" class="py-2 px-6">
                    School Phone
                </th>
                <th scope="col" class="py-2 px-6">
                    School Email
                </th>
                <th scope="col" class="py-2 px-6">
                    School URL
                </th>
                <th scope="col" class="py-2 px-6">
                    School Address
                </th>

                <th scope="col" class="py-2 px-6">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>

            @foreach ($data as $val )
            <tr class="border-b border-gray-200 text-black hover:bg-orange-50">

                <td class="py-1 px-2 font-medium">

                    <img class="rounded-md" width='150px' src="{{ asset('storage/'.$val->schoollogo) }}" alt="no image">

                </td>
                <td class="py-1 px-2 font-medium ">
                    {{ $val->schoolname }}
                </td>
                <td class="py-1 px-2 font-medium ">
                    {{  $val->schoolphone  }}
                </td>
                <td class="py-1 px-2 font-medium ">
                    {{  $val->schoolemail  }}
                </td>
                <td class="py-1 px-2 font-medium ">
                    {{  $val->schoolurl  }}
                </td>
                <td class="py-1 px-2 font-medium ">
                    {{  $val->schooladdress  }}
                </td>


                <td class="py-1 px-2 font-medium">
                    <div style="text-align: left;" class="inline-flex rounded-md shadow-sm" role="group">

                        <livewire:admin.dashboard.school-info.edit :val="$val" :wire:key="'edit-data'. now() . $val->id " />



                        <livewire:admin.dashboard.school-info.delete :val="$val" :wire:key="'delete-data'. now() . $val->id " />


                    </div>
                </td>
            </tr>
            @endforeach

        </tbody>


    </table>

    @endif
</div>
{{-- end::View --}}
