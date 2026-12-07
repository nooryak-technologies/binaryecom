<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $pageTitle = 'Manage Coupons';
        $coupons   = Coupon::latest()->paginate(getPaginate());
        return view('admin.coupon.index', compact('pageTitle', 'coupons'));
    }

    public function store(Request $request, $id = 0)
    {
        $request->validate([
            'code'            => 'required|string|max:50|unique:coupons,code,' . $id,
            'title'           => 'required|string|max:150',
            'subtitle'        => 'nullable|string|max:255',
            'badge_text'      => 'nullable|string|max:80',
            'discount_type'   => 'required|in:1,2',
            'discount_amount' => 'required|numeric|gt:0',
            'min_order'       => 'nullable|numeric|gte:0',
        ]);

        if ($id) {
            $coupon       = Coupon::findOrFail($id);
            $notification = 'Coupon updated successfully';
        } else {
            $coupon       = new Coupon();
            $notification = 'Coupon created successfully';
        }

        $coupon->code            = strtoupper(trim($request->code));
        $coupon->title           = $request->title;
        $coupon->subtitle        = $request->subtitle;
        $coupon->badge_text      = $request->badge_text ?: 'SPECIAL OFFER';
        $coupon->discount_type   = $request->discount_type;
        $coupon->discount_amount = $request->discount_amount;
        $coupon->min_order       = $request->min_order ?? 0;
        $coupon->save();

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return Coupon::changeStatus($id);
    }

    public function delete($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();

        $notify[] = ['success', 'Coupon deleted successfully'];
        return back()->withNotify($notify);
    }
}
