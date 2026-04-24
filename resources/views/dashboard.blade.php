@extends('layouts.app')

@section('title', 'Dashboard')

@section('header')
    <h2 class="h4 mb-0">{{ __('Dashboard') }}</h2>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
@endsection
