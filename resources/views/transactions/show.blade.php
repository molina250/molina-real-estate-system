<x-app-layout>
    @php
        $user = auth()->user();
        $isAgent = (int) $transaction->agent_id === (int) $user->id;
        $property = $transaction->property;
        $otherParty = $isAgent ? $transaction->customer : $transaction->agent;
        $heroImage = $property->thumbnail
            ? (str_starts_with($property->thumbnail, 'http') ? $property->thumbnail : asset('storage/' . $property->thumbnail))
            : 'https://images.unsplash.com/photo-1600607687920-4e3b72124a37?auto=format&fit=crop&w=1800&q=85';
        $statuses = \App\Models\PropertyTransaction::ACTIVE_TRANSACTION_STATUSES;
        $statusLabel = $statuses[$transaction->status] ?? ucfirst(str_replace('_', ' ', $transaction->status));
        $transactionUpdate = session('transaction_update');
        $isTerminalTransaction = in_array($transaction->status, ['closed', 'cancelled'], true) || $property->status === 'sold';
    @endphp

    <main x-data="{ updateNoticeOpen: @js((bool) $transactionUpdate) }" class="min-h-screen bg-[#0a0a0a] text-slate-200">
        <section class="relative -mx-4 -mt-10 overflow-hidden px-4 py-16 md:-mx-8 md:px-8 lg:-mx-16 lg:px-16 2xl:-mx-20 2xl:px-20">
            <div class="absolute inset-0">
                <img src="{{ $heroImage }}" alt="" class="h-full w-full object-cover opacity-25">
                <div class="absolute inset-0 bg-gradient-to-b from-black/85 via-[#0a0a0a]/90 to-[#0a0a0a]"></div>
            </div>

            <div class="relative mx-auto flex w-full max-w-[1600px] flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="mb-4 text-[11px] font-bold uppercase tracking-[0.35em] text-[#C5A880]">Transaction Desk</p>
                    <h1 class="max-w-5xl text-4xl font-extralight uppercase leading-tight tracking-[0.18em] text-white sm:text-5xl">
                        {{ $property->name }}
                    </h1>
                    <p class="mt-5 max-w-3xl text-sm font-light leading-7 text-slate-400">
                        {{ $property->location ?? 'Private address on request' }} &middot;
                        {{ $isAgent ? 'Customer: ' . ($transaction->customer?->name ?? 'Reserved Buyer') : 'Agent: ' . ($transaction->agent?->name ?? 'Pending Assignment') }}
                    </p>
                </div>

                <div class="inline-flex items-center gap-3 rounded-full border border-[#C5A880]/30 bg-[#C5A880]/10 px-5 py-3 text-[#C5A880] backdrop-blur-xl">
                    <span class="h-2.5 w-2.5 rounded-full bg-[#C5A880] shadow-[0_0_18px_rgba(197,168,128,0.7)]"></span>
                    <span class="text-[11px] font-bold uppercase tracking-[0.24em]">{{ $statusLabel }}</span>
                </div>
            </div>
        </section>

        <div class="mx-auto grid w-full max-w-[1600px] gap-8 pb-24 lg:grid-cols-[minmax(0,1fr)_420px]">
            <section class="overflow-hidden rounded-lg border border-white/10 bg-white/[0.03] shadow-[0_30px_90px_rgba(0,0,0,0.4)]">
                <div class="border-b border-white/10 px-6 py-5 sm:px-8">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.28em] text-[#C5A880]">Conversation</p>
                            <h2 class="mt-2 text-2xl font-extralight uppercase tracking-[0.18em] text-white">Message Thread</h2>
                        </div>
                        <p class="text-sm font-light text-slate-400">
                            With {{ $otherParty?->name ?? 'assigned party' }}
                        </p>
                    </div>
                </div>

                @if (session('success'))
                    <div class="mx-6 mt-6 border-l border-emerald-400/60 bg-emerald-400/10 px-5 py-4 text-sm font-light text-emerald-200 sm:mx-8">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mx-6 mt-6 border-l border-red-400/60 bg-red-400/10 px-5 py-4 text-sm font-light text-red-200 sm:mx-8">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="max-h-[680px] min-h-[420px] space-y-5 overflow-y-auto px-6 py-8 sm:px-8">
                    @forelse($transaction->messages as $message)
                        @php $isMine = (int) $message->sender_id === (int) $user->id; @endphp
                        <article class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[82%] sm:max-w-[70%]">
                                <div class="mb-2 flex items-center gap-3 {{ $isMine ? 'justify-end' : 'justify-start' }}">
                                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-500">{{ $message->sender?->name ?? 'User' }}</span>
                                    <span class="text-[10px] text-slate-600">{{ $message->created_at?->format('M d, Y g:i A') }}</span>
                                </div>
                                <div class="{{ $isMine ? 'bg-[#C5A880] text-slate-950' : 'bg-black/45 text-slate-200 ring-1 ring-white/10' }} rounded-lg px-5 py-4 shadow-lg">
                                    <p class="whitespace-pre-line text-sm leading-7">{{ $message->body }}</p>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="flex min-h-[320px] items-center justify-center text-center">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-[0.3em] text-[#C5A880]">No Messages Yet</p>
                                <p class="mt-4 max-w-md text-sm font-light leading-7 text-slate-400">
                                    Start with viewing availability, offer terms, financing questions, or document requirements.
                                </p>
                            </div>
                        </div>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('transactions.messages.store', $transaction) }}" class="border-t border-white/10 p-6 sm:p-8">
                    @csrf
                    <label for="body" class="mb-3 block text-[11px] font-bold uppercase tracking-[0.22em] text-slate-300">New Message</label>
                    <textarea
                        id="body"
                        name="body"
                        rows="5"
                        required
                        placeholder="Write a transaction update..."
                        class="block w-full rounded-lg border border-white/15 bg-black/50 px-4 py-3 text-white placeholder:text-slate-600 focus:border-[#C5A880] focus:ring-[#C5A880]/40"
                    >{{ old('body') }}</textarea>
                    <x-input-error :messages="$errors->get('body')" class="mt-2" />
                    <div class="mt-5 flex justify-end">
                        <button type="submit" class="rounded-full bg-[#C5A880] px-7 py-3 text-[10px] font-black uppercase tracking-[0.2em] text-slate-950 transition hover:bg-[#d8bf95]">
                            Send Message
                        </button>
                    </div>
                </form>
            </section>

            <aside class="space-y-6">
                <section class="rounded-lg border border-white/10 bg-white/[0.03] p-6 shadow-[0_30px_90px_rgba(0,0,0,0.35)]">
                    <p class="text-[10px] font-bold uppercase tracking-[0.28em] text-[#C5A880]">Deal Progress</p>
                    <div class="mt-6 space-y-4">
                        @foreach($statuses as $key => $label)
                            @php
                                $isCurrent = $transaction->status === $key;
                                $isTerminal = in_array($key, ['closed', 'cancelled'], true);
                            @endphp
                            <div class="flex items-center gap-3">
                                <span class="h-3 w-3 rounded-full {{ $isCurrent ? 'bg-[#C5A880] shadow-[0_0_18px_rgba(197,168,128,0.75)]' : ($isTerminal ? 'bg-slate-700' : 'bg-slate-600') }}"></span>
                                <span class="{{ $isCurrent ? 'text-white' : 'text-slate-500' }} text-sm">{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-lg border border-white/10 bg-white/[0.03] p-6 shadow-[0_30px_90px_rgba(0,0,0,0.35)]">
                    <p class="text-[10px] font-bold uppercase tracking-[0.28em] text-[#C5A880]">Transaction Details</p>
                    <dl class="mt-6 space-y-5">
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-[0.22em] text-slate-500">Viewing</dt>
                            <dd class="mt-1 text-sm text-slate-200">{{ $transaction->viewing_at?->format('M d, Y g:i A') ?? 'Not scheduled' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-[0.22em] text-slate-500">Property Price</dt>
                            <dd class="mt-1 text-sm text-slate-200">${{ number_format($property->price, 0) }}</dd>
                        </div>
                        @if($transaction->payment_months)
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-[0.22em] text-slate-500">Payment Terms</dt>
                                <dd class="mt-1 text-sm text-slate-200">{{ $transaction->payment_months }} Months</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-[0.22em] text-slate-500">Monthly Payment</dt>
                                <dd class="mt-1 text-sm text-[#C5A880] font-semibold">${{ number_format($transaction->offer_amount / $transaction->payment_months, 2) }}</dd>
                            </div>
                        @else
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-[0.22em] text-slate-500">Payment Terms</dt>
                                <dd class="mt-1 text-sm text-slate-200">Not yet negotiated</dd>
                            </div>
                        @endif

                    </dl>
                </section>

                @if($isAgent)
                    <section class="rounded-lg border border-[#C5A880]/20 bg-[#C5A880]/[0.04] p-6 shadow-[0_30px_90px_rgba(0,0,0,0.35)]">
                        <p class="text-[10px] font-bold uppercase tracking-[0.28em] text-[#C5A880]">Agent Controls</p>
                        @if($isTerminalTransaction)
                            <div class="mt-6 rounded-lg border border-white/10 bg-black/35 p-5">
                                <p class="text-sm font-light leading-7 text-slate-300">
                                    This transaction is complete and the agent controls are locked.
                                </p>
                                <a href="{{ route('agent.transactions.history') }}" class="mt-5 inline-flex w-full justify-center rounded-full bg-[#C5A880] px-6 py-3 text-[10px] font-black uppercase tracking-[0.2em] text-slate-950 transition hover:bg-[#d8bf95]">
                                    View Transaction History
                                </a>
                            </div>
                        @else
                            <div data-property-price="{{ $property->price }}" style="display: none;"></div>
                            <form method="POST" action="{{ route('transactions.update', $transaction) }}" class="mt-6 space-y-5">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label for="status" class="mb-2 block text-[11px] font-bold uppercase tracking-[0.22em] text-slate-300">Stage</label>
                                    <select id="status" name="status" class="w-full rounded-lg border border-white/15 bg-black/50 px-4 py-3 text-white focus:border-[#C5A880] focus:ring-[#C5A880]/40">
                                        @foreach($statuses as $key => $label)
                                            <option value="{{ $key }}" @selected(old('status', $transaction->status) === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                                </div>

                                <div>
                                    <label for="viewing_at" class="mb-2 block text-[11px] font-bold uppercase tracking-[0.22em] text-slate-300">Viewing Date</label>
                                    @php
                                        $viewingValue = '';
                                        if (old('viewing_at')) {
                                            $viewingValue = old('viewing_at');
                                        } elseif ($transaction->viewing_at) {
                                            $viewingValue = $transaction->viewing_at->format('Y-m-d H:i');
                                        }
                                    @endphp
                                    <input id="viewing_at" type="text" name="viewing_at" value="{{ $viewingValue }}" placeholder="Select date and time" class="w-full rounded-lg border border-white/15 bg-black/50 px-4 py-3 text-white focus:border-[#C5A880] focus:ring-[#C5A880]/40 cursor-pointer">
                                    <x-input-error :messages="$errors->get('viewing_at')" class="mt-2" />
                                </div>

                                <div>
                                    <label for="payment_months" class="mb-2 block text-[11px] font-bold uppercase tracking-[0.22em] text-slate-300">Payment Terms</label>
                                    <select id="payment_months" name="payment_months" class="w-full rounded-lg border border-white/15 bg-black/50 px-4 py-3 text-white focus:border-[#C5A880] focus:ring-[#C5A880]/40">
                                        <option value="">-- Select payment months --</option>
                                        <option value="3" @selected(old('payment_months', $transaction->payment_months) == 3)>3 Months</option>
                                        <option value="6" @selected(old('payment_months', $transaction->payment_months) == 6)>6 Months</option>
                                        <option value="9" @selected(old('payment_months', $transaction->payment_months) == 9)>9 Months</option>
                                        <option value="12" @selected(old('payment_months', $transaction->payment_months) == 12)>12 Months (1 Year)</option>
                                        <option value="18" @selected(old('payment_months', $transaction->payment_months) == 18)>18 Months (1.5 Years)</option>
                                        <option value="24" @selected(old('payment_months', $transaction->payment_months) == 24)>24 Months (2 Years)</option>
                                        <option value="30" @selected(old('payment_months', $transaction->payment_months) == 30)>30 Months (2.5 Years)</option>
                                        <option value="36" @selected(old('payment_months', $transaction->payment_months) == 36)>36 Months (3 Years)</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('payment_months')" class="mt-2" />
                                    <div id="monthly_breakdown" class="mt-3 p-3 rounded-lg bg-[#C5A880]/5 border border-[#C5A880]/20 hidden">
                                        <p class="text-xs text-slate-400">Property Price: <span class="text-[#C5A880] font-bold" id="property_price_display">${{ number_format($transaction->property->price) }}</span></p>
                                        <p class="text-xs text-slate-400 mt-1">Monthly Payment: <span class="text-[#C5A880] font-bold" id="monthly_payment_display">--</span></p>
                                    </div>
                                </div>
                                <input type="hidden" id="offer_amount" name="offer_amount">

                                <button type="submit" class="w-full rounded-full bg-[#C5A880] px-7 py-3 text-[10px] font-black uppercase tracking-[0.2em] text-slate-950 transition hover:bg-[#d8bf95]">
                                    Update Transaction
                                </button>
                            </form>
                        @endif
                    </section>
                @endif

                <a href="{{ route('properties.show', $property) }}" class="block rounded-full border border-white/15 px-6 py-3 text-center text-[10px] font-bold uppercase tracking-[0.2em] text-white transition hover:border-[#C5A880] hover:text-[#C5A880]">
                    View Property
                </a>
            </aside>
        </div>

        @if($transactionUpdate)
            <div x-show="updateNoticeOpen" x-transition.opacity class="fixed inset-0 z-[120] flex items-center justify-center bg-black/75 px-4 backdrop-blur-md" style="display: none;">
                <div class="w-full max-w-lg rounded-[1.5rem] border border-[#C5A880]/30 bg-[#0a0a0a] p-6 shadow-[0_30px_90px_rgba(0,0,0,0.7)]">
                    <div class="flex items-start justify-between gap-5">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#C5A880]">Transaction Updated</p>
                            <h3 class="mt-4 text-2xl font-extralight uppercase tracking-[0.18em] text-white">Agent Update Summary</h3>
                        </div>
                        <button type="button" @click="updateNoticeOpen = false" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-white/10 bg-white/5 text-slate-300 transition hover:border-[#C5A880] hover:text-[#C5A880]" aria-label="Close update summary">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="mt-6 space-y-3">
                        @foreach($transactionUpdate as $line)
                            @php
                                [$label, $value] = array_pad(explode(': ', $line, 2), 2, '');
                            @endphp
                            <div class="rounded-lg border border-white/10 bg-white/[0.04] px-4 py-3">
                                <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-slate-500">{{ $label }}</p>
                                <p class="mt-1 text-sm font-semibold text-slate-100">{{ $value }}</p>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" @click="updateNoticeOpen = false" class="mt-6 w-full rounded-full bg-[#C5A880] px-6 py-3 text-[10px] font-black uppercase tracking-[0.2em] text-slate-950 transition hover:bg-[#d8bf95]">
                        Got It
                    </button>
                </div>
            </div>
        @endif
    </main>
</x-app-layout>
