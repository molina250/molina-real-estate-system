<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Molina Estate') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,300,200,500,600,700&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .flatpickr-calendar {
                background: #1a1a2e;
                border: 1px solid rgba(255, 255, 255, 0.1);
                box-shadow: 0 0 30px rgba(0, 0, 0, 0.5);
            }
            .flatpickr-calendar.open {
                display: block;
            }
            .flatpickr-months {
                background: #0f0f1e;
            }
            .flatpickr-prev-month, .flatpickr-next-month {
                color: #c5a880;
            }
            .flatpickr-prev-month:hover, .flatpickr-next-month:hover {
                background: rgba(197, 168, 128, 0.1);
            }
            .flatpickr-current-month {
                color: #ffffff;
            }
            .flatpickr-weekdays {
                background: #161625;
            }
            .flatpickr-weekday {
                color: #94a3b8;
                background: transparent;
            }
            .flatpickr-days {
                background: #1a1a2e;
            }
            .flatpickr-day {
                color: #cbd5e1;
                background: transparent;
                border: none;
            }
            .flatpickr-day:hover {
                background: rgba(197, 168, 128, 0.2);
                color: #c5a880;
            }
            .flatpickr-day.selected {
                background: #c5a880;
                color: #0a0a0a;
                border: 1px solid #c5a880;
            }
            .flatpickr-day.today {
                border: 1px solid #64748b;
                color: #c5a880;
            }
            .flatpickr-day.other-month {
                color: #475569;
            }
        </style>
    </head>
    <body class="bg-[#0a0a0a] font-['figtree'] antialiased text-slate-200 selection:bg-amber-400/50 selection:text-slate-900">
        <div class="min-h-screen relative overflow-hidden">
            <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(180deg,rgba(197,168,128,0.08)_0%,rgba(10,10,10,0)_28rem),linear-gradient(135deg,#0a0a0a_0%,#111827_48%,#0a0a0a_100%)]"></div>

            <div class="relative z-10">
                @include('layouts.navigation')

                @if (isset($header))
                    <header class="bg-slate-900/80 backdrop-blur-md border-b border-white/5 hover:border-amber-400/30 shadow-sm sticky top-16 z-40 transition-all duration-500">
                        <div class="mx-auto w-full max-w-[1600px] py-8 px-4 md:px-8 lg:px-16 text-white">
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <main class="w-full bg-[#0a0a0a] px-4 py-10 md:px-8 lg:px-16 2xl:px-20">
                    {{ $slot }}
                </main>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Initialize datetime-local picker for viewing_at
                const viewingAtInput = document.getElementById('viewing_at');
                if (viewingAtInput) {
                    flatpickr(viewingAtInput, {
                        enableTime: true,
                        dateFormat: 'Y-m-d H:i',
                        time_24hr: true,
                        minDate: 'today'
                    });
                }

                // Handle payment months calculation
                const paymentMonthsSelect = document.getElementById('payment_months');
                const offerAmountInput = document.getElementById('offer_amount');
                const monthlyBreakdown = document.getElementById('monthly_breakdown');
                const monthlyPaymentDisplay = document.getElementById('monthly_payment_display');
                const propertyPriceDisplay = document.getElementById('property_price_display');

                if (paymentMonthsSelect && offerAmountInput) {
                    // Get property price from the data attribute or from the page
                    let propertyPrice = 0;
                    const priceElement = document.querySelector('[data-property-price]');
                    if (priceElement) {
                        propertyPrice = parseFloat(priceElement.getAttribute('data-property-price'));
                    }

                    paymentMonthsSelect.addEventListener('change', function() {
                        const months = parseInt(this.value);
                        if (months && propertyPrice > 0) {
                            // Total offer is the full property price
                            offerAmountInput.value = propertyPrice;
                            const monthlyPayment = propertyPrice / months;
                            monthlyPaymentDisplay.textContent = '$' + monthlyPayment.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                            monthlyBreakdown.classList.remove('hidden');
                        } else {
                            offerAmountInput.value = '';
                            monthlyPaymentDisplay.textContent = '--';
                            monthlyBreakdown.classList.add('hidden');
                        }
                    });

                    // Trigger change event on page load if months are pre-selected
                    if (paymentMonthsSelect.value) {
                        paymentMonthsSelect.dispatchEvent(new Event('change'));
                    }
                }
            });
        </script>
    </body>
</html>
