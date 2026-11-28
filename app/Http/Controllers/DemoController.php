<?php

namespace App\Http\Controllers;

use App\Support\SystemCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemoController extends Controller
{
    /**
     * Display the standalone interactive software demo page & system catalog.
     */
    public function index(Request $request): View
    {
        $selectedCategory = $request->query('category', 'all');
        $systems = SystemCatalog::byCategory($selectedCategory);
        $allSystems = SystemCatalog::all();

        $activeTab = $request->query('tab', 'inventory');
        if (! in_array($activeTab, ['inventory', 'purchasing', 'production'], true)) {
            $activeTab = 'inventory';
        }

        return view('demo', compact('systems', 'allSystems', 'selectedCategory', 'activeTab'));
    }
}
