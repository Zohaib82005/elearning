 
      @extends('layouts/layout')
 @section('styles')
 <style>
/* Container */
.custom-container { padding: 3rem 1rem; background-color: #f9fafb; }
.custom-wrapper { max-width: 900px; margin: 0 auto; display: flex; flex-direction: column; gap: 2rem; }

/* Card */
.custom-card { background-color: #ffffff; border-radius: 0.75rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1); padding: 1.5rem; }
.custom-card-inner { max-width: 500px; margin: 0 auto; }

/* Header */
.custom-header { margin-bottom: 1.5rem; }
.custom-title { font-size: 1.25rem; font-weight: 600; color: #111827; }
.custom-subtitle { margin-top: 0.25rem; font-size: 0.875rem; color: #6b7280; }

/* Form */
.custom-form { display: flex; flex-direction: column; gap: 1.5rem; }
.custom-form-group { display: flex; flex-direction: column; gap: 0.5rem; }
.custom-label { font-weight: 500; color: #374151; }
.custom-input { padding: 0.5rem 0.75rem; border: 1px solid #d1d5db; border-radius: 0.375rem; font-size: 0.875rem; }
.custom-input:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 2px rgba(99,102,241,0.2); }

/* Buttons */
.custom-btn-primary { background-color: #6366f1; color: #ffffff; padding: 0.5rem 1rem; border-radius: 0.375rem; font-weight: 500; cursor: pointer; transition: background 0.2s; }
.custom-btn-primary:hover { background-color: #4f46e5; }

/* Messages */
.custom-verify-msg { margin-top: 0.5rem; font-size: 0.875rem; color: #374151; }
.custom-verify-btn { text-decoration: underline; background: none; border: none; color: #4f46e5; cursor: pointer; }
.custom-success { color: #16a34a; margin-top: 0.25rem; font-weight: 500; }
.custom-error { color: #dc2626; font-size: 0.875rem; margin-top: 0.25rem; }
.custom-actions { display: flex; align-items: center; gap: 1rem; }
.custom-saved { font-size: 0.875rem; color: #6b7280; }
</style>
@stop
 @section('content')
 
   <div class="custom-container">
    <div class="custom-wrapper">

        <!-- Profile Information -->
        <div class="custom-card">
            <div class="custom-card-inner">
                <section class="custom-section">
                    <header class="custom-header">
                        <h2 class="custom-title">{{ __('Profile Information') }}</h2>
                        <p class="custom-subtitle">{{ __("Update your account's profile information and email address.") }}</p>
                    </header>

                    <!-- Email Verification Form -->
                    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
                        @csrf
                    </form>

                    <!-- Profile Update Form -->
                    <form method="POST" action="{{ route('profile.update') }}" class="custom-form">
                        @csrf
                        @method('patch')

                        <div class="custom-form-group">
                            <label class="custom-label" for="name">{{ __('Name') }}</label>
                            <input class="custom-input" id="name" name="name" type="text" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                            <x-input-error class="custom-error" :messages="$errors->get('name')" />
                        </div>

                        <div class="custom-form-group">
                            <label class="custom-label" for="email">{{ __('Email') }}</label>
                            <input class="custom-input" id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
                            <x-input-error class="custom-error" :messages="$errors->get('email')" />

                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                <div class="custom-verify-msg">
                                    {{ __('Your email address is unverified.') }}
                                    <button form="send-verification" class="custom-verify-btn">{{ __('Click here to re-send the verification email.') }}</button>

                                    @if (session('status') === 'verification-link-sent')
                                        <p class="custom-success">{{ __('A new verification link has been sent to your email address.') }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="custom-actions">
                            <button class="custom-btn-primary">{{ __('Save') }}</button>

                            @if (session('status') === 'profile-updated')
                                <p class="custom-saved" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 2000)">{{ __('Saved.') }}</p>
                            @endif
                        </div>
                    </form>
                </section>
            </div>
        </div>

        <!-- Update Password -->
        <div class="custom-card">
            <div class="custom-card-inner">
                <section class="custom-section">
                    <header class="custom-header">
                        <h2 class="custom-title">{{ __('Update Password') }}</h2>
                        <p class="custom-subtitle">{{ __('Ensure your account is using a long, random password to stay secure.') }}</p>
                    </header>

                    <form method="POST" action="{{ route('password.update') }}" class="custom-form">
                        @csrf
                        @method('put')

                        <div class="custom-form-group">
                            <label class="custom-label" for="current_password">{{ __('Current Password') }}</label>
                            <input class="custom-input" id="current_password" name="current_password" type="password" autocomplete="current-password" />
                            <x-input-error class="custom-error" :messages="$errors->updatePassword->get('current_password')" />
                        </div>

                        <div class="custom-form-group">
                            <label class="custom-label" for="password">{{ __('New Password') }}</label>
                            <input class="custom-input" id="password" name="password" type="password" autocomplete="new-password" />
                            <x-input-error class="custom-error" :messages="$errors->updatePassword->get('password')" />
                        </div>

                        <div class="custom-form-group">
                            <label class="custom-label" for="password_confirmation">{{ __('Confirm Password') }}</label>
                            <input class="custom-input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
                            <x-input-error class="custom-error" :messages="$errors->updatePassword->get('password_confirmation')" />
                        </div>

                        <div class="custom-actions">
                            <button class="custom-btn-primary">{{ __('Save') }}</button>

                            @if (session('status') === 'password-updated')
                                <p class="custom-saved" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 2000)">{{ __('Saved.') }}</p>
                            @endif
                        </div>
                    </form>
                </section>
            </div>
        </div>

    </div>
</div>


 @stop
