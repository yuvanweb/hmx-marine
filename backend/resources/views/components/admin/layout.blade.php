@props(['title' => 'Admin', 'eyebrow' => null])
@php
    $user = auth()->user();
    $nav = [
        ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
        ['RFQ Inbox', 'admin.inquiries.index', 'admin.inquiries.*'],
        ['Pages', 'admin.pages.index', 'admin.pages.*'],
        ['Blog Posts', 'admin.posts.index', 'admin.posts.*'],
        ['Divisions', 'admin.divisions.index', 'admin.divisions.*'],
        ['Services', 'admin.services.index', 'admin.services.*'],
        ['Products', 'admin.products.index', 'admin.products.*'],
        ['Categories', 'admin.categories.index', 'admin.categories.*'],
        ['Offices', 'admin.offices.index', 'admin.offices.*'],
    ];
    if ($user?->isAdmin()) {
        $nav[] = ['Global Settings', 'admin.settings.edit', 'admin.settings.*'];
        $nav[] = ['Users', 'admin.users.index', 'admin.users.*'];
    }
    $newCount = \App\Models\Inquiry::where('status', \App\Enums\InquiryStatus::NewRfq)->count();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} · HMX Marine Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-screen">
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-50 focus:bg-white focus:px-3 focus:py-2">Skip to content</a>
<div class="flex min-h-screen">
    <aside class="hidden w-60 shrink-0 flex-col bg-navy lg:flex" aria-label="Admin navigation">
        <a href="{{ route('admin.dashboard') }}" class="block border-b border-navy-line px-5 py-5">
            <img src="{{ asset('brand/hmx-marine-logo-reversed.png') }}" alt="HMX Marine" width="132" height="60" class="h-auto w-[132px]">
            <span class="mt-2 block text-[10px] font-semibold uppercase tracking-[0.18em] text-steel-light">Marine &amp; Industrial CMS</span>
        </a>
        <nav class="flex-1 py-3">
            @foreach ($nav as [$label, $route, $pattern])
                <a href="{{ route($route) }}" class="nav-link" @if (request()->routeIs($pattern)) aria-current="page" @endif>
                    <span>{{ $label }}</span>
                    @if ($route === 'admin.inquiries.index' && $newCount > 0)
                        <span class="bg-signal px-1.5 text-[11px] font-bold text-navy">{{ $newCount }}</span>
                    @endif
                </a>
            @endforeach
        </nav>
        <div class="border-t border-navy-line px-5 py-4 text-[12px] text-steel-light">
            <div class="font-semibold text-white">{{ $user?->name }}</div>
            <div>{{ \App\Models\User::ROLES[$user?->role] ?? '' }}</div>
            <form method="POST" action="{{ route('admin.logout') }}" class="mt-3">
                @csrf
                <button class="text-[12px] font-semibold text-signal hover:underline">Sign out</button>
            </form>
        </div>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        {{-- Mobile top bar --}}
        <header class="flex items-center justify-between bg-navy px-4 py-3 lg:hidden">
            <img src="{{ asset('brand/hmx-marine-logo-reversed.png') }}" alt="HMX Marine" width="96" height="44" class="h-auto w-24">
            <details class="relative">
                <summary class="cursor-pointer list-none border border-navy-line px-3 py-1.5 text-[12px] font-semibold text-white">Menu</summary>
                <nav class="absolute right-0 z-40 mt-2 w-56 bg-navy py-2 shadow-lg">
                    @foreach ($nav as [$label, $route, $pattern])
                        <a href="{{ route($route) }}" class="nav-link" @if (request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
                    @endforeach
                    <form method="POST" action="{{ route('admin.logout') }}" class="px-5 py-2">@csrf<button class="text-[12px] font-semibold text-signal">Sign out</button></form>
                </nav>
            </details>
        </header>

        <main id="main" class="flex-1 px-4 py-6 sm:px-8">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-4 border-b border-rule pb-4">
                <div>
                    @if ($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
                    <h1 class="text-2xl sm:text-[28px]">{{ $title }}</h1>
                </div>
                @isset($actions)<div class="flex flex-wrap gap-2">{{ $actions }}</div>@endisset
            </div>

            @if (session('status'))
                <div role="status" class="mb-5 border-l-4 border-hull bg-white px-4 py-3 text-[13px] font-medium text-hull shadow-sm">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" class="mb-5 border-l-4 border-alert bg-white px-4 py-3 text-[13px] text-alert shadow-sm">
                    <p class="font-semibold">Please check the following:</p>
                    <ul class="mt-1 list-disc pl-5">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
