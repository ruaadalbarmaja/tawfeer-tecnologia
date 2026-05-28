<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PartnerRequest;
use App\Models\Partner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function index(): View
    {
        $partners = Partner::orderBy('order')->paginate(10);

        return view('pages.admin.partners.index', compact('partners'));
    }

    public function create(): View
    {
        return view('pages.admin.partners.create');
    }

    public function store(PartnerRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('partners', 'public');
        }

        $data['is_active'] = $request->has('is_active');

        Partner::create($data);

        return redirect()->route('admin.partners.index')
            ->with('success', 'تم إضافة الشريك بنجاح');
    }

    public function show(Partner $partner): View
    {
        return view('pages.admin.partners.show', compact('partner'));
    }

    public function edit(Partner $partner): View
    {
        return view('pages.admin.partners.edit', compact('partner'));
    }

    public function update(PartnerRequest $request, Partner $partner): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            if ($partner->logo) {
                Storage::disk('public')->delete($partner->logo);
            }
            $data['logo'] = $request->file('logo')->store('partners', 'public');
        }

        $data['is_active'] = $request->has('is_active');

        $partner->update($data);

        return redirect()->route('admin.partners.index')
            ->with('success', 'تم تحديث الشريك بنجاح');
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        if ($partner->logo) {
            Storage::disk('public')->delete($partner->logo);
        }

        $partner->delete();

        return redirect()->route('admin.partners.index')
            ->with('success', 'تم حذف الشريك بنجاح');
    }
}
