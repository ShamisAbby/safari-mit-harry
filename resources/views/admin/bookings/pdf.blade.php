<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1a1a1a; margin: 0; padding: 20px; }
        .header { background: #1F4D3A; color: white; padding: 30px; margin: -20px -20px 30px; text-align: center; }
        .logo { font-size: 28px; font-weight: bold; }
        .logo span { color: #D4A017; }
        h2 { font-size: 18px; color: #1F4D3A; border-bottom: 2px solid #D4A017; padding-bottom: 8px; margin-bottom: 16px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .field { margin-bottom: 12px; }
        .field-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #888; margin-bottom: 2px; }
        .field-value { font-weight: bold; font-size: 13px; }
        .total-box { background: #1F4D3A; color: white; padding: 20px; border-radius: 8px; text-align: center; margin-top: 20px; }
        .total-label { font-size: 12px; opacity: 0.8; }
        .total-amount { font-size: 32px; font-weight: bold; color: #D4A017; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef9c3; color: #854d0e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #e2e8f0; text-align: center; font-size: 10px; color: #94a3b8; }
    </style>
</head>
<body>
<div class="header">
    <div class="logo">Safari <span>Mit Harry</span></div>
    <div style="font-size:13px;opacity:0.8;margin-top:6px;">BUCHUNGSBESTÄTIGUNG</div>
</div>

<div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:30px;">
    <div>
        <h2>Buchungsdetails</h2>
        <div class="field">
            <div class="field-label">Buchungsreferenz</div>
            <div class="field-value" style="font-size:20px;color:#1F4D3A;">{{ $booking->booking_ref }}</div>
        </div>
    </div>
    <div style="text-align:right;">
        <div class="field-label">Status</div>
        <span class="badge badge-{{ ['confirmed'=>'success','pending'=>'warning','cancelled'=>'danger'][$booking->status]??'warning' }}">
            {{ strtoupper($booking->status) }}
        </span>
        <div style="margin-top:8px;" class="field-label">Buchungsdatum</div>
        <div>{{ $booking->created_at->format('d.m.Y') }}</div>
    </div>
</div>

<h2>Gastinformationen</h2>
<table style="width:100%;border-collapse:collapse;margin-bottom:24px;">
    <tr>
        <td style="padding:8px 0;width:50%;"><span class="field-label">Name</span><br><strong>{{ $booking->full_name }}</strong></td>
        <td style="padding:8px 0;"><span class="field-label">E-Mail</span><br>{{ $booking->email }}</td>
    </tr>
    <tr>
        <td style="padding:8px 0;"><span class="field-label">Telefon</span><br>{{ $booking->phone }}</td>
        <td style="padding:8px 0;"><span class="field-label">Nationalität</span><br>{{ $booking->nationality ?? '' }}</td>
    </tr>
</table>

<h2>Tourdetails</h2>
<table style="width:100%;border-collapse:collapse;margin-bottom:24px;">
    <tr>
        <td style="padding:8px 0;width:50%;"><span class="field-label">Tour</span><br><strong>{{ $booking->tour->title_de }}</strong></td>
        <td style="padding:8px 0;"><span class="field-label">Reisedatum</span><br><strong>{{ $booking->travel_date->format('d.m.Y') }}</strong></td>
    </tr>
    <tr>
        <td style="padding:8px 0;"><span class="field-label">Erwachsene</span><br>{{ $booking->adults }}</td>
        <td style="padding:8px 0;"><span class="field-label">Kinder</span><br>{{ $booking->children }}</td>
    </tr>
    @if($booking->accommodation)
    <tr>
        <td style="padding:8px 0;" colspan="2"><span class="field-label">Unterkunft</span><br>{{ $booking->accommodation->name }}</td>
    </tr>
    @endif
</table>

<h2>Preisübersicht</h2>
<table style="width:100%;border-collapse:collapse;margin-bottom:10px;">
    <tr><td style="padding:8px 0;border-bottom:1px solid #f0f0f0;">Erwachsene ({{ $booking->adults }} × €{{ number_format($booking->adult_price,0) }})</td><td style="text-align:right;font-weight:bold;">€{{ number_format($booking->adult_price*$booking->adults,0) }}</td></tr>
    @if($booking->children > 0)
    <tr><td style="padding:8px 0;border-bottom:1px solid #f0f0f0;">Kinder ({{ $booking->children }} × €{{ number_format($booking->child_price,0) }})</td><td style="text-align:right;font-weight:bold;">€{{ number_format($booking->child_price*$booking->children,0) }}</td></tr>
    @endif
    @if($booking->accommodation_price > 0)
    <tr><td style="padding:8px 0;border-bottom:1px solid #f0f0f0;">Unterkunft</td><td style="text-align:right;font-weight:bold;">€{{ number_format($booking->accommodation_price,0) }}</td></tr>
    @endif
</table>

<div class="total-box">
    <div class="total-label">GESAMTPREIS</div>
    <div class="total-amount">€{{ number_format($booking->total_amount,0) }} {{ $booking->currency }}</div>
    <div style="font-size:11px;opacity:0.6;margin-top:4px;">Zahlungsstatus: {{ ucfirst($booking->payment_status) }}</div>
</div>

<div class="footer">
    Safari Mit Harry · info@safari-mit-harry.de · Arusha, Tansania<br>
    Dieses Dokument wurde automatisch erstellt am {{ now()->format('d.m.Y H:i') }}
</div>
</body>
</html>
