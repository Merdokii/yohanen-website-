<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class DashboardModuleController extends Controller
{
    public function show(string $area, string $module): Response
    {
        return Inertia::render('DashboardModule', [
            'area' => $area,
            'module' => $module,
            'title' => str($module)->replace('-', ' ')->title()->toString(),
        ]);
    }
}
