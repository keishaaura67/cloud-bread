@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container py-5">

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <h2>Dashboard Admin</h2>

            <p class="text-muted">
                Selamat datang, {{ Auth::user()->name }}.
            </p>

            <p>
                Role:
                <span class="badge bg-primary">
                    {{ Auth::user()->role }}
                </span>
            </p>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger">
                    Logout
                </button>
            </form>

        </div>
    </div>

</div>
@endsection
