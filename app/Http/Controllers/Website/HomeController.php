<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CompanyInfo;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Service;
use App\Models\Statistic;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the home page
     */
    public function index(): View
    {
        $companyInfo = CompanyInfo::where('is_active', true)->first();

        $services = Service::where('is_active', true)
            ->orderBy('order')
            ->get();

        $statistics = Statistic::where('is_active', true)
            ->orderBy('order')
            ->get();

        $projects = Project::with('category')
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        $categories = Category::where('is_active', true)
            ->orderBy('order')
            ->get();

        $testimonials = Testimonial::where('is_active', true)
            ->orderBy('order')
            ->get();

        $partners = Partner::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('pages.website.home', compact(
            'companyInfo',
            'services',
            'statistics',
            'projects',
            'categories',
            'testimonials',
            'partners'
        ));
    }
}
