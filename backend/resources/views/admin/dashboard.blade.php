<x-admin.layout title="Port Desk Overview" eyebrow="Dashboard">
    <x-slot:actions>
        <a href="{{ route('admin.inquiries.index', ['status' => 'new_rfq']) }}" class="btn btn-signal">Open new RFQs</a>
    </x-slot:actions>

    <div class="mb-6 grid grid-cols-2 gap-px border border-hairline bg-hairline lg:grid-cols-4">
        @foreach ([
            ['Urgent port calls open', $urgentOpen, $urgentOpen > 0],
            ['RFQs received today', $newToday, false],
            ['Active services', $serviceCount, false],
            ['Active catalog items', $productCount, false],
        ] as [$label, $value, $flag])
            <div class="bg-white px-5 py-4 {{ $flag ? 'border-l-4 border-signal' : '' }}">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-steel">{{ $label }}</p>
                <p class="mt-1 font-display text-3xl font-bold tabular-nums text-navy">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <section class="card mb-6" aria-labelledby="pipeline-h">
        <div class="card-head"><h2 id="pipeline-h">RFQ pipeline</h2></div>
        <ol class="grid grid-cols-2 sm:grid-cols-4 xl:grid-cols-7">
            @foreach ($pipeline as $stage)
                <li class="border-b border-r border-hairline">
                    <a href="{{ route('admin.inquiries.index', ['status' => $stage['status']->value]) }}" class="block px-4 py-4 hover:bg-surface">
                        <span class="block text-[11px] font-semibold uppercase tracking-wide text-steel">{{ str_pad((string) $stage['status']->stage(), 2, '0', STR_PAD_LEFT) }} · {{ $stage['status']->label() }}</span>
                        <span class="mt-1 block font-display text-2xl font-bold tabular-nums {{ $stage['count'] > 0 && $stage['status'] === \App\Enums\InquiryStatus::NewRfq ? 'text-ink' : 'text-navy' }}">{{ $stage['count'] }}</span>
                    </a>
                </li>
            @endforeach
        </ol>
    </section>

    <section class="card" aria-labelledby="recent-h">
        <div class="card-head">
            <h2 id="recent-h">Latest RFQs</h2>
            <a href="{{ route('admin.inquiries.index') }}" class="text-[13px] font-semibold text-ink hover:underline">All RFQs</a>
        </div>
        @if ($recent->isEmpty())
            <p class="card-body text-steel">No RFQs yet. Submissions from the website contact form and catalog appear here.</p>
        @else
            <div class="overflow-x-auto">
                <table class="table">
                    <thead><tr><th>Ticket</th><th>Vessel / Port</th><th>Client</th><th>Status</th><th>Received</th></tr></thead>
                    <tbody>
                    @foreach ($recent as $i)
                        <tr>
                            <td class="whitespace-nowrap">
                                <a href="{{ route('admin.inquiries.show', $i) }}" class="font-semibold text-navy hover:underline">{{ $i->ticket_id }}</a>
                                @if ($i->isUrgent())<span class="badge badge-urgent ml-1">Urgent</span>@endif
                            </td>
                            <td>@if ($i->isGeneralEnquiry())<span class="text-steel">General enquiry</span>@else<span class="font-medium text-navy">{{ $i->vessel_name }}</span><br><span class="text-steel">{{ $i->port_of_call }}</span>@endif</td>
                            <td>{{ $i->contact_name }}<br><span class="text-steel">{{ $i->role->label() }}</span></td>
                            <td><x-admin.status :status="$i->status" /></td>
                            <td class="whitespace-nowrap text-steel">{{ $i->created_at->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</x-admin.layout>
