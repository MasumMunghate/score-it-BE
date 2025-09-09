<?php

namespace App\Services;

use App\Models\Organizer;
use App\Models\User;
use App\Models\SubEntryType;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Cloudinary\Cloudinary; 
use Razorpay\Api\Api;
use Carbon\Carbon;


class OrganizerServices
{

    public function register($request)
    {
        $contact_no = $request->contact_no;
        $email = $request->email;

        // check email or contact already exist
        $existValue = DB::selectOne(
            "SELECT * FROM users WHERE email = ? LIMIT 1",
            [$email]
        );
        if ($existValue) {
            throw new \Exception("User already exist");
        }

        $bcrypt = bcrypt($request->password);
        $uuid = (string) Str::uuid();

        // insert new user
        DB::insert(
            "INSERT INTO users(uuid, name, contact_no, email, password) VALUES(?, ?, ?, ?, ?)",
            [$uuid, $request->name, $contact_no, $email, $bcrypt]
        );

        // get last inserted id
        $id = DB::getPdo()->lastInsertId();

        // fetch selected columns
        $user = DB::selectOne(
            "SELECT id, uuid, name, contact_no, email FROM users WHERE id = ?",
            [$id]
        );

        return $user;
    }

    public function generalInfo($request, $existingPublicId = null)
    {
            try {
                $cloudinary = new \Cloudinary\Cloudinary([
                    'cloud' => [
                        'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                        'api_key'    => env('CLOUDINARY_API_KEY'),
                        'api_secret' => env('CLOUDINARY_API_SECRET'),
                    ],
                ]);

                $filePath = $request->file('organization_logo')->getRealPath();

                $options = [
                    'folder' => 'organization_logos',
                    'resource_type' => 'image',
                ];


                if ($existingPublicId) {
                    $options['public_id'] = $existingPublicId;
                    $options['overwrite'] = true; 
                }

                $result = $cloudinary->uploadApi()->upload($filePath, $options);
                $user = User::find($request->user_id);

                if (!$user) {
                    return [
                        'status' => 0,
                        'message' => 'Invalid user_id, user not found'
                    ];
                }
                $incoming_request = [
                    'user_id' => $userId,
                    'organization_name' => $request->organization_name,
                    'designation_id'    => $request->designation_id,
                    'sport_ids'         => $request->sport_ids,
                    'address'           => $request->address,
                    'organization_logo' => $result['secure_url']
                ];

                $datas = Organizer::create($incoming_request);
                return $datas;
            } catch (\Exception $e) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Error uploading file: ' . $e->getMessage(),
                ]);
            }
    }

    public function subEntryType($request){

            $Id = SubEntryType::find($request->id);
            if(!$Id){
                return 'Id not found';
            }
            if($Id){
             $subEntryType->update($request->all());
             return $subEntryType;
         }else{
           $subEntryType = SubEntryType::create([
            'sport_id'      => $request->sport_id,
            'entry_type_id' => $request->entry_type_id,
            'title'         => $request->title,
            'status'        => $request->status ?? 'ACTIVE',
        ]);
           return $subEntryType;
       }
    }

    // public function eventFormats($request){
        
    // }

   public function organizerPayment($request)
    {

        $user_id_chack = User::find($request->id);
        if(!$user_id_chack){
            return 'user ID not found';
        }
       $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));// Instance of the rezorpay
             $current_date = Carbon::today();
        $expiry_date = $current_date->copy()->addDays(30); // Note: addDays() not addDay()
        $formatted_expiry = $expiry_date->format('Y-m-d');
           // Rezorpay payment order create 
        $order = $api->order->create([
            'receipt' =>Str::uuid()->toString(),
            'amount' => $request->amount * 100, 
            'currency' => $request->currency,
            'payment_capture' =>1,
            'notes' => [   // ye Razorpay ka hi field hai
                'user_id'       => auth()->id(),
                'active_date'   => $current_date,
                'expiry_date'   => $formatted_expiry,
                'invoice_id'    => Str::uuid()->toString(),
            ],
        ]);
        $paymentData = [
            'user_id' => $request->id,
            'transaction_id' => $order['id'], // Razorpay order_id
            'invoice_id'     => Str::uuid()->toString(),
            'amount'         => $request->amount,
            'currency'       => $request->currency,
            'payment_mode'   => $request->payment_mode,
            'payment_for'    => $request->payment_for,
            'billing_type'   => $request->billing_type,
            'active_date'  =>  $current_date,
            'expiry_date' => $formatted_expiry,
            'payment_status' => 'PENDING',
            'meta_data'      => json_encode($order['notes']) 
        ];
        $payment = Payment::create($paymentData);
        return $payment; 
    }

        public function webhook($request)
        {
            $event = $request->event;
            $payload = $request->payload;

            $paymentEntity = $payload['payment']['entity'] ?? null;

            if (!$paymentEntity) {
                return response()->json(['status' => 'error', 'message' => 'Invalid payload'], 400);
            }

            $order_id = $paymentEntity['order_id'] ?? null;
            $payment_id = $paymentEntity['id'];

            if ($event === 'payment.captured') {
                if ($order_id) {
                    Payment::where('transaction_id', $order_id)
                        ->update(['payment_status' => 'COMPLETE']);
                } else {
                    Payment::where('transaction_id', $payment_id)
                        ->update(['payment_status' => 'COMPLETE']);
                }
            }

            if ($event === 'payment.failed') {
                if ($order_id) {
                    Payment::where('transaction_id', $order_id)
                        ->update(['payment_status' => 'FAILED']);
                } else {
                    Payment::where('transaction_id', $payment_id)
                        ->update(['payment_status' => 'FAILED']);
                }
            }

            return (['status' => 'ok']);
        }

      
    public function verifyPayment($request){
         $generated_signature = hash_hmac(
            'sha256',
            $request->transaction_id . "|" . $request->transaction_id,
            config('services.razorpay.secret')
        );
         if ($generated_signature === $request->razorpay_signature) {
            // update DB
            Payment::where('transaction_id', $request->transaction_id)
                ->update(['payment_status' => 'COMPLETE']);
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'failed'], 400);
        }
    }


}

