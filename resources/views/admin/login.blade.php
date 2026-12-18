<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - 247Marketing</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen help-hero-bg flex items-center justify-center px-4 py-12 text-brand-navy antialiased">
    <div class="w-full max-w-md rounded-2xl border border-brand-border bg-white p-7 sm:p-9 shadow-[0_12px_36px_rgba(0,59,82,0.08)]">
        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center">
                <img src="{{ asset('assets/figma/7ae08508-e54b-4398-947a-7c51e9a61817.png') }}" alt="247Marketing" class="h-9 w-auto object-contain">
            </a>
            <h1 class="mt-5 text-[24px] font-bold tracking-[-0.01em] text-[#051c22]">
                Blog Admin Login
            </h1>
            <p class="mt-1.5 text-[13.5px] text-brand-navy-muted">
                Sign in to create, edit, and publish 247Marketing blog articles.
            </p>
        </div>

        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-[13px] font-medium text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-[12.5px] font-semibold text-brand-navy mb-1.5">
                    Email Address
                </label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="admin@247marketing.in"
                    class="w-full rounded-xl border border-brand-border bg-white px-3.5 py-2.5 text-[13.5px] text-brand-navy placeholder:text-[#8fa3ad] focus:border-brand-dark-green focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                >
            </div>

            <div>
                <label for="password" class="block text-[12.5px] font-semibold text-brand-navy mb-1.5">
                    Password
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    placeholder="Enter your password"
                    class="w-full rounded-xl border border-brand-border bg-white px-3.5 py-2.5 text-[13.5px] text-brand-navy placeholder:text-[#8fa3ad] focus:border-brand-dark-green focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                >
            </div>

            <label class="flex items-center gap-2 text-[13px] text-brand-navy-muted cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-brand-border text-brand-dark-green focus:ring-brand-dark-green">
                <span>Keep me signed in</span>
            </label>

            <button
                type="submit"
                class="w-full rounded-xl bg-brand-dark-green hover:bg-[#056d3a] py-2.5 text-[14px] font-semibold text-white transition-colors cursor-pointer"
            >
                Sign In
            </button>
        </form>

        <div class="mt-6 border-t border-[#eef2f4] pt-4 text-center">
            <a href="{{ route('blog.index') }}" class="text-[12.5px] font-semibold text-brand-dark-green hover:underline">
                &larr; Back to Blog
            </a>
        </div>
    </div>
</body>
</html>
