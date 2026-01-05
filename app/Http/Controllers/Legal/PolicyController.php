<?php

namespace App\Http\Controllers\Legal;

use App\Http\Controllers\Controller;
use App\Models\LegalPage;
use Illuminate\Http\Request;

class PolicyController extends Controller
{
    public function index()
    {
        $page = LegalPage::where('slug', 'privacy')->where('active', true)->first();

        if (!$page) {
            abort(404, 'Page not found');
        }

        $sections = json_decode($page->content, true);

        return view("app.legal.policy", compact('page', 'sections'));
    }
}
