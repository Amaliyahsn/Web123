<?php

namespace App\Http\Controllers;

use App\Models\LandingSetting;
use App\Models\Course;

class LandingSettingController extends Controller
{
    public function index()
    {
        $setting = LandingSetting::first();

        if (!$setting) {
            $setting = new LandingSetting();
            $setting->hero_title = 'Bantu Kamu Lolos TKH Jalur Langit & PPIH';
            $setting->hero_subtitle = 'PANGGIL AKU KE TANAH SUCI!';
            $setting->hero_description = 'Solusi praktis kuasai bahasa Arab Amiyah untuk TKH, PPIH, maupun Jamaah Umum.';
        }

        $packages = Course::with([
            'links' => function ($q) {
                $q->latest();
            }
        ])
        ->withCount(['transaksi as total_pembeli' => function ($q) {
            $q->where('status', 'success');
        }])
        ->get();

        foreach ($packages as $package) {
            $package->activeBatch = $package->links
                ->where('is_active', true)
                ->filter(function ($link) {
                    $now = now();

                    $openValid = is_null($link->open_at) || $link->open_at <= $now;
                    $closeValid = is_null($link->close_at) || $link->close_at >= $now;

                    return $openValid && $closeValid;
                })
                ->first();

            $package->hasFutureBatch = $package->links
                ->where('is_active', true)
                ->filter(function ($link) {
                    return !is_null($link->open_at) && $link->open_at > now();
                })
                ->isNotEmpty();
        }

        $maxPembeli = $packages->max('total_pembeli');

        return view('index', compact('setting', 'packages', 'maxPembeli'));
    }
}