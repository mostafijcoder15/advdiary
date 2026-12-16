@if($feedbacks->isNotEmpty())
<table class="table table-bordered mt-3">
    <thead style="background-color: #46399347;color:#463993; font-size: 14px;">
        <tr>
            <th scope="col">S.No</th>
            <th scope="col">Feedback</th>
            <th scope="col">Date</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($feedbacks as $key => $feedback)
        <tr style="font-size: 12px;">
            <td>{{ $key+1 }}</td>
            <td>{{ $feedback->feedback }}</td>
            <td>{{ $feedback->created_at->format('d-m-Y') }}</td>
            <td>
                <span class="btn btn-sm btn-info edit_feedback"  data-id="{{ $feedback->id }}"><i class="fa fa-edit"></i></span>
                <span class="btn btn-sm btn-danger delete_feedback" data-id="{{$feedback->id }}" data-user="{{ $feedback->user_id }}"><i class="fa fa-trash"></i></span>
            </td>
        </tr>
        @php 
            $edit_cls_name = "edit_cls_".$feedback->id;
        @endphp
        <tr class="edit_data {{$edit_cls_name}} d-none">
            <td colspan="4">
                <div class="edit_user_feedback_form"></div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

<script>
    $(function(){

        $('.edit_feedback').on('click', function(){  

            $('.edit_user_feedback_form').empty();
            var self = $(this);
            var id = self.attr("data-id"); 
            var edit_cls = "edit_cls_"+id; 
            $('.edit_data').addClass('d-none'); 
            $("."+edit_cls).removeClass('d-none'); 
            var edit_user_feedback_form = self.closest('tbody').find('.edit_user_feedback_form');

            fetch_sub_content(
                edit_user_feedback_form,
                "{!! route('sub-content', ['name'=>'edit_user_feedback_form']) !!}?edit_id="+id
            );                   
        });
        
        $('.delete_feedback').on('click', function(){
            var id = $(this).attr("data-id");
            var user_id = $(this).attr("data-user");
            var form_data={
                _token: "{{ csrf_token() }}",
                delete_id: id,
            }
            Swal.fire({
                title: "Are you sure?",
                text: "You will not be able to recover this data!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                cancelButtonClass: "btn-info",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "No, cancel!",

            }).then((result) => {

                if(result.isConfirmed){
                    $.post("{{ route('modal-post', ['name'=>'delete_user_feedback']) }}",form_data
                    ).done(function(res){
                        pop_up_msg(res.msg);
                       fetch_sub_content(
                            '#feedback_list',"{{ route('sub-content', ['name'=>'user_feedback_list',]) }}?user_id=" + user_id
                        );
                    }).fail(function(err){
                        pop_up_msg(err_msg(err), 'error');
                    });
                }
            });

        });
    });
</script>