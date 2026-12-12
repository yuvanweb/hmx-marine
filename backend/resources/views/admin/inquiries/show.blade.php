<x-admin.layout :title="$inquiry->ticket_id.' — '.$inquiry->headline()" :eyebrow="$inquiry->kindLabel().' Detail'">
    <x-slot:actions>
        <a href="{{ route('admin.inquiries.index') }}" class="btn btn-ghost">Back to inbox</a>
        <a href="mailto:{{ $inquiry->email }}?subject={{ rawurlencode($inquiry->ticket_id.' — '.$inquiry->headline()) }}" class="btn btn-ghost">Email client</a>
    </x-slot:actions>

    {{-- Pipeline stepper --}}
    <ol class="mb-6 grid grid-cols-2 border border-hairline bg-white sm:grid-cols-4 xl:grid-cols-7" aria-label="RFQ pipeline">
        @foreach (\App\Enums\InquiryStatus::cases() as $s)
            @php $done = $s->stage() <= $inquiry->status->stage(); $current = $s === $inquiry->status; @endphp
            <li class="border-t-4 px-3 py-3 {{ $done ? 'border-signal' : 'border-hairline' }} {{ $current ? 'bg-surface' : '' }}" @if ($current) aria-current="step" @endif>
                <span class="block text-[11px] font-semibold tabular-nums {{ $done ? 'text-ink' : 'text-steel-light' }}">{{ str_pad((string) $s->stage(), 2, '0', STR_PAD_LEFT) }}</span>
                <span class="block text-[12px] {{ $current ? 'font-bold text-navy' : ($done ? 'font-medium text-navy' : 'text-steel') }}">{{ $s->label() }}</span>
            </li>
        @endforeach
    </ol>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_380px]">
        <div class="space-y-6">
            <section class="card" aria-labelledby="vessel-h">
                <div class="card-head">
                    <h2 id="vessel-h">{{ $inquiry->isGeneralEnquiry() ? 'General enquiry' : 'Vessel & port call' }}</h2>
                    <div class="flex gap-2">
                        @if ($inquiry->isGeneralEnquiry())<span class="badge badge-muted">No vessel details</span>@elseif ($inquiry->isUrgent())<span class="badge badge-urgent">24/7 Urgent Port Call</span>@else<span class="badge badge-muted">Standard Quote</span>@endif
                        <x-admin.status :status="$inquiry->status" />
                    </div>
                </div>
                <dl class="grid grid-cols-1 sm:grid-cols-2">
                    @foreach (($inquiry->isGeneralEnquiry() ? [] : [
                        'Vessel name' => $inquiry->vessel_name,
                        'IMO number' => $inquiry->imo_number ?? '—',
                        'Port of call' => $inquiry->port_of_call,
                        'ETA' => $inquiry->eta?->format('l, d M Y') ?? '—',
                    ]) + [
                        'Category' => $inquiry->category,
                        'Service' => $inquiry->service?->name ?? '—',
                    ] as $label => $value)
                        <div class="border-b border-hairline px-5 py-3 sm:odd:border-r">
                            <dt class="text-[11px] font-semibold uppercase tracking-wide text-steel">{{ $label }}</dt>
                            <dd class="mt-0.5 font-medium text-navy">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
                @if (! empty($inquiry->items))
                    <div class="border-b border-hairline px-5 py-4">
                        <h3 class="mb-2 text-[13px] uppercase tracking-wide text-steel">Catalog items requested</h3>
                        <table class="table">
                            <thead><tr><th>Item</th><th>Part no.</th><th class="text-right">Qty</th></tr></thead>
                            <tbody>
                            @foreach ($inquiry->items as $item)
                                <tr><td class="font-medium text-navy">{{ $item['name'] ?? '' }}</td><td class="text-steel">{{ $item['part_number'] ?? '—' }}</td><td class="text-right tabular-nums">{{ $item['qty'] ?? 1 }}</td></tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
                <div class="px-5 py-4">
                    <h3 class="mb-2 text-[13px] uppercase tracking-wide text-steel">Message</h3>
                    <p class="whitespace-pre-line leading-relaxed text-slate">{{ $inquiry->message }}</p>
                    @if ($inquiry->attachment_path)
                        <a href="{{ route('admin.inquiries.attachment', $inquiry) }}" class="btn btn-ghost btn-sm mt-4">
                            Download requisition — {{ $inquiry->attachment_original_name }}
                        </a>
                    @endif
                </div>
            </section>

            <section class="card" aria-labelledby="client-h">
                <div class="card-head"><h2 id="client-h">Client</h2></div>
                <dl class="grid grid-cols-1 sm:grid-cols-2">
                    @foreach ([
                        'Contact' => $inquiry->contact_name,
                        'Role' => $inquiry->role->label(),
                        'Company' => $inquiry->company ?? '—',
                        'Email' => $inquiry->email,
                        'Phone / WhatsApp' => $inquiry->phone,
                        'Source' => ucfirst($inquiry->source).($inquiry->source_page ? ' · '.$inquiry->source_page : ''),
                    ] as $label => $value)
                        <div class="border-b border-hairline px-5 py-3 sm:odd:border-r">
                            <dt class="text-[11px] font-semibold uppercase tracking-wide text-steel">{{ $label }}</dt>
                            <dd class="mt-0.5 break-words font-medium text-navy">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
                <p class="px-5 py-3 text-[12px] text-steel">
                    Received {{ $inquiry->created_at->format('d M Y H:i') }} ·
                    Team alert {{ $inquiry->team_notified_at ? 'sent '.$inquiry->team_notified_at->format('H:i') : 'queued' }} ·
                    Client confirmation {{ $inquiry->client_notified_at ? 'sent '.$inquiry->client_notified_at->format('H:i') : 'queued' }}
                </p>
            </section>

            <section class="card" aria-labelledby="audit-h">
                <div class="card-head"><h2 id="audit-h">Audit trail</h2><span class="text-[12px] text-steel">Internal — never shown to the client</span></div>
                <ol class="divide-y divide-hairline">
                    @foreach ($inquiry->activities as $a)
                        <li class="flex gap-4 px-5 py-3">
                            <time class="w-28 shrink-0 text-[12px] tabular-nums text-steel" datetime="{{ $a->created_at->toIso8601String() }}">{{ $a->created_at->format('d M Y') }}<br>{{ $a->created_at->format('H:i') }}</time>
                            <div class="min-w-0">
                                <p class="text-[13px] font-semibold text-navy">
                                    @switch($a->type)
                                        @case('status_changed')
                                            {{ \App\Enums\InquiryStatus::tryFrom((string) $a->from_status)?->label() }} → {{ \App\Enums\InquiryStatus::tryFrom((string) $a->to_status)?->label() }}
                                            @break
                                        @case('created') RFQ created @break
                                        @case('note') Internal note @break
                                        @case('email_sent') Email sent @break
                                        @case('email_failed') <span class="text-alert">Email failed</span> @break
                                        @case('whatsapp_opened') WhatsApp message opened @break
                                        @case('assigned') Engineer assignment @break
                                        @default {{ $a->type }}
                                    @endswitch
                                    @if ($a->client_notified)<span class="badge badge-ok ml-1">Client notified</span>@endif
                                </p>
                                @if ($a->note)<p class="mt-0.5 whitespace-pre-line text-[13px] text-slate">{{ $a->note }}</p>@endif
                                <p class="mt-0.5 text-[12px] text-steel">{{ $a->user?->name ?? 'System' }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>

        <aside class="space-y-6">
            <section class="card border-t-4 border-t-signal" aria-labelledby="wa-h">
                <div class="card-head"><h2 id="wa-h">Message client on WhatsApp</h2></div>
                <div class="card-body space-y-3">
                    @if ($whatsappReady)
                        <div>
                            <label for="wa-template" class="label">Template</label>
                            <select id="wa-template" class="input" data-wa-template>
                                @foreach ($templates as $t)
                                    <option value="{{ $t['status']->value }}" @selected($t['status'] === $inquiry->status)
                                        data-message="{{ $t['message'] }}"
                                        data-href="{{ route('admin.inquiries.whatsapp', [$inquiry, 'template' => $t['status']->value]) }}">
                                        {{ $t['status']->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <p class="whitespace-pre-line border border-hairline bg-surface p-3 text-[13px] leading-relaxed text-slate" data-wa-preview>{{ $templates->firstWhere('status', $inquiry->status)['message'] }}</p>
                        <a href="{{ route('admin.inquiries.whatsapp', [$inquiry, 'template' => $inquiry->status->value]) }}" target="_blank" rel="noopener noreferrer" class="btn btn-signal w-full" data-wa-link>
                            Open WhatsApp to {{ $inquiry->phone }}
                        </a>
                        <p class="help">Opens wa.me with the message pre-filled; the send is logged in the audit trail. You can edit the text in WhatsApp before sending.</p>
                    @else
                        <p class="text-[13px] text-alert">The client phone number “{{ $inquiry->phone }}” is not a valid international number, so a WhatsApp link cannot be created.</p>
                    @endif
                </div>
            </section>

            <section class="card" aria-labelledby="status-h">
                <div class="card-head"><h2 id="status-h">Update status</h2></div>
                <form method="POST" action="{{ route('admin.inquiries.status', $inquiry) }}" class="card-body space-y-3">
                    @csrf @method('PATCH')
                    <x-admin.field name="status" label="New status" type="select" :value="$inquiry->status->value" :options="\App\Enums\InquiryStatus::options()" />
                    <x-admin.field name="note" label="Internal note" type="textarea" rows="3" help="Saved to the audit trail only." />
                    <x-admin.field name="notify_client" label="Email the client a status update" type="checkbox" :value="false" />
                    <button class="btn btn-navy w-full">Update status</button>
                </form>
            </section>

            <section class="card" aria-labelledby="assign-h">
                <div class="card-head"><h2 id="assign-h">Assigned engineer</h2></div>
                <form method="POST" action="{{ route('admin.inquiries.assign', $inquiry) }}" class="card-body space-y-3">
                    @csrf @method('PATCH')
                    <x-admin.field name="assigned_to" label="Engineer" type="select" :value="$inquiry->assigned_to"
                        :options="['' => '— Unassigned —'] + $engineers->mapWithKeys(fn ($u) => [$u->id => $u->name.' ('.\App\Models\User::ROLES[$u->role].')'])->all()" />
                    <button class="btn btn-ghost w-full">Save assignment</button>
                </form>
            </section>

            <section class="card" aria-labelledby="note-h">
                <div class="card-head"><h2 id="note-h">Add internal note</h2></div>
                <form method="POST" action="{{ route('admin.inquiries.notes', $inquiry) }}" class="card-body space-y-3">
                    @csrf
                    <x-admin.field name="note" label="Note" type="textarea" rows="3" required />
                    <button class="btn btn-ghost w-full">Add note</button>
                </form>
            </section>

            @if (auth()->user()->isAdmin())
                <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" data-confirm="Archive {{ $inquiry->ticket_id }}? It will be hidden from the inbox.">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger w-full">Archive RFQ</button>
                </form>
            @endif
        </aside>
    </div>
</x-admin.layout>
