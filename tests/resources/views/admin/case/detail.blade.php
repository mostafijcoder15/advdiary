@extends('admin.master')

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
              <div class="card-header">
                <h3 class="card-title" style="padding-top:7px;"> <!--Case Registration--> মামলা নিবন্ধন বিবরণ তথ্য <small> <!--Information--> </small></h3>
                <a style="float:right;" class="btn btn-success" href="{{ route('case.index') }}"> ব্যাক <!--Back--> </a>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
             
                <div class="card-body">
                <table class="table table-hover table-striped mb-3">
                <thead>
                    <tr class="table-info">
                    <th scope="col">মামলা নাম্বার </th>
                     <th scope="col"> <!--Case Date--> তারিখ </th>
                     <th scope="col"> <!--Case Number--> ক্লায়েন্টের নাম </th>
                      <th scope="col"> <!--Plaintiff's Name--> অপর পক্ষ </th>
                      <th scope="col"> <!--Defendant's Name--> কোর্টের নাম </th>
                      <th scope="col"> <!--Secretary --> মোবাইল নাম্বার</th> 
                      <th scope="col"> <!--Complainant--> পরবর্তী তারিখ </th>
                      <th scope="col"> <!--Amount.-->  পেমেন্ট  </th>
                      {{-- <th scope="col"> <!--Status--> স্ট্যাটাস </th> --}}
                    </tr>
                </thead>
                <tbody>
                   
                    <tr>
                     <td>{{$datas[0]->case_number}}</td>
                       <td>{{$datas[0]->case_date}}</td>
                      <td scope="row"> {{$datas[0]->client_name}}</td>
                      <td>{{$datas[0]->other_side}}</td>
                      <td>{{$datas[0]->cort_name}}</td> 
                      <td>{{$datas[0]->mobile_no}}</td>
                      <td>{{$datas[0]->next_date}}</td>
                      <td>{{$datas[0]->payment}}</td>
                      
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
                <table class="table mt-4 table-hover table-striped">
                <thead>
                    <tr class="table-success">
                    <th scope="col"> ক্রমিক নং</th>
                    <th scope="col"> <!--Date--> তারিখ</th>
                    <th scope="col"> <!--Cae Rejon--> কিসের জন্য </th>
                    <th scope="col"> <!--Payment--> পেমেন্ট </th>
                    <th scope="col"> <!--Remark--> শুনানীর ফলাফল </th>
                    <th scope="col"> <!--Remark--> ডকুমেন্ট </th>
                    <th scope="col"> <!--Remark--> ডাউনলোড </th>
                    <th scope="col"> <!--Status--> স্ট্যাটাস </th>
                    <th scope="col"> <!--Action--> একশন </th>
                    </tr>
                </thead>
                <tbody> 
                @php $sum = 0 + $datas[0]->payment; @endphp
                    @foreach($datas[0]['next_case'] as $key => $item)
                    @php $sum +=$item->payment; @endphp
                    <tr>
                        <th scope="row">{{$key+1}}</th>
                        <td>{{$item->next_date}}</td>
                        <td>{{$item->case_rejon}}</td>
                        <td style="text-align:right;padding-right:30px;">{{$item->payment}}{{$item->payment? '.00':'00'}}</td>
                        <td>{{$item->remark}}</td>
                        <td>
                          @if($item->file_extention === "csv")
                            <img src="{{asset('casedoc/csv.webp')}}" class="elevation-2" style="width:30px;height:30px;" alt="Case Document">
                          @elseif($item->file_extention === "pdf") 
                            <img src="{{asset('casedoc/pdf.png')}}" class="elevation-2" style="width:30px;height:30px;" alt="Case Document">
                          @elseif($item->file_extention === "docx" || $item->file_extention === "doc" ) 
                            <img src="{{asset('casedoc/w.jpg')}}" class="elevation-2" style="width:30px;height:30px;" alt="Case Document">
                          @elseif($item->file_extention === "xlx" || $item->file_extention === "xls"  || $item->file_extention === "xlsx") 
                            <img src="{{asset('casedoc/xl.png')}}" class="elevation-2" style="width:30px;height:30px;" alt="Case Document">
                          @elseif($item->case_document)
                            <img src="{{asset($item->case_document)}}" class="elevation-2" style="width:30px;height:30px;" alt="Case Document">
                          @else 
                          @endif
                        </td>
                        <td style="text-align:center;">
                        @if($item->case_document)
                        <a href="{{ route('case.download',$item->id) }}" class="btn btn-success btn-xs"><i class="fa fa-download" aria-hidden="true"></i>
                        
                        </a>
                        @else 
                        @endif
                        </td>
                        <td>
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
                        <td>
                        <a href="{{route('nextdate.edit', $item->id)}}" class="btn btn-info btn-sm" title="Edit Case" style="margin-bottom:3px;"> <i class="fa fa-edit"></i> </a>
                        </td>
                    </tr>
                    @endforeach
                    <tr>
                      <td colspan="3"> 
                      <!--Total Payment Amount --> সর্বমোট পরিশোধ কৃত টাকা : 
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