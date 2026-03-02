{{-- begin::View --}}
<div class="overflow-x-auto bg-white relative shadow-md rounded-lg opacity-100 mt-8">


    <table class="w-full text-sm text-center  text-black">
        <thead class="text-xs text-black font-semibold uppercase border-b border-gray-200 dark:text-white">
            <tr>
                <th scope="col" class="py-2 px-6">
                    S/N
                </th>
                <th scope="col" class="py-2 px-6">
                    Image
                </th>

                <th scope="col" class="py-2 px-6">
                    Title
                </th>
                

                <th scope="col" class="py-2 px-6">
                   Description
                </th>

                <th scope="col" class="py-2 px-6">
                   Publish Date
                </th>

               
                <th scope="col" class="py-2 px-6">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>
            @php
                $i = 1;
            @endphp
            @foreach ($data as $val )

            <tr class="border-b border-gray-200 text-black hover:bg-gray-200">
                <td class="py-1 px-2 font-medium">
                    {{ $i++ }}
                </td>
                
                <td class="py-1 px-2 text-center font-medium ">
                    <img class="rounded-md" width='100px' src="{{ asset('storage/'.$val->image) }}" alt="no image">
                </td>

                <td class="py-1 px-2 text-center font-medium ">
                    {{ $val->title }}
                </td>

                <td class="py-1 px-2 text-center font-medium ">
                    {{ $val->description }}
                </td>

                <td class="py-1 px-2 text-center font-medium ">
                   
                     {{ Carbon\Carbon::parse($val->updated_at)->format('Y-m-d h:i:s A') }}
                </td>

                
                         
                

                <td class="py-1 px-2 font-medium">
                    <div style="text-align: left;" class="inline-flex rounded-md shadow-sm" role="group">

                        <livewire:admin.front-end.others.news.edit :val="$val" :wire:key="'edit-data'. now() . $val->id " />



                        <livewire:admin.front-end.others.news.delete :val="$val" :wire:key="'delete-data'. now() . $val->id " />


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
