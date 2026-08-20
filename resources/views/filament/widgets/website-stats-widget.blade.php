<x-filament-widgets::widget>
    <x-filament::section>
        <style>
            .custom-widget-container { font-family: inherit; }
            .custom-header-row { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; }
            .custom-title { font-size: 1.5rem; font-weight: bold; margin: 0; line-height: 1.2; }
            .custom-subtitle { font-size: 0.875rem; color: #6b7280; margin-top: 0.25rem; }
            .custom-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
            .custom-label { font-size: 0.875rem; font-weight: 500; color: #6b7280; margin: 0 0 0.25rem 0; }
            .custom-value { font-size: 1.125rem; font-weight: bold; margin: 0; }
            .custom-value-sub { font-size: 0.875rem; font-weight: normal; color: #6b7280; }
            .custom-badge { padding: 0.25rem 0.75rem; font-size: 0.75rem; font-weight: bold; border-radius: 9999px; }
            .custom-badge-active { background-color: #d1fae5; color: #047857; }
            .custom-badge-warning { background-color: #fef3c7; color: #b45309; }
            .custom-badge-danger { background-color: #fee2e2; color: #b91c1c; }
            .custom-btn { display: block; width: 100%; padding: 0.625rem 1rem; font-size: 0.875rem; font-weight: 600; color: white; background-color: #4f46e5; border-radius: 0.5rem; text-align: center; text-decoration: none; transition: background-color 0.2s ease; }
            .custom-btn:hover { background-color: #4338ca; }
            
            /* Dark Mode Adjustments */
            .dark .custom-subtitle, .dark .custom-label, .dark .custom-value-sub { color: #9ca3af; }
            .dark .custom-badge-active { background-color: rgba(6, 78, 59, 0.3); color: #34d399; }
            .dark .custom-badge-warning { background-color: rgba(120, 53, 15, 0.3); color: #fbbf24; }
            .dark .custom-badge-danger { background-color: rgba(127, 29, 29, 0.3); color: #f87171; }
        </style>

        <div class="custom-widget-container">
            <div class="custom-header-row">
                <div>
                    <h2 class="custom-title">Website PJPM</h2>
                    <p class="custom-subtitle">dentherapistmsia.com</p>
                </div>
                <div>
                    @php
                        $badgeClass = 'custom-badge-active';
                        if ($expirationStatus === 'Expiring Soon') $badgeClass = 'custom-badge-warning';
                        if ($expirationStatus === 'Expired') $badgeClass = 'custom-badge-danger';
                    @endphp
                    <span class="custom-badge {{ $badgeClass }}">
                        {{ $expirationStatus }}
                    </span>
                </div>
            </div>

            <div class="custom-grid">
                <div>
                    <p class="custom-label">Price</p>
                    <p class="custom-value">RM {{ $price }} <span class="custom-value-sub">/ {{ $billingCycle }}</span></p>
                </div>
                <div>
                    <p class="custom-label">Expires On</p>
                    <p class="custom-value" style="font-weight: 500;">{{ $expirationDateFormatted }}</p>
                </div>
            </div>

            <a href="https://fsystemhub.com" target="_blank" class="custom-btn">
                Make Payment
            </a>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>