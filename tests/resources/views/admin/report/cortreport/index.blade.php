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
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
           

            <div class="card">
              <div class="card-header">
                {{-- <h3 class="card-title btn btn-primary">User List ({{count($users)}})</h3> --}}
               
             
                  <div class="row input-daterange">
                  <div class="col-md-3">
                      <div class="form-group">
                        <select class="form-control" name="cort_name" id="cort_name">
                          <option disabled selected> কোর্ট নির্বাচন করুন </option>
                          @foreach($corts as $key=>$item)
                            <option value="{{$item->cort_name}}">{{$item->cort_name}}</option>
                          @endforeach
                        </select>
                      </div>
                    </div>
                    {{-- <div class="col-md-3">
                        <input type="text" name="from_date" id="from_date" class="form-control" placeholder="From Date" readonly />
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="to_date" id="to_date" class="form-control" placeholder="To Date" readonly />
                    </div> --}}
                    <div class="col-md-3">
                        <button type="button" name="filter" id="userfilter" class="btn btn-primary">Filter</button>
                        {{-- <button type="button" name="refresh" id="userrefresh" class="btn btn-default">Refresh</button> --}}
                    </div>
                  </div>
              </div>
              
              <!-- /.card-header -->
              <div class="card-body">
                
                <table class="table table-bordered table-striped"  id="user_table">
            <thead>
                <th>#</th>
                <th>মামলা নাম্বার</th>
                <th> <!--Case Date-->  তারিখ </th>
                <th> <!--Plaintiff Name--> ক্লায়েন্টের নাম </th>
                <th> <!--Plaintiff Lawer--> অপর পক্ষ  </th>
                <th> <!--Defendant Name--> কোর্টের নাম </th>
                <th> <!--Defendant Lawer--> মোবাইল নাম্বার </th>
                <th> <!--Next Date--> পরবর্তী তারিখ </th>
                <th> <!--Status--> স্ট্যাটাস </th>
                {{-- <th style="width:12%">  একশন </th> --}}
            </thead>
            <tfoot>
                <tr>
                <th>#</th>
               <th>মামলা নাম্বার</th>
                <th> <!--Case Date-->  তারিখ </th>
                <th> <!--Plaintiff Name--> ক্লায়েন্টের নাম </th>
                <th> <!--Plaintiff Lawer--> অপর পক্ষ  </th>
                <th> <!--Defendant Name--> কোর্টের নাম </th>
                <th> <!--Defendant Lawer--> মোবাইল নাম্বার </th>
                <th> <!--Next Date--> পরবর্তী তারিখ </th>
                <th> <!--Status--> স্ট্যাটাস </th>
                {{-- <th>  একশন </th> --}}
                </tr>
            </tfoot>
        </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>

    @endsection

    @push('scripts')
    <script>
        $(document).ready(function(){
            $('.input-daterange').datepicker({
                todayBtn:'linked',
                format:'dd-mm-yyyy',
                autoclose:true
            });

            //  user 
            var cort_name = $('#cort_name').val();
            if(cort_name){

            user_load_data();
            }

            function user_load_data(cort_name=''){
               
               var t= $('#user_table').DataTable({
                    processing: true,
                    serverSide: true,
                    pageLength: 100,
                    ajax: {
                        url:'{{ route("cortajax.report") }}',
                        data:{cort_name:cort_name}
                    },
                    dom: 'Blfrtip',
                    buttons: [
                        {
                            extend: 'pdf',
                            title:"Advocat's Dairy",
                            messageTop: function() {
                                        return $('#cort_name').val()
                                        },
                            exportOptions: {
                                columns: [0,1,2,3,4,6,7,8] // Column index which needs to export
                            },
                            customize: function(doc) {
                                    doc.defaultStyle.font = "nikosh";
                                    doc.defaultStyle.alignment = "center";
                                    doc.content[1].margin = [ 10, 0, 0, 10 ];
                                    
                                }
                        },
                       
                        {
                            extend: 'print',
                             title:"Advocat's Dairy",
                            messageTop: function() {
                                        return $('#cort_name').val()
                                        },
                            exportOptions: {
                                columns: [0,1,2,3,4,6,7,8] // Column index which needs to export
                            },
                           
                        },
                        {
                            extend: 'excel',
                            title:"Advocat's Dairy",
                            messageTop: function() {
                                        return $('#cort_name').val()
                                        },
                            exportOptions: {
                                columns: [0,1,2,3,4,6,7,8] // Column index which needs to export
                            },
                        },
                        {
                            extend: 'colvis',
                           
                        }
                    ],
                     "columnDefs": [ {
                        "searchable": false,
                        "orderable": false,
                        "targets": 0
                    } ],
                    "order": [[ 1, 'asc' ]],
                    columns: [
                        {
                            data:'id'
                        },
                        {
                            data:'case_number',
                            name:'case_number'
                        },
                        {
                            data:'case_date',
                            name:'case_date'
                        },
                        {
                            data:'client_name',
                            name:'client_name'
                        },
                        
                        {
                            data:'other_side',
                            name:'other_side'
                        },
                        {
                            data:'cort_name',
                            name:'cort_name'
                        },
                        {
                            data:'mobile_no',
                            name:'mobile_no'
                        },
                        {
                            data:'next_date',
                            name:'next_date'
                        },
                        {
                            data:'status',
                            name:'status',
                           
                        },
                        
                    ],
                    
                });
                 t.on( 'order.dt search.dt', function () {
                    t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                        cell.innerHTML = i+1;
                t.cell(cell).invalidate('dom');
                    } );
                } ).draw();
            }

            $('#userfilter').click(function(){
               
                var cort_name = $('#cort_name').val();

                if(cort_name !=null){
                    $('#user_table').DataTable().destroy();
                    user_load_data(cort_name);
                } else{
                    alert('Cort Name Field is required');
                }

            });

            $('#userrefresh').click(function(){
               
                $('#cort_name').val('');
                $('#user_table').DataTable().destroy();
                user_load_data();
            });

             $('.client_download').click(function(){
               alert('ok');
               
            });


        });
    </script>

    <script src="{{asset('dist/js/banglafont.js')}}"></script>


<script>
    pdfMake.fonts = {
        Roboto: {
            normal: 'Roboto-Regular.ttf',
            bold: 'Roboto-Medium.ttf',
            italics: 'Roboto-Italic.ttf',
            bolditalics: 'Roboto-MediumItalic.ttf'
        },
        nikosh: {
            normal: "NikoshBAN.ttf",
            bold: "NikoshBAN.ttf",
            italics: "NikoshBAN.ttf",
            bolditalics: "NikoshBAN.ttf"
        }
    };
</script>
<script>
     $(document).on('click', '#downloadpdf', function(e) {
         e.preventDefault();
         var link = $(this).attr("href");
         window.location.href = link
         
     });
</script>
<script>
     $(document).on('click', '#downloadexcel', function(e) {
         e.preventDefault();
         var link = $(this).attr("href");
         window.location.href = link
         
     });
</script>

@endpush
