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

    <h3 class="langBn" style="text-align:center;margin:0;">
         হাউজ/ক্লায়েন্ট : {{$datas[0]->client->name}}
        
    </h3>
  
    {{-- <table class="table">
        <thead>
            <tr>
                <td class="text-center langEn">PO Code</td>
                <td> {{ $poinfo['po'][0]['po_code'] }}</td>
                <td class="text-center langEn">Month/Year</td>
                <td class="langEn"> {{ $poinfo['month'] }}</td>
                <td class="langEn"> {{ $poinfo['year'] }}</td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center langEn">PO Name</td>
                <td class="text-left langEn" colspan="4"> {{ $poinfo['po'][0]['po_name_en'] }} </td>
            </tr>

        </tbody>
    </table> --}}

    <br><br>

    <table>
        <thead>
            <tr>
                <th colspan="15" {!! $h_style !!} class="langBn">মামলা নিবন্ধন বিবরণী</th>
            </tr>
            <tr>
                <th {!! $h_style !!} class="langBn">মামলা নং</th>
                <th {!! $h_style !!} class="langBn">তারিখ</th>
                <th {!! $h_style !!} class="langBn">ক্লায়েন্টের নাম</th>
                <th {!! $h_style !!} class="langBn">অপর পক্ষ</th>
                <th {!! $h_style !!} class="langBn">কোর্টের নাম</th>
                <th {!! $h_style !!} class="langBn"> মোবাইল নাম্বার </th>
                <th {!! $h_style !!} class="langBn">পরবর্তী তারিখ </th>
                <th {!! $h_style !!} class="langBn">স্ট্যাটাস</th>
                
            </tr>
        </thead>
        <tbody>
            <tr>
                <td {!! $td_style !!}>{{$datas[0]->case_number}}</td>
                <td {!! $td_style !!}>{{$datas[0]->case_date}}</td>
                <td {!! $td_style !!}>{{$datas[0]->client_name}}</td>
                <td {!! $td_style !!}>{{$datas[0]->other_side}}</td>
                <td {!! $td_style !!}>{{$datas[0]->cort_name}}</td>
                <td {!! $td_style !!}>{{$datas[0]->mobile_no}}</td>
                <td {!! $td_style !!}>{{$datas[0]->next_date}}</td>
                <td {!! $td_style !!}>{{$datas[0]->status}}</td>
            </tr>
           
        </tbody>
    </table>

    <br><br>

    <table>
        <thead>
            <tr>
                <th colspan="6" {!! $h2nd_style !!} class="langBn">মামলা পরবর্তী তারিখের বিবরণী</th>
            </tr>
          
            <tr>
                <th {!! $h2nd_style !!} class="langBn"> ক্রমিক নং</th>
                <th {!! $h2nd_style !!} class="langBn">তারিখ</th>
                <th {!! $h2nd_style !!} class="langBn">কিসের জন্য</th>
                <th {!! $h2nd_style !!} class="langBn">পেমেন্ট</th>
                <th {!! $h2nd_style !!} class="langBn">শুনানীর ফলাফল</th>
                <th {!! $h2nd_style !!} class="langBn">স্ট্যাটাস</th>
            </tr>
        </thead>
        <tbody>
            @php $sum = 0 ; @endphp
            @foreach($datas[0]['next_case'] as $key => $item)
                @php $sum +=$item->payment; @endphp
         
                <tr>
                    <td {!! $td2nd_style !!} class="langEn">{{ $key + 1 }}</td>
                    <td {!! $td2nd_style !!} class="langEn">{{ $item['next_date'] }}</td>
                    <td {!! $td2nd_style !!} class="langEn">{{ $item['case_rejon'] }}</td>
                    <td {!! $td2nd_style !!} class="langEn">{{$item->payment}}{{$item->payment? '.00':'00'}}</td>
                    <td {!! $td2nd_style !!} class="langEn">{{$item->remark?$item->remark:''}}</td>
                    <td {!! $td2nd_style !!} class="langEn">
                        @if($item->status == "Stay")
                        Stay
                        @elseif($item->status == "Pending")
                            Pending
                        @elseif($item->status == "Award")
                            Award
                        @elseif($item->status == "Compromise")
                            Compromise
                        @elseif($item->status == "Return")
                            Return
                        @elseif($item->status == "Reject")
                            Reject
                        @endif
                    </td>
                </tr>
            @endforeach
            <tr>
                <td colspan="6"  {!! $tdsum_style !!} class="langBn"></td>
            </tr>
                <tr>
                    <td colspan="3"  {!! $tdsum_style !!} class="langBn"> 
                    সর্বমোট পরিশোধ কৃত টাকা : 
                    </td>
                    <td {!! $tdsum_style !!} class="langEn">
                    {{$sum?$sum:''}}{{$sum ? '.00':'00'}}
                    </td>
                    <td colspan="2"></td>
                </tr>
        </tbody>
    </table>

</body>

</html>
