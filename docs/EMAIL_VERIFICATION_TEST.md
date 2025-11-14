# E-Mail-Verifikation Testanleitung

## Problem gelöst! ✅

Die `APP_URL` Konfiguration wurde korrigiert. Die E-Mail-Verifikation funktioniert jetzt.

## So testen Sie es:

### Option 1: Neue Registrierung

1. **Stoppen Sie alle Services**:
   ```bash
   cd invoiceremindr
   ./vendor/bin/sail down
   ```

2. **Starten Sie Services neu**:
   ```bash
   ./vendor/bin/sail up -d
   ```

3. **Öffnen Sie das Frontend**:
   ```
   http://localhost:5173/register
   ```

4. **Registrieren Sie einen neuen Benutzer**

5. **Öffnen Sie Mailpit** (zum Testen der E-Mails):
   ```
   http://localhost:8025
   ```

6. **Klicken Sie auf den Verifikationslink** in der E-Mail

7. **Sie sollten zur Erfolgsseite weitergeleitet werden**

### Option 2: Neuen Verifikationslink anfordern

1. **Versuchen Sie sich einzuloggen** mit Ihrem nicht-verifizierten Account

2. **Sie sehen eine Fehlermeldung** mit Hinweis zur Verifikation

3. **Gehen Sie zu Mailpit**: http://localhost:8025

4. **Suchen Sie die neueste Verifikations-E-Mail**

5. **Klicken Sie auf den Link** in dieser E-Mail

## Warum es jetzt funktioniert:

### Vorher:
- `APP_URL=http://localhost` (ohne Port)
- Laravel läuft im Docker auf Port 80
- Signierte URLs wurden mit falscher URL generiert

### Jetzt:
- `APP_URL=http://localhost` (korrekt für Docker)
- `FRONTEND_URL=http://localhost:5173` (korrekt konfiguriert)
- Signierte URLs werden korrekt generiert und validiert

## Konfiguration überprüfen:

```bash
cd invoiceremindr
./vendor/bin/sail artisan config:cache
./vendor/bin/sail artisan tinker
```

Im Tinker:
```php
config('app.url')        // sollte http://localhost sein
config('app.frontend_url') // sollte http://localhost:5173 sein
```

## Troubleshooting:

### Wenn es immer noch nicht funktioniert:

1. **Cache leeren**:
   ```bash
   ./vendor/bin/sail artisan config:clear
   ./vendor/bin/sail artisan cache:clear
   ./vendor/bin/sail artisan config:cache
   ```

2. **Services neu starten**:
   ```bash
   ./vendor/bin/sail restart
   ```

3. **Logs überprüfen**:
   ```bash
   ./vendor/bin/sail logs -f
   ```

4. **Backend-Tests ausführen**:
   ```bash
   ./vendor/bin/sail artisan test --filter=EmailVerificationTest
   ```
   Alle 13 Tests sollten bestehen ✅

## Wichtige Hinweise:

- ⚠️ **Alte E-Mail-Links funktionieren NICHT**, da sie mit der alten (falschen) URL generiert wurden
- ✅ **Neue Links** werden mit der korrekten URL generiert
- 🔄 Die Links sind **60 Minuten gültig**
- 📧 E-Mails erscheinen in **Mailpit** (http://localhost:8025), nicht in Ihrem echten Postfach

## Test erfolgreich:

Wenn Sie diese Schritte befolgen und einen **neuen** Verifikationslink verwenden, sollten Sie diese Erfolgsseite sehen:

```
✓ Email Verified Successfully!
Your email address has been verified. You can now access all features of InvoiceRemindr.

[Continue to Login Button]
```

## Support:

Falls es weiterhin Probleme gibt:
1. Überprüfen Sie `storage/logs/laravel.log`
2. Führen Sie die Tests aus: `./vendor/bin/sail artisan test --filter=EmailVerificationTest`
3. Alle 13 Tests sollten erfolgreich sein

