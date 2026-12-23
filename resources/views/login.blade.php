<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ចូលប្រព័ន្ធ Admin - កាហ្វេរីករាយ</title>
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
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-3xl border border-stone-200/80 shadow-xl max-w-md w-full p-7 space-y-6">
        <div class="text-center space-y-2">
            <div class="w-14 h-14 rounded-2xl bg-[#4A2C18] text-amber-300 flex items-center justify-center text-3xl mx-auto shadow">
                ☕
            </div>
            <h1 class="text-2xl font-bold text-[#291D15]">ចូលប្រព័ន្ធគ្រប់គ្រងហាង</h1>
            <p class="text-xs sm:text-sm text-stone-500">កាហ្វេរីករាយ — សម្រាប់តែម្ចាស់ហាង និងបុគ្គលិក</p>
        </div>

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-2xl text-xs sm:text-sm font-semibold">
                ❌ {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1.5">អ៊ីមែល (Email)</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="admin@gmail.com"
                    class="w-full border border-stone-300 focus:border-[#4A2C18] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1.5">ពាក្យសម្ងាត់ (Password)</label>
                <input
                    type="password"
                    name="password"
                    required
                    placeholder="123456"
                    class="w-full border border-stone-300 focus:border-[#4A2C18] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-[#4A2C18] hover:bg-[#291D15] text-white py-3 rounded-xl text-sm font-bold shadow transition"
            >ចូលប្រើប្រាស់ (Login)
            </button>
        </form>

        <div class="text-center">
            <a href="{{ route('shop.index') }}" class="text-xs sm:text-sm font-semibold text-[#7C4A27] hover:underline">
                ← ត្រឡប់ទៅទំព័រលក់ភេសជ្ជៈ
            </a>
        </div>
    </div>

</body>
</html>