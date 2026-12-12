<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Menu;

class CompanyProfileController extends Controller
{
    public function home()
    {
        $profile = CompanyProfile::current();
        $articles = Article::published()->latest()->take(3)->get();

        return view('pages.home', compact('profile', 'articles'));
    }

    public function about()
    {
        $profile = CompanyProfile::current();

        return view('pages.about', compact('profile'));
    }

    public function menu()
    {
        $menus = Menu::all();

        return view('pages.menu', compact('menus'));
    }

    public function articles()
    {
        $articles = Article::published()->latest()->paginate(6);

        return view('pages.articles', compact('articles'));
    }

    public function articleShow(string $slug)
    {
        $article = Article::published()->where('slug', $slug)->firstOrFail();

        return view('pages.article-show', compact('article'));
    }

    public function gallery()
    {
        $galleries = Gallery::latest()->get();

        return view('pages.gallery', compact('galleries'));
    }

    public function contact()
    {
        $profile = CompanyProfile::current();

        return view('pages.contact', compact('profile'));
    }
}
