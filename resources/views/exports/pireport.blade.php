<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Download</title>
    <style>
        .truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

*{
    margin:0px;
}
        .main{
            height: 297mm;
            
        }
        
    </style>
</head>

<body>

    {{-- {{ dd($result->toArray()) }} --}}

    @if (!empty($result))

        @php
            $schoolinfo = App\Models\Schoolinfo::all();
        @endphp


        @foreach ($result as $value)
            <div class="main">
                <table width="100%">
                    <tr>
                        <td width="100%" style="text-align: center;">

                            <img width="10%" src="{{ public_path('storage/' . $schoolinfo[0]->schoollogo) }}"
                                alt="">

                        </td>
                    </tr>

                    <tr>
                        <td style="width: 100%; text-align:center;color: #000080; font-size:20px;font-weight:bold;">
                            {{ Str::upper($schoolinfo[0]->schoolname) }}

                        </td>
                    </tr>
                    <tr>
                        <td style="width: 100%; text-align:center;font-size:12px;font-weight:bold;">

                            {{ Str::title($schoolinfo[0]->schooladdress) }}

                        </td>
                    </tr>

                </table>
                
                <div style="margin-top:6px;">
                <table width="100%" style="border-collapse: collapse; border: 1px solid;">
                    <tr style="border: 1px solid;">
                        <td width="30%" style="text-align: left;border: 1px solid;">
                           Student Name
                        </td>
                        <td width="70%" style="text-align: left;border: 1px solid;">
                          : <b>{{ $value->studentname }}</b>
                        </td>
                    </tr>
                    <tr style="border: 1px solid;">
                        <td width="30%" style="text-align: left;border: 1px solid;">
                           Father's Name
                        </td>
                        <td width="70%" style="text-align: left;border: 1px solid;">
                          : <b>{{ $value->fathernameen }}</b>
                        </td>
                    </tr>
                    <tr style="border: 1px solid;">
                        <td width="30%" style="text-align: left;border: 1px solid;">
                           Mother's Name
                        </td>
                        <td width="70%" style="text-align: left;border: 1px solid;">
                           : <b>{{ $value->mothernameen }}</b>
                        </td>
                    </tr>
                    
                    <tr style="border: 1px solid;">
                            <td style="width:25%;border: 1px solid;">
                                Date of Birth
                            </td>

                            <td style="width:70%;border: 1px solid;">
                                : <b>{{ \Carbon\Carbon::parse($value->dob)->format('d F, Y') }}</b>
                            </td>
                        </tr>
                    
                </table>
                </div>
                
                
                

                <div style="margin-top:6px;">
                    <table width="100%" style="border-collapse: collapse; border: 1px solid;">
                        <tr style="border: 1px solid;">
                            <td style="border: 1px solid;">
                                Session/Year
                            </td>

                            <td style="border: 1px solid;">
                                : <b>{{ $value->session }}</b>
                            </td>

                            <td style="border: 1px solid;">
                                Student ID
                            </td>

                            <td style="border: 1px solid;">
                                : <b>{{ $value->sid }}</b>
                            </td>
                        </tr>
                        
                         <tr style="border: 1px solid;">
                            <td style="border: 1px solid;">
                                Class
                            </td>

                            <td style="border: 1px solid;">
                                : <b>{{ $value->class }}</b>
                            </td>

                            <td style="border: 1px solid;">
                                Class Roll
                            </td>

                            <td style="border: 1px solid;">
                                : <b>{{ $value->roll }}</b>
                            </td>
                        </tr>

                        <tr style="border: 1px solid;">
                            <td style="border: 1px solid;">
                                Group
                            </td>

                            <td style="border: 1px solid;">
                                : <b>{{ $value->group }}</b>
                            </td>

                            <td style="border: 1px solid;">
                                Section
                            </td>

                            <td style="border: 1px solid;">
                                : <b>{{ $value->section }}</b>
                            </td>
                        </tr>

                       
                    </table>
                </div>
                
                @if($value->class == 'Six' && $subject == 'Bangla')
               
                <div style="margin-top:6px;">
                    <table width="100%" style="border-collapse: collapse; border: 1px solid;font-size:16px;">
                    <tr style="border: 1px solid #000;">
                        <td width="25%" style="text-align: left;border: 1px solid #000;">
                           Subject Name
                        </td>
                        <td width="25%" style="text-align: left;border: 1px solid #000;">
                          : <b>{{ $subject }}</b>
                        </td>
                        <td width="75%" style="text-align: center;border: 1px solid #000;">
                          {{ $term }} {{ $value->session }}
                        </td>
                        
                    </tr>
                    
                    
                </table>
                </div>
                
                <div style="margin-top: 6px;">
                    <table width="100%" style="border-collapse: collapse; border: 1px solid;font-size:18px;">
                    <tr style="border: 1px solid #000;">
                        <td style="text-align: center;border: 1px solid #000;">
                           পারদর্শিতার সূচক
                        </td>
                        
                        <td colspan="3" style="text-align: center;border: 1px solid #000;">
                          শিক্ষার্থীর পারদর্শিতার মাত্রা
                        </td>
                    
                    </tr>
                    
                    <tr style="border: 1px solid #000;">
                        <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                           ৬.৩.১ লেখায় শব্দের শ্রেণি বিবেচনায় নিতে পারছে
                        </td>
                        
                        <td style="text-align: center;border: 1px solid #000;">
                            <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
                        </td>
                        <td style="text-align: center;border: 1px solid #000;">
                           <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
                        </td>
                        
                        <td style="text-align: center;border: 1px solid #000;">
                            <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
                          </td>
                    
                    </tr>
                    
                    <tr style="border: 1px solid #000;">
                        
                        <td style="text-align: center;border: 1px solid #000;">
                           
                          <p style="text-align: center;">সংক্ষিপ্ত লেখা থেকে বিভিন্ন শ্রেণির শব্দ শনাক্ত করতে পারছে</p>
                        </td>
                        <td style="text-align: center;border: 1px solid #000;">
                         
                           <p style="text-align: center;">
                               দীর্ঘ লেখা থেকে বিভিন্ন শ্রেণির শব্দ শনাক্ত করতে পারছে
                           </p>
                        </td>
                        
                        <td style="text-align: center;border: 1px solid #000;">
                          
                           <p style="text-align: center;">
                               বাক্য তৈরির সময়ে শব্দের অর্থবৈচিত্র্য বিবেচনায় নিতে পারছে                           </p>
                        </td>
                    
                    </tr>
                    
                    <tr style="border: 1px solid #000;">
                        <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                           ৬.৩.২ লেখায় শব্দের অর্থবৈচিত্র্য বিবেচনায় নিতে পারছে
                        </td>
                        
                        <td style="text-align: center;border: 1px solid #000;">
                            <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
                        </td>
                        <td style="text-align: center;border: 1px solid #000;">
                           <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
                        </td>
                        
                        <td style="text-align: center;border: 1px solid #000;">
                            <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
                          </td>
                    
                    </tr>
                    
                    <tr style="border: 1px solid #000;">
                         <td style="text-align: center;border: 1px solid #000;">
                         
                          <p style="text-align: center;">
                            নির্দিষ্ট শব্দের বৈচিত্যময় ব্যবহার শনাক্ত করতে পারছে
                          </p>
                        </td>
                        <td style="text-align: center;border: 1px solid #000;">
                           
                           <p style="text-align: center;">
                               অর্থবৈচিত্র্য অনুযায়ী শব্দ পরিবর্তন করতে পারছে
                           </p>
                        </td>
                        
                        <td style="text-align: center;border: 1px solid #000;">
                          
                           <p style="text-align: center;">
                               বাক্য তৈরির সময়ে শব্দের অর্থবৈচিত্র্য বিবেচনায় নিতে পারছে                         
                            </p>
                        </td>
                    
                    </tr>
                    
                    <tr style="border: 1px solid #000;">
                        <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                          ৬.৩.৩ বিভিন্ন শ্রেণির বাক্য শনাক্ত করতে পারছে এবং বাক্যে যতিচিহ্ন ব্যবহার করতে পারছে
                        </td>
                        
                        <td style="text-align: center;border: 1px solid #000;">
                            <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
                        </td>
                        <td style="text-align: center;border: 1px solid #000;">
                           <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
                        </td>
                        
                        <td style="text-align: center;border: 1px solid #000;">
                            <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
                          </td>
                    
                    </tr>
                    
                    <tr style="border: 1px solid #000;">
                         <td style="text-align: center;border: 1px solid #000;">
                         
                          <p style="text-align: center;">
                            লেখা থেকে বিভিন্ন শ্রেণির বাক্য শনাক্ত করতে পারছে
                          </p>
                        </td>
                        <td style="text-align: center;border: 1px solid #000;">
                           
                           <p style="text-align: center;">
                             লেখা থেকে বিভিন্ন শ্রেণির বাক্য শনাক্তের পাশাপাশি যতিচিহ্ন ব্যবহারের কারণ উল্লেখ করতে পারছে
                           </p>
                        </td>
                        
                        <td style="text-align: center;border: 1px solid #000;">
                          
                           <p style="text-align: center;">
                             বিভিন্ন শ্রেণির বাক্য ও যতিচিহ্ন ব্যবহার করে অনুচ্ছেদ লিখতে পারছে
                           </p>
                        </td>
                    
                    </tr>
                    
                    <tr style="border: 1px solid #000;">
                        <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                          ৬.৪.১ বিভিন্ন ধরনের লেখা বিশ্লেষণ ও তৈরি করতে পারছে
                        </td>
                        
                        <td style="text-align: center;border: 1px solid #000;">
                            <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
                        </td>
                        <td style="text-align: center;border: 1px solid #000;">
                           <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
                        </td>
                        
                        <td style="text-align: center;border: 1px solid #000;">
                            <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
                          </td>
                    
                    </tr>
        
                    <tr style="border: 1px solid #000;">
             <td style="text-align: center;border: 1px solid #000;">
             
              <p style="text-align: center;">
                লেখা থেকে বিভিন্ন ধরনের তথ্য শনাক্ত করতে পারছে
              </p>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               
               <p style="text-align: center;">
                 লেখা থেকে শনাক্তকৃত বিভিন্ন তথ্য বিশ্লেষণ করে নিজের ভাষায় উপস্থাপন ও মতামত প্রকাশ করতে পারছে
               </p>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
              
               <p style="text-align: center;">
                নিজের মতো করে বিভিন্ন ধরনের লেখা প্রস্তুত করতে পারছে
               </p>
            </td>
        
          </tr>
          
                     <tr style="border: 1px solid #000;">
            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
               ৬.৫.৩ নিজের কল্পনা ও অভিজ্ঞতাকে সাহিত্যের ভিন্ন ভিন্ন রুপে প্রকাশ করতে পারছে।
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
              </td>
        
        </tr>
        
                    <tr style="border: 1px solid #000;">
             <td style="text-align: center;border: 1px solid #000;">
             
              <p style="text-align: center;">
               নিজের কল্পনা ও অভিজ্ঞতাকে ভাষায় প্রকাশ করতে পারছে।
              </p>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               
               <p style="text-align: center;">
                নিজের কল্পনা ও অভিজ্ঞতাকে বিবরণমূলক রচনায় প্রকাশ করতে পারছে।
               </p>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
              
               <p style="text-align: center;">
                বিবরণমূলক রচনার বৈশিষ্ট্য মেনে যথাযথভাবে রচনা তৈরি করতে পারছে।
               </p>
            </td>
        
        </tr>
                    
                </table>
                </div>
               
                @elseif($value->class == 'Six' && $subject == 'English')
                 
                 <div style="margin-top:6px;">
                        <table width="100%" style="border-collapse: collapse; border: 1px solid;font-size:16px;">
                            <tr style="border: 1px solid #000;">
                                <td width="25%" style="text-align: left;border: 1px solid #000;">
                                   Subject Name
                                </td>
                                <td width="25%" style="text-align: left;border: 1px solid #000;">
                                  : <b>{{ $subject }}</b>
                                </td>
                                <td width="75%" style="text-align: center;border: 1px solid #000;">
                                  {{ $term }} {{ $value->session }}
                                </td>
                                
                            </tr>
                            
                            
                        </table>
                    </div>
                
                 <div style="margin-top: 6px;">
                    <table width="100%" style="border-collapse: collapse; border: 1px solid;font-size:15px;">
                         
                         <tr style="border: 1px solid #000;">
                            <td style="text-align: center;border: 1px solid #000;">
                               Perfomance Indicator (PI)
                            </td>
                            
                            <td colspan="3" style="text-align: center;border: 1px solid #000;">
                                Perfomance Level of a Learner
                            </td>
                    
                        </tr>
                         
                         <tr style="border: 1px solid #000;">
                            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                                6.1.1
                                Students
                                interact using
                                words and
                                appropriate
                                expressions
                                according to
                                the specific
                                situation
                            </td>
                            
                            <td style="text-align: center;border: 1px solid #000;">
                                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
                            </td>
                            <td style="text-align: center;border: 1px solid #000;">
                               <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
                            </td>
                            
                            <td style="text-align: center;border: 1px solid #000;">
                                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
                              </td>
                        
                        </tr>
                        
                        <tr style="border: 1px solid #000;">
                             <td style="text-align: center;border: 1px solid #000;">
                             
                              <p style="text-align: center;">
                                Students interact with
                                different age groups with
                                a restricted range of
                                words and expressions
                                and with low accuracy
                                and fluency.
                              </p>
                            </td>
                            <td style="text-align: center;border: 1px solid #000;">
                               
                               <p style="text-align: center;">
                                Students interact with
                                different age groups
                                using relevant words
                                and expressions
                                according to the
                                contexts with moderate
                                accuracy and fluency.
                               </p>
                            </td>
                            
                            <td style="text-align: center;border: 1px solid #000;">
                              
                               <p style="text-align: center;">
                                Students interact with
                                different age groups
                                using appropriate
                                words and expressions
                                according to the
                                contexts accurately
                                and fluently.
                               </p>
                            </td>
                        
                        </tr>
                        
                        <tr style="border: 1px solid #000;">
            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                6.2.2 Students
                use different
                linguistic
                features
                according to the
                context in
                producing texts
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
              </td>
        
        </tr>
        
                        <tr style="border: 1px solid #000;">
             <td style="text-align: center;border: 1px solid #000;">
             
              <p style="text-align: center;">
                Students, guided
by the teacher
and/or peers, use
different linguistic
features according
to the contexts in
producing texts
              </p>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               
               <p style="text-align: center;">
                Students, with limited
guidance, use different
linguistic features according
to the contexts in producing
texts
               </p>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
              
               <p style="text-align: center;">
                Students, without
                any guidance, use
                different linguistic
                features according to
                the contexts in
                producing texts.
               </p>
            </td>
        
        </tr>
        
                         <tr style="border: 1px solid #000;">
            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                6.4.1 Students
                analyse the
                features of the
                literary text
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
              </td>
        
        </tr>
        
                        <tr style="border: 1px solid #000;">
             <td style="text-align: center;border: 1px solid #000;">
             
              <p style="text-align: center;">
                Students analyse a
                few of the features of
                any literary text that
                demonstrate very little
                understanding.
              </p>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               
               <p style="text-align: center;">
                Students
                analysesome of the
                features of any
                literary text that
                demonstrate partial
                understanding.
               </p>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
              
               <p style="text-align: center;">
                Students
                analysealmost all of
                the features of any
                literary text that
                demonstrate complete
                understanding.
               </p>
            </td>
        
        </tr>
        
                        <tr style="border: 1px solid #000;">
            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                6.5.1 Students
                use different
                linguistic
                features
                according to the
                context in
                producing texts
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
              </td>
        
        </tr>
        
                         <tr style="border: 1px solid #000;">
             <td style="text-align: center;border: 1px solid #000;">
             
              <p style="text-align: center;">
                Students, guided
                by the teacher
                and/or peers, use
                different linguistic
                features according
                to the contexts in
                producing texts.
              </p>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               
               <p style="text-align: center;">
                Students, with
                limited guidance,
                use different
                linguistic features
                according to the
                contexts in
                producing texts.
               </p>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
              
               <p style="text-align: center;">
                Students, without
                any guidance, use
                different linguistic
                features according to
                the contexts in
                producing texts.
               </p>
            </td>
        
        </tr>
                    
                    </table>
                </div> 
                
                 @elseif($value->class == 'Six' && $subject == 'Mathematics')
                    
                     <div style="margin-top:6px;">
                        <table width="100%" style="border-collapse: collapse; border: 1px solid;font-size:16px;">
                            <tr style="border: 1px solid #000;">
                                <td width="25%" style="text-align: left;border: 1px solid #000;">
                                   Subject Name
                                </td>
                                <td width="25%" style="text-align: left;border: 1px solid #000;">
                                  : <b>{{ $subject }}</b>
                                </td>
                                <td width="75%" style="text-align: center;border: 1px solid #000;">
                                  {{ $term }} {{ $value->session }}
                                </td>
                                
                            </tr>
                            
                            
                        </table>
                    </div>
                    
                     <div style="margin-top: 6px;">
                        <table width="100%" style="border-collapse: collapse; border: 1px solid;font-size:15px;">
                            
                             <tr style="border: 1px solid #000;">
                                <td style="text-align: center;border: 1px solid #000;">
                                   পারদর্শিতার সূচক
                                </td>
                                
                                <td colspan="3" style="text-align: center;border: 1px solid #000;">
                                  শিক্ষার্থীর পারদর্শিতার মাত্রা
                                </td>
                            
                             </tr>
                    
                             <tr style="border: 1px solid #000;">
            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
               ৬.৩.১ ক্ষেত্র অনুযায়ী উপযুক্ত পদ্ধতি ব্যবহার করে পরিমাপের ফলাফল নির্ণয় করতে পেরেছে।
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
              </td>
        
        </tr>
        
                             <tr style="border: 1px solid #000;">
             <td style="text-align: center;border: 1px solid #000;">
             
              <p style="text-align: center;">
                যে কোনো একটি পরিমাপ পদ্ধতি প্রয়োগ করে ফলাফল নির্ণয় করতে পেরেছে।
              </p>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               
               <p style="text-align: center;">
               একাধিক পরিমাপ পদ্ধতি ব্যাবহার করে ফলাফল নির্ণয় করতে পেরেছে।
               </p>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
              
               <p style="text-align: center;">
                বাস্তব সমস্যা সমাধানের ক্ষেত্রে যথাযথ পরিমাপ প্রক্রিয়া প্রয়োগ করে ফলাফল নির্ণণ করতে পেরেছে।
               </p>
            </td>
        
        </tr>
        
                             <tr style="border: 1px solid #000;">
            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
               ৬.৩.২ কাছাকাছি ও গ্রহণযোগ্য ফলাফল সুনিশ্চিত করার জন্য বিভিন্ন কৌশল বা প্রক্রিয়া ব্যবহার করতে পেরেছে।
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
              </td>
        
        </tr>
        
                             <tr style="border: 1px solid #000;">
             <td style="text-align: center;border: 1px solid #000;">
             
              <p style="text-align: center;">
                প্রাপ্ত ফলাফল সুনিশ্চিত করার জন্য কোনো কৌশল গ্রহণ করেনি।
              </p>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               
               <p style="text-align: center;">
               প্রাপ্ত ফলাফল যে সুনিশ্চিত নয় তা চিহ্নিত করে ফলাফল পুনঃনিরীক্ষণ করার পরিকল্পনা গ্রহণ করতে পেরেছে।
               </p>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
              
               <p style="text-align: center;">
                ফলাফল পুনঃনিরীক্ষণ করার মাধ্যমে প্রকৃত ও আপাত ফলাফলের পার্থক্য যুক্তি সহকারে উপস্থাপন করতে পেরেছে।
               </p>
            </td>
        
        </tr>
        
                             <tr style="border: 1px solid #000;">
            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
               ৬.৪.১ দ্বিমাত্রিক ও ত্রিমাত্রিক নিয়মিত জ্যামিতিক আকৃতিসমূহ যৌক্তিকভাবে পরিমাপ করতে পেরেছে।
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
              </td>
        
        </tr>
        
                             <tr style="border: 1px solid #000;">
             <td style="text-align: center;border: 1px solid #000;">
             
              <p style="text-align: center;">
               যে কোনো একটি পরিমাপ পদ্ধতি প্রয়োগ করে দ্বিমাত্রিক বস্তুসমূহের ক্ষেত্রফল ও আয়তন নির্ণয় করছে।
              </p>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               
               <p style="text-align: center;">
               যে কোনো একটি পরিমাপ পদ্ধতি প্রয়োগ করে দ্বিমাত্রিক বস্তুসমূহের ক্ষেত্রফল ও ত্রিমাত্রিক বস্তুসমূহের আয়তন সঠিকভাবে নির্ণয় করছে।
               </p>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
              
               <p style="text-align: center;">
                বাস্তব সমস্যা সমাধানের ক্ষেত্রে দ্বিমাত্রিক ও ত্রিমাত্রিক বস্তুর ক্ষেত্রফল ও আয়তনের ধারণা প্রয়োগ করে যৌক্তিকভাবে উপস্থাপন করছে।
               </p>
            </td>
        
        </tr>
        
                             <tr style="border: 1px solid #000;">
            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
               ৬.৭.১ গাণিতিক অনুসন্ধানের জন্য প্রাপ্ত তথ্য বিশ্লেষণ করে ফলাফল নির্ণয় ও সিদ্ধান্ত গ্রহণ করছে।
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
              </td>
        
        </tr>
        
                             <tr style="border: 1px solid #000;">
             <td style="text-align: center;border: 1px solid #000;">
             
              <p style="text-align: center;">
              প্রাপ্ত তথ্য বিশ্লেষণ করতে পেরেছে। কিন্তু সঠিক ফলাফল নির্ণয় করেনি।
              </p>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               
               <p style="text-align: center;">
              প্রাপ্ত তথ্য বিশ্লেষণ করে সঠিক ফলাফল নির্ণয় করছে।
               </p>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
              
               <p style="text-align: center;">
                প্রাপ্ত ফলাফলের উপর ভিত্তি করে যৌক্তিক সিদ্ধান্ত গ্রহণ করছে।
               </p>
            </td>
        
        </tr>
        
                            <tr style="border: 1px solid #000;">
            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
               ৬.৭.২ প্রাপ্ত ফলাফলের একাধিক ব্যাখ্যা থাকার সম্ভাবনা অনুধাবন করে যুক্তি প্রদান করছে।
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
              </td>
        
        </tr>
        
                            <tr style="border: 1px solid #000;">
             <td style="text-align: center;border: 1px solid #000;">
             
              <p style="text-align: center;">
              প্রাপ্ত ফলাফলের একাধিক ব্যাখ্যা থাকার সম্ভাবনা যাচাই করার পরিকল্পনা করছে।
              </p>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               
               <p style="text-align: center;">
               প্রাপ্ত ফলাফলের একাধিক ব্যাখ্যা থাকার সম্ভাবনা যাচাই করার জন্য এক/একাধিক পদ্ধাতি অনুসরণ করছে।
               </p>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
              
               <p style="text-align: center;">
                প্রাপ্ত ফলাফলের একাধিক ব্যাখ্যা থাকার সম্ভাবনা যাচাই করার মাধ্যমে যৌক্তিক সিদ্ধান্ত গ্রহণ করছে।
               </p>
            </td>
        
        </tr>
        
                            <tr style="border: 1px solid #000;">
            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
               ৬.৮.১ বাস্তব সমস্যা/ঘটনা পর্যবেক্ষণ ও বিশ্লেষণ করে গাণিতিক সূত্র/নীতি তৈরী করতে পেরেছে।
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
              </td>
        
        </tr>
        
                            <tr style="border: 1px solid #000;">
             <td style="text-align: center;border: 1px solid #000;">
             
              <p style="text-align: center;">
               বাস্তব/বিমূর্ত সমস্যা/ঘটনা পর্যবেক্ষণ ও বিশ্লেষণ করে নির্দষ্ট গাণিতিক সূত্র/নীতির প্যাটার্ন খুজেঁ বের করতে পেরেছে।
              </p>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               
               <p style="text-align: center;">
                প্যাটার্ন এর অনুপুঙ্খ বিশ্লেষণের মাধ্যমে গাণিতিক সূত্র/নীতির বৈশিষ্ট্য নির্ধারণ/উদঘাটন করতে পেরেছে।
               </p>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
              
               <p style="text-align: center;">
                বিশ্লেষণের মাধ্যমে প্রাপ্ত প্যাটার্নের উপর ভিত্তি করে গাণিতিক সূত্র/নীতি তৈরি করে বস্তুনিষ্ঠভাবে প্রকাশ করতে পেরেছে।
               </p>
            </td>
        
        </tr>
                       
                        </table>
                     </div> 
                     
                 @elseif($value->class == 'Six' && $subject == 'Science')
                 
                     <div style="margin-top:6px;">
                        <table width="100%" style="border-collapse: collapse; border: 1px solid;font-size:16px;">
                            <tr style="border: 1px solid #000;">
                                <td width="25%" style="text-align: left;border: 1px solid #000;">
                                   Subject Name
                                </td>
                                <td width="25%" style="text-align: left;border: 1px solid #000;">
                                  : <b>{{ $subject }}</b>
                                </td>
                                <td width="75%" style="text-align: center;border: 1px solid #000;">
                                  {{ $term }} {{ $value->session }}
                                </td>
                                
                            </tr>
                            
                            
                        </table>
                    </div>
                    
                     <div style="margin-top: 6px;">
                        <table width="100%" style="border-collapse: collapse; border: 1px solid;font-size:18px;">
                            
                             <tr style="border: 1px solid #000;">
                                <td style="text-align: center;border: 1px solid #000;">
                                   পারদর্শিতার সূচক
                                </td>
                                
                                <td colspan="3" style="text-align: center;border: 1px solid #000;">
                                  শিক্ষার্থীর পারদর্শিতার মাত্রা
                                </td>
                            
                             </tr>
                    
                             <tr style="border: 1px solid #000;">
            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
               ৬.৮.১ বাহ্যিক বৈশিষ্ট্যের ভিত্তিতে একই জাতীয় জীবসমূহ তালিকাভুক্ত করছে।
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
              </td>
        
        </tr>
        
                             <tr style="border: 1px solid #000;">
             <td style="text-align: center;border: 1px solid #000;">
             
              <p style="text-align: center;">
              বাহ্যিক বৈশিষ্ট্যের ভিত্তিতে কিছু জীবের তালিকা তৈরি করছে।
              </p>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               
               <p style="text-align: center;">
               বাহ্যিক বৈশিষ্ট্যর ভিত্তিতে একই জাতীয় জীবসমূহ তালিকাভুক্ত করছে।
               </p>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
              
               <p style="text-align: center;">
                বাহ্যিক বৈশিষ্ট্যের ভিত্তিতে একই জাতীয় জীবসমূহ তালিকাভুক্ত করছে এবং সপক্ষে যুক্তি উল্লেখ করছে।
               </p>
            </td>
        
        </tr>
        
                             <tr style="border: 1px solid #000;">
            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
               ৬.৮.২ একই জাতীয় জীবসমূহের মধ্যে গাঠনিক বৈশিষ্ট্য ও আচরণের ভিন্নতা চিহ্নিত করছে।
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
              </td>
        
        </tr>
        
                             <tr style="border: 1px solid #000;">
             <td style="text-align: center;border: 1px solid #000;">
             
              <p style="text-align: center;">
              একই জাতীয় জীবসমূহের মধ্যে গাঠনিক বৈশিষ্ট্য ও আচরণের তালিকা তৈরি করছে।
              </p>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               
               <p style="text-align: center;">
               একই জাতীয় জীবসমূহের মধ্যে গাঠনিক বৈশিষ্ট্য ও আচরণের ভিন্নতা উল্লেখ করে তালিকা তৈরি করছে।
               </p>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
              
               <p style="text-align: center;">
                একই জাতীয় জীবসমূহের মধ্যে গাঠনিক বৈশিষ্ট্য ও আচরণের ভিন্নতা উল্লেখ করে তালিকা তৈরি করছে ও সপক্ষে যুক্তি প্রদান করছে।
               </p>
            </td>
        
        </tr>
        
                             <tr style="border: 1px solid #000;">
            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
               ৬.৯.১ প্রাকৃতিক ভারসাম্য নষ্ট হবার ঝুঁকি খুজেঁ বের করছে।
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
              </td>
        
        </tr>
        
                             <tr style="border: 1px solid #000;">
             <td style="text-align: center;border: 1px solid #000;">
             
              <p style="text-align: center;">
              প্রাকৃতিক ভারসাম্য নষ্ট হবার সম্ভাব্য ঝুঁকিসমূহ কী কী তা নিয়ে ব্যক্তিগত মত দিচ্ছে।
              </p>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               
               <p style="text-align: center;">
               প্রাকৃতিক ভারসাম্য নষ্ট হবার কয়েকটি সম্ভাব্য ঝুঁকি যৌক্তিকভাবে চিহ্নিত করছে।
               </p>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
              
               <p style="text-align: center;">
                যথাযথ যুক্তি ও তথ্যপ্রমাণের ভিত্তিতে প্রাকৃতিক ভারসাম্য নষ্ট হবার ঝুঁকিসমূহ চিহ্নিত করছে।
               </p>
            </td>
        
        </tr>
        
                             <tr style="border: 1px solid #000;">
            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
               ৬.৯.২ প্রাকৃতিক ভারসাম্য নষ্ট হবার ঝুঁকিসমূহ মোকাবেলায় বিভিন্ন পদক্ষেপ নিচ্ছে।
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
              </td>
        
        </tr>
        
                             <tr style="border: 1px solid #000;">
             <td style="text-align: center;border: 1px solid #000;">
             
              <p style="text-align: center;">
              ঝুঁকিসমূহ মোকাবেলার উদ্দেশ্যে বিভিন্ন কার্যক্রমে অংশগ্রহণ করছে।
              </p>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               
               <p style="text-align: center;">
               ঝুঁকিসমূহ মোকাবেলার উপায় খুঁজে বের করে সে অনুযায়ী বিভিন্ন কার্যক্রমে সক্রিয়ভাবে অংশগ্রহণ করছে।
               </p>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
              
               <p style="text-align: center;">
                ঝুঁকিসমূহ মোকাবেলার অর্থবহ ও কার্যকর উপায় খুঁজে বের করে সে অনুযায়ী সক্রিয় পদক্ষেপ নিচ্ছে।
               </p>
            </td>
        
        </tr>
                       
                             <tr style="border: 1px solid #000;">
            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
               ৬.১০.১ বৈজ্ঞানিক দৃষ্টিভঙ্গি দিয়ে বিভিন্ন প্রযুক্তি ব্যবহারের ফলাফল বিশ্লেষণ করে এদের ইতিবাচক প্রয়োগ সম্পর্কে সিদ্ধান্ত গ্রহণ করছে।
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
              </td>
        
        </tr>
        
                             <tr style="border: 1px solid #000;">
             <td style="text-align: center;border: 1px solid #000;">
             
              <p style="text-align: center;">
               বিভিন্ন প্রযুক্তি ব্যবহারের ফলাফল সম্পর্কে মতামত দিচ্ছে।
              </p>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               
               <p style="text-align: center;">
                বিভিন্ন প্রযুক্তি ব্যবহারের ফলাফল বিশ্লেষণ করে এদের ইতিবাচক ও নেতিবাচক প্রয়োগ চিহ্নিত করছে।
               </p>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
              
               <p style="text-align: center;">
                বৈজ্ঞানিক অনন্ধানের সাহায্যে বিভিন্ন প্রযুক্তি ব্যবহারের ফলাফল বিশ্লেষণ করে এদরে ইতিবাচক ও নেতিবাচক প্রয়োগ বিষয়ে যৌক্তিক সিদ্ধান্ত নিচ্ছে।
               </p>
            </td>
        
        </tr>
        
                             <tr style="border: 1px solid #000;">
            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
               ৬.১০.২ বাস্তব ক্ষেত্রে প্রযুক্তির ইতবাচক প্রয়োগের চর্চা করছে।
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z"/></svg>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.--><path d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z"/></svg>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23"><path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z"/></svg>
              </td>
        
        </tr>
        
                             <tr style="border: 1px solid #000;">
             <td style="text-align: center;border: 1px solid #000;">
             
              <p style="text-align: center;">
               নিজ ধারণা অনুযায়ী বাস্তব ক্ষেত্রে প্রযুক্তির ইতিবাচক প্রয়োগের চর্চা করছে।
              </p>
            </td>
            <td style="text-align: center;border: 1px solid #000;">
               
               <p style="text-align: center;">
                বাস্তব ক্ষেত্রে প্রযুক্তির ইতিবাচক প্রয়োগের চর্চা করছে ও নেতিবাচক প্রয়োগ থেকে বিরত থাকছে।
               </p>
            </td>
            
            <td style="text-align: center;border: 1px solid #000;">
              
               <p style="text-align: center;">
                বাস্তব ক্ষেত্রে বিজ্ঞান ও প্রযুক্তির ইতিবাচক প্রয়োগের চর্চা করছে, নেতিবাচক প্রয়োগ থেকে বিরত থাকছে এবং নিজর অবস্থান যুক্তি দিয়ে ব্যাখ্যা করছে।
               </p>
            </td>
        
        </tr>
                       
                        </table>
                     </div> 
                     
                 @elseif($value->class == 'Seven' && $subject == 'Bangla')
               
                <div style="margin-top:6px;">
                    <table width="100%" style="border-collapse: collapse; border: 1px solid;font-size:16px;">
                    <tr style="border: 1px solid #000;">
                        <td width="25%" style="text-align: left;border: 1px solid #000;">
                           Subject Name
                        </td>
                        <td width="25%" style="text-align: left;border: 1px solid #000;">
                          : <b>{{ $subject }}</b>
                        </td>
                        <td width="75%" style="text-align: center;border: 1px solid #000;">
                          {{ $term }} {{ $value->session }}
                        </td>
                        
                    </tr>
                    
                    
                </table>
                </div>
                
                <div style="margin-top: 6px;">
                    <table width="100%" style="border-collapse: collapse; border: 1px solid;font-size:18px;">
                    <tr style="border: 1px solid #000;">
                        <td style="text-align: center;border: 1px solid #000;">
                           পারদর্শিতার সূচক
                        </td>
                        
                        <td colspan="3" style="text-align: center;border: 1px solid #000;">
                          শিক্ষার্থীর পারদর্শিতার মাত্রা
                        </td>
                    
                    </tr>
                    
                    <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    ৭.৩.১ লেখায় গঠন অনুসারে তিন শ্রেণির শব্দের ব্যবহার করতে পারছে।
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                    <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                         লেখা থেকে ৮ শ্রেণির শব্দ শনাক্ত করতে পারছে।
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        বিভিন্ন শব্দের কোনটি সমাস, প্রত্যয়, উপসর্গ সাধিত শব্দ তা লেখ শনাক্ত করতে পারছে।
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        নিজে থেকে প্রস্তুতকৃত অনুচ্ছেদ থেকে কোনটি সময়, প্রত্যয়, উপসর্গ সাধিত শব্দ তা লেখা শনাক্ত করতে পারছে।
                    </p>
                </td>
    
            </tr>
            
                    <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    ৭.৩.২ অর্থবৈচিত্র্যের ভিন্নতা অনুযায়ী শব্দের ভিন্ন ভিন্ন ব্যবহার করতে পারছে।
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                    <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                         বাক্যে একই শব্দের মুখ্য অর্থ ও গৌণ অর্থ প্রয়োগ করতে পারছে।
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                       শব্দের প্রতিশব্দ ও বিপরীত শব্দ শনাক্ত করতে পারছে।
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        বাক্য ও অনুচ্ছেদের বিভিন্ন শব্দকে প্রতিশব্দে ও বিপরীত শব্দে পরিবর্তন করতে পারছে।
                    </p>
                </td>
    
            </tr>
            
                    <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    ৭.৩.৩ বিভিন্ন শ্রেণির বাক্য শনাক্ত করতে পারছে এবং বাক্যে যতিচিহ্ন ব্যবহার করতে পারছে।
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                    <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                         কোথায় কোন যতিচিহ্ন বসে তা শনাক্ত করতে পারছে।
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                       গঠন অনুসারে বাক্যের ধরণ ব্যাখ্যা করতে পারছে।
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        লেখা, ছবি, ছক ও সারণির বিষয়বস্তু বিশ্লেষণ করে নিজের মতামত উপস্থাপন করতে পারছে।
                    </p>
                </td>
    
            </tr>
            
                    <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    ৭.৫.১ সাহিত্যের বিষয় ও বক্তব্য বুঝে জীবনের সাথে সম্পর্কিত করতে পারছে।
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                    <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                         সাহিত্যের বিভিন্ন রুপের বৈশিষ্ট্যের মধ্যে তুলনা করতে পারছে।
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                       ভিন্ন ভিন্ন ধরণের সাহিত্যের বিষয়বস্তু নিজের ভাষায় উপস্থাপন করতে পারছে।
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        সাহিত্যের বিষয়বস্তু ও উপাদানের সাথে নিজের যে কোনো অভিজ্ঞাতার সম্পর্ক করতে পারছে।
                    </p>
                </td>
    
            </tr>
            
                    <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    ৭.৫.২ নিজের কল্পনা ও অভিজ্ঞতাকে সাহিত্যের ভিন্ন ভিন্ন রুপে প্রকাশ করতে পারছে ও বিশ্লেষণ করতে পারছে।
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                    <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        নিজের কল্পনা ও অভিজ্ঞাতাকে সাহিত্যের নির্দিষ্ট রুপে প্রকাশ করতে পারছে।
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                       নিজের প্রস্তুতকৃত সাহিত্যকর্মকে এর রুপ অনুযায়ী বৈশিষ্ট্যের ভিত্তিতে বিশ্লেষণ করে পরিমার্জন করতে পারছে।
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        অন্যের প্রস্তুতকৃত সাহিত্যকর্মকে এর রুপ অনুযায়ী বৈশিষ্ট্যের ভিত্তিতে বিশ্লেষণ করে পরিমার্জনের ক্ষেত্র উপস্থাপন করতে পারছে।
                    </p>
                </td>
    
            </tr>
            
                    <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    ৭.৬.১ ইতিবাচকভাবে নিজের মত প্রকাশ করছে ও অণ্যের মতামত গ্রহণ করতে পারছে।
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                    <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        কোনো বিষয়ে তথ্য সংগ্রহ ও এর যথার্থতা যাচাইয়ের জন্য বিবেচ্য বিষয় নির্ধারণ করতে পারছে।
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                       কোন বিষয়ে অভিমত ও দ্বিমত প্রকাশের ক্ষেত্রে বিবেচ্য বিষয় নির্ধাণ করতে পারছে এবং নিজের ব্যাখ্যা উপস্থাপন করতে পারছে।
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        নির্দিষ্ট পরিস্থিতিতে দ্বিমত প্রকাশের সময় অন্যের মতামতের প্রতি মর্যাদা রেখে নিজের মতের পক্ষে ব্যাখ্যা উপস্থাপন করতে পারছে।
                    </p>
                </td>
    
            </tr>
                    
                    
                    
                </table>
                </div>
                
                 @elseif($value->class == 'Seven' && $subject == 'English')
                 
                 <div style="margin-top:6px;">
                        <table width="100%" style="border-collapse: collapse; border: 1px solid;font-size:16px;">
                            <tr style="border: 1px solid #000;">
                                <td width="25%" style="text-align: left;border: 1px solid #000;">
                                   Subject Name
                                </td>
                                <td width="25%" style="text-align: left;border: 1px solid #000;">
                                  : <b>{{ $subject }}</b>
                                </td>
                                <td width="75%" style="text-align: center;border: 1px solid #000;">
                                  {{ $term }} {{ $value->session }}
                                </td>
                                
                            </tr>
                            
                            
                        </table>
                    </div>
                
                 <div style="margin-top: 6px;">
                    <table width="100%" style="border-collapse: collapse; border: 1px solid;font-size:15px;">
                         
                         <tr style="border: 1px solid #000;">
                            <td style="text-align: center;border: 1px solid #000;">
                               Perfomance Indicator (PI)
                            </td>
                            
                            <td colspan="3" style="text-align: center;border: 1px solid #000;">
                                Perfomance Level of a Learner
                            </td>
                    
                        </tr>
                        
                         <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    7.3.1 Students practice democratic skills in different situations
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                         <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        Students practice one of the democratic skills 
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        Students practice any two of the democratic skills
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        Students practice all the democratic skills
                    </p>
                </td>
    
            </tr>
            
                         <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    7.4.1 Students analyze the features of the literary texts
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                         <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        Students analyze a few of the features of any literary text
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        Students analyze some of the features of any literary text
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        Students analyze almost all of the features of any literary text
                    </p>
                </td>
    
            </tr>
            
                         <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    7.4.2 Students produce texts following the features of the literary texts based on their imagination
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                         <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        Students, with guidance, express their experience/imagination which reflects the features of the literary texts
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        Students, with limited guidance, express their experience/imagination which reflects the features of the literary texts
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        Students, without any guidance, express their experience/imagination which reflects the features of the literary texts
                    </p>
                </td>
    
            </tr>
            
                         <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    7.4.3 Students express their opinions about the literary texts
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                         <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        Students, with help of their peers and teachers, express their feelings/opinions about the literary texts
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        Students, with help of their peers and, express their feelings/opinions about the literary texts
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        Students, independently, express their feelings/opinions about the literary texts
                    </p>
                </td>
    
            </tr>
                         
                         
                    
                    </table>
                </div> 
                
                @elseif($value->class == 'Seven' && $subject == 'Mathematics')
                
                <div style="margin-top:6px;">
                    <table width="100%" style="border-collapse: collapse; border: 1px solid;font-size:16px;">
                    <tr style="border: 1px solid #000;">
                        <td width="25%" style="text-align: left;border: 1px solid #000;">
                           Subject Name
                        </td>
                        <td width="25%" style="text-align: left;border: 1px solid #000;">
                          : <b>{{ $subject }}</b>
                        </td>
                        <td width="75%" style="text-align: center;border: 1px solid #000;">
                          {{ $term }} {{ $value->session }}
                        </td>
                        
                    </tr>
                    
                    
                </table>
                </div>
                
                <div style="margin-top: 6px;">
                    <table width="100%" style="border-collapse: collapse; border: 1px solid;font-size:18px;">
                        <tr style="border: 1px solid #000;">
                            <td style="text-align: center;border: 1px solid #000;">
                               পারদর্শিতার সূচক
                            </td>
                            
                            <td colspan="3" style="text-align: center;border: 1px solid #000;">
                              শিক্ষার্থীর পারদর্শিতার মাত্রা
                            </td>
                        
                        </tr>
                    
                        <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    ৭.১.১ গাণিতিক সমস্যা সমাধানের ক্ষেত্রে একাধিক বিকল্প অনুসন্ধান প্রক্রিয়া পরিকল্পনা করতে পেরেছে।
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                        <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        একাধিক অনুসন্ধান প্রক্রিয়া পরিকল্পনা করতে উদ্যোগ নিয়েছে।
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        একাধিক বিকল্প অনুসন্ধান প্রক্রিয়া সঠিকভাবে পরিকল্পনা করেছে কিন্তু যথাযথ যুক্তি দিতে পারছে না।
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        একাধিক বিকল্প অনুসন্ধান প্রক্রিয়া পরিকল্পনা করেছে এবং সিদ্ধান্ত গ্রহণের প্রক্রিয়া যুক্তিসহকারে ব্যাখ্যা করেছে।
                    </p>
                </td>
    
            </tr>
            
                        <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    ৭.১.২ বিকল্প অনুসন্ধান প্রক্রিয়া বিশ্লেষণ করে অধিক কার্যকরী প্রক্রিয়া বেছে নেয়ার পক্ষে যুক্তি দিতে পারছে।
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                        <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        একটি প্রক্রিয়অ বাছাই করছে কিন্তু পক্ষে যুক্তি দিতে পারছেনা।
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        অধিক কার্যকারী প্রক্রিয়া বেছে নেয়ার পক্ষে/বিপক্ষে মতামত দিচ্ছে কিন্তু যথাযথ যুক্তিপ্রমাণ দিতে পারছে না।
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        অধিক কার্যকারী প্রক্রিয়া বেছে নেয়ার পক্ষে/বিপক্ষে যথাযথ যুক্তি দিচ্ছে।
                    </p>
                </td>
    
            </tr>
            
                        <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    ৭.৩.১ ক্ষেত্র অনুযায়ী উপযুক্ত পদ্ধতি ব্যবহার করে পরিমাপের ফলাফল নির্ণয় করতে পেরেছে।
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                        <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        যে কোনো একটি পরিমাপ পদ্ধতি প্রয়োগ করে ফলাফল নির্ণয় করতে পেরেছে।
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        একাধিক পরিমাপ পদ্ধতি প্রয়োগ করে ফলাফল নির্ণয় করতে পেরেছে।
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        বাস্তব সমস্যা সমাধানের ক্ষেত্রে যথাযথ পরিমাপ প্রক্রিয়া প্রয়োগ করে ফলাফল নির্ণয়ের ক্ষেত্রে বস্তুনিষ্ঠতা বজায় রাখতে পেরেছে।
                    </p>
                </td>
    
            </tr>
            
                        <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    ৭.৩.২ কাছাকাছি  ও গ্রহণযোগ্য ফলাফল সুনিশ্চিত করার জন্য বিভিন্ন কৌশল বা প্রক্রিয়া ব্যবহার করতে পেরেছে।
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                        <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        প্রাপ্ত ফলাফল সুনিশ্চিত করার জন্য কোনো কৌশল গ্রহণ করেনি।
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        প্রাপ্ত ফলাফল যে সুনিশ্চিত নয় তা চিহ্নিত করে ফলাফল পুনঃনিরিক্ষণ করার পরিকল্পনা গ্রহণ করতে পেরেছে।
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        ফলাফল পুনঃনিরীক্ষণ করার মাধ্যমে প্রকৃত ও আপাত ফলাফলের পার্থক্য যুক্তি সহকারে উপস্থাপন করতে পেরেছে।
                    </p>
                </td>
    
            </tr>
            
                        <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    ৭.৫.২ বাস্তব সমস্যা ব্যাখ্যা ও সমাধান করতে গিয়ে স্বতঃস্ফূর্তভাবে গাণিতিক যুক্তি ব্যবহার করছে।
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                        <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        প্রয়োজনে বাস্তব সমস্যা ব্যাখ্যা ও সমাধান করতে গিয়ে গাণিতিক যুক্তি ব্যবহার করছে।
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        বাস্তব সমস্যা ব্যাখ্যা ও সমাধান করতে গিয়ে গাণিতিক যুক্তি ব্যবহার করছে।
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        বাস্তব সমস্যা ব্যাখ্যা ও সমাধান করতে গিয়ে গাণিতিক যুক্তি ব্যবহারের যৌক্তিকতা উপস্থাপন করছে।
                    </p>
                </td>
    
            </tr>

                    </table>
                </div>
                
                
                
                @elseif($value->class == 'Seven' && $subject == 'Science')
                
                <div style="margin-top:6px;">
                    <table width="100%" style="border-collapse: collapse; border: 1px solid;font-size:16px;">
                    <tr style="border: 1px solid #000;">
                        <td width="25%" style="text-align: left;border: 1px solid #000;">
                           Subject Name
                        </td>
                        <td width="25%" style="text-align: left;border: 1px solid #000;">
                          : <b>{{ $subject }}</b>
                        </td>
                        <td width="75%" style="text-align: center;border: 1px solid #000;">
                          {{ $term }} {{ $value->session }}
                        </td>
                        
                    </tr>
                    
                    
                </table>
                </div>
                
                <div style="margin-top: 6px;">
                    <table width="100%" style="border-collapse: collapse; border: 1px solid;font-size:18px;">
                        
                        <tr style="border: 1px solid #000;">
                            <td style="text-align: center;border: 1px solid #000;">
                                পারদর্শিতার সূচক
                            </td>
            
                            <td colspan="3" style="text-align: center;border: 1px solid #000;">
                                শিক্ষার্থীর পারদর্শিতার মাত্রা
                            </td>
                        </tr>
            
            
                        <tr style="border: 1px solid #000;">
                            <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                                ৭.৫.১ বস্তু-শক্তি মিথস্ক্রিয়াকালে শক্তির রুপান্তরের ঘটনা চিহ্নিত করছে।
                            </td>
                
                            <td style="text-align: center;border: 1px solid #000;">
                                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                                    viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                                    <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                                </svg>
                            </td>
                            <td style="text-align: center;border: 1px solid #000;">
                                <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                                    viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                                    <path
                                        d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                                </svg>
                            </td>
                
                            <td style="text-align: center;border: 1px solid #000;">
                                <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                                    <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                                </svg>
                            </td>
                        </tr>
                
                        <tr style="border: 1px solid #000;">
                            <td style="text-align: center;border: 1px solid #000;">
                
                                <p style="text-align: center;">
                                    বিভিন্ন বস্তু বা সিস্টেমের মধ্যে ক্রিয়াশীল শক্তির বিভিন্ন রুপ চিহ্নিত করছে।
                                </p>
                            </td>
                            <td style="text-align: center;border: 1px solid #000;">
                
                                <p style="text-align: center;">
                                   বিভিন্ন বস্তু বা সিস্টেমের মধ্যে বস্তু ও শক্তির মিথস্ক্রিয়াকালে শক্তির কোন রুপ থেকে অন্য রুপে রুপান্তরিত হচ্ছে তা চিহ্নিত করছে।
                                </p>
                            </td>
                
                            <td style="text-align: center;border: 1px solid #000;">
                
                                <p style="text-align: center;">
                                    বস্তু ও শক্তির মিথস্ক্রিয়াকালে শক্তির এক রুপ থেকে অন্য রুপে রুপান্তর সিস্টেমের বিভিন্ন উপাদানকে কীভাবে প্রভাবিত করছে তা ব্যাখ্যা করছে।
                                </p>
                            </td>
                
                        </tr>
                        
                        <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    ৭.৬.১ কোন একটি প্রাকৃতিক বা কৃত্রিম সিস্টেমের উপাদানগুলোর নিয়ত পরিবর্তন ব্যাখ্যা করছে।
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                        <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        কোনো সিস্টেমের উপাদানসমূহের পরিবর্তন সনাক্ত করছে।
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        কোনো সিস্টেমের উপাদানসমূহের একই ধরণের পরিবর্তনের পুনরাবৃত্তি চিহ্নিত করছে।
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        কোনো আপাত স্থিতিশীল সিস্টেমের উপাদানসমূহের একই ধরণের পরিবর্তনের নিয়মিত পুনরাবৃত্তি চিহ্নিত করছে।
                    </p>
                </td>
    
            </tr>
            
                        <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    ৭.৭.১ পৃথিবী ও মহাবিশ্বের বিভিন্ন বস্তুর উৎপত্তি বিষয়ে বৈজ্ঞানিকভাবে প্রতিষ্ঠিত তত্ত্বসমূহ ব্যাখ্যা করছে।
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                        <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        পৃথিবী ও মহাবিশ্বের উৎপত্তি বিষয়ক তত্ত্বসমূহ উল্লেখ করছে।
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        পৃথিবী ও মহাবিশ্বের বিভিন্ন বস্তুর উৎপত্তি বিষয়ে ভ্রান্ত ধারণা ও তত্ত্ব শনাক্ত করছে।
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        পৃথিবী ও মহাবিশ্বের বিভিন্ন বস্তুর উৎপত্তি বিষয়ে ভ্রান্ত ধারণা ও তত্ত্ব শনাক্ত করে বৈজ্ঞানিকভাবে প্রতিষ্ঠিত তত্ত্ব ব্যাখ্যা করছে।
                    </p>
                </td>
    
            </tr>
            
                        <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    ৭.৮.১ প্রকৃতিতে বিভিন্ন ধরনের জীবের মধ্যে বৈশিষ্ট্যগত পার্থক্য চিহ্নিত করছে।
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                        <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        জীবের বিভিন্ন বৈশিষ্ট্য চিহ্নিত করছে।
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        বিভিন্ন জীবের মধ্যে বৈশিষ্ট্যগত ভিন্নতা চিহ্নিত করছে।
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        বিভিন্ন জীবের মধ্য (একই/ভিন্ন প্রজাতির) বৈশিষ্ট্যের ভিত্তিতে তুলনা করছে।
                    </p>
                </td>
    
            </tr>
            
                        <tr style="border: 1px solid #000;">
                <td rowspan="2" style="text-align: center;border: 1px solid #000;">
                    ৭.৯.১ পরিবেশের ভারসাম্য রক্ষায় করণীয়সমূহ শনাক্ত করছে।
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path d="M464 48V464H48V48H464zM48 0H0V48 464v48H48 464h48V464 48 0H464 48z" />
                    </svg>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2023 Fonticons, Inc.-->
                        <path
                            d="M464 256A208 208 0 1 0 48 256a208 208 0 1 0 416 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256z" />
                    </svg>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
                    <svg xmlns="http://www.w3.org/2000/svg" height="23" viewBox="0 -960 960 960" width="23">
                        <path d="m80-160 400-640 400 640H80Zm144-80h512L480-650 224-240Zm256-205Z" />
                    </svg>
                </td>
            </tr>
    
                        <tr style="border: 1px solid #000;">
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        পরিবেশের ভারসাম্য রক্ষায় করণীয় কী হতে পারে তা উল্লেখ করছে।
                    </p>
                </td>
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        পরিবেশের ভারসাম্য রক্ষায় যৌক্তিকভাবে করণীয় নির্ধারণ করছে।
                    </p>
                </td>
    
                <td style="text-align: center;border: 1px solid #000;">
    
                    <p style="text-align: center;">
                        পরিবেশের ভারসাম্য রক্ষায় সামর্থ্য ও অগ্রাধিকার বিবেচনায় যৌক্তিকভাবে করণীয় নির্ধারণ করছে।
                    </p>
                </td>
    
            </tr>

                        
            
                    </table>
                </div>
                
                    
               @endif


            </div>
        @endforeach


    @endif





</body>

</html>
