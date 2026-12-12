<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\InquiryStatus;
use App\Enums\Urgency;
use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\User;
use App\Services\InquiryService;
use App\Services\WhatsAppNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InquiryController extends Controller
{
    public function __construct(
        private readonly InquiryService $inquiries,
        private readonly WhatsAppNotificationService $whatsapp,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::enum(InquiryStatus::class)],
            'urgency' => ['nullable', Rule::enum(Urgency::class)],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $query = Inquiry::with('assignee')->latest();
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['urgency'])) {
            $query->where('urgency', $filters['urgency']);
        }
        if (! empty($filters['q'])) {
            $term = '%'.addcslashes($filters['q'], '%_\\').'%';
            $query->where(fn ($q) => $q->where('ticket_id', 'like', $term)
                ->orWhere('vessel_name', 'like', $term)
                ->orWhere('imo_number', 'like', $term)
                ->orWhere('company', 'like', $term)
                ->orWhere('contact_name', 'like', $term)
                ->orWhere('email', 'like', $term)
                ->orWhere('port_of_call', 'like', $term));
        }

        return view('admin.inquiries.index', [
            'inquiries' => $query->paginate(25)->withQueryString(),
            'filters' => $filters,
            'counts' => Inquiry::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function show(Inquiry $inquiry): View
    {
        $inquiry->load(['assignee', 'service', 'activities.user']);

        return view('admin.inquiries.show', [
            'inquiry' => $inquiry,
            'engineers' => User::where('is_active', true)->whereIn('role', ['admin', 'engineer'])->orderBy('name')->get(['id', 'name', 'role']),
            'whatsappReady' => WhatsAppNotificationService::normalizeNumber($inquiry->phone) !== null,
            'templates' => collect(InquiryStatus::cases())->map(fn (InquiryStatus $s) => [
                'status' => $s,
                'message' => $this->whatsapp->statusMessage($inquiry, $s),
            ]),
        ]);
    }

    public function updateStatus(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(InquiryStatus::class)],
            'note' => ['nullable', 'string', 'max:5000'],
            'notify_client' => ['nullable', 'boolean'],
        ]);
        $to = InquiryStatus::from($data['status']);

        if ($to === $inquiry->status) {
            return back()->withErrors(['status' => "The RFQ is already at “{$to->label()}”."]);
        }

        $this->inquiries->changeStatus($inquiry, $to, $request->user(), isset($data['note']) ? strip_tags($data['note']) : null, $request->boolean('notify_client'));

        return back()->with('status', "Status changed to {$to->label()}".($request->boolean('notify_client') ? ' — client email queued.' : '.'));
    }

    public function storeNote(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $data = $request->validate(['note' => ['required', 'string', 'max:5000']]);
        $this->inquiries->addNote($inquiry, $request->user(), strip_tags($data['note']));

        return back()->with('status', 'Internal note added.');
    }

    public function assign(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $data = $request->validate([
            'assigned_to' => ['nullable', 'integer', Rule::exists('users', 'id')->where('is_active', true)],
        ]);
        $engineer = isset($data['assigned_to']) ? User::find($data['assigned_to']) : null;
        $this->inquiries->assign($inquiry, $engineer, $request->user());

        return back()->with('status', $engineer ? "Assigned to {$engineer->name}." : 'Assignment cleared.');
    }

    /** Logs the dispatch in the audit trail, then hands off to wa.me. */
    public function whatsapp(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $data = $request->validate(['template' => ['nullable', Rule::enum(InquiryStatus::class)]]);
        $template = isset($data['template']) ? InquiryStatus::from($data['template']) : $inquiry->status;

        $url = $this->whatsapp->adminClientLink($inquiry, $template);
        if ($url === null) {
            return back()->withErrors(['whatsapp' => 'The client phone number is not a valid international number.']);
        }

        $this->inquiries->logWhatsApp($inquiry, $request->user(), $template);

        return redirect()->away($url);
    }

    public function attachment(Inquiry $inquiry): StreamedResponse
    {
        $disk = Storage::disk(config('hmx.rfq.attachment_disk'));
        abort_if($inquiry->attachment_path === null || ! $disk->exists($inquiry->attachment_path), 404);

        return $disk->download(
            $inquiry->attachment_path,
            $inquiry->attachment_original_name ?? basename($inquiry->attachment_path),
            ['Content-Type' => 'application/octet-stream', 'X-Content-Type-Options' => 'nosniff'],
        );
    }

    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')->with('status', "{$inquiry->ticket_id} archived.");
    }
}
