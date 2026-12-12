<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in · HMX Marine Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/admin.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-navy px-4">
<main class="w-full max-w-sm">
    <img src="{{ asset('brand/hmx-marine-logo-reversed.png') }}" alt="HMX Marine" width="160" height="73" class="mx-auto mb-6 h-auto w-40">
    <div class="border-t-4 border-signal bg-white p-6 shadow-xl">
        <p class="eyebrow">CMS &amp; Vessel RFQ CRM</p>
        <h1 class="mb-5 text-2xl">Sign in</h1>
        <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-4" novalidate>
            @csrf
            <div>
                <label for="email" class="label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus class="input @error('email') input-error @enderror">
                @error('email')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="label">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required class="input">
                @error('password')<p class="error">{{ $message }}</p>@enderror
            </div>
            <button class="btn btn-signal w-full py-2.5">Sign in</button>
        </form>
    </div>
    <p class="mt-4 text-center text-[12px] text-steel-light">Humaex Shipping Services LLC · Authorised staff only</p>
</main>
</body>
</html>
