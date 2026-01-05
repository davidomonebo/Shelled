<?php

namespace App\Http\Controllers\Legal;

use App\Http\Controllers\Controller;
use App\Models\LegalPage;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $page = LegalPage::where('slug', 'faq')->where('active', true)->first();

        if (!$page) {
            abort(404, 'Page not found');
        }

        $faqs = json_decode($page->content, true);

        return view("app.legal.faq", compact('page', 'faqs'));
    }
}
