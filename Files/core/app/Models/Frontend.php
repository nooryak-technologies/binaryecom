<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Frontend extends Model
{
    protected $casts = [
        'data_values' => 'object',
        'seo_content'=>'object'
    ];

    public static function scopeGetContent($data_keys)
    {
        return Frontend::where('data_keys', $data_keys);
    }

    /**
     * Auto-seed default Marketplace Hero, Promo, and Newsletter records once
     * so Admin -> Manage Frontend is immediately populated and synced.
     */
    public static function ensureMarketplaceDefaults(): void
    {
        $tempname = activeTemplateName();

        if (!self::where('tempname', $tempname)->where('data_keys', 'marketplace_banner.content')->exists()) {
            $bannerContent = new self();
            $bannerContent->tempname    = $tempname;
            $bannerContent->data_keys   = 'marketplace_banner.content';
            $bannerContent->data_values = (object) [
                'promo_one_image'  => 'promo_one.jpg',
                'promo_one_title'  => 'GET 20% DISCOUNT',
                'promo_one_link'   => '/marketplace/shop/6',
                'promo_two_image'  => 'promo_two.jpg',
                'promo_two_title'  => 'GET 10% DISCOUNT',
                'promo_two_link'   => '/marketplace/shop/2',
                'side_promo_image' => 'side_promo.jpg',
                'side_promo_title' => 'Get 5% Discount',
                'side_promo_link'  => '/marketplace/shop',
            ];
            $bannerContent->save();

            $slides = [
                [
                    'image'       => 'hero_slide_1.png',
                    'badge_text'  => 'Get daily fresh organic Millets delivered to your doorstep',
                    'heading'     => 'Fresh South Organic Millets & Powders',
                    'button_text' => 'Shop Now',
                    'button_link' => '/marketplace/shop',
                ],
                [
                    'image'       => 'hero_slide_2.jpg',
                    'badge_text'  => '100% Farm Fresh & Chemical Free',
                    'heading'     => 'Pure Organic Fruits, Greens & Herbs',
                    'button_text' => 'Explore Fresh',
                    'button_link' => '/marketplace/shop/1',
                ],
                [
                    'image'       => 'hero_slide_3.jpg',
                    'badge_text'  => 'Earn BV on Every Purchase',
                    'heading'     => 'Wholesome Grains, Oils & Dry Fruits',
                    'button_text' => 'Order Today',
                    'button_link' => '/marketplace/shop/2',
                ],
            ];

            foreach ($slides as $slide) {
                $el              = new self();
                $el->tempname    = $tempname;
                $el->data_keys   = 'marketplace_banner.element';
                $el->data_values = (object) $slide;
                $el->save();
            }
        }

        if (!self::where('tempname', $tempname)->where('data_keys', 'newsletter.content')->exists()) {
            $nl              = new self();
            $nl->tempname    = $tempname;
            $nl->data_keys   = 'newsletter.content';
            $nl->data_values = (object) [
                'image'       => 'newsletter_bg.png',
                'heading'     => 'Subscribe to Our Newsletter and Enjoy Weekly 50% Discount Offer',
                'sub_heading' => 'Start Your Daily Shopping with ' . gs('site_name'),
                'button_text' => 'Continue Your Shopping',
            ];
            $nl->save();
        }
    }
}
