<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Page;
use App\Models\User;
use App\Models\Order;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Category;
use App\Models\Frontend;
use App\Models\Language;
use App\Constants\Status;
use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Models\SupportMessage;
use App\Models\AdminNotification;
use Illuminate\Support\Facades\Cookie;


class SiteController extends Controller
{
    public function index()
    {
        $reference = @$_GET['reference'];
        if ($reference) {
            session()->put('reference', $reference);
        }

        $pageTitle   = 'Home';
        $sections    = Page::where('tempname', activeTemplate())->where('slug', '/')->first();
        $seoContents = @$sections->seo_content;
        $seoImage    = @$seoContents->image ? getImage(getFilePath('seo') . '/' . @$seoContents->image, getFileSize('seo')) : null;
        
        return view('Template::home', compact('pageTitle', 'sections', 'seoContents', 'seoImage'));
    }

    public function pages($slug)
    {
        $page        = Page::where('tempname', activeTemplate())->where('slug', $slug)->firstOrFail();
        $pageTitle   = $page->name;
        $sections    = $page->secs;
        $seoContents = $page->seo_content;
        $seoImage    = @$seoContents->image ? getImage(getFilePath('seo') . '/' . @$seoContents->image, getFileSize('seo')) : null;
        return view('Template::pages', compact('pageTitle', 'sections', 'seoContents', 'seoImage'));
    }


    public function contact()
    {
        $pageTitle   = "Contact Us";
        $user        = auth()->user();
        $sections    = Page::where('tempname', activeTemplate())->where('slug', 'contact')->first();
        $seoContents = $sections->seo_content;
        $seoImage    = @$seoContents->image ? getImage(getFilePath('seo') . '/' . @$seoContents->image, getFileSize('seo')) : null;
        return view('Template::contact', compact('pageTitle', 'user', 'sections', 'seoContents', 'seoImage'));
    }


    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name'    => 'required',
            'email'   => 'required',
            'subject' => 'required|string|max:255',
            'message' => 'required',
        ]);

        $request->session()->regenerateToken();

        if (!verifyCaptcha()) {
            $notify[] = ['error', 'Invalid captcha provided'];
            return back()->withNotify($notify);
        }

        $random = getNumber();

        $ticket           = new SupportTicket();
        $ticket->user_id  = auth()->id() ?? 0;
        $ticket->name     = $request->name;
        $ticket->email    = $request->email;
        $ticket->priority = Status::PRIORITY_MEDIUM;


        $ticket->ticket     = $random;
        $ticket->subject    = $request->subject;
        $ticket->last_reply = Carbon::now();
        $ticket->status     = Status::TICKET_OPEN;
        $ticket->save();

        $adminNotification            = new AdminNotification();
        $adminNotification->user_id   = auth()->user() ? auth()->user()->id : 0;
        $adminNotification->title     = 'A new contact message has been submitted';
        $adminNotification->click_url = urlPath('admin.ticket.view', $ticket->id);
        $adminNotification->save();

        $message                    = new SupportMessage();
        $message->support_ticket_id = $ticket->id;
        $message->message           = $request->message;
        $message->save();

        $notify[] = ['success', 'Ticket created successfully!'];

        return to_route('ticket.view', [$ticket->ticket])->withNotify($notify);
    }

    public function policyPages($slug)
    {
        $policy      = Frontend::where('slug', $slug)->where('data_keys', 'policy_pages.element')->firstOrFail();
        $pageTitle   = $policy->data_values->title;
        $seoContents = $policy->seo_content;
        $seoImage    = @$seoContents->image ? frontendImage('policy_pages', $seoContents->image, getFileSize('seo'), true) : null;
        return view('Template::policy', compact('policy', 'pageTitle', 'seoContents', 'seoImage'));
    }

    public function changeLanguage($lang = null)
    {
        $language          = Language::where('code', $lang)->first();
        if (!$language) $lang = 'en';
        session()->put('lang', $lang);
        return back();
    }

    public function blog()
    {
        $pageTitle = 'Blogs';
        $blogs     = Frontend::where('data_keys', 'blog.element')->latest()->paginate(12);
        $sections  = Page::where('tempname', activeTemplate())->where('slug', 'blog')->firstOrFail();
        return view('Template::blog', compact('pageTitle', 'blogs', 'sections'));
    }

    public function blogDetails($slug)
    {
        $pageTitle   = 'Blog Details';
        $blog        = Frontend::where('slug', $slug)->where('data_keys', 'blog.element')->firstOrFail();
        $latestBlogs = Frontend::where('id', '!=', $blog->id)->where('data_keys', 'blog.element')->take(5)->get();
        $seoContents = $blog->seo_content;
        $seoImage    = @$seoContents->image ? frontendImage('blog', $seoContents->image, getFileSize('seo'), true) : null;
        return view('Template::blog_details', compact('blog', 'latestBlogs', 'pageTitle', 'seoContents', 'seoImage'));
    }

    public function faq()
    {
        $pageTitle = 'FAQs';
        $sections  = Page::where('tempname', activeTemplate())->where('slug', 'faq')->firstOrFail();
        return view('Template::faq', compact('pageTitle', 'sections'));
    }


    public function cookieAccept()
    {
        Cookie::queue('gdpr_cookie', gs('site_name'), 43200);
    }

    public function cookiePolicy()
    {
        $cookieContent = Frontend::where('data_keys', 'cookie.data')->first();
        abort_if($cookieContent->data_values->status != Status::ENABLE, 404);
        $pageTitle = 'Cookie Policy';
        $cookie    = Frontend::where('data_keys', 'cookie.data')->first();
        return view('Template::cookie', compact('pageTitle', 'cookie'));
    }

    public function placeholderImage($size = null)
    {
        $imgWidth  = explode('x', $size)[0];
        $imgHeight = explode('x', $size)[1];
        $text      = $imgWidth . '×' . $imgHeight;
        $fontFile  = realpath('assets/font/solaimanLipi_bold.ttf');
        $fontSize  = round(($imgWidth - 50) / 8);
        if ($fontSize <= 9) {
            $fontSize = 9;
        }
        if ($imgHeight < 100 && $fontSize > 30) {
            $fontSize = 30;
        }

        $image     = imagecreatetruecolor($imgWidth, $imgHeight);
        $colorFill = imagecolorallocate($image, 100, 100, 100);
        $bgFill    = imagecolorallocate($image, 255, 255, 255);
        imagefill($image, 0, 0, $bgFill);
        $textBox    = imagettfbbox($fontSize, 0, $fontFile, $text);
        $textWidth  = abs($textBox[4] - $textBox[0]);
        $textHeight = abs($textBox[5] - $textBox[1]);
        $textX      = ($imgWidth - $textWidth) / 2;
        $textY      = ($imgHeight + $textHeight) / 2;
        header('Content-Type: image/jpeg');
        imagettftext($image, $fontSize, 0, $textX, $textY, $colorFill, $fontFile, $text);
        imagejpeg($image);
        imagedestroy($image);
    }

    public function maintenance()
    {
        $pageTitle = 'Maintenance Mode';
        if (gs('maintenance_mode') == Status::DISABLE) {
            return to_route('home');
        }
        $maintenance = Frontend::where('data_keys', 'maintenance.data')->first();
        return view('Template::maintenance', compact('pageTitle', 'maintenance'));
    }

    public function marketplace()
    {
        Frontend::ensureMarketplaceDefaults();
        $pageTitle = "Marketplace";
        $categories = Category::active()
            ->withCount(['products' => function ($q) {
                $q->active();
            }])
            ->get();

        $popularProducts = Product::active()
            ->hasCategory()
            ->with('category')
            ->latest()
            ->get();

        $popularItemsQuery = Product::active()->hasCategory()->with('category');
        if (request()->category) {
            $popularItemsQuery->where('category_id', request()->category);
        }
        $popularItems = $popularItemsQuery->latest()->paginate(8);

        $sections    = Page::where('tempname', activeTemplate())->where('slug', 'products')->first();
        $seoContents = @$sections->seo_content;
        $seoImage    = @$seoContents->image ? getImage(getFilePath('seo') . '/' . @$seoContents->image, getFileSize('seo')) : null;

        return view('Template::marketplace.home', compact('pageTitle', 'categories', 'popularProducts', 'popularItems', 'sections', 'seoContents', 'seoImage'));
    }

    public function marketplaceShop($categoryId = null)
    {
        $pageTitle = "Shop";
        $products  = Product::active()->hasCategory();

        $activeCategoryId = $categoryId ?: request()->category;
        if ($activeCategoryId) {
            $products = $products->where('category_id', $activeCategoryId);
        }

        if (request()->search) {
            $products = $products->where('name', 'like', '%' . request()->search . '%');
        }

        if (request()->max_price) {
            $products = $products->where('price', '<=', (float) request()->max_price);
        }

        $sort = request()->sort;
        if ($sort == 'price_asc') {
            $products = $products->orderBy('price', 'asc');
        } elseif ($sort == 'price_desc') {
            $products = $products->orderBy('price', 'desc');
        } else {
            $products = $products->latest();
        }

        $maxProductPrice = (int) ceil(Product::active()->max('price') ?? 1000);
        $products    = $products->with('category')->paginate(getPaginate(16));
        $categories  = Category::active()->withCount(['products' => fn($q) => $q->active()])->get();
        $categoryId  = $activeCategoryId;
        $sections    = Page::where('tempname', activeTemplate())->where('slug', 'products')->first();
        $seoContents = @$sections->seo_content;
        $seoImage    = @$seoContents->image ? getImage(getFilePath('seo') . '/' . @$seoContents->image, getFileSize('seo')) : null;

        return view('Template::marketplace.shop', compact('pageTitle', 'products', 'categories', 'categoryId', 'maxProductPrice', 'sections', 'seoContents', 'seoImage'));
    }

    public function marketplaceAbout()
    {
        $pageTitle = "About Us";
        return view('Template::marketplace.about', compact('pageTitle'));
    }

    public function marketplaceBlog()
    {
        $pageTitle = 'Blog';
        $blogs     = Frontend::where('data_keys', 'blog.element')->latest()->paginate(9);
        return view('Template::marketplace.blog', compact('pageTitle', 'blogs'));
    }

    public function marketplaceBlogDetails($slug)
    {
        $pageTitle   = 'Blog Details';
        $blog        = Frontend::where('slug', $slug)->where('data_keys', 'blog.element')->firstOrFail();
        $latestBlogs = Frontend::where('id', '!=', $blog->id)->where('data_keys', 'blog.element')->take(5)->get();
        return view('Template::marketplace.blog_details', compact('blog', 'latestBlogs', 'pageTitle'));
    }

    public function marketplaceFaq()
    {
        $pageTitle = 'FAQ';
        return view('Template::marketplace.faq', compact('pageTitle'));
    }

    public function marketplaceContact()
    {
        $pageTitle = "Contact Us";
        $user      = auth()->user();
        return view('Template::marketplace.contact', compact('pageTitle', 'user'));
    }

    public function quickView($id)
    {
        $product = Product::active()->with('images', 'category')->findOrFail($id);
        $images  = [getImage(getFilePath('products') . '/' . $product->thumbnail, getFileSize('products'))];
        foreach ($product->images as $img) {
            $images[] = getImage(getFilePath('products') . '/' . $img->name, getFileSize('products'));
        }

        $rawVariants = is_array($product->variants) && count($product->variants) ? $product->variants : ['500g', '1kg', '2kg'];
        $basePrice   = (float) $product->price;
        $variants    = [];
        foreach ($rawVariants as $idx => $v) {
            if (str_contains($v, ':')) {
                [$vLabel, $vPrice] = array_pad(explode(':', $v, 2), 2, $basePrice);
                $vPrice = (float) $vPrice;
            } else {
                $vLabel = $v;
                $vPrice = $basePrice * ($idx + 1);
            }
            $variants[] = [
                'label'         => trim($vLabel),
                'raw_price'     => $vPrice,
                'price'         => showAmount($vPrice),
                'old_price'     => showAmount($vPrice * 1.15),
            ];
        }

        return response()->json([
            'id'            => $product->id,
            'name'          => __($product->name),
            'category'      => __(@$product->category->name),
            'raw_price'     => $variants[0]['raw_price'],
            'price'         => $variants[0]['price'],
            'old_price'     => $variants[0]['old_price'],
            'cur_sym'       => gs('cur_sym'),
            'cur_text'      => gs('cur_text'),
            'description'   => strLimit(strip_tags($product->description), 160),
            'sku'           => $product->sku ?: ('BE-' . str_pad($product->id, 6, '0', STR_PAD_LEFT)),
            'variant_label' => $product->variant_label ?: 'Select Pack',
            'variants'      => $variants,
            'in_stock'      => $product->quantity > 0,
            'bv'            => $product->bv,
            'images'        => $images,
            'details_url'   => route('product.details', ['id' => $product->id, 'slug' => slug($product->name)]),
        ]);
    }

    private function resolveVariantPrice(Product $product, ?string $variantLabel): array
    {
        $rawVariants = is_array($product->variants) && count($product->variants) ? $product->variants : ['500g', '1kg', '2kg'];
        $basePrice   = (float) $product->price;

        foreach ($rawVariants as $idx => $v) {
            if (str_contains($v, ':')) {
                [$label, $price] = array_pad(explode(':', $v, 2), 2, $basePrice);
                $price = (float) $price;
            } else {
                $label = $v;
                $price = $basePrice * ($idx + 1);
            }
            if ($variantLabel && strcasecmp(trim($label), trim($variantLabel)) === 0) {
                return ['label' => trim($label), 'price' => $price];
            }
        }

        // Default to first variant or base price
        $first = $rawVariants[0];
        if (str_contains($first, ':')) {
            [$label, $price] = array_pad(explode(':', $first, 2), 2, $basePrice);
            return ['label' => trim($label), 'price' => (float) $price];
        }
        return ['label' => trim($first), 'price' => $basePrice];
    }

    public function checkout()
    {
        $pageTitle = "Checkout";
        $user      = auth()->user();
        $coupons   = Coupon::active()->get();

        $buyNowItem = null;
        if (request()->product_id) {
            $product = Product::active()->hasCategory()->find(request()->product_id);
            if ($product) {
                $qty      = max(1, (int) request('qty', 1));
                $resolved = $this->resolveVariantPrice($product, request('variant'));
                $buyNowItem = [
                    'id'      => $product->id,
                    'name'    => __($product->name),
                    'price'   => $resolved['price'],
                    'variant' => $resolved['label'],
                    'qty'     => $qty,
                    'image'   => getImage(getFilePath('products') . '/' . $product->thumbnail, getFileSize('products')),
                    'url'     => route('product.details', ['id' => $product->id, 'slug' => slug($product->name)]),
                ];
            }
        }

        return view('Template::marketplace.checkout', compact('pageTitle', 'user', 'coupons', 'buyNowItem'));
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'code'     => 'required|string|max:50',
            'subtotal' => 'required|numeric|gt:0',
        ]);

        $coupon = Coupon::active()->where('code', strtoupper(trim($request->code)))->first();
        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired coupon code.']);
        }

        if ($request->subtotal < $coupon->min_order) {
            return response()->json([
                'success' => false,
                'message' => 'Minimum order of ' . showAmount($coupon->min_order) . ' required for this coupon.',
            ]);
        }

        $discount = $coupon->discount_type == 1
            ? round(($request->subtotal * $coupon->discount_amount) / 100, 2)
            : min((float) $coupon->discount_amount, (float) $request->subtotal);

        return response()->json([
            'success'      => true,
            'code'         => $coupon->code,
            'discount'     => $discount,
            'discount_fmt' => showAmount($discount),
            'total_fmt'    => showAmount(max(0, $request->subtotal - $discount)),
            'message'      => 'Coupon ' . $coupon->code . ' applied!',
        ]);
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:150',
            'email'            => 'required|email|max:150',
            'phone'            => 'required|string|max:50',
            'shipping_address' => 'required|string|max:500',
            'payment_method'   => 'required|in:cod,wallet,repurchase_wallet',
            'items'            => 'required|string',
        ]);

        $rawItems = json_decode($request->items, true);
        if (!is_array($rawItems) || !count($rawItems)) {
            $notify[] = ['error', 'Your cart is empty.'];
            return back()->withNotify($notify);
        }

        $user = auth()->user();
        if (in_array($request->payment_method, ['wallet', 'repurchase_wallet']) && !$user) {
            $notify[] = ['error', 'Please login to pay with your wallet balance, or choose Cash on Delivery.'];
            return back()->withNotify($notify);
        }

        $resolvedItems = [];
        $subtotal      = 0;

        foreach ($rawItems as $item) {
            $productId = (int) ($item['id'] ?? 0);
            $qty       = max(1, (int) ($item['qty'] ?? 1));
            $product   = Product::active()->hasCategory()->find($productId);

            if (!$product) {
                $notify[] = ['error', 'One of the selected products is no longer available.'];
                return back()->withNotify($notify);
            }
            if ($qty > $product->quantity) {
                $notify[] = ['error', $product->name . ' does not have enough stock available.'];
                return back()->withNotify($notify);
            }

            $variantInfo = $this->resolveVariantPrice($product, $item['variant'] ?? null);
            $lineSub     = $variantInfo['price'] * $qty;
            $subtotal   += $lineSub;

            $resolvedItems[] = [
                'product'  => $product,
                'qty'      => $qty,
                'variant'  => $variantInfo['label'],
                'price'    => $variantInfo['price'],
                'subtotal' => $lineSub,
            ];
        }

        // Coupon validation
        $couponCode     = null;
        $totalDiscount  = 0;
        if ($request->coupon_code) {
            $coupon = Coupon::active()->where('code', strtoupper(trim($request->coupon_code)))->first();
            if ($coupon && $subtotal >= $coupon->min_order) {
                $couponCode    = $coupon->code;
                $totalDiscount = $coupon->discount_type == 1
                    ? round(($subtotal * $coupon->discount_amount) / 100, 2)
                    : min((float) $coupon->discount_amount, $subtotal);
            }
        }

        $grandTotal = max(0, round($subtotal - $totalDiscount, 2));

        if ($request->payment_method === 'wallet' && $user->balance < $grandTotal) {
            $notify[] = ['error', 'Wallet balance is not sufficient. Please deposit funds or choose Cash on Delivery.'];
            return back()->withNotify($notify);
        }

        if ($request->payment_method === 'repurchase_wallet' && ($user->repurchase_balance ?? 0) < $grandTotal) {
            $notify[] = ['error', 'Repurchase Wallet balance is not sufficient.'];
            return back()->withNotify($notify);
        }

        $trx = getTrx();

        if ($request->payment_method === 'wallet') {
            $user->balance -= $grandTotal;
            $user->save();

            $transaction               = new Transaction();
            $transaction->user_id      = $user->id;
            $transaction->amount       = $grandTotal;
            $transaction->post_balance = $user->balance;
            $transaction->charge       = 0;
            $transaction->trx_type     = '-';
            $transaction->details      = 'Marketplace order #' . $trx;
            $transaction->trx          = $trx;
            $transaction->save();
        } elseif ($request->payment_method === 'repurchase_wallet') {
            $user->repurchase_balance -= $grandTotal;
            $user->save();

            $transaction               = new Transaction();
            $transaction->user_id      = $user->id;
            $transaction->amount       = $grandTotal;
            $transaction->post_balance = $user->repurchase_balance;
            $transaction->charge       = 0;
            $transaction->trx_type     = '-';
            $transaction->remark       = 'repurchase_order';
            $transaction->details      = 'Repurchase Wallet order #' . $trx;
            $transaction->trx          = $trx;
            $transaction->save();
        }

        $isRepurchase = $user && ($user->plan_id > 0 || Order::where('user_id', $user->id)->where('status', Status::ORDER_SHIPPED)->exists()) ? 1 : 0;

        $remainingDiscount = $totalDiscount;
        foreach ($resolvedItems as $idx => $entry) {
            $product = $entry['product'];
            $product->quantity -= $entry['qty'];
            $product->save();

            // Allocate discount proportionally across items
            if ($idx === count($resolvedItems) - 1) {
                $itemDiscount = $remainingDiscount;
            } else {
                $itemDiscount = $subtotal > 0 ? round(($entry['subtotal'] / $subtotal) * $totalDiscount, 2) : 0;
                $remainingDiscount -= $itemDiscount;
            }

            $order                   = new Order();
            $order->user_id          = $user ? $user->id : 0;
            $order->product_id       = $product->id;
            $order->quantity         = $entry['qty'];
            $order->variant          = $entry['variant'];
            $order->price            = $entry['price'];
            $order->total_price      = max(0, round($entry['subtotal'] - $itemDiscount, 2));
            $order->coupon_code      = $couponCode;
            $order->discount_amount  = $itemDiscount;
            $order->payment_method   = $request->payment_method;
            $order->guest_name       = $request->name;
            $order->guest_email      = $request->email;
            $order->guest_phone      = $request->phone;
            $order->shipping_address = $request->shipping_address;
            $order->is_repurchase    = $isRepurchase;
            $order->trx              = $trx;
            $order->status           = Status::ORDER_PENDING;
            $order->save();
        }

        $adminNotification            = new AdminNotification();
        $adminNotification->user_id   = $user ? $user->id : 0;
        $adminNotification->title     = ($user ? $user->username : 'Guest (' . $request->name . ')') . ' placed an order #' . $trx;
        $adminNotification->click_url = urlPath('admin.order.index');
        $adminNotification->save();

        if ($user) {
            notify($user, 'ORDER_PLACED', [
                'product_name' => $resolvedItems[0]['product']->name,
                'quantity'     => count($resolvedItems) > 1 ? count($resolvedItems) . ' items' : $resolvedItems[0]['qty'],
                'price'        => showAmount($resolvedItems[0]['price'], currencyFormat: false),
                'total_price'  => showAmount($grandTotal, currencyFormat: false),
                'trx'          => $trx,
            ]);
        }

        $notify[] = ['success', 'Order placed successfully!'];
        return to_route('marketplace.order.success', $trx)->withNotify($notify);
    }

    public function orderSuccess($trx)
    {
        $pageTitle = "Order Confirmation";
        $orders    = Order::where('trx', $trx)->with('product')->get();
        abort_if($orders->isEmpty(), 404);
        return view('Template::marketplace.order_success', compact('pageTitle', 'orders', 'trx'));
    }

    public function productDetails($id)
    {
        $pageTitle = "Product Details";
        $product   = Product::active()->hasCategory()->with('images', 'category')->findOrFail($id);
        $relates   = Product::active()->hasCategory()->where('category_id', $product->category_id)->where('id', '!=', $product->id)->latest()->limit(10)->get();
        $coupons   = Coupon::active()->get();

        $seoContents['social_title']       = $product->meta_title;
        $seoContents['keywords']           = $product->meta_keyword;
        $seoContents['description']        = strLimit(strip_tags($product->meta_description), 150);
        $seoContents['social_description'] = strLimit(strip_tags($product->meta_description), 150);
        $seoContents['image_size']         = getFileSize('products');
        $seoImage                          = getImage(getFilePath('products') . '/' . @$product->thumbnail, getFileSize('products'));
        return view('Template::product_detail', compact('pageTitle', 'product', 'relates', 'coupons', 'seoContents', 'seoImage'));
    }

    public function checkUsername(Request $request)
    {
        $id = User::where('username', $request->username)->first();
        if ($id) {
            return response()->json(['success' => true, 'msg' => "<span class='help-block'><strong class='text-success'>Referrer username matched</strong></span>
            <input type='hidden' id='referrer_id' value='$id->id' name='referrer_id'>"]);
        } else {
            return response()->json(['success' => false, 'msg' => "<span class='help-block'><strong class='text-danger'>Referrer username not found</strong></span>"]);
        }
    }

    public function userPosition(Request $request)
    {

        if (!$request->referrer) {
            return response()->json(['success' => false, 'msg' => "<span class='help-block'><strong class='text-danger'>Inter Referral name first</strong></span>"]);
        }
        if (!$request->position) {
            return response()->json(['success' => false, 'msg' => "<span class='help-block'><strong class='text-danger'>Select your position*</strong></span>"]);
        }
        $user       = User::find($request->referrer);
        $pos        = getPosition($user->id, $request->position);
        $join_under = User::find($pos['pos_id']);
        if ($pos['position'] == 1)
            $position = 'Left';
        else {
            $position = 'Right';
        }
        return response()->json(['success' => true, 'msg' => "<span class='help-block'><strong class='text-success'>You are joining under $join_under->username at $position  </strong></span>"]);
    }
}
