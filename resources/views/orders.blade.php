<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>បញ្ជីការកុម្ម៉ង់ - កាហ្វេរីករាយ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Kantumruy Pro', sans-serif;
            background-color: #FAF6F0;
            color: #291D15;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-white border-b border-amber-900/10 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('shop.index') }}" class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-xl bg-[#4A2C18] text-amber-300 flex items-center justify-center text-xl">
                    ☕
                </div>
                <div>
                    <span class="block text-lg font-bold text-[#291D15] leading-tight">កាហ្វេរីករាយ</span>
                    <span class="block text-[11px] text-stone-500">Order Management</span>
                </div>
            </a>

            <div class="flex items-center gap-2">
                <a href="{{ route('shop.products') }}" class="bg-amber-100 hover:bg-amber-200 text-[#4A2C18] px-3.5 py-2 rounded-full text-xs sm:text-sm font-semibold transition">
                    📋 Manage Categories
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-700 px-4 py-2 rounded-full text-sm font-semibold transition">
                        ចាកចេញ
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 flex-1">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#291D15]">📋 បញ្ជីការកុម្ម៉ង់ទាំងអស់</h1>
                <p class="text-sm text-stone-500 mt-1">ពិនិត្យមើលព័ត៌មានអតិថិជន មុខភេសជ្ជៈ និងស្ថានភាពការកុម្ម៉ង់</p>
            </div>
            <div class="bg-white border border-stone-200 px-4 py-2 rounded-xl text-sm font-semibold">
                សរុប៖ <span class="text-[#4A2C18] font-extrabold">{{ $orders->count() }}</span> វិក្កយបត្រ
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-semibold">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if($orders->isEmpty())
            <div class="bg-white rounded-3xl border border-dashed border-stone-300 p-14 text-center">
                <div class="text-4xl mb-2">🧾</div>
                <p class="font-bold text-stone-700">មិនទាន់មានការកុម្ម៉ង់នៅឡើយទេ</p>
                <p class="text-sm text-stone-400 mt-1">សាកល្បងកុម្ម៉ង់ភេសជ្ជៈពីទំព័រដើម ដើម្បីមើលវិក្កយបត្រនៅទីនេះ</p>
            </div>
        @else
            <div class="space-y-5">
                @foreach($orders as $order)
                    <div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-5 space-y-4">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-stone-100">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-base font-extrabold text-[#4A2C18]">{{ $order->order_number }}</span>
                                    <span class="text-xs bg-amber-100 text-[#4A2C18] font-semibold px-2.5 py-0.5 rounded-full">
                                        {{ $order->order_type === 'delivery' ? '🛵 ដឹកជញ្ជូន' : '🏪 យកនៅហាង' }}
                                    </span>
                                    <span class="text-xs bg-stone-100 text-stone-700 font-semibold px-2.5 py-0.5 rounded-full uppercase">
                                        💳 {{ $order->payment_method }}
                                    </span>
                                    @if($order->promo_code)
                                        <span class="text-xs bg-emerald-50 text-emerald-700 font-semibold px-2.5 py-0.5 rounded-full">
                                            🎟️ {{ $order->promo_code }}
                                        </span>
                                    @endif
                                </div>
                                <div class="text-sm text-stone-700">
                                    អតិថិជន៖ <strong>{{ $order->customer_name }}</strong> • ទូរស័ព្ទ៖ <strong>{{ $order->customer_phone }}</strong>
                                </div>
                                @if($order->delivery_address)
                                    <div class="text-xs text-stone-500">📍 អាសយដ្ឋាន៖ {{ $order->delivery_address }}</div>
                                @endif
                            </div>

                            <!-- Status Form -->
                            <form action="{{ route('shop.orders.status', $order) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="border border-stone-300 rounded-xl px-3 py-2 text-xs sm:text-sm bg-stone-50 font-semibold">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>⏳ រង់ចាំ (Pending)</option>
                                    <option value="preparing" {{ $order->status === 'preparing' ? 'selected' : '' }}>🥤 កំពុងឆុង (Preparing)</option>
                                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>✅ រួចរាល់ (Completed)</option>
                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>❌ បោះបង់ (Cancelled)</option>
                                </select>
                                <button type="submit" class="bg-[#4A2C18] hover:bg-[#291D15] text-white px-3.5 py-2 rounded-xl text-xs sm:text-sm font-bold transition">
                                    រក្សាទុក
                                </button>
                            </form>
                        </div>

                        <!-- Order Items -->
                        <div class="space-y-2">
                            @foreach($order->items as $item)
                                <div class="flex flex-wrap items-center justify-between gap-2 bg-[#FAF6F0] px-4 py-2.5 rounded-xl text-xs sm:text-sm">
                                    <div>
                                        <strong class="text-[#291D15]">{{ $item->product->name ?? 'ភេសជ្ជៈ' }}</strong>
                                        <span class="bg-amber-200/80 text-[#4A2C18] font-bold px-1.5 py-0.5 rounded ml-1">{{ $item->size }}</span>
                                        <span class="text-stone-500 ml-2">
                                            ស្ករ៖ {{ $item->sugar_level }} • ទឹកកក៖ {{ $item->ice_level }}
                                            @if(!empty($item->toppings))
                                                • Toppings៖ {{ implode(', ', $item->toppings) }}
                                            @endif
                                        </span>
                                    </div>
                                    <div class="font-bold text-[#4A2C18]">
                                        x{{ $item->quantity }} — ${{ number_format($item->unit_price * $item->quantity, 2) }}
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Totals -->
                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 text-xs sm:text-sm">
                            <div class="text-stone-400">
                                កាលបរិច្ឆេទ៖ {{ $order->created_at->format('d/m/Y H:i') }}
                            </div>
                            <div class="text-right space-y-0.5">
                                <div class="text-stone-500">
                                    តម្លៃបឋម៖ <strong>${{ number_format($order->subtotal, 2) }}</strong>
                                    @if($order->discount > 0)
                                        • បញ្ចុះតម្លៃ៖ <strong class="text-emerald-700">-${{ number_format($order->discount, 2) }}</strong>
                                    @endif
                                </div>
                                <div class="text-base font-extrabold text-[#4A2C18]">
                                    សរុបត្រូវបង់៖ ${{ number_format($order->total, 2) }} ({{ number_format($order->total * 4100) }} ៛)
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>

</body>
</html>