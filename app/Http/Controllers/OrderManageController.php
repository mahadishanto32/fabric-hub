<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class OrderManageController extends Controller
{
    private const DIR = 'uploads/customer-designs';

    // delivered => Inventory থেকে বিয়োগ; cancelled/returned/revoke/partial => স্টক ফেরত (OrderStockService দেখুন)
    public const STATUSES = ['pending', 'processing', 'shipped', 'delivered', 'partial', 'returned', 'cancelled', 'revoke'];

    public const PAYMENT_STATUSES = ['pending', 'paid', 'failed', 'refunded'];

    public function index(Request $request)
    {
        $orders = Order::with('design:id,order_id,front_preview,back_preview,image')
            ->withCount('items')
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = '%'.$request->search.'%';
                $q->where(fn ($w) => $w->where('order_number', 'like', $s)
                    ->orWhere('customer_name', 'like', $s)
                    ->orWhere('customer_phone', 'like', $s));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('payment_status'), fn ($q) => $q->where('payment_status', $request->payment_status))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => self::STATUSES,
            'paymentStatuses' => self::PAYMENT_STATUSES,
        ]);
    }

    public function create()
    {
        return view('admin.orders.create', ['order' => new Order(['payment_method' => 'cod', 'status' => 'pending', 'payment_status' => 'pending'])] + $this->formData());
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $order = DB::transaction(function () use ($data) {
            $order = Order::create([
                'customer_id' => null,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'shipping_address' => $data['shipping_address'],
                'subtotal' => 0,
                'discount_amount' => $data['discount_amount'] ?? 0,
                'vat_amount' => $data['vat_amount'] ?? 0,
                'net_amount' => 0,
                'payment_method' => $data['payment_method'],
                'payment_holder_name' => $data['payment_holder_name'] ?? null,
                'transaction_id' => $data['transaction_id'] ?? null,
                'payment_status' => $data['payment_status'],
                'status' => $data['status'],
                'order_log_note' => now()->format('Y-m-d H:i').' - Order created by admin.',
                'notes' => $data['notes'] ?? null,
            ]);

            return $order;
        });

        return redirect()->route('admin.orders.show', $order)->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {

        $order->load(['items', 'design']);

        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {

        $order->load(['items', 'design']);

        return view('admin.orders.edit', ['order' => $order] + $this->formData());
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($data, $order) {
            $log = trim(($order->order_log_note ?? '')."\n".now()->format('Y-m-d H:i').' - Updated by admin'
                .($order->status !== $data['status'] ? " (status: {$order->status} → {$data['status']})" : '').'.');

            $order->update([
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'shipping_address' => $data['shipping_address'],
                'discount_amount' => $data['discount_amount'] ?? 0,
                'vat_amount' => $data['vat_amount'] ?? 0,
                'payment_method' => $data['payment_method'],
                'payment_holder_name' => $data['payment_holder_name'] ?? null,
                'transaction_id' => $data['transaction_id'] ?? null,
                'payment_status' => $data['payment_status'],
                'status' => $data['status'],
                'order_log_note' => $log,
                'notes' => $data['notes'] ?? null,
            ]);

        });

        return redirect()->route('admin.orders.show', $order)->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {

            if ($order->design) {
                $this->deleteFile($order->design->front_preview);
                $this->deleteFile($order->design->back_preview);
                $order->design->delete();
            }
            $order->items()->delete();
            $order->delete();
        });

        return redirect()->route('admin.orders.index')->with('success', 'Order deleted.');
    }

    /* ------------------------------------------------------------ */

    private function rules(): array
    {
        return [
            'customer_name' => 'required|string|max:255',
            'customer_phone' => ['required', 'string', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'shipping_address' => 'required|string|max:1000',
            'payment_method' => 'required|in:cod,bkash,card',
            'payment_holder_name' => 'nullable|string|max:255',
            'transaction_id' => 'required_if:payment_method,bkash,card|nullable|string|max:100',
            'payment_status' => 'required|in:'.implode(',', self::PAYMENT_STATUSES),
            'status' => 'required|in:'.implode(',', self::STATUSES),
            'discount_amount' => 'nullable|numeric|min:0',
            'vat_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.variant_id' => 'required|integer|distinct',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.returned_quantity' => 'nullable|integer|min:0',
            'front_preview' => 'nullable|image|max:5120',
            'back_preview' => 'nullable|image|max:5120',
            'remove_front' => 'nullable|boolean',
            'remove_back' => 'nullable|boolean',
        ];
    }

    private function formData(): array
    {
        $variants = ProductVariant::where('active', 1)->orderBy('product_id')->get();

        return [
            'variants' => $variants,
            'products' => Product::whereIn('id', $variants->pluck('product_id')->unique())->pluck('name', 'id'),
            'statuses' => self::STATUSES,
            'paymentStatuses' => self::PAYMENT_STATUSES,
        ];
    }

    private function deleteFile(?string $path): void
    {
        if ($path && str_starts_with($path, self::DIR.'/') && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}
