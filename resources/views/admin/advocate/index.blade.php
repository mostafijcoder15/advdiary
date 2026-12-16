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

    .select2-container .select2-selection--single {
        height: 34px !important;
    }

    .checkbox-dark-border .state label:before {
        border-color: #777575 !important; /* Dark border */
    }


    #bulk_sms_wrapper {
        background-color: #f9f9f9;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        padding: 15px;
    }

    #bulk_sms_textarea {
        resize: none;
        min-height: 70px;
    }

    .sms-container {
        display: flex;
        align-items: center;
    }

    .sms-container .textarea-wrapper {
        flex-grow: 1;
        margin-right: 10px;
    }

    .sms-container .textarea-wrapper textarea {
        width: 100%;
    }

    .sms-container button {
        min-width: 100px;
        height: 40px;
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
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">

            <form method="GET" action="{{ url()->current() }}" >
                <div class="row" style="padding: 10px; background-color: #16183f69; border-radius: 5px 5px 0px 0px;">
                    <div class="col-md-4">
                        <div class="mb-1">
                            <label class="form-label" for="client_id" style="color: white; font-size:12px;">Client</label>
                            <div class="form-icon position-relative">
                                <select class="form-control select2" name="client_id" id="client_id">
                                    <option disabled selected value=""> Select the Client </option>
                                    @foreach($clients as $key=>$item)
                                        <option value="{{$item->id}}" @if($item->id == old('client_id')) selected @endif>{{ $item->title }}{{$item->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            {{-- <div id="msg_alert" style="color:blue;"></div> --}}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-1">
                                <label class="form-label" for="search_text" style="color: white; font-size:12px;"> Email / Mobile</label>
                            <div class="form-icon position-relative">
                                <input type="text" for="search_text" name="search_text" value="{{ old('search_text') }}" placeholder="Seach here.." id="search_text" class="form-control ps-2">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                            <div class="mb-1">
                                <label class="form-label" for="" style="color: white; font-size:12px;">Category</label>
                            <div class="form-icon position-relative">
                                <select name="category_id" id="category_id" class="form-control frm ">
                                    <option disabled="" selected="" value="">Choose one</option>
                                    @foreach($categories as $row)
                                    <option value="{{ $row->id }}" @if($row->id ==old('category_id')) selected @endif>{{ $row->client_category }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                            <div class="mb-1">
                                <label class="form-label" for="" style="color: white; font-size:12px;">District</label>
                            <div class="form-icon position-relative">
                                <select name="district_id" id="district_id" class="form-control frm select2">
                                    <option disabled="" selected="" value="">Choose one</option>
                                    @foreach($districts as $row)
                                    <option value="{{ $row->id }}" @if($row->id ==old('district_id')) selected @endif>{{ $row->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                            <div class="mb-1">
                                <label class="form-label" for="" style="color: white; font-size:12px;">Status</label>
                            <div class="form-icon position-relative">
                                <select name="status_id" id="status_id" class="form-control frm">
                                    <option disabled {{ request('status_id') == null ? 'selected' : '' }} value="">Select status</option>
                                    <option value="1" {{ request('status_id') == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="2" {{ request('status_id') == 2 ? 'selected' : '' }}>Inactive</option>
                                    <option value="3" {{ request('status_id') == 3 ? 'selected' : '' }}>Trial</option>
                                    <option value="4" {{ request('status_id') == 4 ? 'selected' : '' }}>Paid</option>
                                </select>

                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-1 dateNicon">
                            <label class="form-label" style="color: white; font-size:12px;">Date</label>
                            {{-- <div class="form-icon position-relative">
                                <input type="text" class="form-control reg_date" name="reg_date" id="reg_date" placeholder="Date Range"  autocomplete="off" value="{{old('reg_date')}}">
                            </div> --}}
                            <div class="input-group input-daterange" style="height: 33px;">
                                <input type="text" name="from" value="{{old('from')}}" placeholder="Select Date.." class="form-control flatpickr flatpickr-input">
                                <div class="input-group-addon">to</div>
                                <input type="text" name="to" value="{{old('to')}}" placeholder="Select Date.." class="form-control" id="secondRangeInput">
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-12" style="background-color:white; border-radius: 0px 0px 5px 5px;">
                        <div class="mb-4" style="margin-top:10px;">
                            <div class="text-right">
                                <a href="{{url('/dashboard/advocate')}}" class="btn btncl" id="btncl"><i class="fa fa-refresh">Cancel</i></a>
                                <button type="submit" class="btn btn2 submit_button" id="submit_button">search</button>
                            </div>
                        </div>
                    </div>
                </div>

            </form>

            <div class="col-md-8 page_title">
                <h4 class="mb-3" style="font-weight:bold !important; margin: 0px; color: #141639c4;">Advocate's List</h4>
            </div>
            <div class="card">
              <div class="card-header">
                <h3 class="card-title btn btn2">Total ({{count($advocates)}})</h3>
                    <a href="{{route('advocate.create')}}" class="btn btn2 btn-sm" style="float:right;">Add Client</a>
              </div>

              <!-- /.card-header -->
              {{-- <div class="card-body"> --}}
                <!-- Bulk SMS Section (Hidden initially) -->
                <!-- Bulk SMS Section -->
                <div class="col-md-12 mt-3 d-none" id="bulk_sms_wrapper">
                    {{-- <form class="sms_send" method="POST" action="{{ route('modal-post', ['name'=>'client_sms_send']) }}"> --}}
                        <div class="sms-container">
                            <div class="textarea-wrapper">
                                <textarea id="bulk_sms_textarea" class="form-control" name="message" placeholder="Type your SMS here..." required></textarea>
                            </div>
                            <div>
                                <button id="send_sms_btn" class="btn btn-sm btn2">Send</button>
                            </div>
                        </div>
                    {{-- </form> --}}
                </div>

                <div class="table-responsive mt-3">
                    <table class="table table-bordered list_table"  id="advocate_table">
                        <thead>
                            <th style="width: 3%">
                                <div class="pretty p-default checkbox-dark-border p-curve ml-1" title="Check All">
                                    <input type="checkbox" class="check-all" style="cursor: pointer;" />
                                    <div class="state p-danger">
                                        <label>&nbsp;</label> <!-- Optional label text -->
                                    </div>
                                </div>
                            </th>

                            <th>SL</th>
                            <th>Name</th>
                            <th>Bar Council <br> ID No</th>
                            <th>Category</th>
                            {{-- <th>Email</th> --}}
                            <th>Districts</th>
                            {{-- <th style="width:10%">Address</th> --}}
                            <th style="width:15%">Register Date</th>
                            <th style="width:8%">Status</th>
                            <th style="width:6%">Feedback</th>
                            <th style="width:12%">Action</th>
                        </thead>
                        <tbody>
                            @if(count($advocates) > 0)
                            @foreach($advocates as $key=>$row)
                            <tr>
                            <td>
                                <div class="pretty p-default checkbox-dark-border p-curve m-0" title="{{$row->id}}">
                                    <input type="checkbox" class="check-single-new" value="{{$row->id}}"/>
                                    <div class="state p-danger">
                                        <label>&nbsp;</label>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $page_sl->sl($key) }}</td>
                            <td>
                                <div style="font-size: 12px; line-height: 1.5;">
                                    <img src="{{url('/')}}/{{$row->user_image }}"  onerror="this.src='{{ asset('uploads/img/default.png') }}'" style="width: 25px; height: 25px; border-radius:50%;" >
                                    <strong style="color: #555;">{{ $row->title }} {{ $row->name }}</strong>
                                    <br>
                                    {{-- <i class="fa fa-envelope tooltips" title="Email"></i> --}}
                                    <span style="color: #777;">{{ $row->email }}</span>
                                    <br>
                                    <span style="display: block; margin-top: 5px;">

                                        <span  style="color: #444;">{{ $row->phone }}</span>
                                        @if($row->device_check == 'mobile_app')
                                            <i class="fa fa-mobile tooltips" title="Mobile App"></i>
                                        @else
                                            <i class="fa fa-globe tooltips" title="Web"></i>
                                        @endif
                                    </span>
                                </div>

                            </td>
                            <td>{{ $row->licence_no }}</td>
                            <td>{{ $row->category->client_category ?? "" }}</td>
                            {{-- <td style="font-size: 11px; width:8%;" >
                                {{ $row->email }}
                            </td>  --}}
                            <td>{{ optional($row->district)->name ?? "" }}</td>
                            {{-- <td>{{ $row->address }}</td> --}}
                            <td>
                                {{ \Carbon\Carbon::parse($row->reg_date)->timezone('Asia/Dhaka')->format('d-m-Y h:i A') }}
                                @if ($row->total_case_count->count() > 0)
                                <br><br>
                                    <span style="background-color: #f8d7da; color: #721c24; padding: 4px 8px; border-radius: 5px; font-weight:bolder;">Total Cases : <span style="color: #000;">{{ $row->total_case_count->count() }}</span></span>
                                @endif
                            </td>


                            <td style="font-size: 11px; font-weight: 400;">
                                <div class="d-flex flex-column gap-1">
                                    {{-- Main Status --}}
                                    @if($row->status == 1)
                                        <span style="background-color: #d4edda; color: #155724; padding: 4px 8px; border-radius: 5px;">Active</span>
                                    @else
                                        <span style="background-color: #f8d7da; color: #721c24; padding: 4px 8px; border-radius: 5px;">Inactive</span>
                                    @endif

                                    {{-- Subscription Status --}}
                                    @if($row->status == 1)
                                        @if($row->new_subscriber_status == 0)
                                            <br>
                                            <span style="background-color: #cce5ff; color: #004085; padding: 4px 8px; border-radius: 5px;">Trial</span>
                                        @elseif($row->new_subscriber_status == 1)
                                            <br>
                                            <span style="background-color: #d1ecf1; color: #0c5460; padding: 4px 8px; border-radius: 5px;">Paid</span>
                                        @endif
                                    @endif
                                </div>
                            </td>

                            <td class="text-center" style="vertical-align: middle;">
                                <div class="open_modal_page" data-url="{{ route('modal-get',['name'=>'users_feedback','id'=>$row->id]) }}" data-title="User's Feedback" style="position: relative; display: inline-block; cursor: pointer;">
                                    {{-- Comment icon --}}
                                    <i class="fa fa-comment" style="font-size:18px; color: #0d2d63;"></i>

                                    {{-- Count badge on top-right --}}
                                    @if($row->user_feedback->count() > 0)
                                    <span style="
                                        position: absolute;
                                        top: -8px;
                                        right: -10px;
                                        background-color: #dc3e3e;
                                        color: #fff;
                                        font-size: 11px;
                                        padding: 2px 6px;
                                        border-radius: 10px;
                                    ">
                                        {{ $row->user_feedback->count() ?? 0 }}
                                    </span>
                                    @endif
                                </div>
                            </td>


                            <td>
                                @if(admin_has_permission('Edit Client'))
                                     <a href="{{ route('advocate.edit', $row->id) }}" class="btn btn-info btn-sm" title="Edit User"> <i class="fa fa-edit"></i> </a>
                                    &nbsp;
                                @endif
                                @if(admin_has_permission('Delete Client'))
                                    <a href="{{ route('advocate.delete',$row->id) }}" class="btn btn-danger btn-sm" id="userdelete" title="Delete User"> <i class="fa fa-trash"></i> </a> &nbsp;
                                @endif
                                <a href="{{ route('advocate.details',$row->id) }}" class="btn btn-primary btn-sm"  title="Details"> <i class="fa fa-info-circle" aria-hidden="true"></i>
                                </a>'

                            </td>

                            </tr>
                            @endforeach
                            @else
                            <tr><td colspan="9" class="text-center text-danger">No data found!.</td></tr>
                            @endif
                        </tbody>
                    </table>

                    <div class="text-center pagaination float-left ml-3">
                        {{ $advocates->appends(request()->all())->links() }}
                    </div>
                </div>
              {{-- </div> --}}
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
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/rangePlugin.js"></script>
    <script>
        $(document).ready(function(){
            $('.input-daterange input').flatpickr({
                dateFormat:'d-m-Y',
                disableMobile: "true",
                "plugins": [new rangePlugin({ input: "#secondRangeInput"})]
            });


        // $("#reg_date").flatpickr({
        //     dateFormat:'d-m-Y',
        //     mode:'range'
        // });


            $('.select2').select2();

            let selectedIds = [];

            let selectAllAcrossPages = false;

            // Handle "Select All"
            $('.check-all').on('change', function () {
                const isChecked = $(this).prop('checked');
                $('.check-single-new').prop('checked', isChecked);

                if (isChecked) {
                    // User clicked "select all"
                    selectAllAcrossPages = true;
                    selectedIds = []; // empty because we’ll handle at backend
                } else {
                    selectAllAcrossPages = false;
                    selectedIds = [];
                }

                toggleSmsBox();
            });


            // Handle single check
            $('.check-single-new').on('change', function () {
                selectAllAcrossPages = false; // override global select all
                selectedIds = $('.check-single-new:checked').map(function () {
                    return $(this).val();
                }).get();

                toggleSmsBox();
            });

            function toggleSmsBox() {
                if (selectAllAcrossPages || selectedIds.length > 0) {
                    $('#bulk_sms_wrapper').removeClass('d-none');
                } else {
                    $('#bulk_sms_wrapper').addClass('d-none');
                }
            }

            //$('.check-single-new, .check-all').on('change', function () {
                // selectedIds = [];

                // // Handle "Select All" logic
                // if ($(this).hasClass('check-all')) {
                //     const isChecked = $(this).prop('checked');
                //     $('.check-single-new').prop('checked', isChecked);
                // }

                // // Collect selected checkbox IDs
                // $('.check-single-new:checked').each(function () {
                //     selectedIds.push($(this).val());
                // });

                // // Show or hide SMS section based on selection
                // if (selectedIds.length > 0) {
                //     $('#bulk_sms_wrapper').removeClass('d-none');
                // } else {
                //     $('#bulk_sms_wrapper').addClass('d-none');
                //}
            //});

            $('#send_sms_btn').on('click', function(event){
                event.preventDefault();
                const message = $('#bulk_sms_textarea').val().trim();
                var form_data = {
                    _token: "{{ csrf_token() }}",
                    'message': message,
                    'selectedIds': selectedIds,
                    'selectAllAcrossPages': selectAllAcrossPages ? 1 : 0
                };

                if(message.length > 0){
                    $.post("{{ route('modal-post', ['name'=>'client_sms_send']) }}", form_data, function(res){
                        pop_up_msg(res.msg);
                        window.location.reload();
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }else{
                    pop_up_msg('Please enter your SMS message.', 'error');
                }
            })

        });
    </script>


    <script src="{{asset('dist/js/banglafont.js')}}"></script>


<script>
    // pdfMake.fonts = {
    //     Roboto: {
    //         normal: 'Roboto-Regular.ttf',
    //         bold: 'Roboto-Medium.ttf',
    //         italics: 'Roboto-Italic.ttf',
    //         bolditalics: 'Roboto-MediumItalic.ttf'
    //     },
    //     nikosh: {
    //         normal: "NikoshBAN.ttf",
    //         bold: "NikoshBAN.ttf",
    //         italics: "NikoshBAN.ttf",
    //         bolditalics: "NikoshBAN.ttf"
    //     }
    // };
</script>



    @endpush


