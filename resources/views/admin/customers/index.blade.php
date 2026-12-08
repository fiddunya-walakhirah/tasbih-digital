@extends('layouts.admin')

@section('title', 'จัดการลูกค้าและรีเซ็ตรหัสผ่าน - Tasbih Digital')
@section('page-title', 'ลูกค้าที่เข้าใช้งาน & รีเซ็ตรหัสผ่าน')

@section('content')
<div class="space-y-6">
    @if (session('reset_success'))
        @php $rs = session('reset_success'); @endphp
        <div class="rounded-3xl bg-amber-50 border-2 border-amber-300 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-sm font-extrabold text-amber-900">รีเซ็ตรหัสผ่านสำเร็จ</p>
                <p class="text-sm text-amber-800 mt-0.5">ลูกค้า: <strong>{{ $rs['name'] }}</strong></p>
            </div>
            <div class="rounded-2xl bg-white border border-amber-200 px-4 py-2.5 text-center">
                <p class="text-[11px] font-semibold text-slate-500">รหัสเข้าใช้งานใหม่</p>
                <p class="text-xl font-extrabold tracking-wider text-emerald-700">{{ $rs['new_password'] }}</p>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <form method="GET" action="{{ route('admin.customers.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1">
            <input type="text" name="q" value="{{ $search }}" placeholder="ค้นหาชื่อลูกค้า..."
                   class="w-full sm:w-64 rounded-2xl border border-slate-200 px-4 py-2.5 text-sm focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/15 outline-none">
            <select name="status" class="rounded-2xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:border-emerald-500 outline-none">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>สถานะทั้งหมด</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>ใช้งานอยู่</option>
                <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>ระงับการใช้งาน</option>
            </select>
            <button type="submit" class="px-4 py-2.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold cursor-pointer">
                ค้นหา
            </button>
            @if ($search !== '' || $status !== 'all')
                <a href="{{ route('admin.customers.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 px-2">ล้างตัวกรอง</a>
            @endif
        </form>

        <button type="button" onclick="openAddCustomerModal()"
                class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-sm font-bold shadow-sm cursor-pointer">
            + เพิ่มลูกค้าใหม่
        </button>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-auto max-h-[calc(100vh-17rem)]">
            <table class="w-full text-left text-sm">
                <thead class="sticky top-0 z-10 bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase">
                    <tr>
                        <th class="py-3.5 px-5">ลูกค้า</th>
                        <th class="py-3.5 px-4 text-center">จำนวนวันที่อ่าน</th>
                        <th class="py-3.5 px-4 text-right">วันนี้</th>
                        <th class="py-3.5 px-4 text-right">สัปดาห์นี้</th>
                        <th class="py-3.5 px-4 text-right">รวมทั้งหมด</th>
                        <th class="py-3.5 px-4">เข้าใช้ล่าสุด</th>
                        <th class="py-3.5 px-4 text-center">สถานะ</th>
                        <th class="py-3.5 px-5 text-right">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($customers as $cust)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 px-5">
                                <p class="font-bold text-slate-900">{{ $cust->name }}</p>
                                @if ($cust->password_reset_at)
                                    <p class="text-[10px] text-amber-600 mt-0.5">รีเซ็ตรหัสล่าสุด: {{ $cust->password_reset_at->format('d/m/Y H:i') }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-amber-50 text-amber-800 text-xs font-extrabold border border-amber-200/70">
                                    {{ $cust->days_read_count ?? 0 }} วัน
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right font-bold text-emerald-700">{{ number_format($cust->today_count ?? 0) }}</td>
                            <td class="py-3.5 px-4 text-right font-semibold text-slate-700">{{ number_format($cust->week_count ?? 0) }}</td>
                            <td class="py-3.5 px-4 text-right font-extrabold text-slate-900">{{ number_format($cust->total_count ?? 0) }}</td>
                            <td class="py-3.5 px-4 text-xs text-slate-500">
                                {{ $cust->last_login_at ? $cust->last_login_at->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold {{ $cust->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ $cust->is_active ? 'ใช้งานอยู่' : 'ถูกระงับ' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                            onclick="openResetModal({{ $cust->id }}, @js($cust->name))"
                                            class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-bold transition cursor-pointer">
                                        รีเซ็ตรหัสผ่าน
                                    </button>
                                    <form method="POST" action="{{ route('admin.customers.toggle-status', $cust) }}">
                                        @csrf
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-xl text-xs font-bold border transition cursor-pointer {{ $cust->is_active ? 'bg-rose-50 hover:bg-rose-100 text-rose-700 border-rose-200' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border-emerald-200' }}">
                                            {{ $cust->is_active ? 'ระงับ' : 'เปิดใช้' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-slate-400">ไม่พบข้อมูลลูกค้า</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($customers->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Modal: รีเซ็ตรหัสผ่านลูกค้า --}}
<div id="reset-modal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-extrabold text-slate-900">รีเซ็ตรหัสผ่าน</h3>
            <button type="button" onclick="closeResetModal()" class="text-slate-400 hover:text-slate-700 font-bold text-lg cursor-pointer">&times;</button>
        </div>

        <p class="text-sm text-slate-600 mb-4">
            ตั้งรหัสเข้าใช้งานใหม่ให้ <strong id="reset-cust-name" class="text-slate-900"></strong>
        </p>

        <form id="reset-form" method="POST" action="" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">รหัสเข้าใช้งานใหม่ (อย่างน้อย 8 ตัว)</label>
                <div class="flex gap-2">
                    <input id="reset-new-password" name="new_password" type="text" minlength="8" required placeholder="อย่างน้อย 8 ตัว"
                           class="flex-1 rounded-2xl border border-slate-200 px-4 py-2.5 text-sm font-bold focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/15 outline-none">
                    <button type="button" onclick="generatePin()"
                            class="px-3 py-2 rounded-2xl bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 cursor-pointer">
                        สุ่ม 8 หลัก
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="closeResetModal()" class="px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-700 text-sm font-bold cursor-pointer">
                    ยกเลิก
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-bold cursor-pointer">
                    บันทึกรหัสใหม่
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: เพิ่มลูกค้าใหม่ --}}
<div id="add-customer-modal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-extrabold text-slate-900">เพิ่มลูกค้าใหม่</h3>
            <button type="button" onclick="closeAddCustomerModal()" class="text-slate-400 hover:text-slate-700 font-bold text-lg cursor-pointer">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.customers.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">ชื่อลูกค้า (ไม่บังคับ)</label>
                <input name="name" type="text" placeholder="เช่น คุณสมหญิง"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">รหัสเข้าใช้งาน (อย่างน้อย 8 ตัว) <span class="text-rose-500">*</span></label>
                <input name="password" type="text" minlength="8" required placeholder="อย่างน้อย 8 ตัว"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">เป้าหมายต่อวัน</label>
                <input name="daily_target" type="number" min="10" max="5000" value="99"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-2.5 text-sm focus:border-emerald-500 outline-none">
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="closeAddCustomerModal()" class="px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-700 text-sm font-bold cursor-pointer">
                    ยกเลิก
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">
                    เพิ่มลูกค้า
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
const resetUrlTemplate = @json(route('admin.customers.reset-password', ['customer' => '__ID__']));

function openResetModal(id, name) {
    document.getElementById('reset-cust-name').textContent = name;
    document.getElementById('reset-form').action = resetUrlTemplate.replace('__ID__', id);
    document.getElementById('reset-new-password').value = '';
    document.getElementById('reset-modal').classList.remove('hidden');
}

function closeResetModal() {
    document.getElementById('reset-modal').classList.add('hidden');
}

function generatePin() {
    const pin = String(Math.floor(10000000 + Math.random() * 90000000));
    document.getElementById('reset-new-password').value = pin;
}

function openAddCustomerModal() {
    document.getElementById('add-customer-modal').classList.remove('hidden');
}

function closeAddCustomerModal() {
    document.getElementById('add-customer-modal').classList.add('hidden');
}
</script>
@endpush
@endsection
