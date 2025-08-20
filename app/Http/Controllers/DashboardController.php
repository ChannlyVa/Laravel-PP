<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Role;
use App\Models\User;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.checker:view_dashboard')->only(['index']);
    }
    public function index()
    {
        $usersCount = User::count();
        $categoriesCount = Category::count();
        $rolesCount = Role::count();
        $articlesCount = Article::count();

        return view('dashboard', compact('usersCount', 'categoriesCount', 'rolesCount', 'articlesCount'));
    }
}
