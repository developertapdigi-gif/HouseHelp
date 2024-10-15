<?php
namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Traits\FileUploadTrait;
use App\Http\Resources\{PostResource,PostCollection,UserResource,GalleryResource,SkillResource,CommentResource};
use App\Models\{Post,PostGallery,PostComment,PostLike};
class PostController extends BaseController
{
	use FileUploadTrait;
    public function getListing(Request $request)
    { 
        $pageSize  = $request->page_size ?? 20;  
        $condition = 'id>0';  
        if($request->author_id){
        	$condition .= ' and author_id='.$request->author_id;
        }    
        $posts   = Post::query()
        			->whereRaw($condition)
        			->orderBy('id','desc')
        			->paginate($pageSize);
        return new PostCollection($posts);
    }
    /*
    * Add new comment 
    */
    public function addPostComment(Request $request){
        $validator = Validator::make($request->all(), [
            'post_id' => 'required',
            'comment' => 'required',
            'parent_id' => 'nullable',
        ]);
        if ($validator->fails()) {
            return $this->responseApi([], false,$validator->messages()->first(), 417);
        } else {
            $user       = $request->user();  
            $inputs     = $request->all();
            $inputs['user_id']  = $user->id;
            $comment    = PostComment::create($inputs);    
            return $this->responseApi($comment, true, 'Comment added Successfully', 200);
        }
    }

    /*
    * 
    * 
    */
    public function postLikeDislike(Request $request){
        $validator = Validator::make($request->all(), [
            'post_id' => 'required',
            'type' =>['required', 'integer', 'between:1,2'],
        ],[
            'type.between'=>'Type field must be 1 or 2'
        ]);
        if ($validator->fails()) {
            return $this->responseApi([], false,$validator->messages()->first(), 417);
        } else {
            $user       = $request->user();  
            $isExists   = PostLike::where('user_id',$user->id)
                        ->where('type',$request->type)
                        ->where('post_id',$request->post_id)
                        ->first();
            if($isExists){
                $isExists->delete();
            }                        
            $typeText = [
                1=>'Like',
                2=>'Dislike'
            ];
            $inputs     = $request->all();
            $inputs['user_id']  = $user->id;
            $comment    = PostLike::create($inputs);    
            return $this->responseApi($comment, true, $typeText[$request->type].' added Successfully', 200);
            
        }
    }
    /*
        show post details
    */
     public function showPost(Request $request,$id){
        $user       = $request->user();  
        $post       = Post::findOrFail($id);
        $comments   = $post->comments;
        $likes      = $post->likes;
        $postDetail = [
            'id'=>$post->id,
            'title'=>$post->title,
            'location'=>$post->location,
            'content'=>$post->content,
            'skill_id'=>new SkillResource($post->SkillCategory),
            'post_type'=>$post->post_type,
            'status'=>$post->status,
            'created_at'=>$post->created_at,
            'comment_count'=>$comments->count(),
            'like_count'=>$likes->count(),
            'author'=>new UserResource($post->author),
            'galleries'=>GalleryResource::collection($post->gallery),
            'likes'=>$likes,
            'comments'=>CommentResource::collection($comments),
        ];;
        return $this->responseApi($postDetail, true,'Post fetched Successfully', 200);
     }   
    /*
        * Add New Post
    */
    public function savePost(Request $request)
    {
    	$validator = Validator::make($request->all(), [
            'title' => 'required',
            'content' => 'required',
            'location' => 'required',
            'status' => 'required',
            'skill_id' => ['required','exists:skill_categories,id'],
            'users' => 'nullable',
            'image.*' => 'nullable|mimes:png,jpeg,jpg|max:2048',
            'video' => 'nullable|mimes:mp4,mpeg,mpkg|max:10240',
        ], 
        [
            'skill_id.required' => 'Please select skill',
            'skill_id.exists' => 'Please select valid skill',
            'image.*.mimes' => 'Gallery image must be a image',
            'image.*.max' => 'Image should be 2 MB max.',
            'video.*.max' => 'Video should be 10 MB max.',
        ]);
        if ($validator->fails()) {
            return $this->responseApi([], false,$validator->messages()->first(), 417);
        } else {
        	$user 		= $request->user();  
        	$inputs 	= $request->all();
        	$inputs['author_id'] 	= $user->id;
        	$post = Post::create($inputs);     	
        	if($request->file('image')){
        		$images = $request->file('image');
        		foreach($images as $_file)
        		{
	    		  	$file_path = $this->ImageUpload($_file, 'uploads/uploads/gallery/');	
	    		  	PostGallery::create([
	    		  		'path'=>$file_path,
	    		  		'type'=>1,
	    		  		'post_id'=>$post->id,
	    		  	]);           
            	}
        	}
        	if($request->file('video')){
        		$video 	   = $request->file('video');
        		$file_path = $this->ImageUpload($video, 'uploads/uploads/gallery/');	
    		  	PostGallery::create([
    		  		'path'=>$file_path,
    		  		'type'=>2,
    		  		'post_id'=>$post->id,
    		  	]);  
        	}
        	return $this->responseApi(PostResource::make($post), true, 'Post added Successfully', 200);
        }
    }

    public function updatePost(Request $request,$id)
    {
    	$user = $request->user();
    	$post = Post::where('id',$id)->where('author_id',$user->id)->first();
        if(!$post){           
            return $this->responseApi([], false,"Invalid Post", 417);
        }
    	$validator = Validator::make($request->all(), [
            'title' => 'required',
            'content' => 'required',
            'location' => 'required',
            'status' => 'required',
            'skill_id' => ['required','exists:skill_categories,id'],
            'users' => 'nullable',
            'image.*' => 'nullable|mimes:png,jpeg,jpg|max:2048',
            'video' => 'nullable|mimes:mp4,mpeg,mpkg|max:10240',
        ], 
        [
            'skill_id.required' => 'Please select skill',
            'skill_id.exists' => 'Please select valid skill',
            'image.*.mimes' => 'Gallery image must be a image',
            'image.*.max' => 'Image should be 2 MB max.',
            'video.*.max' => 'Video should be 10 MB max.',
        ]);
        if ($validator->fails()) {
            return $this->responseApi([], false,$validator->messages()->first(), 417);            
        } else {
        	$inputs = $request->all();
        	$post->update($inputs);	
        	if($request->file('image')){
        		$images = $request->file('image');
        		foreach($images as $_file)
        		{
	    		  	$file_path = $this->ImageUpload($_file, 'uploads/uploads/gallery/');	
	    		  	PostGallery::create([
	    		  		'path'=>$file_path,
	    		  		'type'=>1,
	    		  		'post_id'=>$post->id,
	    		  	]);           
            	}
        	}
        	if($request->file('video')){
        		$video 	   = $request->file('video');
        		$file_path = $this->ImageUpload($video, 'uploads/uploads/gallery/');	
    		  	PostGallery::create([
    		  		'path'=>$file_path,
    		  		'type'=>2,
    		  		'post_id'=>$post->id,
    		  	]);  
        	}
        	return $this->responseApi(PostResource::make($post), true, 'Post updated Successfully', 200);
        }
    }
}
