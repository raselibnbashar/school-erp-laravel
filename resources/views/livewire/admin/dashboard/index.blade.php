<div class="w-full">



    <div class="overflow-x-auto relative mt-8">

        <div class="text-center">
            <a href="{{ route('admin.certificate.index') }}" class="w-full block text-center p-3 bg-green-600 text-white rounded-lg text-5xl banglaSolaiman hover:bg-green-700">
                সনদ প্রদান
            </a>
        </div>


        <div class="container mx-auto p-2">
            <div class="grid grid-cols-6 gap-4">




                <div
                    class="rounded-lg bg-white shadow-md relative h-auto border-2 border-transparent hover:border-black text-center p-2">
                    <div class="flex-col">
                        <div class="flex justify-center h-20">
                            <img width="40%" class="object-center" src="{{ asset('storage/dashboard/student.svg') }}"
                                alt="Photo 1">
                        </div>
                        <div>
                            <p class="text-6xl font-bold text-black">{{ $totalrecords }}</p>
                        </div>
                        <div>
                            <p class="font-semibold text-2xl text-black">Students</p>
                        </div>


                    </div>
                </div>


                <div
                    class="rounded-lg bg-white shadow-md relative h-auto border-2 border-transparent hover:border-black text-center p-2">
                    <div class="flex-col">
                        <div class="flex justify-center h-20">
                            <img width="40%" class="object-center" src="{{ asset('storage/dashboard/teacher.svg') }}"
                                alt="Photo 1">
                        </div>
                        <div>
                            <p class="text-6xl font-bold text-black">29</p>
                        </div>
                        <div>
                            <p class="font-semibold text-2xl text-black">Teachers</p>
                        </div>


                    </div>


                </div>

                <div
                    class="rounded-lg bg-white shadow-md relative h-auto border-2 border-transparent hover:border-black text-center p-2">
                    <div class="flex-col">
                        <div class="flex justify-center h-20">
                            <img width="40%" class="object-center" src="{{ asset('storage/dashboard/classroom.svg') }}"
                                alt="Photo 1">
                        </div>
                        <div>
                            <p class="text-6xl font-bold text-black">50+</p>
                        </div>
                        <div>
                            <p class="font-semibold text-2xl text-black">Class Room</p>
                        </div>


                    </div>
                </div>

                <div
                    class="rounded-lg bg-white shadow-md relative h-auto border-2 border-transparent hover:border-black text-center p-2">
                    <div class="flex-col">
                        <div class="flex justify-center h-20">
                            <img width="40%" class="object-center" src="{{ asset('storage/dashboard/class.svg') }}"
                                alt="Photo 1">
                        </div>
                        <div>
                            <p class="text-6xl font-bold text-black">13</p>
                        </div>
                        <div>
                            <p class="font-semibold text-2xl text-black">Total Class</p>
                        </div>


                    </div>
                </div>

                <div
                    class="rounded-lg bg-white shadow-md relative h-auto border-2 border-transparent hover:border-black text-center p-2">
                    <div class="flex-col">
                        <div class="flex justify-center h-20">
                            <img width="40%" class="object-center" src="{{ asset('storage/dashboard/staff.svg') }}"
                                alt="Photo 1">
                        </div>
                        <div>
                            <p class="text-6xl font-bold text-black">8</p>
                        </div>
                        <div>
                            <p class="font-semibold text-2xl text-black">Staff</p>
                        </div>


                    </div>
                </div>

                <div
                    class="rounded-lg bg-white shadow-md relative h-auto border-2 border-transparent hover:border-black text-center p-2">
                    <div class="flex-col">
                        <div class="flex justify-center h-20">
                            <img width="40%" class="object-center" src="{{ asset('storage/dashboard/parents.svg') }}"
                                alt="Photo 1">
                        </div>
                        <div>
                            <p class="text-6xl font-bold text-black">450+</p>
                        </div>
                        <div>
                            <p class="font-semibold text-2xl text-black">Parents</p>
                        </div>


                    </div>
                </div>







                <!-- ... Repeat for Cards 3 to 6 ... -->
            </div>


        </div>



    </div>


</div>