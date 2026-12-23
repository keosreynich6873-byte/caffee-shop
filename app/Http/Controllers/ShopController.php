<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    private function checkAdmin()
    {
        if (!session('is_admin')) {
            return redirect()->route('login')->withErrors([
                'email' => 'សូម Login ជា Admin ជាមុនសិនដើម្បីចូលប្រើទំព័រនេះ។',
            ]);
        }

        return null;
    }

    public function index()
    {
        $products = Product::orderByDesc('is_popular')->latest()->get();

        return view('index', compact('products'));
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:50',
            'delivery_address' => 'nullable|string|max:500',
            'order_type' => 'required|in:delivery,pickup',
            'payment_method' => 'required|in:aba,wing,cash',
            'promo_code' => 'nullable|string|max:50',
            'cart' => 'required|array|min:1',
            'cart.*.id' => 'required|integer|exists:products,id',
            'cart.*.size' => 'required|in:M,L',
            'cart.*.sugar' => 'required|string|max:50',
            'cart.*.ice' => 'required|string|max:50',
            'cart.*.toppings' => 'nullable|array',
            'cart.*.toppings.*' => 'string|max:100',
            'cart.*.qty' => 'required|integer|min:1',
        ]);

        try {
            $order = DB::transaction(function () use ($validated) {
                $subtotal = 0;
                $preparedItems = [];

                foreach ($validated['cart'] as $item) {
                    $product = Product::findOrFail($item['id']);
                    $toppings = $item['toppings'] ?? [];

                    // គណនាតម្លៃក្នុងមួយកែវ (Size L +$0.50, Toppings +$0.50/មុខ)
                    $unitPrice = (float) $product->price;
                    if ($item['size'] === 'L') {
                        $unitPrice += 0.50;
                    }
                    $unitPrice += count($toppings) * 0.50;
                    $unitPrice = round($unitPrice, 2);

                    $qty = (int) $item['qty'];
                    $lineTotal = round($unitPrice * $qty, 2);
                    $subtotal += $lineTotal;

                    $preparedItems[] = [
                        'product_id' => $product->id,
                        'size' => $item['size'],
                        'sugar_level' => $item['sugar'],
                        'ice_level' => $item['ice'],
                        'toppings' => $toppings,
                        'quantity' => $qty,
                        'unit_price' => $unitPrice,
                    ];
                }

                $subtotal = round($subtotal, 2);

                // កូដបញ្ចុះតម្លៃ COFFEE10 (បញ្ចុះ 10%)
                $discount = 0;
                $promoCode = strtoupper(trim($validated['promo_code'] ?? ''));
                if ($promoCode === 'COFFEE10') {
                    $discount = round($subtotal * 0.10, 2);
                }

                $total = max(0, round($subtotal - $discount, 2));
                $orderNumber = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

                $order = Order::create([
                    'order_number' => $orderNumber,
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'delivery_address' => $validated['delivery_address'] ?? null,
                    'order_type' => $validated['order_type'],
                    'payment_method' => $validated['payment_method'],
                    'promo_code' => $promoCode ?: null,
                    'subtotal' => $subtotal,
                    'discount' => $discount,
                    'total' => $total,
                    'status' => 'pending',
                ]);

                foreach ($preparedItems as $preparedItem) {
                    $order->items()->create($preparedItem);
                }

                return $order;
            });

            return response()->json([
                'success' => true,
                'message' => 'ការកុម្ម៉ង់របស់អ្នកត្រូវបានទទួលជោគជ័យ!',
                'order_number' => $order->order_number,
                'total_usd' => number_format((float) $order->total, 2),
                'total_khr' => number_format((float) $order->total * 4100),
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'មានបញ្ហាក្នុងការរក្សាទុកការកុម្ម៉ង់។ សូមព្យាយាមម្តងទៀត។',
            ], 500);
        }
    }

    public function orders()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $orders = Order::with('items.product')->latest()->get();

        return view('orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,preparing,completed,cancelled',
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return redirect()->route('shop.orders')->with('success', 'បានកែប្រែស្ថានភាពការកុម្ម៉ង់រួចរាល់!');
    }

    public function products()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $products = Product::latest()->get();

        return view('products', compact('products'));
    }

    public function storeProduct(Request $request)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:coffee,milk_tea,special,juice',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|url|max:1000',
            'is_popular' => 'nullable|boolean',
        ]);

        $validated['is_popular'] = $request->boolean('is_popular');

        Product::create($validated);

        return redirect()->route('shop.products')->with('success', 'បានបន្ថែមភេសជ្ជៈថ្មីចូលបញ្ជីរួចរាល់!');
    }

    public function updateProduct(Request $request, Product $product)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:coffee,milk_tea,special,juice',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|url|max:1000',
            'is_popular' => 'nullable|boolean',
        ]);

        $validated['is_popular'] = $request->boolean('is_popular');

        $product->update($validated);

        return redirect()->route('shop.products')->with('success', 'បានកែប្រែព័ត៌មានភេសជ្ជៈរួចរាល់!');
    }

    public function destroyProduct(Product $product)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        if (OrderItem::where('product_id', $product->id)->exists()) {
            return redirect()->route('shop.products')->withErrors([
                'product' => 'មិនអាចលុបភេសជ្ជៈនេះបានទេ ព្រោះវាមានក្នុងប្រវត្តិការកុម្ម៉ង់។',
            ]);
        }

        $product->delete();

        return redirect()->route('shop.products')->with('success', 'បានលុបភេសជ្ជៈចេញពីបញ្ជីរួចរាល់!');
    }
}