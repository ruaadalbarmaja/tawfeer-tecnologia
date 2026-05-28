<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StatisticRequest;
use App\Models\Statistic;

class StatisticController extends Controller
{
    public function index()
    {
        $statistics = Statistic::orderBy('order', 'asc')->paginate(10);

        return view('pages.admin.statistics.index', compact('statistics'));
    }

    public function create()
    {
        return view('pages.admin.statistics.create');
    }

    public function store(StatisticRequest $request)
    {
        Statistic::create($request->validated());

        return redirect()->route('admin.statistics.index')
            ->with('success', 'تم إضافة الإحصائية بنجاح');
    }

    public function show(Statistic $statistic)
    {
        return view('pages.admin.statistics.show', compact('statistic'));
    }

    public function edit(Statistic $statistic)
    {
        return view('pages.admin.statistics.edit', compact('statistic'));
    }

    public function update(StatisticRequest $request, Statistic $statistic)
    {
        $statistic->update($request->validated());

        return redirect()->route('admin.statistics.index')
            ->with('success', 'تم تحديث الإحصائية بنجاح');
    }

    public function destroy(Statistic $statistic)
    {
        $statistic->delete();

        return redirect()->route('admin.statistics.index')
            ->with('success', 'تم حذف الإحصائية بنجاح');
    }
}
