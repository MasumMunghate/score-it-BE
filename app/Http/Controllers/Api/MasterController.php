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
            'boat_type' => 'required|integer'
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
    
}
