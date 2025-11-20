# Component Guidelines & Konventionen

Zweck: Klare Regeln für die Struktur, Benennung und API von Vue-Komponenten im Frontend, damit Komponenten wiederverwendbar, testbar und leicht zu refactoren sind.

Hinweis: Fokus auf Vue 3 + <script setup> + TypeScript + Tailwind-Utility-Styling.

**Datei-Struktur**:
- **`components/ui/`**: Atoms / primitives (Button, Input, Card, Modal, Spinner, Badge, Toast).
- **`components/{feature}/`**: Feature-spezifische Komponenten (z.B. `components/invoices/InvoiceListItem.vue`).
- **`components/common/`**: Gemeinsame Molecules (PaginationControls, PageHeader, EmptyState, FormErrorAlert).
- **`components/layout/`**: Layout-Komponenten (AppLayout, AppSidebar, PageContainer).
- **`frontend/docs/`**: Dokumentation: `component-mapping.md`, `component-guidelines.md`, `components.md`.

**Komponenten-Typen (Empfohlene Kategorisierung)**:
- **Atoms**: kleinste Bausteine, keine externe Logik. (z.B. `ui/Button`, `ui/Input`).
- **Molecules**: Zusammensetzung von Atoms, übernimmt kleine UI-Logik (z.B. `common/PaginationControls`, `common/FormRow`).
- **Organisms**: Komplexe UI-Blöcke / Sektionen (z.B. `invoices/FiltersPanel`, `invoices/InvoiceList`).
- **Pages / Views**: Nur Container-Logik, laden Stores/Services und orchestrieren Organisms.

**Dateinamen & Komponenten-Namen**:
- Dateiname: `kebab-case` (z.B. `invoice-list-item.vue`) oder bestehender Stil nutzen; Komponenten-Name im File `PascalCase` (z.B. `InvoiceListItem`).
- Feature-Ordner großschreiben: `components/invoices/InvoiceListItem.vue`.

**Props & v-model**:
- Verwende `modelValue` + `update:modelValue` für v-model-kompatible Inputs. Beispiel:

  - Props: `modelValue: string | number`
  - Emits: `update:modelValue`

- Props unbedingt typisieren (TypeScript):
  - primitive props: `string | number | boolean`
  - Objekt-Props: eigene Interfaces in `src/types` (z.B. `src/types/invoice.ts`).

**Emits & Event-Namensgebung**:
- Verwende `emits`-Deklaration im `<script setup>` (z. B. `defineEmits<{ (e: 'select', item: Invoice): void }>()`).
- Eventnamen: `kebab-case` für DOM-ähnliche Events (z.B. `select-plan`, `close`). JS-Handler in Eltern dann `@select-plan="..."`.

**Slots**:
- Nutze Slots für flexible Inhalte: minimal `default` plus optionale benannte Slots (`icon`, `footer`, `title`).
- Dokumentiere verfügbare Slots kurz in `components.md`.

**Styling / Tailwind**:
- Komponenten sollten Tailwind-Utilities verwenden; vermeide hartes Styling in CSS, außer für komplexe Animationen.
- Props für `variant` / `size` zulassen, aber Rendervarianten in der Komponente übersetzen: z.B. `variant="primary"` → classes `bg-primary text-white`.
- Allow `class` passthrough: `<div :class="['base-classes', class]">` damit Eltern zusätzliche Klassen setzen können.

**Accessibility (a11y)**:
- Buttons: `type="button"` oder `type="submit"` explizit setzen.
- Form-Controls: `label for` und `input id` immer koppeln.
- Modal: Fokus-Management (trap focus) und `aria-modal="true"`, `role="dialog"`.

**State / Async / Loading**:
- Props für Ladezustände: `loading?: boolean` und `aria-busy` setzen.
- Buttons: `:disabled` & `aria-disabled` wenn `loading`.

**Types / Interfaces**:
- Lege zentrale Typdateien an: `src/types/index.ts`, `src/types/invoice.ts`, `src/types/client.ts`.
- Beispiel:

```ts
// src/types/invoice.ts
export interface Invoice {
  id: number
  invoice_number: string
  amount: number
  currency: string
  is_paid: boolean
  due_date?: string
  client?: Client
}
```

**Props-Defaults & Validation**:
- Definiere Defaults in `defineProps`/`withDefaults` für optionale Props.
- Validations minimal, komplexe Validierung in Form-Organisms / parent.

**Examples — Skeleton Component**:

- `components/invoices/InvoiceListItem.vue` (Kurz: API)

  - Props: `invoice: Invoice`, `showActions?: boolean`
  - Emits: `delete`, `mark-paid`, `view`
  - Slots: `default` (optional extra content)

**Testing (später)**:
- Schreibe Unit-Tests für Atoms + Molecules zuerst (Vitest + Vue Testing Library). Teste props, emits, und slot rendering.

**Linter / Formatter**:
- Nutze bestehendes ESLint / Prettier-Konfig (vorhanden im Repo). Bei Änderungen: `pnpm/npm/yarn lint:fix` ausführen.

**PR / Refactor-Strategie**:
- Kleine, isolierte PRs (ein Feature-Ordner / ein View auf einmal).
- Schrittweise Refaktorierung: erst Atom-Standardisierung, dann Extraktion von ListItems und FiltersPanels, danach Layouts.
- Backwards compatibility: bestehende Views temporär weiter nutzen, bis neue Komponenten integriert sind.

---

Wenn du willst, kann ich jetzt:
- direkt die `components/ui` primitives prüfen und vereinheitlichen, oder
- zwei Component-Skeletons für `invoices/InvoiceListItem.vue` und `clients/ClientCard.vue` anlegen.
