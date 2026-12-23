<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>កាហ្វេរីករាយ - ហាងកាហ្វេ និងតែទឹកដោះគោ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Kantumruy Pro', sans-serif;
            background-color: #FAF6F0;
            color: #291D15;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen flex flex-col" x-data="coffeeShopApp()">

    <!-- Top Promo Bar -->
    <!-- <div class="bg-[#291D15] text-amber-100 text-xs sm:text-sm py-2 px-4 text-center">
        ✨ ស្វាគមន៍មកកាន់ <strong class="text-amber-300">កាហ្វេរីករាយ</strong> — ប្រើកូដ <span class="bg-amber-400 text-[#291D15] font-bold px-2 py-0.5 rounded mx-1">COFFEE10</span> បញ្ចុះតម្លៃភ្លាមៗ <strong>10%</strong>!
    </div> -->

    <!-- Header / Navbar -->
    <!-- Header -->
<header class="bg-[#FAF6F0]/95 backdrop-blur-md border-b border-amber-900/10 sticky top-0 z-40 transition">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 py-2.5 flex items-center justify-between gap-4">
        <!-- Brand Logo -->
        <a href="{{ route('shop.index') }}" class="flex items-center gap-3 shrink-0 group">
            <div class="w-11 h-11 rounded-2xl bg-[#3B1E0E] text-amber-200 flex items-center justify-center text-xl shadow-sm group-hover:scale-105 transition">
                ☕
            </div>
            <div>
                <span class="block text-lg sm:text-xl font-extrabold text-[#291D15] leading-tight tracking-tight">កាហ្វេរីករាយ</span>
                <span class="block text-[11px] text-stone-500">រសជាតិដើម ឈ្ងុយឆ្ងាញ់គ្រប់ដំណក់</span>
            </div>
        </a>

        <!-- Navigation Links (Desktop) -->
        <nav class="hidden lg:flex items-center gap-6 text-sm font-semibold text-stone-700">
            <a href="{{ route('shop.index') }}" class="text-[#3B1E0E] hover:text-amber-700 transition">ទំព័រដើម</a>
            <a href="#menu-section" @click="activeCategory = 'all'; searchQuery = ''" class="hover:text-[#3B1E0E] transition">ម៉ឺនុយភេសជ្ជៈ</a>
            <a href="#promotions-section" class="hover:text-[#3B1E0E] transition">ប្រូម៉ូសិនពិសេស</a>
            <a href="#about-section" class="hover:text-[#3B1E0E] transition">អំពីយើង</a>
        </nav>

        <!-- Search + Admin and Cart Actions -->
        <div class="flex items-center gap-2.5 shrink-0">
            <div class="hidden md:flex items-center bg-white border border-stone-200 focus-within:border-[#4A2C18] focus-within:ring-2 focus-within:ring-amber-900/10 rounded-full px-3.5 py-1.5 w-52 xl:w-60 transition shadow-2xs">
                <span class="text-stone-400 text-sm mr-2">🔍</span>
                <input
                    type="text"
                    x-model="searchQuery"
                    placeholder="ស្វែងរកភេសជ្ជៈ..."
                    class="w-full bg-transparent text-xs sm:text-sm text-[#291D15] placeholder:text-stone-400 focus:outline-none"
                >
            </div>

            <a
                href="{{ route('shop.products') }}"
                class="bg-white hover:bg-amber-50 text-[#291D15] border border-stone-200/90 px-3.5 py-2 rounded-full text-xs sm:text-sm font-semibold shadow-2xs transition flex items-center gap-1.5"
            >
                <span>👤</span>
                <span class="hidden sm:inline">Admin</span>
            </a>

            <button
                type="button"
                @click="cartOpen = true"
                class="relative bg-[#3B1E0E] hover:bg-[#241107] text-white px-4 py-2 rounded-full text-xs sm:text-sm font-bold shadow-md hover:shadow-lg transition flex items-center gap-2 cursor-pointer"
            >
                <span>🛍️</span>
                <span>កន្ត្រក</span>
                <span
                    x-text="totalItems()"
                    class="absolute -top-1.5 -right-1.5 min-w-5 h-5 px-1 rounded-full bg-amber-400 text-[#291D15] text-[11px] font-extrabold flex items-center justify-center shadow"
                ></span>
            </button>
        </div>
    </div>
</header>

    <!-- Hero Banner -->
    <section id="promo-banner" class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-6 pb-4">
        <div class="relative isolate overflow-hidden rounded-4xl bg-[#24140D] shadow-[0_28px_70px_-28px_rgba(63,36,20,.65)]">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_18%_0%,rgba(245,158,11,.17),transparent_38%),linear-gradient(120deg,#392116_0%,#24140D_58%,#160C08_100%)]"></div>
            <div class="absolute -left-28 -top-32 h-80 w-80 rounded-full border-40 border-amber-200/4"></div>
            <div class="absolute bottom-0 left-1/3 h-px w-1/3 bg-linear-to-r from-transparent via-amber-300/30 to-transparent"></div>

            <div class="relative grid min-h-125 grid-cols-1 lg:grid-cols-12">
                <div class="z-10 flex flex-col justify-center px-6 py-12 sm:px-10 lg:col-span-6 lg:px-14 lg:py-16">
                    <div class="mb-6 inline-flex w-fit items-center gap-2 rounded-full border border-amber-200/20 bg-amber-100/[0.07] px-3.5 py-2 text-xs font-bold text-amber-200 shadow-inner">
                        <span class="text-base">☕</span>
                        <span>ឆុងថ្មីៗដោយក្តីស្រឡាញ់</span>
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 shadow-[0_0_10px_rgba(52,211,153,.8)]"></span>
                    </div>

                    <h1 class="max-w-2xl text-[34px] font-extrabold leading-tight tracking-tight text-white sm:text-5xl lg:text-[56px]">
                        បង្កើតពេលវេលា
                        <span class="bg-linear-to-r from-amber-200 via-amber-400 to-orange-300 bg-clip-text text-transparent">ដ៏រីករាយ</span>
                        ជាមួយកាហ្វេមួយកែវ
                    </h1>

                    <p class="mt-5 max-w-xl text-sm leading-7 text-stone-300 sm:text-base">
                        កាហ្វេឈ្ងុយ តែទឹកដោះគោឈ្ងុយ និងភេសជ្ជៈស្រស់ៗ —
                        ជ្រើសរសជាតិដែលអ្នកចូលចិត្ត ហើយកែតម្រូវផ្អែម និងទឹកកកតាមចិត្ត។
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="#menu-section" class="group inline-flex items-center gap-3 rounded-full bg-amber-400 px-6 py-3.5 text-sm font-extrabold text-[#291D15] shadow-lg shadow-amber-950/30 transition hover:-translate-y-0.5 hover:bg-amber-300">
                            <span>ស្វែងរកភេសជ្ជៈដែលអ្នកចូលចិត្ត</span>
                            <span class="text-lg leading-none transition-transform group-hover:translate-x-1">→</span>
                        </a>
                        <a href="#promotions-section" class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/6 px-5 py-3.5 text-sm font-bold text-white transition hover:border-amber-200/50 hover:bg-white/10">
                            🎁 ប្រូម៉ូសិន
                        </a>
                    </div>

                    <div class="mt-9 flex flex-wrap items-center gap-x-6 gap-y-3 border-t border-white/10 pt-6 text-xs text-stone-300 sm:text-sm">
                        <div class="inline-flex items-center gap-2">
                            <span class="text-amber-300">★★★★★</span>
                            <span><strong class="text-white">4.9</strong> ពិន្ទុ</span>
                        </div>
                        <span class="hidden h-5 w-px bg-white/15 sm:block"></span>
                        <div><strong class="text-white">2.5K+</strong> អតិថិជនរីករាយ</div>
                        <span class="hidden h-5 w-px bg-white/15 sm:block"></span>
                        <div class="inline-flex items-center gap-2">
                            <span>🕒</span>
                            <span>6:30 ព្រឹក - 9:00 យប់</span>
                        </div>
                    </div>
                </div>

                <div class="relative min-h-85 p-4 pt-0 sm:p-6 sm:pt-0 lg:col-span-6 lg:min-h-125 lg:p-6">
                    <div class="relative h-full min-h-80 overflow-hidden rounded-3xl border border-white/15 shadow-2xl">
                        <img
                            src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=90"
                            alt="កាហ្វេក្រអូប និងភេសជ្ជៈស្រស់ៗ"
                            class="absolute inset-0 h-full w-full object-cover object-center"
                        >
                        <div class="absolute inset-0 bg-linear-to-t from-[#160C08]/75 via-[#160C08]/5 to-[#160C08]/10"></div>
                        <div class="absolute inset-0 bg-linear-to-r from-[#24140D]/25 via-transparent to-transparent"></div>

                        <div class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-[#24140D]/65 px-3 py-2 text-xs font-semibold text-white backdrop-blur-md sm:left-6 sm:top-6">
                            <span class="text-amber-300">✦</span>
                            <span>រសជាតិពិសេសសម្រាប់ថ្ងៃនេះ</span>
                        </div>

                        <div class="absolute bottom-4 right-4 rounded-2xl border border-white/20 bg-[#24140D]/80 px-5 py-4 text-white shadow-2xl backdrop-blur-lg sm:bottom-6 sm:right-6">
                            <div class="text-[11px] font-bold uppercase tracking-[0.16em] text-amber-200">ប្រូម៉ូសិនថ្ងៃនេះ</div>
                            <div class="mt-1 flex items-end gap-3">
                                <span class="text-4xl font-extrabold leading-none text-amber-400">-10%</span>
                                <span class="pb-0.5 text-xs font-semibold text-stone-200">ប្រើកូដ<br><strong class="text-white">COFFEE10</strong></span>
                            </div>
                        </div>
                    </div>
                    <div class="pointer-events-none absolute -bottom-5 -left-2 hidden h-24 w-24 rounded-full border border-amber-200/20 lg:block"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Promotions -->
    <section id="promotions-section" class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 scroll-mt-24">
        <div class="rounded-3xl bg-amber-100/70 border border-amber-200 p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div>
                <p class="text-sm font-bold text-amber-800">ប្រូម៉ូសិនពិសេស</p>
                <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#291D15]">បញ្ចុះតម្លៃ 10% លើការកុម្ម៉ង់របស់អ្នក</h2>
                <p class="mt-2 text-sm text-stone-700">បញ្ចូលកូដ <strong class="text-[#4A2C18]">COFFEE10</strong> នៅពេលកុម្ម៉ង់ ដើម្បីទទួលបានការបញ្ចុះតម្លៃ។</p>
            </div>
            <a href="#menu-section" class="shrink-0 rounded-full bg-[#4A2C18] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#291D15]">
                មើលម៉ឺនុយ
            </a>
        </div>
    </section>

    <!-- Category Tabs & Products -->
    <main id="menu-section" class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 flex-1 scroll-mt-24">
        <!-- Category Filter Pills -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div class="flex flex-wrap gap-2">
                <template x-for="cat in categories" :key="cat.key">
                    <button
                        @click="activeCategory = cat.key"
                        :class="activeCategory === cat.key
                            ? 'bg-[#4A2C18] text-white shadow-sm'
                            : 'bg-white text-stone-700 hover:bg-amber-100/70 border border-stone-200'"
                        class="px-4 py-2 rounded-full text-sm font-semibold transition flex items-center gap-1.5"
                    >
                        <span x-text="cat.icon"></span>
                        <span x-text="cat.label"></span>
                    </button>
                </template>
            </div>

            <div class="text-sm text-stone-500">
                បង្ហាញ <strong class="text-stone-800" x-text="filteredProducts().length"></strong> មុខភេសជ្ជៈ
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <template x-for="product in filteredProducts()" :key="product.id">
                <div class="group bg-white rounded-2xl border border-stone-200/80 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="relative h-52 overflow-hidden bg-stone-100">
                            <img
                                :src="product.image || 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=600'"
                                :alt="product.name"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                            >
                            <span
                                x-show="product.is_popular"
                                class="absolute top-3 left-3 bg-amber-400 text-[#291D15] text-xs font-bold px-2.5 py-1 rounded-full shadow"
                            >
                                ⭐ ពេញនិយម
                            </span>
                            <span
                                class="absolute top-3 right-3 bg-black/65 backdrop-blur text-white text-[11px] font-medium px-2.5 py-1 rounded-full"
                                x-text="categoryLabel(product.category)"
                            ></span>
                        </div>

                        <div class="p-4">
                            <h3 class="font-bold text-base sm:text-lg text-[#291D15] group-hover:text-[#7C4A27] transition" x-text="product.name"></h3>
                            <p class="text-xs sm:text-sm text-stone-500 mt-1.5 line-clamp-2 leading-relaxed" x-text="product.description"></p>
                        </div>
                    </div>

                    <div class="px-4 pb-4 pt-2 flex items-center justify-between border-t border-stone-100">
                        <div>
                            <div class="text-lg font-extrabold text-[#4A2C18]" x-text="'$' + parseFloat(product.price).toFixed(2)"></div>
                            <div class="text-xs text-stone-400" x-text="(parseFloat(product.price) * 4100).toLocaleString() + ' ៛'"></div>
                        </div>

                        <button
                            @click="openCustomizeModal(product)"
                            class="bg-amber-100 hover:bg-[#4A2C18] text-[#4A2C18] hover:text-white px-4 py-2 rounded-xl text-sm font-bold transition"
                        >
                            + ជ្រើសរើស
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <!-- Empty State -->
        <div x-show="filteredProducts().length === 0" x-cloak class="text-center py-16 bg-white rounded-2xl border border-dashed border-stone-300 mt-4">
            <div class="text-4xl mb-2">🍵</div>
            <p class="font-semibold text-stone-700">រកមិនឃើញភេសជ្ជៈដែលអ្នកស្វែងរកទេ</p>
            <p class="text-sm text-stone-400 mt-1">សូមសាកល្បងប្តូរពាក្យស្វែងរក ឬជ្រើសរើសប្រភេទផ្សេង</p>
        </div>
    </main>

    <!-- About Us -->
    <section id="about-section" class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 scroll-mt-24">
        <div class="rounded-3xl bg-white border border-stone-200/80 p-6 sm:p-10">
            <p class="text-sm font-bold text-amber-800">អំពីយើង</p>
            <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#291D15]">កាហ្វេរីករាយ — រសជាតិដើម ឈ្ងុយឆ្ងាញ់គ្រប់ដំណក់</h2>
            <p class="mt-4 max-w-3xl text-sm sm:text-base leading-7 text-stone-600">
                យើងផ្តល់ជូនកាហ្វេ តែទឹកដោះគោ ម៉ាត់ឆា និងទឹកផ្លែឈើ សម្រាប់ពេលវេលារីករាយរបស់អ្នក។
                អ្នកអាចជ្រើសរើសទំហំ កម្រិតផ្អែម ទឹកកក និងគ្រឿងផ្សំបន្ថែមតាមចំណូលចិត្ត។
            </p>
            <p class="mt-4 text-sm font-semibold text-[#4A2C18]">បើករៀងរាល់ថ្ងៃ 6:30 ព្រឹក - 9:00 យប់</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#291D15] text-amber-100/80 py-6 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs sm:text-sm">
            <div>© {{ date('Y') }} <strong>កាហ្វេរីករាយ</strong> — រក្សាសិទ្ធិគ្រប់យ៉ាង</div>
            <div>គាំទ្រការទូទាត់៖ ABA KHQR • Wing • សាច់ប្រាក់</div>
        </div>
    </footer>

    <!-- Customize Drink Modal -->
    <div
        x-show="selectedProduct"
        x-cloak
        class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4"
    >
        <div
            @click.away="selectedProduct = null"
            class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl max-h-[90vh] flex flex-col"
        >
            <div class="relative h-44 bg-stone-100 shrink-0">
                <img
                    :src="selectedProduct?.image || 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?w=600'"
                    :alt="selectedProduct?.name"
                    class="w-full h-full object-cover"
                >
                <button
                    @click="selectedProduct = null"
                    class="absolute top-3 right-3 w-8 h-8 rounded-full bg-black/60 text-white flex items-center justify-center hover:bg-black"
                >
                    ✕
                </button>
            </div>

            <div class="p-6 overflow-y-auto space-y-5">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="text-xl font-bold text-[#291D15]" x-text="selectedProduct?.name"></h2>
                        <span class="text-lg font-extrabold text-[#4A2C18]" x-text="'$' + currentCustomPrice().toFixed(2)"></span>
                    </div>
                    <p class="text-xs sm:text-sm text-stone-500 mt-1" x-text="selectedProduct?.description"></p>
                </div>

                <!-- Size -->
                <div>
                    <label class="block text-sm font-bold text-stone-800 mb-2">១. ទំហំកែវ</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button
                            type="button"
                            @click="custom.size = 'M'"
                            :class="custom.size === 'M' ? 'border-[#4A2C18] bg-amber-50 text-[#4A2C18] font-bold' : 'border-stone-200 text-stone-600'"
                            class="border-2 py-2.5 px-3 rounded-xl text-sm transition text-center"
                        >
                            ទំហំ M (ស្តង់ដារ)
                        </button>
                        <button
                            type="button"
                            @click="custom.size = 'L'"
                            :class="custom.size === 'L' ? 'border-[#4A2C18] bg-amber-50 text-[#4A2C18] font-bold' : 'border-stone-200 text-stone-600'"
                            class="border-2 py-2.5 px-3 rounded-xl text-sm transition text-center"
                        >
                            ទំហំ L (+$0.50)
                        </button>
                    </div>
                </div>

                <!-- Sugar Level -->
                <div>
                    <label class="block text-sm font-bold text-stone-800 mb-2">២. កម្រិតផ្អែម</label>
                    <div class="grid grid-cols-4 gap-2">
                        <template x-for="lvl in ['0%', '50%', '100%', '120%']" :key="lvl">
                            <button
                                type="button"
                                @click="custom.sugar = lvl"
                                :class="custom.sugar === lvl ? 'bg-[#4A2C18] text-white font-bold' : 'bg-stone-100 text-stone-700 hover:bg-stone-200'"
                                class="py-2 rounded-xl text-xs sm:text-sm transition"
                                x-text="lvl"
                            ></button>
                        </template>
                    </div>
                </div>

                <!-- Ice Level -->
                <div>
                    <label class="block text-sm font-bold text-stone-800 mb-2">៣. កម្រិតទឹកកក</label>
                    <div class="grid grid-cols-3 gap-2">
                        <template x-for="iceLvl in ['ទឹកកកតិច', 'ធម្មតា', 'ទឹកកកច្រើន']" :key="iceLvl">
                            <button
                                type="button"
                                @click="custom.ice = iceLvl"
                                :class="custom.ice === iceLvl ? 'bg-[#4A2C18] text-white font-bold' : 'bg-stone-100 text-stone-700 hover:bg-stone-200'"
                                class="py-2 rounded-xl text-xs sm:text-sm transition"
                                x-text="iceLvl"
                            ></button>
                        </template>
                    </div>
                </div>

                <!-- Toppings -->
                <div>
                    <label class="block text-sm font-bold text-stone-800 mb-2">៤. គ្រឿងផ្សំបន្ថែម (+$0.50 / មុខ)</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <template x-for="top in ['គុជខ្មៅ', 'ចាហួយដូង', 'ហ្វូមឈីស']" :key="top">
                            <label
                                :class="custom.toppings.includes(top) ? 'border-[#4A2C18] bg-amber-50/70' : 'border-stone-200'"
                                class="flex items-center gap-2 border rounded-xl p-2.5 text-xs sm:text-sm cursor-pointer transition"
                            >
                                <input type="checkbox" :value="top" x-model="custom.toppings" class="rounded accent-[#4A2C18]">
                                <span x-text="top"></span>
                            </label>
                        </template>
                    </div>
                </div>
            </div>

            <div class="p-4 sm:px-6 bg-stone-50 border-t flex items-center justify-between gap-3 shrink-0">
                <div>
                    <span class="text-xs text-stone-500 block">តម្លៃសរុបក្នុងមួយកែវ</span>
                    <span class="text-base font-extrabold text-[#4A2C18]" x-text="'$' + currentCustomPrice().toFixed(2) + ' (' + (currentCustomPrice() * 4100).toLocaleString() + ' ៛)'"></span>
                </div>
                <button
                    @click="addToCart()"
                    class="bg-[#4A2C18] hover:bg-[#291D15] text-white px-5 py-3 rounded-xl text-sm font-bold shadow transition"
                >
                    បញ្ចូលកន្ត្រក
                </button>
            </div>
        </div>
    </div>

    <!-- Cart & Checkout Drawer -->
    <div
        x-show="cartOpen"
        x-cloak
        class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex justify-end"
    >
        <div
            @click.away="cartOpen = false"
            class="bg-white w-full max-w-md h-full flex flex-col justify-between shadow-2xl"
        >
            <!-- Cart Header -->
            <div class="p-5 border-b flex items-center justify-between bg-[#FAF6F0]">
                <h2 class="text-lg font-bold text-[#291D15]">🛒 កន្ត្រកទំនិញ (<span x-text="totalItems()"></span>)</h2>
                <button @click="cartOpen = false" class="text-stone-500 hover:text-stone-900 text-xl font-bold">✕</button>
            </div>

            <!-- Cart Body -->
            <div class="p-5 overflow-y-auto flex-1 space-y-4">
                <template x-if="cart.length === 0">
                    <div class="text-center py-16 text-stone-400">
                        <div class="text-4xl mb-2">🥤</div>
                        <p class="font-medium text-stone-600">កន្ត្រកទំនិញរបស់អ្នកនៅទទេ</p>
                        <p class="text-xs mt-1">ចុច «+ ជ្រើសរើស» លើភេសជ្ជៈដើម្បីចាប់ផ្តើមកុម្ម៉ង់</p>
                    </div>
                </template>

                <template x-for="(item, index) in cart" :key="index">
                    <div class="bg-stone-50 border border-stone-200/70 rounded-2xl p-3.5 flex items-start justify-between gap-3">
                        <div class="space-y-1">
                            <div class="font-bold text-sm text-[#291D15]">
                                <span x-text="item.name"></span>
                                <span class="text-xs bg-amber-200/80 text-[#4A2C18] px-1.5 py-0.5 rounded ml-1" x-text="item.size"></span>
                            </div>
                            <div class="text-xs text-stone-500">
                                ស្ករ៖ <strong x-text="item.sugar"></strong> • ទឹកកក៖ <strong x-text="item.ice"></strong>
                            </div>
                            <div x-show="item.toppings.length > 0" class="text-xs text-[#7C4A27] font-medium">
                                + Toppings: <span x-text="item.toppings.join(', ')"></span>
                            </div>
                            <div class="text-sm font-extrabold text-[#4A2C18] pt-1" x-text="'$' + (item.unitPrice * item.qty).toFixed(2)"></div>
                        </div>

                        <div class="flex items-center gap-1.5 bg-white border rounded-xl p-1">
                            <button @click="updateQty(index, -1)" class="w-6 h-6 rounded-lg hover:bg-stone-100 font-bold text-stone-700">-</button>
                            <span x-text="item.qty" class="w-5 text-center text-xs font-bold"></span>
                            <button @click="updateQty(index, 1)" class="w-6 h-6 rounded-lg hover:bg-stone-100 font-bold text-stone-700">+</button>
                        </div>
                    </div>
                </template>

                <!-- Checkout Form -->
                <div x-show="cart.length > 0" class="pt-4 border-t space-y-3">
                    <h3 class="font-bold text-sm text-[#291D15]">ព័ត៌មានសម្រាប់ការកុម្ម៉ង់</h3>

                    <input
                        type="text"
                        x-model="customer.name"
                        placeholder="ឈ្មោះអតិថិជន *"
                        class="w-full border border-stone-300 focus:border-[#4A2C18] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none"
                    >
                    <input
                        type="text"
                        x-model="customer.phone"
                        placeholder="លេខទូរស័ព្ទ *"
                        class="w-full border border-stone-300 focus:border-[#4A2C18] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none"
                    >
                    <input
                        type="text"
                        x-model="customer.address"
                        placeholder="អាសយដ្ឋានដឹកជញ្ជូន (ឬ មកយកផ្ទាល់)"
                        class="w-full border border-stone-300 focus:border-[#4A2C18] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none"
                    >

                    <div class="grid grid-cols-2 gap-2">
                        <select x-model="customer.order_type" class="border border-stone-300 rounded-xl px-3 py-2.5 text-xs sm:text-sm bg-white">
                            <option value="delivery">🛵 ដឹកជញ្ជូន</option>
                            <option value="pickup">🏪 យកនៅហាង</option>
                        </select>
                        <select x-model="customer.payment" class="border border-stone-300 rounded-xl px-3 py-2.5 text-xs sm:text-sm bg-white">
                            <option value="aba">🏦 ABA KHQR</option>
                            <option value="wing">🕊️ Wing</option>
                            <option value="cash">💵 សាច់ប្រាក់</option>
                        </select>
                    </div>

                    <input
                        type="text"
                        x-model="customer.promo"
                        placeholder="កូដបញ្ចុះតម្លៃ (សាកល្បង COFFEE10)"
                        class="w-full border border-stone-300 focus:border-[#4A2C18] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none uppercase"
                    >
                </div>
            </div>

            <!-- Cart Footer Summary -->
            <div x-show="cart.length > 0" class="p-5 border-t bg-[#FAF6F0] space-y-2">
                <div class="flex justify-between text-xs sm:text-sm text-stone-600">
                    <span>តម្លៃសរុបបឋម</span>
                    <span class="font-semibold" x-text="'$' + subtotal().toFixed(2)"></span>
                </div>
                <div x-show="discountAmount() > 0" class="flex justify-between text-xs sm:text-sm text-emerald-700 font-semibold">
                    <span>បញ្ចុះតម្លៃ (COFFEE10 -10%)</span>
                    <span x-text="'-$' + discountAmount().toFixed(2)"></span>
                </div>
                <div class="flex justify-between items-baseline pt-2 border-t border-stone-200">
                    <span class="font-bold text-base text-[#291D15]">សរុបត្រូវបង់</span>
                    <div class="text-right">
                        <div class="text-lg font-extrabold text-[#4A2C18]" x-text="'$' + grandTotal().toFixed(2)"></div>
                        <div class="text-xs text-stone-500" x-text="(grandTotal() * 4100).toLocaleString() + ' ៛'"></div>
                    </div>
                </div>

                <button
                    @click="submitOrder()"
                    :disabled="loading"
                    class="w-full mt-3 bg-[#4A2C18] hover:bg-[#291D15] disabled:opacity-60 text-white py-3 rounded-xl font-bold text-sm shadow transition"
                >
                    <span x-show="!loading">✅ បញ្ជាក់ការកុម្ម៉ង់</span>
                    <span x-show="loading">កំពុងរក្សាទុកការកុម្ម៉ង់...</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        function coffeeShopApp() {
            return {
                products: @json($products),
                activeCategory: 'all',
                searchQuery: @js(request('search', '')),
                cartOpen: false,
                selectedProduct: null,
                loading: false,
                cart: [],

                categories: [
                    { key: 'all', label: 'ទាំងអស់', icon: '✨' },
                    { key: 'coffee', label: 'កាហ្វេ', icon: '☕' },
                    { key: 'milk_tea', label: 'តែ', icon: '🧋' },
                    { key: 'special', label: 'ពិសេស', icon: '🍵' },
                    { key: 'juice', label: 'ទឹកផ្លែឈើ', icon: '🍹' },
                ],

                custom: {
                    size: 'M',
                    sugar: '100%',
                    ice: 'ធម្មតា',
                    toppings: []
                },

                customer: {
                    name: '',
                    phone: '',
                    address: '',
                    order_type: 'delivery',
                    payment: 'aba',
                    promo: ''
                },

                categoryLabel(cat) {
                    const found = this.categories.find(c => c.key === cat);
                    return found ? found.label : cat;
                },

                filteredProducts() {
                    return this.products.filter(p => {
                        const matchCat = this.activeCategory === 'all' || p.category === this.activeCategory;
                        const q = this.searchQuery.trim().toLowerCase();
                        const matchSearch = !q ||
                            (p.name && p.name.toLowerCase().includes(q)) ||
                            (p.description && p.description.toLowerCase().includes(q));
                        return matchCat && matchSearch;
                    });
                },

                openCustomizeModal(product) {
                    this.selectedProduct = product;
                    this.custom = {
                        size: 'M',
                        sugar: '100%',
                        ice: 'ធម្មតា',
                        toppings: []
                    };
                },

                currentCustomPrice() {
                    if (!this.selectedProduct) return 0;
                    let price = parseFloat(this.selectedProduct.price) || 0;
                    if (this.custom.size === 'L') price += 0.50;
                    price += this.custom.toppings.length * 0.50;
                    return price;
                },

                addToCart() {
                    if (!this.selectedProduct) return;
                    this.cart.push({
                        id: this.selectedProduct.id,
                        name: this.selectedProduct.name,
                        size: this.custom.size,
                        sugar: this.custom.sugar,
                        ice: this.custom.ice,
                        toppings: [...this.custom.toppings],
                        unitPrice: this.currentCustomPrice(),
                        qty: 1
                    });
                    this.selectedProduct = null;
                    this.cartOpen = true;
                },

                updateQty(index, delta) {
                    this.cart[index].qty += delta;
                    if (this.cart[index].qty <= 0) {
                        this.cart.splice(index, 1);
                    }
                },

                totalItems() {
                    return this.cart.reduce((sum, item) => sum + item.qty, 0);
                },

                subtotal() {
                    return this.cart.reduce((sum, item) => sum + (item.unitPrice * item.qty), 0);
                },

                discountAmount() {
                    if (this.customer.promo.trim().toUpperCase() === 'COFFEE10') {
                        return Number((this.subtotal() * 0.10).toFixed(2));
                    }
                    return 0;
                },

                grandTotal() {
                    return Math.max(0, Number((this.subtotal() - this.discountAmount()).toFixed(2)));
                },

                async submitOrder() {
                    if (!this.customer.name.trim() || !this.customer.phone.trim()) {
                        alert('សូមបំពេញឈ្មោះ និងលេខទូរស័ព្ទរបស់អ្នកជាមុនសិន!');
                        return;
                    }

                    this.loading = true;
                    try {
                        const res = await fetch('{{ route("shop.checkout") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                customer_name: this.customer.name,
                                customer_phone: this.customer.phone,
                                delivery_address: this.customer.address,
                                order_type: this.customer.order_type,
                                payment_method: this.customer.payment,
                                promo_code: this.customer.promo,
                                cart: this.cart
                            })
                        });

                        const data = await res.json();
                        if (res.ok && data.success) {
                            alert(
                                `${data.message}\n` +
                                `លេខវិក្កយបត្រ៖ ${data.order_number}\n` +
                                `ទឹកប្រាក់សរុប៖ $${data.total_usd} (${data.total_khr} ៛)`
                            );
                            this.cart = [];
                            this.customer = {
                                name: '',
                                phone: '',
                                address: '',
                                order_type: 'delivery',
                                payment: 'aba',
                                promo: ''
                            };
                            this.cartOpen = false;
                        } else {
                            alert(data.message || 'មិនអាចបញ្ជូនការកុម្ម៉ង់បានទេ សូមពិនិត្យទិន្នន័យម្តងទៀត។');
                        }
                    } catch (err) {
                        alert('មានបញ្ហាបណ្តាញ ឬ Server ខណៈកំពុងបញ្ជូនការកុម្ម៉ង់។');
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }
    </script>
</body>
</html>