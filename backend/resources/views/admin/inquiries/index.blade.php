<x-admin.layout title="RFQ Inbox" eyebrow="Vessel & Port-Call CRM">
    {{-- Pipeline filter tabs --}}
    <nav aria-label="Filter by status" class="mb-4 flex flex-wrap gap-px border border-hairline bg-hairline">
        <a href="{{ route('admin.inquiries.index', array_filter(['urgency' => $filters['urgency'] ?? null, 'q' => $filters['q'] ?? null])) }}"
           class="bg-white px-3 py-2 text-[12px] font-semibold {{ empty($filters['status']) ? 'text-navy shadow-[inset_0_-3px_0_var(--color-signal)]' : 'text-steel hover:text-navy' }}">
            All <span class="tabular-nums">{{ $counts->sum() }}</span>
        </a>
        @foreach (\App\Enums\InquiryStatus::cases() as $s)
            <a href="{{ route('admin.inquiries.index', array_filter(['status' => $s->value, 'urgency' => $filters['urgency'] ?? null, 'q' => $filters['q'] ?? null])) }}"
               class="bg-white px-3 py-2 text-[12px] font-semibold {{ ($filters['status'] ?? null) === $s->value ? 'text-navy shadow-[inset_0_-3px_0_var(--color-signal)]' : 'text-steel hover:text-navy' }}">
                {{ $s->label() }} <span class="tabular-nums">{{ $counts[$s->value] ?? 0 }}</span>
            </a>
        @endforeach
    </nav>

    <form method="GET" class="mb-4 flex flex-wrap items-end gap-3">
        @if (! empty($filters['status']))<input type="hidden" name="status" value="{{ $filters['status'] }}">@endif
        <div class="min-w-[240px] flex-1">
            <label for="q" class="label">Search</label>
            <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="input" placeholder="Ticket, vessel, IMO, company, email, port…">
        </div>
        <div>
            <label for="urgency" class="label">Urgency</label>
            <select id="urgency" name="urgency" class="input">
                <option value="">Any</option>
                @foreach (\App\Enums\Urgency::options() as $v => $l)
                    <option value="{{ $v }}" @selected(($filters['urgency'] ?? '') === $v)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-navy">Filter</button>
        @if (array_filter($filters))<a href="{{ route('admin.inquiries.index') }}" class="btn btn-ghost">Clear</a>@endif
    </form>

    <div class="card overflow-x-auto">
        <table class="table">
            <thead>
            <tr><th>Ticket</th><th>Vessel</th><th>Port / ETA</th><th>Client</th><th>Category</th><th>Status</th><th>Engineer</th><th>Received</th></tr>
            </thead>
            <tbody>
            @forelse ($inquiries as $i)
                <tr>
                    <td class="whitespace-nowrap">
                        <a href="{{ route('admin.inquiries.show', $i) }}" class="font-semibold text-navy hover:underline">{{ $i->ticket_id }}</a>
                        @if ($i->isUrgent())<br><span class="badge badge-urgent mt-1">24/7 Urgent</span>@endif
                    </td>
                    <td>@if ($i->isGeneralEnquiry())<span class="text-steel">General enquiry</span>@else<span class="font-medium text-navy">{{ $i->vessel_name }}</span>@endif @if ($i->imo_number)<br><span class="text-steel tabular-nums">IMO {{ $i->imo_number }}</span>@endif</td>
                    <td>@if ($i->isGeneralEnquiry())<span class="text-steel">—</span>@else{{ $i->port_of_call }}<br><span class="text-steel">{{ $i->eta?->format('d M Y') ?? 'ETA —' }}</span>@endif</td>
                    <td>{{ $i->contact_name }}<br><span class="text-steel">{{ $i->role->label() }}{{ $i->company ? ' · '.$i->company : '' }}</span></td>
                    <td class="text-steel">{{ $i->category }}</td>
                    <td><x-admin.status :status="$i->status" /></td>
                    <td class="text-steel">{{ $i->assignee?->name ?? '—' }}</td>
                    <td class="whitespace-nowrap text-steel" title="{{ $i->created_at }}">{{ $i->created_at->format('d M H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="py-8 text-center text-steel">No RFQs match these filters.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $inquiries->links() }}</div>
</x-admin.layout>
