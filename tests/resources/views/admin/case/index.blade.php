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
                <h3 class="card-title btn btn-primary"> <!--Case List--> মামলা সমূহ ({{count($caseinfos)}})</h3>
               
                <a href="{{route('case.create')}}" class="btn btn-primary btn-sm" style="float:right;"> <!--Add--> যোগ করুন </a>

                  <div class="row input-daterange">
                    <div class="col-md-4">
                        <input type="text" name="from_date" id="from_date" class="form-control" placeholder="From Date" readonly autocomplete="off" />
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="to_date" id="to_date" class="form-control" placeholder="To Date" readonly  autocomplete="off"/>
                    </div>
                    <div class="col-md-4">
                        <button type="button" name="filter" id="filter" class="btn btn-primary">Filter</button>
                        <button type="button" name="refresh" id="refresh" class="btn btn-default">Refresh</button>
                    </div>
                  </div>
              </div>
              
              <!-- /.card-header -->
              <div class="card-body">
                
                <table class="table table-bordered table-striped"  id="order_table">
            <thead>
                <th>#</th>
                <th>মামলা নাম্বার</th>
                <th> <!--Case Date--> তারিখ </th>
                <th> <!--Plaintiff Name--> ক্লায়েন্টের নাম </th>
                <th> <!--Plaintiff Lawer--> অপর পক্ষ </th>
                <th> <!--Defendant Name--> কোর্টের নাম </th>
                <th> <!--Defendant Lawer--> মোবাইল নাম্বার </th>
                <th> <!--Next Date--> পরবর্তী তারিখ </th>
                <th> <!--Status--> স্ট্যাটাস </th>
                <th style="width:12%"> <!--Action--> একশন </th>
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
                <th> <!--Action--> একশন </th>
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

    @push('script')
    <!-- <script src="{{asset('plugins/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
    <script>
        $(function () {
            $("#example1").DataTable({
            "responsive": true, "lengthChange": false, "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
            $('#example2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            });
        });
</script> -->

    @endpush

    @push('scripts')
    <script>
        $(document).ready(function(){
            $('.input-daterange').datepicker({
                todayBtn:'linked',
                format:'dd-mm-yyyy',
                autoclose:true
            });

            load_data();
            

            function load_data(from_date = '', to_date = ''){
               var t= $('#order_table').DataTable({
                    processing: true,
                    serverSide: true,
                    pageLength: 100,
                    // paging: true,
                    // lengthChange: false,
                    // searching: false,
                    // ordering: true,
                    // info: true,
                    // autoWidth: false,
                    // responsive: true,
                    ajax: {
                        url:'{{ route("daterange.index") }}',
                        data:{from_date:from_date, to_date:to_date}
                    },
                    dom: 'Blfrtip',
                    
                    buttons: [
                        {
                            extend: 'pdf',
                            title:"Advocat's Dairy",
                            messageTop: "Case List",
                            exportOptions: {
                                columns: [0,1,2,3,4,5,6,7,8] // Column index which needs to export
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
                            messageTop: "Case List",
                            exportOptions: {
                                columns: [0,1,2,3,4,5,6,7,8] // Column index which needs to export
                            },
                            
                        },
                        {
                            extend: 'excel',
                            title:"Advocat's Dairy",
                            messageTop: "Case List",
                            exportOptions: {
                                columns: [0,1,2,3,4,5,6,7,8] // Column index which needs to export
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
                        {
                            data: 'action',
                            name: 'action'
                        }
                    ]
                   
                });
                 t.on( 'order.dt search.dt', function () {
                    t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                        cell.innerHTML = i+1;
                t.cell(cell).invalidate('dom');
                    } );
                } ).draw();
            }

            $('#filter').click(function(){
                var from_date = $('#from_date').val();
                var to_date = $('#to_date').val();

                if(from_date != '' &&  to_date != ''){
                    $('#order_table').DataTable().destroy();
                    load_data(from_date, to_date);
                } else{
                    alert('Both Date is required');
                }

            });

            $('#refresh').click(function(){
                $('#from_date').val('');
                $('#to_date').val('');
                $('#order_table').DataTable().destroy();
                load_data();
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

    @endpush