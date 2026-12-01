<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode Verifikasi Weddintation</title>
</head>
<body style="margin:0;padding:0;background:#f8f5f2;font-family:Arial,Helvetica,sans-serif;color:#1f2937">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f8f5f2;padding:32px 16px">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #eadfd6">
                <tr>
                    <td style="background:#6b1f2a;padding:28px 32px;text-align:center">
                        <div style="font-size:13px;letter-spacing:3px;text-transform:uppercase;color:#e8c9a0;margin-bottom:6px">Weddintation</div>
                        <div style="font-size:22px;font-weight:bold;color:#ffffff">Verifikasi Email</div>
                    </td>
                </tr>
                <tr>
                    <td style="padding:32px">
                        <p style="margin:0 0 12px;font-size:15px">Halo <strong>{{ $user->name }}</strong>,</p>
                        <p style="margin:0 0 24px;font-size:15px;line-height:1.6;color:#4b5563">
                            Gunakan kode berikut untuk menyelesaikan pendaftaran akun Weddintation Anda:
                        </p>
                        <div style="text-align:center;margin:0 0 24px">
                            <div style="display:inline-block;background:#fdf6ef;border:1px dashed #c9a36a;border-radius:12px;padding:16px 28px;font-size:34px;font-weight:bold;letter-spacing:10px;color:#6b1f2a;font-family:'Courier New',monospace">
                                {{ $code }}
                            </div>
                        </div>
                        <p style="margin:0 0 8px;font-size:14px;color:#4b5563">
                            Kode berlaku selama <strong>10 menit</strong>. Jangan bagikan kode ini kepada siapa pun.
                        </p>
                        <p style="margin:0;font-size:14px;color:#4b5563">
                            Jika Anda tidak merasa mendaftar di Weddintation, abaikan email ini.
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:18px 32px;background:#faf7f4;border-top:1px solid #eadfd6;text-align:center;font-size:12px;color:#9ca3af">
                        Weddintation &middot; Undangan pernikahan digital
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
