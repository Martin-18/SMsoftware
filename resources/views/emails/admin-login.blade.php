<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; background: #f8fafc; color: #1e293b; margin: 0; padding: 0; }
        .wrapper { max-width: 560px; margin: 40px auto; background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; }
        .header { background: #1e293b; padding: 28px 32px; }
        .header h1 { color: #fff; margin: 0; font-size: 20px; }
        .header span { color: #3b82f6; }
        .body { padding: 32px; font-size: 15px; line-height: 1.6; }
        .label { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #94a3b8; letter-spacing: .05em; margin: 16px 0 4px; }
        .warning { background: #fef3c7; color: #92400e; border-radius: 8px; padding: 14px 16px; font-size: 14px; margin-top: 24px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <h1>SM<span>software</span> — Ingreso al panel</h1>
        </div>
        <div class="body">
            <p>Alguien acaba de entrar al panel de administración de smsoftware.lat.</p>

            <div class="label">Fecha y hora (Colombia)</div>
            <div>{{ $loggedInAt->translatedFormat('j \d\e F \d\e Y, g:i a') }}</div>

            <div class="label">Dirección IP</div>
            <div>{{ $ip }}</div>

            <div class="label">Navegador</div>
            <div>{{ $userAgent !== '' ? $userAgent : 'Desconocido' }}</div>

            <div class="warning">
                Si fuiste tú, no tienes que hacer nada. Si no fuiste tú, cambia de inmediato la contraseña del panel
                (ADMIN_PASSWORD_HASH en el archivo .env del servidor) y la del correo.
            </div>
        </div>
    </div>
</body>
</html>
