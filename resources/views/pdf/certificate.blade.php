<!DOCTYPE html>
<html lang="bn">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>প্রত্যায়নপত্র</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        border: 0;
        box-sizing: border-box;
    }

    .main {
        border: 40px groove #a87f32;
        height: 210mm;
        width: 297mm;
    }

    .header {
        text-align: center;
    }

    .school-info {
        text-align: center;
    }


    .certificate-title {
        display: flex;
        /* Use flexbox */
        justify-content: center;
        /* Center horizontally */
        align-items: center;
        /* Center vertically (if needed) */
        margin: 10px 0;
        text-align: center;
        /* Extra safety */
    }

    .certificate-title p {
        display: inline-block;
        font-size: 25px;
        font-weight: 900;
        color: #004d40;
        padding: 2px;
        border: 2px solid #004d40;
        border-radius: 50px;
        text-align: center;
        margin: 0px 450px;
    }

    .variable {

        font-weight: bold;
        color: #1f32ad;
    }

    .paragraph {
        font-size: 30px;
    }
    </style>
</head>

<body>
    {{-- {{ dd($result->toArray()) }} --}}
    @php
    $schoolinfo = App\Models\Schoolinfo::all();
    @endphp

    <div class="main">

        <div class="header">
            <img style="width:80px; margin-top:5px;" src="{{ public_path('assets/govseal.svg') }}">
            <p style="font-family: 'SolaimanLipi', sans-serif; margin:5px 0 0; padding:0px; font-size: 16px;">
                গণপ্রজাতন্ত্রী বাংলাদেশ সরকার
            </p>
            <p style="font-family: 'SolaimanLipi', sans-serif; margin:0px; padding:0px;font-size: 16px;">
                প্রাথমিক ও গণশিক্ষা মন্ত্রণালয়
            </p>
            <p
                style="font-family: 'SolaimanLipi', sans-serif; margin:0px; padding:0px;font-size: 20px; font-weight: bold;">
                প্রাথমিক শিক্ষা অধিদপ্তর
            </p>
        </div>

        <!-- School Information -->
        <div class="school-info">
            <p
                style="font-family: 'SolaimanLipi', sans-serif;margin:0px; padding:0px;font-size: 22px; font-weight: bold;">
                চাইল্ড কেয়ার স্কুল
            </p>
            <p style="font-family: 'SolaimanLipi', sans-serif; margin:0px; padding:0px; font-size: 16px;">
                থানা/উপজেলা: গাজীপুর সদর, জেলা: গাজীপুর
            </p>
            <p style="font-family: 'SolaimanLipi', sans-serif; margin:0px; padding:0px; font-size: 15px;">
                বিদ্যালয় প্রতিষ্ঠার সন: ২০০০ খ্রি.
            </p>
        </div>

        <!-- Certificate Title -->
        <div class="certificate-title">
            <p style="font-family: 'SolaimanLipi', sans-serif;">প্রত্যয়নপত্র</p>
        </div>

        <div>
            <table style="width: 100%; margin: 10px 100px;">
                <tr>
                    <td style="width:50%; font-size: 18px;">
                        সনদ নং- {{ convertToBanglaNumber($certificate->id) }}
                    </td>

                    <td style="width:50%; text-align: right; font-size: 18px;">
                        তারিখ: {{ formatBanglaDate($certificate->created_at) }}
                    </td>
                </tr>


            </table>
        </div>

        <!-- Main Body of Certificate -->
        <div style="margin: 0px 100px;">

            <div class="main-content">
                <div style="font-family: 'SolaimanLipi', sans-serif; font-size:25px; text-align:justify;">


                    এই মর্মে প্রত্যয়ন করা যাচ্ছে যে,
                    <span class="variable">
                        {{ $certificate->student_name }}
                    </span>,
                    পিতা:
                    <strong class="variable">
                        {{ $certificate->fathers_name }}

                    </strong>,
                    মাতা:
                    <span class="variable">
                        {{ $certificate->mothers_name }}
                    </span>।



                    জন্ম তারিখ:
                    <span class="variable">
                        {{ formatBanglaDate($certificate->date_of_birth) }}

                    </span> খ্রি.,
                    শাখা:
                    <span class="variable">
                        {{ $certificate->section }},
                    </span>
                    রোল নং:
                    <span class="variable">
                        {{ $certificate->roll }},
                    </span>


                    এই বিদ্যালয়ে
                    <span class="variable">
                        {{ $certificate->session }}
                    </span>
                    শিক্ষাবর্ষে
                    <span class="variable">
                        {{ $certificate->class }}
                    </span>
                    শ্রেণীতে অধ্যয়ন করেছে।

                    তৃতীয় প্রান্তিক মূল্যায়নে অংশগ্রহণ করে সাফল্যের সাথে উত্তীর্ণ হয়েছে।
                    তার স্বভাব চরিত্র ভালো। আমি তার সর্বাঙ্গীন সাফল্য কামনা করি।
                </div>



            </div>
        </div>



        <div style="margin-top: 80px;">
            <table style="width: 100%; margin: 0px 30px;">
                <tr>
                    <td style="width:20%; font-size: 22px; border-top:1px solid black; text-align: center;">
                        শ্রেণি শিক্ষক <br>
                        {{ $certificate->class_teacher_name }}<br>
                        চাইল্ড কেয়ার স্কুল <br>
                        গাজীপুর সদর, গাজীপুর
                    </td>
                    <td style="width:20%; text-align: right; font-size: 22px; ">


                    </td>
                    <td style="width:20%; text-align: right; font-size: 22px; ">


                    </td>
                    <td style="width:20%; text-align: right; font-size: 22px; ">


                    </td>

                    <td style="width:20%; text-align: center; font-size: 22px; border-top:1px solid black;">

                        প্রধান শিক্ষক <br>
                        মো. ফজর আলী<br>
                        চাইল্ড কেয়ার স্কুল <br>
                        গাজীপুর সদর, গাজীপুর


                    </td>
                </tr>


            </table>
        </div>



    </div>


</body>

</html>