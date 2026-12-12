<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<style>
    * { box-sizing: border-box; }
    body { font-family: Arial, Helvetica, sans-serif; margin: 0; padding: 0; color: #1a1a1a; font-size: 13px; }
    .page { padding: 36px 40px; }
    /* Header */
    .receipt-header { display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 24px; border-bottom: 2px solid #1F4D3A; margin-bottom: 24px; }
    .brand { font-size: 22px; font-weight: bold; color: #1F4D3A; }
    .brand span { color: #D4A017; }
    .receipt-title-block { text-align: right; }
    .receipt-label { font-size: 18px; font-weight: bold; color: #1F4D3A; letter-spacing: 1px; text-transform: uppercase; }
    .receipt-ref { font-size: 13px; color: #666; margin-top: 4px; }
    .receipt-date { font-size: 12px; color: #888; margin-top: 2px; }
    /* Status banner */
    .status-banner { border-radius: 8px; padding: 10px 18px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; }
    .status-banner.pending { background: #fef3c7; border: 1px solid #f0c842; }
    .status-banner.confirmed { background: #d1fae5; border: 1px solid #6ee7b7; }
    .status-banner.cancelled { background: #fee2e2; border: 1px solid #fca5a5; }
    .status-banner.completed { background: #e0f2fe; border: 1px solid #7dd3fc; }
    /* Sections */
    .section-title { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: #888; margin-bottom: 10px; }
    .info-box { background: #f8f6f3; border-radius: 8px; padding: 16px 20px; margin-bottom: 20px; }
    table.data-table { width: 100%; border-collapse: collapse; }
    table.data-table td { padding: 8px 0; border-bottom: 1px solid #eee; vertical-align: top; }
    table.data-table td:first-child { color: #888; width: 42%; font-size: 12px; }
    table.data-table td:last-child { font-weight: 600; }
    /* Pricing */
    .price-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
    .price-table td { padding: 8px 0; border-bottom: 1px dashed #ddd; font-size: 13px; }
    .price-table td:last-child { text-align: right; font-weight: 600; }
    .price-table tr.total td { border-top: 2px solid #1F4D3A; border-bottom: none; padding-top: 12px; font-size: 16px; color: #1F4D3A; font-weight: 700; }
    /* Payment status */
    .pay-badge { display: inline-block; padding: 3px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
    .pay-unpaid { background: #fee2e2; color: #b91c1c; }
    .pay-partial { background: #fef3c7; color: #92400e; }
    .pay-paid { background: #d1fae5; color: #065f46; }
    /* Footer */
    .receipt-footer { margin-top: 32px; padding-top: 16px; border-top: 1px solid #eee; text-align: center; font-size: 11px; color: #aaa; }
    .two-col { display: flex; gap: 20px; }
    .two-col > div { flex: 1; }
    .watermark { position: fixed; bottom: 40px; right: 40px; font-size: 64px; font-weight: 900; color: rgba(31,77,58,0.04); transform: rotate(-30deg); white-space: nowrap; pointer-events: none; }
</style>
</head>
<body>
<div class="page">
    <div class="watermark">SAFARI MIT HARRY</div>

    <!-- Header -->
    <div class="receipt-header">
        <div>
            <div class="brand">Safari <span>Mit Harry</span></div>
            <div style="font-size:11px;color:#888;margin-top:4px;">Arusha, Tansania</div>
            <div style="font-size:11px;color:#888;">{{ \App\Models\Setting::get('contact_email', 'info@safari-mit-harry.de') }}</div>
        </div>
        <div class="receipt-title-block">
            <div class="receipt-label">Buchungsbeleg</div>
            <div class="receipt-ref">Ref: <strong>{{ $booking->booking_ref }}</strong></div>
            <div class="receipt-date">Datum: {{ $booking->created_at->format('d.m.Y H:i') }}</div>
        </div>
    </div>

    <!-- Status Banner -->
    @php
        $bookingStatus = $booking->status;
        $bannerClass = match($bookingStatus) { 'confirmed' => 'confirmed', 'cancelled' => 'cancelled', 'completed' => 'completed', default => 'pending' };
        $statusLabels = ['pending' => 'Buchungsstatus: Ausstehend', 'confirmed' => 'Buchungsstatus: Bestätigt', 'cancelled' => 'Buchungsstatus: Storniert', 'completed' => 'Buchungsstatus: Abgeschlossen'];
        $payLabels = ['unpaid' => 'Nicht bezahlt', 'partial' => 'Teilweise bezahlt', 'paid' => 'Bezahlt', 'refunded' => 'Erstattet'];
        $payClass = match($booking->payment_status) { 'paid' => 'pay-paid', 'partial' => 'pay-partial', 'refunded' => 'pay-unpaid', default => 'pay-unpaid' };
    @endphp
    <div class="status-banner {{ $bannerClass }}">
        <strong>{{ $statusLabels[$bookingStatus] ?? $bookingStatus }}</strong>
        <span class="pay-badge {{ $payClass }}">{{ $payLabels[$booking->payment_status] ?? $booking->payment_status }}</span>
    </div>

    <div class="two-col">
        <!-- Guest Details -->
        <div>
            <div class="section-title">Gast-Informationen</div>
            <div class="info-box">
                <table class="data-table">
                    <tr><td>Name</td><td>{{ $booking->full_name }}</td></tr>
                    <tr><td>E-Mail</td><td>{{ $booking->email }}</td></tr>
                    <tr><td>Telefon</td><td>{{ $booking->phone }}</td></tr>
                    @if($booking->nationality)
                    <tr><td>Nationalität</td><td>{{ $booking->nationality }}</td></tr>
                    @endif
                    @if($booking->passport_number)
                    <tr><td>Passnummer</td><td>{{ $booking->passport_number }}</td></tr>
                    @endif
                </table>
            </div>
        </div>

        <!-- Tour Details -->
        <div>
            <div class="section-title">Reise-Informationen</div>
            <div class="info-box">
                <table class="data-table">
                    <tr><td>Tour</td><td>{{ $booking->tour->title_de }}</td></tr>
                    <tr><td>Reisedatum</td><td>{{ $booking->travel_date->format('d.m.Y') }}</td></tr>
                    <tr><td>Erwachsene</td><td>{{ $booking->adults }}</td></tr>
                    <tr><td>Kinder</td><td>{{ $booking->children }}</td></tr>
                    @if($booking->special_requests)
                    <tr><td>Sonderwünsche</td><td>{{ Str::limit($booking->special_requests, 80) }}</td></tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- Pricing Breakdown -->
    <div class="section-title">Preisübersicht</div>
    <div class="info-box">
        <table class="price-table">
            <tr>
                <td>{{ $booking->adults }} × Erwachsene</td>
                <td>{{ $booking->currency }} {{ number_format($booking->adult_price * $booking->adults, 2) }}</td>
            </tr>
            @if($booking->children > 0)
            <tr>
                <td>{{ $booking->children }} × Kinder</td>
                <td>{{ $booking->currency }} {{ number_format($booking->child_price * $booking->children, 2) }}</td>
            </tr>
            @endif
            @if($booking->accommodation_price > 0)
            <tr>
                <td>Unterkunft</td>
                <td>{{ $booking->currency }} {{ number_format($booking->accommodation_price, 2) }}</td>
            </tr>
            @endif
            <tr class="total">
                <td>Gesamtbetrag</td>
                <td>{{ $booking->currency }} {{ number_format($booking->total_amount, 2) }}</td>
            </tr>
        </table>
    </div>

    <!-- Footer -->
    <div class="receipt-footer">
        Safari Mit Harry · Arusha, Tansania · {{ \App\Models\Setting::get('contact_email', 'info@safari-mit-harry.de') }}<br>
        Dieser Beleg wurde automatisch erstellt am {{ now()->format('d.m.Y \u\m H:i \U\h\r') }}.
    </div>
</div>
</body>
</html>
