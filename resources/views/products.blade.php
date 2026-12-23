<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>គ្រប់គ្រងភេសជ្ជៈ - កាហ្វេរីករាយ</title>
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('shop.index') }}" class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-xl bg-[#4A2C18] text-amber-300 flex items-center justify-center text-xl">
                    ☕
                </div>
                <div>
                    <span class="block text-lg font-bold text-[#291D15] leading-tight">កាហ្វេរីករាយ</span>
                    <span class="block text-[11px] text-stone-500">Menu Management</span>
                </div>
            </a>

            <div class="flex items-center gap-2">
                <a href="{{ route('shop.orders') }}" class="bg-amber-100 hover:bg-amber-200 text-[#4A2C18] px-3.5 py-2 rounded-full text-xs sm:text-sm font-semibold transition">
                    📋 ការកុម្ម៉ង់
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-700 px-3.5 py-2 rounded-full text-xs sm:text-sm font-semibold transition">
                        ចាកចេញ
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 flex-1 space-y-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#291D15]">🥤 គ្រប់គ្រងបញ្ជីភេសជ្ជៈ</h1>
            <p class="text-sm text-stone-500 mt-1">បន្ថែមមុខភេសជ្ជៈថ្មី កែប្រែតម្លៃ ឬលុបភេសជ្ជៈចេញពីប្រព័ន្ធ</p>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-semibold">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <!-- Form Add New Drink -->
            <div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-5 lg:sticky lg:top-24">
                <h2 class="text-lg font-bold text-[#291D15] mb-4">+ បន្ថែមភេសជ្ជៈថ្មី</h2>

                <form action="{{ route('shop.products.store') }}" method="POST" class="space-y-3.5">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">ឈ្មោះភេសជ្ជៈ *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="ឧ. កាហ្វេដូងក្រអូប" class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">ប្រភេទ *</label>
                            <select name="category" required class="w-full border border-stone-300 rounded-xl px-3 py-2 text-sm bg-white">
                                <option value="coffee">កាហ្វេ</option>
                                <option value="milk_tea">តែទឹកដោះគោ</option>
                                <option value="special">ពិសេស</option>
                                <option value="juice">ទឹកផ្លែឈើ</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">តម្លៃ (USD $) *</label>
                            <input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" required placeholder="2.50" class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Link រូបភាព (URL)</label>
                        <input type="url" name="image" value="{{ old('image') }}" placeholder="https://..." class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">ការពិពណ៌នា</label>
                        <textarea name="description" rows="2" placeholder="រសជាតិ គ្រឿងផ្សំ..." class="w-full border border-stone-300 rounded-xl px-3.5 py-2 text-sm">{{ old('description') }}</textarea>
                    </div>

                    <label class="flex items-center gap-2 text-sm text-stone-700 cursor-pointer pt-1">
                        <input type="checkbox" name="is_popular" value="1" {{ old('is_popular') ? 'checked' : '' }} class="rounded accent-[#4A2C18]">
                        <span>ដាក់ជាភេសជ្ជៈពេញនិយម (⭐)</span>
                    </label>

                    <button type="submit" class="w-full bg-[#4A2C18] hover:bg-[#291D15] text-white py-2.5 rounded-xl text-sm font-bold shadow transition">
                        + រក្សាទុកភេសជ្ជៈ
                    </button>
                </form>
            </div>

            <!-- Existing Drinks List -->
            <div class="lg:col-span-2 space-y-4">
                @foreach($products as $product)
                    <div class="product-card bg-white rounded-2xl border border-stone-200/80 shadow-sm p-4 space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3.5">
                                <img
                                    src="{{ $product->image ?: 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=600' }}"
                                    alt="{{ $product->name }}"
                                    class="w-16 h-16 rounded-xl object-cover bg-stone-100 shrink-0"
                                >
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-bold text-base text-[#291D15]">{{ $product->name }}</span>
                                        @if($product->is_popular)
                                            <span class="text-xs bg-amber-100 text-[#4A2C18] font-bold px-2 py-0.5 rounded-full">⭐ ពេញនិយម</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-stone-500 mt-0.5">
                                        ប្រភេទ៖ <strong>{{ $product->category }}</strong> • តម្លៃ៖ <strong class="text-[#4A2C18]">${{ number_format($product->price, 2) }}</strong> ({{ number_format($product->price * 4100) }} ៛)
                                    </div>
                                </div>
                            </div>

                            <!-- ប៊ូតុងកែប្រែ និងលុប នៅជិតគ្នា -->
                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    onclick="const box = this.closest('.product-card').querySelector('.edit-box'); box.classList.toggle('hidden');"
                                    class="bg-amber-100 hover:bg-amber-200 text-[#4A2C18] px-3 py-1.5 rounded-xl text-xs font-bold transition"
                                >
                                    ✏️ កែប្រែ
                                </button>

                                <form action="{{ route('shop.products.destroy', $product) }}" method="POST" onsubmit="return confirm('តើអ្នកពិតជាចង់លុបភេសជ្ជៈនេះមែនឬ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-700 px-3 py-1.5 rounded-xl text-xs font-bold transition">
                                        🗑️ លុប
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Quick Edit Form -->
                        <div class="edit-box hidden border-t border-stone-100 pt-3">
                            <form action="{{ route('shop.products.update', $product) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-[#FAF6F0] p-3.5 rounded-xl">
                                @csrf
                                @method('PUT')

                                <input type="text" name="name" value="{{ $product->name }}" required class="border border-stone-300 rounded-lg px-3 py-1.5 text-xs sm:text-sm bg-white">
                                <input type="number" step="0.01" min="0" name="price" value="{{ $product->price }}" required class="border border-stone-300 rounded-lg px-3 py-1.5 text-xs sm:text-sm bg-white">

                                <select name="category" class="border border-stone-300 rounded-lg px-3 py-1.5 text-xs sm:text-sm bg-white">
                                    <option value="coffee" {{ $product->category === 'coffee' ? 'selected' : '' }}>កាហ្វេ</option>
                                    <option value="milk_tea" {{ $product->category === 'milk_tea' ? 'selected' : '' }}>តែទឹកដោះគោ</option>
                                    <option value="special" {{ $product->category === 'special' ? 'selected' : '' }}>ពិសេស / ម៉ាត់ឆា</option>
                                    <option value="juice" {{ $product->category === 'juice' ? 'selected' : '' }}>ទឹកផ្លែឈើ</option>
                                </select>

                                <input type="url" name="image" value="{{ $product->image }}" placeholder="Link រូបភាព" class="border border-stone-300 rounded-lg px-3 py-1.5 text-xs sm:text-sm bg-white">

                                <input type="text" name="description" value="{{ $product->description }}" placeholder="ការពិពណ៌នា" class="sm:col-span-2 border border-stone-300 rounded-lg px-3 py-1.5 text-xs sm:text-sm bg-white">

                                <div class="sm:col-span-2 flex items-center justify-between pt-1">
                                    <label class="flex items-center gap-2 text-xs font-semibold text-stone-700 cursor-pointer">
                                        <input type="checkbox" name="is_popular" value="1" {{ $product->is_popular ? 'checked' : '' }} class="rounded accent-[#4A2C18]">
                                        <span>ពេញនិយម (⭐)</span>
                                    </label>

                                    <button type="submit" class="bg-[#4A2C18] hover:bg-[#291D15] text-white px-4 py-1.5 rounded-lg text-xs font-bold transition">
                                        រក្សាការកែប្រែ
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </main>

</body>
</html>