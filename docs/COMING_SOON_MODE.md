# Coming Soon Modus mit Waitlist - Implementierungsplan

## Übersicht

InvoiceRemindr wird in einen "Coming Soon" Modus versetzt mit:

- **Nur Landing Page zugänglich** (+ rechtliche Seiten)
- **Neue conversion-optimierte Waitlist-Seite**
- **Automatisches Ausloggen aller Benutzer**
- **Prominent gezeigte Features**: Automatische Erinnerungen, CSV Import, Eigener SMTP Server

## Implementierungsstrategie

### Phase 1: Router Guard & Environment Setup

**Ziel**: Alle Routen außer Landing Page blockieren

**Änderungen**:

1. **Frontend Environment Variable** (`/invoiceremindr/frontend/.env`)
   - Hinzufügen: `VITE_COMING_SOON_MODE=true`
   - Zum Deaktivieren: `VITE_COMING_SOON_MODE=false` oder Variable entfernen

2. **Router Guard** (`/invoiceremindr/frontend/src/router/index.ts`)
   - **Neue Guard VOR dem bestehenden Auth-Guard einfügen** (vor Zeile 145)
   - Coming Soon Guard prüft Environment Variable
   - **Erlaubte Routen**:
     - `/` (Landing Page)
     - `/privacy-policy`
     - `/terms-of-service`
     - `/imprint`
   - **Blockierte Routen**: Alles andere → Redirect zu `/`
   - **Logout-Logik**: Bei Redirect localStorage clearen (authToken, user)

**Code-Struktur**:

```typescript
// VOR dem bestehenden beforeEach Guard einfügen:
router.beforeEach((to, from, next) => {
  const isComingSoonMode = import.meta.env.VITE_COMING_SOON_MODE === "true";
  const allowedRoutes = [
    "landing",
    "privacy-policy",
    "terms-of-service",
    "imprint",
  ];

  if (isComingSoonMode && !allowedRoutes.includes(to.name)) {
    // Logout: Clear localStorage
    localStorage.removeItem("authToken");
    localStorage.removeItem("user");
    next({ name: "landing" });
  } else {
    next();
  }
});
```

---

### Phase 2: Coming Soon Landing Page

**Ziel**: Neue, fokussierte Landing Page für Waitlist-Conversion

**Neue Datei**: `/invoiceremindr/frontend/src/views/ComingSoonView.vue`

**Seitenstruktur**:

1. **Hero Section mit Inline Waitlist-Form**
   - Headline: "Bald verfügbar: Die automatische Rechnungs-Reminder Lösung"
   - Subheadline: Value Proposition
   - **Inline Form** (nicht Modal):
     - Vorname, Nachname, E-Mail
     - Checkbox: AGBs & Datenschutz
     - CTA Button: "Zur Waitlist hinzufügen"
   - Animierter Hintergrund (Gradient Blobs wie in LandingHero.vue)

2. **Live Counter Section**
   - "Bereits X Personen auf der Waitlist"
   - FOMO & Social Proof

3. **Feature Showcase - 3 Karten**
   - **Automatische Erinnerungen**: Smart Scheduling, Zeitzonenunterstützung
   - **CSV Import**: Hunderte Rechnungen in Sekunden migrieren
   - **Eigener SMTP Server**: Ihre Brand, Ihre E-Mails
   - Icons, kurze Beschreibungen

4. **Early Access Benefits**
   - 50% Rabatt für 6 Monate (von GlobalBanner übernehmen)
   - Priority Support während Beta
   - Einfluss auf Produktentwicklung

5. **Minimalistischer Footer**
   - Links zu Privacy Policy, Terms, Imprint
   - Copyright

**Styling**:

- Tailwind CSS mit bestehenden Theme-Farben
- Primary gradient buttons: `bg-gradient-to-r from-primary-500 to-secondary-500`
- Mobile-first, responsive Design
- Dark Mode Support

---

### Phase 3: Waitlist Components

**Neue Komponenten** (in `/invoiceremindr/frontend/src/components/waitlist/`):

#### 1. **WaitlistForm.vue**

- Inline Form (direkt sichtbar, nicht Modal)
- Reused existierende API: `POST /api/early-access`
- Form-State: `useForm()` Composable
- Validation: Client-seitig + Server-Fehler
- Success-State: Animiertes Checkmark, Thank You Message
- Loading-State während Submission

**Form-Felder**:

```javascript
{
  first_name: '',
  last_name: '',
  email: '',
  agreed: false
}
```

**UI Components wiederverwenden**:

- `FormInput.vue` für Text/Email
- `FormCheckbox.vue` für AGBs
- `Button.vue` mit `variant="primary"` und `:loading="true"`

#### 2. **WaitlistCounter.vue**

- Fetched Count von Backend: `GET /api/early-access/count`
- Animierter Counter (wie LandingStats.vue)
- Display: "Bereits 1.247 Personen auf der Waitlist"
- Auto-update alle 60 Sekunden (optional)

#### 3. **WaitlistFeatures.vue**

- Grid mit 3 Feature-Karten
- Icons aus bestehendem Design System
- Animations on Scroll (Intersection Observer)
- Fokus auf Benefits, nicht technische Details

**Features**:

1. **Automatische Erinnerungen**
   - Icon: 🔔 oder Clock Icon
   - "Setzen Sie zeitzonenbasierte Reminder und lehnen Sie sich zurück"

2. **CSV Import**
   - Icon: 📄 oder Upload Icon
   - "Migrieren Sie hunderte Rechnungen in Sekunden"

3. **Eigener SMTP Server**
   - Icon: ✉️ oder Server Icon
   - "Senden Sie E-Mails über Ihre eigene Domain - Ihre Brand, Ihre Kontrolle"

#### 4. **EarlyAccessBenefits.vue**

- Liste der Vorteile für Early Adopters
- Checkmark Icons
- 50% Rabatt für 6 Monate (Hauptvorteil)
- Priority Support, Einfluss auf Roadmap

---

### Phase 4: Backend Erweiterung

**Ziel**: Counter-Endpoint für Live-Statistik

**Datei**: `/invoiceremindr/app/Http/Controllers/Api/EarlyAccessController.php`

**Neue Methode hinzufügen**:

```php
public function count()
{
    return response()->json([
        'count' => EarlyAccessSignup::count()
    ]);
}
```

**Route hinzufügen** (`/invoiceremindr/routes/api.php`):

```php
Route::get('/early-access/count', [EarlyAccessController::class, 'count']);
```

**Hinweis**: Existierendes `POST /api/early-access` Endpoint bleibt unverändert.

---

## Aktivierung & Verwaltung

### Aktivierung

1. Frontend .env anpassen:

   ```
   VITE_COMING_SOON_MODE=true
   ```

2. Frontend neu bauen:

   ```bash
   cd invoiceremindr/frontend
   npm run build
   ```

3. Deployen

### Deaktivierung (Launch)

1. Environment Variable entfernen oder auf `false` setzen
2. Rebuild & Deploy

### Zugängliche Seiten im Coming Soon Modus

- `/` - Coming Soon Landing Page
- `/privacy-policy` - Datenschutzerklärung
- `/terms-of-service` - AGB
- `/imprint` - Impressum

Alle anderen Routen werden zu `/` umgeleitet.

### Automatisches Logout

Beim Aktivieren des Coming Soon Modus werden alle Benutzer automatisch ausgeloggt:

- `localStorage` wird beim Redirect geleert
- Tokens werden invalidiert
- Benutzer sehen die Waitlist-Seite

### Waitlist Daten exportieren

```bash
# Via Laravel Tinker
./vendor/bin/sail artisan tinker
App\Models\EarlyAccessSignup::all()

# Via MySQL Export
./vendor/bin/sail mysql -e "SELECT * FROM early_access_signups" > waitlist.csv
```

---

## Architektur

### Frontend

- **Router Guard**: Blockiert Routen basierend auf Environment Variable
- **ComingSoonView.vue**: Hauptseite mit integrierter Waitlist
- **Waitlist Components**: Wiederverwendbare Form, Counter, Features

### Backend

- **API**: POST `/api/early-access` (existiert bereits)
- **API**: GET `/api/early-access/count` (neu)
- **Model**: `EarlyAccessSignup`
- **Tabelle**: `early_access_signups`

### Komponenten-Struktur

```
ComingSoonView.vue
├── WaitlistForm.vue (Hauptformular)
├── WaitlistCounter.vue (Live Counter)
├── WaitlistFeatures.vue (3 Feature-Karten)
└── EarlyAccessBenefits.vue (Vorteile)
```

---

## Kritische Dateien

### Zu Modifizieren:

1. **`/invoiceremindr/frontend/.env`**
   - Neue Variable: `VITE_COMING_SOON_MODE=true`

2. **`/invoiceremindr/frontend/src/router/index.ts`**
   - Coming Soon Guard hinzufügen (VOR bestehendem Auth-Guard)
   - Logout-Logik bei Redirect

3. **`/invoiceremindr/app/Http/Controllers/Api/EarlyAccessController.php`**
   - `count()` Methode hinzufügen

4. **`/invoiceremindr/routes/api.php`**
   - Route für `/early-access/count` registrieren

### Neu Erstellen:

5. **`/invoiceremindr/frontend/src/views/ComingSoonView.vue`**
   - Haupt-Landing Page Komponente

6. **`/invoiceremindr/frontend/src/components/waitlist/WaitlistForm.vue`**
   - Inline Waitlist Formular mit Validation

7. **`/invoiceremindr/frontend/src/components/waitlist/WaitlistCounter.vue`**
   - Live Counter für Social Proof

8. **`/invoiceremindr/frontend/src/components/waitlist/WaitlistFeatures.vue`**
   - Feature Showcase (3 Karten)

9. **`/invoiceremindr/frontend/src/components/waitlist/EarlyAccessBenefits.vue`**
   - Early Adopter Benefits

---

## Implementierungsreihenfolge

### Schritt 1: Router Guard & Environment (Foundation)

1. `.env` Variable hinzufügen
2. Router Guard implementieren mit Logout-Logik
3. Testen: Alle Routen außer Landing/Legal blockiert?

### Schritt 2: Backend Counter Endpoint

1. `count()` Methode in `EarlyAccessController.php`
2. Route registrieren
3. Testen: `GET /api/early-access/count` funktioniert?

### Schritt 3: Waitlist Komponenten (Bottom-Up)

1. `WaitlistForm.vue` - Kernkomponente mit Formular-Logik
2. `WaitlistCounter.vue` - Counter mit Backend-Integration
3. `WaitlistFeatures.vue` - 3 Feature-Karten mit Icons
4. `EarlyAccessBenefits.vue` - Benefits-Liste

### Schritt 4: Coming Soon Page (Assembly)

1. `ComingSoonView.vue` - Komponenten zusammensetzen
2. Styling & Responsiveness
3. Animations & Polish

### Schritt 5: Testing

1. End-to-end Testing
2. Mobile Testing

---

## Verifizierung

### Manuelle Tests:

1. **Coming Soon Modus aktiviert**:
   - [ ] Besuche `/` → Sieht Coming Soon Seite
   - [ ] Besuche `/dashboard` → Redirect zu `/`
   - [ ] Besuche `/login` → Redirect zu `/`
   - [ ] Besuche `/privacy-policy` → Seite zugänglich
   - [ ] localStorage geleert nach Redirect?

2. **Waitlist Formular**:
   - [ ] Formular sichtbar ohne Modal
   - [ ] Validation funktioniert (leere Felder, ungültige E-Mail)
   - [ ] Submit → Success Message angezeigt
   - [ ] Daten in DB: `SELECT * FROM early_access_signups`

3. **Counter**:
   - [ ] Counter zeigt korrekte Anzahl
   - [ ] Counter animiert beim Laden

4. **Features**:
   - [ ] 3 Feature-Karten werden angezeigt
   - [ ] Responsive auf Mobile

5. **Coming Soon Modus deaktiviert**:
   - [ ] Variable auf `false` → Normale App funktioniert
   - [ ] Login/Register wieder zugänglich

---

## Design-Entscheidungen & Begründungen

### Warum neue Landing Page statt Modifikation?

- **Conversion-optimiert**: Fokus auf eine Aktion (Waitlist)
- **Keine Navigation**: Weniger Ablenkung
- **Leichter zu iterieren**: Unabhängig von produktiver Landing Page
- **A/B Testing**: Später verschiedene Varianten testen

### Warum Inline-Form statt Modal?

- **Höhere Conversion Rate**: Keine zusätzliche Interaktion nötig
- **Sofort sichtbar**: User weiß direkt, was zu tun ist
- **Mobile-freundlich**: Keine Modal-Probleme auf kleinen Screens
- **Best Practice**: Industry Standard für Waitlist-Seiten

### Warum Router-Guard statt Component-basiert?

- **Echte Zugriffskontrolle**: URLs sind wirklich blockiert
- **Environment-basiert**: Einfaches Toggle für Launch
- **Sicher**: Keine Component-Logik umgehbar
- **Wartbar**: Zentrale Guard-Logik

### Warum Auto-Logout?

- **Konsistenz**: Alle Benutzer sehen gleiche Experience
- **Keine verwaisten Sessions**: Keine inaktiven Logins
- **Sauber**: Kein "halb zugänglicher" Zustand

---

## Risiken & Mitigationen

### Risiko: Versehentliches Blockieren in Produktion

**Mitigation**:

- Klare Dokumentation in `.env.example`
- Variable NUR in `.env` setzen, nicht in `.env.production` committen
- Deployment-Checklist erstellen

### Risiko: Spam Signups

**Mitigation**:

- E-Mail Validation (existiert bereits)
- Unique Constraint auf E-Mail (existiert bereits)
- Optional: Honeypot-Feld hinzufügen (hidden field)
- Optional: Rate Limiting verschärfen

### Risiko: Datenverlust bei Waitlist Export

**Mitigation**:

- Regelmäßige DB Backups
- Export-Befehl dokumentieren
- Optional: Admin-Panel für Waitlist-Verwaltung

### Risiko: Performance bei vielen Signups

**Mitigation**:

- Counter cachen (60 Sekunden Cache)
- DB Index auf `created_at` für schnelle Counts
- Pagination falls Admin-Panel gebaut wird

---

## Conversion-Optimierung

### Above the Fold:

- Waitlist-Form OHNE Scrollen sichtbar
- Klarer Headline-Benefit
- Visuell ansprechende Hintergrund-Animation

### Social Proof:

- Live Counter: "Bereits X Personen warten"
- Trust-Badges: Datenschutz, DSGVO-konform

### Scarcity:

- "Limitierte Early Access Plätze"
- "50% Rabatt nur für die ersten Adopters"

### Trust:

- Links zu Privacy Policy & Terms prominent
- Keine versteckte Kosten
- Klare Kommunikation

---

## Metriken zum Tracking

### Primäre Metrik:

- **Conversion Rate**: % der Besucher, die sich anmelden
- **Ziel**: 15-30% (Industry Standard)

### Sekundäre Metriken:

- Anzahl Signups pro Tag
- Traffic-Quellen
- Bounce Rate
- Zeit auf Seite
- Mobile vs. Desktop Conversion

### Google Analytics Events (Optional):

- `waitlist_form_view` - Formular angezeigt
- `waitlist_form_submit` - Submit geklickt
- `waitlist_form_success` - Erfolgreiche Anmeldung
- `waitlist_form_error` - Fehler aufgetreten

---

## Nächste Schritte nach Implementierung

1. **A/B Testing**:
   - Verschiedene Headlines testen
   - Form-Position variieren (Hero vs. eigene Section)
   - CTA-Text optimieren

2. **E-Mail Follow-Up**:
   - Bestätigungs-E-Mail nach Signup
   - Launch-Benachrichtigung vorbereiten
   - Drip-Campaign für Engagement

3. **Referral-System** (Optional):
   - "Freunde einladen, in der Liste nach vorne rücken"
   - Virales Wachstum

4. **Admin Panel** (Optional):
   - Waitlist-Übersicht
   - Export-Funktion
   - Beta-Tester Auswahl

---

## Zusammenfassung

**Was wird erreicht**:

- ✅ Nur Landing Page + rechtliche Seiten zugänglich
- ✅ Neue conversion-optimierte Coming Soon Seite
- ✅ Prominent platzierte Waitlist mit 3 Kern-Features
- ✅ Automatisches Logout aller Benutzer
- ✅ Live Counter für Social Proof
- ✅ Ein-Klick Aktivierung/Deaktivierung via Environment Variable
- ✅ Vollständige Dokumentation

**Zeitaufwand**: ~2-3 Tage Entwicklung + Testing

**Aufwand**: Mittel (neue Komponenten, Router-Änderungen, Backend Endpoint)

**Risiko**: Niedrig (reversibel via Environment Variable, bestehendes Backend wiederverwendet)
