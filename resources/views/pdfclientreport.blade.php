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


        $h_style = 'style="width:150px;text-align:center;font-size:23px;word-wrap: break-word;border: 1px solid #222;"';
        $h2nd_style = 'style="width:120px;text-align:center;font-size:15px;word-wrap: break-word;border: 1px solid #222;"';
        $td_style = 'style="width:120px; border: 1px solid #222; text-align:center;font-size:20px; word-wrap: break-word;"';
        $td2nd_style = 'style="width:120px; border: 1px solid #222; text-align:center;font-size:13px; word-wrap: break-word;"';
        $tdsum_style = 'style="width:120px;  text-align:center;font-size:16px; word-wrap: break-word;"';
    @endphp
    <h3 style="text-align:center;margin:0;">Advocate's Diary </h3>
    <h3 class="langBn" style="text-align:center;margin:0;">
         Client : {{$datas[0]->client->name}}

    </h3>


    <br><br>

    <table>
        <thead>
            <tr>
                <th colspan="15" style="font-size:30px;" class="langEn">Case Details</th>
            </tr>
            <tr>
                <th {!! $h_style !!} class="langEn"> Case No.</th>
                <th {!! $h_style !!} class="langEn">Date</th>
                <th {!! $h_style !!} class="langEn">Client</th>
                <th {!! $h_style !!} class="langEn">Other side</th>
                <th {!! $h_style !!} class="langEn">Court</th>
                <th {!! $h_style !!} class="langEn"> Mobile No. </th>
                <th {!! $h_style !!} class="langEn"> Next Date </th>
                <th {!! $h_style !!} class="langEn">Status</th>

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
                <td {!! $td_style !!}>{{date('d-m-Y', strtotime($datas[0]->next_date))}}</td>
                <td {!! $td_style !!}>{{$datas[0]->status_name->name ?? ""}}</td>
            </tr>

        </tbody>
    </table>

    <br><br>

    <table>
        <thead>
            <tr>
                <th colspan="6" style="font-size:18px;" class="langEn">Next date case info</th>
            </tr>

            <tr>
                <th {!! $h2nd_style !!} class="langEn"> SL No.</th>
                <th {!! $h2nd_style !!} class="langEn">Date</th>
                <th {!! $h2nd_style !!} class="langEn">For</th>
                <th {!! $h2nd_style !!} class="langEn">Payment</th>
                <th {!! $h2nd_style !!} class="langEn">Remarks</th>
                <th {!! $h2nd_style !!} class="langEn">Status</th>
            </tr>
        </thead>
        <tbody>
            {{-- @php $sum = 0 ; @endphp --}}
            @php $sum = 0 + $datas[0]->payment; @endphp
            @foreach($datas[0]['next_case'] as $key => $item)
                @php $sum +=$item->payment; @endphp

                <tr>
                    <td {!! $td2nd_style !!} class="langEn">{{ $key + 1 }}</td>
                    <td {!! $td2nd_style !!} class="langEn">{{ date('d-m-Y', strtotime($item['next_date'])) }}</td>
                    <td {!! $td2nd_style !!} class="langEn">{{ $item['case_rejon'] }}</td>
                    <td {!! $td2nd_style !!} class="langEn">{{$item->payment}}{{$item->payment? '.00':'00'}}</td>
                    <td {!! $td2nd_style !!} class="langEn">{{$item->remark?$item->remark:''}}</td>
                    <td {!! $td2nd_style !!} class="langEn">
                        @if ($item->status_name)
                            {{ $item->status_name->name  }}
                        @endif
                    </td>
                </tr>
            @endforeach
            <tr>
                <td colspan="6"  {!! $tdsum_style !!} class="langEn"></td>
            </tr>
                <tr>
                    <td colspan="3"  {!! $tdsum_style !!} class="langEn">
                    Total paid amount :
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
