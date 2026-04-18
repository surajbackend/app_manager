@extends('layouts.app')

@section('content')

<style>
/* Card Layout - Minimal AppNest Style */
.settings-card{
    background:#ffffff;
    border-radius:16px;
    padding:24px;
    margin-bottom:20px;
    border:1px solid #e4e4e7;
    transition:0.2s;
}

.settings-card:hover{
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

/* Inputs */
.settings-card input,
.settings-card select,
.settings-card textarea{
    width:100%;
    padding:12px 14px;
    border-radius:10px;
    border:1px solid #e4e4e7;
    background:#fafafa;
    font-size:14px;
    outline:none;
    transition:0.2s;
}

.settings-card input:focus,
.settings-card textarea:focus{
    border-color:#000;
    background:#fff;
}

/* Buttons */
.settings-card button{
    background:#000;
    color:#fff;
    padding:10px 18px;
    border-radius:10px;
    font-size:13px;
    margin-top:16px;
}

.settings-card button:hover{
    background:#27272a;
}
</style>

<div class="max-w-3xl mx-auto py-8 px-4">

    {{-- Profile Information --}}
    @if (Laravel\Fortify\Features::canUpdateProfileInformation())
        <div class="settings-card">
            @livewire('profile.update-profile-information-form')
        </div>
    @endif

    {{-- Update Password --}}
    @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
        <div class="settings-card">
            @livewire('profile.update-password-form')
        </div>
    @endif

    {{-- Two Factor Authentication --}}
    @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
        <div class="settings-card">
            @livewire('profile.two-factor-authentication-form')
        </div>
    @endif

    {{-- Logout Other Browser Sessions --}}
    <div class="settings-card">
        @livewire('profile.logout-other-browser-sessions-form')
    </div>

    {{-- Delete Account --}}
    @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
        <div class="settings-card border border-red-200 bg-red-50">
            @livewire('profile.delete-user-form')
        </div>
    @endif

</div>

@endsection