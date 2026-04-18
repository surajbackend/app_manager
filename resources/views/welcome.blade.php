<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} | Login</title>

    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">

    <link rel="icon" type="image/png" href="{{ asset('assets/img/primepulse_login/Logo.png') }}">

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
            <h2 class="text-center text-xl font-semibold">Login</h2>
            <p class="text-center text-xs text-zinc-500 mt-1">
                Sign in to open your nest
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
            @if (session('status'))
                <div class="mt-4 text-sm text-green-600 text-center">
                    {{ session('status') }}
                </div>
            @endif
            
            <!-- FORM -->
            <form method="POST" action="{{ route('login') }}" class="mt-5">
                @csrf

                <!-- EMAIL -->
                <div>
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

                <!-- OPTIONS -->
                <div class="flex items-center justify-between mt-4 text-xs text-zinc-500">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="remember" class="accent-black">
                        Remember me
                    </label>

                    <a href="{{ route('password.request') }}" class="hover:underline">
                        Forgot?
                    </a>
                </div>

                <!-- BUTTON -->
                <button
                    type="submit"
                    class="w-full mt-5 bg-black hover:bg-zinc-800 text-white py-3 rounded-lg font-medium transition">
                    LOG IN
                </button>
            </form>

            <!-- FOOTER -->
            <p class="text-center mt-6 text-xs text-zinc-400">
                New user?
                <a href="{{ route('register') }}" class="underline">Create free nest →</a>
            </p>

            <div class="text-[10px] text-center text-zinc-400 mt-4">
                End-to-end encrypted • Book 2 • Live • Ready
            </div>

        </div>
    </div>

</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const paths = document.querySelectorAll('.pulse-paths path');

        const animationConfig = [
            { delay: 0, duration: 6000 },
            { delay: 3000, duration: 4500 },
            { delay: 1000, duration: 7000 },
            { delay: 4500, duration: 5500 },
            { delay: 2000, duration: 8000 },
            { delay: 6000, duration: 6500 },
            { delay: 500, duration: 5000 },
            { delay: 3500, duration: 5500 }
        ];

        const pulseLength = 120;
        let startTimes = [];

        paths.forEach((path, i) => {
            const length = path.getTotalLength();
            path.style.strokeDasharray = `${pulseLength} ${length + pulseLength * 2}`;
            startTimes[i] = performance.now() + animationConfig[i].delay;
        });

        function animate(time) {
            paths.forEach((path, i) => {
                const conf = animationConfig[i];
                const totalLen = path.getTotalLength();
                let elapsed = time - startTimes[i];

                if (elapsed < 0) return;

                let progress = (elapsed % conf.duration) / conf.duration;
                let head = progress * (totalLen + pulseLength * 2) - pulseLength;

                path.style.strokeDashoffset = pulseLength - head;
            });

            requestAnimationFrame(animate);
        }

        requestAnimationFrame(animate);
    });
</script>

</body>
</html>