<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

    public function generalInfo($request)
    {
        dd($request);
    }
}
