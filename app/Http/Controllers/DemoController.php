<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DemoController extends Controller
{
    /**
     * Display the standalone interactive software demo page.
     */
    public function index(Request $request): View
    {
        $activeTab = $request->query('tab', 'inventory');

        if (! in_array($activeTab, ['inventory', 'purchasing', 'production'], true)) {
            $activeTab = 'inventory';
        }

        return view('demo', compact('activeTab'));
    }
}
