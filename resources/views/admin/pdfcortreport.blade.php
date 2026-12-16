<!DOCTYPE html>
<html lang="bn">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>


    <style>
        body {
            font-family: 'Roboto, sans-serif';
            line-height: 1.5;
        }

        .langEn {
            font-family: 'Roboto, sans-serif';
            line-height: 1.5;
        }

        .langBn {
            font-family: 'nikosh, sans-serif' !important;
            line-height: 1.55;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table tr th,
        .table tr td {
            padding: 8px;
            border: 1px solid #bbdda5;
        }

        .text-center {
            text-align: center !important;
        }

        .text-left {
            text-align: left !important;
        }

        .text-right {
            text-align: right !important;
        }

        .m-0 {
            margin: 0 !important;
        }

        .mt-0 {
            margin-top: 0 !important;
        }

        .mb-0 {
            margin-bottom: 0 !important;
        }
    </style>
</head>


<body>
    @php
        $h_style = 'style="width:150px;text-align:center;font-size:50px;word-wrap: break-word;border: 1px solid #222;"';
        $h2nd_style = 'style="width:120px;text-align:center;font-size:20px;word-wrap: break-word;border: 1px solid #222;"';
        $td_style = 'style="width:120px; border: 1px solid #222; text-align:center;font-size:50px; word-wrap: break-word;"';
        $td2nd_style = 'style="width:120px; border: 1px solid #222; text-align:center;font-size:15px; word-wrap: break-word;"';
        $tdsum_style = 'style="width:120px;  text-align:center;font-size:20px; word-wrap: break-word;"';
    @endphp
    <h3 style="text-align:center;margin:0;">Advocate's Diary </h3>
    <h3 class="langBn" style="text-align:center;margin:0;">
       কোর্টের নাম : {{$datas[0]['cort_name']}}
        
    </h3>
  
  

    <br><br>


    <br><br>

    <table>
        <thead>
            <tr>
                <th colspan="6" {!! $h2nd_style !!} class="langBn">মামলার তালিকা</th>
            </tr>
          
            <tr>
                {{-- <th {!! $h2nd_style !!} class="langBn"> ক্রমিক নং</th> --}}
                <th {!! $h2nd_style !!} class="langBn">মামলা নাম্বার</th>
                <th {!! $h2nd_style !!} class="langBn">তারিখ</th>
                <th {!! $h2nd_style !!} class="langBn">ক্লায়েন্টের নাম</th>
                <th {!! $h2nd_style !!} class="langBn">অপর পক্ষ</th>
                <th {!! $h2nd_style !!} class="langBn">স্ট্যাটাস</th>
            </tr>
        </thead>
        <tbody>
            @foreach($datas as $key => $item)
         
                <tr>
                    {{-- <td {!! $td2nd_style !!} class="langBn">{{ $key + 1 }}</td> --}}
                    <td {!! $td2nd_style !!} class="langBn">{{ $item['case_number'] }}</td>
                    <td {!! $td2nd_style !!} class="langBn">{{ $item['case_date'] }}</td>
                    <td {!! $td2nd_style !!} class="langBn">{{$item['client_name']}}</td>
                    <td {!! $td2nd_style !!} class="langBn">{{$item['other_side']}}</td>
                    <td {!! $td2nd_style !!} class="langBn">{{$item['status']}}</td>
                 
                </tr>
            @endforeach
          
        </tbody>
    </table>

</body>

</html>
