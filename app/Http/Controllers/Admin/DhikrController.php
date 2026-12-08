<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dhikr;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DhikrController extends Controller
{
    public function index(): View
    {
        $dhikrs = Dhikr::query()
            ->withSum('logs as total_reads', 'count')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.dhikrs.index', [
            'dhikrs' => $dhikrs,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title_th' => ['required', 'string', 'max:120'],
            'arabic_text' => ['required', 'string', 'max:255'],
            'transliteration' => ['required', 'string', 'max:255'],
            'meaning_th' => ['required', 'string', 'max:500'],
            'recommended_target' => ['required', 'integer', 'min:1', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], [
            'title_th.required' => 'กรุณากรอกชื่อบทซีกิร',
            'arabic_text.required' => 'กรุณากรอกข้อความภาษาอาหรับ',
            'transliteration.required' => 'กรุณากรอกคำอ่านภาษาไทย',
            'meaning_th.required' => 'กรุณากรอกความหมายภาษาไทย',
        ]);

        Dhikr::create([
            ...$validated,
            'sort_order' => $validated['sort_order'] ?? (Dhikr::max('sort_order') + 1),
            'is_active' => true,
        ]);

        return back()->with('status', 'เพิ่มบทซีกิรและคำอ่านใหม่เรียบร้อยแล้ว');
    }

    public function update(Request $request, Dhikr $dhikr): RedirectResponse
    {
        $validated = $request->validate([
            'title_th' => ['required', 'string', 'max:120'],
            'arabic_text' => ['required', 'string', 'max:255'],
            'transliteration' => ['required', 'string', 'max:255'],
            'meaning_th' => ['required', 'string', 'max:500'],
            'recommended_target' => ['required', 'integer', 'min:1', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $dhikr->update([
            'title_th' => $validated['title_th'],
            'arabic_text' => $validated['arabic_text'],
            'transliteration' => $validated['transliteration'],
            'meaning_th' => $validated['meaning_th'],
            'recommended_target' => $validated['recommended_target'],
            'sort_order' => $validated['sort_order'] ?? $dhikr->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('status', "อัปเดตบทซีกิร \"{$dhikr->title_th}\" เรียบร้อยแล้ว");
    }

    public function destroy(Dhikr $dhikr): RedirectResponse
    {
        $title = $dhikr->title_th;
        $dhikr->delete();

        return back()->with('status', "ลบบทซีกิร \"{$title}\" เรียบร้อยแล้ว");
    }
}
