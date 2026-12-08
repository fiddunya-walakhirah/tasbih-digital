@extends('layouts.admin')

@section('title', 'แดชบอร์ดแอดมิน - Tasbih Digital')
@section('page-title', 'แดชบอร์ดภาพรวมระบบ')

@section('content')
<div class="space-y-6">
    {{-- 4 Circular KPI Cards (ดูง่าย สวยงาม) --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm flex flex-col items-center">
            <x-circle-gauge
                size="md"
                :percent="$stats['today_active_percent']"
                :value="$stats['customers_read_today'] . '/' . $stats['total_customers']"
                unit="คน"
                label="ลูกค้าที่อ่านซีกิรวันนี้"
                :sublabel="'ยอดอ่านวันนี้ ' . number_format($stats['today_total_dhikr']) . ' ครั้ง'"
                color="#059669"
                track-color="#d1fae5"
            />
        </div>

        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm flex flex-col items-center">
            <x-circle-gauge
                size="md"
                :percent="$stats['weekly_engagement_percent']"
                :value="$stats['customers_read_week'] . '/' . $stats['total_customers']"
                unit="คน"
                label="ลูกค้าที่อ่านสัปดาห์นี้"
                :sublabel="'ความสม่ำเสมอรายสัปดาห์'"
                color="#0d9488"
                track-color="#ccfbf1"
            />
        </div>

        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm flex flex-col items-center">
            <x-circle-gauge
                size="md"
                :percent="$stats['active_account_percent']"
                :value="$stats['active_account_count']"
                :unit="'/ ' . $stats['total_customers'] . ' บัญชี'"
                label="ลูกค้าที่เปิดใช้งาน"
                sublabel="พร้อมเข้าใช้งานระบบ"
                color="#2563eb"
                track-color="#dbeafe"
            />
        </div>

        <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm flex flex-col items-center">
            <x-circle-gauge
                size="md"
                :percent="$stats['week_total_dhikr'] > 0 ? 100 : 0"
                :value="number_format($stats['week_total_dhikr'])"
                unit="ครั้งสัปดาห์นี้"
                label="ยอดซีกิรรวมทั้งระบบ"
                :sublabel="'สะสมทั้งหมด ' . number_format($stats['all_time_total_dhikr']) . ' ครั้ง'"
                color="#d97706"
                track-color="#fef3c7"
            />
        </div>
    </section>

    {{-- Circular Breakdown & Weekly Activity Chart --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Donut Chart: บทซีกิรยอดนิยม --}}
        <section class="lg:col-span-6 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">สัดส่วนคำอ่านซีกิรยอดนิยม</h2>
                    <p class="text-xs text-slate-500">รวมยอดอ่านของลูกค้าทั้งหมดแยกตามบทซีกิร</p>
                </div>
                <a href="{{ route('admin.dhikrs.index') }}" class="text-xs font-bold text-emerald-700 hover:underline">
                    จัดการบทซีกิร &rarr;
                </a>
            </div>

            @php
                $pop = $stats['dhikr_popularity'];
                $popTotal = max(1, collect($pop)->sum('total_count'));
                $r = 68;
                $circ = 2 * M_PI * $r;
                $accum = 0;
            @endphp

            @if (count($pop) > 0)
                <div class="flex flex-col sm:flex-row items-center gap-6">
                    <div class="relative w-48 h-48 shrink-0 flex items-center justify-center">
                        <svg class="w-full h-full -rotate-90" viewBox="0 0 180 180">
                            <circle cx="90" cy="90" r="{{ $r }}" fill="none" stroke="#f1f5f9" stroke-width="24"/>
                            @foreach ($pop as $item)
                                @php
                                    $slice = $item['total_count'] / $popTotal;
                                    $dashLen = $slice * $circ;
                                    $dashOffset = -($accum * $circ);
                                    $accum += $slice;
                                @endphp
                                <circle cx="90" cy="90" r="{{ $r }}"
                                        fill="none"
                                        stroke="{{ $item['color'] }}"
                                        stroke-width="24"
                                        stroke-dasharray="{{ round($dashLen, 2) }} {{ round($circ, 2) }}"
                                        stroke-dashoffset="{{ round($dashOffset, 2) }}"/>
                            @endforeach
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="text-2xl font-extrabold text-slate-900">{{ number_format($stats['all_time_total_dhikr']) }}</span>
                            <span class="text-[11px] font-semibold text-slate-500">ครั้งทั้งหมด</span>
                        </div>
                    </div>

                    <div class="flex-1 w-full space-y-2">
                        @foreach ($pop as $item)
                            @php $pct = round(($item['total_count'] / $popTotal) * 100); @endphp
                            <div class="flex items-center justify-between gap-2 rounded-2xl bg-slate-50 px-3 py-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="w-3 h-3 rounded-full shrink-0" style="background-color: {{ $item['color'] }}"></span>
                                    <span class="text-xs font-bold text-slate-800 truncate">{{ $item['title_th'] }}</span>
                                </div>
                                <span class="text-xs font-extrabold text-slate-900 shrink-0">{{ number_format($item['total_count']) }} ({{ $pct }}%)</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <p class="text-sm text-slate-400 py-10 text-center">ยังไม่มีข้อมูลการอ่านซีกิรจากลูกค้า</p>
            @endif
        </section>

        {{-- Weekly Bar Summary --}}
        <section class="lg:col-span-6 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">สถิติซีกิรรายสัปดาห์ (ทั้งระบบ)</h2>
                    <p class="text-xs text-slate-500">ยอดรวมการนับรายวันและจำนวนลูกค้าที่เข้าอ่าน</p>
                </div>
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">{{ $stats['total_dhikrs_count'] }} บทซีกิรเปิดใช้</span>
            </div>

            @php
                $maxDayCount = max(1, collect($stats['weekly_series'])->max('total_count'));
            @endphp

            <div class="grid grid-cols-7 gap-2.5 items-end h-52 pt-4">
                @foreach ($stats['weekly_series'] as $day)
                    @php
                        $heightPct = $day['total_count'] > 0 ? max(12, round(($day['total_count'] / $maxDayCount) * 100)) : 4;
                    @endphp
                    <div class="flex flex-col items-center h-full justify-end gap-1.5">
                        <span class="text-[11px] font-bold text-slate-700">{{ number_format($day['total_count']) }}</span>
                        <div class="w-full max-w-[38px] flex-1 flex items-end">
                            <div class="w-full rounded-t-xl transition-all {{ $day['is_today'] ? 'bg-gradient-to-t from-emerald-600 to-teal-500' : 'bg-emerald-200 hover:bg-emerald-400' }}"
                                 style="height: {{ $heightPct }}%"></div>
                        </div>
                        <div class="text-center">
                            <p class="text-xs font-extrabold {{ $day['is_today'] ? 'text-emerald-700' : 'text-slate-600' }}">{{ $day['day_short'] }}</p>
                            <p class="text-[10px] text-slate-400">{{ $day['active_users'] }} คน</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- Recent Customers Quick Table --}}
    <section class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">ลูกค้าที่เข้าใช้งานล่าสุด</h2>
            </div>
            <a href="{{ route('admin.customers.index') }}"
               class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-emerald-700 text-white text-xs font-bold transition">
                จัดการลูกค้าทั้งหมด &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-xs font-bold text-slate-500">
                        <th class="pb-3 pr-4">ลูกค้า / ชื่อผู้ใช้</th>
                        <th class="pb-3 pr-4 text-right">ยอดวันนี้</th>
                        <th class="pb-3 pr-4 text-right">ยอดรวมทั้งหมด</th>
                        <th class="pb-3 pr-4">เข้าใช้งานล่าสุด</th>
                        <th class="pb-3 text-right">สถานะ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($stats['recent_customers'] as $cust)
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3 pr-4">
                                <p class="font-bold text-slate-900">{{ $cust->name }}</p>
                            </td>
                            <td class="py-3 pr-4 text-right font-bold text-emerald-700">{{ number_format($cust->today_count ?? 0) }}</td>
                            <td class="py-3 pr-4 text-right font-extrabold text-slate-900">{{ number_format($cust->total_count ?? 0) }}</td>
                            <td class="py-3 pr-4 text-xs text-slate-500">{{ $cust->last_login_at ? $cust->last_login_at->diffForHumans() : 'ยังไม่เคยเข้าใช้' }}</td>
                            <td class="py-3 text-right">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold {{ $cust->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ $cust->is_active ? 'ใช้งานอยู่' : 'ระงับ' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">ยังไม่มีลูกค้าในระบบ</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
