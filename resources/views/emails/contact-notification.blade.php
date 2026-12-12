<!DOCTYPE html>
<html lang="de">
<head><meta charset="UTF-8"><style>body{font-family:Arial,sans-serif;background:#f5f5f5;}
.wrapper{max-width:560px;margin:0 auto;background:white;border-radius:12px;overflow:hidden;}
.header{background:#1F4D3A;padding:24px;color:white;text-align:center;}
.content{padding:32px;}table{width:100%;border-collapse:collapse;}
td{padding:10px 0;border-bottom:1px solid #f0f0f0;font-size:14px;}
td:first-child{color:#888;width:35%;}td:last-child{font-weight:600;}</style></head>
<body>
<div class="wrapper">
    <div class="header">
        <div style="font-size:20px;font-weight:bold;">✉️ Neue Kontaktanfrage</div>
        <div style="font-size:13px;opacity:0.8;margin-top:4px;">Safari Mit Harry</div>
    </div>
    <div class="content">
        <h2 style="color:#1F4D3A;margin-bottom:20px;">{{ $contactMessage->subject }}</h2>
        <table>
            <tr><td>Name</td><td>{{ $contactMessage->name }}</td></tr>
            <tr><td>E-Mail</td><td>{{ $contactMessage->email }}</td></tr>
            @if($contactMessage->phone)
            <tr><td>Telefon</td><td>{{ $contactMessage->phone }}</td></tr>
            @endif
            <tr><td>Eingegangen</td><td>{{ $contactMessage->created_at->format('d.m.Y H:i') }}</td></tr>
        </table>

        <div style="margin-top:24px;background:#f8fafc;border-radius:10px;padding:20px;font-size:14px;line-height:1.7;color:#374151;white-space:pre-wrap;">{{ $contactMessage->message }}</div>

        <div style="text-align:center;margin-top:24px;">
            <a href="{{ route('admin.messages.show', $contactMessage) }}"
               style="display:inline-block;background:#1F4D3A;color:white;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:bold;">
                Im Admin-Panel ansehen
            </a>
        </div>
        <p style="font-size:12px;color:#94a3b8;text-align:center;margin-top:18px;">
            Sie können direkt auf diese E-Mail antworten – die Antwort geht an {{ $contactMessage->email }}.
        </p>
    </div>
</div>
</body>
</html>
