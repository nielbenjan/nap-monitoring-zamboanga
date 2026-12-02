<?php

namespace App\Http\Controllers;

use App\Models\Lcp;
use App\Models\Nap;
use App\Models\Olt;
use App\Models\Subscriber;
use Illuminate\View\View;

class NetworkMapController extends Controller
{
    public function index(): View
    {
        return view('network-map', [
            'mapOlts' => Olt::query()->with('lcps.naps.subscribers')->whereNotNull('location')->get(),
            'mapLcps' => Lcp::query()->with('olt')->whereNotNull('latitude')->whereNotNull('longitude')->get(),
            'mapNaps' => Nap::query()->with('lcp.olt')->whereNotNull('latitude')->whereNotNull('longitude')->get(),
            'mapSubscribers' => Subscriber::query()->with(['nap.lcp.olt', 'package'])->whereNotNull('latitude')->whereNotNull('longitude')->get(),
        ]);
    }
}
