@extends('admin.layouts.master')
@section('title','Endrosement Post')
@section('content')
<div class="container-fluid middle-content dashboard-content">
                <div class="page-title">
                    <h2 class="mobile-hide"><i class="bi bi-bell-title"></i>Endrosement Post</h2>
                    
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
                            <div class="not-time">
                                @if($_postendrose->like)
                                    @if($_postendrose->like->endorsement_id == $_postendrose->id)
                                    <form method="POST" action="{{ route('endrosement-post.destroy', $_postendrose->id) }}">
                                    @csrf
                                    @method("DELETE")
                                    <button class="red-border-btn primary-btn"><i class="bi bi bi-hand-thumbs-down-fill" type="submit"></i>Disike</button>
                                    </form>
                                    
                                    @endif
                                    @else
                                    <a href="{{route('like-endorse',$_postendrose->id)}}"><button class="blue-border-btn primary-btn"><i class="bi bi bi-hand-thumbs-up-fill"></i>Like</button></a>
                                @endif
                                
                                <a href="{{Route('comment',$_postendrose->post_id)}}"><button class="grey-border-btn primary-btn"><i class="bi  bi-chat-fill"></i>Comment </button></a>
                                <button class="blue-border-btn primary-btn"><i class="bi bi-person-check-fill"></i>Endorse</button>
                            </div>   
                        </li>
                        @endforeach
                       
                    </ul>  
                </div>
                
                                 
          
                </div> 
@endsection
@section('script')
<script type="text/javascript">



</script>
@endsection
