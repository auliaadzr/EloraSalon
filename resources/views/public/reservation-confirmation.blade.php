@extends('layouts.public')

@section('title', 'Konfirmasi Reservasi')

@section('content')
    @php
        $endTime = \Carbon\Carbon::createFromFormat('H:i:s', $reservation->reservation_time)
            ->addMinutes($reservation->total_duration)
            ->format('H:i');
    @endphp

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-4">
                    <h1 class="section-title">Reservasi Berhasil</h1>
                    <p class="text-muted mb-0">Simpan kode booking berikut sebagai bukti reservasi Anda.</p>
                </div>

                <div class="card card-soft">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <div class="text-muted small">Kode Booking</div>
                            <div class="display-6 fw-bold brand">{{ $reservation->booking_code }}</div>
                            <div class="mt-2">@include('partials.status-badge', ['status' => $reservation->status])</div>
                        </div>

                        <dl class="row">
                            <dt class="col-sm-4">Nama</dt>
                            <dd class="col-sm-8">{{ $reservation->customer_name }}</dd>

                            <dt class="col-sm-4">Telepon</dt>
                            <dd class="col-sm-8">{{ $reservation->customer_phone }}</dd>

                            <dt class="col-sm-4">Cabang</dt>
                            <dd class="col-sm-8">
                                {{ $reservation->branch->name }}<br>
                                <small class="text-muted">{{ $reservation->branch->address }}</small>
                            </dd>

                            <dt class="col-sm-4">Tanggal</dt>
                            <dd class="col-sm-8">{{ $reservation->reservation_date->format('d/m/Y') }}</dd>

                            <dt class="col-sm-4">Jam</dt>
                            <dd class="col-sm-8">
                                {{ substr($reservation->reservation_time, 0, 5) }}
                                <small class="text-muted">(estimasi selesai {{ $endTime }})</small>
                            </dd>

                            <dt class="col-sm-4">Pegawai</dt>
                            <dd class="col-sm-8">{{ $reservation->employee->name ?? 'Akan ditentukan oleh salon' }}</dd>
                        </dl>

                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Layanan</th>
                                        <th>Durasi</th>
                                        <th class="text-end">Harga</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reservation->details as $detail)
                                        <tr>
                                            <td>{{ $detail->service->name }}</td>
                                            <td>{{ $detail->duration }} menit</td>
                                            <td class="text-end">Rp {{ number_format($detail->service_price, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Total</th>
                                        <th>{{ $reservation->total_duration }} menit</th>
                                        <th class="text-end">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="alert alert-info mb-0">
                            Harap datang tepat waktu dan tunjukkan kode booking ini kepada petugas.
                            Pembayaran dilakukan langsung di salon.
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4 d-flex justify-content-center gap-2">
                    <a href="{{ route('home') }}" class="btn btn-outline-elora">Kembali ke Beranda</a>
                    <button type="button" class="btn btn-elora" onclick="window.print()">Cetak Bukti</button>
                </div>
            </div>
        </div>
    </div>
@endsection