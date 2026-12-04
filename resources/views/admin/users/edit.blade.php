@extends('layouts.dashboard')

@section('title', 'Edit Akun Pegawai')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')

                @include('admin.users._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-elora">Simpan Perubahan</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection