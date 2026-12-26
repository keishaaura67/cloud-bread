@extends('layouts.app')

@section('title', 'Dashboard Pelanggan')

@section('content')
<div class="container py-5">

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>

            <p class="text-muted">
                Kamu berhasil login sebagai pelanggan Bakery Online.
            </p>

            <p>
                Role:
                <span class="badge bg-success">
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
