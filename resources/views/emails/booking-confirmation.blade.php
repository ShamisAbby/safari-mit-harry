<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
        .wrapper { max-width: 600px; margin: 0 auto; background: white; }
        .header { background: linear-gradient(135deg, #1F4D3A, #2D6B52); padding: 40px; text-align: center; color: white; }
        .logo { font-size: 28px; font-weight: bold; }
        .logo span { color: #D4A017; }
        .content { padding: 40px; }
        .ref-box { background: #1F4D3A; color: white; text-align: center; padding: 20px; border-radius: 12px; margin: 24px 0; }
        .ref-num { font-size: 28px; font-weight: bold; letter-spacing: 3px; color: #D4A017; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; background: #f8f6f3; padding: 20px; border-radius: 10px; margin: 20px 0; }
        .info-item label { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #888; display: block; margin-bottom: 4px; }
        .info-item strong { font-size: 15px; }
        .total { font-size: 24px; font-weight: bold; color: #1F4D3A; }
        .footer { background: #1a1a1a; color: rgba(255,255,255,0.6); padding: 24px 40px; text-align: center; font-size: 12px; }
        .btn { display: inline-block; background: #D4A017; color: #1a1a1a; padding: 14px 32px; border-radius: 50px; text-decoration: none; font-weight: bold; margin-top: 16px; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="header">
        <div class="logo">Safari <span>Mit Harry</span></div>
        <div style="margin-top:8px;font-size:14px;opacity:0.85;">Ihr Safari-Abenteuer beginnt hier!</div>
    </div>
    <div class="content">
        <h1 style="font-size:28px;color:#1a1a1a;margin-bottom:8px;">Buchungsbestätigung</h1>
        <p style="color:#555;font-size:16px;line-height:1.7;">Liebe/r {{ $booking->first_name }},<br><br>
        vielen Dank für Ihre Buchungsanfrage bei Safari Mit Harry! Wir haben Ihre Anfrage erhalten und werden uns innerhalb von 24 Stunden bei Ihnen melden.</p>

        <div class="ref-box">
            <div style="font-size:12px;opacity:0.8;margin-bottom:8px;letter-spacing:2px;text-transform:uppercase;">Ihre Buchungsreferenz</div>
            <div class="ref-num">{{ $booking->booking_ref }}</div>
            <div style="font-size:12px;opacity:0.6;margin-top:8px;">Bitte bewahren Sie diese Nummer auf</div>
        </div>

        <div class="info-grid">
            <div class="info-item"><label>Tour</label><strong>{{ $booking->tour->title_de }}</strong></div>
            <div class="info-item"><label>Reisedatum</label><strong>{{ $booking->travel_date->format('d.m.Y') }}</strong></div>
            <div class="info-item"><label>Erwachsene</label><strong>{{ $booking->adults }}</strong></div>
            <div class="info-item"><label>Kinder</label><strong>{{ $booking->children }}</strong></div>
        </div>

        <div style="text-align:center;padding:20px 0;border-top:2px solid #f0f0f0;border-bottom:2px solid #f0f0f0;margin:20px 0;">
            <div style="font-size:13px;color:#888;margin-bottom:4px;">Gesamtbetrag</div>
            <div class="total">€{{ number_format($booking->total_amount, 0) }} {{ $booking->currency }}</div>
        </div>

        <h3 style="color:#1F4D3A;">Nächste Schritte:</h3>
        <ol style="color:#555;line-height:2;padding-left:20px;">
            <li>Unser Team prüft Ihre Buchung</li>
            <li>Sie erhalten eine persönliche Bestätigung per E-Mail oder Telefon</li>
            <li>Nach der Bestätigung erhalten Sie alle Details zu Ihrer Safari</li>
        </ol>

        <div style="text-align:center;margin-top:30px;">
            <p style="color:#555;">Fragen? Kontaktieren Sie uns direkt:</p>
            <a href="https://wa.me/{{ str_replace(['+', ' '], '', \App\Models\Setting::get('whatsapp_number', '255700000000')) }}" class="btn">WhatsApp schreiben</a>
        </div>
    </div>
    <div class="footer">
        <strong style="color:white;">Safari Mit Harry</strong><br>
        {{ \App\Models\Setting::get('contact_email', 'info@safari-mit-harry.de') }} · {{ \App\Models\Setting::get('contact_phone') }}<br>
        Arusha, Tansania
    </div>
</div>
</body>
</html>
