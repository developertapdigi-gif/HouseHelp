<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\MarketingSegment;
class MSegmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.msegment.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $status = MarketingSegment::STATUS;
        return view('admin.msegment.create',compact('status'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator =  $request->validate([
            'name' => 'required|unique:marketing_segments',        
            'status' => 'required',
        ]);
        $input = $request->all();               
        $model = MarketingSegment::create($input);
        return redirect('msegment')->with('success', 'Segment has been added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (!Auth::user()->can('admin-msegment-update')) {
           return redirect()->route('user.dashboard');
        }
        $model = MarketingSegment::find($id);
        $status = MarketingSegment::STATUS;
        return view('admin.msegment.edit',
            [                
            'model'=>$model,
            'status'=>$status
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $model = MarketingSegment::find($id);       
        $request->validate([
            'status' => 'required',             
            'name' => 'required|unique:marketing_segments,name,'.$model->id,
        ]);       
        $input = $request->all();        
        $model->update($input);     
        return redirect('msegment')->with('success', 'Segment has been updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        if (!Auth::user()->can('admin-msegment-delete')) {
           return response()->json(['data' => false]);
        }
        if (MarketingSegment::find($id)->delete()) {
            return response()->json(['data' => true]);
        } else {
            return response()->json(['data' => false]);
        }    
    }
    public function fetchData(Request $request){
        $user = Auth::user();
        $data_arr = array();         
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length"); // Rows display per page
        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');
        $columnIndex = $columnIndex_arr[0]['column']; // Column index
        $columnName = $columnName_arr[$columnIndex]['data']; // Column name
        $columnSortOrder = $order_arr[0]['dir']; // asc or desc
        $searchValue = $search_arr['value']; // Search value        
        $condition = 'id>0';    
        if($request->tatus=='pending'){
            $condition .= " and status=0";             
        }
        if($searchValue){
             $condition .= " and name like '%$searchValue%'";
        }
        $totalRecords = MarketingSegment::select('count(*) as allcount')
            ->whereRaw($condition)
            ->count();
        $totalRecordswithFilter = MarketingSegment::select('count(*) as allcount')
                    ->whereRaw($condition)
                    ->count();
        $collection = MarketingSegment::orderBy($columnName,$columnSortOrder)
           ->whereRaw($condition)
           ->select('marketing_segments.*')
           ->skip($start)
           ->take($rowperpage)
           ->get();
        foreach ($collection as $key => $value) {
            $buttons = '';   
            if ($user->can('admin-msegment-update')) { 
                $buttons .= ' <a class="btn btn-icon btn-sm btn-color-dark" href="' . route("msegment.edit", $value->id) . '"><i class="fas fa-edit"></i></a>';
            }
           if ($user->can('admin-msegment-delete')) {
                $buttons .= ' <button type="button" class="btn btn-icon btn-sm btn-color-dark" onclick="removeFunc(' . $value->id . ')"><i class="fas fa-trash"></i>';
            }
            $data_arr[] = array(
              "id" => $value->id,             
              "name" => $value->name,                 
              "status" =>MarketingSegment::STATUS[$value->status],  
              "created_at" =>Date(config('app.date_format'),strtotime($value->created_at)),  
              "buttons"=>$buttons
            );
        }
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordswithFilter,
            "aaData" => $data_arr
        );
        echo json_encode($response);
        exit; 
    }
}
