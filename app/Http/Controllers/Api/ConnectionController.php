<?php
namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\{User,UserConnection};
use App\Http\Resources\ConnectionCollection;
class ConnectionController extends BaseController
{
	public function addUser(Request $request)
	{
		$user = $request->user(); 
        $validator = Validator::make($request->all(), [          
            'connection_id' => 'required|exists:users,id,user_type,3',
        ],[
            'connection_id.exists'=>'Invalid User'
        ]);
        if ($validator->fails()) {
            return $this->responseApi(false, false,$validator->messages()->first(), 400);
        }else{
        	$isExists = UserConnection::where('connection_id',$request->connection_id)
        	->where('user_id',$user->id)
        	->first();
        	if($isExists){
        		return $this->responseApi(false, false,"This user is already in your connection", 400);
        	}
        	UserConnection::create([
				'connection_id' => $request->connection_id,
				'user_id' => $user->id,
				'status' => 0,
        	]);
        	return $this->responseApi([], true, 'Connection request sent successfully', 200);
        }
	}
	public function removeUser(Request $request)
	{
		$user = $request->user(); 
        $validator = Validator::make($request->all(), [          
            'id' => 'required|exists:user_connections,id',
        ],[
            'id.exists'=>'Invalid connection'
        ]);
        if ($validator->fails()) {
            return $this->responseApi(false, false,$validator->messages()->first(), 400);
        }else{
        	$connection = UserConnection::where('id',$request->id)->first();
        	if($connection && $connection->delete()){
        		return $this->responseApi([], true, 'Connection removed successfully', 200);
        	}else{
        		return $this->responseApi([], true, 'Please try again', 400);
        	}        	
        }
	}
	public function statusUpdate(Request $request)
	{
		$user = $request->user(); 
        $validator = Validator::make($request->all(), [          
            'id' => 'required|exists:user_connections,id',
            'status' =>['required', 'integer', 'between:1,2'],
        ],[
            'id.exists'=>'Invalid connection'
        ]);
        if ($validator->fails()) {
            return $this->responseApi(false, false,$validator->messages()->first(), 400);
        }else{
        	$connection = UserConnection::where('id',$request->id)->first();
        	$connection->status = $request->status;
        	$connection->save();
        	$typeText = [
                1=>'accepted',
                2=>'rejected'
            ];    
        	return $this->responseApi([], true, 'Connection '.$typeText[$request->status].' successfully', 200);  	
        }
	}

	public function listUser(Request $request)
	{
        $user      = $request->user(); 
		$pageSize  = $request->page_size ?? $request->page_size;        
        $condition = "user_id={$user->id}";
        if(in_array($request->status,[0,1])){
            $condition .=" and status={$request->status}";
        }
        $connections      = UserConnection::query()
                ->whereRaw($condition)
                ->orderBy('id','desc')
                ->paginate($pageSize);
        return new ConnectionCollection($connections);
	}
}