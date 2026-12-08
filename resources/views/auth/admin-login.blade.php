@extends('layouts.app')

@section('title', 'เข้าสู่ระบบแอดมิน - Tasbih Digital')

@section('body')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-emerald-950 flex flex-col justify-center py-10 px-4 sm:px-6">
    <div class="max-w-sm w-full mx-auto">
        <div class="text-center mb-7">
            <div class="w-16 h-16 mx-auto rounded-3xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center shadow-lg shadow-emerald-500/30 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold text-white">เข้าสู่ระบบแอดมิน</h1>
        </div>

        <div class="bg-white rounded-3xl shadow-2xl p-6 sm:p-8">
            @if ($errors->any())
                <div class="mb-4 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="admin-email" class="block text-sm font-bold text-slate-700 mb-1.5">อีเมล</label>
                    <input id="admin-email" name="email" type="email" value="{{ old('email') }}" required autofocus
                           placeholder="กรอกอีเมลแอดมิน"
                           class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/15 outline-none transition">
                </div>

                <div>
                    <label for="admin-password" class="block text-sm font-bold text-slate-700 mb-1.5">รหัสผ่าน</label>
                    <input id="admin-password" name="password" type="password" required
                           placeholder="กรอกรหัสผ่าน"
                           class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/15 outline-none transition">
                </div>

                <button type="submit"
                        class="w-full py-3.5 rounded-2xl bg-slate-900 hover:bg-emerald-700 text-white font-bold text-sm shadow-md transition cursor-pointer">
                    เข้าสู่ระบบ
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-slate-100 text-center">
                <a href="{{ route('user.login') }}" class="text-xs font-semibold text-emerald-700 hover:underline">
                    &larr; กลับหน้าผู้ใช้งาน
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
