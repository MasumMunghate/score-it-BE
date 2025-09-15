<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Services\MasterService;

class MasterController extends Controller
{
    protected $masterService;

    public function __construct(MasterService $masterService)
    {
        $this->masterService = $masterService;
    }

    public function addSport(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'icon' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_bout_type' => 'required|integer'
        ]);

          if ($validator->fails()) {
            return response()->json(
                [
                    "status" => 0,
                    "message" => implode(', ',$validator->errors()->all())
                ],
                400
            );
        }

        $data = $this->masterService->addSport($request);

        if (!$data) {
            return response()->json([
                "status" => 0,
                "message" => "Sport not available",
                "data" => []
            ]);
        }

        return response()->json([
            "status" => 1,
            "message" => "Sport data add successfully",
            "data"  => $data
        ]);
    }

    public function sportType(Request $request) 
    {
        $validator = Validator::make($request->all(),[
            'title' => 'required|string',
            'status' => 'required|in:ACTIVE,INACTIVE'
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 0,
                'message' =>implode(', ',$validator->errors()->all())
            ]);
        }

        $data = $this->masterService->sportType($request);
        if(!$data){
            return response()->json([
                'status' => 0,
                'message' => 'No sport type found',
                'data' => []
            ]);
        }

        return response()->json([
            'status' => 0,
            'message' => 'Sport type addes successfully',
            'data' => $data
        ]);
    }
    
    public function entryType(Request $request)
    {
        $validator = Validator::make($request->all(),[
            "name" => 'required|string',
            'status' => 'required|in:ACTIVE,INACTIVE'
        ]);

        if($validator->fails()){
            return response->json([
                'status' => 0,
                'message' => implode(', ',$validator->errors()->all()),
            ]);
        }
        $data = $this->masterService->entryType($request);
        return response()->json([
            'status' => 1,
            'message' => 'Entry type added successfully',
            'data' => $data,
        ]);
    }

    public function subEntryType(Request $request){
        $validator = Validator::make($request->all(),[
            'sport_id' => 'required|integer|exists: sports,id',
            'entry_type_id' => 'required|integer|exists:entry_types:id',
            'title' => 'required|string',
            'status' => 'required|in:ACTIVE,INACTIVE'
        ]);
        if($validator->fails()){
            return response()->json([
                'status' =>0,
                'message' => implode(', ',$validator->errors()->all()),
            ]);
        }

        $data = $this->masterService->subEntryType($request);
        
        return response()->json([
            'status' => 0,
            'message' => "Data Added successfully",
            'data' =>$data
        ]);
    }

    public function eventFormats(Request $request){
        $validator = Validator::make($request->all(),[
            'event_id' => 'required|string|exists:events:id',
            'status' =>'required|in:ACTIVE,INACTIVE'
        ]);

        if($validator->fails()){
            return response()->json($request->all(),[
                'status' => 0,
                'message' => implode(', ',$validator->errors()->all()),
            ]);
        }

        $data = $this->masterService->eventFormats($request);
        return response()->json([
            'status' => 0,
            'message' => 'Data added successfully',
            'data' =>$data
        ]);
    }

   public function ageCaterory(Request $request){

    $validator = Validator::make($request->all(),[
        'title' => 'required|string',
        'min_age' =>'required|min:10',
        'max_age' => 'required|max:20',
        'status' => 'required|in:ACTIVE,INACTIVE'
    ]);

        if($validator->fails()){
            return response->json($request->all(),[
                'status' => 0,
                'message' => implode(', ',$validator->errors()->all()),
            ],401);
        }

        $data = $this->masterService->ageCaterory($request);

        return response->json([
            'status' => 1,
            'message' => 'Age Caterory fetch successfully',
            'data' => $data
        ]);
   }

     public function weightCategory(Request $request){

        $validator = Validator::make($request->all(),[
            'title' => 'required|string',
            'min_weight' =>'required|min:10',
            'max_weight' => 'required|max:20',
            'status' => 'required|in:ACTIVE,INACTIVE'
        ]);

            if($validator->fails()){
                return response->json($request->all(),[
                    'status' => 0,
                    'message' => implode(', ',$validator->errors()->all()),
                ],401);
            }

            $data = $this->masterService->weightCategory($request);

            return response->json([
                'status' => 1,
                'message' => 'Weight Category fetch successfully',
                'data' => $data
            ]);
       }

     public function gendarParticipant(Request $request){

                $validator = Validator::make($request->all(),[
                    'title' => 'required|string',
                ]);

                    if($validator->fails()){
                        return response->json($request->all(),[
                            'status' => 0,
                            'message' => implode(', ',$validator->errors()->all()),
                        ],401);
                    }

                    $data = $this->masterService->gendarParticipant($request);

                    return response->json([
                        'status' => 1,
                        'message' => 'Gendar Participant fetch successfully',
                        'data' => $data
                    ]);
        }

}
 