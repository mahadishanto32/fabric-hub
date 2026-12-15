<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    /** GET /about */
    public function about()
    {
        $categories = Category::with('imageFile')->where('active', true)->orderBy('name')->get();

        $stats = [
            'fabrics' => DB::table('products')->count(),
            'categories' => $categories->count(),
            'variants' => DB::table('product_variants')->count(),
        ];

        return view('frontend.others.about', compact('categories', 'stats'));
    }

    /** GET /contact */
    public function contact()
    {
        return view('frontend.others.contact');
    }

    /** GET /contact (form submit) */
    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'email' => ['nullable', 'email', 'max:160'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'phone.regex' => 'Enter a valid Bangladeshi mobile number (e.g. 01XXXXXXXXX).',
        ]);

        DB::table('contact_messages')->insert([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'subject' => $data['subject'],
            'message' => $data['message'],
            'status' => 'new',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('contact_sent', 'Thanks for reaching out! Our team will contact you within one business day.');
    }

    /** GET /request-quote */
    public function quotationCreate()
    {
        $categories = Category::where('active', true)->orderBy('name')->get();

        return view('frontend.others.quotation', compact('categories'));
    }

    /** POST /request-quote */
    public function quotationStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'email' => ['nullable', 'email', 'max:160'],
            'company' => ['nullable', 'string', 'max:160'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'quantity' => ['required', 'numeric', 'min:1'],
            'unit' => ['required', 'string', 'in:kg,metre,piece'],
            'deadline' => ['nullable', 'date', 'after:today'],
            'message' => ['nullable', 'string', 'max:2000'],
        ], [
            'phone.regex' => 'Enter a valid Bangladeshi mobile number (e.g. 01XXXXXXXXX).',
            'quantity.min' => 'Please tell us the quantity you need.',
        ]);

        DB::table('quotation_requests')->insert([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'company' => $data['company'] ?? null,
            'category_id' => $data['category_id'] ?? null,
            'quantity' => $data['quantity'],
            'unit' => $data['unit'],
            'deadline' => $data['deadline'] ?? null,
            'message' => $data['message'] ?? null,
            'status' => 'new',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('quotation.create')
            ->with('quote_sent', 'Your quotation request has been received. We will send pricing within one business day.');
    }

    /** POST /newsletter */
    public function newsletter(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:160'],
        ]);

        DB::table('newsletter_subscribers')->updateOrInsert(
            ['email' => $data['email']],
            ['created_at' => now(), 'updated_at' => now()]
        );

        return back()->with('newsletter_subscribed', 'You are on the list! Watch your inbox for new arrivals.');
    }
}
