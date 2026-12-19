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
        <div style="font-size:20px;font-weight:bold;">📬 Neue Newsletter-Anmeldung</div>
        <div style="font-size:13px;opacity:0.8;margin-top:4px;">Safari Mit Harry</div>
    </div>
    <div class="content">
        <table>
            <tr><td>E-Mail</td><td>{{ $subscriber->email }}</td></tr>
            @if($subscriber->name)
            <tr><td>Name</td><td>{{ $subscriber->name }}</td></tr>
            @endif
            <tr><td>Angemeldet</td><td>{{ $subscriber->created_at->format('d.m.Y H:i') }}</td></tr>
        </table>
    </div>
</div>
</body>
</html>
