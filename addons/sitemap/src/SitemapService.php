<?php

namespace App\Addons\SiteMap;

use App\Addons\Faq\Models\FaqCategory;
use App\Addons\Page\Models\Page;
use App\Models\Store\Group;

class SitemapService
{
    public static function generate()
    {
        $xml = new \SimpleXMLElement('<?xml version="1.0"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>');
        foreach (self::getItems() as $item) {
            $item->asXML($xml);
        }
        $dom = dom_import_simplexml($xml)->ownerDocument;
        $dom->formatOutput = true;

        return $dom->saveXML();
    }

    private static function getItems(): array
    {
        $items = [];

        if (setting('theme_home_enabled')) {
            $items[] = (new UrlSEO)->setUrl(route('home'))
                ->setFrequency(UrlSEO::WEEEKLY)
                ->setLastEdit(date('Y-m-d'))
                ->setPriority(1.0);
        }

        $items[] = (new UrlSEO)->setUrl(route('front.store.index'))
            ->setFrequency(UrlSEO::WEEEKLY)
            ->setLastEdit(date('Y-m-d'))
            ->setPriority(0.9);

        return array_merge(
            $items,
            self::getGroups(),
            self::getSubgroups(),
            self::getStaticPages(),
            self::getFaqGroups(),
            self::getPages(),
        );
    }

    private static function getGroups(): array
    {
        $groups = [];
        foreach (Group::getAvailable()->whereNull('parent_id')->orderBy('sort_order')->get() as $group) {
            $groups[] = (new UrlSEO)->setUrl($group->route())
                ->setFrequency(UrlSEO::WEEEKLY)
                ->setLastEdit($group->updated_at ? $group->updated_at->format('Y-m-d') : date('Y-m-d'))
                ->setPriority(0.8);
        }

        return $groups;
    }

    private static function getSubgroups(): array
    {
        $subgroups = [];
        foreach (Group::getAvailable()->whereNotNull('parent_id')->orderBy('sort_order')->get() as $group) {
            $subgroups[] = (new UrlSEO)->setUrl($group->route())
                ->setFrequency(UrlSEO::MONTHLY)
                ->setLastEdit($group->updated_at ? $group->updated_at->format('Y-m-d') : date('Y-m-d'))
                ->setPriority(0.7);
        }

        return $subgroups;
    }

    private static function getStaticPages(): array
    {
        $items = [];

        if (app('extension')->extensionIsEnabled('faq')) {
            $items[] = (new UrlSEO)->setUrl(route('client.faq.index'))
                ->setFrequency(UrlSEO::MONTHLY)
                ->setLastEdit(date('Y-m-d'))
                ->setPriority(0.6);
        }

        if (app('extension')->extensionIsEnabled('customers_reviews')) {
            $items[] = (new UrlSEO)->setUrl(route('reviews.index'))
                ->setFrequency(UrlSEO::MONTHLY)
                ->setLastEdit(date('Y-m-d'))
                ->setPriority(0.5);
        }

        if (app('extension')->extensionIsEnabled('contact')) {
            $items[] = (new UrlSEO)->setUrl(route('contact.index'))
                ->setFrequency(UrlSEO::YEARLY)
                ->setLastEdit(date('Y-m-d'))
                ->setPriority(0.5);
        }

        return $items;
    }

    private static function getFaqGroups(): array
    {
        $items = [];

        if (! app('extension')->extensionIsEnabled('faq')) {
            return $items;
        }

        foreach (FaqCategory::ordered()->get() as $category) {
            $items[] = (new UrlSEO)->setUrl(route('client.faq.group', ['group' => $category->slug]))
                ->setFrequency(UrlSEO::MONTHLY)
                ->setLastEdit($category->updated_at ? $category->updated_at->format('Y-m-d') : date('Y-m-d'))
                ->setPriority(0.5);
        }

        return $items;
    }

    public static function getPages(): array
    {
        $items = [];
        if (app('extension')->extensionIsEnabled('page')) {
            foreach (Page::getAvailable()->get() as $page) {
                $items[] = (new UrlSEO)->setUrl(route('page.show', $page->slug))
                    ->setFrequency(UrlSEO::MONTHLY)
                    ->setLastEdit($page->updated_at ? $page->updated_at->format('Y-m-d') : date('Y-m-d'))
                    ->setPriority(0.4);
            }
        }

        return $items;
    }
}
