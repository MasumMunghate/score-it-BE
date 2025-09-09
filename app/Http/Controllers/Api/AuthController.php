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
            if(!$data){
                 return response()->json([
                'status' => 1,
                'message' => 'No Data Found',
                'data' => []
            ], 201);
            }
            return response()->json([
                'status' => 1,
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

   public function organizerPayment(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'amount'        => 'required|integer|min:1',
                'currency'      => 'required|string|in:INR,USD',
                'payment_mode'  => 'required|string|in:CARD,UPI,NETBANKING,WALLET',
                'payment_for'   => 'required|string|max:255',
                'billing_type'  => 'required|string|in:MONTHLY,YEARLY,ONE_TIME',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => 0,
                    'message' => implode(', ', $validator->errors()->all()),
                ], 422);
            }

            $data = $this->organizerService->organizerPayment($request);

            return response()->json([
                'status'  => 1,
                'message' => "Payment order created successfully",
                'data'    => $data
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'status'  => 0,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

   // =======================
    // WEBHOOK HANDLER
    // =======================
    public function webhook(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event'                             => 'required|string',
            'payload.payment.entity.id'         => 'required|string',
            'payload.payment.entity.status'     => 'required|string|in:created,authorized,captured,failed,refunded',
            'payload.payment.entity.amount'     => 'required|integer|min:1',
            'payload.payment.entity.currency'   => 'required|string|in:INR,USD',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 0,
                'message' => implode(', ', $validator->errors()->all()),
            ], 422);
        }

        $data = $this->organizerService->webhook($request);

        return response()->json([
            'status'  => 1,
            'message' => 'Payment webhook processed successfully',
            'data'    => $data
        ], 200);
    }

    // =======================
    // VERIFY PAYMENT
    // =======================
    public function verifyPayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'razorpay_order_id'   => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature'  => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 0,
                'message' => implode(', ', $validator->errors()->all()),
            ], 422);
        }

        $data = $this->organizerService->verifyPayment($request);

        return response()->json([
            'status'  => 1,
            'message' => 'Payment verified successfully',
            'data'    => $data
        ], 200);
    }
}
