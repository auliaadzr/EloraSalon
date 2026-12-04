@extends('layouts.public')

@section('title', 'Reservasi')

@section('content')
    <div class="container py-5">
        <div class="text-center mb-4">
            <h1 class="section-title">Reservasi Layanan</h1>
            <p class="text-muted mb-0">Tanpa login. Cukup isi form berikut.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                Terdapat isian yang perlu diperbaiki. Periksa kembali form di bawah.
            </div>
        @endif

        <form method="POST" action="{{ route('reservation.store') }}" id="reservation-form">
            @csrf

            <div class="row g-4">
                {{-- Kolom isian --}}
                <div class="col-lg-8">

                    {{-- 1. Cabang --}}
                    <div class="card card-soft mb-3">
                        <div class="card-body">
                            <h2 class="h5 mb-3">1. Pilih Cabang</h2>
                            <select name="branch_id" id="branch_id"
                                    class="form-select @error('branch_id') is-invalid @enderror">
                                <option value="">-- Pilih Cabang --</option>
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id_branches }}"
                                            data-name="{{ $branch->name }}"
                                        {{ old('branch_id', request('branch')) == $branch->id_branches ? 'selected' : '' }}>
                                        {{ $branch->name }}
                                        ({{ substr($branch->open_time, 0, 5) }} - {{ substr($branch->close_time, 0, 5) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('branch_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- 2. Layanan --}}
                    <div class="card card-soft mb-3">
                        <div class="card-body">
                            <h2 class="h5 mb-3">2. Pilih Layanan</h2>
                            <p id="services-hint" class="text-muted mb-0">Pilih cabang terlebih dahulu.</p>

                            @foreach ($branches as $branch)
                                <div class="service-group d-none" data-branch="{{ $branch->id_branches }}">
                                    @forelse ($branch->services as $service)
                                        <div class="border rounded p-3 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input service-check" type="checkbox"
                                                       name="services[]" id="service-{{ $service->id_services }}"
                                                       value="{{ $service->id_services }}"
                                                       data-name="{{ $service->name }}"
                                                       data-price="{{ $service->price }}"
                                                       data-duration="{{ $service->duration }}"
                                                    {{ in_array($service->id_services, old('services', [])) ? 'checked' : '' }}>
                                                <label class="form-check-label w-100" for="service-{{ $service->id_services }}">
                                                    <span class="d-flex justify-content-between">
                                                        <span class="fw-semibold">{{ $service->name }}</span>
                                                        <span>Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                                                    </span>
                                                    <small class="text-muted d-block">
                                                        {{ $service->description }} ({{ $service->duration }} menit)
                                                    </small>
                                                </label>
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-muted mb-0">Belum ada layanan tersedia di cabang ini.</p>
                                    @endforelse
                                </div>
                            @endforeach

                            @error('services')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- 3. Tanggal dan jam --}}
                    <div class="card card-soft mb-3">
                        <div class="card-body">
                            <h2 class="h5 mb-3">3. Pilih Tanggal dan Jam</h2>
                            <input type="date" name="reservation_date" id="reservation_date"
                                   min="{{ now()->toDateString() }}"
                                   max="{{ now()->addDays(60)->toDateString() }}"
                                   class="form-control @error('reservation_date') is-invalid @enderror"
                                   value="{{ old('reservation_date') }}">
                            @error('reservation_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div id="slots-message" class="text-muted small mt-3">
                                Pilih cabang, layanan, dan tanggal untuk melihat jam yang tersedia.
                            </div>
                            <div id="slots" class="d-flex flex-wrap gap-2 mt-2"></div>
                            @error('reservation_time')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- 4. Pegawai --}}
                    <div class="card card-soft mb-3">
                        <div class="card-body">
                            <h2 class="h5 mb-3">4. Pilih Pegawai (opsional)</h2>
                            <select name="employee_id" id="employee_id"
                                    class="form-select @error('employee_id') is-invalid @enderror">
                                <option value="">Tanpa preferensi (ditentukan otomatis)</option>
                            </select>
                            <div class="form-text">Daftar pegawai yang tersedia muncul setelah Anda memilih jam.</div>
                            @error('employee_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- 5. Data pelanggan --}}
                    <div class="card card-soft mb-3">
                        <div class="card-body">
                            <h2 class="h5 mb-3">5. Data Anda</h2>
                            <div class="mb-3">
                                <label for="customer_name" class="form-label">Nama</label>
                                <input type="text" name="customer_name" id="customer_name"
                                       class="form-control @error('customer_name') is-invalid @enderror"
                                       value="{{ old('customer_name') }}">
                                @error('customer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-0">
                                <label for="customer_phone" class="form-label">Nomor Telepon</label>
                                <input type="text" name="customer_phone" id="customer_phone"
                                       class="form-control @error('customer_phone') is-invalid @enderror"
                                       value="{{ old('customer_phone') }}">
                                @error('customer_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kolom ringkasan --}}
                <div class="col-lg-4">
                    <div class="card card-soft position-sticky" style="top: 90px;">
                        <div class="card-body">
                            <h2 class="h5 mb-3">Ringkasan Reservasi</h2>
                            <dl class="mb-0">
                                <dt>Cabang</dt>
                                <dd id="sum-branch">-</dd>

                                <dt>Layanan</dt>
                                <dd>
                                    <ul id="sum-services" class="list-unstyled mb-0">
                                        <li class="text-muted">-</li>
                                    </ul>
                                </dd>

                                <dt>Tanggal</dt>
                                <dd id="sum-date">-</dd>

                                <dt>Jam</dt>
                                <dd id="sum-time">-</dd>

                                <dt>Pegawai</dt>
                                <dd id="sum-employee">Ditentukan otomatis</dd>

                                <dt>Estimasi Durasi</dt>
                                <dd id="sum-duration">0 menit</dd>
                            </dl>
                            <hr>
                            <div class="d-flex justify-content-between fs-5">
                                <span>Total</span>
                                <strong id="sum-price">Rp 0</strong>
                            </div>
                            <button type="submit" id="submit-button" class="btn btn-elora w-100 mt-3">
                                Konfirmasi Reservasi
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        (function () {
            var slotsUrl = @json(route('reservation.slots'));
            // Nilai lama dipakai untuk memulihkan pilihan jika validasi server gagal
            var old = { time: @json(old('reservation_time')), employee: @json(old('employee_id')) };

            var branchSelect = document.getElementById('branch_id');
            var dateInput = document.getElementById('reservation_date');
            var slotsBox = document.getElementById('slots');
            var slotsMessage = document.getElementById('slots-message');
            var employeeSelect = document.getElementById('employee_id');
            var servicesHint = document.getElementById('services-hint');
            var form = document.getElementById('reservation-form');
            var submitButton = document.getElementById('submit-button');

            var slotData = [];
            var requestId = 0;

            function rupiah(number) {
                return 'Rp ' + Number(number).toLocaleString('id-ID');
            }

            function checkedServices() {
                return Array.from(document.querySelectorAll('.service-check:checked'));
            }

            // Tampilkan hanya layanan milik cabang yang dipilih
            function showBranchServices() {
                document.querySelectorAll('.service-group').forEach(function (group) {
                    var active = group.dataset.branch === branchSelect.value;
                    group.classList.toggle('d-none', !active);
                    group.querySelectorAll('input[type=checkbox]').forEach(function (checkbox) {
                        checkbox.disabled = !active;
                        if (!active) {
                            checkbox.checked = false;
                        }
                    });
                });
                servicesHint.classList.toggle('d-none', branchSelect.value !== '');
            }

            function resetEmployees() {
                employeeSelect.innerHTML = '';
                employeeSelect.add(new Option('Tanpa preferensi (ditentukan otomatis)', ''));
            }

            // Isi pilihan pegawai sesuai jam yang dipilih
            function fillEmployees(time) {
                resetEmployees();
                var slot = slotData.find(function (item) { return item.time === time; });
                if (slot) {
                    slot.employees.forEach(function (employee) {
                        employeeSelect.add(new Option(employee.name, employee.id));
                    });
                }
            }

            function updateSummary() {
                var services = checkedServices();
                var totalPrice = 0;
                var totalDuration = 0;

                services.forEach(function (checkbox) {
                    totalPrice += Number(checkbox.dataset.price);
                    totalDuration += Number(checkbox.dataset.duration);
                });

                var branchOption = branchSelect.options[branchSelect.selectedIndex];
                document.getElementById('sum-branch').textContent =
                    branchSelect.value ? branchOption.dataset.name : '-';

                var list = document.getElementById('sum-services');
                list.innerHTML = '';
                if (services.length === 0) {
                    var empty = document.createElement('li');
                    empty.className = 'text-muted';
                    empty.textContent = '-';
                    list.appendChild(empty);
                }
                services.forEach(function (checkbox) {
                    var item = document.createElement('li');
                    item.textContent = checkbox.dataset.name + ' (' + rupiah(checkbox.dataset.price) + ')';
                    list.appendChild(item);
                });

                document.getElementById('sum-date').textContent = dateInput.value
                    ? new Date(dateInput.value + 'T00:00:00').toLocaleDateString('id-ID', {
                        weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
                    })
                    : '-';

                var selectedTime = document.querySelector('input[name=reservation_time]:checked');
                document.getElementById('sum-time').textContent = selectedTime ? selectedTime.value : '-';

                document.getElementById('sum-employee').textContent = employeeSelect.value
                    ? employeeSelect.options[employeeSelect.selectedIndex].text
                    : 'Ditentukan otomatis';

                document.getElementById('sum-duration').textContent = totalDuration + ' menit';
                document.getElementById('sum-price').textContent = rupiah(totalPrice);
            }

            // Ambil jam tersedia dari server
            function loadSlots() {
                var current = ++requestId;
                slotsBox.innerHTML = '';
                slotData = [];
                resetEmployees();

                var services = checkedServices();
                if (!branchSelect.value || !dateInput.value || services.length === 0) {
                    slotsMessage.textContent = 'Pilih cabang, layanan, dan tanggal untuk melihat jam yang tersedia.';
                    return;
                }

                var params = new URLSearchParams();
                params.append('branch_id', branchSelect.value);
                params.append('reservation_date', dateInput.value);
                services.forEach(function (checkbox) {
                    params.append('services[]', checkbox.value);
                });

                slotsMessage.textContent = 'Memuat jam tersedia...';

                fetch(slotsUrl + '?' + params.toString(), { headers: { 'Accept': 'application/json' } })
                    .then(function (response) {
                        return response.json().then(function (result) {
                            return { ok: response.ok, result: result };
                        });
                    })
                    .then(function (reply) {
                        if (current !== requestId) {
                            return; // permintaan lama, abaikan
                        }

                        if (!reply.ok) {
                            slotsMessage.textContent = reply.result.message
                                || 'Pilihan tidak valid. Periksa kembali tanggal dan layanan Anda.';
                            return;
                        }

                        slotData = reply.result.slots;

                        if (slotData.length === 0) {
                            slotsMessage.textContent = 'Tidak ada jam tersedia pada tanggal ini. Silakan pilih tanggal lain.';
                            updateSummary();
                            return;
                        }

                        slotsMessage.textContent = 'Pilih jam yang tersedia:';

                        slotData.forEach(function (slot, index) {
                            var id = 'slot-' + index;

                            var radio = document.createElement('input');
                            radio.type = 'radio';
                            radio.className = 'btn-check';
                            radio.name = 'reservation_time';
                            radio.id = id;
                            radio.value = slot.time;
                            radio.autocomplete = 'off';
                            radio.addEventListener('change', function () {
                                fillEmployees(slot.time);
                                updateSummary();
                            });

                            var label = document.createElement('label');
                            label.className = 'btn btn-outline-elora';
                            label.htmlFor = id;
                            label.textContent = slot.time;

                            slotsBox.appendChild(radio);
                            slotsBox.appendChild(label);
                        });

                        // Pulihkan pilihan jam dan pegawai setelah validasi server gagal
                        if (old.time) {
                            var saved = slotsBox.querySelector('input[value="' + old.time + '"]');
                            if (saved) {
                                saved.checked = true;
                                fillEmployees(old.time);
                                if (old.employee) {
                                    employeeSelect.value = old.employee;
                                }
                            }
                            old.time = null;
                            old.employee = null;
                        }

                        updateSummary();
                    })
                    .catch(function () {
                        if (current === requestId) {
                            slotsMessage.textContent = 'Terjadi kesalahan saat memuat jam. Coba lagi.';
                        }
                    });
            }

            branchSelect.addEventListener('change', function () {
                showBranchServices();
                loadSlots();
                updateSummary();
            });

            document.querySelectorAll('.service-check').forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    loadSlots();
                    updateSummary();
                });
            });

            dateInput.addEventListener('change', function () {
                loadSlots();
                updateSummary();
            });

            employeeSelect.addEventListener('change', updateSummary);

            // Cegah klik ganda pada tombol konfirmasi
            form.addEventListener('submit', function () {
                submitButton.disabled = true;
            });

            resetEmployees();
            showBranchServices();
            updateSummary();
            loadSlots();
        })();
    </script>
@endsection