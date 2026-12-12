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
        .info-item strong { font-size: 15px; color: #1a1a1a; }
        .footer { background: #1a1a1a; color: rgba(255,255,255,0.6); padding: 24px 40px; text-align: center; font-size: 12px; }
        .btn { display: inline-block; background: #D4A017; color: #1a1a1a; padding: 14px 32px; border-radius: 50px; text-decoration: none; font-weight: bold; margin-top: 16px; }
        .badge { display: inline-block; background: rgba(212,160,23,0.15); color: #92400e; font-size: 12px; font-weight: 700; padding: 4px 14px; border-radius: 20px; letter-spacing: 1px; text-transform: uppercase; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="header">
        <div class="logo">Safari <span>Mit Harry</span></div>
        <div style="margin-top:8px;font-size:14px;opacity:0.85;">Ihre Anfrage ist eingegangen!</div>
    </div>
    <div class="content">
        <h1 style="font-size:26px;color:#1a1a1a;margin-bottom:8px;">Vielen Dank für Ihre Anfrage</h1>
        <p style="color:#555;font-size:15px;line-height:1.7;">
            Liebe/r {{ $enquiry->first_name }},<br><br>
            Ihre unverbindliche Reiseanfrage für <strong>{{ $enquiry->tour->title_de }}</strong> ist erfolgreich bei uns eingegangen. Unser Team wird sich innerhalb von <strong>24 Stunden</strong> persönlich bei Ihnen melden.
        </p>

        <div class="ref-box">
            <div style="font-size:12px;opacity:0.8;margin-bottom:8px;letter-spacing:2px;text-transform:uppercase;">Ihre Anfrage-Referenz</div>
            <div class="ref-num">{{ $enquiry->enquiry_ref }}</div>
            <div style="font-size:12px;opacity:0.6;margin-top:8px;">Bitte bewahren Sie diese Nummer auf</div>
        </div>

        <!-- Receipt / Summary -->
        <h3 style="color:#1F4D3A;font-size:16px;margin-bottom:4px;">Zusammenfassung Ihrer Anfrage</h3>
        <div class="info-grid">
            <div class="info-item"><label>Tour</label><strong>{{ $enquiry->tour->title_de }}</strong></div>
            @if($enquiry->travel_date)
            <div class="info-item"><label>Reisedatum</label><strong>{{ $enquiry->travel_date->format('d.m.Y') }}</strong></div>
            @else
            <div class="info-item"><label>Reisedatum</label><strong>Noch offen</strong></div>
            @endif
            <div class="info-item"><label>Erwachsene</label><strong>{{ $enquiry->adults }}</strong></div>
            <div class="info-item"><label>Kinder</label><strong>{{ $enquiry->children }}</strong></div>
            <div class="info-item"><label>Name</label><strong>{{ $enquiry->full_name }}</strong></div>
            <div class="info-item"><label>E-Mail</label><strong>{{ $enquiry->email }}</strong></div>
        </div>

        <div style="text-align:center;padding:16px;background:#f8f6f3;border-radius:10px;margin:16px 0;">
            <div style="font-size:13px;color:#555;">Status</div>
            <div class="badge" style="margin-top:6px;">Neu eingegangen – Angebot in Bearbeitung</div>
        </div>

        @if($enquiry->message)
        <div style="background:#f8f6f3;border-left:3px solid #D4A017;padding:16px 20px;border-radius:0 10px 10px 0;margin:16px 0;">
            <div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#888;margin-bottom:6px;">Ihre Nachricht</div>
            <p style="color:#555;font-size:14px;line-height:1.6;margin:0;">{{ $enquiry->message }}</p>
        </div>
        @endif

        <h3 style="color:#1F4D3A;margin-top:28px;">Nächste Schritte:</h3>
        <ol style="color:#555;line-height:2;padding-left:20px;font-size:14px;">
            <li>Unser Team prüft Ihre Anfrage und erstellt ein individuelles Angebot</li>
            <li>Sie erhalten innerhalb von 24 Stunden eine persönliche Antwort per E-Mail</li>
            <li>Bei Fragen können Sie uns jederzeit direkt kontaktieren</li>
        </ol>

        <div style="text-align:center;margin-top:30px;">
            <p style="color:#555;font-size:14px;">Fragen? Kontaktieren Sie uns sofort über WhatsApp:</p>
            <a href="https://wa.me/{{ str_replace(['+', ' '], '', \App\Models\Setting::get('whatsapp_number', '255700000000')) }}" class="btn">
                WhatsApp schreiben
            </a>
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
