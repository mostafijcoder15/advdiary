@if($token_comments->count() > 0)
    <div class="chat-container">
        <h4 class="text-center text-bold mb-3">Conversation</h4>

        @foreach($token_comments as $comment)
            @if($comment->type == 'client')
                <!-- Client Message -->
                <div class="d-flex mb-3">
                    <div class="avatar me-2">C</div>
                    <div class="chat-bubble client-msg">
                        @php
                            $token = \DB::table('support_tokens')->where('id', $comment->token_id)->first();
                            $client = \DB::table('users')->where('id', $token->user_id)->first();

                        @endphp
                        <strong>{{ $client->title ?? "" }} {{ $client->name ?? "" }}</strong><br>
                        {{ $comment->token_comment }}
                        @if($comment->attatchment_id)
                        <br>
                            <a href="{{ route('support-token.download_media',['id'=>$comment->attatchment_id,'suffix'=>'support_comment_attachment']) }}" download="download" class="btn btn-info btn-xs" ><i class="fa fa-download" aria-hidden="true"></i> Attatchment
                            </a>
                        @endif
                        <br>
                        <span class="text-danger">{{ Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}</span>
                    </div>
                </div>

            @elseif($comment->type == 'admin')
                <!-- Admin Message -->
                <div class="d-flex justify-content-end mb-3">
                    <div class="chat-bubble admin-msg text-end">
                        <strong>Admin</strong><br>
                        {{ $comment->token_comment }}
                        @if($comment->attatchment_id)
                        <br>
                            <a href="{{ route('support-token.download_media',['id'=>$comment->attatchment_id,'suffix'=>'support_comment_attachment']) }}" download="download" class="btn btn-info btn-xs" ><i class="fa fa-download" aria-hidden="true"></i> Attatchment
                            </a>
                        @endif
                        <br>
                        <span class="text-white">{{ Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}</span>
                    </div>
                    <div class="avatar ms-2 bg-admin">AD</div>
                </div>
            @endif
        @endforeach
    </div>
@endif

