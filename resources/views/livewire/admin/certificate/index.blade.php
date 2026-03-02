<div>
    {{-- Page Title --}}
    @section('pagetitle', 'Certificate Management')

    {{-- Main Page Wrapper --}}
    <div class="w-full mx-auto p-4 md:p-6 lg:p-8">

        <h1 class="text-3xl font-bold text-gray-800 border-b pb-4 mb-6">
            Certificate Management
        </h1>

        {{-- Toolbar --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <input wire:model.live.debounce.300ms="search" type="text" class="border-gray-300 rounded-md shadow-sm"
                    placeholder="Search Students...">
            </div>
            <div>
                <button wire:click="openAddModal"
                    class="inline-flex items-center justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                    Add New Certificate
                </button>
            </div>
        </div>

        {{-- Add Modal --}}
        <x-jet-dialog-modal wire:model="showAddModal" class="rounded-2xl shadow-lg">
            <x-slot name="title">
                <h2 class="text-lg font-semibold text-gray-800">Add New Certificate</h2>
            </x-slot>

            <x-slot name="content">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Student Name -->
                    <div>
                        <x-jet-label for="student_name" value="{{ __('Student Name') }}" class="text-sm font-medium" />
                        <x-jet-input id="student_name" type="text"
                            class="mt-1 block w-full text-sm rounded-lg border-gray-300 shadow-sm focus:border-indigo-400 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 py-1.5"
                            wire:model.defer="student_name" />
                        <x-jet-input-error for="student_name" class="mt-1 text-xs" />
                    </div>

                    <!-- Fathers Name -->
                    <div>
                        <x-jet-label for="fathers_name" value="{{ __('Fathers Name') }}" class="text-sm font-medium" />
                        <x-jet-input id="fathers_name" type="text"
                            class="mt-1 block w-full text-sm rounded-lg border-gray-300 shadow-sm focus:border-indigo-400 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 py-1.5"
                            wire:model.defer="fathers_name" />
                        <x-jet-input-error for="fathers_name" class="mt-1 text-xs" />
                    </div>

                    <!-- Mothers Name -->
                    <div>
                        <x-jet-label for="mothers_name" value="{{ __('Mothers Name') }}" class="text-sm font-medium" />
                        <x-jet-input id="mothers_name" type="text"
                            class="mt-1 block w-full text-sm rounded-lg border-gray-300 shadow-sm focus:border-indigo-400 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 py-1.5"
                            wire:model.defer="mothers_name" />
                        <x-jet-input-error for="mothers_name" class="mt-1 text-xs" />
                    </div>

                    <!-- Date of Birth -->
                    <div>
                        <x-jet-label for="date_of_birth" value="{{ __('Date of Birth') }}"
                            class="text-sm font-medium" />
                        <x-jet-input id="date_of_birth" type="date"
                            class="mt-1 block w-full text-sm rounded-lg border-gray-300 shadow-sm focus:border-indigo-400 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 py-1.5"
                            wire:model.defer="date_of_birth" />
                        <x-jet-input-error for="date_of_birth" class="mt-1 text-xs" />
                    </div>

                    <!-- Class -->
                    <div>
                        <x-jet-label for="class" value="{{ __('Class') }}" class="text-sm font-medium" />
                        <x-jet-input id="class" type="text"
                            class="mt-1 block w-full text-sm rounded-lg border-gray-300 shadow-sm focus:border-indigo-400 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 py-1.5"
                            wire:model.defer="class" />
                        <x-jet-input-error for="class" class="mt-1 text-xs" />
                    </div>

                    <!-- Section -->
                    <div>
                        <x-jet-label for="section" value="{{ __('Section') }}" class="text-sm font-medium" />
                        <x-jet-input id="section" type="text"
                            class="mt-1 block w-full text-sm rounded-lg border-gray-300 shadow-sm focus:border-indigo-400 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 py-1.5"
                            wire:model.defer="section" />
                        <x-jet-input-error for="section" class="mt-1 text-xs" />
                    </div>

                    <!-- Roll -->
                    <div>
                        <x-jet-label for="roll" value="{{ __('Roll') }}" class="text-sm font-medium" />
                        <x-jet-input id="roll" type="text"
                            class="mt-1 block w-full text-sm rounded-lg border-gray-300 shadow-sm focus:border-indigo-400 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 py-1.5"
                            wire:model.defer="roll" />
                        <x-jet-input-error for="roll" class="mt-1 text-xs" />
                    </div>

                    <!-- Session -->
                    <div>
                        <x-jet-label for="session" value="{{ __('Session') }}" class="text-sm font-medium" />
                        <x-jet-input id="session" type="text"
                            class="mt-1 block w-full text-sm rounded-lg border-gray-300 shadow-sm focus:border-indigo-400 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 py-1.5"
                            wire:model.defer="session" />
                        <x-jet-input-error for="session" class="mt-1 text-xs" />
                    </div>

                    <!-- Class Teacher Name -->
                    <div>
                        <x-jet-label for="class_teacher_name" value="{{ __('Class Teacher Name') }}"
                            class="text-sm font-medium" />
                        <x-jet-input id="class_teacher_name" type="text"
                            class="mt-1 block w-full text-sm rounded-lg border-gray-300 shadow-sm focus:border-indigo-400 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 py-1.5"
                            wire:model.defer="class_teacher_name" />
                        <x-jet-input-error for="class_teacher_name" class="mt-1 text-xs" />
                    </div>

                    <!-- Contact Number -->
                    <div>
                        <x-jet-label for="contact_number" value="{{ __('Contact Number') }}"
                            class="text-sm font-medium" />
                        <x-jet-input id="contact_number" type="text"
                            class="mt-1 block w-full text-sm rounded-lg border-gray-300 shadow-sm focus:border-indigo-400 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 py-1.5"
                            wire:model.defer="contact_number" />
                        <x-jet-input-error for="contact_number" class="mt-1 text-xs" />
                    </div>
                </div>
            </x-slot>

            <x-slot name="footer">
                <x-jet-secondary-button class="rounded-lg px-3 py-1.5 text-sm shadow-sm hover:bg-gray-100"
                    wire:click="$set('showAddModal', false)" wire:loading.attr="disabled">
                    Cancel
                </x-jet-secondary-button>

                <x-jet-button class="ml-2 rounded-lg px-3 py-1.5 text-sm shadow-md hover:shadow-lg transition"
                    wire:click="saveCertificate" wire:loading.attr="disabled">
                    Save Certificate
                </x-jet-button>
            </x-slot>
        </x-jet-dialog-modal>


        {{-- Table --}}
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                SN</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Student Name</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Class</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Roll</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Session</th>

                            <th scope="col" class="relative px-6 py-3">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($certificates as $certificate)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <button wire:click="deleteCertificate({{ $certificate->id }})"
                                    wire:confirm="Are you sure you want to delete this certificate?"
                                    class="text-red-600 hover:text-red-900 mr-4"><i
                                        class="fa-solid fa-trash-can"></i></button>

                                {{ $certificate->id }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $certificate->student_name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $certificate->class }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $certificate->roll }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $certificate->session }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $certificate->issue_date }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">




                                <a href="{{ route('admin.certificate.pdf', $certificate->id) }}" target="_blank"
                                    class="px-3 py-2 text-xs font-medium text-center inline-flex items-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                    <i class="fa-solid fa-file-pdf mr-2"></i> Download

                                </a>

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-gray-500">
                                No certificates found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4">
                {{ $certificates->links() }}
            </div>
        </div>
    </div>
</div>