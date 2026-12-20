<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\InquiryStatus;
use App\Enums\Urgency;
use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Inquiry;
use App\Models\Office;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $counts = Inquiry::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $open = [InquiryStatus::NewRfq, InquiryStatus::EngineerAssigned, InquiryStatus::AssessmentSurvey, InquiryStatus::QuotationSent, InquiryStatus::PoConfirmed];

        return view('admin.dashboard', [
            'pipeline' => collect(InquiryStatus::cases())->map(fn (InquiryStatus $s) => [
                'status' => $s, 'count' => (int) ($counts[$s->value] ?? 0),
            ]),
            'urgentOpen' => Inquiry::where('urgency', Urgency::UrgentPortCall)->whereIn('status', $open)->count(),
            'newToday' => Inquiry::whereDate('created_at', today())->count(),
            'recent' => Inquiry::latest()->limit(8)->get(),
            'serviceCount' => Service::where('is_active', true)->count(),
            'divisionCount' => Division::count(),
            'officeCount' => Office::where('is_active', true)->count(),
        ]);
    }
}
