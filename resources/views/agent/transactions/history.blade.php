<x-app-layout>
    @php
        $completionSummary = session('transaction_complete');
        $fallbackImage = 'https://images.unsplash.com/photo-1600607687920-4e3b72124a37?auto=format&fit=crop&w=1800&q=85';
        $statuses = \App\Models\PropertyTransaction::ACTIVE_TRANSACTION_STATUSES;

        $imageUrl = function ($property) use ($fallbackImage) {
            if (! $property?->thumbnail) {
                return $fallbackImage;
            }

            return str_starts_with($property->thumbnail, 'http')
                ? $property->thumbnail
                : asset('storage/' . $property->thumbnail);
        };

        $statusClasses = [
            'closed' => 'border-emerald-400/40 bg-emerald-400/10 text-emerald-300',
            'cancelled' => 'border-red-400/40 bg-red-400/10 text-red-300',
        ];
    @endphp

    <main x-data="{ completionNoticeOpen: @js((bool) $completionSummary) }" class="min-h-screen bg-[#0a0a0a] text-slate-200">
        <section class="relative -mx-4 -mt-10 overflow-hidden px-4 py-16 md:-mx-8 md:px-8 lg:-mx-16 lg:px-16 2xl:-mx-20 2xl:px-20">
            <div class="absolute inset-0">
                <img src="{{ $fallbackImage }}" alt="" class="h-full w-full object-cover opacity-20">
                <div class="absolute inset-0 bg-gradient-to-b from-black/85 via-[#0a0a0a]/90 to-[#0a0a0a]"></div>
            </div>

            <div class="relative mx-auto w-full max-w-[1600px]">
                @if (session('success'))
                    <div class="mb-8 border-l border-emerald-400/60 bg-emerald-400/10 px-5 py-4 text-sm font-light text-emerald-200">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-8 border-l border-red-400/60 bg-red-400/10 px-5 py-4 text-sm font-light text-red-200">
                        {{ session('error') }}
                    </div>
                @endif

                <p class="mb-4 text-[11px] font-bold uppercase tracking-[0.35em] text-[#C5A880]">Agent Records</p>
                <h1 class="max-w-5xl text-4xl font-extralight uppercase leading-tight tracking-[0.18em] text-white sm:text-5xl">
                    Transaction History
                </h1>
                <p class="mt-5 max-w-3xl text-sm font-light leading-7 text-slate-400">
                    Review completed and cancelled transactions with customer, payment, viewing, and final status details.
                </p>
            </div>
        </section>

        <section class="mx-auto w-full max-w-[1600px] pb-24">
            <div class="overflow-x-auto rounded-lg border border-white/10 bg-white/[0.03] shadow-[0_30px_90px_rgba(0,0,0,0.4)]">
                <table class="w-full min-w-[1100px] text-left">
                    <thead class="border-b border-white/10 bg-black/35 text-[10px] font-bold uppercase tracking-[0.24em] text-slate-500">
                        <tr>
                            <th class="px-6 py-5">Property</th>
                            <th class="px-6 py-5">Customer</th>
                            <th class="px-6 py-5">Status</th>
                            <th class="px-6 py-5">Viewing</th>
                            <th class="px-6 py-5">Payment</th>
                            <th class="px-6 py-5">Final Value</th>
                            <th class="px-6 py-5 text-right">Details</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse($transactions as $transaction)
                            @php
                                $property = $transaction->property;
                                $offerAmount = $transaction->offer_amount ?: $property?->price;
                                $monthlyPayment = $offerAmount && $transaction->payment_months
                                    ? $offerAmount / $transaction->payment_months
                                    : null;
                            @endphp

                            <tr class="transition hover:bg-white/[0.04]">
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ $imageUrl($property) }}" alt="{{ $property?->name ?? 'Transaction property' }}" class="h-16 w-16 rounded-lg object-cover">
                                        <div>
                                            <h2 class="font-light uppercase tracking-[0.16em] text-white">{{ $property?->name ?? 'Deleted Property' }}</h2>
                                            <p class="mt-1 text-xs text-slate-500">{{ $property?->location ?? 'Private address on request' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <p class="text-sm text-slate-200">{{ $transaction->customer?->name ?? 'Customer' }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $transaction->customer?->email ?? 'No email available' }}</p>
                                </td>
                                <td class="px-6 py-5">
                                    <span class="rounded-full border px-4 py-2 text-[10px] font-bold uppercase tracking-[0.2em] {{ $statusClasses[$transaction->status] ?? 'border-slate-500/40 bg-slate-500/10 text-slate-300' }}">
                                        {{ $statuses[$transaction->status] ?? ucfirst($transaction->status) }}
                                    </span>
                                    <p class="mt-3 text-xs text-slate-500">{{ $transaction->updated_at?->format('M d, Y g:i A') }}</p>
                                </td>
                                <td class="px-6 py-5 text-sm text-slate-300">
                                    {{ $transaction->viewing_at?->format('M d, Y g:i A') ?? 'Not scheduled' }}
                                </td>
                                <td class="px-6 py-5">
                                    <p class="text-sm text-slate-300">{{ $transaction->payment_months ? $transaction->payment_months . ' Months' : 'Not negotiated' }}</p>
                                    @if($monthlyPayment)
                                        <p class="mt-1 text-xs text-[#C5A880]">${{ number_format($monthlyPayment, 2) }} monthly</p>
                                    @endif
                                </td>
                                <td class="px-6 py-5 text-lg font-light text-[#C5A880]">
                                    {{ $offerAmount ? '$' . number_format($offerAmount, 0) : '-' }}
                                </td>
                                <td class="px-6 py-5 text-right">
                                    <a href="{{ route('transactions.show', $transaction) }}" class="inline-flex rounded-full border border-[#C5A880]/40 px-5 py-3 text-[10px] font-bold uppercase tracking-[0.2em] text-[#C5A880] transition hover:bg-[#C5A880] hover:text-slate-950">
                                        Open Record
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center text-sm font-light text-slate-400">
                                    No completed or cancelled transactions yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transactions->hasPages())
                <div class="mt-10">
                    {{ $transactions->links() }}
                </div>
            @endif
        </section>

        @if($completionSummary)
            <div x-show="completionNoticeOpen" x-transition.opacity class="fixed inset-0 z-[120] flex items-center justify-center bg-black/75 px-4 backdrop-blur-md" style="display: none;">
                <div class="w-full max-w-lg rounded-[1.5rem] border border-[#C5A880]/30 bg-[#0a0a0a] p-6 shadow-[0_30px_90px_rgba(0,0,0,0.7)]">
                    <div class="flex items-start justify-between gap-5">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#C5A880]">Transaction Complete</p>
                            <h3 class="mt-4 text-2xl font-extralight uppercase tracking-[0.18em] text-white">Moved To History</h3>
                        </div>
                        <button type="button" @click="completionNoticeOpen = false" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-white/10 bg-white/5 text-slate-300 transition hover:border-[#C5A880] hover:text-[#C5A880]" aria-label="Close completion summary">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="mt-6 space-y-3">
                        @foreach($completionSummary as $line)
                            @php
                                [$label, $value] = array_pad(explode(': ', $line, 2), 2, '');
                            @endphp
                            <div class="rounded-lg border border-white/10 bg-white/[0.04] px-4 py-3">
                                <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-slate-500">{{ $label }}</p>
                                <p class="mt-1 text-sm font-semibold text-slate-100">{{ $value }}</p>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" @click="completionNoticeOpen = false" class="mt-6 w-full rounded-full bg-[#C5A880] px-6 py-3 text-[10px] font-black uppercase tracking-[0.2em] text-slate-950 transition hover:bg-[#d8bf95]">
                        Got It
                    </button>
                </div>
            </div>
        @endif
    </main>
</x-app-layout>
