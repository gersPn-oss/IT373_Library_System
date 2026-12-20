@extends('layouts.app')
@section('title', 'Sign in')
@section('eyebrow', 'Welcome back')
@section('content')
    <section class="auth-panel">
        <div class="auth-form-side">
            <p class="eyebrow">Your shelves await</p>
            <h1 class="page-title">Welcome back</h1>
            <p class="page-description">Sign in to continue your reading journey.</p>
            <form method="POST" action="{{ route('login.store') }}" data-loading-state>
                @csrf
                <label>Email address
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email"
                        @error('email') aria-invalid="true" @enderror>
                    @error('email')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </label>
                <label>Password
                    <span class="password-field">
                        <input id="login-password" type="password" name="password" autocomplete="current-password">
                        <button class="password-toggle" type="button" data-password-toggle="login-password"
                            aria-label="Show password">Show</button>
                    </span>
                </label>
                <button class="button button-primary" type="submit">Sign in</button>
                <p class="page-description">New to the library? <a class="text-link" href="{{ route('register') }}">Create an account</a></p>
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
            <h2>Make room<br>for wonder.</h2>
            <p>Good stories have a way of bringing us closer to the world — and to each other.</p>
        </aside>
    </section>
@endsection
