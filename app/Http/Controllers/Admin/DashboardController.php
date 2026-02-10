<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Gallery;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $newsCount = News::count();
        $galleryCount = Gallery::count();
        $userCount = User::count();

        return view('admin.dashboard', [
            'newsCount' => $newsCount,
            'galleryCount' => $galleryCount,
            'userCount' => $userCount,
        ]);
    }
}
