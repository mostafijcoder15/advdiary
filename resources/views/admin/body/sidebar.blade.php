@php
    $prefix = Request::route()->getPrefix();
    $route = Route::current()->getName();
    $convertroute = explode('.',$route);


@endphp

<style>
   .brand-text {
    padding-left: 20px;
    display: inline-block;
    animation: fadeOpacity 2s infinite alternate;
    font-size: 1.6rem;
    color:navy;
}

@keyframes fadeOpacity {
    from { opacity: 0.5; }
    to { opacity: 1; }
}
</style>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{url('/dashboard')}}" class="brand-link" style="background-color: #f8f9fa; color: #141639;">
      {{-- <img src="{{asset('dist/img/AdminLTELogo.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> --}}
      <span class="brand-text font-weight-bold animated-bounce" style="padding-left:20px; ">Advocate's Diary</span>
    </a>

 @php
     $user_img = Auth()->user()->user_image;
  @endphp
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      {{-- <div class="user-panel mt-3 pb-3 mb-3 d-flex"> --}}
        <!--<div class="image">-->
        <!--  <img src="{{asset($user_img?$user_img:'dist/img/user2-160x160.jpg')}}" class="img-circle elevation-2" alt="User Image">-->
        <!--</div>-->
        {{-- <div class="info">
          <a href="{{url('/dashboard')}}" class="d-block">
            @if(Auth()->user()->user_type)
         &nbsp; <span> {{Auth()->user()?Auth()->user()->name:''}}</span>
        @else
         &nbsp; <span> {{Auth()->user()?Auth()->user()->house_name:''}}</span>
        @endif
          </a>
        </div> --}}
      {{-- </div> --}}

      <!-- SidebarSearch Form -->
      {{-- <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search here..." aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div> --}}

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
            @if(Auth()->user()->user_type == 1 || Auth()->user()->user_type == 2)
            <li class="nav-item"> <!--menu-open-->
              <a href="{{url('/dashboard')}}" class="nav-link {{$convertroute[0] == 'dashboard' ? 'active' : '' }}">
                <i class="nav-icon fas fa-home"></i>
                <p>
                  <!--ড্যাশবোর্ড-->  Dashboard
                </p>
              </a>
            </li>
            @endif

          @if(Auth()->user()->user_type == 1)
            <li class="nav-item">
            <a href="{{url('dashboard/case')}}" class="nav-link {{active([url('dashboard/case'), url('dashboard/case-list/pending'),url('dashboard/case-list/judgment'),url('dashboard/case-list/stay'),url('dashboard/case-list/compromise'),url('dashboard/case-list/injunction'),url('dashboard/case-list/dismissed'),url('dashboard/case-list/status-quo')])}}">
                <i class="nav-icon fas fa-list"></i>
                <p>
                  <!--Case--> Case
                </p>
              </a>
            </li>

            <li class="nav-item">
                <a href="{{url('dashboard/archived-case-list')}}" class="nav-link {{ active(url('dashboard/archived-case-list')) }}">
                    <i class="nav-icon fas fa-archive"></i>
                    <p>
                    Archived
                    </p>
                </a>
            </li>
            <li class="nav-item">
            <a href="{{route('cort.report')}}" class="nav-link {{$route == 'cort.report' ? 'active' : '' }}">
                <i class="nav-icon fas fa-file"></i>
                <p>
                  <!--Case--> Report
                </p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{route('case.payment-report')}}" class="nav-link {{$route == 'case.payment-report' ? 'active' : '' }}">
                  <i class="nav-icon fas fa-money-bill"></i>
                  <p>
                    Payment Report
                  </p>
              </a>
          </li>

            <li class="nav-item">
                <a href="{{route('case.adv-case-category')}}" class="nav-link {{$route == 'case.adv-case-category' ? 'active' : '' }}">
                    <i class="nav-icon fas fa-cog"></i>
                    <p>
                      <!--ক্লায়েন্ট রিপোর্ট-->  Case Category
                    </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{route('court-details')}}" class="nav-link {{$route == 'court-details' ? 'active' : '' }}">
                    <i class="nav-icon fas fa-balance-scale"></i>
                    <p>
                      <!--ক্লায়েন্ট রিপোর্ট-->  Court Settings
                    </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{route('case.fixed-for-step')}}" class="nav-link {{$route == 'case.fixed-for-step' ? 'active' : '' }}">
                    <i class="nav-icon fas fa-balance-scale"></i>
                    <p>
                      <!--ক্লায়েন্ট রিপোর্ট-->  Fixed For/Step
                    </p>
                </a>
            </li>

             {{-- <li class="nav-item">
              <a href="{{route('case.faq-support')}}" class="nav-link {{$route == 'case.faq-support' ? 'active' : '' }}">
                <i class="nav-icon fas fa-scroll"></i>
                <p>
                  FAQ & Support
                </p>
              </a>
            </li> --}}

            <li class="nav-item">
              <a href="{{route('client.support-token')}}" class="nav-link {{$route == 'client.support-token' ? 'active' : '' }}">
                  <i class="nav-icon fas fa-ticket-alt"></i>
                  <p>
                    Support Token
                    <span id="support_badge_user" class="badge badge-pill badge-danger" style="font-size: 10px; display:{{ $client_token_comment_count > 0 ? 'inline-block':'none' }};">{{ $client_token_comment_count }}</span>
                  </p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{route('case.faq-support')}}" class="nav-link {{ request()->routeIs('case.faq-support','case.terms-and-condition','case.return-policy') ? 'active'  : '' }}">
                <i class="nav-icon fas fa-lock"></i>
                <p>
                  Privacy & Policy
                </p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{route('case.features')}}" class="nav-link {{ request()->routeIs('case.features') ? 'active'  : '' }}">
                <i class="nav-icon fas fa-lock"></i>
                <p>
                  User Guide
                </p>
              </a>
            </li>

             <li class="nav-item">
                <a href="{{route('client.video-tutorials')}}" class="nav-link {{$route == 'client.video-tutorials' ? 'active' : '' }}">
                  <i class="nav-icon fas fa-play-circle"></i>
                  <p>
                    Video Tutorials
                  </p>
                </a>
              </li>

            <!-- <li class="nav-item">
            <a href="" class="nav-link">
                <i class="nav-icon fas fa-sms"></i>
                <p>
                   Send SMS
                </p>
              </a>

            </li> -->

          @endif


          @if(Auth()->user()->user_type == 2)

          @if(admin_has_permission('Client'))
            <li class="nav-item">
                <a href="{{route('advocate.index')}}" class="nav-link {{active([url('dashboard/advocate'),url('dashboard/active-advocate'),url('dashboard/inactive-advocate')]) }}">
                <i class="nav-icon fas fa-users"></i>
                    <p>
                        <!--ক্লায়েন্ট-->  Client
                    </p>
                </a>
            </li>
          @endif
          @if(admin_has_permission('Reference user'))
            <li class="nav-item">
                <a href="{{route('user.index')}}" class="nav-link {{$convertroute[0] == 'user' ? 'active' : '' }}">
                <i class="nav-icon fas fa-users"></i>
                <p>
                    <!--রেফারেন্স ইউজার-->  Referance User
                </p>
                </a>

            </li>
          @endif
          @if(admin_has_permission('Role & Permission'))
            <li class="nav-item">
            <a href="{{route('role.roles')}}" class="nav-link {{ request()->routeIs('role.index','role.roles','role.permissions') ? 'active' : '' }}">
                <i class="nav-icon fas fa-key"></i>
                <p>
                    Role & Permission
                </p>
                </a>

            </li>
          @endif
          @if(admin_has_permission('Report'))
            <li class="nav-item">
                <a href="{{route('cort.report')}}" class="nav-link {{request()->routeIs('cort.report', 'client.report','case.case_filter_report') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-file"></i>
                    <p>
                    <!--রিপোর্ট (কোর্ট)-->   Reports
                    </p>
                </a>

            </li>
          @endif
          @if(admin_has_permission('Report-Referance User'))
            <li class="nav-item">
                <a href="{{route('referenceuser.report')}}" class="nav-link {{$route == 'referenceuser.report' ? 'active' : '' }}">
                    <i class="nav-icon fas fa-user"></i>
                    <p>
                    <!--রিপোর্ট (রেফারেন্স ইউজার)-->   Report-Referance User
                    </p>
                </a>

            </li>
          @endif

          {{-- <li class="nav-item">
            <a href="{{route('client.report')}}" class="nav-link {{$route == 'client.report' ? 'active' : '' }}">
                <i class="nav-icon fas fa-file"></i>
                <p>
                  <!--ক্লায়েন্ট রিপোর্ট-->  Client Report
                </p>
              </a>
            </li> --}}
            @if(admin_has_permission('Settings'))
            <li class="nav-item">
                <a href="{{ route('client.client-category') }}"
                  class="nav-link {{ request()->routeIs('client.client-category', 'case.case-category','case.status-setting','case.fixed-for-step') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-cog"></i>
                    <p>Settings</p>
                </a>
            </li>
            @endif
          {{-- <li class="nav-item">
            <a href="{{route('client.client-category')}}" class="nav-link {{$route == 'client.client-category' ? 'active' : '' }}">
                <i class="nav-icon fas fa-cog"></i>
                <p>
                  <!--ক্লায়েন্ট রিপোর্ট-->  Settings
                </p>
              </a>
            </li> --}}
          {{-- <li class="nav-item">
            <a href="{{route('case.case-category')}}" class="nav-link {{$route == 'case.case-category' ? 'active' : '' }}">
                <i class="nav-icon fas fa-cog"></i>
                <p>
                  <!--ক্লায়েন্ট রিপোর্ট-->  Case Category
                </p>
              </a>
            </li> --}}

            {{-- <li class="nav-item">
                <a href="{{route('case.status-setting')}}" class="nav-link {{$route == 'case.status-setting' ? 'active' : '' }}">
                    <i class="nav-icon fas fa-cog"></i>
                    <p>
                      <!--ক্লায়েন্ট রিপোর্ট-->  Status Setting
                    </p>
                  </a>
                </li> --}}

                {{-- <li class="nav-item">
                    <a href="{{route('case.fixed-for-step')}}" class="nav-link {{$route == 'case.fixed-for-step' ? 'active' : '' }}">
                        <i class="nav-icon fas fa-balance-scale"></i>
                        <p>
                          <!--ক্লায়েন্ট রিপোর্ট-->  Fixed For/Step
                        </p>
                    </a>
                </li> --}}
                @if(admin_has_permission('Package'))
                    <li class="nav-item">
                    <a href="{{route('case.package')}}" class="nav-link {{$route == 'case.package' ? 'active' : '' }}">
                        <i class="nav-icon fas fa-list"></i>
                        <p>
                        Package
                        </p>
                    </a>
                    </li>
                @endif


                @if(admin_has_permission('Support Token'))
                    <li class="nav-item">
                        <a href="{{route('client.support-token')}}" class="nav-link {{$route == 'client.support-token' ? 'active' : '' }}">
                            <i class="nav-icon fas fa-ticket-alt"></i>
                            <p>
                            Support Token

                            <span id="support_badge_admin" class="badge badge-pill badge-danger" style="font-size: 10px; display:{{ $admin_token_comment_count > 0 ? 'inline-block':'none' }};">{{ $admin_token_comment_count }}</span>

                            </p>
                        </a>
                    </li>
                 @endif

                 <li class="nav-item">
                    <a href="{{route('token.support-token-reply')}}" class="nav-link {{$route == 'token.support-token-reply' ? 'active' : '' }}">
                        <i class="nav-icon fas fa-reply"></i>
                        <p>
                        Support Token Reply
                        </p>
                    </a>
                </li>
                 @if(admin_has_permission('Notice Board'))
                    <li class="nav-item">
                        <a href="{{route('client.notice-board')}}" class="nav-link {{$route == 'client.notice-board' ? 'active' : '' }}">
                            <i class="nav-icon fas fa-bullhorn"></i>
                            <p>
                            Notice Board
                            </p>
                        </a>
                    </li>
                 @endif
                 @if(auth()->user() && (int) auth()->user()->user_type === 2)
                    <li class="nav-item">
                        <a href="{{route('admin.push-notification')}}" class="nav-link {{$route == 'admin.push-notification' ? 'active' : '' }}">
                            <i class="nav-icon fas fa-bell"></i>
                            <p>
                            Push Notification
                            </p>
                        </a>
                    </li>
                 @endif
                @if(admin_has_permission('Privacy & Policy'))
                    <li class="nav-item">
                    <a href="{{route('case.faq-support')}}" class="nav-link {{ request()->routeIs('case.faq-support','case.terms-and-condition','case.return-policy','case.features') ? 'active'  : '' }}">
                        <i class="nav-icon fas fa-lock"></i>
                        <p>
                        Privacy & Policy
                        </p>
                    </a>
                    </li>
                @endif
                @if(admin_has_permission('Video Tutorials'))
                    <li class="nav-item">
                    <a href="{{route('client.video-tutorials')}}" class="nav-link {{$route == 'client.video-tutorials' ? 'active' : '' }}">
                        <i class="nav-icon fas fa-play-circle"></i>
                        <p>
                        Video Tutorials
                        </p>
                    </a>
                    </li>
                @endif
                @if(admin_has_permission('Thana List'))
                    <li class="nav-item">
                    <a href="{{route('client.thana-list')}}" class="nav-link {{$route == 'client.thana-list' ? 'active' : '' }}">
                        <i class="nav-icon fas fa-landmark"></i>
                        <p>
                        Thana List
                        </p>
                    </a>
                    </li>
                @endif
                @if(admin_has_permission('Payment Report'))
                    <li class="nav-item">
                    <a href="{{route('case.payment-report')}}" class="nav-link {{$route == 'case.payment-report' ? 'active' : '' }}">
                        <i class="nav-icon fas fa-money-bill"></i>
                        <p>
                            Payment Report
                        </p>
                        </a>

                    </li>
                @endif
                @if(admin_has_permission('Books'))
                <li class="nav-item">
                    <a href="{{route('books.index')}}" class="nav-link {{$route == 'books.index' ? 'active' : '' }}">
                        <i class="nav-icon fas fa-book"></i>
                        <p>
                        Books
                        </p>
                    </a>
                </li>
                @endif
                @if(admin_has_permission('Crud Logs'))
                    <li class="nav-item">
                        <a href="{{route('crud-logs')}}" class="nav-link {{$route == 'crud-logs' ? 'active' : '' }}">
                            <i class="nav-icon fas fa-plus"></i>
                            <p>
                            Crud Logs
                            </p>
                        </a>
                    </li>
                @endif
                @if(admin_has_permission('Login Logs'))
                    <li class="nav-item">
                        <a href="{{route('login-logs')}}" class="nav-link {{$route == 'login-logs' ? 'active' : '' }}">
                            <i class="nav-icon fas fa-clipboard"></i>
                            <p>
                            Login Logs
                            </p>
                        </a>
                    </li>
                @endif


        @endif

        @if(Auth()->user()->user_type == 4)
             <li class="nav-item">
          <a href="{{route('user.index')}}" class="nav-link {{$convertroute[0] == 'user' ? 'active' : '' }}">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                <!--Advocate--> Client
              </p>
            </a>

          </li>
        @endif



          <!-- <li class="nav-item">
            <a href="#" class="nav-link {{$convertroute[0] == 'case' ? 'active' : '' }}">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                Case
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview menu_open">

              <li class="nav-item">
                <a href="{{route('case.index')}}" class="nav-link {{$convertroute[0] == 'case' ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Case</p>
                </a>
              </li>
            </ul>
          </li> -->




        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
