@extends('layouts.app')
@section('title', 'Create account')
@section('eyebrow', 'Join the library')
@section('content')
    <section class="auth-panel">
        <div class="auth-form-side">
            <p class="eyebrow">A library card to new worlds</p>
            <h1 class="page-title">Find your place here</h1>
            <p class="page-description">Create an account to become part of our reading community.</p>
            <form method="POST" action="{{ route('register.store') }}" data-loading-state>
                @csrf
                <label>Your name
                    <input type="text" name="name" value="{{ old('name') }}" autocomplete="name"
                        @error('name') aria-invalid="true" @enderror>
                    @error('name')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </label>
                <label>Email address
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email"
                        @error('email') aria-invalid="true" @enderror>
                    @error('email')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </label>
                <label>Password
                    <span class="password-field">
                        <input id="register-password" type="password" name="password" autocomplete="new-password"
                            @error('password') aria-invalid="true" @enderror>
                        <button class="password-toggle" type="button" data-password-toggle="register-password"
                            aria-label="Show password">Show</button>
                    </span>
                    @error('password')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </label>
                <label>Confirm password
                    <span class="password-field">
                        <input id="register-password-confirm" type="password" name="password_confirmation" autocomplete="new-password">
                        <button class="password-toggle" type="button" data-password-toggle="register-password-confirm"
                            aria-label="Show confirm password">Show</button>
                    </span>
                </label>
                <button class="button button-primary" type="submit">Create account</button>
                <p class="page-description">Already a member? <a class="text-link" href="{{ route('login') }}">Sign in</a></p>
            </form>
        </div>
        <aside class="auth-illustration">
            <div class="auth-brand"><span class="brand-mark">R</span><span>The Reading Room</span></div>
            <div class="auth-stack" aria-hidden="true">
                <span class="auth-book auth-book-one"></span>
                <span class="auth-book auth-book-two"></span>
                <span class="auth-book auth-book-three"></span>
            </div>
            <p class="eyebrow">A world in every volume</p>
            <h2>Find your next<br>great chapter.</h2>
            <p>Join a community of curious readers and discover a story worth sharing.</p>
        </aside>
    </section>
@endsection
