@extends('admin.master')
<style>
    body {
        font-family: 'Quicksand', sans-serif !important;
    }
    .table {
        width: 100%;
        color: black;
    }
    .list_table thead tr th {
        font-size: 12px;
        font-weight: 700;
        background-color: #46399347 !important;
        text-transform: capitalize;
        color: #463993;
    }
    .list_table tbody tr td {
        font-size: 12px;
    }
    .list_table thead tr th {
        padding: 11px 6px 10px!important;
    }

    tbody, td, tfoot, th, thead, tr {
        border-color: inherit;
        border-style: dashed;
        border-width: 0;
    }
    #submit_button {
        background-color: #141639c4;
        border-width: 1px;
        border-color: #141639c4;
        color: #fff;
        border-radius: 30px;
        padding: 6px 11px;
        height: 28px;
        font-size: 14px;
        line-height: 1;
        font-weight: 600;
    }

    #submit_button:hover {
        background-color: #fff;
        border-color: #141639c4;
        color: #141639c4;
    }

    .btn2{
        background-color: #141639c4 !important;
        color:white !important;
        border-radius: 20px;
        box-shadow:none !important;
    }
    .btn2:hover{
        background: #ffff !important;
        color: #141639c4 !important;
        border-radius: 20px;
        border: 1px solid #141639c4;
    }

    #btncl {
        background-color: #ffd30bc4;
        border-width: 1px;
        border-color: #ffd30bc4;
        color: #fff;
        border-radius: 30px;
        padding: 6px 11px;
        height: 28px;
        font-size: 14px;
        line-height: 1;
        font-weight: 600;
    }

    .input-group-addon {
        background-color: #f6f8fa;
        border-color: rgba(197, 214, 222, .7);
        font-size: 1rem;
        font-weight: 600;
        color: #6c7a86;
        padding: 0.5rem 0.75rem;
        margin-bottom: 0;
        border: 1px solid rgba(0,0,0,.15);
        line-height: 1.25;
        white-space: nowrap;
        vertical-align: middle;

    }

</style>
    @section('admin')

    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">

          </div>
          <div class="col-sm-6">

          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- jquery validation -->
            <div class="card card-primary">
              <div class="card-header"  style="background-color: #16183f69;">
                <h3 class="card-title" style="padding-top:7px;"> <!--Case Registration--> Case entry detais <small> <!--Information--> </small></h3>
                <a style="float:right;" class="btn btn2" href="{{ route('case.index') }}"> Back <!--Back--> </a>
              </div>
              <!-- /.card-header -->
              <!-- form start -->

                <div class="card-body">
                <table class="table table-bordered mb-3 list_table" style="table-layout:fixed;">
                <thead>
                    <tr class="">
                        <th width="10%">Case No. </th>
                        <th width="10%"> <!--Case Date--> Date </th>
                        <th width="20%"> <!--Case Number--> Client </th>
                        <th width="10%"> <!--Plaintiff's Name--> Other side </th>
                        <th width="10%"> <!--Defendant's Name--> Court </th>
                        <th width="10%"> <!--Secretary --> Mobile No. </th>
                        <th width="10%"> <!--Complainant--> Next Date </th>
                        <th width="10%"> <!--Amount.-->  Payment  </th>
                        <th width="10%"> Remarks </th>
                    </tr>

                </thead>
                <tbody>

                    <tr>
                     <td>{{$datas[0]->case_number}}</td>
                       <td>{{$datas[0]->case_date}}</td>
                      <td scope="row"> {{$datas[0]->client_name}}</td>
                      <td>{{$datas[0]->other_side}}</td>
                      <td>{{ optional($datas[0]->court)->court_name ?? "" }}</td>
                      <td>{{$datas[0]->mobile_no}}</td>
                      <td>@if(!empty($datas[0]->next_date)) {{date('d-m-Y', strtotime($datas[0]->next_date))}} @endif</td>
                      <td>{{$datas[0]->payment}}</td>
                      <td>{{$datas[0]->remarks}}</td>

                        {{-- <td>
                            @if($datas[0]->status == 1)
                                Running
                            @elseif($datas[0]->status == 2)
                                Pendign
                            @elseif($datas[0]->status == 3)
                                Solve
                            @endif
                        </td>  --}}
                    </tr>

                </tbody>
                </table>
                <table class="table mt-4 table-bordered list_table" style="table-layout:fixed;">
                <thead>
                    <tr class="">
                        <th width="5%"> Sl No.</th>
                        <th width="10%"> <!--Date--> Next Date</th>
                        <th width="21%"> <!--Cae Rejon--> Fixed For/Step </th>
                        <th width="15%"> <!--Payment--> Payment </th>
                        <th width="20%"> <!--Remark--> Remarks </th>
                        <th width="8%"> <!--Remark--> Document </th>
                        <th width="8%"> <!--Remark--> Download </th>
                        <th width="8%"> <!--Status--> Status </th>
                        <th width="5%"> <!--Action--> Action </th>
                    </tr>
                </thead>
                <tbody>
                @php $sum = 0 + $datas[0]->payment; @endphp
                    @foreach($datas[0]['next_case'] as $key => $item)
                    @php $sum +=$item->payment; @endphp
                    <tr>
                        <th scope="row">{{$key+1}}</th>
                        <td>@if(!empty($item->next_date)) {{date('d-m-Y', strtotime($item->next_date))}} @endif</td>
                        <td>{{ optional($item->fixed_step)->fixed_for ?? ""}}</td>
                        <td style="text-align:right;padding-right:30px;">{{$item->payment}}{{$item->payment? '.00':'00'}}</td>
                        <td>{{$item->remark}}</td>
                        <td>
                          @if($item->document_id)
                              @if($item->caseDocument->extension === "csv")
                                <img src="{{asset('casedoc/csv.webp')}}" class="elevation-2" style="width:30px;height:30px;" alt="Case Document">
                              @endif
                              @if($item->caseDocument->extension === "pdf")
                                <img src="{{asset('casedoc/pdf.png')}}" class="elevation-2" style="width:30px;height:30px;" alt="Case Document">
                              @endif
                              @if($item->caseDocument->extension === "docx" || $item->caseDocument->extension === "doc" )
                                <img src="{{asset('casedoc/w.jpg')}}" class="elevation-2" style="width:30px;height:30px;" alt="Case Document">
                              @endif
                              @if($item->caseDocument->extension === "xlx" || $item->caseDocument->extension === "xls"  || $item->caseDocument->extension === "xlsx")
                                <img src="{{asset('casedoc/xl.png')}}" class="elevation-2" style="width:30px;height:30px;" alt="Case Document">
                              @endif
                            {{-- @elseif($item->case_document)
                              <img src="{{asset($item->case_document)}}" class="elevation-2" style="width:30px;height:30px;" alt="Case Document">
                            @else --}}

                          @endif
                        </td>
                        <td style="text-align:center;">
                        @if($item->document_id)
                          {{-- <a href="{{ route('case.download',$item->id) }}" class="btn btn-success btn-xs"><i class="fa fa-download" aria-hidden="true"></i>  --}}
                          <a href="{{ route('case.download_media',['id'=>$item->document_id,'suffix'=>'']) }}" download="download" class="btn btn-success btn-xs" ><i class="fa fa-download" aria-hidden="true"></i>
                          </a>
                        @else
                        @endif
                        </td>
                        <td>
                            @if($item->status_name)
                            {{ $item->status_name->name }}
                            @endif
                        </td>
                        <td>
                        {{-- <a href="{{route('nextdate.edit', $item->id)}}" class="btn btn-info btn-sm" title="Edit Case" style="margin-bottom:3px;"> <i class="fa fa-edit"></i> </a> --}}

                        <span  class="btn btn-info btn-sm open_modal_page" data-url="{{ route('modal-get',['name'=>'edit_next_date','id'=>$item->id]) }}" data-title="Edit Case Next Date" title="Edit Case" style="margin-bottom:3px;"> <i class="fa fa-edit"></i> </span>
                        </td>
                    </tr>
                    @endforeach
                    <tr>
                      <td colspan="3">
                      <!--Total Payment Amount --> Total paid amount :
                      </td>
                      <td style="text-align:right;padding-right:30px;">
                        {{$sum?$sum:''}}{{$sum ? '.00':'00'}}
                      </td>
                     <td colspan="5"></td>
                    </tr>
                </tbody>
                </table>

                </div>
                <!-- /.card-body -->

            </div>
            <!-- /.card -->
          </div>
          <!--/.col (left) -->
          <!-- right column -->
          <div class="col-md-6">

          </div>
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>

    @endsection
