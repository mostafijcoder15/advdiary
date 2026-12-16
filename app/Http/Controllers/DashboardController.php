<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CaseRegistration;
use App\Models\User;
use App\Models\NoticeBoard;
use App\Models\LoginLog;
use DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::check()) {

            $auth_user_id = Auth()->user()->id;
            $carbon = new Carbon;

            // Get client data
            $totalClientData = User::selectRaw('
                    COUNT(*) as total_client,
                    COUNT(CASE WHEN status = 1 THEN 1 END) as approve_client,
                    COUNT(CASE WHEN status = 0 THEN 1 END) as pending_client
                ')
                ->where('user_type', 1)
                ->first();

            // Get case registration data
            $caseCounts = CaseRegistration::selectRaw('
                    COUNT(*) as total_case,
                    COUNT(CASE WHEN status = 1 THEN 1 END) as total_pending_case,
                    COUNT(CASE WHEN status = 2 THEN 1 END) as total_stay,
                    COUNT(CASE WHEN status = 3 THEN 1 END) as total_injunction,
                    COUNT(CASE WHEN status = 4 THEN 1 END) as total_status_quo,
                    COUNT(CASE WHEN status = 5 THEN 1 END) as total_dismissed,
                    COUNT(CASE WHEN status = 6 THEN 1 END) as total_compromise,
                    COUNT(CASE WHEN status = 7 THEN 1 END) as total_judgment,
                    COUNT(CASE WHEN status NOT IN (5,6,7) THEN 1 END) as total_active_case,
                    COUNT(CASE WHEN status IN (5,6,7) THEN 1 END) as total_archive_case
                ')
                ->where('user_id', $auth_user_id)
                ->first();

            $notice_board = NoticeBoard::where('status', 1)->orderBy('position','ASC')->get();

            $notices = $notice_board->pluck('notice')->toArray(); // Get only 'notice' column values

            $noticeString = implode(' ', $notices);


            $activeUsers = User::where('users.user_type', 1)
                    ->where('users.status', 1)
                    ->leftJoinSub(
                        DB::table('login_logs')
                            ->select(
                                'user_id',
                                DB::raw('MAX(login_at) as last_login_at'),
                                DB::raw('MAX(logout_at) as last_logout_at')
                            )
                            ->groupBy('user_id'),
                        'last_logins',
                        'last_logins.user_id',
                        '=',
                        'users.id'
                    )
                    ->whereNotNull('last_login_at')
                    ->whereNull('last_logout_at') // ✅ this now works
                    ->orderByDesc('last_login_at')
                    ->with('activeDevices:id,user_id,device_check')
                    ->select('users.*')
                    ->get();


            $activeUserCount = LoginLog::whereNull('logout_at')
                ->whereIn('user_id', function ($q) {
                    $q->select('id')
                    ->from('users')
                    ->where('user_type', 1)
                    ->where('status', 1);
                })
                ->distinct('user_id')
                ->count('user_id');

            $today = Carbon::today();

            $user = User::where('id', $auth_user_id)
                ->where('user_type', 1)
                ->where('status', 1)
                ->where('new_subscriber_status', 1)
                ->first();

            $showModal = false;
            $isExpired = false;
            $paymentDateText = '';

            if ($user) {

                $paymentDate = Carbon::parse($user->yearly_payment_date);
                //dump($paymentDate);

                $warningStart = $paymentDate->copy()->subDays(5);
               // dd($warningStart);

                // 1. Last 5 days warning
                if ($user->yearly_payment_status == 0 && ($today->between($warningStart, $paymentDate))) {
                    $showModal = true;
                    $isExpired = false;
                    $paymentDateText = $paymentDate->format('F d, Y');
                }

                // 2. Expired (after payment date)
                if ($user->yearly_payment_status == 1) {
                    $showModal = true;
                    $isExpired = true;
                    $paymentDate = '';
                }
            }


            $data=[
                'total_client' => $totalClientData->total_client,
                'approve_client' => $totalClientData->approve_client,
                'pending_client' => $totalClientData->pending_client,
                'total_case' => $caseCounts->total_case,
                'total_active_case' => $caseCounts->total_active_case,
                'total_archive_case' => $caseCounts->total_archive_case,
                'total_pending_case' => $caseCounts->total_pending_case,
                'total_judgment' => $caseCounts->total_judgment,
                'total_stay' => $caseCounts->total_stay,
                'total_injunction' => $caseCounts->total_injunction,
                'total_compromise' => $caseCounts->total_compromise,
                'total_status_quo' => $caseCounts->total_status_quo,
                'total_dismissed' => $caseCounts->total_dismissed,
                'noticeString' => $noticeString,
                'activeUsers' => $activeUsers,
                'activeUserCount' => $activeUserCount,
                'showModal' => $showModal,
                'isExpired' => $isExpired,
                'paymentDateText' => $paymentDateText,
            ];

        return view('admin.index',$data);
        }
        return redirect()->intended('/login');

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
