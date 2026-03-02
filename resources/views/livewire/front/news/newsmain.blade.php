{{-- begin::Page Title --}}
@section('pagetitle', 'News of Child Care High School')
@section('description', 'News of Child Care High School')
@section('keywords', 'News, News of Child Care High School, CHILD CARE HIGH SCHOOL, Child Care High School in Gazipur,
Child Care High School in Bangladesh, Child Care High School in Dhaka, Child Care High School Gazipur, Bagher Bazar,
চাইল্ড কেয়ার উচ্চ বিদ্যালয়, চাইল্ড কেয়ার উচ্চ বিদ্যালয় গাজীপুর, চাইল্ড কেয়ার, নোটিস')
{{-- end::Page Title --}}

{{-- begin::Page Select Color --}}
@push('news-active', 'navy')
{{-- end::Page Select Color --}}

<div>
    {{-- begin::Header --}}
    <div style="height:72px;" class="bg-pink-smart relative">
        <span style="font-family: consolas;"
            class="absolute text-4xl leading-8 font-bold text-white bottom-0">News</span>
    </div>
    {{-- end::Header --}}


    <div>

        <!-- 
Install the "flowbite-typography" NPM package to apply styles and format the article content: 

URL: https://flowbite.com/docs/components/typography/ 
-->
    @foreach($data as $value)
        <main class="bg-white dark:bg-gray-900">
            <div class="flex justify-between my-4">
                <article
                    class="w-full format format-sm sm:format-base lg:format-lg format-blue dark:format-invert">
                    <header class="mb-1 lg:mb-6 not-format">

                        <h1
                            class="text-2xl font-bold leading-tight text-pink-modify">
                            {{ $value->title }}</h1>
                        <p class="text-mb font-semibold text-black">
                            <time>
                                {{ Carbon\Carbon::parse($value->updated_at)->format('Y-m-d h:i:s A') }}
                             
                            </time></p>

                    </header>
                    <div class="flex justify-center">

                        <img class="w-32" src="{{ asset('storage/'.$value->image) }}" alt="">
                        
                    </div>
                    

                    <p class="text-justify">
                        {{ $value->description }}
                    </p>
                                        
                    
                </article>
            </div>
            <hr class="border-t-2 border-gray-300">

        </main>
    @endforeach




    </div>


</div>
