<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="block">
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" class="block mt-1 w-full {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-zinc-300 focus:border-black' }}" type="email" name="email" :value="old('email', $request->email)"  autofocus autocomplete="username" />
                @error('email')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-4">
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" class="block mt-1 w-full {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-zinc-300 focus:border-black' }}" type="password" name="password"  :value="old('password', $request->password)" autocomplete="new-password" />
                @error('password')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-4">
                <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
                <x-input id="password_confirmation" class="block mt-1 w-full {{ $errors->has('password_confirmation') ? 'border-red-400 bg-red-50' : 'border-zinc-300 focus:border-black' }}" type="password" :value="old('password_confirmation', $request->password_confirmation)" name="password_confirmation"  autocomplete="new-password" />
                @error('password_confirmation')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-button>
                    {{ __('Reset Password') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
