<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} | Register</title>

    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('images/favicon.png') }}">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .left-panel {
            background: none;
            padding: 0;
        }

        .left-panel img {
            height: -webkit-fill-available;
            width: -webkit-fill-available;
        }

        .feature-node {
            transition: all 0.3s;
        }

        .feature-node:hover {
            transform: scale(1.08);
        }

        .bg-white {
            background: linear-gradient(
                to bottom,
                #f5f5f5 0%,
                #eeeeee 50%,
                #e8e6e3 100%
            );
        }
    </style>
</head>

<body class="antialiased min-h-screen bg-zinc-100">

<div class="grid grid-cols-1 lg:grid-cols-2 min-h-screen">

    <!-- LEFT PANEL -->
    <div class="left-panel d-flex">
        <img src="{{ asset('images/sidepanel.png') }}" alt="">
    </div>

    <!-- RIGHT PANEL -->
    <div class="bg-white flex flex-col justify-center p-10">

        <div class="max-w-sm mx-auto w-full">

            <!-- Logo -->
            <div class="flex justify-center mb-6" style="background: #1a1a1a; border-radius: 20px;">
                <img src="{{ asset('images/mylogo2.png') }}" alt="">
            </div>

            <!-- Heading -->
            <h2 class="text-center text-xl font-semibold">Create your Nest</h2>
            <p class="text-center text-xs text-zinc-500 mt-1">
                Start your journey
            </p>

            <!-- ERROR BOX -->
            <!-- @if ($errors->any())
                <div class="mt-5 p-4 rounded-xl bg-red-50 border border-red-200">
                    <div class="text-red-600 text-sm font-semibold mb-2">
                        Whoops! Something went wrong.
                    </div>
                    <ul class="text-xs text-red-500 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif -->

            <!-- FORM -->
            <form method="POST" action="{{ route('register') }}" class="mt-5">
                @csrf

                <!-- NAME -->
                <div>
                    <label class="text-xs text-zinc-500 font-medium">Name</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"                        
                        class="w-full mt-1 px-4 py-3 rounded-lg text-sm bg-zinc-100 border
                        {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-zinc-300 focus:border-black' }}
                        outline-none"
                    >
                    @error('name')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- EMAIL -->
                <div class="mt-4">
                    <label class="text-xs text-zinc-500 font-medium">Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"                        
                        class="w-full mt-1 px-4 py-3 rounded-lg text-sm bg-zinc-100 border
                        {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-zinc-300 focus:border-black' }}
                        outline-none"
                    >
                    @error('email')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- PASSWORD -->
                <div class="mt-4">
                    <label class="text-xs text-zinc-500 font-medium">Password</label>
                    <input
                        type="password"
                        name="password"                        
                        class="w-full mt-1 px-4 py-3 rounded-lg text-sm bg-zinc-100 border
                        {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-zinc-300 focus:border-black' }}
                        outline-none"
                    >
                    @error('password')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- CONFIRM PASSWORD -->
                <div class="mt-4">
                    <label class="text-xs text-zinc-500 font-medium">Confirm Password</label>
                    <input
                        type="password"
                        name="password_confirmation"                        
                        class="w-full mt-1 px-4 py-3 rounded-lg text-sm bg-zinc-100 border
                        {{ $errors->has('password_confirmation') ? 'border-red-400 bg-red-50' : 'border-zinc-300 focus:border-black' }}
                        outline-none"
                    >
                </div>

                <!-- BUTTON -->
                <button
                    type="submit"
                    class="w-full mt-5 bg-black hover:bg-zinc-800 text-white py-3 rounded-lg font-medium transition">
                    REGISTER
                </button>

                <!-- LOGIN LINK -->
                <div class="text-center mt-4 text-xs text-zinc-500">
                    Already registered?
                    <a href="{{ route('welcome') }}" class="underline">Log in</a>
                </div>
            </form>

            <!-- FOOTER -->
            <div class="text-[10px] text-center text-zinc-400 mt-6">
                End-to-end encrypted
            </div>

        </div>
    </div>

</div>

</body>
</html>