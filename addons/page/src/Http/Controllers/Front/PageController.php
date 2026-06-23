<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */

namespace App\Addons\Page\Http\Controllers\Front;

use App\Addons\Page\Models\Page;
use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function show(string $page)
    {
        $page = Page::chooseFromLocale($page);
        if (! $page) {
            abort(404);
        }
        if ($page->logged_only && ! auth()->check()) {
            return redirect()->route('login')->with('error', __('page::messages.must_be_logged'));
        }
        if ($page->status !== 'active') {
            if (! auth('admin')->check() && $page->status == 'unreferenced') {
                abort(404);
            }
        }

        app('seo')->setPageMeta(title: $page->title);

        return $page->render();
    }
}
