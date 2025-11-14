# E-Mail-Verifikations-System

## Übersicht

InvoiceRemindr verfügt jetzt über ein vollständiges E-Mail-Verifikations-System. User müssen ihre E-Mail-Adresse bestätigen, bevor sie sich einloggen und die Anwendung nutzen können.

## Features

### ✅ Implementierte Funktionen

1. **Registrierung mit E-Mail-Verifikation**
   - Bei der Registrierung wird automatisch eine Verifikations-E-Mail versendet
   - Kein automatisches Login nach Registrierung
   - User-Account wird erstellt, aber als "unverifiziert" markiert

2. **Schöne Verifikations-E-Mail**
   - Professionell gestaltete HTML-E-Mail
   - Enthält klaren Call-to-Action-Button
   - Link läuft nach 60 Minuten ab
   - Sicherheitshinweise für User

3. **Login-Beschränkung**
   - Login nur möglich mit verifizierter E-Mail
   - Klare Fehlermeldung bei unverifiziertem Account

4. **E-Mail erneut senden**
   - API-Endpunkt zum erneuten Senden der Verifikations-E-Mail
   - Nützlich, wenn User die E-Mail nicht erhalten hat

5. **Verifikations-Status prüfen**
   - API-Endpunkt zum Prüfen des Verifikations-Status

## API-Endpunkte

### 1. Registrierung
```http
POST /api/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "timezone": "Europe/Berlin",
  "language": "en"
}
```

**Response (201 Created):**
```json
{
  "message": "Registration successful! Please check your email to verify your account.",
  "email": "john@example.com"
}
```

### 2. E-Mail verifizieren
```http
GET /api/email/verify?id={user_id}&hash={hash}&expires={timestamp}&signature={signature}
```

**Response (200 OK):**
```json
{
  "message": "Email verified successfully!"
}
```

**Error Response (403 Forbidden):**
```json
{
  "message": "Invalid verification link."
}
```

**Error Response (400 Bad Request):**
```json
{
  "message": "Email already verified."
}
```

### 3. Verifikations-E-Mail erneut senden
```http
POST /api/email/verification-notification
Content-Type: application/json

{
  "email": "john@example.com"
}
```

**Response (200 OK):**
```json
{
  "message": "Verification link sent!"
}
```

**Error Response (400 Bad Request):**
```json
{
  "message": "Email already verified."
}
```

### 4. Verifikations-Status prüfen
```http
GET /api/email/verification-status
Authorization: Bearer {token}
```

**Response (200 OK):**
```json
{
  "verified": true,
  "email": "john@example.com"
}
```

### 5. Login (nur mit verifizierter E-Mail)
```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}
```

**Error Response (422 Unprocessable Entity) - Unverifiziert:**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["Please verify your email address before logging in."]
  }
}
```

## Konfiguration

### Frontend-URL

In der `.env`-Datei sollte die Frontend-URL konfiguriert werden:

```env
FRONTEND_URL=http://localhost:5173
```

Diese URL wird für die Verifikations-Links in den E-Mails verwendet.

### App-URL

Stelle sicher, dass auch die Backend-URL korrekt konfiguriert ist:

```env
APP_URL=http://localhost:8000
```

## Frontend-Integration

### 1. Registrierung anpassen

Nach erfolgreicher Registrierung sollte der User nicht mehr automatisch eingeloggt werden. Stattdessen:

```javascript
async function handleRegister(userData) {
  try {
    const response = await authService.register(userData);
    // Zeige Erfolgs-Nachricht
    showSuccessMessage(response.message);
    // Leite zum Login weiter oder zeige "E-Mail prüfen"-Seite
    router.push('/check-email');
  } catch (error) {
    handleError(error);
  }
}
```

### 2. "E-Mail prüfen"-Seite erstellen

Erstelle eine neue View, die angezeigt wird nach der Registrierung:

```vue
<template>
  <div class="check-email-container">
    <h1>📧 E-Mail prüfen</h1>
    <p>
      Wir haben eine Verifikations-E-Mail an <strong>{{ email }}</strong> gesendet.
    </p>
    <p>
      Bitte klicke auf den Link in der E-Mail, um dein Konto zu aktivieren.
    </p>
    <button @click="resendVerification">E-Mail erneut senden</button>
  </div>
</template>
```

### 3. Verifikations-Seite erstellen

Erstelle eine neue Route `/verify-email`, die die URL-Parameter verarbeitet:

```vue
<template>
  <div class="verify-email-container">
    <div v-if="verifying">
      <p>E-Mail wird verifiziert...</p>
    </div>
    <div v-else-if="success">
      <h1>✅ E-Mail erfolgreich verifiziert!</h1>
      <p>Du kannst dich jetzt einloggen.</p>
      <router-link to="/login">Zum Login</router-link>
    </div>
    <div v-else-if="error">
      <h1>❌ Verifikation fehlgeschlagen</h1>
      <p>{{ errorMessage }}</p>
      <button @click="resendVerification">E-Mail erneut senden</button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const verifying = ref(true);
const success = ref(false);
const error = ref(false);
const errorMessage = ref('');

onMounted(async () => {
  const { id, hash, expires, signature } = route.query;
  
  try {
    const response = await axios.get('/api/email/verify', {
      params: { id, hash, expires, signature }
    });
    
    success.value = true;
  } catch (err) {
    error.value = true;
    errorMessage.value = err.response?.data?.message || 'Verifikation fehlgeschlagen';
  } finally {
    verifying.value = false;
  }
});

async function resendVerification() {
  // Implementierung zum erneuten Senden
}
</script>
```

### 4. Login-Fehlerbehandlung

Zeige eine spezielle Nachricht, wenn der User sich mit unverifizierter E-Mail einloggen will:

```javascript
async function handleLogin(credentials) {
  try {
    await authService.login(credentials);
    router.push('/dashboard');
  } catch (error) {
    if (error.response?.data?.errors?.email?.includes('verify your email')) {
      showEmailNotVerifiedMessage();
    } else {
      showGenericError();
    }
  }
}
```

## Tests

Das E-Mail-Verifikations-System ist vollständig getestet:

```bash
php artisan test --filter=AuthTest
```

**15 Tests** decken alle Szenarien ab:
- ✅ Registrierung versendet Verifikations-E-Mail
- ✅ Login ohne verifizierte E-Mail blockiert
- ✅ E-Mail-Verifikation funktioniert
- ✅ Ungültiger Verifikations-Hash wird abgelehnt
- ✅ Bereits verifizierte E-Mail gibt Fehler zurück
- ✅ E-Mail kann erneut gesendet werden

## Datenbank

Die `users`-Tabelle enthält bereits die Spalte `email_verified_at`:

```php
$table->timestamp('email_verified_at')->nullable();
```

- `NULL` = E-Mail nicht verifiziert
- `timestamp` = E-Mail verifiziert am [Datum/Zeit]

## Weitere Hinweise

### Queue-Worker

Da die E-Mail-Verifikations-Notification in die Queue gestellt wird, stelle sicher, dass ein Queue-Worker läuft:

```bash
php artisan queue:work
```

### E-Mail-Konfiguration

Stelle sicher, dass deine E-Mail-Konfiguration in der `.env` korrekt ist:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@invoiceremindr.com"
MAIL_FROM_NAME="InvoiceRemindr"
```

### Testing/Development

Für lokale Tests kannst du [Mailtrap](https://mailtrap.io/) oder [MailHog](https://github.com/mailhog/MailHog) verwenden.

## Sicherheit

- ✅ Verifikations-Links sind signiert und laufen ab (60 Minuten)
- ✅ Hash basiert auf E-Mail-Adresse (kann nicht für andere Accounts verwendet werden)
- ✅ Login ohne Verifikation ist nicht möglich
- ✅ Wiederholtes Senden der Verifikations-E-Mail hat Rate-Limiting (Laravel Standard)

## Support

Bei Fragen oder Problemen mit dem E-Mail-Verifikations-System kontaktiere das Entwicklerteam.





