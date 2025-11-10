<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class BusinessService
{
    public function getBusinesses()
    {
        return Cache::remember('businesses:list', 300, function () {
            return DB::select('SELECT * FROM get_Businesses;');
        });
    }

    public function getDataBusiness(string $id)
    {
        $key = "business:{$id}";
        return Cache::remember($key, 300, function () use ($id) {
            $rows = DB::select('CALL get_Business(?)', [$id]);
            return $rows[0] ?? null;
        });
    }

    public function getBusiness(string $email)
    {
        $key = "business:{$email}";
        return Cache::remember($key, 120, function () use ($email) {
            $rows = DB::select('CALL SPS_userBusiness(?)', [$email]);
            return $rows[0] ?? null;
        });
    }
}
