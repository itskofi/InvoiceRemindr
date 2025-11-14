# 🧭 Product Requirements Document (PRD)

## 1. Überblick

- **Produktname:** InvoiceRemindr
- **Kurzbeschreibung:** Ein leichtgewichtiges Tool für Freelancer & kleine Agenturen, das automatisierte Zahlungserinnerungen per E-Mail sendet – ohne Buchhaltungssoftware oder komplexe Mahnlogik.
- **Zielgruppe:** Einzelunternehmer, Freelancer, kleine Dienstleistungsagenturen mit manueller Rechnungsverwaltung (Word/Excel/PDF).
- **Problem Statement:** Nutzer verlieren Zeit und Liquidität, weil sie manuell überfälligen Rechnungen nachlaufen müssen. Buchhaltungssoftware ist zu überdimensioniert.
- **Value Proposition:** Einfache, autarke Reminder-Schicht: CSV hochladen, Reminder-Zeitplan wählen, E-Mails werden automatisch gesendet. Keine Buchhaltung, keine Mahngebühren, kein Overhead.

---

## 2. Ziele & Nicht-Ziele

### 🎯 Ziele

- Automatisierter E-Mail-Reminder-Workflow basierend auf Rechnungsfälligkeiten.
- CSV-Import oder manuelle Erfassung von Rechnungen.
- Konfigurierbare Reminder-Zeitpläne (z. B. T-7, T0, T+7, T+14, T+21).
- Mehrsprachige E-Mail-Vorlagen (DE/EN).
- Dashboard mit Überblick über fällige, überfällige und bezahlte Rechnungen.
- Sichere SMTP-Konfiguration pro Nutzer.

### 🚫 Nicht-Ziele (MVP)

- Keine rechtlichen Mahnstufen oder Zinsen.
- Kein DATEV- oder Bank-Abgleich.
- Kein Multi-Tenant-/Team-System.
- Kein Payment Processing.

---

## 3. Kernfunktionen

| Feature | Beschreibung | User Story | Akzeptanzkriterien |
| --- | --- | --- | --- |
| CSV-Import | Nutzer lädt CSV mit Rechnungsdaten hoch, System legt Clients & Invoices an. | *Als Nutzer möchte ich Rechnungen aus einer CSV importieren, damit ich Reminder automatisch versenden kann.* | Importiert valide CSV; zeigt Fehler; überspringt Duplikate; Audit-Log sichtbar. |
| Reminder-Scheduler | System prüft täglich offene Rechnungen und sendet Erinnerungen gem. Plan. | *Als Nutzer möchte ich, dass das System täglich automatisch prüft, welche Rechnungen erinnert werden müssen.* | Reminder werden um 08:00 gesendet; jede Stufe nur einmal; Idempotenz pro (Invoice, Day-Offset). |
| Reminder-Zeitpläne | Standardplan definieren oder pro Kunde/Rechnung überschreiben. | *Als Nutzer möchte ich meinen Reminder-Plan anpassen können.* | CRUD für Pläne; Overrides funktionieren; Priorisierung User > Client > Invoice. |
| E-Mail-Vorlagen | Vorlagen für Before-Due, On-Due, Overdue in DE/EN mit Platzhaltern. | *Als Nutzer möchte ich meine E-Mails anpassen und mehrsprachig versenden.* | Platzhalter validiert; Versand mit Template-Typ und Sprache korrekt. |
| SMTP-Einstellungen | Nutzer hinterlegt SMTP-Daten, testet Versand. | *Als Nutzer möchte ich mein eigenes SMTP nutzen, um E-Mails authentisch zu versenden.* | Test-Mail erfolgreich; SMTP-Daten verschlüsselt gespeichert. |
| Mark-as-Paid | Rechnungen können als bezahlt markiert werden, Reminder stoppen. | *Als Nutzer möchte ich Rechnungen als bezahlt markieren, damit keine weiteren Erinnerungen gesendet werden.* | „is_paid“ = true → keine weiteren Reminder; Log-Eintrag erstellt. |
| Dashboard | Übersicht zu offenen, bald fälligen, überfälligen Rechnungen + Metriken. | *Als Nutzer möchte ich meinen aktuellen Zahlungsstatus auf einen Blick sehen.* | Dashboard zeigt korrekte Counts + Trends; Daten konsistent. |
| Audit-Logs & Metrics | Nachvollziehbare Historie & einfache Statistiken. | *Als Nutzer möchte ich sehen, wann Reminder gesendet oder Fehler aufgetreten sind.* | Logs & Metriken per UI/API abrufbar; keine fehlenden Ereignisse. |

---

## 4. User Flows

### 📈 Reminder-Lifecycle

1. User registriert sich → SMTP einrichten → Test-Mail erfolgreich
2. CSV-Upload → Validierung → Import → Audit-Log „import_success“
3. Scheduler läuft täglich 08:00 → offene Invoices prüfen
4. Für fällige/überfällige Rechnungen Reminder erzeugen → Mail senden → Audit-Log „email_sent“
5. User markiert Invoice als „paid“ → Reminder-Pipeline stoppt

### 📤 Import-Flow

```
Upload CSV → Server validiert → Zeilenfehler markieren → Vorschau anzeigen → Import durchführen → Ergebnis-Mail an Nutzer

```

### ⚙️ Settings-Flow

```
Settings öffnen → SMTP-Daten eingeben → Test-Mail senden → Speichern

```

---

## 5. Technische Architektur (High-Level)

### 📦 Backend (Laravel API)

- REST-API + Sanctum-Tokens
- Cron-Scheduler für tägliche Evaluation
- Queue-Jobs für E-Mail-Versand
- Repositories: User, Client, Invoice, ReminderSchedule, Template, AuditLog
- Exception Handling + Logging
- Mailer mit Retry-Policy

### 💻 Frontend (Vue.js)

- SPA mit Auth-Flow (Login, Logout)
- Komponenten: Dashboard, Invoices, Import-Wizard, Reminder-Plan, Settings
- State Management: Pinia oder Composables
- API-Client für CRUD-Operationen
- Responsive UI (TALL-Style minimalistisch)

### 🔐 Authentifizierung

- Login (E-Mail/Passwort)
- Token-basierter API-Zugriff
- Middleware-Schichten für Roles/Rate-Limits

### 🧩 Datenbankmodell

**User** ↔ **Client** ↔ **Invoice**

**ReminderSchedule** ↔ **DayOffsets**

**InvoiceRemindersSent**, **AuditLog**, **EmailTemplate**

### 🕸 Beziehungen

- 1 User → n Clients
- 1 Client → n Invoices
- 1 ReminderSchedule → n DayOffsets
- 1 Invoice → n RemindersSent

---

## 6. Akzeptanz- & Testkriterien

| Kategorie | Szenario | Erwartetes Ergebnis |
| --- | --- | --- |
| Import | Valide CSV | Alle Datensätze importiert, Duplikate übersprungen |
| Reminder | Scheduler-Run | Reminder-E-Mails gesendet laut Plan, Idempotenz gewahrt |
| SMTP | Test-Mail | Erfolgreicher Versand, Fehler-Feedback bei Auth-Fehler |
| UI | Mark-as-Paid | Status aktualisiert, Reminder gestoppt |
| Audit | E-Mail-Fehler | Audit-Log mit `email_failed`, Retry dokumentiert |
| Limits | Free-Tier | Nur 5 offene Rechnungen erlaubt, Warnbanner erscheint |

---

## 7. Erweiterungspotenzial / Phase 2 Ideen

| Erweiterung | Nutzen |
| --- | --- |
| WhatsApp/SMS-Reminders | Alternativer Versandkanal |
| OAuth-SMTP (Gmail Send-As) | Vereinfachtes Setup |
| Markdown-Template-Editor mit Preview | Höhere Personalisierung |
| DSGVO-Export-Wizard | Compliance & Vertrauen |
| Zapier/Webhook-Integration | Anbindung an andere Tools |

---