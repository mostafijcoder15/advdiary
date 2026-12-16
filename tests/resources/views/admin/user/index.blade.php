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
                <h3 class="card-title btn btn-primary">User List ({{count($users)}})</h3>
               @if(Auth()->user()->user_type !=4)
                <a href="{{route('user.create')}}" class="btn btn-primary btn-sm" style="float:right;">Add </a>
                @endif
                  <div class="row input-daterange">
                    <div class="col-md-4">
                        <input type="text" name="from_date" id="from_date" class="form-control" placeholder="From Date" readonly />
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="to_date" id="to_date" class="form-control" placeholder="To Date" readonly />
                    </div>
                    <div class="col-md-4">
                        <button type="button" name="filter" id="userfilter" class="btn btn-primary">Filter</button>
                        <button type="button" name="refresh" id="userrefresh" class="btn btn-default">Refresh</button>
                    </div>
                  </div>
              </div>
              
              <!-- /.card-header -->
              <div class="card-body">
                
                <table class="table table-bordered table-striped"  id="user_table">
            <thead>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Register Date</th>
                <th>Status</th>
                <th style="width:20%">Action</th>
            </thead>
            <tfoot>
                <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Register Date</th>
                <th>Status</th>
                <th>Action</th>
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
            user_load_data();

            function user_load_data(from_date = '', to_date = ''){
               var t= $('#user_table').DataTable({
                    processing: true,
                    serverSide: true,
                    pageLength: 100,
                    ajax: {
                        url:'{{ route("userajax.index") }}',
                        data:{from_date:from_date, to_date:to_date}
                    },
                    dom: 'Blfrtip',
                    buttons: [
                        {
                            extend: 'pdf',
                            title:"Advocate's Dairy",
                            messageTop: "Reference User List",
                            exportOptions: {
                                columns: [0,1,2,3,4] // Column index which needs to export
                            },
                            customize: function(doc) {
                                    doc.defaultStyle.alignment = "center";
                                    doc.content[1].margin = [ 10, 0, 0, 10 ];
                                    
                                }
                        },
                       
                        {
                            extend: 'print',
                             title:"Advocate's Dairy",
                            messageTop: "Reference User List",
                            exportOptions: {
                                columns: [0,1,2,3,4] // Column index which needs to export
                            }
                        },
                        {
                            extend: 'excel',
                             title:"Advocate's Dairy",
                            messageTop: "Reference List",
                            exportOptions: {
                                columns: [0,1,2,3,4] // Column index which needs to export
                            }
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
                            "data": "id",
                        },
                        {
                            data:'name',
                            name:'name'
                        },
                        {
                            data:'email',
                            name:'email'
                        },
                        {
                            data:'reg_date',
                            name:'reg_date'
                        }
                        ,
                        {
                            data:'status',
                            data:'status',
                            render : function(data)
                            {
                                if (data == 1) { return "Active" }
                                else if(data == 0){return "Inactive"}
                                
                            }
                        },
                        {
                            data: 'action',
                            name: 'action'
                        },
                      
                    ],
                    createdRow: function(row, data, index) {
                            if (data.status == 1) {
                            $('td:eq(4)', row).css('background-color', 'Yellow');  //Original Date
                            }else if (data.status == 0) {
                            $('td:eq(4)', row).css('background-color', 'Orange'); // Behind of Original Date
                          
                        }
                    },
                });
                 t.on( 'order.dt search.dt', function () {
                    t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                        cell.innerHTML = i+1;
                t.cell(cell).invalidate('dom');
                    } );
                } ).draw();
            }

            $('#userfilter').click(function(){
                var from_date = $('#from_date').val();
                var to_date = $('#to_date').val();

                if(from_date != '' &&  to_date != ''){
                    $('#user_table').DataTable().destroy();
                    user_load_data(from_date, to_date);
                } else{
                    alert('Both Date is required');
                }

            });

            $('#userrefresh').click(function(){
                $('#from_date').val('');
                $('#to_date').val('');
                $('#user_table').DataTable().destroy();
                user_load_data();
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
