<!DOCTYPE html>
<html lang="bn">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>


    <style>
        body {
            font-family: 'FreeSerif' !important;
            line-height: 1.5;
        }



        #customers {
            /* font-family: Arial, Helvetica, sans-serif; */
            border-collapse: collapse;
            width: 100%;
            font-size:12px !important;
            /* word-wrap: break-word; */
            /* page-break-after: always; */
        }

        #customers td, #customers th {
            border: 1px solid #ddd;
            padding: 8px;
            word-wrap: break-word;
        }

        #customers tr:nth-child(even){background-color: #f2f2f2;}

        #customers tr:hover {background-color: #ddd;}

        #customers th {
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            background-color: #d7d7d7;
            color: #272727;
        }

    </style>
</head>


<body>
    <span style="text-align:left;margin:0; font-size: 10px;">
        {{ date('d-m-Y') }}
   </span>
    <h2 style="text-align:center;margin:0;">
        Advocate's Diary
   </h2>

   <h3 class="langBn" style="text-align:center;margin:0;">
         {{$client->title}} {{$client->name}}
    </h3>

    <h4 style="text-align:center;margin:0;">
        Client Case Report
   </h4>
   <br>

    <table class="table" id="customers" autosize="1" style="table-layout:fixed;">
        <thead>
            <tr>
                <th style="width:5%;">#</th>
                <th style="width:16%;"> <!--মামলা নাম্বার--> Category/G.R. Case No </th>
                <th style="width:8%;"> <!--মামলা নাম্বার--> Case No. </th>
                <th style="width:8%;"> <!--তারিখ --> Thana/District  </th>
                <th style="width:10%;"> <!--কোর্টের নাম-->  Court </th>
                <th style="width:8%;"> <!--তারিখ --> Fixed For/Step  </th>
                <th style="width:15%;"> <!--ক্লায়েন্টের নাম-->  Client </th>
                <th style="width:10%;"> <!--অপর পক্ষ-->  Other side  </th>
                <th style="width:10%;"> <!--মোবাইল নাম্বার-->  Mobile No. </th>
                <th style="width:8%;"> <!--পরবর্তী তারিখ-->  Next Date </th>
                <th style="width:10%;"> <!--স্ট্যাটাস-->  Fixed For/Step </th>
            </tr>
        </thead>
        <tbody>
            @if(count($case_infos) > 0)
            @foreach($case_infos as $key=>$row)
            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $row->category->case_category ?? "" }}
                    @if($row->gr_case_no)
                    <br>
                        {{ $row->gr_case_no }}
                    @endif
                </td>
                <td>{{ $row->case_number }}</td>
                <td>
                    @if($row->thana_id && $row->thana)
                        Thana: {{ $row->thana->name }}
                    @endif
                    @if($row->district_id && $row->district)
                        <br>
                        District: {{ $row->district->name }}
                    @endif
                </td>
                <td>{{ optional($row->court)->court_name ?? "" }}</td>
                <td style="font-size: 11px; width:8%;">
                    @php
                        $nextDateCase = App\Models\CaseNextSchedule::with('fixed_step')
                                ->where('case_registration_id', $row->id)
                                ->orderByDesc('next_date')
                                ->first();
                    @endphp
                    @if($nextDateCase)
                        {{ optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '' }}
                    @endif
                </td>
                <td>
                    {{ $row->client_name }}
                    <br>
                    {{-- {{ $row->case_date }} --}}
                    Reg: {{ date('d-m-Y', strtotime($row->case_date))}}
                </td>
                <td>{{ $row->other_side }}</td>
                <td style="font-size: 11px; width:10%;">
                     {{ $row->mobile_no }}
                </td>
                <td style="font-size: 11px; width:8%;">@if(!empty($row->next_date)){{ date('d-m-Y', strtotime($row->next_date))}} @endif</td>
                <td>
                    @php
                        $nextDateCase = App\Models\CaseNextSchedule::with('fixed_step')->where('case_registration_id', $row->id)
                                ->orderByDesc('next_date')
                                ->first();
                    @endphp
                    @if($nextDateCase)
                        {{ optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '' }}
                    @endif
                </td>
                {{-- <td>{{ $row->status_name->name ?? "" }}</td> --}}
            </tr>
            @endforeach
            @else
            <tr><td colspan="11" class="text-center text-danger">No data found!.</td></tr>
            @endif
        </tbody>

    </table>

</body>

</html>
