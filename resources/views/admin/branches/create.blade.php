@extends('layouts.dashboard')

@section('title', 'Tambah Cabang')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.branches.store') }}">
                @csrf

                @include('admin.branches._form', ['branch' => null])

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-elora">Simpan</button>
                    <a href="{{ route('admin.branches.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection