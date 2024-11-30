@extends('admin.layouts.master')
@section('title','Endrosement Post')
@section('content')
<div class="container-fluid middle-content dashboard-content">
                <div class="page-title">
                    <h2 class="mobile-hide"><i class="bi bi-copy"></i>Endrosement Post</h2>
                    
                </div>
                <div class="current-notifications">
                    <h3>   <a href=""><button class="primary-btn blue-button"><i class="bi bi-arrow-clockwise"></i>Refresh</button></h3></a>
                    <ul class="notification-list">
                    @foreach($endrosementposts as $_postendrose)
                        <li id="delete-{{$_postendrose->id}}">
                            <img class="" src="../images/person1.png"/>
                            <div>
                                <b>{{$_postendrose->SkillCategory->name}} Position: {{$_postendrose->post->short_description}}</b>
                                <p> {{$_postendrose->post->location}}</p>
                            </div> 
                            <div class="not-time comment-buttons">
                            <a href="{{route('endrosement-post.show',$_postendrose->post_id)}}"><button class="blue-border-btn primary-btn"><i class="bi bi-eye-fill"></i>View</button></a>
                                @if($_postendrose->like && $_postendrose->like->user_id == Auth::user()->id)
                                    @if($_postendrose->like->endorsement_id == $_postendrose->id)
                                    <form method="POST" action="{{ route('endrosement-post.destroy', $_postendrose->id) }}">
                                    @csrf
                                    @method("DELETE")
                                    <button class="blue-border-btn primary-btn"><i class="bi bi bi-hand-thumbs-up-fill" type="submit"></i>Like</button>
                                    </form>
                                    
                                    @endif
                                    @else
                                    <a href="{{route('like-endorse',$_postendrose->id)}}"><button class="grey-border-btn primary-btn"><i class="bi bi bi-hand-thumbs-up"></i>Like</button></a>
                                @endif
                                
                                <a href="{{Route('comment',$_postendrose->post_id)}}"><button class="grey-border-btn primary-btn"><i class="bi  bi-chat-fill"></i>Comment </button></a>
                                @if($_postendrose->status == 1)
                                <button class="blue-border-btn primary-btn"><i class="bi bi-person-check-fill"></i>Endrosed</button>
                                @else
                                <button class="blue-border-btn primary-btn" onclick="endroseRecord({{$_postendrose->id}})" id="endrose"><i class="bi bi-person-check-fill"></i>Endorse</button>
                                @endif
                            </div>   
                        </li>
                        @endforeach
                       
                    </ul>  
                </div>
                
                                 
          
                </div> 
@endsection
@section('script')
<script type="text/javascript">

function endroseRecord(id) {
    if (id) {
        Swal.fire({
            text: "{{ __('Are you sure you want to endrose ?') }}",
            icon: "warning",
            showCancelButton: !0,
            buttonsStyling: !1,
            confirmButtonText: "Yes, Endrose!",
            cancelButtonText: "No, Cancel",
            customClass: {
                confirmButton: "btn fw-bold btn-danger",
                cancelButton: "btn fw-bold btn-secondary",
            },
        }).then((result) => {
            if (result.isConfirmed) {
                var url = "{{ route('endrosement-post.endrose') }}";
                $.ajax({
                    headers: {
                        "X-CSRF-Token": "{{ csrf_token() }}",
                    },
                    url: url,
                    type: "POST",
                    data: {id:id},
                    success: function(response) {
                        $('#endrose').removeAttr('onclick');
                        $('#endrose').text("Endrosed"); 
                        if (response.status==true) {
                            Swal.fire("Done!", "Endrosed Successfully.", "success");
                           
                        } else {
                            Swal.fire("Error!", "This cannot be Endrosed",
                                "error");
                        }
                    },
                    error: function(xhr, ajaxOptions, thrownError) {
                        Swal.fire("Error!", "Error, Please Try Again", "error");
                    }
                });
            }
        });
    }
}

</script>
@endsection
