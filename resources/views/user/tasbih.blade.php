@extends('layouts.user')

@section('title', 'ตัสบีห์ดิจิทัล & คำอ่านซีกิร - Tasbih Digital')

@section('content')
<div class="space-y-6">
    {{-- Top Circular Summary Cards (ดูและเข้าใจง่าย) --}}
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-3xl p-5 border border-emerald-100 shadow-sm flex items-center gap-4">
            <x-circle-gauge
                size="sm"
                :percent="$stats['today_percent']"
                :value="number_format($stats['today_total_count'])"
                color="#059669"
                track-color="#d1fae5"
                ring-id="gauge-today-ring"
                value-id="gauge-today-val"
            />
            <div class="min-w-0">
                <p class="text-xs font-bold uppercase tracking-wide text-emerald-700">ยอดซีกิรวันนี้</p>
                <p class="text-lg font-extrabold text-slate-900 mt-0.5">
                    <span id="summary-today-count">{{ number_format($stats['today_total_count']) }}</span>
                    <span class="text-xs font-semibold text-slate-500">/ {{ number_format($stats['daily_target']) }}</span>
                </p>
                <p class="text-xs text-slate-500 mt-0.5">สำเร็จแล้ว <span id="summary-today-pct" class="font-bold text-emerald-700">{{ $stats['today_percent'] }}%</span> ของเป้าวันนี้</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-amber-100 shadow-sm flex items-center gap-4">
            <x-circle-gauge
                size="sm"
                :percent="$stats['total_days_read'] > 0 ? 100 : 0"
                :value="$stats['total_days_read']"
                unit="วัน"
                color="#d97706"
                track-color="#fef3c7"
                ring-id="gauge-days-ring"
                value-id="gauge-days-val"
            />
            <div class="min-w-0">
                <p class="text-xs font-bold uppercase tracking-wide text-amber-700">วันนี้อ่านไปแล้วกี่วัน</p>
                <p class="text-lg font-extrabold text-slate-900 mt-0.5">
                    อ่านแล้ว <span id="summary-total-days">{{ $stats['total_days_read'] }}</span> วัน
                </p>
                <p class="text-xs text-slate-500 mt-0.5">
                    ต่อเนื่อง <span id="summary-streak" class="font-bold text-amber-700">{{ $stats['current_streak'] }}</span> วัน
                    <span id="summary-read-today-badge" class="ml-1 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold {{ $stats['read_today'] ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                        {{ $stats['read_today'] ? 'วันนี้อ่านแล้ว ✓' : 'รอเริ่มวันนี้' }}
                    </span>
                </p>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-teal-100 shadow-sm flex items-center gap-4">
            <x-circle-gauge
                size="sm"
                :percent="$stats['weekly_days_percent']"
                :value="$stats['weekly_active_days'] . '/7'"
                unit="วัน"
                color="#0d9488"
                track-color="#ccfbf1"
                ring-id="gauge-week-ring"
                value-id="gauge-week-val"
            />
            <div class="min-w-0">
                <p class="text-xs font-bold uppercase tracking-wide text-teal-700">สัปดาห์นี้</p>
                <p class="text-lg font-extrabold text-slate-900 mt-0.5">
                    <span id="summary-week-count">{{ number_format($stats['weekly_total_count']) }}</span> ครั้ง
                </p>
                <a href="{{ route('user.dashboard') }}" class="text-xs font-semibold text-teal-700 hover:underline mt-0.5 inline-block">
                    ดูแดชบอร์ดรายสัปดาห์ &rarr;
                </a>
            </div>
        </div>
    </section>

    {{-- Main Two-Column Tasbih Workspace --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Left / Main Interactive Tasbih Counter --}}
        <section class="lg:col-span-7 bg-white rounded-3xl border border-emerald-100 shadow-lg shadow-emerald-950/5 p-6 sm:p-8 flex flex-col items-center text-center">
            <div class="w-full flex items-center justify-between gap-2 mb-4">
                <span id="active-dhikr-title" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold border border-emerald-200">
                    {{ $dhikrs->first()?->title_th ?? 'เลือกบทซีกิร' }}
                </span>

                <div class="flex items-center gap-2">
                    <button type="button" id="sound-toggle-btn" onclick="toggleSound()"
                            class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 transition cursor-pointer">
                        เสียง: เปิด
                    </button>
                </div>
            </div>

            {{-- คำอ่านในซีกิร (Arabic + Thai Reading + Meaning) --}}
            <div class="w-full rounded-3xl bg-gradient-to-br from-emerald-50/90 via-teal-50/50 to-amber-50/40 border border-emerald-100 px-5 py-6 mb-6">
                <p id="active-arabic" class="font-arabic text-3xl sm:text-4xl font-bold text-slate-900 mb-3" dir="rtl">
                    {{ $dhikrs->first()?->arabic_text }}
                </p>
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-700 mb-1">คำอ่านซีกิร</p>
                <p id="active-translit" class="text-xl sm:text-2xl font-extrabold text-emerald-900">
                    {{ $dhikrs->first()?->transliteration }}
                </p>
                <p id="active-meaning" class="mt-2 text-sm text-slate-600 leading-relaxed">
                    “{{ $dhikrs->first()?->meaning_th }}”
                </p>
            </div>

            {{-- Big Circular Tasbih Ring + Tap Button --}}
            @php
                $firstDhikr = $dhikrs->first();
                $firstCount = $firstDhikr ? ($stats['today_logs_by_dhikr'][$firstDhikr->id]['count'] ?? 0) : 0;
                $firstTarget = max(1, $firstDhikr?->recommended_target ?? 33);
                $firstInRound = $firstCount % $firstTarget;
                $firstRounds = intdiv($firstCount, $firstTarget);
                if ($firstCount > 0 && $firstInRound === 0) {
                    $firstInRound = $firstTarget;
                }
                $firstPct = min(100, (int) round(($firstInRound / $firstTarget) * 100));
                $r = 104;
                $circ = round(2 * M_PI * $r, 2);
                $offset = round($circ * (1 - $firstPct / 100), 2);
            @endphp

            <div class="relative w-64 h-64 sm:w-72 sm:h-72 flex items-center justify-center my-2">
                <svg class="w-full h-full -rotate-90 pointer-events-none" viewBox="0 0 240 240">
                    <circle cx="120" cy="120" r="{{ $r }}" fill="none" stroke="#e2f2eb" stroke-width="14"/>
                    <circle id="tasbih-progress-ring"
                            cx="120" cy="120" r="{{ $r }}"
                            fill="none"
                            stroke="url(#tasbihGrad)"
                            stroke-width="14"
                            stroke-linecap="round"
                            stroke-dasharray="{{ $circ }}"
                            stroke-dashoffset="{{ $offset }}"
                            data-circumference="{{ $circ }}"
                            class="transition-all duration-300 ease-out"/>
                    <defs>
                        <linearGradient id="tasbihGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#059669"/>
                            <stop offset="100%" stop-color="#0d9488"/>
                        </linearGradient>
                    </defs>
                </svg>

                <div id="ripple-container" class="absolute inset-6 rounded-full pointer-events-none"></div>

                <button type="button" id="tasbih-tap-btn" onclick="tapTasbih(1)"
                        class="tasbih-pulse absolute inset-7 rounded-full bg-gradient-to-br from-emerald-600 via-emerald-600 to-teal-700 hover:from-emerald-500 hover:to-teal-600 text-white shadow-2xl shadow-emerald-600/30 flex flex-col items-center justify-center cursor-pointer select-none focus:outline-none focus:ring-4 focus:ring-emerald-300">
                    <span class="text-xs font-semibold text-emerald-100 uppercase tracking-widest">แตะเพื่ออ่าน +1</span>
                    <span id="tasbih-round-count" class="text-5xl sm:text-6xl font-extrabold tracking-tight my-1">{{ $firstInRound }}</span>
                    <span class="text-xs font-bold px-3 py-0.5 rounded-full bg-white/20 text-white">
                        เป้า/รอบ <span id="tasbih-round-target">{{ $firstTarget }}</span>
                    </span>
                </button>
            </div>

            {{-- Round & Today Stats under Button --}}
            <div class="mt-4 grid grid-cols-2 gap-3 w-full max-w-sm">
                <div class="rounded-2xl bg-slate-50 border border-slate-100 px-4 py-2.5">
                    <p class="text-[11px] font-semibold text-slate-500">รวมบทนี้วันนี้</p>
                    <p id="tasbih-dhikr-today" class="text-xl font-extrabold text-slate-900">{{ number_format($firstCount) }}</p>
                </div>
                <div class="rounded-2xl bg-amber-50/70 border border-amber-100 px-4 py-2.5">
                    <p class="text-[11px] font-semibold text-amber-700">จบรอบแล้ว</p>
                    <p class="text-xl font-extrabold text-amber-800"><span id="tasbih-rounds">{{ $firstRounds }}</span> รอบ</p>
                </div>
            </div>

            {{-- Action Controls --}}
            <div class="mt-5 flex flex-wrap items-center justify-center gap-2.5 w-full">
                <button type="button" onclick="undoTasbih()"
                        class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition cursor-pointer">
                    ย้อนกลับ -1
                </button>
                <button type="button" onclick="resetCurrentDhikr()"
                        class="px-4 py-2 rounded-xl border border-rose-200 bg-rose-50/70 hover:bg-rose-100 text-xs font-bold text-rose-700 transition cursor-pointer">
                    รีเซ็ตบทนี้วันนี้
                </button>
            </div>
        </section>

        {{-- Right / Dhikr Selector List --}}
        <aside class="lg:col-span-5 bg-white rounded-3xl border border-emerald-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-extrabold text-slate-900">คำอ่านซีกิร</h2>
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">{{ $dhikrs->count() }} บท</span>
            </div>

            <div class="space-y-2 max-h-[420px] overflow-y-auto pr-1" id="dhikr-list">
                @foreach ($dhikrs as $index => $dhikr)
                    @php
                        $dCount = $stats['today_logs_by_dhikr'][$dhikr->id]['count'] ?? 0;
                    @endphp
                    <button type="button"
                            onclick="selectDhikr({{ $dhikr->id }})"
                            id="dhikr-card-{{ $dhikr->id }}"
                            class="w-full text-left rounded-2xl p-3.5 border transition cursor-pointer {{ $index === 0 ? 'bg-emerald-50/90 border-emerald-400 ring-2 ring-emerald-500/15' : 'bg-white border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30' }}">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-slate-900 truncate">{{ $dhikr->title_th }}</p>
                                <p class="text-xs font-semibold text-emerald-700 mt-0.5">{{ $dhikr->transliteration }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-1">{{ $dhikr->meaning_th }}</p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="font-arabic text-lg font-bold text-slate-800 leading-none" dir="rtl">{{ $dhikr->arabic_text }}</p>
                                <span id="dhikr-badge-{{ $dhikr->id }}"
                                      class="mt-1.5 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold {{ $dCount > 0 ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600' }}">
                                    วันนี้: {{ number_format($dCount) }}
                                </span>
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>
        </aside>
    </div>
</div>

@php
    $dhikrsJson = $dhikrs->mapWithKeys(fn ($d) => [
        $d->id => [
            'id' => $d->id,
            'title_th' => $d->title_th,
            'arabic_text' => $d->arabic_text,
            'transliteration' => $d->transliteration,
            'meaning_th' => $d->meaning_th,
            'recommended_target' => $d->recommended_target,
            'today_count' => $stats['today_logs_by_dhikr'][$d->id]['count'] ?? 0,
        ],
    ]);
@endphp

@push('scripts')
<script>
const DHIKRS = @json($dhikrsJson);
let activeDhikrId = {{ $dhikrs->first()?->id ?? 'null' }};
let soundEnabled = true;
let audioCtx = null;

function playClickSound(isRoundComplete = false) {
    if (!soundEnabled) return;
    try {
        if (!audioCtx) {
            audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        }
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.type = isRoundComplete ? 'triangle' : 'sine';
        osc.frequency.setValueAtTime(isRoundComplete ? 880 : 560, audioCtx.currentTime);
        gain.gain.setValueAtTime(isRoundComplete ? 0.14 : 0.08, audioCtx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + (isRoundComplete ? 0.25 : 0.07));
        osc.connect(gain);
        gain.connect(audioCtx.destination);
        osc.start();
        osc.stop(audioCtx.currentTime + (isRoundComplete ? 0.25 : 0.07));
    } catch (e) {}
}

function toggleSound() {
    soundEnabled = !soundEnabled;
    const btn = document.getElementById('sound-toggle-btn');
    btn.textContent = soundEnabled ? 'เสียง: เปิด' : 'เสียง: ปิด';
}

function spawnRipple() {
    const container = document.getElementById('ripple-container');
    if (!container) return;
    const el = document.createElement('div');
    el.className = 'absolute inset-0 rounded-full border-2 border-emerald-400 animate-tasbih-ripple';
    container.appendChild(el);
    setTimeout(() => el.remove(), 550);
}

function updateGaugeCircle(ringId, valueId, pct, displayValue) {
    const ring = document.getElementById(ringId);
    if (ring) {
        const circ = parseFloat(ring.dataset.circumference || '213.63');
        const clamped = Math.max(0, Math.min(100, pct));
        ring.style.strokeDashoffset = (circ * (1 - clamped / 100)).toFixed(2);
    }
    if (valueId && displayValue !== undefined) {
        const valEl = document.getElementById(valueId);
        if (valEl) valEl.textContent = displayValue;
    }
}

function renderActiveDhikr() {
    if (!activeDhikrId || !DHIKRS[activeDhikrId]) return;
    const d = DHIKRS[activeDhikrId];
    const target = Math.max(1, d.recommended_target || 33);
    const count = d.today_count || 0;
    const rounds = Math.floor(count / target);
    let inRound = count % target;
    if (count > 0 && inRound === 0) inRound = target;
    const pct = Math.min(100, Math.round((inRound / target) * 100));

    document.getElementById('active-dhikr-title').textContent = d.title_th;
    document.getElementById('active-arabic').textContent = d.arabic_text;
    document.getElementById('active-translit').textContent = d.transliteration;
    document.getElementById('active-meaning').textContent = '“' + d.meaning_th + '”';
    document.getElementById('tasbih-round-count').textContent = inRound;
    document.getElementById('tasbih-round-target').textContent = target;
    document.getElementById('tasbih-dhikr-today').textContent = count.toLocaleString();
    document.getElementById('tasbih-rounds').textContent = rounds;

    const ring = document.getElementById('tasbih-progress-ring');
    const circ = parseFloat(ring.dataset.circumference);
    ring.style.strokeDashoffset = (circ * (1 - pct / 100)).toFixed(2);

    const badge = document.getElementById('dhikr-badge-' + d.id);
    if (badge) {
        badge.textContent = 'วันนี้: ' + count.toLocaleString();
        badge.className = count > 0
            ? 'mt-1.5 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-600 text-white'
            : 'mt-1.5 inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600';
    }
}

function selectDhikr(id) {
    activeDhikrId = id;
    Object.keys(DHIKRS).forEach((key) => {
        const card = document.getElementById('dhikr-card-' + key);
        if (!card) return;
        if (Number(key) === Number(id)) {
            card.className = 'w-full text-left rounded-2xl p-3.5 border transition cursor-pointer bg-emerald-50/90 border-emerald-400 ring-2 ring-emerald-500/15';
        } else {
            card.className = 'w-full text-left rounded-2xl p-3.5 border transition cursor-pointer bg-white border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30';
        }
    });
    renderActiveDhikr();
}

function applyServerStats(stats) {
    if (!stats) return;
    document.getElementById('summary-today-count').textContent = Number(stats.today_total_count).toLocaleString();
    document.getElementById('summary-today-pct').textContent = stats.today_percent + '%';
    document.getElementById('summary-total-days').textContent = stats.total_days_read;
    document.getElementById('summary-streak').textContent = stats.current_streak;
    document.getElementById('summary-week-count').textContent = Number(stats.weekly_total_count).toLocaleString();

    const badge = document.getElementById('summary-read-today-badge');
    if (badge) {
        badge.textContent = stats.read_today ? 'วันนี้อ่านแล้ว ✓' : 'รอเริ่มวันนี้';
        badge.className = stats.read_today
            ? 'ml-1 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700'
            : 'ml-1 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500';
    }

    updateGaugeCircle('gauge-today-ring', 'gauge-today-val', stats.today_percent, Number(stats.today_total_count).toLocaleString());
    updateGaugeCircle('gauge-days-ring', 'gauge-days-val', stats.total_days_read > 0 ? 100 : 0, stats.total_days_read);
    updateGaugeCircle('gauge-week-ring', 'gauge-week-val', stats.weekly_days_percent, stats.weekly_active_days + '/7');
}

async function tapTasbih(step = 1) {
    if (!activeDhikrId) return;
    const d = DHIKRS[activeDhikrId];
    d.today_count = (d.today_count || 0) + step;
    const target = Math.max(1, d.recommended_target || 33);
    const completedRound = d.today_count % target === 0;

    playClickSound(completedRound);
    spawnRipple();
    if (navigator.vibrate) {
        navigator.vibrate(completedRound ? [35, 30, 35] : 15);
    }
    renderActiveDhikr();

    try {
        const res = await fetch('{{ route("user.tasbih.count") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ dhikr_id: activeDhikrId, step }),
        });
        if (res.ok) {
            const data = await res.json();
            d.today_count = data.dhikr_count;
            renderActiveDhikr();
            applyServerStats(data.stats);
        }
    } catch (err) {
        console.error(err);
    }
}

async function undoTasbih() {
    if (!activeDhikrId) return;
    const d = DHIKRS[activeDhikrId];
    if ((d.today_count || 0) <= 0) return;
    d.today_count = Math.max(0, d.today_count - 1);
    renderActiveDhikr();

    try {
        const res = await fetch('{{ route("user.tasbih.undo") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ dhikr_id: activeDhikrId }),
        });
        if (res.ok) {
            const data = await res.json();
            d.today_count = data.dhikr_count;
            renderActiveDhikr();
            applyServerStats(data.stats);
        }
    } catch (err) {
        console.error(err);
    }
}

async function resetCurrentDhikr() {
    if (!activeDhikrId) return;
    if (!confirm('ต้องการรีเซ็ตยอดนับวันนี้ของบทซีกิรนี้ใช่หรือไม่?')) return;

    const d = DHIKRS[activeDhikrId];
    try {
        const res = await fetch('{{ route("user.tasbih.reset") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ dhikr_id: activeDhikrId }),
        });
        if (res.ok) {
            const data = await res.json();
            d.today_count = data.dhikr_count;
            renderActiveDhikr();
            applyServerStats(data.stats);
        }
    } catch (err) {
        console.error(err);
    }
}

document.addEventListener('keydown', function (e) {
    if (e.code === 'Space' && !['INPUT', 'TEXTAREA', 'SELECT', 'BUTTON'].includes(document.activeElement.tagName)) {
        e.preventDefault();
        tapTasbih(1);
    }
});
</script>
@endpush
@endsection
