@extends('layouts.admin')

@section('title', 'จัดการคำอ่านซีกิร - Tasbih Digital')
@section('page-title', 'จัดการบทซีกิรและคำอ่าน')

@section('content')
<div class="space-y-5">
    <div class="flex items-center justify-between gap-3 bg-white rounded-3xl p-4 sm:p-5 border border-slate-200/80 shadow-sm">
        <p class="text-sm font-bold text-slate-700">ทั้งหมด <span class="text-emerald-700">{{ $dhikrs->count() }}</span> บทซีกิร</p>
        <button type="button" onclick="openAddDhikrModal()"
                class="px-5 py-2.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-sm font-bold shadow-sm cursor-pointer">
            + เพิ่มบทซีกิรใหม่
        </button>
    </div>

    {{-- Compact Scrollable Table --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-auto max-h-[calc(100vh-15rem)]">
            <table class="w-full text-left text-sm">
                <thead class="sticky top-0 z-10 bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase">
                    <tr>
                        <th class="py-3 px-4 text-center w-16">ลำดับ</th>
                        <th class="py-3 px-4">บทซีกิร / คำอ่าน</th>
                        <th class="py-3 px-4 text-right">อาหรับ</th>
                        <th class="py-3 px-4 text-center">เป้า/รอบ</th>
                        <th class="py-3 px-4 text-right">ยอดอ่านสะสม</th>
                        <th class="py-3 px-4 text-center">สถานะ</th>
                        <th class="py-3 px-5 text-right">จัดการ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($dhikrs as $dhikr)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3 px-4 text-center font-bold text-slate-500">{{ $dhikr->sort_order }}</td>
                            <td class="py-3 px-4">
                                <p class="font-bold text-slate-900">{{ $dhikr->title_th }}</p>
                                <p class="text-xs font-semibold text-emerald-700">{{ $dhikr->transliteration }}</p>
                                <p class="text-[11px] text-slate-500 line-clamp-1">{{ $dhikr->meaning_th }}</p>
                            </td>
                            <td class="py-3 px-4 text-right font-arabic text-lg font-bold text-slate-800 whitespace-nowrap" dir="rtl">
                                {{ $dhikr->arabic_text }}
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-slate-700">{{ $dhikr->recommended_target }}</td>
                            <td class="py-3 px-4 text-right font-extrabold text-slate-900">{{ number_format($dhikr->total_reads ?? 0) }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold {{ $dhikr->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $dhikr->is_active ? 'เปิดใช้' : 'ซ่อน' }}
                                </span>
                            </td>
                            <td class="py-3 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                            onclick="openEditDhikrModal({{ Js::from($dhikr) }})"
                                            class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition cursor-pointer">
                                        แก้ไข
                                    </button>
                                    <form method="POST" action="{{ route('admin.dhikrs.destroy', $dhikr) }}"
                                          onsubmit="return confirm('ยืนยันลบบทซีกิรนี้หรือไม่?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition cursor-pointer">
                                            ลบ
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">ยังไม่มีบทซีกิร</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal: เพิ่มบทซีกิรใหม่ --}}
<div id="add-dhikr-modal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-extrabold text-slate-900">เพิ่มบทซีกิรใหม่</h3>
            <button type="button" onclick="closeAddDhikrModal()" class="text-slate-400 hover:text-slate-700 font-bold text-xl cursor-pointer">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.dhikrs.store') }}" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">ชื่อบทซีกิร (ภาษาไทย) <span class="text-rose-500">*</span></label>
                <input name="title_th" type="text" required placeholder="เช่น ซุบฮานัลลอฮิลอะซีม"
                       class="w-full rounded-2xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">ข้อความภาษาอาหรับ <span class="text-rose-500">*</span></label>
                <input name="arabic_text" type="text" dir="rtl" required placeholder="سُبْحَانَ اللَّهِ الْعَظِيمِ"
                       class="w-full rounded-2xl border border-slate-200 px-3.5 py-2.5 text-base font-arabic focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">คำอ่านภาษาไทย <span class="text-rose-500">*</span></label>
                <input name="transliteration" type="text" required placeholder="เช่น ซุบ-ฮา-นัล-ลอ-ฮิล-อะ-ซีม"
                       class="w-full rounded-2xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">ความหมายภาษาไทย <span class="text-rose-500">*</span></label>
                <textarea name="meaning_th" rows="2" required placeholder="คำแปลความหมาย..."
                          class="w-full rounded-2xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-emerald-500 outline-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">เป้าหมาย/รอบ</label>
                    <input name="recommended_target" type="number" min="1" max="1000" value="33" required
                           class="w-full rounded-2xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-emerald-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">ลำดับแสดง</label>
                    <input name="sort_order" type="number" min="0" max="999" value="{{ ($dhikrs->max('sort_order') ?? 0) + 1 }}"
                           class="w-full rounded-2xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-emerald-500 outline-none">
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="closeAddDhikrModal()" class="px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-700 text-sm font-bold cursor-pointer">ยกเลิก</button>
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">บันทึก</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: แก้ไขบทซีกิร --}}
<div id="edit-dhikr-modal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-extrabold text-slate-900">แก้ไขบทซีกิร</h3>
            <button type="button" onclick="closeEditDhikrModal()" class="text-slate-400 hover:text-slate-700 font-bold text-xl cursor-pointer">&times;</button>
        </div>

        <form id="edit-dhikr-form" method="POST" action="" class="space-y-3.5">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">ชื่อบทซีกิร <span class="text-rose-500">*</span></label>
                <input id="edit-title-th" name="title_th" type="text" required
                       class="w-full rounded-2xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">ข้อความอาหรับ <span class="text-rose-500">*</span></label>
                <input id="edit-arabic-text" name="arabic_text" type="text" dir="rtl" required
                       class="w-full rounded-2xl border border-slate-200 px-3.5 py-2.5 text-base font-arabic focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">คำอ่านภาษาไทย <span class="text-rose-500">*</span></label>
                <input id="edit-transliteration" name="transliteration" type="text" required
                       class="w-full rounded-2xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-emerald-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">ความหมายภาษาไทย <span class="text-rose-500">*</span></label>
                <textarea id="edit-meaning-th" name="meaning_th" rows="2" required
                          class="w-full rounded-2xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-emerald-500 outline-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">เป้าหมาย/รอบ</label>
                    <input id="edit-target" name="recommended_target" type="number" min="1" max="1000" required
                           class="w-full rounded-2xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-emerald-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">ลำดับแสดง</label>
                    <input id="edit-sort" name="sort_order" type="number" min="0" max="999"
                           class="w-full rounded-2xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-emerald-500 outline-none">
                </div>
            </div>
            <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer pt-1">
                <input id="edit-active" type="checkbox" name="is_active" value="1" class="rounded text-emerald-600">
                <span>แสดงให้ลูกค้าเลือกใช้งาน</span>
            </label>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditDhikrModal()" class="px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-700 text-sm font-bold cursor-pointer">ยกเลิก</button>
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-slate-900 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">บันทึกการแก้ไข</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
const updateDhikrUrlTemplate = @json(route('admin.dhikrs.update', ['dhikr' => '__ID__']));

function openAddDhikrModal() {
    document.getElementById('add-dhikr-modal').classList.remove('hidden');
}

function closeAddDhikrModal() {
    document.getElementById('add-dhikr-modal').classList.add('hidden');
}

function openEditDhikrModal(dhikr) {
    document.getElementById('edit-dhikr-form').action = updateDhikrUrlTemplate.replace('__ID__', dhikr.id);
    document.getElementById('edit-title-th').value = dhikr.title_th;
    document.getElementById('edit-arabic-text').value = dhikr.arabic_text;
    document.getElementById('edit-transliteration').value = dhikr.transliteration;
    document.getElementById('edit-meaning-th').value = dhikr.meaning_th;
    document.getElementById('edit-target').value = dhikr.recommended_target;
    document.getElementById('edit-sort').value = dhikr.sort_order;
    document.getElementById('edit-active').checked = Boolean(dhikr.is_active);
    document.getElementById('edit-dhikr-modal').classList.remove('hidden');
}

function closeEditDhikrModal() {
    document.getElementById('edit-dhikr-modal').classList.add('hidden');
}
</script>
@endpush
@endsection
