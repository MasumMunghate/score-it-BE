<?php

namespace App\Services;

use App\Models\Organizer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;


class OrganizerServices
{

        $cloudinary = new Cloudinary([
        'cloud' => [
            'cloud_name' => 'dhv6tfvxv',
            'api_key'    => '745512388191932',
            'api_secret' => 'E0-xsWQ4wfIo3FHMUVEZ3s-3Dbg',
        ],
    ]);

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

    public function generalInfo($request)
    {
        
        if ($request->hasFile('organization_logo')) {
            $uploadedFileUrl = $cloudinary->upload(
                $request->file('organization_logo')->getRealPath(),[
                    "folder" => "Home"
                ]
            )->getSecurePath();

            return response()->json([
                'status' => 1,
                'message' => 'Image uploaded successfully',
                'url' => $uploadedFileUrl,
            ]);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'No file selected for upload'
            ], 400);
        }
        dd($uploadedFileUrl);
        return response()->json(['url' => $uploadedFileUrl]);
    }
}
