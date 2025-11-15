@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">

        <div class="card shadow">
            <div class="card-body">

                <h3 class="text-center mb-3">Login</h3>

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST">
                    @csrf

                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>

                    <label class="mt-3">Password</label>
                    <input type="password" name="password" class="form-control" required>

                    <button class="btn btn-primary w-100 mt-4">Login</button>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
