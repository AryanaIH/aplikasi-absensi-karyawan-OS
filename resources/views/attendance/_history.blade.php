@if ($attendances->isEmpty())
    <div class="animate-card-swap rounded-2xl border border-dashed border-slate-300 bg-slate-50/70 px-4 py-12 text-center dark:border-slate-700 dark:bg-slate-800/40">
        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-200/70 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
        </div>
        <p class="text-sm font-bold text-slate-700 dark:text-slate-200">Belum ada data absensi yang cocok.</p>
        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Ubah filter tanggal atau site, atau lakukan absen masuk terlebih dahulu.</p>
    </div>
@else
    {{-- Tampilan Tabel Desktop & Tablet --}}
    <div class="animate-card-swap hidden overflow-x-auto md:block">
        <table class="w-full border-collapse text-left text-sm">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:border-slate-800 dark:bg-slate-800/80 dark:text-slate-400">
                    <th class="rounded-l-xl px-4 py-3">Karyawan</th>
                    <th class="px-4 py-3">Site Penempatan</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Jam Masuk</th>
                    <th class="px-4 py-3">Jam Pulang</th>
                    <th class="px-4 py-3">Durasi</th>
                    <th class="rounded-r-xl px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach ($attendances as $item)
                    @php
                        $initials = collect(explode(' ', $item->employee->full_name))
                            ->filter()
                            ->take(2)
                            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                            ->implode('');
                    @endphp
                    <tr class="transition hover:bg-slate-50/90 dark:hover:bg-slate-800/50">
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-xs font-extrabold text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300">
                                    {{ $initials }}
                                </span>
                                <div>
                                    <div class="font-semibold text-slate-900 dark:text-slate-100">{{ $item->employee->full_name }}</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400">
                                        <span class="font-mono font-semibold text-slate-600 dark:text-slate-300">{{ $item->employee->employee_code }}</span>
                                        &bull; {{ $item->employee->position }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="text-xs font-semibold text-slate-800 dark:text-slate-200">{{ $item->site->name }}</div>
                            <div class="font-mono text-[11px] text-slate-400 dark:text-slate-500">{{ $item->site->code }}</div>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-xs font-semibold text-slate-700 dark:text-slate-300">
                            {{ $item->attendance_date->locale('id')->translatedFormat('D, d M Y') }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5">
                            @if ($item->clock_in_at)
                                <span class="inline-flex rounded-lg bg-emerald-50 px-2.5 py-1 font-mono text-xs font-bold text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300">
                                    {{ $item->clock_in_at->format('H:i') }}
                                </span>
                            @else
                                <span class="text-slate-400 dark:text-slate-500">-</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5">
                            @if ($item->clock_out_at)
                                <span class="inline-flex rounded-lg bg-amber-50 px-2.5 py-1 font-mono text-xs font-bold text-amber-700 dark:bg-amber-950/70 dark:text-amber-300">
                                    {{ $item->clock_out_at->format('H:i') }}
                                </span>
                            @else
                                <span class="text-xs text-slate-400 dark:text-slate-500">Belum pulang</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-xs font-semibold text-slate-600 dark:text-slate-300">
                            {{ $item->workDuration() ?? '-' }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5">
                            @if ($item->clock_in_at && $item->clock_out_at)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-bold text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300">
                                    <span class="h-1.5 w-1.5 rounded-full bg-indigo-600 dark:bg-indigo-400"></span>
                                    Selesai
                                </span>
                            @elseif ($item->clock_in_at)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-700 dark:bg-amber-950/70 dark:text-amber-300">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500 dark:bg-amber-400"></span>
                                    Sedang Bertugas
                                </span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Tampilan Kartu Responsif Ponsel --}}
    <div class="animate-card-swap space-y-3 md:hidden">
        @foreach ($attendances as $item)
            <article class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 dark:border-slate-700/80 dark:bg-slate-800/50">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <div class="text-sm font-bold text-slate-900 dark:text-slate-100">{{ $item->employee->full_name }}</div>
                        <div class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                            <span class="font-mono font-semibold text-slate-600 dark:text-slate-300">{{ $item->employee->employee_code }}</span>
                            &bull; {{ $item->employee->position }}
                        </div>
                    </div>
                    @if ($item->clock_in_at && $item->clock_out_at)
                        <span class="shrink-0 rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-bold text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300">
                            Selesai
                        </span>
                    @elseif ($item->clock_in_at)
                        <span class="shrink-0 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-bold text-amber-700 dark:bg-amber-950/70 dark:text-amber-300">
                            Bertugas
                        </span>
                    @endif
                </div>

                <div class="mt-2 inline-flex items-center gap-1.5 rounded-lg bg-white px-2.5 py-1 text-xs font-medium text-slate-700 ring-1 ring-slate-200/80 dark:bg-slate-900 dark:text-slate-200 dark:ring-slate-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                    {{ $item->site->name }}
                </div>

                <div class="mt-3 grid grid-cols-3 gap-2 rounded-xl border border-slate-200 bg-white p-2.5 text-center text-xs dark:border-slate-700 dark:bg-slate-900">
                    <div>
                        <div class="text-[11px] text-slate-400 dark:text-slate-500">Tanggal</div>
                        <div class="mt-0.5 font-semibold text-slate-800 dark:text-slate-200">
                            {{ $item->attendance_date->format('d/m/Y') }}
                        </div>
                    </div>
                    <div>
                        <div class="text-[11px] text-slate-400 dark:text-slate-500">Masuk</div>
                        <div class="mt-0.5 font-mono font-bold text-emerald-700 dark:text-emerald-400">
                            {{ $item->clock_in_at ? $item->clock_in_at->format('H:i') : '-' }}
                        </div>
                    </div>
                    <div>
                        <div class="text-[11px] text-slate-400 dark:text-slate-500">Pulang</div>
                        <div class="mt-0.5 font-mono font-bold text-amber-700 dark:text-amber-400">
                            {{ $item->clock_out_at ? $item->clock_out_at->format('H:i') : '-' }}
                        </div>
                    </div>
                </div>

                @if ($item->workDuration())
                    <div class="mt-2 text-right text-[11px] font-semibold text-slate-500 dark:text-slate-400">
                        Durasi kerja: {{ $item->workDuration() }}
                    </div>
                @endif
            </article>
        @endforeach
    </div>

    @if ($attendances->hasPages())
        <div class="mt-5 border-t border-slate-200 pt-4 dark:border-slate-800">
            {{ $attendances->links() }}
        </div>
    @endif
@endif
