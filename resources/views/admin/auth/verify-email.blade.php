<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('admin.verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
@extends('admin.auth.layouts.master')

@section('title','Reset Password')

@push('style')
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/pages/authentication.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/core/menu/menu-types/vertical-menu.css')}}">

@endpush



@section('content')
<div class="app-content content ">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <div class="auth-wrapper auth-basic px-2">
                    <div class="auth-inner my-2">
                        <!-- verify email basic -->
                        <div class="card mb-0">
                            <div class="card-body">
                                @include('admin.auth.layouts.logo')

                                <h2 class="card-title fw-bolder mb-1">Verify your email ✉️</h2>
                                <p class="card-text mb-2">
                                    We've sent a link to your email address: <span class="fw-bolder">hello@pixinvent.com</span> Please follow the
                                    link inside to continue.
                                </p>

                                <a href="{{route('admin.login')}}" class="btn btn-primary w-100">Skip for now</a>

                                <p class="text-center mt-2">
                                    <span>Didn't receive an email? </span>
                                    <form method="POST" action="{{ route('admin.verification.send') }}">
                                        @csrf

                                        <div>
                                            <button type="button" class="btn btn-flat-secondary">Secondary</button>
                                        </div>
                                    </form>
                                    <a href="Javascript:void(0)"><span>&nbsp;Resend</span></a>
                                </p>
                            </div>
                        </div>
                        <!-- / verify email basic -->
                    </div>
                </div>

            </div>
        </div>
</div>
@endsection





@push('script')
@endpush
