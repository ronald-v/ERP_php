<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class UserService
{
    public function getUser(string $email, string $business)
    {
        $key = "email:{$email}:business:{$business}";
        return Cache::remember($key, 120, function () use ($email, $business) {
            $rows = DB::select('CALL get_Rol(?, ?)', [$email, $business]);
            return $rows[0] ?? null;
        });
    }
}
