<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\SupportToken;
use App\Models\NoticeBoard;
use App\Models\VideoTutorial;
use App\Models\District;
use App\Models\FaqSupport;
use App\Models\TermsCondition;
use App\Models\ReturnPolicy;
use App\Models\CrudLog;
use App\Models\LoginLog;
use App\Models\SupportTokenReply;



class SupportTokenController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //$request->flash();
        $user = Auth::user();
        $carbon=new \Carbon\Carbon;

        if($user->user_type == 2){
            $support_token = SupportToken::orderBy('id','desc')->paginate(50);
        }elseif($user->user_type == 1){
            $support_token = SupportToken::where('user_id',$user->id)->orderBy('id','desc')->paginate(50);
        }

        $page_sl=new \App\Helpers\PageSL($support_token);

        $data =[
            'support_token'=>$support_token,
            'page_sl'=>$page_sl,
            'user'=>$user
        ];
        return view('admin.support_token.list',$data);
    }

    public function supportTokenDownloadMedia($id, $suffix){
        return download_media($id, $suffix);
   }

   public function details($id){
    $data['token'] = SupportToken::find($id);
    return view('admin.support_token.details',$data);
   }


   public function replyToken()
    {

        $user = Auth::user();
        $support_token_reply = SupportTokenReply::where('status', 1)->orderBy('id','desc')->paginate(10);
        $page_sl=new \App\Helpers\PageSL($support_token_reply);

        $data =[
            'support_token_reply'=>$support_token_reply,
            'page_sl'=>$page_sl,
            'user'=>$user
        ];
        return view('admin.support_token.token_reply_list',$data);
    }


   public function noticeBoard(Request $request)
    {
        //$request->flash();
        $carbon=new \Carbon\Carbon;

        $notice_board = NoticeBoard::orderBy('position','ASC')->paginate(50);
        $page_sl=new \App\Helpers\PageSL($notice_board);

        $data =[
            'notice_board'=>$notice_board,
            'page_sl'=>$page_sl,
        ];
        return view('admin.notice_board.list',$data);
    }


    public function videoTutorials(){
        $data['videos'] = VideoTutorial::where('status',1)
                ->orderBy('created_at','desc')
                ->get();
        return view('admin.video_tutorials.list',$data);
    }

    public function thanaList(){
        $districts = District::with('thanas')->orderBy('name','asc')->paginate(10);
         return view('admin.thana_list.list', compact('districts'));
    }



    public function faqSupport()
   {
       $data['faqSupport'] = FaqSupport::first();
       return view('admin.faq_support.list',$data);
   }



    public function termsCondition()
   {
       $data['terms_condition'] = \DB::table('terms_conditions')->first();
       return view('admin.terms_condition.list',$data);
   }


    public function returnPolicy()
   {
       $data['return_policy'] = \DB::table('return_policies')->first();
       return view('admin.return_policy.list',$data);
   }

    public function features()
   {
       $data['features'] = \DB::table('features')->first();
       return view('admin.features.list',$data);
   }


   public function crudLogDetails(Request $request)
    {
        //$request->flash();
        $user = Auth::user();
        $carbon=new \Carbon\Carbon;

        $logs = CrudLog::orderBy('id','desc')->paginate(50);

        $page_sl=new \App\Helpers\PageSL($logs);

        $data =[
            'logs'=>$logs,
            'page_sl'=>$page_sl,
            'user'=>$user
        ];
        return view('admin.crud_log.list',$data);
    }

   public function LoginDetails(Request $request)
    {
        //$request->flash();
        $user = Auth::user();
        $carbon=new \Carbon\Carbon;

        $logs = LoginLog::orderBy('id','desc')->paginate(50);

        $page_sl=new \App\Helpers\PageSL($logs);

        $data =[
            'logs'=>$logs,
            'page_sl'=>$page_sl,
            'user'=>$user
        ];
        return view('admin.login_log.list',$data);
    }

}
