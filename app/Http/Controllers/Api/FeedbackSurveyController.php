<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\UserFeedbackSurvey;

class FeedbackSurveyController extends Controller
{
    public function feedbackSurveySave(Request $request){
        $user = request()->user();
        $validator = Validator::make($request->all(), [
            'rating' =>['required'],
            'comment'=>'required'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'message' => $validator->messages()->first(),
            ]);
        } else{
            $model = UserFeedbackSurvey::where('user_id',$user->id)->first();
            if($model){
                $model->rating = $request->rating;
                $model->comment = $request->comment;
                $model->save();
            }else{
                $model = UserFeedbackSurvey::create([
                'user_id'=>$user->id,
                'rating'=>$request->rating,
                'comment'=>$request->comment
            ]);
            }
            return response()->json([
                'status' => 200,
                'message' => 'Feedback Survey added successfully',
                'data' => $model
            ]);
        }
    }
}
