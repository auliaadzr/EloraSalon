@extends('layouts.dashboard')

@section('title', 'Edit Layanan')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.services.update', $service) }}">
                @csrf
                @method('PUT')

                @include('admin.services._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-elora">Simpan Perubahan</button>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection