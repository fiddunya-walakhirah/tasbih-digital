@extends('layouts.user')

@section('title', 'แดชบอร์ดรายสัปดาห์ - Tasbih Digital')

@section('content')
<div class="space-y-6">
    {{-- Page Heading --}}
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900">แดชบอร์ดรายสัปดาห์</h1>
        <p class="text-sm text-slate-500 mt-0.5">{{ $stats['week_range_label'] }}</p>
    </div>

    {{-- 4 Big Circular Gauges (วงกลมดูและเข้าใจง่ายสำหรับทุกคน) --}}
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl p-5 border border-emerald-100 shadow-sm flex flex-col items-center">
            <x-circle-gauge
                size="md"
                :percent="$stats['today_percent']"
                :value="number_format($stats['today_total_count'])"
                :unit="'/ ' . number_format($stats['daily_target']) . ' ครั้ง'"
                label="ความคืบหน้าวันนี้"
                :sublabel="$stats['read_today'] ? 'วันนี้อ่านแล้ว ✓' : 'ยังไม่ได้เริ่มอ่านวันนี้'"
                color="#059669"
                track-color="#d1fae5"
            />
        </div>

        <div class="bg-white rounded-3xl p-5 border border-amber-100 shadow-sm flex flex-col items-center">
            <x-circle-gauge
                size="md"
                :percent="$stats['total_days_read'] > 0 ? 100 : 0"
                :value="$stats['total_days_read']"
                unit="วันทั้งหมด"
                label="วันนี้อ่านไปแล้วกี่วัน"
                :sublabel="'อ่านต่อเนื่อง ' . $stats['current_streak'] . ' วันติด'"
                color="#d97706"
                track-color="#fef3c7"
            />
        </div>

        <div class="bg-white rounded-3xl p-5 border border-teal-100 shadow-sm flex flex-col items-center">
            <x-circle-gauge
                size="md"
                :percent="$stats['weekly_days_percent']"
                :value="$stats['weekly_active_days'] . '/7'"
                unit="วันในสัปดาห์"
                label="วันอ่านประจำสัปดาห์"
                sublabel="เป้าหมายครบทั้ง 7 วัน"
                color="#0d9488"
                track-color="#ccfbf1"
            />
        </div>

        <div class="bg-white rounded-3xl p-5 border border-sky-100 shadow-sm flex flex-col items-center">
            <x-circle-gauge
                size="md"
                :percent="$stats['weekly_percent']"
                :value="number_format($stats['weekly_total_count'])"
                :unit="'/ ' . number_format($stats['weekly_target'])"
                label="ยอดรวมสัปดาห์นี้"
                :sublabel="'สะสมทั้งหมด ' . number_format($stats['total_all_time_count']) . ' ครั้ง'"
                color="#0284c7"
                track-color="#e0f2fe"
            />
        </div>
    </section>

    {{-- 7-Day Circular Tracker (วงกลม 7 วัน จันทร์ - อาทิตย์) --}}
    <section class="bg-white rounded-3xl p-6 border border-emerald-100 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">วงกลมติดตามผลรายวัน (จันทร์ - อาทิตย์)</h2>
                <p class="text-xs text-slate-500">แต่ละวงกลมแสดงความคืบหน้าเทียบเป้าหมายวันละ {{ number_format($stats['daily_target']) }} ครั้ง</p>
            </div>
            <span class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                สัปดาห์นี้อ่านแล้ว {{ $stats['weekly_active_days'] }} จาก 7 วัน
            </span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
            @foreach ($stats['weekly_days'] as $day)
                <div class="rounded-2xl p-3 border flex flex-col items-center text-center transition {{ $day['is_today'] ? 'bg-emerald-50/70 border-emerald-400 ring-2 ring-emerald-500/15' : ($day['has_read'] ? 'bg-white border-emerald-100' : 'bg-slate-50/70 border-slate-100') }}">
                    <div class="flex items-center gap-1 mb-2">
                        <span class="text-xs font-extrabold {{ $day['is_today'] ? 'text-emerald-800' : 'text-slate-700' }}">{{ $day['day_name'] }}</span>
                        @if ($day['is_today'])
                            <span class="px-1.5 py-0.5 rounded-full bg-emerald-600 text-white text-[9px] font-bold">วันนี้</span>
                        @endif
                    </div>

                    <x-circle-gauge
                        size="sm"
                        :percent="$day['percent']"
                        :value="number_format($day['count'])"
                        :color="$day['has_read'] ? ($day['percent'] >= 100 ? '#059669' : '#0d9488') : '#cbd5e1'"
                        :track-color="$day['has_read'] ? '#d1fae5' : '#e2e8f0'"
                    />

                    <p class="mt-2 text-[11px] font-semibold {{ $day['has_read'] ? 'text-emerald-700' : 'text-slate-400' }}">
                        {{ $day['day_label'] }} • {{ $day['percent'] }}%
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Circular Breakdown Chart + Target & Password Settings --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Donut Chart: สัดส่วนซีกิรสัปดาห์นี้ --}}
        <section class="lg:col-span-7 bg-white rounded-3xl p-6 border border-emerald-100 shadow-sm">
            <h2 class="text-lg font-extrabold text-slate-900">สัดส่วนคำอ่านซีกิรในสัปดาห์นี้</h2>
            <p class="text-xs text-slate-500 mb-5">แสดงสัดส่วนบทซีกิรที่ท่านอ่านในสัปดาห์ปัจจุบัน</p>

            @php
                $breakdown = $stats['dhikr_breakdown'];
                $sumWeek = max(1, collect($breakdown)->sum('total_count'));
                $donutR = 68;
                $donutCirc = 2 * M_PI * $donutR;
                $accumPct = 0;
            @endphp

            @if (count($breakdown) > 0)
                <div class="flex flex-col sm:flex-row items-center gap-6">
                    <div class="relative w-48 h-48 shrink-0 flex items-center justify-center">
                        <svg class="w-full h-full -rotate-90" viewBox="0 0 180 180">
                            <circle cx="90" cy="90" r="{{ $donutR }}" fill="none" stroke="#f1f5f9" stroke-width="24"/>
                            @foreach ($breakdown as $item)
                                @php
                                    $slicePct = $item['total_count'] / $sumWeek;
                                    $dashLen = $slicePct * $donutCirc;
                                    $dashOffset = -($accumPct * $donutCirc);
                                    $accumPct += $slicePct;
                                @endphp
                                <circle cx="90" cy="90" r="{{ $donutR }}"
                                        fill="none"
                                        stroke="{{ $item['color'] }}"
                                        stroke-width="24"
                                        stroke-dasharray="{{ round($dashLen, 2) }} {{ round($donutCirc, 2) }}"
                                        stroke-dashoffset="{{ round($dashOffset, 2) }}"/>
                            @endforeach
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="text-2xl font-extrabold text-slate-900">{{ number_format($stats['weekly_total_count']) }}</span>
                            <span class="text-[11px] font-semibold text-slate-500">ครั้งสัปดาห์นี้</span>
                        </div>
                    </div>

                    <div class="flex-1 w-full space-y-2 max-h-56 overflow-y-auto pr-1">
                        @foreach ($breakdown as $item)
                            @php
                                $share = round(($item['total_count'] / $sumWeek) * 100);
                            @endphp
                            <div class="flex items-center justify-between gap-3 rounded-2xl bg-slate-50 px-3.5 py-2.5">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="w-3 h-3 rounded-full shrink-0" style="background-color: {{ $item['color'] }}"></span>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-800 truncate">{{ $item['title_th'] }}</p>
                                        <p class="text-[11px] text-slate-500 truncate">{{ $item['transliteration'] }}</p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-sm font-extrabold text-slate-900">{{ number_format($item['total_count']) }}</p>
                                    <p class="text-[10px] font-bold text-slate-500">{{ $share }}%</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="rounded-2xl bg-slate-50 border border-dashed border-slate-200 p-8 text-center">
                    <p class="text-sm font-semibold text-slate-600">ยังไม่มีข้อมูลซีกิรในสัปดาห์นี้</p>
                    <p class="text-xs text-slate-400 mt-1">เริ่มต้นกดนับตัสบีห์เพื่อดูสัดส่วนวงกลมของคุณที่นี่</p>
                </div>
            @endif
        </section>

        {{-- Settings Card: เป้าหมายรายวัน & เปลี่ยนรหัสผ่าน --}}
        <section class="lg:col-span-5 space-y-5">
            <div class="bg-white rounded-3xl p-6 border border-emerald-100 shadow-sm">
                <h2 class="text-base font-extrabold text-slate-900 mb-3">เป้าหมายต่อวัน</h2>
                <form method="POST" action="{{ route('user.target.update') }}" class="flex items-center gap-2.5">
                    @csrf
                    <input type="number" name="daily_target" min="10" max="5000" value="{{ $user->daily_target }}" required
                           class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm font-bold focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/15 outline-none">
                    <button type="submit"
                            class="shrink-0 px-5 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition cursor-pointer">
                        บันทึก
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
                <h2 class="text-base font-extrabold text-slate-900 mb-3">เปลี่ยนรหัสเข้าใช้งาน</h2>
                <form method="POST" action="{{ route('user.password.update') }}" class="space-y-3">
                    @csrf
                    <input type="password" name="current_password" required placeholder="รหัสผ่านเดิม"
                           class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/15 outline-none">
                    <input type="password" name="new_password" minlength="8" required placeholder="รหัสผ่านใหม่ (อย่างน้อย 8 ตัว)"
                           class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/15 outline-none">
                    <button type="submit"
                            class="w-full py-2.5 rounded-2xl bg-slate-800 hover:bg-slate-900 text-white text-sm font-bold transition cursor-pointer">
                        อัปเดตรหัสผ่าน
                    </button>
                </form>
            </div>
        </section>
    </div>

    {{-- Recent Reading History --}}
    <section class="bg-white rounded-3xl p-6 border border-emerald-100 shadow-sm">
        <h2 class="text-base font-extrabold text-slate-900 mb-3">ประวัติการอ่านซีกิรล่าสุด</h2>
        <div class="overflow-auto max-h-72">
            <table class="w-full text-left text-sm">
                <thead class="sticky top-0 bg-white">
                    <tr class="border-b border-slate-100 text-xs font-bold text-slate-500 uppercase">
                        <th class="pb-3 pr-4">วันที่</th>
                        <th class="pb-3 pr-4">บทซีกิร</th>
                        <th class="pb-3 pr-4">คำอ่าน</th>
                        <th class="pb-3 pr-4 text-right">จำนวนครั้ง</th>
                        <th class="pb-3 text-right">จำนวนรอบ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentLogs as $log)
                        <tr class="hover:bg-emerald-50/30">
                            <td class="py-3 pr-4 font-semibold text-slate-700 whitespace-nowrap">{{ $log->log_date->format('d/m/Y') }}</td>
                            <td class="py-3 pr-4 font-bold text-slate-900">{{ $log->dhikr?->title_th ?? '-' }}</td>
                            <td class="py-3 pr-4 text-emerald-700 font-medium">{{ $log->dhikr?->transliteration ?? '-' }}</td>
                            <td class="py-3 pr-4 text-right font-extrabold text-slate-900">{{ number_format($log->count) }}</td>
                            <td class="py-3 text-right font-semibold text-amber-700">{{ number_format($log->rounds_completed) }} รอบ</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-400">ยังไม่มีประวัติการอ่านซีกิร</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
