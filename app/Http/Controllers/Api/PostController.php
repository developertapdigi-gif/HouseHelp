<?php
namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Traits\FileUploadTrait;
use App\Http\Resources\PostResource;
use App\Models\{Post,PostGallery};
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
        return PostResource::collection($posts);
    }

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
