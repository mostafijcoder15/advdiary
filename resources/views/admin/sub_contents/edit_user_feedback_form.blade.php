<form class="form_submit" action="{{ route('modal-post',['name'=>'update_user_feedback']) }}" method="POST" enctype="multipart/form-data">
    {{ csrf_field() }}
    <input type="hidden" name="edit_id" value="{{ $editFeedback->id }}">

    <div class="row">
        <div class="col-md-12">
            <div class="mb-3">
                <label class="form-label">Feedback</label>
                <div class="form-icon position-relative">
                    <textarea class="form-control" name="feedback" id="feedback" rows="2">{{ $editFeedback->feedback }}</textarea>
                </div>
            </div>
        </div> 
        <div class="col-md-12">
            <div class="mt-2 text-center">
                <span class="btn clear-btn" style="font-size: 13px; height: auto; width: auto; margin: 0px;">
                    Cancel
                </span>
                <button type="submit" class="btn btn1" style="padding: 5px 18px;">
                    {{ __('Update') }}
                </button>
            </div>
        </div>
    </div>
</form>
<script>

    $(function(){ 

        $('.form_submit').on('submit', function(event){ 
            event.preventDefault(); 
            var self = $(this); 
            ajax_form(self, function(self){  
                fetch_sub_content(
                    '#feedback_list',"{{ route('sub-content', ['name'=>'user_feedback_list','user_id'=>$editFeedback->user_id]) }}"
                );
            });
        });

        $(".clear-btn").click(function(){
            fetch_sub_content(
                '#feedback_list',"{{ route('sub-content', ['name'=>'user_feedback_list','user_id'=>$editFeedback->user_id]) }}"
            );
        });
    });
</script>