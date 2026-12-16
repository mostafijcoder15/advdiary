@extends('admin.master')
@section('admin')

@if(Auth::user()->user_type == 1)
    <div id="annualAlertModal" class="custom-modal">
        <div class="custom-modal-content">

            <div class="modal-header">
                <h2 id="modalTitle">⚠️ IMPORTANT</h2>
            </div>

            <div class="modal-body">
                <p id="modalMessage">
                    Your annual subscription will expire on
                    <strong class="text-danger">{{ $paymentDateText }}</strong>.
                    Please renew your subscription before the due date to avoid any interruption in accessing services.
                </p>
            </div>

            <div class="modal-footer">

                <form id="package-form4343" action="{{ route('bkash-subscriber-payment') }}" method="GET" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <input type="hidden" name="subscriber_fees" value="1000">

                    <button type="submit" id="subscribeBtn" class="btn-subscribe">
                        Subscribe Now →
                    </button>
                 </form>

                <button id="cancelBtn" class="btn-cancel">
                    Cancel
                </button>

            </div>

        </div>
    </div>
@endif

<!-- Notice Board -->
@if($noticeString != '')
    <div class="col-md-12 my-2">
        <div class="notice-marquee d-flex align-items-center">
            <div class="label flex-shrink-0">Notice</div>
            <div class="marquee-wrapper overflow-hidden flex-grow-1">
                <div class="marquee-content">
                    {{ $noticeString }}
                </div>
            </div>
        </div>
    </div>
@endif
<!-- Notice Board End -->
@if(Auth::user()->user_type == 1)
      @if(Auth::user()->new_subscriber_status == 0)
        {{-- <section class="content">
          <div class="container-fluid">
            <div class="row mb-2"> --}}
              {{-- <div class="col-md-12 my-2">
                <div style="position: relative;z-index:1;">
                  <div class="error_msg">
                      <div class="error_msg_inner">
                          <div class="left">
                              <i class="fa fa-cog bounce" style="font-size: 35px;color: #ffffff;"></i>
                          </div>
                          <div class="right">
                              <span style="margin-top: 20px;font-weight: bolder; color:#ffffff; font-size: 15px;">New Subscription Alert - You haven't subscribed yet. Please subscribe to access the service. </span>
                          </div>
                          <div class="btn-group">
                            <form id="package-form4343" action="{{ route('bkash-subscriber-payment') }}" method="GET" enctype="multipart/form-data">
                              {{ csrf_field() }}
                              <input type="hidden" name="subscriber_fees" value="1000">
                              <button type="submit" class="custom-btn">👉 Subscribe Now <span class="badge">1000TK</span></button>
                            </form>

                        </div>
                      </div>
                  </div>
                </div>
              </div> --}}
            {{-- </div>
          </div><!-- /.container-fluid -->
        </section> --}}

        <div class="col-md-12 my-2">
            <div class="subscription-alert-box">
                <div class="d-flex align-items-center me-3">
                <i class="fa fa-cog subscription-alert-icon"></i>
                </div>
                <div class="subscription-alert-message">
                   New Subscription Alert - You haven't subscribed yet. Please subscribe to access the service.
                </div>
                <div class="subscription-alert-button-group ms-3">
                <form id="package-form4343" action="{{ route('bkash-subscriber-payment') }}" method="GET" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <input type="hidden" name="subscriber_fees" value="1000">
                    <button type="submit" class="subscription-alert-btn">👉 Subscribe Now <span class="subscription-alert-badge">1000 TK</span></button>
                </form>
                </div>
            </div>
        </div>

      @endif

      @if(Auth::user()->banner_status == 1)
        <div class="col-md-12 my-2">
            <div class="subscription-alert-box">
                <div class="d-flex align-items-center me-3">
                <i class="fa fa-cog subscription-alert-icon"></i>
                </div>
                <div class="subscription-alert-message">
                    @php
                        $auth_user = Auth::user();
                        $current_package_price = optional($auth_user->user_current_package)->price ?? 0;
                    @endphp
                    Monthly Service Charge Alert - To keep your service running, make a payment of Tk {{ $current_package_price }}
                </div>
                <div class="subscription-alert-button-group ms-3">
                <form id="package-form4343" action="{{ route('bkash-monthly-payment') }}" method="GET" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <input type="hidden" name="monthly_fees" value="{{ $current_package_price }}">
                    <button type="submit" class="subscription-alert-btn">👉 Pay Now <span class="subscription-alert-badge">{{ $current_package_price }} TK</span></button>
                </form>
                </div>
            </div>
        </div>

      @endif

      {{-- @if(Auth::user()->yearly_payment_status == 1)

        <div class="col-md-12 my-2">
            <div class="subscription-alert-box">
                <div class="d-flex align-items-center me-3">
                <i class="fa fa-cog subscription-alert-icon"></i>
                </div>
                <div class="subscription-alert-message">
                   Yearly Subscription Renewal Alert - Your yearly subscription has expired. Please subscribe to continue enjoying the service.
                </div>
                <div class="subscription-alert-button-group ms-3">
                <form id="package-form4343" action="{{ route('bkash-yearly-payment') }}" method="GET" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <input type="hidden" name="yearly_fees" value="1000">
                    <button type="submit" class="subscription-alert-btn">👉 Pay Now <span class="subscription-alert-badge">1000 TK</span></button>
                </form>
                </div>
            </div>
        </div>

      @endif --}}
    @endif

     <!-- Content Header (Page header) -->
     <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">

            <div class="col-md-8 page_title">
                <h4 class=" m-0" style="font-weight:bold !important; margin: 0px; color: #141639c4;">Dashboard</h4>
            </div>
            <div class="col-sm-2">
                <!--<button type="button" class="btn btn-success btn-sm">EveryDay </button>-->
            </div>
            <div class="col-sm-2">
                <!--<button type="button" class="btn btn-info btn-sm">3Days</button>-->
            </div>
            <div class="col-sm-2">
            </div>

            <!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->


            {{-- @if($showWarningAlert)
                <div class="alert alert-warning">
                    Your annual subscription will expire soon.
                    Please renew before expiry date.
                </div>
            @endif

            @if($showExpiredAlert)
                <div class="alert alert-danger">
                    Your annual subscription has expired.
                    Please renew your subscription now.
                </div>
            @endif --}}
            <!-- Small boxes (Stat box) -->
            @if(Auth()->user()->user_type == 1)
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <a href="#" class="case-card">
                            <div class="count-badge">{{$total_case}}</div>
                            <div class="label">Total Case</div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-6">
                        <a href="{{ url('dashboard/case') }}" class="case-card">
                            <div class="count-badge">{{$total_active_case}}</div>
                            <div class="label">Total Running Case</div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-6">
                        <a href="{{ url('dashboard/archived-case-list') }}" class="case-card">
                            <div class="count-badge">{{$total_archive_case}}</div>
                            <div class="label">Total Archived</div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-6">
                        <a href="{{ url('dashboard/archived-case-list') }}" class="case-card">
                            <div class="count-badge">{{$total_judgment}}</div>
                            <div class="label">Judgment</div>
                        </a>
                    </div>

                </div>

                <div class="row">
                    <div class="col-lg-3 col-6">
                        <a href="{{ url('dashboard/case-list/pending') }}" class="case-card">
                            <div class="count-badge">{{$total_pending_case}}</div>
                            <div class="label">Pending</div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-6">
                        <a href="{{ url('dashboard/case-list/stay') }}" class="case-card">
                            <div class="count-badge">{{$total_stay}}</div>
                            <div class="label">Stay</div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-6">
                        <a href="{{ url('dashboard/archived-case-list') }}" class="case-card">
                            <div class="count-badge">{{$total_compromise}}</div>
                            <div class="label">Compromise</div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-6">
                        <a href="{{ url('dashboard/case-list/injunction') }}" class="case-card">
                            <div class="count-badge">{{$total_injunction}}</div>
                            <div class="label">Injunction</div>
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-3 col-6">
                        <a href="{{ url('dashboard/archived-case-list') }}" class="case-card">
                            <div class="count-badge">{{$total_dismissed}}</div>
                            <div class="label">Dismissed / Rejected</div>
                        </a>
                    </div>

                    <div class="col-lg-3 col-6">
                        <a href="{{ url('dashboard/case-list/status-quo') }}" class="case-card">
                            <div class="count-badge">{{$total_status_quo}}</div>
                            <div class="label">Status Quo</div>
                        </a>
                    </div>
                </div>
            @endif
            @if(Auth()->user()->user_type == 2)
                <div class="row">
                    <div class="col-lg-4 col-6">
                        <!-- small box -->
                        <div class="small-box bg-info bg-box">
                        <div class="inner">
                            <h3>{{$total_client}}</h3>

                            <p> <!--Total Case--> Total Client </p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-bag"></i>
                        </div>
                        <a href="@if(admin_has_permission('Client')) {{ url('dashboard/advocate') }} @endif" class="small-box-footer"> <!--More Info--> Details <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-4 col-6">
                        <!-- small box -->
                        <div class="small-box bg-success bg-box">
                        <div class="inner">

                            <h3>{{$approve_client}}<sup style="font-size: 20px"></sup></h3>

                            <p> <!--Solve Case--> Total Active Client </p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>
                        <a href="@if(admin_has_permission('Client')){{ url('dashboard/active-advocate') }} @endif" class="small-box-footer"> <!--More info--> Details <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <!-- ./col -->
                    <div class="col-lg-4 col-6">
                        <!-- small box -->
                        <div class="small-box bg-danger bg-box">
                        <div class="inner">
                            <h3>{{$pending_client}}<sup style="font-size: 20px"></sup></h3>

                            <p><!--Pending Case-->Total Pending Client </p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-add"></i>
                        </div>
                        <a href="@if(admin_has_permission('Client')) {{ url('dashboard/inactive-advocate') }} @endif" class="small-box-footer"> <!--More info--> Details <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <!-- ./col -->
                </div>

                <div class="container-fluid my-4">
                    <div class="row">
                        <div class="col-md-5">

                            <div class="active-user-card">
                                <div class="active-user-header d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="mb-0 fw-bold text-danger">
                                        Active Users
                                    </h5>

                                    <span class="active-count">
                                        {{ $activeUserCount }}
                                    </span>
                                </div>

                                <div class="list-group active-user-list">
                                    <!-- Single User -->
                                    @forelse($activeUsers as $user)
                                            @php
                                                $devices = $user->activeDevices
                                                                ->pluck('device_check')
                                                                ->unique();
                                            @endphp

                                            <div class="list-group-item active-user-row">

                                                <div class="col-name">
                                                   {{ $user->title }} {{ $user->name }}
                                                </div>

                                                <div class="col-devices">
                                                    @if($devices->contains('web'))
                                                        <i class="fas fa-globe web-icon"></i>
                                                    @endif

                                                    @if($devices->contains('mobile'))
                                                        <i class="fas fa-mobile-alt mobile-icon"></i>
                                                    @endif
                                                </div>

                                                <div class="col-status">
                                                    <span class="status-dot"></span>
                                                </div>

                                            </div>
                                        @empty
                                            <div class="list-group-item text-muted text-center">
                                                No active users
                                            </div>
                                        @endforelse
                                    <!-- repeat users -->
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            @endif

            <!-- /.row -->

        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->



  @endsection

 <script>
    document.addEventListener("DOMContentLoaded", function () {

        const showModal = @json($showModal);
        const isExpired = @json($isExpired);

        const modal = document.getElementById("annualAlertModal");
        const subscribeBtn = document.getElementById("subscribeBtn");
        const cancelBtn = document.getElementById("cancelBtn");
        const modalTitle = document.getElementById("modalTitle");
        const modalMessage = document.getElementById("modalMessage");

        if (showModal && modal) {
            modal.style.display = "block";

            if (isExpired) {
                modalTitle.innerText = "🚨 Annual Subscription Expired";
                modalMessage.innerText = "Your annual subscription has expired. Please renew your subscription to restore full access and continue using our services.";
                cancelBtn.style.display = "none";
                subscribeBtn.innerText = "Subscribe Now";
            }
        }

        if (cancelBtn) {
            cancelBtn.onclick = function () {
                modal.style.display = "none";
            };
        }

        if (subscribeBtn) {
            subscribeBtn.onclick = function () {
                const url = "{{ route('bkash-yearly-payment') }}";
                window.location.href = url;

            };
        }

    });
</script>

