@extends('admin.master')

  <style>
    body {
      background-color: #f8f9fa;
    }
    .comment-box {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      padding: 20px;
    }

    .chat-container {
      max-width: 100%;
      margin: 30px auto;
      border: 1px solid #dee2e6;
      border-radius: 15px;
      background: #fff;
      padding: 15px;
      height: 500px;
      overflow-y: auto;
    }
    .chat-bubble {
      padding: 10px 15px;
      border-radius: 20px;
      width: 80%;
      word-wrap: break-word;
    }
    .client-msg {
      background: #f1f0f0;
      color: #000;
      border-bottom-left-radius: 0;
    }
    .admin-msg {
      background: #7674e4;
      color: #fff;
      border-bottom-right-radius: 0;
    }
    .avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #6c757d;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
    }
    .bg-admin{
        background-color: #7674e4 !important;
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
            <div class="col-md-12 bg-white p-2">
                <div class="row d-flex">
                    <div class="col-md-8 page_title">
                        <h4 class=" mb-3" style="font-weight:bold !important; margin: 0px; color: #141639c4;"> Token No <span class="text-danger text-bold">#{{ $token->token_no }}</span></h4>
                    </div>
                        <div class="col-md-4 text-right">
                            {{-- <span class="btn btn2 open_modal_page" data-url="{{route('modal-get',['name'=>'add_support_token'])}}" data-title="Add Support Token" style="font-size: 12px; font-weight: 600;">Add Support Token</span> --}}
                        </div>
                </div>
                <div class="container py-2">
                    <div class="comment-box">
                        <div class="card-header">
                             <h3><i class="fa fa-exclamation-circle mr-2" aria-hidden="true"></i>Issue </h3>
                        </div>
                        <div class="card-body">
                            <h6><span class="font-bold text-primary">{{ $token->added_by->title ?? "" }} {{ $token->added_by->name ?? "" }}</span></h6>
                            <p class="ticket_description">
                                {{ $token->token }}
                            </p>
                            @if($token->attatchment_id)
                                <a href="{{ route('support-token.download_media',['id'=>$token->attatchment_id,'suffix'=>'support_token']) }}" download="download" class="btn btn-success btn-xs" ><i class="fa fa-download" aria-hidden="true"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="container py-4">
                    <div class="comment-box">
                        <!-- Comment Form -->
                        <form method="POST" action="{{ route('modal-post',['name'=>'add_support_token_comment','id'=>$token->id]) }}" class="comment-form" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="commentText" class="form-label">Write a Comment</label>
                                <textarea class="form-control" id="commentText" rows="3"  name="token_comment" placeholder="Type your comment..."></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="fileUpload" class="form-label">Upload File</label>
                                <input class="form-control" type="file" name="attatchment_file" id="fileUpload">
                            </div>
                            <button class="btn btn2 submit_button">Post Comment</button>
                        </form>
                    </div>

                    <div id="comment_list"></div>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    $(function(){
        $(".comment-form").on('submit',function(e){
            e.preventDefault();
            var self = $(this);
            ajax_form(self, function(self){
                self.find('textarea').val('');
                fetch_sub_content(
                    '#comment_list',"{{ route('sub-content', ['name'=>'token_comment_list','token_id'=>$token->id]) }}"
                );
            });
        });

        fetch_sub_content(
            '#comment_list',"{{ route('sub-content', ['name'=>'token_comment_list','token_id'=>$token->id]) }}"
        );
    });
</script>
@endpush
