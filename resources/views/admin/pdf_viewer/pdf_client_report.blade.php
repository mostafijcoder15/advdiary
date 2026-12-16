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


        #case_details{
            border-collapse: collapse;
            width: 100%;
            font-size: 11px;
            table-layout:fixed;
            word-wrap: break-word;
        }

        #case_details th  {
            padding-top:5px;
            padding-bottom: 6px;
            padding-left: 2px;
            text-align: left;
            /* background-color: #d7d7d7; */
            color: #272727;
            font-weight: 700;
            /* border: 1px solid #ddd; */
        }

        #case_details td  {
            /* border: 1px solid #ddd; */
            padding: 5px;
            word-wrap: break-word;
        }

        #case_details tr:nth-child(even){background-color: #f2f2f2;}

        .table-cell {
            /* border: 1px solid #ddd; */
            padding: 5px;
            max-width: 100%;
            display: flex;
            flex-flow: row wrap;
            /* flex: 1 100%; */
            color: #272727;
        }
    </style>
</head>


<body>

    <h2 style="text-align:center;margin:0;">Advocate's Diary </h2>
    <h3 class="langBn" style="text-align:center;margin:0;">
         {{$datas[0]->client->title}} {{$datas[0]->client->name}} 
    </h3> 
    <br>
    <div class="table-cell" style="font-size: 18px;">
        <h3 style="text-align:center;margin:0;">
         Case Details
        </h3>
   </div>
   <hr>
    <table class="table" id="case_details">
        <tr>
            <th width="20%" style="font-weight: 700;">Category</th>
            <td width="30%">{{$datas[0]->category->case_category ?? "" }}</td>
            <th width="20%" style="font-weight: 700;">@if($datas[0]->gr_case_no) G.R. Case No @endif</th>
            <td width="30%">{{$datas[0]->gr_case_no ?? ''}}</td>
        </tr> 
        <tr>
            <th width="20%" style="font-weight: 700;">Case No.</th>
            <td width="30%">{{$datas[0]->case_number}}</td>
            <th width="20%" style="font-weight: 700;">Thana</th>
            <td width="30%">
                {{ optional($datas[0]->thana)->name ?? ""}}  
            </td> 
        </tr>
        <tr>
            <th width="20%" style="font-weight: 700;">District</th>
            <td width="30%">{{ optional($datas[0]->district)->name ?? ""}}</td>
            <th width="20%" style="font-weight: 700;">Court</th>
            <td width="30%">{{ optional($datas[0]->court)->court_name ?? ""}}</td>
            
        </tr>
        <tr>
            <th width="20%" style="font-weight: 700;">Date</th>
            <td width="30%">{{$datas[0]->case_date}}</td> 
            <th width="20%" style="font-weight: 700;">Next Date</th>
            <td width="30%">{{$datas[0]->next_date?date('d-m-Y', strtotime($datas[0]->next_date)):""}}</td>
        </tr> 
        <tr>
            <th width="20%" style="font-weight: 700;">Client Name</th>
            <td width="30%">{{$datas[0]->client_name}}</td>
            <th width="20%" style="font-weight: 700;">Other Side</th>
            <td width="30%">{{$datas[0]->other_side}}</td> 
        </tr>
        <tr> 
           
            <th width="20%" style="font-weight: 700;">Fixed For/ Step</th>
            <td width="30%">
                 @if($lastNextDateCase)
                    {{ optional(optional($lastNextDateCase)->fixed_step)->fixed_for ?? '' }}
                @endif
            </td>
            {{-- <td width="30%">{{$datas[0]->status_name->name ?? ""}}</td> --}}
            <th width="20%" style="font-weight: 700;">Payment</th>
            <td width="30%">{{$datas[0]->payment}}</td>
        </tr>
        <tr>
            <th width="20%" style="font-weight: 700;">Moble</th>
            <td width="30%" colspan="3">{{$datas[0]->mobile_no}}</td>
        </tr>
    </table>



    <br>
    <h4 style="text-align:center;margin:0; font-size:18px;">Next Date Case Info</h4>
    <br>

    <table class="table" id="customers" style="table-layout:fixed;word-wrap: break-word;">
        <thead>

            <tr>
                <th width="8%">SL No.</th>
                <th width="20%">Date</th>
                <th width="30%">Fixed For/Step</th>
                <th width="10%">Payment</th>
                <th width="20%">Remarks</th>
                <th width="12%">Status</th>
            </tr>
        </thead>
        <tbody>
            {{-- @php $sum = 0 ; @endphp --}}
            @php $sum = 0 + $datas[0]->payment; @endphp
            @foreach($datas[0]['next_case'] as $key => $item)
                @php $sum +=$item->payment; @endphp

                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ date('d-m-Y', strtotime($item['next_date'])) }}</td>
                    {{-- <td>{{ $item['case_rejon'] }}</td> --}}
                    <td>{{ optional($item->fixed_step)->fixed_for ?? "" }}</td>
                    <td>{{$item->payment}}{{$item->payment? '.00':'00'}}</td>
                    <td>{{$item->remark?$item->remark:''}}</td>
                    <td>
                        @if ($item->status_name)
                            {{ $item->status_name->name  }}
                        @endif
                    </td>
                </tr>
            @endforeach
            {{-- <tr>
                <td colspan="6"></td>
            </tr> --}}
                <tr>
                    <td colspan="3" style="text-align: right;">
                    Total paid amount :
                    </td>
                    <td>
                    {{$sum?$sum:''}}{{$sum ? '.00':'00'}}
                    </td>
                    <td colspan="2"></td>
                </tr>
        </tbody>
    </table>

</body>

</html>
