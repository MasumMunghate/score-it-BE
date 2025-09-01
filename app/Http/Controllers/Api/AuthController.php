<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\GeneralinfoOfOrgainzer;
use App\Http\Requests\OrganizerInfo;
use App\Services\OrganizerServices;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    protected $organizerService;

    public function __construct(OrganizerServices $organizerService)
    {
        $this->organizerService = $organizerService;
    }
    public function register(Request $request)
    {
        try {
            $validator = Validator::make(
                $request->all(),
                (new OrganizerInfo())->rules(),
                (new OrganizerInfo())->messages(),
            );

            if ($validator->fails()) {
                return response()->json(
                    [
                        "status" => 0,
                        "message" => implode(", ", $validator->errors()->all()),
                    ],
                    400
                );
            }

            $data = $this->organizerService->register($request);
            return response()->json([
                'message' => 'Registration successful',
                'data' => $data
            ], 201);
        } catch (\Exception $e) {
            $statusCode = (int) $e->getCode();
            if ($statusCode < 100 || $statusCode > 599) {
                $statusCode = 500;
            }
            return response()->json([
                "status" => 0,
                "message" => $e->getMessage(),
            ], $statusCode);
        }
    }



    public function generalInfo(Request $request)
    {
        try {
            $validator = Validator::make(
                $request->all(),
                (new GeneralinfoOfOrgainzer())->rules(),
                (new GeneralinfoOfOrgainzer())->messages(),
            );

            if ($validator->fails()) {
                return response()->json(
                    [
                        "status" => 0,
                        "message" => implode(", ", $validator->errors()->all()),
                    ],
                    400
                );
            }

            $data = $this->organizerService->generalInfo($request);
            return response()->json([
                'message' => 'Registration successful',
                'data' => $data
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 0,
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
