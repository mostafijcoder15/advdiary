<!DOCTYPE html>
<html>
<head>
    <title>Pending Cases</title>
    <style>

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
        Pending Next Date Cases
   </h4>
   <br>
    <table class="table" id="customers" autosize="1" style="table-layout:fixed;">
        <thead>
            <tr>
                <th>SL</th>
                <th>Category/G.R. Case No</th>
                <th>Case No</th>
                <th>Next Date</th>
                <th>Court</th>
                <th>Client Name</th>
                <th>Mobile</th>
                <th>Fixed For/Step</th>
            </tr>
        </thead>
        <tbody>
            @foreach($total_pending_next_date as $key=>$row)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>
                        {{ $row->category->case_category ?? "" }}
                        @if($row->gr_case_no)
                        <br>
                            {{ $row->gr_case_no }}
                        @endif
                    </td>
                    <td>{{ $row->case_number }}</td>
                    <td>@if($row->next_date) {{ date('d-m-Y', strtotime($row->next_date)) }} @endif</td>
                    <td>{{ $row->court->court_name ?? '' }}</td>
                    <td>{{ $row->client_name }}</td>
                    <td>{{ $row->mobile_no }}</td>
                    <td>
                        @php
                            $nextDateCase = App\Models\CaseNextSchedule::with('fixed_step')->where('case_registration_id', $row->id)
                                                    ->orderByDesc('next_date')
                                                    ->first();
                        @endphp
                        {{ optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
