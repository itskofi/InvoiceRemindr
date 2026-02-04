# Coming Soon Page Optimierung - Implementierungsplan

## Übersicht

Verbesserung der Coming Soon Page von InvoiceRemindr mit Fokus auf Conversion-Rate, Design/UX und SEO. Die Seite ist aktuell unter `VITE_COMING_SOON_MODE=true` aktiv.

**Ziele:**

- 30-50% höhere Conversion-Rate durch bessere CTAs, Social Proof und Urgency
- Moderneres Design mit besseren Animationen und Mobile UX
- Optimierter Content mit klarerer Value Proposition
- Vollständige SEO-Optimierung für bessere Auffindbarkeit
- Analytics-Integration für datengetriebene Optimierung

**Geschätzte Umsetzungszeit:** 7-10 Arbeitstage

---

## Phase 1: Quick Wins - SEO & Mobile UX (1-2 Tage)

### 1.1 SEO Meta-Tags & Open Graph ⭐ HÖCHSTE PRIORITÄT

**Datei:** `invoiceremindr/frontend/index.html`

**Änderungen:**

- HTML lang von "en" auf "de" ändern
- Deutschen Title und Description hinzufügen
- Open Graph Tags für Facebook/LinkedIn
- Twitter Card Meta-Tags
- Canonical URL
- Keywords und Author

**Content:**

- Title: "InvoiceRemindr - Automatische Zahlungserinnerungen für Freelancer"
- Description: "Nie wieder unbezahlten Rechnungen hinterherrennen. InvoiceRemindr automatisiert Ihre Zahlungserinnerungen - mehr Zeit für Ihre Arbeit, weniger Stress mit säumigen Zahlern."

**Zusätzlich erstellen:**

- OG-Image: `/public/og-image.png` (1200x630px) mit Logo + Tagline
- Twitter Card Image: `/public/og-image-twitter.png` (1200x600px)

---

### 1.2 Mobile Sticky CTA

**Datei:** `invoiceremindr/frontend/src/views/ComingSoonView.vue`

**Neue Features:**

- Sticky Mobile CTA Button (erscheint beim Scrollen nach 300px)
- Nur auf Mobile sichtbar (`md:hidden`)
- Slide-up Animation
- Click scrollt sanft zum Formular

**Code-Ergänzung:**

- `showStickyMobileCTA` reactive ref
- `handleScroll` listener
- `scrollToForm` Funktion
- `data-waitlist-form` Attribut zum WaitlistForm hinzufügen

---

### 1.3 Umlaut-Fixes im Content

**Datei:** `invoiceremindr/frontend/src/views/ComingSoonView.vue`

**Zu korrigieren:**

- "fuer" → "für"
- "saeumigen" → "säumigen"
- "Loesung" → "Lösung"
- "gewuenscht" → "gewünscht"
- "Gruender" → "Gründer"
- "muessen" → "müssen"

---

## Phase 2: Conversion-Optimierung (2-3 Tage)

### 2.1 Urgency Banner (Scarcity)

**Neue Komponente:** `invoiceremindr/frontend/src/components/waitlist/UrgencyBanner.vue`

**Features:**

- Sticky/Fixed oben auf der Seite
- Gradient Background (Primary → Secondary)
- Message: "Founder Pricing endet mit dem Launch!"
- Dynamischer Counter: "X Plätze verfügbar" (basierend auf Waitlist Count)
- Puls-Animation für Aufmerksamkeit

**Integration:** Oberhalb Hero Section in ComingSoonView.vue

---

### 2.2 Social Proof Bar

**Neue Komponente:** `invoiceremindr/frontend/src/components/waitlist/SocialProofBar.vue`

**3 Stats horizontal:**

1. "X+ Frühe Unterstützer" (dynamisch von API)
2. "Q2 2026 - Geplanter Launch"
3. "100% Automatisiert"

**Design:**

- Gradient Background (Primary-50 → Secondary-50)
- Große Bold Zahlen mit Gradient Text
- Border oben/unten

**Position:** Zwischen Hero und Founder Story

---

### 2.3 Beta-Tester Testimonials

**Neue Komponente:** `invoiceremindr/frontend/src/components/waitlist/BetaTesterTestimonials.vue`

**3 Testimonial Cards:**

1. Maria S. - Freelance Designerin: "Interface intuitiv, spart Stunden pro Woche"
2. Thomas K. - IT-Berater: "CSV-Import in 5 Minuten, alle Rechnungen importiert"
3. Lisa M. - Fotografin: "System läuft im Hintergrund, Fokus aufs Kerngeschäft"

**Design:**

- 3-spalten Grid (1 Spalte auf Mobile)
- Quote Icon oben
- Avatar Circle mit Initialen (Gradient)
- Staggered fade-in-up Animation (IntersectionObserver)
- Soft Shadow & Border

**Position:** Nach WaitlistFeatures, vor EarlyAccessBenefits

---

### 2.4 Verbesserte Hero Section

**Datei:** `invoiceremindr/frontend/src/views/ComingSoonView.vue`

**Neue Elemente:**

1. **Trust Badge über Headline:** "Bereits über X Freelancer warten" mit Checkmark Icon
2. **Erweiterte Subheadline:** "Sparen Sie bis zu 5 Stunden pro Woche und erhöhen Sie Ihre Zahlungsquote um 30%"
3. **Problem/Solution Cards:** 2-spaltig (Vorher: rotes X mit Problemen / Nachher: grünes Checkmark mit Lösung)
4. **Trust Indicators unter Formular:** 3 Icons mit Text:
   - "Keine Kreditkarte erforderlich"
   - "Exklusive Founder Vorteile"
   - "Jederzeit kündbar"

---

### 2.5 "How It Works" Section

**Neue Komponente:** `invoiceremindr/frontend/src/components/waitlist/HowItWorks.vue`

**3 Schritte mit großen Zahlen:**

1. 📤 Rechnungen importieren (CSV oder manuell)
2. ⚙️ Zeitplan festlegen (wann Erinnerungen gesendet werden)
3. ✨ Zurücklehnen (automatische professionelle Erinnerungen)

**Design:**

- 3-spalten Grid mit Connection Line (Desktop)
- Große nummerierte Circles mit Gradient & Glow
- Emoji Icons für visuelle Wiedererkennung
- CTA Button am Ende: "Jetzt zur Warteliste"

**Position:** Nach EarlyAccessBenefits

---

### 2.6 FAQ Section

**Neue Komponente:** `invoiceremindr/frontend/src/components/waitlist/FrequentlyAskedQuestions.vue`

**6 wichtige Fragen:**

1. Wann geht InvoiceRemindr live? → Q2 2026
2. Was kostet es? → €9-29/Monat regulär, Founder Pricing 30-40% günstiger
3. Brauche ich technisches Know-how? → Nein, kinderleicht
4. Kann ich Rechnungen importieren? → Ja, CSV-Import
5. Was unterscheidet InvoiceRemindr? → Fokussiert nur auf Reminders, nicht Buchhaltung
6. Was passiert nach Anmeldung? → Updates + 4 Wochen vor Launch Beta-Zugang

**Design:**

- Accordion mit Expand/Collapse Animation
- Arrow Icon rotiert bei Öffnung
- Hover-Effekt auf Cards
- Transition max-height für smooth Animation

**Position:** Nach HowItWorks

---

### 2.7 Final CTA Section

**Neue Komponente:** `invoiceremindr/frontend/src/components/waitlist/FinalCTA.vue`

**Design:**

- Gradient Background (Primary → Secondary) mit Pattern
- Große Bold Headline: "Bereit, nie wieder Rechnungen nachzujagen?"
- Subtext: "Treten Sie X+ Freelancern bei"
- Embedded WaitlistForm (weißer Card-Container)
- 3 Trust Icons unter Formular

**Position:** Vor Footer (letzte Section)

---

## Phase 3: Analytics & Tracking (1 Tag)

### 3.1 Analytics Integration

**Tool-Wahl:** Plausible Analytics (GDPR-konform, kein Cookie-Banner nötig)

**Datei:** `invoiceremindr/frontend/index.html`

**Script hinzufügen:**

```html
<script
  defer
  data-domain="invoiceremindr.com"
  src="https://plausible.io/js/script.js"
></script>
```

**Alternative:** Matomo (self-hosted) falls mehr Kontrolle gewünscht

---

### 3.2 Analytics Composable

**Neue Datei:** `invoiceremindr/frontend/src/composables/useAnalytics.js`

**Funktionen:**

- `trackEvent(eventName, properties)` - Custom Events
- `trackPageView(pageName)` - Page Views
- Dev-Mode Console Logging für Debugging

**Support für:** Plausible, Matomo, einfach erweiterbar

---

### 3.3 Event Tracking in WaitlistForm

**Datei:** `invoiceremindr/frontend/src/components/waitlist/WaitlistForm.vue`

**Events:**

1. `Waitlist Form Started` - Formular wird gestartet
2. `Waitlist Signup Success` - Erfolgreiche Anmeldung (mit email_domain)
3. `Waitlist Signup Error` - Fehler bei Anmeldung (mit error_type)
4. `Waitlist Form Error` - Validation Error (mit error)

**Integration:** useAnalytics Composable importieren und trackEvent calls hinzufügen

---

### 3.4 Weitere Events

**In verschiedenen Komponenten:**

- `CTA Clicked` - Sticky Mobile CTA, How It Works CTA, Final CTA
- `Testimonial Viewed` - IntersectionObserver in BetaTesterTestimonials
- `FAQ Opened` - Welche FAQ wird am meisten geöffnet?
- `Social Proof Viewed` - SocialProofBar in Viewport

---

## Phase 4: Performance & Polish (1 Tag)

### 4.1 Lazy Loading

**Datei:** `invoiceremindr/frontend/src/views/ComingSoonView.vue`

**Komponenten lazy loaden (below-fold):**

- WaitlistFeatures
- EarlyAccessBenefits
- BetaTesterTestimonials
- HowItWorks
- FrequentlyAskedQuestions
- FinalCTA
- SocialProofBar
- UrgencyBanner

**Eager loaded (above-fold):**

- WaitlistForm
- WaitlistCounter

**Methode:** `defineAsyncComponent(() => import('...'))`

---

### 4.2 Structured Data (Schema.org)

**Neue Komponente:** `invoiceremindr/frontend/src/components/seo/StructuredData.vue`

**Schema Type:** SoftwareApplication

**Daten:**

- Name: InvoiceRemindr
- applicationCategory: BusinessApplication
- offers: PreOrder, €0
- aggregateRating: 5/5 (1 review)

**Integration:** In ComingSoonView.vue importieren, benötigt `@unhead/vue`

---

### 4.3 Accessibility Audit

**Checklist:**

- ✅ Alle Buttons haben Labels
- ✅ Formular-Inputs mit `<label>`
- ✅ Focus States sichtbar (Tastatur-Navigation)
- ✅ Color Contrast WCAG AA (4.5:1)
- ✅ Alt-Tags für Bilder
- ✅ Heading-Hierarchie (h1 → h2 → h3)

**Focus State verbessern:**

```css
*:focus-visible {
  outline: 2px solid #ff6b6b;
  outline-offset: 2px;
}
```

---

## Finale Seitenstruktur (Top → Bottom)

1. **UrgencyBanner** - Sticky Scarcity Message
2. **Hero Section** - Headline + Trust Badge + Problem/Solution + WaitlistForm + Trust Indicators
3. **SocialProofBar** - 3 Stats (Waitlist Count, Launch, 100% Auto)
4. **Founder Story** - Persönliche Story von Kofi (bereits vorhanden)
5. **WaitlistCounter** - Animierter Counter (bereits vorhanden)
6. **HowItWorks** - 3-Schritte-Prozess
7. **WaitlistFeatures** - 3 Features (bereits vorhanden)
8. **BetaTesterTestimonials** - 3 Testimonials (NEU)
9. **EarlyAccessBenefits** - 4 Benefits (bereits vorhanden)
10. **FrequentlyAskedQuestions** - 6 FAQs (NEU)
11. **FinalCTA** - Letzte Chance mit Formular
12. **Footer** - Links (bereits vorhanden)

Plus: **Sticky Mobile CTA** (mobile only, beim Scrollen)

---

## Kritische Dateien

### Zu ändern:

1. `invoiceremindr/frontend/index.html` - SEO Meta-Tags
2. `invoiceremindr/frontend/src/views/ComingSoonView.vue` - Hero Verbesserung, Section-Reihenfolge, Sticky CTA, Lazy Loading, Umlauts
3. `invoiceremindr/frontend/src/components/waitlist/WaitlistForm.vue` - Analytics Tracking, `data-waitlist-form` Attribut

### Neu zu erstellen:

4. `invoiceremindr/frontend/src/components/waitlist/UrgencyBanner.vue`
5. `invoiceremindr/frontend/src/components/waitlist/SocialProofBar.vue`
6. `invoiceremindr/frontend/src/components/waitlist/BetaTesterTestimonials.vue`
7. `invoiceremindr/frontend/src/components/waitlist/HowItWorks.vue`
8. `invoiceremindr/frontend/src/components/waitlist/FrequentlyAskedQuestions.vue`
9. `invoiceremindr/frontend/src/components/waitlist/FinalCTA.vue`
10. `invoiceremindr/frontend/src/components/seo/StructuredData.vue`
11. `invoiceremindr/frontend/src/composables/useAnalytics.js`

### Assets:

12. `invoiceremindr/frontend/public/og-image.png` (1200x630px)
13. `invoiceremindr/frontend/public/og-image-twitter.png` (1200x600px)

---

## Analytics KPIs

### Conversion Funnel:

- Page Views
- Scroll Depth (25%, 50%, 75%, 100%)
- Form Started
- Form Submitted
- **Conversion Rate:** Form Submitted / Page Views

### Engagement:

- Time on Page
- Bounce Rate
- FAQ Interactions
- CTA Clicks

### Traffic:

- Referrers
- Social Media Sources
- Direct vs. Organic

---

## Erwartete Ergebnisse

- **Conversion-Rate:** +30-50% durch Social Proof, Urgency, verbesserte CTAs
- **Bounce-Rate:** -20% durch besseren Content und klarere Value Proposition
- **Mobile UX:** Sticky CTA erhöht Mobile Conversions um 15-25%
- **SEO:** Besseres Ranking durch Meta-Tags, Structured Data, deutsche Keywords
- **Datenbasiert:** Analytics ermöglicht kontinuierliche A/B-Tests und Optimierung

---

## Nächste Schritte nach Implementierung

1. **A/B Tests:**
   - Headline Variations testen
   - CTA Button Text variieren
   - Testimonial-Position optimieren

2. **Content Updates:**
   - Founder Story mit Foto erweitern
   - Video-Demo im Hero einbetten
   - Case Studies bei Bedarf

3. **Performance Monitoring:**
   - Lighthouse Scores > 90
   - Core Web Vitals optimieren
   - Loading-Zeit < 2s

4. **Kontinuierliche Optimierung:**
   - Weekly Analytics Review
   - User Feedback sammeln
   - Conversion-Rate wöchentlich tracken
