@extends('layouts.app')

@section('body')
<div class="min-h-screen flex flex-col bg-gradient-to-b from-emerald-50/70 via-[#f4faf7] to-white pb-20 md:pb-8">
    {{-- Top Navigation --}}
    <header class="sticky top-0 z-30 backdrop-blur-md bg-white/85 border-b border-emerald-100">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('user.tasbih') }}" class="flex items-center gap-2.5 group">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-700 text-white flex items-center justify-center shadow-sm shadow-emerald-600/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="8" stroke-dasharray="3 3"/>
                        <circle cx="12" cy="4" r="1.6" fill="currentColor"/>
                        <circle cx="19" cy="9" r="1.4" fill="currentColor"/>
                        <circle cx="17" cy="18" r="1.4" fill="currentColor"/>
                        <circle cx="7" cy="18" r="1.4" fill="currentColor"/>
                        <circle cx="5" cy="9" r="1.4" fill="currentColor"/>
                    </svg>
                </div>
                <div>
                    <p class="text-base font-extrabold text-slate-900 leading-tight">ตัสบีห์ดิจิทัล</p>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-1.5 bg-emerald-50/80 p-1 rounded-xl border border-emerald-100">
                <a href="{{ route('user.tasbih') }}"
                   class="px-4 py-1.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('user.tasbih') ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600 hover:text-emerald-700' }}">
                    นับซีกิร (ตัสบีห์)
                </a>
                <a href="{{ route('user.dashboard') }}"
                   class="px-4 py-1.5 rounded-lg text-sm font-semibold transition {{ request()->routeIs('user.dashboard') ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600 hover:text-emerald-700' }}">
                    แดชบอร์ดรายสัปดาห์
                </a>
            </nav>

            <div class="flex items-center gap-2.5">
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100/80 text-slate-700 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>{{ auth()->user()->name }}</span>
                </div>
                <form method="POST" action="{{ route('user.logout') }}">
                    @csrf
                    <button type="submit"
                            class="px-3 py-1.5 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 border border-rose-200/70 transition cursor-pointer">
                        ออกจากระบบ
                    </button>
                </form>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 py-6">
        @if (session('status'))
            <div class="mb-5 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800 flex items-center gap-2.5">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Mobile Bottom Navigation --}}
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur-md border-t border-emerald-100 px-4 py-2 flex items-center justify-around">
        <a href="{{ route('user.tasbih') }}"
           class="flex flex-col items-center gap-0.5 px-4 py-1 rounded-xl {{ request()->routeIs('user.tasbih') ? 'text-emerald-700 font-bold bg-emerald-50' : 'text-slate-500' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="8"/>
                <circle cx="12" cy="12" r="3" fill="currentColor"/>
            </svg>
            <span class="text-xs">นับซีกิร</span>
        </a>
        <a href="{{ route('user.dashboard') }}"
           class="flex flex-col items-center gap-0.5 px-4 py-1 rounded-xl {{ request()->routeIs('user.dashboard') ? 'text-emerald-700 font-bold bg-emerald-50' : 'text-slate-500' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z"/>
            </svg>
            <span class="text-xs">แดชบอร์ดรายสัปดาห์</span>
        </a>
    </nav>
</div>
@endsection
