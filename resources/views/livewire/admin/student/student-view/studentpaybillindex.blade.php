{{-- begin::View --}}
<div class="overflow-x-auto relative shadow-md bg-white rounded-lg">
    <table class="w-full text-sm text-left">
        <thead class="text-xs uppercase bg-gray-50 dark:bg-gray-700">
            <tr>
                <th scope="col" class="px-2 py-1">
                    Date
                </th>
                <th scope="col" class="px-2 py-1">
                    Bill Name
                </th>
                <th scope="col" class="px-2 py-1">
                    Month
                </th>
                <th scope="col" class="px-2 py-1">
                    Bill Amount
                </th>
                <th scope="col" class="px-2 py-1">
                    Discount
                </th>
                <th scope="col" class="px-2 py-1">
                    Given Amount
                </th>
                <th scope="col" class="px-2 py-1">
                    Edit
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $val )
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                    <th class="px-2 py-1 font-medium">
                        01 Jan, 2023
                    </th>
                    <td class="px-2 py-1 whitespace-nowrap ">
                        Admission Fee
                    </td>
                    <td class="px-2 py-1">
                        Jan-Mar
                    </td>
                    <td class="px-2 py-1">
                        ৳1800
                    </td>
                    <td class="px-2 py-1">
                        ৳800
                    </td>
                    <td class="px-2 py-1">
                        ৳1000
                    </td>
                    <td class="px-2 py-1">
                    <a href="#" class="font-medium text-white hover:underline">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>


