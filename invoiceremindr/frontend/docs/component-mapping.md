# Component Mapping — Views -> Reusable Components

Zweck: Dieses Mapping fasst die in den Views verwendeten Komponenten und wiederkehrenden UI-Patterns zusammen und schlägt konkrete, wiederverwendbare Komponenten vor, die extrahiert werden sollten.

Hinweis: Keine Tests werden jetzt erstellt — nur Audit-Output und Extraktionsvorschläge.

---

## Globale UI-Primitives (bereits vorhanden)
- `components/ui/Button.vue`
- `components/ui/Input.vue`
- `components/ui/Card.vue`
- `components/ui/Modal.vue`
- `components/ui/Spinner.vue`
- `components/ui/Toast.vue`
- `components/ui/Badge.vue`

Diese sollten props-driven und gut typisiert bleiben (size/variant/slots/emits).

---

## Views und empfohlene Extraktionen

- `InvoicesListView.vue`
  - Verwendete Komponenten: `AppLayout`, `Card`, `Button`, `Input`, `Badge`, `Spinner`, `UpgradeLimitModal`, `DoughnutChart`, `BarChart`
  - Wiederkehrende Patterns: Header mit Actions, Summary Cards, Filter-Panel, List-Item mit Status/Actions, Grid-Card, Empty/Loading-State, Pagination, Modals
  - Extrahieren:
    - `Invoices/InvoiceListItem.vue` (für List-View-Li)
    - `Invoices/InvoiceGridCard.vue` (für Grid-View Karten)
    - `Invoices/FiltersPanel.vue` (Search, Status, Client, Date, Amount)
    - `Invoices/SummaryCards.vue` (wiederverwendbare Card-Liste)
    - `PaginationControls.vue`

- `InvoiceDetailView.vue`
  - Verwendete Komponenten: `AppLayout`, `Card`, `Button`, `Badge`, `Spinner`
  - Wiederkehrende Patterns: Detail-Header+Actions, Key-Value-DL-Felder, Client-Info-Block, Reminder-History-Liste, Email-Preview-Modal, Quick-Stats-Sidebar
  - Extrahieren:
    - `Invoice/InvoiceHeaderActions.vue` (Header + Action-Buttons)
    - `Invoice/ClientInfoCard.vue`
    - `Invoice/ReminderHistoryList.vue` (+ `ReminderHistoryItem.vue`)
    - `Invoice/EmailPreviewModal.vue` (aktuelles Inline-Modal)
    - `Stats/QuickStatsCard.vue` (für Sidebar-Kacheln)

- `InvoiceFormView.vue`
  - Verwendete Komponenten: `AppLayout`
  - Wiederkehrende Patterns: Formular-Sektion (Invoice Info), Reminder-Settings, Fehlermeldungen, Action-Buttons
  - Extrahieren:
    - `forms/AddressFields.vue`
    - `forms/InvoiceFormFields.vue` (grouped fields reusable in other places)
    - `forms/FormErrorAlert.vue`

- `ClientsListView.vue`
  - Verwendete Komponenten: `AppLayout`, `Card`, `Button`, `Input`, `Badge`, `Spinner`
  - Wiederkehrende Patterns: Header, Search/Filter, Client-Card (Avatare), Pagination
  - Extrahieren:
    - `Clients/ClientCard.vue`
    - `Clients/ClientSearchBar.vue`

- `ClientFormView.vue`
  - Verwendete Komponenten: `AppLayout`
  - Wiederkehrende Patterns: Form-Blöcke (Basic, Address, Additional)
  - Extrahieren:
    - `forms/ClientFormFields.vue`
    - (wiederverwenden) `forms/AddressFields.vue`

- `SubscriptionView.vue`
  - Verwendete Komponenten: `AppLayout`, `Card`, `Spinner`, `SubscriptionStatus`, `SubscriptionPlans`, `SubscriptionPlansModal`, `ConfirmDowngradeModal`, `DowngradeSuccessModal`, `ConfirmCancelModal`
  - Wiederkehrende Patterns: Status-Panel, Plans-Liste, Modals für best. Aktionen
  - Extrahieren:
    - `Subscription/SubscriptionStatus.vue` (ist bereits vorhanden)
    - `Subscription/PlanCard.vue` (falls `SubscriptionPlans.vue` noch gemischt ist)
    - `Subscription/Modals/*` (bereits vorhanden — konsolidieren)

- `CheckoutView.vue`
  - Verwendete Komponenten: `AppLayout`, `Card`, `Spinner`, `CheckoutForm`
  - Wiederkehrende Patterns: Plan-Summary, Checkout-Form
  - Extrahieren:
    - `Billing/PlanSummary.vue`
    - `Billing/CheckoutForm.vue` (bestehender `CheckoutForm` wiederverwenden)

- `SubscriptionThankYouView.vue`
  - Verwendete Komponenten: (Standalone view, keine `AppLayout` Verwendung)
  - Patterns: Success-Card, Features-List, Next-Steps CTAs
  - Extrahieren:
    - `Subscription/ThankYou/PlanDetailsCard.vue`
    - `Common/FeatureList.vue`

- Auth / Account Views (`LoginView.vue`, `RegisterView.vue`, `ForgotPasswordView.vue`, `ResetPasswordView.vue`)
  - Muster: Einspaltige Formulare, Alerts, Action-Buttons
  - Extrahieren:
    - `auth/AuthFormWrapper.vue` (zentriert, responsive container)
    - `auth/AuthInput.vue` (falls Input-Variationen nötig)

- Utility / Other Views (`DashboardView.vue`, `ImportWizardView.vue`, `ReminderSchedulesView.vue`, `EmailTemplatesView.vue`, `SettingsView.vue`)
  - Viele nutzen ähnliche Card-Grid-Layouts und Form-Sections
  - Extrahieren:
    - `Dashboard/MetricCard.vue`
    - `Import/CSVUploader.vue`
    - `Reminders/ReminderScheduleCard.vue`
    - `Email/TemplateCard.vue`

---

## Priorisierung (erste Iteration)
1. Standardisiere `components/ui/*` (Buttons, Inputs, Card, Modal, Spinner, Badge). -- Grundvoraussetzung für sauberes Refactoring.
2. Extract Layouts: `AppLayout`, `PageHeader`, `PageContainer` (reduziert Boilerplate in Views).
3. Extract critical list items: `Invoices/InvoiceListItem.vue`, `Clients/ClientCard.vue`.
4. Extract Filters/Forms used across features: `Invoices/FiltersPanel.vue`, `forms/AddressFields.vue`.
5. Consolidate Subscription modals (keep them props-driven).

## Implementation Notes / Conventions (kurz)
- Dateien feature-basiert ablegen: `components/{feature}/...` (z.B. `components/invoices/InvoiceListItem.vue`).
- Primitive UI in `components/ui/*` (atoms). Molecules in `components/{feature}/ui` oder `components/common`.
- Props / Emits: klar benennen (`modelValue` für v-model, `onConfirm`/emit `confirm` für Dialoge).
- Types: nutze `Record<string, unknown>` nur temporär; für Kern-Components Typschnittstellen anlegen.

---

Wenn du möchtest, kann ich jetzt:
- die `frontend/docs/component-mapping.md` (dieses File) commit-ready machen und
- die ersten Komponenten-Skeletons anlegen (z.B. `components/invoices/InvoiceListItem.vue` + `components/invoices/InvoiceGridCard.vue`).

Sag mir kurz, ob ich mit der Erstellung der ersten Skeleton-Komponenten starten soll (keine Tests), oder ob du erst die Guideline/Konventionen ausgearbeitet haben willst.
