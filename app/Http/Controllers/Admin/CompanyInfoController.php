<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompanyInfoRequest;
use App\Models\CompanyInfo;
use Illuminate\Support\Facades\Storage;

class CompanyInfoController extends Controller
{
    public function index()
    {
        $companyInfo = CompanyInfo::first();

        return view('pages.admin.company-info.index', compact('companyInfo'));
    }

    public function edit()
    {
        $companyInfo = CompanyInfo::firstOrCreate([], [
            'name' => 'شركة توفير التكنولوجيا',
            'description' => 'رائدون في مجال تصنيع وتشكيل المعادن',
            'about' => 'شركة توفير التكنولوجيا',
            'email' => 'info@twfeertechno.com',
            'phone' => '+966 56 657 8146',
            'address' => 'الرياض – السلي – شارع الصفاء',
        ]);

        return view('pages.admin.company-info.edit', compact('companyInfo'));
    }

    public function update(CompanyInfoRequest $request)
    {
        $validated = $request->validated();

        $companyInfo = CompanyInfo::firstOrCreate([], [
            'name' => 'شركة توفير التكنولوجيا',
            'description' => 'رائدون في مجال تصنيع وتشكيل المعادن',
            'about' => 'شركة توفير التكنولوجيا',
            'email' => 'info@twfeertechno.com',
            'phone' => '+966 56 657 8146',
            'address' => 'الرياض – السلي – شارع الصفاء',
        ]);

        if ($request->hasFile('logo')) {
            if ($companyInfo->logo) {
                Storage::disk('public')->delete($companyInfo->logo);
            }
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        $companyInfo->update($validated);

        return redirect()->route('admin.company-info.index')
            ->with('success', 'تم تحديث معلومات الشركة بنجاح');
    }
}
