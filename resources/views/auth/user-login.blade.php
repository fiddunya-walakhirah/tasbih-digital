@extends('layouts.app')

@section('title', 'ตัสบีห์ดิจิทัล')

@section('body')
<div class="min-h-screen bg-gradient-to-br from-emerald-50 via-[#f4faf7] to-white flex flex-col justify-center py-10 px-4 sm:px-6">
    <div class="max-w-sm w-full mx-auto">
        <div class="text-center mb-7">
            <div class="w-16 h-16 mx-auto rounded-3xl bg-gradient-to-br from-emerald-600 to-teal-700 text-white flex items-center justify-center shadow-lg shadow-emerald-600/20 mb-4">
                <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="8" stroke-dasharray="3 3"/>
                    <circle cx="12" cy="4" r="1.5" fill="currentColor"/>
                    <circle cx="19" cy="9" r="1.3" fill="currentColor"/>
                    <circle cx="17" cy="18" r="1.3" fill="currentColor"/>
                    <circle cx="7" cy="18" r="1.3" fill="currentColor"/>
                    <circle cx="5" cy="9" r="1.3" fill="currentColor"/>
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900">ตัสบีห์ดิจิทัล</h1>
        </div>

        <div class="bg-white rounded-3xl shadow-xl shadow-emerald-950/5 border border-emerald-100 p-6 sm:p-8">
            @if ($errors->any())
                <div class="mb-4 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('user.enter') }}" autocomplete="off" class="space-y-4">
                @csrf

                <div>
                    <label for="access-code" class="block text-sm font-bold text-slate-700 mb-2">
                        รหัสเข้าใช้งาน (อย่างน้อย 8 ตัว)
                    </label>
                    <div class="relative">
                        <input id="access-code"
                               name="access_code"
                               type="password"
                               minlength="8"
                               required
                               autofocus
                               autocomplete="new-password"
                               placeholder="กรอกรหัสอย่างน้อย 8 ตัว"
                               class="w-full rounded-2xl border border-slate-200 px-4 py-3.5 pr-16 text-base tracking-wider focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/15 outline-none transition">
                        <button type="button" onclick="toggleAccessCode()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-500 hover:text-emerald-700 px-2 py-1 cursor-pointer">
                            แสดง
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold text-base shadow-md shadow-emerald-600/20 transition cursor-pointer">
                    เข้าใช้งาน
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-slate-100 text-center">
                <a href="{{ route('admin.login') }}" class="text-xs font-semibold text-slate-400 hover:text-emerald-700 transition">
                    แอดมิน
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleAccessCode() {
    const el = document.getElementById('access-code');
    if (el) el.type = el.type === 'password' ? 'text' : 'password';
}
</script>
@endpush
@endsection
