
<div>
    @php

    $disabled = $errors->any() ? true : false;
    @endphp

    {{-- begin::Add User Button --}}
    <div class="">

            <button wire:click="openModalPopUpBox" wire:loading.attr='disabled' type="button"style="height: 70px;" class="text-white font-extrabold w-full bg-indigo-600 hover:bg-gradient-to-br rounded-lg px-5 py-2.5 text-center">
                <i class="fa-solid fa-square-plus"></i> Student Bill Collection
            </button>
            <x-alerts.message />

    </div>
    {{-- end::Add User Button --}}




    <x-jet-dialog-modal wire:model='openModal'>

        <x-slot name='title'>
            {{ __('Collect Student Bill') }}
        </x-slot>

        <x-slot name='content'>
            <div class="w-full space-y-2 mt-2 p-2">

                <form wire:submit.prevent='store' class="space-y-2">

                    <div class="">

                        <table class="text-sm text-center text-black">
                            <thead class="text-xs text-black uppercase border-b border-gray-400 dark:text-white">
                                <tr>
                                    <th style="width: 25%;" scope="col" class="py-3 px-6">
                                        Bill Name
                                    </th>
                                    <th style="width: 40%;" colspan="2" scope="col" class="py-3 px-6">
                                        Bill Month
                                    </th>
                                    <th style="width: 10%;" scope="col" class="py-3 px-6">
                                        Bill Amount
                                    </th>
                                    <th style="width: 10%;" scope="col" class="py-3 px-6">
                                        Discount
                                    </th>
                                    <th style="width: 10%;" scope="col" class="py-3 px-6">
                                        Given Amount
                                    </th>
                                    <th style="width: 5%;" scope="col" class="py-3 px-6">
                                        Action
                                    </th>

                                </tr>
                            </thead>
                            <tbody>

                                <tr class="border-b border-gray-400 text-black hover:bg-gray-100">
                                    <td class="py-1 px-2 font-sm">
                                        <select wire:model='billname.0' id="" class="relative w-full text-xs text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none">
                                            <option value="">Select Account</option>
                                            @foreach ($billnameValue as $val)
                                            <option value="{{ $val->billname }}">{{ $val->billname }}</option>
                                            @endforeach
                                        </select>
                                        <x-jet-input-error for='billname.0' />
                                    </td>

                                    <td class="py-1 px-2 font-sm">
                                        <select wire:model='billmonthfrom.0' id="" class="relative w-full text-xs text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none">
                                            <option value="">From</option>
                                            <option value="January">January</option>
                                            <option value="February">February</option>
                                            <option value="March">March</option>
                                            <option value="April">April</option>
                                            <option value="May">May</option>
                                            <option value="June">June</option>
                                            <option value="July">July</option>
                                            <option value="August">August</option>
                                            <option value="September">September</option>
                                            <option value="October">October</option>
                                            <option value="November">November</option>
                                            <option value="December">December</option>
                                        </select>
                                        <x-jet-input-error for='billmonthfrom.0' />
                                    </td>

                                    <td class="py-1 px-2 font-sm">
                                        <select wire:model='billmonthto.0' id="" class="relative w-full text-xs text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none">
                                            <option value="">To</option>
                                            <option value="January">January</option>
                                            <option value="February">February</option>
                                            <option value="March">March</option>
                                            <option value="April">April</option>
                                            <option value="May">May</option>
                                            <option value="June">June</option>
                                            <option value="July">July</option>
                                            <option value="August">August</option>
                                            <option value="September">September</option>
                                            <option value="October">October</option>
                                            <option value="November">November</option>
                                            <option value="December">December</option>
                                        </select>
                                        <x-jet-input-error for='billmonthto.0' />
                                    </td>

                                    <td class="py-1 px-2 font-sm">
                                        <x-jet-input wire:model='billamount.0' class="form-control
                                        block
                                        w-full
                                        px-2
                                        py-1
                                        text-sm
                                        font-normal
                                        text-gray-700
                                        bg-white bg-clip-padding
                                        border border-solid border-gray-300
                                        rounded-
                                        transition
                                        ease-in-out
                                        m-0
                                        focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="number"  autofocus />
                                        <x-jet-input-error for='billamount.0' />
                                    </td>

                                    <td class="py-1 px-2 font-sm">
                                        <x-jet-input wire:model='discount.0' class="form-control
                                        block
                                        w-full
                                        px-2
                                        py-1
                                        text-sm
                                        font-normal
                                        text-gray-700
                                        bg-white bg-clip-padding
                                        border border-solid border-gray-300
                                        rounded-
                                        transition
                                        ease-in-out
                                        m-0
                                        focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="number"  autofocus />
                                        <x-jet-input-error for='discount.0' />
                                    </td>

                                    <td class="py-1 px-2 font-sm">
                                        <x-jet-input wire:model='givenamount.0' class="form-control
                                        block
                                        w-full
                                        px-2
                                        py-1
                                        text-sm
                                        font-normal
                                        text-gray-700
                                        bg-white bg-clip-padding
                                        border border-solid border-gray-300
                                        rounded-
                                        transition
                                        ease-in-out
                                        m-0
                                        focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="number"  autofocus />
                                        <x-jet-input-error for='givenamount.0' />
                                    </td>

                                    <td style="width: 30px;" class="py-1 px-2 font-sm">
                                        <button wire:click.prevent="addField({{$i}})" class="text-white bg-gradient-to-r from-green-400 via-green-500 to-green-600 hover:bg-gradient-to-br font-medium rounded-lg text-sm px-6 py-2 text-center my-2">Add</button>
                                    </td>


                                </tr>


                                @foreach ($inputs as $index => $value)

                                    <tr class="border-b border-gray-400 text-black hover:bg-gray-100">
                                        <td class="py-1 px-2 font-sm">
                                            <select wire:model='billname.{{ $value }}' id="" class="relative w-full text-xs text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none">
                                                <option value="">Select Account</option>
                                                @foreach ($billnameValue as $val)
                                                <option value="{{ $val->billname }}">{{ $val->billname }}</option>
                                                @endforeach
                                            </select>
                                            <x-jet-input-error for='billname.{{ $value }}' />
                                        </td>

                                        <td class="py-1 px-2 font-sm">
                                            <select wire:model='billmonthfrom.{{ $value }}' id="" class="relative w-full text-xs text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none">
                                                <option value="">From</option>
                                                <option value="January">January</option>
                                                <option value="February">February</option>
                                                <option value="March">March</option>
                                                <option value="April">April</option>
                                                <option value="May">May</option>
                                                <option value="June">June</option>
                                                <option value="July">July</option>
                                                <option value="August">August</option>
                                                <option value="September">September</option>
                                                <option value="October">October</option>
                                                <option value="November">November</option>
                                                <option value="December">December</option>
                                            </select>
                                            <x-jet-input-error for='billmonthfrom.{{ $value }}' />
                                        </td>

                                        <td class="py-1 px-2 font-sm">
                                            <select wire:model='billmonthto.{{ $value }}' id="" class="relative w-full text-xs text-gray-700 placeholder-gray-400 bg-gray-100 border-none rounded outline-none focus:outline-none">
                                                <option value="">To</option>
                                                <option value="January">January</option>
                                                <option value="February">February</option>
                                                <option value="March">March</option>
                                                <option value="April">April</option>
                                                <option value="May">May</option>
                                                <option value="June">June</option>
                                                <option value="July">July</option>
                                                <option value="August">August</option>
                                                <option value="September">September</option>
                                                <option value="October">October</option>
                                                <option value="November">November</option>
                                                <option value="December">December</option>
                                            </select>
                                            <x-jet-input-error for='billmonthto.{{ $value }}' />
                                        </td>

                                        <td class="py-1 px-2 font-sm">
                                            <x-jet-input wire:model='billamount.{{ $value }}' class="form-control
                                            block
                                            w-full
                                            px-2
                                            py-1
                                            text-sm
                                            font-normal
                                            text-gray-700
                                            bg-white bg-clip-padding
                                            border border-solid border-gray-300
                                            rounded-
                                            transition
                                            ease-in-out
                                            m-0
                                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="number"  autofocus />
                                            <x-jet-input-error for='billamount.{{ $value }}' />
                                        </td>

                                        <td class="py-1 px-2 font-sm">
                                            <x-jet-input wire:model='discount.{{ $value }}' class="form-control
                                            block
                                            w-full
                                            px-2
                                            py-1
                                            text-sm
                                            font-normal
                                            text-gray-700
                                            bg-white bg-clip-padding
                                            border border-solid border-gray-300
                                            rounded-
                                            transition
                                            ease-in-out
                                            m-0
                                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="number"  autofocus />
                                            <x-jet-input-error for='discount.{{ $value }}' />
                                        </td>

                                        <td class="py-1 px-2 font-sm">
                                            <x-jet-input wire:model='givenamount.{{ $value }}' class="form-control
                                            block
                                            w-full
                                            px-2
                                            py-1
                                            text-sm
                                            font-normal
                                            text-gray-700
                                            bg-white bg-clip-padding
                                            border border-solid border-gray-300
                                            rounded-
                                            transition
                                            ease-in-out
                                            m-0
                                            focus:text-gray-700 focus:bg-white font-sans focus:border-blue-600 focus:outline-none" type="number"  autofocus />
                                            <x-jet-input-error for='givenamount.{{ $value }}' />
                                        </td>

                                        <td style="width: 30px;" class="py-1 px-2 font-sm">
                                            <button wire:click.prevent="removeField({{ $index }})" type="button" class="text-white bg-red-400 font-medium rounded-lg text-sm px-5 py-2 my-2 text-center">Delete</button>
                                        </td>


                                    </tr>



                                @endforeach


                            </tbody>
                        </table>


                    </div>
                    {{-- end::Group Drop Down 1 --}}







                    {{-- Submit Button --}}
                    <x-buttons.primary wire:target='store' wire:loading.attr='disabled' type='submit' :disabled='$disabled'>
                        {{ __('Confirm') }}
                    </x-buttons.primary>


                </form>

            </div>
        </x-slot>

        <x-slot name='footer'>
            {{-- Cancel Button --}}
            <x-jet-secondary-button wire:click="$toggle('openModal')">
                {{ __('Nevermind') }}
            </x-jet-secondary-button>
        </x-slot>

    </x-jet-dialog-modal>





</div>


