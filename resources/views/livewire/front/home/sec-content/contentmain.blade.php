<div class="md:flex">

    {{-- Notice: Start --}}
    <div style="border: 1px solid #000080;" class="md:w-3/12 p-2 mt-4 md:mr-4 relative">
        <p class="text-pink-modify text-xs">Latest Notice</p>
            <div class="overflow-hidden max-h-28">
                <marquee class="text-xs" width="auto" height="auto" direction="up" behavior="scroll" scrollamount='2'  onmouseover='this.stop()' onmouseout='this.start()'>
                    <a class="cursor-pointer" target="_blank" href="{{ url('notice') }}">

                                      
                        @foreach ($notice as $value)
                        <div class="border-b-2 pb-1 mb-2">
                            

                            <p class="text-justify">
                                {{ $value->title }}
                            </p>
                            <p class="text-xs">{{ Carbon\Carbon::parse($value->updated_at)->format('Y-m-d') }}</p>
                        </div>
                        @endforeach
                    </a>
                    

                </marquee>
            </div>
        <p style="color:
        @stack('notice-active')" class="text-xs md:absolute cursor-pointer bottom-0 mb-1"><a target="_blank" href="{{ url('notice') }}">View more...</a></p>
    </div>

    {{-- Notice: End --}}

    {{-- Fast Facts: Start --}}
    <div style="border: 1px solid #000080;" class="md:w-3/12 flex justify-center mt-4 md:mr-4">
        <div id="jssor_2" style="position:relative;margin:0 auto;top:0px;left:0px;width:200px;height:128px;overflow:hidden;visibility:hidden;">


            <div data-u="slides" style="cursor:default;position:relative;top:0px;left:0px;width:200px;height:128px;overflow:hidden;">

                @foreach ($slider as $value)

                <div>
                    <img data-u="image" src="{{ asset('storage/'.$value->image) }}" />
                </div>

                @endforeach
            </div>
        </div>



    </div>
     {{-- Fast Facts: End --}}

     {{-- News: Start --}}
    <div style="border: 1px solid #000080;" class="md:w-3/12 p-2 mt-4 md:mr-2 relative">
        <p class="text-pink-modify text-xs">News</p>
        <div class="overflow-hidden max-h-28">
            @foreach ($news as $value)
            <p class="text-xs truncate"><i class="fa-solid fa-newspaper text-pink-modify"></i> {{ $value->title }} </p>
            @endforeach
        </div>
        <p class="text-xs md:absolute bottom-0 mb-1"><a target="_blank" href="{{ url('news') }}">View more...</a></p>
    </div>
    {{-- News: End --}}

    {{-- Map: Start --}}
    <div style="border: 1px solid #000080;" class="md:w-3/12 mt-4 md:ml-2">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d278.50220562445696!2d90.42212486667431!3d24.157985469970868!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x375677b844148d0f%3A0x12d55f57a3ede464!2sChild%20Care%20School!5e0!3m2!1sen!2sbd!4v1665490321115!5m2!1sen!2sbd" width="100%" height="100%" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    {{-- Map: End --}}

</div>
