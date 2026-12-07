@extends('layouts.app')

@section('title', 'Absen Karyawan')

@section('content')
    {{-- Notifikasi Sukses & Validasi --}}
    @if (session('success'))
        <div class="animate-card-swap flex items-start justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-950 shadow-xs dark:border-emerald-800/80 dark:bg-emerald-950/60 dark:text-emerald-100" role="alert">
            <div class="flex items-start gap-3">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 dark:bg-emerald-900/80 dark:text-emerald-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div class="pt-0.5 text-sm font-medium leading-relaxed">{{ session('success') }}</div>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="btn-motion cursor-pointer rounded-lg p-1.5 text-emerald-700 hover:bg-emerald-100 dark:text-emerald-300 dark:hover:bg-emerald-900/60" aria-label="Tutup notifikasi">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="animate-card-swap flex items-start justify-between gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-950 shadow-xs dark:border-rose-800/80 dark:bg-rose-950/60 dark:text-rose-100" role="alert">
            <div class="flex items-start gap-3">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-700 dark:bg-rose-900/80 dark:text-rose-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />
                    </svg>
                </div>
                <div class="text-sm">
                    <p class="font-bold text-rose-900 dark:text-rose-200">Permintaan tidak dapat diproses:</p>
                    <ul class="mt-1 list-disc space-y-0.5 pl-4 text-rose-800 dark:text-rose-200">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="btn-motion cursor-pointer rounded-lg p-1.5 text-rose-700 hover:bg-rose-100 dark:text-rose-300 dark:hover:bg-rose-900/60" aria-label="Tutup peringatan">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    {{-- Strip Ringkasan KPI Hari Ini --}}
    <section aria-label="Rekap Kehadiran Hari Ini" class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-2xs transition hover:border-slate-300 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700 sm:p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Karyawan</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2 flex items-baseline justify-between gap-2">
                <span class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-3xl">{{ $summary['total_employees'] }}</span>
                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                    {{ $sites->count() }} Site Aktif
                </span>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-2xs transition hover:border-emerald-200 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-emerald-800/70 sm:p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Hadir Hari Ini</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950/70 dark:text-emerald-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2 flex items-baseline justify-between gap-2">
                <span class="text-2xl font-extrabold tracking-tight text-emerald-600 dark:text-emerald-400 sm:text-3xl">{{ $summary['present'] }}</span>
                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300">
                    Belum: {{ $summary['absent'] }}
                </span>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-2xs transition hover:border-amber-200 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-amber-800/70 sm:p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Sedang Bertugas</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950/70 dark:text-amber-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2 flex items-baseline justify-between gap-2">
                <span class="text-2xl font-extrabold tracking-tight text-amber-600 dark:text-amber-400 sm:text-3xl">{{ $summary['working'] }}</span>
                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-700 dark:bg-amber-950/70 dark:text-amber-300">
                    Di Lokasi Site
                </span>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-2xs transition hover:border-indigo-200 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-indigo-800/70 sm:p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Sudah Pulang</span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-950/70 dark:text-indigo-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </span>
            </div>
            <div class="mt-2 flex items-baseline justify-between gap-2">
                <span class="text-2xl font-extrabold tracking-tight text-indigo-600 dark:text-indigo-400 sm:text-3xl">{{ $summary['completed'] }}</span>
                <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-semibold text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300">
                    Shift Selesai
                </span>
            </div>
        </div>
    </section>

    {{-- Baris Utama: Terminal Absensi (Kiri) + Monitoring Site (Kanan) --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
        {{-- Terminal Absen Masuk & Pulang --}}
        <section id="panel-absensi" class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs transition-colors duration-200 dark:border-slate-800 dark:bg-slate-900 sm:p-6 lg:col-span-7">
            <div class="mb-5 flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 pb-4 dark:border-slate-800">
                <div>
                    <h2 class="text-base font-bold text-slate-900 dark:text-white sm:text-lg">Form Absensi Harian</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400 sm:text-sm">
                        Pilih karyawan dari daftar penempatan, lalu tekan tombol Absen Masuk atau Absen Pulang.
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 ring-1 ring-indigo-200/70 dark:bg-indigo-950/70 dark:text-indigo-300 dark:ring-indigo-800/70">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    {{ \Carbon\Carbon::parse($today)->locale('id')->translatedFormat('d M Y') }}
                </span>
            </div>

            {{-- Filter Cepat Site dengan Animated Segmented Switch --}}
            <div class="mb-4">
                <label class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    Saring Pilihan Berdasarkan Site
                </label>
                <div class="segmented-group w-full sm:inline-flex sm:w-auto" id="quick-site-pills">
                    <span class="segmented-indicator bg-indigo-600 shadow-sm" id="quick-site-indicator"></span>
                    <button type="button" data-site-filter="all"
                        class="site-pill segmented-btn btn-motion flex-1 cursor-pointer rounded-xl px-3.5 py-2 text-xs font-bold text-white sm:flex-none">
                        Semua Site ({{ $employees->count() }})
                    </button>
                    @foreach ($sites as $site)
                        <button type="button" data-site-filter="{{ $site->id }}"
                            class="site-pill segmented-btn btn-motion flex-1 cursor-pointer rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white sm:flex-none">
                            {{ $site->name }} ({{ $site->active_employees_count }})
                        </button>
                    @endforeach
                </div>
            </div>

            <form method="POST" action="{{ route('attendance.clock-in') }}" class="js-submit-animated space-y-4">
                @csrf

                <div>
                    <label for="employee_id" class="mb-1.5 block text-sm font-semibold text-slate-700 dark:text-slate-200">
                        Nama Karyawan
                    </label>
                    <select id="employee_id" name="employee_id" required
                        class="h-12 w-full rounded-xl border border-slate-300 bg-white px-3.5 text-sm font-medium text-slate-900 shadow-2xs transition focus:border-indigo-500 focus:outline-none focus:ring-3 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                        <option value="">-- Pilih Karyawan --</option>
                        @foreach ($sites as $site)
                            <optgroup label="{{ $site->name }} ({{ $site->code }})" data-site-group="{{ $site->id }}">
                                @foreach ($employees->where('site_id', $site->id) as $employee)
                                    @php
                                        $todayRecord = $employee->todayAttendance;
                                        $statusText = 'Belum Absen';
                                        if ($todayRecord && $todayRecord->clock_in_at && $todayRecord->clock_out_at) {
                                            $statusText = 'Selesai';
                                        } elseif ($todayRecord && $todayRecord->clock_in_at) {
                                            $statusText = 'Sudah Masuk';
                                        }
                                    @endphp
                                    <option value="{{ $employee->id }}"
                                        data-site-id="{{ $employee->site_id }}"
                                        @selected((string) $selectedEmployeeId === (string) $employee->id)>
                                        {{ $employee->employee_code }} — {{ $employee->full_name }} ({{ $employee->position }}) • {{ $statusText }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                {{-- Placeholder saat belum memilih karyawan --}}
                <div id="employee-empty-hint" class="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 px-4 py-3 text-xs text-slate-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-slate-400">
                    Pilih salah satu karyawan di atas (atau tekan tombol <span class="font-semibold text-slate-700 dark:text-slate-200">Pilih</span> di daftar karyawan) untuk melihat lokasi site penempatan dan status kehadirannya hari ini.
                </div>

                {{-- Preview Kartu Karyawan Terpilih --}}
                <div id="employee-preview" class="hidden rounded-2xl border border-slate-200 bg-gradient-to-br from-slate-50 to-white p-4 shadow-2xs dark:border-slate-700/80 dark:from-slate-800/70 dark:to-slate-900">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div id="preview-initials" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-600 text-sm font-extrabold text-white shadow-xs"></div>
                            <div>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span id="preview-code" class="rounded-md bg-slate-200/80 px-2 py-0.5 font-mono text-[11px] font-bold text-slate-700 dark:bg-slate-700 dark:text-slate-200"></span>
                                    <span id="preview-position" class="text-xs font-medium text-slate-500 dark:text-slate-400"></span>
                                </div>
                                <div id="preview-name" class="mt-0.5 text-base font-bold text-slate-900 dark:text-white"></div>
                            </div>
                        </div>
                        <span id="preview-status-badge" class="shrink-0 rounded-full px-3 py-1 text-xs font-bold transition-colors duration-200"></span>
                    </div>

                    <div class="mt-3.5 grid grid-cols-1 gap-2.5 border-t border-slate-200/80 pt-3 dark:border-slate-700/80 sm:grid-cols-3">
                        <div class="rounded-xl bg-white p-2.5 ring-1 ring-slate-200/70 dark:bg-slate-800/90 dark:ring-slate-700 sm:col-span-1">
                            <div class="text-[11px] font-medium text-slate-400 dark:text-slate-400">Site Penempatan</div>
                            <div id="preview-site-name" class="mt-0.5 text-xs font-bold text-slate-800 dark:text-slate-100"></div>
                            <div id="preview-site-address" class="mt-0.5 line-clamp-1 text-[11px] text-slate-500 dark:text-slate-400"></div>
                        </div>
                        <div class="rounded-xl bg-white p-2.5 ring-1 ring-slate-200/70 dark:bg-slate-800/90 dark:ring-slate-700">
                            <div class="text-[11px] font-medium text-slate-400 dark:text-slate-400">Jam Masuk Hari Ini</div>
                            <div id="preview-clock-in" class="mt-0.5 font-mono text-sm font-bold text-emerald-700 dark:text-emerald-400">--:--</div>
                        </div>
                        <div class="rounded-xl bg-white p-2.5 ring-1 ring-slate-200/70 dark:bg-slate-800/90 dark:ring-slate-700">
                            <div class="text-[11px] font-medium text-slate-400 dark:text-slate-400">Jam Pulang Hari Ini</div>
                            <div id="preview-clock-out" class="mt-0.5 font-mono text-sm font-bold text-amber-700 dark:text-amber-400">--:--</div>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="notes" class="mb-1.5 block text-xs font-semibold text-slate-600 dark:text-slate-300">
                        Catatan Kehadiran (Opsional)
                    </label>
                    <input id="notes" name="notes" type="text" maxlength="200" value="{{ old('notes') }}"
                        placeholder="Contoh: Shift Pagi, Lembur Terjadwal, Pengganti Shift..."
                        class="h-11 w-full rounded-xl border border-slate-300 bg-white px-3.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-indigo-500 focus:outline-none focus:ring-3 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500">
                </div>

                <div class="grid grid-cols-1 gap-3 pt-1 sm:grid-cols-2">
                    <button type="submit" formaction="{{ route('attendance.clock-in') }}"
                        class="btn-motion group flex min-h-[58px] w-full cursor-pointer items-center justify-center gap-3 rounded-xl bg-emerald-600 px-5 py-3 text-left text-white shadow-sm shadow-emerald-600/20 hover:bg-emerald-700 hover:shadow-md hover:shadow-emerald-600/25">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/15 transition-transform duration-200 group-hover:scale-105 group-active:scale-95">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                        </span>
                        <span>
                            <span class="btn-label block text-sm font-bold leading-tight">Absen Masuk</span>
                            <span class="block text-[11px] font-medium text-emerald-100">Catat waktu hadir otomatis</span>
                        </span>
                    </button>

                    <button type="submit" formaction="{{ route('attendance.clock-out') }}"
                        class="btn-motion group flex min-h-[58px] w-full cursor-pointer items-center justify-center gap-3 rounded-xl bg-amber-500 px-5 py-3 text-left text-white shadow-sm shadow-amber-500/20 hover:bg-amber-600 hover:shadow-md hover:shadow-amber-500/25">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/15 transition-transform duration-200 group-hover:scale-105 group-active:scale-95">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </span>
                        <span>
                            <span class="btn-label block text-sm font-bold leading-tight">Absen Pulang</span>
                            <span class="block text-[11px] font-medium text-amber-50">Catat waktu selesai shift</span>
                        </span>
                    </button>
                </div>
            </form>
        </section>

        {{-- Monitoring Penempatan Site Hari Ini --}}
        <section class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs transition-colors duration-200 dark:border-slate-800 dark:bg-slate-900 sm:p-6 lg:col-span-5">
            <div class="mb-4 flex items-center justify-between gap-2 border-b border-slate-100 pb-4 dark:border-slate-800">
                <div>
                    <h2 class="text-base font-bold text-slate-900 dark:text-white sm:text-lg">Monitoring Site Hari Ini</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Ringkasan kehadiran area Surabaya &amp; Sidoarjo.</p>
                </div>
                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                    {{ $sites->count() }} Lokasi
                </span>
            </div>

            <div class="space-y-4">
                @foreach ($sites as $site)
                    @php
                        $siteEmployees = $employees->where('site_id', $site->id);
                        $total = $siteEmployees->count();
                        $present = $site->today_present_count;
                        $completed = $site->today_completed_count;
                        $working = max(0, $present - $completed);
                        $absent = max(0, $total - $present);
                        $percent = $total > 0 ? round(($present / $total) * 100) : 0;
                    @endphp
                    <div class="rounded-2xl border border-slate-200/90 bg-slate-50/70 p-4 transition duration-200 hover:border-indigo-200 hover:bg-white hover:shadow-xs dark:border-slate-700/80 dark:bg-slate-800/50 dark:hover:border-indigo-700/70 dark:hover:bg-slate-800/80">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-md bg-indigo-100 px-2 py-0.5 font-mono text-[11px] font-bold text-indigo-700 dark:bg-indigo-950/80 dark:text-indigo-300">
                                        {{ $site->code }}
                                    </span>
                                    <h3 class="truncate text-sm font-bold text-slate-900 dark:text-white">{{ $site->name }}</h3>
                                </div>
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $site->address }}</p>
                            </div>
                            <a href="{{ route('attendance.index', ['site_id' => $site->id]) }}#riwayat-absensi"
                                data-site-id="{{ $site->id }}"
                                class="js-site-history-link btn-motion shrink-0 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-2xs hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-indigo-500 dark:hover:bg-indigo-950/60 dark:hover:text-indigo-300">
                                Lihat Riwayat
                            </a>
                        </div>

                        <div class="mt-3.5">
                            <div class="mb-1.5 flex items-center justify-between text-xs">
                                <span class="font-medium text-slate-600 dark:text-slate-400">Tingkat Kehadiran</span>
                                <span class="font-bold text-slate-900 dark:text-slate-100">{{ $present }}/{{ $total }} Karyawan ({{ $percent }}%)</span>
                            </div>
                            <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                <div class="h-full rounded-full bg-gradient-to-r from-indigo-600 to-emerald-500 transition-all duration-500 ease-out" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>

                        <div class="mt-3 grid grid-cols-3 gap-2 text-center text-[11px]">
                            <div class="rounded-lg bg-white px-2 py-1.5 ring-1 ring-slate-200/70 dark:bg-slate-900/90 dark:ring-slate-700">
                                <span class="block text-slate-400 dark:text-slate-400">Bertugas</span>
                                <span class="font-bold text-amber-600 dark:text-amber-400">{{ $working }}</span>
                            </div>
                            <div class="rounded-lg bg-white px-2 py-1.5 ring-1 ring-slate-200/70 dark:bg-slate-900/90 dark:ring-slate-700">
                                <span class="block text-slate-400 dark:text-slate-400">Selesai</span>
                                <span class="font-bold text-indigo-600 dark:text-indigo-400">{{ $completed }}</span>
                            </div>
                            <div class="rounded-lg bg-white px-2 py-1.5 ring-1 ring-slate-200/70 dark:bg-slate-900/90 dark:ring-slate-700">
                                <span class="block text-slate-400 dark:text-slate-400">Belum</span>
                                <span class="font-bold text-slate-600 dark:text-slate-300">{{ $absent }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- Bagian Full-Width: Riwayat & Rekap Absensi --}}
    <section id="riwayat-absensi" class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs transition-colors duration-200 dark:border-slate-800 dark:bg-slate-900 sm:p-6">
        <div class="mb-5 flex flex-col gap-3 border-b border-slate-100 pb-4 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900 dark:text-white sm:text-lg">Riwayat &amp; Rekap Absensi</h2>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400 sm:text-sm">
                    Catatan kehadiran karyawan lengkap berdasarkan tanggal, lokasi site, dan status shift.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span id="riwayat-total-badge" class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700 transition dark:bg-slate-800 dark:text-slate-200">
                    Total: {{ $attendances->total() }} Catatan
                </span>
            </div>
        </div>

        {{-- Filter Bar Responsif --}}
        <form id="riwayat-filter-form" method="GET" action="{{ route('attendance.index') }}#riwayat-absensi" class="mb-5 space-y-3 rounded-2xl border border-slate-200 bg-slate-50/80 p-4 dark:border-slate-700/80 dark:bg-slate-800/50">
            <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                <div>
                    <label for="filter_date" class="mb-1.5 block text-xs font-semibold text-slate-600 dark:text-slate-300">Tanggal</label>
                    <input id="filter_date" name="date" type="date" value="{{ $filters['date'] }}"
                        class="h-11 w-full rounded-xl border border-slate-300 bg-white px-3 text-sm text-slate-900 transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                </div>

                <div>
                    <label for="filter_site" class="mb-1.5 block text-xs font-semibold text-slate-600 dark:text-slate-300">Site Penempatan</label>
                    <select id="filter_site" name="site_id"
                        class="h-11 w-full rounded-xl border border-slate-300 bg-white px-3 text-sm text-slate-900 transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                        <option value="">Semua Site</option>
                        @foreach ($sites as $site)
                            <option value="{{ $site->id }}" @selected((string) $filters['site_id'] === (string) $site->id)>
                                {{ $site->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter_search" class="mb-1.5 block text-xs font-semibold text-slate-600 dark:text-slate-300">Cari Nama / ID</label>
                    <input id="filter_search" name="search" type="text" value="{{ $filters['search'] }}"
                        placeholder="Nama atau ID (OS-001)"
                        class="h-11 w-full rounded-xl border border-slate-300 bg-white px-3 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500">
                </div>
            </div>

            @php
                $activeQuickDate = 'custom';
                if (! $filters['date']) {
                    $activeQuickDate = 'all';
                } elseif ($filters['date'] === $today) {
                    $activeQuickDate = 'today';
                } elseif ($filters['date'] === $yesterday) {
                    $activeQuickDate = 'yesterday';
                }
                $hasAnyFilter = $filters['date'] || $filters['site_id'] || $filters['search'] !== '';
            @endphp

            <div class="flex flex-col gap-3 border-t border-slate-200/80 pt-3 dark:border-slate-700/80 sm:flex-row sm:items-center sm:justify-between">
                {{-- Quick Date Switch dengan Indikator Geser --}}
                <div class="segmented-group w-full sm:w-auto" id="history-date-pills">
                    <span class="segmented-indicator bg-indigo-600 shadow-sm" id="history-date-indicator"></span>
                    <a href="{{ route('attendance.index', array_filter(['site_id' => $filters['site_id'], 'search' => $filters['search']])) }}#riwayat-absensi"
                        data-quick-date="all" data-date-value=""
                        class="history-date-pill segmented-btn btn-motion flex flex-1 items-center justify-center rounded-xl px-3.5 py-2 text-center text-xs sm:flex-none {{ $activeQuickDate === 'all' ? 'font-bold text-white' : 'font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white' }}">
                        Semua Tanggal
                    </a>
                    <a href="{{ route('attendance.index', array_filter(['date' => $today, 'site_id' => $filters['site_id'], 'search' => $filters['search']])) }}#riwayat-absensi"
                        data-quick-date="today" data-date-value="{{ $today }}"
                        class="history-date-pill segmented-btn btn-motion flex flex-1 items-center justify-center rounded-xl px-3.5 py-2 text-center text-xs sm:flex-none {{ $activeQuickDate === 'today' ? 'font-bold text-white' : 'font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white' }}">
                        Hari Ini
                    </a>
                    <a href="{{ route('attendance.index', array_filter(['date' => $yesterday, 'site_id' => $filters['site_id'], 'search' => $filters['search']])) }}#riwayat-absensi"
                        data-quick-date="yesterday" data-date-value="{{ $yesterday }}"
                        class="history-date-pill segmented-btn btn-motion flex flex-1 items-center justify-center rounded-xl px-3.5 py-2 text-center text-xs sm:flex-none {{ $activeQuickDate === 'yesterday' ? 'font-bold text-white' : 'font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white' }}">
                        Kemarin
                    </a>
                </div>

                {{-- Tombol Terapkan & Reset --}}
                <div class="grid grid-cols-2 gap-2 sm:flex sm:items-center">
                    <button type="submit" id="history-apply-btn"
                        class="btn-motion inline-flex h-11 cursor-pointer items-center justify-center rounded-xl bg-indigo-600 px-5 text-xs font-bold text-white shadow-2xs hover:bg-indigo-700 hover:shadow-sm {{ $hasAnyFilter ? '' : 'col-span-2 sm:col-span-1' }}">
                        <span class="btn-label">Terapkan</span>
                    </button>
                    <a id="history-reset-btn" href="{{ route('attendance.index') }}#riwayat-absensi"
                        class="btn-motion {{ $hasAnyFilter ? 'inline-flex' : 'hidden' }} h-11 items-center justify-center rounded-xl border border-rose-200 bg-rose-50 px-4 text-xs font-semibold text-rose-700 hover:bg-rose-100 dark:border-rose-800/70 dark:bg-rose-950/60 dark:text-rose-300 dark:hover:bg-rose-900/60">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <div id="riwayat-results" class="transition-opacity duration-200">
            @include('attendance._history', ['attendances' => $attendances])
        </div>
    </section>

    {{-- Bagian Full-Width: Data Karyawan --}}
    <section id="data-karyawan" class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs transition-colors duration-200 dark:border-slate-800 dark:bg-slate-900 sm:p-6">
        <div class="mb-5 flex flex-col gap-3 border-b border-slate-100 pb-4 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900 dark:text-white sm:text-lg">Data Karyawan</h2>
                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400 sm:text-sm">
                    Daftar seluruh karyawan aktif di Site Surabaya &amp; Site Sidoarjo beserta status kehadiran hari ini.
                </p>
            </div>
            <button type="button" id="open-add-employee-modal"
                class="btn-motion inline-flex h-10 cursor-pointer items-center justify-center gap-1.5 self-start rounded-xl bg-indigo-600 px-4 text-xs font-bold text-white shadow-xs shadow-indigo-600/20 hover:bg-indigo-700 hover:shadow-md sm:self-auto">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Karyawan
            </button>
        </div>

        {{-- Filter Cepat Daftar Karyawan dengan Animated Segmented Switch --}}
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="segmented-group w-full sm:inline-flex sm:w-auto" id="directory-site-tabs">
                <span class="segmented-indicator bg-slate-900 shadow-sm dark:bg-indigo-600" id="directory-site-indicator"></span>
                <button type="button" data-dir-site="all"
                    class="dir-site-tab segmented-btn btn-motion flex-1 cursor-pointer rounded-xl px-3.5 py-2 text-xs font-bold text-white sm:flex-none">
                    Semua ({{ $employees->count() }})
                </button>
                @foreach ($sites as $site)
                    <button type="button" data-dir-site="{{ $site->id }}"
                        class="dir-site-tab segmented-btn btn-motion flex-1 cursor-pointer rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white sm:flex-none">
                        {{ $site->name }} ({{ $employees->where('site_id', $site->id)->count() }})
                    </button>
                @endforeach
            </div>

            <div class="w-full sm:w-64">
                <input id="directory-search" type="text" placeholder="Cari karyawan di daftar..."
                    class="h-10 w-full rounded-xl border border-slate-300 bg-white px-3 text-xs text-slate-900 placeholder:text-slate-400 transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500">
            </div>
        </div>

        <div id="employee-directory-grid" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($employees as $employee)
                @php
                    $todayAtt = $employee->todayAttendance;
                    $initials = collect(explode(' ', $employee->full_name))
                        ->filter()
                        ->take(2)
                        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                        ->implode('');
                @endphp
                <div class="employee-card flex flex-col justify-between rounded-2xl border border-slate-200 bg-slate-50/70 p-4 transition duration-200 hover:border-indigo-200 hover:bg-white hover:shadow-xs dark:border-slate-700/80 dark:bg-slate-800/50 dark:hover:border-indigo-600/70 dark:hover:bg-slate-800"
                    data-site-id="{{ $employee->site_id }}"
                    data-search-text="{{ strtolower($employee->employee_code.' '.$employee->full_name.' '.$employee->position.' '.$employee->site->name) }}">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-800 text-xs font-extrabold text-white dark:bg-indigo-600">
                                    {{ $initials }}
                                </span>
                                <div class="min-w-0">
                                    <span class="inline-block rounded bg-slate-200/80 px-1.5 py-0.5 font-mono text-[10px] font-bold text-slate-700 dark:bg-slate-700 dark:text-slate-200">
                                        {{ $employee->employee_code }}
                                    </span>
                                    <div class="truncate text-xs font-medium text-slate-500 dark:text-slate-400">{{ $employee->position }}</div>
                                </div>
                            </div>
                        </div>

                        <h3 class="mt-3 truncate text-sm font-bold text-slate-900 dark:text-white">{{ $employee->full_name }}</h3>
                        <p class="mt-0.5 truncate text-xs text-slate-600 dark:text-slate-400">{{ $employee->site->name }}</p>
                    </div>

                    <div class="mt-3.5 flex items-center justify-between gap-2 border-t border-slate-200/80 pt-3 dark:border-slate-700/80">
                        @if ($todayAtt && $todayAtt->clock_in_at && $todayAtt->clock_out_at)
                            <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-bold text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300">
                                {{ $todayAtt->clock_in_at->format('H:i') }} - {{ $todayAtt->clock_out_at->format('H:i') }}
                            </span>
                        @elseif ($todayAtt && $todayAtt->clock_in_at)
                            <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300">
                                Masuk {{ $todayAtt->clock_in_at->format('H:i') }}
                            </span>
                        @else
                            <span class="inline-flex rounded-full bg-slate-200/80 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600 dark:bg-slate-700/80 dark:text-slate-300">
                                Belum Absen
                            </span>
                        @endif

                        <button type="button" onclick="selectEmployeeForAttendance({{ $employee->id }}, this)"
                            class="btn-motion cursor-pointer rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-bold text-slate-700 hover:border-indigo-500 hover:bg-indigo-600 hover:text-white dark:border-slate-600 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-indigo-500 dark:hover:bg-indigo-600">
                            Pilih
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Modal Tambah Karyawan Baru --}}
    <div id="add-employee-modal"
        class="{{ $errors->hasAny(['employee_code', 'full_name', 'position', 'site_id']) ? 'flex' : 'hidden modal-hidden' }} modal-backdrop fixed inset-0 z-50 items-end justify-center bg-slate-900/50 p-0 backdrop-blur-xs dark:bg-slate-950/75 sm:items-center sm:p-4"
        role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="modal-panel w-full max-w-lg rounded-t-3xl bg-white p-6 shadow-xl dark:border dark:border-slate-800 dark:bg-slate-900 sm:rounded-2xl">
            <div class="mb-4 flex items-center justify-between border-b border-slate-100 pb-3 dark:border-slate-800">
                <div>
                    <h3 id="modal-title" class="text-base font-bold text-slate-900 dark:text-white">Tambah Karyawan</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Masukkan data karyawan baru dan site penempatannya.</p>
                </div>
                <button type="button" id="close-add-employee-modal"
                    class="btn-motion cursor-pointer rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800 dark:hover:text-slate-200" aria-label="Tutup modal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form method="POST" action="{{ route('employees.store') }}" class="js-submit-animated space-y-4">
                @csrf
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="new_employee_code" class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">ID Karyawan</label>
                        <input id="new_employee_code" name="employee_code" type="text" value="{{ old('employee_code') }}"
                            placeholder="Contoh: OS-011" required
                            class="h-11 w-full rounded-xl border border-slate-300 bg-white px-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                    </div>
                    <div>
                        <label for="new_position" class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Jabatan / Posisi</label>
                        <input id="new_position" name="position" type="text" value="{{ old('position') }}"
                            placeholder="Security / Cleaning Service" required
                            class="h-11 w-full rounded-xl border border-slate-300 bg-white px-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                    </div>
                </div>

                <div>
                    <label for="new_full_name" class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Nama Lengkap</label>
                    <input id="new_full_name" name="full_name" type="text" value="{{ old('full_name') }}"
                        placeholder="Nama lengkap karyawan" required
                        class="h-11 w-full rounded-xl border border-slate-300 bg-white px-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                </div>

                <div>
                    <label for="new_site_id" class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Site Penempatan</label>
                    <select id="new_site_id" name="site_id" required
                        class="h-11 w-full rounded-xl border border-slate-300 bg-white px-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                        @foreach ($sites as $site)
                            <option value="{{ $site->id }}" @selected(old('site_id') == $site->id)>
                                {{ $site->name }} ({{ $site->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-4 dark:border-slate-800">
                    <button type="button" id="cancel-add-employee"
                        class="btn-motion h-11 cursor-pointer rounded-xl border border-slate-300 bg-white px-4 text-xs font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                        Batal
                    </button>
                    <button type="submit"
                        class="btn-motion h-11 cursor-pointer rounded-xl bg-indigo-600 px-5 text-xs font-bold text-white shadow-2xs hover:bg-indigo-700">
                        <span class="btn-label">Simpan Karyawan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    @php
        $employeesJson = $employees->mapWithKeys(function ($emp) {
            $att = $emp->todayAttendance;
            $initials = collect(explode(' ', $emp->full_name))
                ->filter()
                ->take(2)
                ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                ->implode('');

            return [
                $emp->id => [
                    'id' => $emp->id,
                    'code' => $emp->employee_code,
                    'name' => $emp->full_name,
                    'initials' => $initials,
                    'position' => $emp->position,
                    'site_id' => $emp->site_id,
                    'site_name' => $emp->site->name,
                    'site_address' => $emp->site->address,
                    'clock_in' => $att?->clock_in_at?->format('H:i'),
                    'clock_out' => $att?->clock_out_at?->format('H:i'),
                ],
            ];
        });
    @endphp
@endsection

@push('scripts')
<script>
    const employeesData = @json($employeesJson);
    const employeeSelect = document.getElementById('employee_id');
    const previewCard = document.getElementById('employee-preview');
    const emptyHint = document.getElementById('employee-empty-hint');

    // Ripple + tactile press feedback untuk semua tombol interaktif
    function attachButtonRipple(button, event) {
        const rect = button.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height) * 1.15;
        const x = (event.clientX ? event.clientX - rect.left : rect.width / 2) - size / 2;
        const y = (event.clientY ? event.clientY - rect.top : rect.height / 2) - size / 2;

        const ripple = document.createElement('span');
        ripple.className = 'btn-ripple';
        ripple.style.width = `${size}px`;
        ripple.style.height = `${size}px`;
        ripple.style.left = `${x}px`;
        ripple.style.top = `${y}px`;
        button.appendChild(ripple);
        ripple.addEventListener('animationend', () => ripple.remove(), { once: true });
    }

    document.addEventListener('pointerdown', (e) => {
        const btn = e.target.closest('.btn-motion');
        if (!btn || btn.disabled) return;
        btn.classList.add('is-pressed');
        attachButtonRipple(btn, e);
    });

    ['pointerup', 'pointerleave', 'pointercancel'].forEach((evt) => {
        document.addEventListener(evt, (e) => {
            const btn = e.target.closest?.('.btn-motion');
            if (btn) btn.classList.remove('is-pressed');
        });
    });

    // Animasi loading ringkas saat form disubmit
    document.querySelectorAll('form.js-submit-animated').forEach((form) => {
        form.addEventListener('submit', (e) => {
            const submitter = e.submitter;
            if (!submitter) return;
            const label = submitter.querySelector('.btn-label');
            if (label && !submitter.dataset.loadingBound) {
                submitter.dataset.loadingBound = '1';
                submitter.classList.add('opacity-90');
                const original = label.textContent;
                label.textContent = `${original}...`;
            }
        });
    });

    // Posisi indikator geser pada segmented switch
    function moveSegmentedIndicator(groupEl, indicatorEl, activeBtn) {
        if (!groupEl || !indicatorEl || !activeBtn) return;
        const left = activeBtn.offsetLeft;
        const top = activeBtn.offsetTop;
        const width = activeBtn.offsetWidth;
        const height = activeBtn.offsetHeight;

        indicatorEl.style.width = `${width}px`;
        indicatorEl.style.height = `${height}px`;
        indicatorEl.style.transform = `translate(${left}px, ${top}px)`;
        indicatorEl.style.opacity = width > 0 ? '1' : '0';
    }

    function triggerSwapAnimation(el) {
        if (!el) return;
        el.classList.remove('animate-card-swap');
        void el.offsetWidth;
        el.classList.add('animate-card-swap');
    }

    function updateLiveClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', {
            timeZone: 'Asia/Jakarta',
            hour12: false,
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
        }).replaceAll('.', ':');

        const dateString = now.toLocaleDateString('id-ID', {
            timeZone: 'Asia/Jakarta',
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        });

        const clockEl = document.getElementById('live-clock');
        const dateEl = document.getElementById('live-date');
        if (clockEl) clockEl.textContent = timeString;
        if (dateEl) dateEl.textContent = dateString;
    }

    function renderEmployeePreview(employeeId) {
        const emp = employeesData[employeeId];
        if (!emp) {
            previewCard.classList.add('hidden');
            emptyHint.classList.remove('hidden');
            return;
        }

        emptyHint.classList.add('hidden');
        previewCard.classList.remove('hidden');
        document.getElementById('preview-initials').textContent = emp.initials;
        document.getElementById('preview-code').textContent = emp.code;
        document.getElementById('preview-name').textContent = emp.name;
        document.getElementById('preview-position').textContent = emp.position;
        document.getElementById('preview-site-name').textContent = emp.site_name;
        document.getElementById('preview-site-address').textContent = emp.site_address || '';
        document.getElementById('preview-clock-in').textContent = emp.clock_in ? `${emp.clock_in} WIB` : '--:--';
        document.getElementById('preview-clock-out').textContent = emp.clock_out ? `${emp.clock_out} WIB` : '--:--';

        const badge = document.getElementById('preview-status-badge');
        badge.className = 'shrink-0 rounded-full px-3 py-1 text-xs font-bold transition-colors duration-200';

        if (emp.clock_in && emp.clock_out) {
            badge.classList.add('bg-indigo-100', 'text-indigo-800', 'dark:bg-indigo-950/80', 'dark:text-indigo-300');
            badge.textContent = 'Selesai Shift';
        } else if (emp.clock_in) {
            badge.classList.add('bg-emerald-100', 'text-emerald-800', 'dark:bg-emerald-950/80', 'dark:text-emerald-300');
            badge.textContent = 'Sedang Bertugas';
        } else {
            badge.classList.add('bg-slate-200', 'text-slate-700', 'dark:bg-slate-700', 'dark:text-slate-200');
            badge.textContent = 'Belum Absen';
        }

        triggerSwapAnimation(previewCard);
    }

    // Segmented switch 1: Quick site pills pada Form Absensi
    const quickSiteGroup = document.getElementById('quick-site-pills');
    const quickSiteIndicator = document.getElementById('quick-site-indicator');
    const quickSiteButtons = Array.from(document.querySelectorAll('.site-pill'));

    function setActiveQuickSite(siteFilter) {
        let activeBtn = null;
        quickSiteButtons.forEach((pill) => {
            const active = pill.dataset.siteFilter === String(siteFilter);
            pill.classList.toggle('text-white', active);
            pill.classList.toggle('font-bold', active);
            pill.classList.toggle('text-slate-600', !active);
            pill.classList.toggle('dark:text-slate-300', !active);
            pill.classList.toggle('font-semibold', !active);
            if (active) activeBtn = pill;
        });
        moveSegmentedIndicator(quickSiteGroup, quickSiteIndicator, activeBtn);
    }

    function filterDropdownBySite(siteId) {
        const groups = employeeSelect.querySelectorAll('optgroup');
        groups.forEach((group) => {
            const match = siteId === 'all' || group.dataset.siteGroup === String(siteId);
            group.hidden = !match;
            group.querySelectorAll('option').forEach((opt) => {
                opt.hidden = !match;
                opt.disabled = !match;
            });
        });

        const selectedOption = employeeSelect.options[employeeSelect.selectedIndex];
        if (selectedOption && selectedOption.disabled) {
            employeeSelect.value = '';
            renderEmployeePreview('');
        }
    }

    function selectEmployeeForAttendance(employeeId, triggerBtn = null) {
        setActiveQuickSite('all');
        filterDropdownBySite('all');

        if (triggerBtn) {
            const origText = triggerBtn.textContent;
            triggerBtn.textContent = 'Dipilih ✓';
            triggerBtn.classList.add('border-indigo-500', 'bg-indigo-600', 'text-white');
            setTimeout(() => {
                triggerBtn.textContent = origText;
                triggerBtn.classList.remove('border-indigo-500', 'bg-indigo-600', 'text-white');
            }, 900);
        }

        employeeSelect.value = String(employeeId);
        renderEmployeePreview(employeeId);
        document.getElementById('panel-absensi').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    quickSiteButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const siteFilter = button.dataset.siteFilter;
            setActiveQuickSite(siteFilter);
            filterDropdownBySite(siteFilter);
        });
    });

    employeeSelect.addEventListener('change', (e) => {
        renderEmployeePreview(e.target.value);
    });

    // Segmented switch 2: Filter direktori karyawan
    const dirSiteGroup = document.getElementById('directory-site-tabs');
    const dirSiteIndicator = document.getElementById('directory-site-indicator');
    const dirSiteTabs = Array.from(document.querySelectorAll('.dir-site-tab'));
    const dirSearchInput = document.getElementById('directory-search');
    const employeeCards = document.querySelectorAll('.employee-card');
    let activeDirSite = 'all';

    function setActiveDirectoryTab(siteVal) {
        activeDirSite = String(siteVal);
        let activeTab = null;
        dirSiteTabs.forEach((tab) => {
            const active = tab.dataset.dirSite === activeDirSite;
            tab.classList.toggle('text-white', active);
            tab.classList.toggle('font-bold', active);
            tab.classList.toggle('text-slate-600', !active);
            tab.classList.toggle('dark:text-slate-300', !active);
            tab.classList.toggle('font-semibold', !active);
            if (active) activeTab = tab;
        });
        moveSegmentedIndicator(dirSiteGroup, dirSiteIndicator, activeTab);
    }

    function filterEmployeeDirectory() {
        const query = (dirSearchInput?.value || '').trim().toLowerCase();
        employeeCards.forEach((card) => {
            const matchesSite = activeDirSite === 'all' || card.dataset.siteId === activeDirSite;
            const matchesText = query === '' || card.dataset.searchText.includes(query);
            const shouldShow = matchesSite && matchesText;
            const wasHidden = card.classList.contains('hidden');
            card.classList.toggle('hidden', !shouldShow);
            if (shouldShow && wasHidden) {
                triggerSwapAnimation(card);
            }
        });
    }

    dirSiteTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            setActiveDirectoryTab(tab.dataset.dirSite);
            filterEmployeeDirectory();
        });
    });

    dirSearchInput?.addEventListener('input', filterEmployeeDirectory);

    // Segmented switch 3: Navigasi cepat desktop header
    const desktopNavGroup = document.getElementById('desktop-nav-group');
    const desktopNavIndicator = document.getElementById('desktop-nav-indicator');
    const desktopNavLinks = Array.from(document.querySelectorAll('.desktop-nav-link'));

    function setActiveDesktopNav(targetId) {
        let activeLink = null;
        desktopNavLinks.forEach((link) => {
            const active = link.dataset.navTarget === targetId;
            link.classList.toggle('text-indigo-700', active);
            link.classList.toggle('dark:text-indigo-300', active);
            link.classList.toggle('font-bold', active);
            link.classList.toggle('text-slate-600', !active);
            link.classList.toggle('dark:text-slate-300', !active);
            link.classList.toggle('font-semibold', !active);
            if (active) activeLink = link;
        });
        moveSegmentedIndicator(desktopNavGroup, desktopNavIndicator, activeLink);
    }

    desktopNavLinks.forEach((link) => {
        link.addEventListener('click', () => {
            setActiveDesktopNav(link.dataset.navTarget);
        });
    });

    // Segmented switch 4 & AJAX Filter Riwayat Absensi
    const historyForm = document.getElementById('riwayat-filter-form');
    const historyResults = document.getElementById('riwayat-results');
    const historyTotalBadge = document.getElementById('riwayat-total-badge');
    const historyResetBtn = document.getElementById('history-reset-btn');
    const historyApplyBtn = document.getElementById('history-apply-btn');
    const filterDateInput = document.getElementById('filter_date');
    const filterSiteSelect = document.getElementById('filter_site');
    const filterSearchInput = document.getElementById('filter_search');
    const historyDateGroup = document.getElementById('history-date-pills');
    const historyDateIndicator = document.getElementById('history-date-indicator');
    const historyDatePills = Array.from(document.querySelectorAll('.history-date-pill'));
    const todayDate = @json($today);
    const yesterdayDate = @json($yesterday);

    function setActiveHistoryDatePill(dateValue) {
        let activeKey = 'custom';
        if (!dateValue) activeKey = 'all';
        else if (dateValue === todayDate) activeKey = 'today';
        else if (dateValue === yesterdayDate) activeKey = 'yesterday';

        let activePill = null;
        historyDatePills.forEach((pill) => {
            const active = pill.dataset.quickDate === activeKey;
            pill.classList.toggle('text-white', active);
            pill.classList.toggle('font-bold', active);
            pill.classList.toggle('text-slate-600', !active);
            pill.classList.toggle('dark:text-slate-300', !active);
            pill.classList.toggle('font-semibold', !active);
            if (active) activePill = pill;
        });

        if (activePill) {
            moveSegmentedIndicator(historyDateGroup, historyDateIndicator, activePill);
        } else if (historyDateIndicator) {
            historyDateIndicator.style.opacity = '0';
        }
    }

    function updateHistoryFilterButtonsState() {
        const hasFilter = Boolean(
            (filterDateInput?.value || '') !== '' ||
            (filterSiteSelect?.value || '') !== '' ||
            (filterSearchInput?.value || '').trim() !== ''
        );
        if (historyResetBtn) {
            historyResetBtn.classList.toggle('hidden', !hasFilter);
            historyResetBtn.classList.toggle('inline-flex', hasFilter);
        }
        if (historyApplyBtn) {
            historyApplyBtn.classList.toggle('col-span-2', !hasFilter);
            historyApplyBtn.classList.toggle('sm:col-span-1', !hasFilter);
        }
    }

    function buildHistoryUrl(page = null) {
        const url = new URL(@json(route('attendance.index')));
        if (filterDateInput?.value) url.searchParams.set('date', filterDateInput.value);
        if (filterSiteSelect?.value) url.searchParams.set('site_id', filterSiteSelect.value);
        if (filterSearchInput?.value.trim()) url.searchParams.set('search', filterSearchInput.value.trim());
        if (page) url.searchParams.set('page', page);
        url.hash = 'riwayat-absensi';
        return url;
    }

    let historyAbortController = null;

    async function loadHistory(urlObj, scrollToSection = false) {
        if (!historyResults) return;
        if (historyAbortController) historyAbortController.abort();
        historyAbortController = new AbortController();

        historyResults.classList.add('opacity-50');
        updateHistoryFilterButtonsState();
        setActiveHistoryDatePill(filterDateInput?.value || '');

        try {
            const fetchUrl = new URL(urlObj.toString());
            fetchUrl.hash = '';
            const res = await fetch(fetchUrl.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: historyAbortController.signal,
            });
            if (!res.ok) throw new Error('Request failed');

            const data = await res.json();
            historyResults.innerHTML = data.html;
            if (historyTotalBadge) {
                historyTotalBadge.textContent = `Total: ${data.total} Catatan`;
            }
            window.history.replaceState({}, '', urlObj.toString());
            if (scrollToSection) {
                document.getElementById('riwayat-absensi')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        } catch (err) {
            if (err.name !== 'AbortError') {
                window.location.href = urlObj.toString();
            }
        } finally {
            historyResults.classList.remove('opacity-50');
        }
    }

    historyDatePills.forEach((pill) => {
        pill.addEventListener('click', (e) => {
            e.preventDefault();
            const targetDate = pill.dataset.dateValue || '';
            if (filterDateInput) filterDateInput.value = targetDate;
            loadHistory(buildHistoryUrl());
        });
    });

    historyForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        loadHistory(buildHistoryUrl());
    });

    filterDateInput?.addEventListener('change', () => {
        loadHistory(buildHistoryUrl());
    });

    filterSiteSelect?.addEventListener('change', () => {
        loadHistory(buildHistoryUrl());
    });

    historyResetBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        if (filterDateInput) filterDateInput.value = '';
        if (filterSiteSelect) filterSiteSelect.value = '';
        if (filterSearchInput) filterSearchInput.value = '';
        loadHistory(buildHistoryUrl());
    });

    document.querySelectorAll('.js-site-history-link').forEach((link) => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            if (filterSiteSelect) filterSiteSelect.value = link.dataset.siteId || '';
            loadHistory(buildHistoryUrl(), true);
        });
    });

    historyResults?.addEventListener('click', (e) => {
        const pageLink = e.target.closest('a[href]');
        if (!pageLink) return;
        e.preventDefault();
        loadHistory(new URL(pageLink.href));
    });

    // Modal tambah karyawan dengan animasi buka/tutup halus
    const modal = document.getElementById('add-employee-modal');
    const openModalBtn = document.getElementById('open-add-employee-modal');
    const closeModalBtn = document.getElementById('close-add-employee-modal');
    const cancelModalBtn = document.getElementById('cancel-add-employee');

    function setModalOpen(open) {
        if (!modal) return;
        if (open) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            requestAnimationFrame(() => {
                modal.classList.remove('modal-hidden');
            });
        } else {
            modal.classList.add('modal-hidden');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 220);
        }
    }

    openModalBtn?.addEventListener('click', () => setModalOpen(true));
    closeModalBtn?.addEventListener('click', () => setModalOpen(false));
    cancelModalBtn?.addEventListener('click', () => setModalOpen(false));
    modal?.addEventListener('click', (e) => {
        if (e.target === modal) setModalOpen(false);
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            setModalOpen(false);
        }
    });

    // Sinkronisasi awal posisi indikator & clock
    function syncAllIndicators() {
        setActiveQuickSite(
            quickSiteButtons.find((b) => b.classList.contains('text-white'))?.dataset.siteFilter || 'all'
        );
        setActiveDirectoryTab(activeDirSite);
        setActiveDesktopNav(
            desktopNavLinks.find((l) => l.classList.contains('text-indigo-700'))?.dataset.navTarget || 'panel-absensi'
        );
        setActiveHistoryDatePill(filterDateInput?.value || '');
    }

    window.addEventListener('resize', syncAllIndicators);
    syncAllIndicators();
    updateLiveClock();
    setInterval(updateLiveClock, 1000);
    if (employeeSelect.value) {
        renderEmployeePreview(employeeSelect.value);
    }
</script>
@endpush
