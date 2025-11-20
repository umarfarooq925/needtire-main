<?php

namespace App\Http\Controllers\Web\SiteMap;

use App\Models\Blog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SitemapXmlController extends Controller
{
    public function index() {
        $posts = Blog::all();
        return response()->view('web.sitemap.index', [
            'posts' => $posts
        ])->header('Content-Type', 'text/xml');
      }
}
