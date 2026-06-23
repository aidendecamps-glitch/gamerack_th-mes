<?php

/*
 * This file is part of the CLIENTXCMS project.
 * This file is the property of the CLIENTXCMS association. Any unauthorized use, reproduction, or download is prohibited.
 * For more information, please consult our support: clientxcms.com/client/support.
 * Year: 2024
 */

namespace App\Addons\Faq\Controllers\Client;

use App\Addons\Faq\Models\Faq;
use App\Addons\Faq\Models\FaqCategory;
use App\Http\Controllers\Controller;
use App\Models\Store\Group;
use App\Models\Store\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    protected string $model = Faq::class;
    protected string $viewPath = 'faq::';
    protected string $routePath = 'client.faq';

    public function index(): View
    {
        $categories = FaqCategory::ordered()
            ->with(['faqs' => function ($query) {
                $query->where(function ($q) {
                    $q->whereNull('group_id')->whereNull('product_id');
                })->withUsefulnessCounts()->orderBy('order')->orderBy('id');
            }])
            ->get();

        $pageTitle = __('faq::messages.client.general_title');
        $pageDescription = __('faq::messages.client.general_description');
        app('seo')->setPageMeta(title: $pageTitle, description: $pageDescription);

        $mainEntity = [];
        foreach ($categories as $category) {
            foreach ($category->faqs as $faq) {
                $answer = trim(strip_tags($faq->trans('answer')));
                if ($answer === '') {
                    continue;
                }
                $mainEntity[] = [
                    '@type' => 'Question',
                    'name'  => $faq->trans('title'),
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => $answer,
                    ],
                ];
            }
        }
        if (! empty($mainEntity)) {
            app('seo')->addJsonLd([
                '@context'   => 'https://schema.org',
                '@type'      => 'FAQPage',
                'mainEntity' => $mainEntity,
            ]);
        }

        return view('faq::index', [
            'categories'    => $categories,
            'pageTitle'     => $pageTitle,
            'pageDescription' => $pageDescription,
            'ctaUrl'        => route('front.support.index'),
            'ctaText'       => __('faq::messages.client.cta_text'),
            'ctaButton'     => __('faq::messages.client.cta_button'),
        ]);
    }

    public function group(Group $group): View
    {
        $faqs = Faq::forContext($group);

        $pageTitle = __('faq::messages.client.group_title', ['name' => $group->name]);
        $pageDescription = __('faq::messages.client.group_description', ['name' => $group->name]);
        app('seo')->setPageMeta(title: $pageTitle, description: $pageDescription);

        return view('faq::index', [
            'group'          => $group,
            'faqs'           => $faqs,
            'pageTitle'      => $pageTitle,
            'pageDescription'=> $pageDescription,
        ]);
    }

    public function product(Product $product): View
    {
        $faqs = Faq::forContext(null, $product);

        $pageTitle = __('faq::messages.client.product_title', ['name' => $product->name]);
        $pageDescription = __('faq::messages.client.product_description', ['name' => $product->name]);
        app('seo')->setPageMeta(title: $pageTitle, description: $pageDescription);

        return view('faq::index', [
            'product'        => $product,
            'faqs'           => $faqs,
            'pageTitle'      => $pageTitle,
            'pageDescription'=> $pageDescription,
        ]);
    }

    public function usefulness(Request $request, Faq $faq): JsonResponse|RedirectResponse
    {
        if (! setting('faq_usefulness_enabled', true)) {
            abort(404);
        }

        $data = $request->validate([
            'is_useful' => ['required', 'boolean'],
        ]);

        $user = $request->user();

        if ($user) {
            $faq->usefulnessVotes()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'ip_address' => $request->ip(),
                    'session_hash' => null,
                    'is_useful' => $data['is_useful'],
                ]
            );
        } else {
            // Anonymous users: 1 vote per session per FAQ
            // Session hash = unique identifier per browser session (solves NAT issue)
            // IP is stored for audit/rate-limiting purposes but not used as identifier
            $sessionHash = hash('sha256', $request->session()->getId());

            $faq->usefulnessVotes()->updateOrCreate(
                ['faq_id' => $faq->id, 'session_hash' => $sessionHash],
                [
                    'ip_address' => $request->ip(),
                    'user_id' => null,
                    'is_useful' => $data['is_useful'],
                ]
            );
        }

        $this->loadUsefulnessCounts($faq);

        $message = $data['is_useful']
            ? __('faq::messages.client.feedback_positive')
            : __('faq::messages.client.feedback_negative');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'counts' => [
                    'yes' => (int) ($faq->useful_yes_count ?? 0),
                    'no'  => (int) ($faq->useful_no_count ?? 0),
                    'total' => $faq->total_votes,
                    'ratio' => $faq->useful_ratio,
                ],
            ]);
        }

        return back()->with('faq_usefulness_'.$faq->id, $message);
    }

    private function loadUsefulnessCounts(Faq $faq): Faq
    {
        return $faq->loadCount([
            'usefulnessVotes as useful_yes_count' => fn ($query) => $query->where('is_useful', true),
            'usefulnessVotes as useful_no_count'  => fn ($query) => $query->where('is_useful', false),
        ]);
    }
}
