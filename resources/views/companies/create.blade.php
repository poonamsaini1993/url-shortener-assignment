@extends('layouts.app')

@section('title', 'Create Company')

@section('header')
        <h2 class="h4 mb-0">Create Company</h2>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                <form method="POST" action="/companies">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Company Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>
            </div>
        </div>
    </div>
@endsection
