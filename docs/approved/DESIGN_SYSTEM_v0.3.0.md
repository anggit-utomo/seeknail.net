---
project: Seeknail
document: DESIGN_SYSTEM
artifact: '035'
version: 0.3.0
supersedes: 0.2.0
status: draft
last_updated: 2026-12-13
dependencies:
  BRAND_GUIDELINES: 0.4.0
  INFORMATION_ARCHITECTURE: 0.3.0
  SYSTEM_ARCHITECTURE: 0.3.0
  TECH_STACK: 0.2.0
  SECURITY: 0.3.0
  API_DESIGN: 0.3.0
  ADR-001: 1.0.0
  ADR-001_RECONCILIATION_AUDIT: 0.1.0
  INDICATOR_SPEC: 0.2.0
  EVENT_SCORING: 0.2.0
  EVENT_LIFECYCLE: 0.1.0
  NON_FUNCTIONAL_REQUIREMENTS: 0.2.0
  PRODUCT_ROADMAP.md: 0.2.0
  DESIGN_SYSTEM: 0.2.0
  PRD: 0.3.0
  FUNCTIONAL_REQUIREMENTS: 0.3.0
  FEATURE_MATRIX: 0.3.0
  USER_JOURNEYS: 0.3.0
  SUCCESS_METRICS: 0.3.0
  PAGE_SPECIFICATIONS: 0.2.0
  WIREFRAMES: 0.2.0
  J0_OWNER_POLICY_DECISIONS: 0.1.0
  M00_FINAL_DOCUMENTATION_AUDIT: 0.1.0
  COMPLIANCE_POLICY: 0.1.0
  DATA_LICENSING: 0.1.0
  LEGAL_REVIEW_CHECKLIST: 0.1.0
  ADR-002: 0.1.0
  ADR-003: 0.1.0
  ADR-004: 0.1.0
  ADR-005: 0.1.0
  ADR-006: 0.1.0
  ADR-007: 0.1.0
  ADR-008: 0.1.0
  ADR-009: 0.1.0
  ADR-010: 0.1.0
---
# Seeknail — Design System

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and authority

Define the visual and interaction contract for public, authentication, research and administrator interfaces. This revision implements the owner-approved kinetic editorial design direction and artifact 034 v0.3.0 in documentation only. It supersedes the earlier customer dashboard shell, Inter typography and rounded component defaults. This is not a component implementation or final page layout. Inherited requirements remain mandatory; new token values, dimensions and interaction patterns require owner approval. Artifacts 036 and 037 will be revised individually after approval of this document. The approved Marko modular monolith, Inertia React, TypeScript, Vite, Tailwind CSS, shadcn/ui and Lightweight Charts remain the baseline. No separate frontend service is introduced. Marko Admin may use its native templates; visual consistency does not require replacing its runtime with React.

## 2. Design principles

- Evidence before decoration: show observation session, scope, freshness and limitations near market values.
- Energetic editorial research, not transaction urgency: no buy/sell controls, bullish desirability badges, profit forecasts, urgency timers, score gauges or paid prominence.
- Beginner-first Indonesian labels; technical evidence remains accessible without payment to authorized researchers.
- Progressive disclosure may reduce complexity but cannot hide missingness, corrections, source or essential evidence.
- Use consistent semantic components, keyboard behavior and responsive hierarchy. Dense data must remain readable.
- Server authority controls access, feature activation, exact measurements and publication. UI is never a security or financial calculation boundary.

### Kinetic editorial identity

Use strong typography, asymmetric but ordered grids, generous whitespace, numbered editorial sections, thin separators and occasional strong rules. Favor a normal financial website over a collection of dashboard widgets. Use teal for identity and observation, not investment desirability. Motion expresses navigation, hierarchy and confirmed interaction; never market urgency. TradingView and Equticks are owner-supplied conceptual references, not copied assets or verified implementation dependencies. BRAND_GUIDELINES v0.4.0 records the approved logo concept; production asset package remains pending. Earlier wordmark and grid motifs are historical proposals. Do not imitate third-party branding. Avoid generic rounded-card grids, gratuitous gradients, glass effects and repetitive decorative badges.

## 3. Semantic color tokens

Hex values are design candidates. Preserve the brand palette; map it to semantic roles rather than embedding raw colors in components. All foreground/background pairs must be checked in context.

| Semantic token | Light | Dark | Purpose |
|---|---|---|---|
| background | #F8FAFC | #020617 | Page canvas |
| foreground | #0F172A | #F8FAFC | Main text |
| card / popover | #FFFFFF | #0F172A | Raised content |
| card-foreground | #0F172A | #F8FAFC | Surface text |
| primary | #0F766E | #5EEAD4 | Primary action |
| primary-foreground | #FFFFFF | #020617 | Action text |
| secondary / muted | #F1F5F9 | #1E293B | Secondary surfaces |
| muted-foreground | #475569 | #94A3B8 | Supporting text |
| accent | #CCFBF1 | #134E4A | Selected surface |
| accent-foreground | #134E4A | #CCFBF1 | Selected text |
| border | #CBD5E1 | #334155 | Decorative separators only |
| input-border | #64748B | #94A3B8 | Required control boundary |
| ring | #0F766E | #5EEAD4 | Focus indicator |
| destructive | #B91C1C | #FCA5A5 | Destructive action |
| destructive-foreground | #FFFFFF | #020617 | Destructive action text |
| direction-up-text | #166534 | #86EFAC | Observed positive change |
| direction-down-text | #B91C1C | #FCA5A5 | Observed negative change |
| direction-flat-text | #475569 | #94A3B8 | Verified unchanged value |
| warning-text | #92400E | #FCD34D | Delayed/partial attention |
| warning-surface | #FFFBEB | #422006 | Warning background |
| info-text | #1E40AF | #93C5FD | Informational state |
| success-text | #166534 | #86EFAC | Operational success with icon and label |
| error-text | #B91C1C | #FCA5A5 | Operational error with icon and label |
| chart-up | #166534 | #22C55E | Rising candle |
| chart-down | #B91C1C | #EF4444 | Falling candle |
| chart-grid | #E2E8F0 | #334155 | Decorative chart grid |
| chart-event | #0F766E | #5EEAD4 | Neutral event annotation |

Brand-primary #0D9488 is retained for identity/decorative accents; white normal text on it is prohibited. Original movement accents #22C55E and #EF4444 are retained, with darker light-theme chart candidates for contrast. Green/red direction must include signs or labels. Operational success/error must use explicit text and distinct icons, never imply market desirability. No green/red coding of event categories as recommendations.

### Static contrast checks

Calculated using WCAG sRGB relative luminance and (lighter + 0.05)/(darker + 0.05), rounded for reporting. These are isolated opaque color pairs, not a browser accessibility audit.

| Pair | Ratio | Normal text threshold 4.5:1 |
|---|---:|---|
| White on light primary | 5.47 | Pass |
| Dark canvas on dark primary | 13.64 | Pass |
| Light foreground on canvas | 17.06 | Pass |
| Light muted text on canvas | 7.24 | Pass |
| Dark muted text on dark card | 6.96 | Pass |
| Light up/down text on canvas | 6.81 / 6.18 | Pass |
| Dark up/down text on dark card | 12.71 / 9.41 | Pass |
| Light warning text on canvas | 6.78 | Pass |
| Dark warning text on dark card | 12.38 | Pass |

Test all actual pairings including hover, focus, selected, disabled, opacity, overlays, warning surfaces and charts. Decorative borders are not sufficient for required control boundaries. Relevant non-text contrast >=3:1; large text >=3:1. No claim of WCAG conformance.

## 4. Typography and localization

Plus Jakarta Sans with system sans fallback is the approved primary family; JetBrains Mono with system monospace fallback serves technical measurements, exact evidence and selected dense data. Prefer self-hosted WOFF2 variable fonts where supported; load only necessary weights, use a suitable fallback and measure layout shift. No external font request by default. This supersedes Inter for the UI; BRAND_GUIDELINES v0.4.0 reconciles this direction. Verify licensing and self-hosted delivery before bundling. Use tabular numerals for comparable values; avoid monospace body copy.

| Role | Size / line height (CSS px) | Weight |
|---|---|---|
| Display | 48/56 desktop; 36/44 mobile | 800 |
| Native measurement hero | 64/72 desktop; 48/56 mobile | 600 (mono) or 800 (sans) |
| H1 | 40/48; 32/40 mobile | 700–800 |
| H2 | 24/32 | 600–700 |
| H3 | 20/28 | 600 |
| Body | 16/24 | 400–500 |
| Navigation | 14/20 | 500–600 |
| Button | 14/20 | 600–700 |
| Table / compact UI | 14/20 | 400–500 |
| Caption | 12/16 | 400 |

Essential evidence and warnings use body or compact text, not caption-only treatment. Use rem equivalents and respect browser font scaling. Sentence case, approved Indonesian module names, canonical English tagline. Format Indonesian display numbers with comma decimal and period grouping; explicit units and currency, signed percentages, no assumed volume unit. Use verified session dates and WIB for relevant display times; UTC instants available in technical evidence. Unknown observation time: “Waktu pengamatan tidak tersedia.” Receipt time must be separately labeled. No implied live data.

## 5. Spacing, shape and layout

Candidate spacing scale in CSS px: 0, 4, 8, 12, 16, 20, 24, 32, 40, 48, 64, 96. Use rem-based tokens. Mobile gutters 16, desktop 24–32; editorial section spacing 32–64, related fields 8–12. Surface padding 16–24 when a boundary is necessary. Prefer open sections to cards. Geometry: radius-none 0, radius-small 2, radius-default 4; pills only for compact status/filter chips where useful. Overlays may use restrained shadow; avoid decorative elevation. Rules: 1px separator, 2px editorial divider, 3px optional accent edge. Use a 12-column desktop editorial grid (candidate 7:5 or 8:4 split), 8-column tablet and 4-column mobile grid; DOM reading order follows content priority, not visual placement.

| Width (CSS px) | Customer layout |
|---|---|
| 320–639 | Single column; hamburger; Radar cards |
| 640–767 | Flexible controls, wider mobile content |
| 768–1023 | Tablet; hamburger; optional two-column cards |
| 1024–1279 | Global navbar and Radar table if content fits |
| 1280–1535 | Wide asymmetric editorial composition |
| 1536+ | Constrained content with generous outer whitespace |

Breakpoints are candidates, not device detection. Component width and text zoom may require earlier collapse. Customer main navbar 64px candidate, sticky only; market subnavigation, contextual tabs and footer scroll normally. Desktop global search and navigation; mobile search icon and hamburger with equivalent destinations. No customer sidebar or persistent bottom navigation. Homepage is market-oriented, default after login except safe authorized return. Research max width 1440px, public 1120px candidate (market overview may use research width), auth form 480px within split composition. Admin alone uses sidebar (240px candidate), separate guard and MFA; responsive admin drawer must preserve permissions. No fixed-height evidence clipping. At 320px equivalent no unintended page-wide horizontal scrolling; intrinsically two-dimensional tables/charts may use labeled local regions. Prefer 44x44px touch targets; meet WCAG 2.2 AA minimum or applicable exception. Sticky navbar must not obscure focus, anchors or content; account for safe areas and virtual keyboard.

## 6. Theme behavior

Support light, dark and system preference. Default system; explicit selection persists as non-sensitive local preference. No account synchronization required initially. Apply theme before first paint using a CSP-compatible mechanism; verify Inertia navigation and chart updates without flashes or hydration mismatch. Theme changes preserve filters, scroll, focus and chart range where safe. No sensitive data in local storage. Use reduced-motion preference and the motion contract below. No animated radar implying streaming. No automatic flashing or pulsing market events.

### Motion tokens and interaction choreography

| Motion | Desktop candidate | Mobile candidate |
|---|---:|---:|
| Editorial headline entrance | 300–500ms | 300–400ms |
| Accent rule reveal | 250–400ms | 250–350ms |
| Evidence graphic reveal | 400–650ms | 300–450ms |
| Navbar hover / tab underline | 150–200ms | 150ms |
| Menu opening | 200–250ms | 200–250ms |
| Search panel | 180–220ms | 180–220ms |
| Filter / membership sheet | 220–280ms | 220–280ms |
| Evidence disclosure | 180–250ms | 180–220ms |
| Chart expansion | 250–350ms | 250–300ms |
| Row hover | 120–150ms | none required |
| Row entrance stagger | 40–60ms | 40–60ms |

Candidate entrance easing cubic-bezier(.16,1,.3,1), interaction easing ease-out. Prefer transform/opacity; avoid layout-thrashing hover padding, heavy parallax, scroll hijacking and animation dependencies without measured need. Reveal only known authorized values; no animated price counting or synthetic live ticks. Cap stagger to first visible group (candidate four rows); no delayed interaction or essential content. Reduced motion removes decorative transforms, stagger and animated chart expansion; use immediate state changes. Critical notices, focus, rights revocation and suspension take effect immediately, canceling ongoing transitions and clearing invalidated content. Never crossfade restricted or superseded evidence. Security and privacy confirmations remain restrained. Bookmark confirmation occurs only after committed server response. Motion must not alter semantic reading order or trap keyboard focus.

## 7. Component inventory and contracts

| ID | Component | Contract / candidate shadcn foundation |
|---|---|---|
| DS-C01 | App shell | Sticky global navbar, market subnavigation, hamburger, landmarks, skip link; admin-only sidebar |
| DS-C02 | Button | Primary, secondary, outline, ghost, destructive; pending/disabled states |
| DS-C03 | Form field | Label, input, hint, inline error, required state |
| DS-C04 | Search / combobox | Bounded instrument lookup, keyboard selection, no upstream fanout |
| DS-C05 | Filter bar | Select, date range, chips, clear, applied filter count |
| DS-C06 | Data table | Semantic headers, aligned numbers, bounded pagination, accessible scroll |
| DS-C07 | Event card / row | Identity, event label, session, native measurement, evidence link |
| DS-C08 | Evidence panel | Exact operands, units, rule version, source revisions, comparison window |
| DS-C09 | Status label | Text and icon, distinct lifecycle/coverage/freshness semantics |
| DS-C10 | Coverage summary | Valid/expected and missing/pending/failed counts; N/A when zero expected |
| DS-C11 | Quote summary | Price, signed change, source and observation-time disclosure |
| DS-C12 | Chart panel | Lightweight Charts, legend, controls, textual/table alternative |
| DS-C13 | Empty/error/loading | Contextual copy, safe retry, no fabricated values |
| DS-C14 | Dialog / sheet | Focus trap, Escape, return focus, explicit action |
| DS-C15 | Toast / inline alert | Noncritical feedback; persistent critical notices |
| DS-C16 | Pagination | Cursor-aware previous/next or load more; no invented total |
| DS-C17 | Account status | Verification state, resend, safe recovery |
| DS-C18 | Admin action | Permission-aware, reason, confirmation, version precondition |
| DS-C19 | Methodology link | Exact rule version, accessible glossary |
| DS-C20 | Theme selector | System/light/dark, labeled control |
| DS-C21 | Editorial section / directory | Numbered sections, strong heading, separators, responsive asymmetric grid |
| DS-C22 | Global navigation / search panel | Access-aware destinations, local authorized search, explicit close and focus restoration |
| DS-C23 | Contextual tabs | Non-sticky, route links for account, accessible tab semantics for in-page panels |
| DS-C24 | Expanded chart workspace | Explicit entry/exit, safe context restoration, keyboard and orientation support |
| DS-C25 | Event comparison graphic | Same authorized revision, exact labels, neutral annotation, accessible equivalent |
| DS-C26 | Watchlist membership selector | Own lists only, explicit apply/cancel, committed state, no provider fanout |
| DS-C27 | Split authentication layout | Brand motif and form; mobile compact introduction, form-first |
| DS-C28 | Synthetic public preview | Persistent synthetic label, isolated fixtures, no protected data or implied live status |

Use shadcn/ui source components as reviewed application code, not proof of accessibility or compatibility. Candidate primitives include Button, Input, Label, Select, Combobox, Table, Card, Badge, Alert, Dialog, Sheet, Dropdown Menu, Tabs, Skeleton, Tooltip and Toast. Exact availability and underlying dependencies must be verified at selected versions. Icons candidate Lucide, consistent 16/20/24 px; decorative icons hidden from assistive technology; icon-only actions require accessible names. No tooltip-only essential evidence. Disabled controls explain prerequisites in nearby text when relevant. Pending mutations prevent accidental duplicates, but server idempotency remains authoritative.

## 8. Research component behavior

Radar card: qualified symbol and instrument name, Indonesian event label, completed observation session, measured value with unit, concise factual summary and “Lihat detail”. Neutral chronological ordering: session descending, qualified symbol, event type and stable event ID ascending ordinal. No sorting by magnitude, desirability or subscription. No “strong buy”, “high confidence”, intensity meter or proprietary score. Event type uses neutral label/icon. Watchlist action explicitly adds/removes a user-selected instrument; do not imply recommendation. Restore filter context on return, subject to current authorization and valid cursor.

Evidence panel: exact decimal strings and rational operands from server, approved rule version, compatible series context, source revisions, all tied extrema sessions chronologically, observation/detection/publication times separately. B0 volume strictly above twice prior 20 eligible completed volumes mean; close strictly above prior 20 maximum high or below prior 20 minimum low. Current excluded; 21 compatible completed bars, no gaps, equality nonmatch, zero mean unavailable. NUM-BASIC-v1 exact server comparisons; display rounding cannot determine match. Near thresholds show additional precision or explain rounded display. Optional native distances are not scores or detection dependencies. B1 provider-only indicators disabled by default; no local formulas, warmup or AI fallback.

### Editorial composition contracts

Homepage and Pulse: continuous scrolling sections, not widget grids. Public homepage preview uses clearly labeled synthetic examples, separate from authorized observations and never mixed into actual counts. Guests and unverified accounts cannot access actual research or search. Navbar-only global search uses authorized stored results for verified active accounts subject to current authority; guest affordances may lead to safe authentication without queries or matches. Radar desktop uses table and inline filters; mobile uses sharp cards and explicit apply/cancel filter sheet. Detail opens a normal page, not a modal. Watchlists use numbered directory rows and contextual member/event tabs, not portfolio holdings. Account uses horizontal route navigation and asymmetric description/control columns stacked on mobile. Login/register use split editorial composition with a compact mobile introduction; no hero blocking the form. Admin uses separate sidebar-based shell and native templates where compatible. These contracts do not add routes or features to the 39 approved IA page contracts.

Event detail: identity and lifecycle notice first, prominent native measurement and beginner summary, custom comparison graphic and annotated historical chart, then exact evidence with progressive disclosure, provenance and limitations. EVT-001 graphic compares current volume, prior mean and strict twice-mean threshold on consistent zero-based volume scale; EVT-002/003 annotate prior extrema and current close on a labeled price axis, include all tied sessions in evidence. Do not distort axes or imply projections. Complete 21-session evidence remains available free to authorized users. Exact evidence and chart must share the same authorized revision; no stale/new mixing. Synthetic examples must be explicitly labeled and never used as provider evidence.

## 9. Chart design

Daily candlesticks and volume from authorized stored observations. Candidate default range 3 months only if available; page specification decides exact range and controls. Show actual available date range, instrument, timeframe, currency/verified volume units, adjustment basis, source and freshness. No invented bars, interpolation across missing expected sessions, zero substitution or implied continuous trading. Distinguish market closure from missing expected data; use explicit gap notices and accessible table. Neutral event marker at relevant observation session, not buy/sell arrows; marker opens authorized event detail. No future price extension or projection. B1 overlays only verified provider observations after activation; no chart plugin indicator calculation. No independent financial arithmetic in React. Decimal-to-number conversion for coordinates only; reject nonfinite/unsafe display conversions, preserve exact values in accessible evidence. Chart crosshair, keyboard-accessible range controls, readable axis labels, visible legend, non-color direction cues and textual summary/table. Respect theme and reduced motion. Verify Lightweight Charts attribution/license and selected version API before implementation. No external market data fetch from chart component. Embedded chart is wide; expanded workspace is a contextual state, not a new route. Explicit exit and Escape where appropriate, restore focus, range and scroll only after current authority check. Support portrait and landscape without forced rotation; accessible table remains reachable. Use server-provided exact values for crosshair labels where available; coordinate conversion never becomes evidence. Temporary workspace controls are not an additional sticky website navigation bar.

## 10. State and message system

| State | Indonesian candidate | Required behavior |
|---|---|---|
| Loading | Memuat data… | Skeleton only; no fake numbers |
| Valid empty | Belum ada kejadian yang sesuai dengan filter Anda. | Relevant evaluation complete |
| Partial | Sebagian saham belum dapat diperiksa. | Actual coverage and limitations |
| Unavailable | Data belum cukup untuk memeriksa kondisi ini. | No zero/nonmatch substitution |
| Pending | Pemeriksaan kondisi belum selesai. | Distinct from failed/unavailable |
| Failed | Pemeriksaan belum berhasil. | Safe retry or status guidance |
| Stale | Data terakhir tersedia pada … | Actual known observation time |
| Corrected | Informasi kejadian ini telah diperbarui. | Current authorized evidence and correction notice |
| Retracted | Kejadian ini tidak lagi berlaku setelah koreksi. | Exclude from active feeds |
| Suspended | Informasi ini sementara tidak ditampilkan. | No invalidated evidence |
| Withheld | Informasi tidak tersedia. | Non-disclosing rights/access response |
| Disabled B1 | Fitur belum tersedia. | Absent from normal navigation |

Coverage valid = matched + not_matched divided by frozen expected manifest; disabled rules excluded, enabled missing/pending/failed retained; zero denominator N/A. Coverage and freshness independent of event lifecycle and publication. Basic Pulse labels supported subset, not full market; missing quote not unchanged. Show persistent critical notices near affected data. No automatic optimistic publication or stale cached evidence after rights/hold changes. Empty, loading, partial and error states must be distinguishable without color. Announce asynchronous updates politely; critical errors use appropriate alert semantics without repetitive announcements.

## 11. Forms, navigation and accessibility

Use native semantic elements where possible. Visible labels, descriptions and errors linked programmatically; error summary focuses first invalid field after submission. Password managers and paste supported; no PII in URLs or telemetry. Verification and recovery use approved security flows; GET link preview must not consume token. Separate admin shell, MFA and privileged permissions; masked PII by default. Destructive confirmations name affected resource, require reason/version where applicable, report actual committed outcome or accepted asynchronous work, not premature success. No arbitrary rule or quota override UI.

Target WCAG 2.2 AA: keyboard-only operation, skip link, logical headings, visible focus with candidate 2 px outline plus 2 px offset, no obscured focus, accessible names, dialog focus restoration, screen reader status, 200% text zoom and 400% reflow checks. Test actual browser and assistive technology combinations; automated scans alone insufficient. Mobile hamburger exposes equivalent authorized destinations with active text/aria-current, safe-area and keyboard handling. Menu/search panels are mutually exclusive; opening search focuses input, closing restores trigger, selection navigates to authorized detail. Contextual tabs scroll normally and use links for route navigation, keyboard tab semantics for in-page panels. Sheets and expanded chart manage focus, Escape and scroll restoration; no persistent bottom nav. Tables use headers and captions; do not convert to inaccessible div grids. Chart alternatives provide equivalent essential evidence without requiring pointer interaction. Public methodology/glossary links accessible. Avoid color-only or hover-only interactions.

## 12. Frontend integration and governance

Map semantic tokens to Tailwind theme and shadcn CSS variables after version resolution; use a single token source and typed component variants. Proposed shared component families: primitives, navigation, research, account, admin adapters. Follow Marko-native module ownership; exact asset discovery and shared component paths deferred to implementation compatibility review. Inertia props and REST resources share authorization and serialization. No client-only permissions or cached protected props overriding current rights. No Next.js, mandatory SSR, separate frontend server or new service. Marko Admin may map tokens to native templates with equivalent accessibility and security. Review component source updates, lockfiles, licenses and dependency audit; no unreviewed component generator changes. DevAI development only, synthetic fixtures and approved source; no PII, secrets or unauthorized market data. Component examples are synthetic and clearly labeled.

## 13. Performance and validation

Preserve candidate NFR p75 mobile LCP <=2.5s; add proposed p75 INP <=200ms and CLS <=0.1 for review, not measured or approved SLA. Measure evidence/chart readiness separately. Test representative lower-end Android and constrained network, portrait/landscape, font fallback and reduced motion. Lazy-load chart code where appropriate, bound chart points and tables per API contract, avoid excessive fonts/icons, reserve chart dimensions to reduce layout shifts. Do not defer essential coverage or rights checks for speed. No measured performance or approved bundle budget yet. Verify frontend peer dependencies, Vite/Inertia asset loading, CSP-safe themes, chart licensing, accessibility, exact string serialization, safe cache invalidation and admin template compatibility. Browser test candidate Playwright; no package installation or execution here.

## 14. Acceptance fixtures (specified, not executed)

| ID | Scenario | Expected result |
|---|---|---|
| DS-T01 | Light/dark primary text | Contrast >=4.5:1 |
| DS-T02 | All semantic states | Actual contrast and non-color cues pass |
| DS-T03 | Brand teal with white normal text | Rejected |
| DS-T04 | Keyboard navigation | All destinations and controls reachable |
| DS-T05 | Focus under sticky navigation | Visible and unobscured |
| DS-T06 | 320px reflow | No unintended page horizontal scroll |
| DS-T07 | 200% text zoom | No clipped essential evidence |
| DS-T08 | Theme switch | Preserve safe context and chart range |
| DS-T09 | Reduced motion | No unnecessary animation |
| DS-T10 | Screen reader dialog | Named, trapped focus, restored on close |
| DS-T11 | Form validation | Linked errors and focus |
| DS-T12 | Pending mutation | No duplicate logical effect |
| DS-T13 | Direction without color | Signed value and text remain |
| DS-T14 | Volume exactly 2x | No matched event |
| DS-T15 | Rounded ratio near threshold | Exact server outcome retained |
| DS-T16 | Tied extrema | All sessions accessible |
| DS-T17 | Missing candle | No synthetic fill |
| DS-T18 | Unknown quote time | Not replaced by receipt time |
| DS-T19 | Missing quote | Not shown as unchanged |
| DS-T20 | Zero expected manifest | Coverage N/A |
| DS-T21 | Partial empty feed | Not claimed complete nonmatch |
| DS-T22 | Pending versus failed | Distinct labels |
| DS-T23 | Correction invalidates cached card | Current authority blocks stale evidence |
| DS-T24 | Retracted event | Absent from active list |
| DS-T25 | Rights withheld | No restricted evidence |
| DS-T26 | B1 disabled | No active indicator controls |
| DS-T27 | B1 missing provider value | Unavailable, no local formula |
| DS-T28 | Chart display conversion | Never affects detection |
| DS-T29 | Chart without pointer | Equivalent accessible evidence |
| DS-T30 | Chart attribution | Verified license and attribution |
| DS-T31 | Neutral event order | No magnitude or paid ranking |
| DS-T32 | Free researcher | Essential evidence accessible |
| DS-T33 | Admin session absent | No protected admin data |
| DS-T34 | Admin PII | Masked unless authorized |
| DS-T35 | Verification link preview | No token consumption |
| DS-T36 | Production error | No secret or stack trace |
| DS-T37 | DevAI fixture | Synthetic only |
| DS-T38 | Unsupported frontend peer versions | Block selection |
| DS-T39 | Mobile performance | Measure LCP and evidence readiness |
| DS-T40 | Unresolved M00/M01 | No implementation or release authorization |

| DS-T41 | Customer desktop shell | Global navbar, no sidebar; market subnavigation scrolls |
| DS-T42 | Customer mobile shell | Hamburger/search, no persistent bottom navigation |
| DS-T43 | Sticky main navbar | Context tabs scroll; focus and anchor targets unobscured |
| DS-T44 | Homepage after login | Homepage or safe authorized return, no dashboard |
| DS-T45 | Public preview | Synthetic label persistent; no protected observations |
| DS-T46 | Guest search | No unauthorized results or upstream fanout |
| DS-T47 | Font delivery | Plus Jakarta Sans and JetBrains Mono, verified licenses and fallback |
| DS-T48 | Sharp geometry | Default 0–4px, no generic rounded widget grid |
| DS-T49 | Responsive Radar | Inline desktop filters/table; mobile cards/sheet |
| DS-T50 | Expanded chart | Explicit exit, current authority, restored safe context |
| DS-T51 | Event comparison | Same revision, correct axes, exact accessible labels |
| DS-T52 | Progressive evidence | Complete free evidence reachable without pointer |
| DS-T53 | Motion interrupted by hold | Invalidated evidence removed immediately |
| DS-T54 | Reduced motion | No stagger or decorative chart transition |
| DS-T55 | Watchlist membership | Confirmed mutation only; own lists, no upstream call |
| DS-T56 | Account tabs | Existing routes, no sidebar, reflow at 320px |
| DS-T57 | Split authentication | Form-first mobile, no security flow changes |
| DS-T58 | Admin isolation | Sidebar only admin, separate guard and MFA |
| DS-T59 | Mobile interaction performance | Measure INP/CLS and font/chart readiness |
| DS-T60 | Brand reconciliation | Original preserved; targeted revision remains open |

## 15. Reconciliation and approval

| ID | Obligation | Status |
|---|---|---|
| DS-RC01 | IA-RC01: BRAND_GUIDELINES v0.2.0 Inter, typography and geometry/motion conflict; targeted owner-approved revision, preserve original | Open |
| DS-RC02 | IA-RC02: revise PAGE_SPECIFICATIONS and WIREFRAMES individually after this approval | Open |
| DS-RC03 | IA-RC03: canonical /instruments/{instrument_id} web route versus API_DESIGN older route; REST unchanged | Open |
| DS-RC04 | IA-RC04: account security/email/session and admin permission/reveal action contracts; specific 412/428 preconditions | Open |
| DS-RC05 | IA-RC05: PRD/FR-016/017/026/027, feature matrix, journeys, registration/activation metrics, verification/welcome/admin workflows | Open |
| DS-RC06 | IA-RC06: guest research/feedback, watchlist capacity and privacy policies | Open |
| DS-RC07 | IA-RC07: final dependency audit, runtime/rights/legal compatibility and release gates | Open |
| DS-RC08 | Validate proposed type scale, motion durations, responsive thresholds, INP/CLS and actual contrast/assistive technology | Open |

Historical architecture reference superseded by SYSTEM_ARCHITECTURE v0.3.0 and ADR-003/009; preserve runtime-neutral component contracts. Preserve the original architecture and design system files. No new scope, pricing, guest access, market alerts or AI activation is authorized. The approved direction is fixed; detailed token sizes, grid ratios, motion timings and additional performance targets are candidates for owner approval. The isolated contrast results in section 3 are retained from v0.1.0, not a new browser audit. All 60 acceptance fixtures remain unexecuted. No application code, package installation, production UI, live provider requests or legal review performed. M00 remains in progress; M01 provider/legal feasibility remains open. Both must be accepted plus explicit owner implementation authorization; external release requires separate rights/legal/security/recovery acceptance. Historical v0.2.0 disposition; current reconciliation and next review are in §19.


## 16. J3 component-state reconciliation

Accepted foundations in §§2–7 remain controlling; no token, component ID, page ID, route or permission key is added. The following behavioral refinements are proposed documentation contracts under accepted J0, API, SECURITY and IA v0.3.0. Existing component inventory rows remain unchanged; this section controls conflicting historical wording.

| Existing components | Proposed state contract |
|---|---|
| DS-C01/C04/C22/C23 | Navbar-only global search; no actual queries or results for guests, unverified or suspended accounts. Selection uses `/instruments/{instrument_id}`; REST unchanged, no alias. Explorer discovery is not a second global search. Public shell and labeled synthetic previews only for guests. Restricted own controls for unverified users; suspended users have no general account shell. Sidebar admin only, permission-filtered; no customer bottom navigation. |
| DS-C03/C17/C27 | Registration committed atomically with verification intent; distinguish pending verification, resend accepted and delivery unknown. Generic recovery/resend, no enumeration. GET confirmation non-consuming; explicit POST consumes once and commits one logical welcome intent, not guaranteed SMTP delivery. No automatic session from verification. Homepage or safe normalized currently authorized return, no forced Radar. |
| DS-C02/C03/C14/C17 | Password change requires recent auth and current credential proof; revoke affected sessions. Email replacement keeps old verified address until new verification and atomic uniqueness; one pending intent, cancel or replacement fences old token. Show pending/canceled/expired/conflict/committed states, safe old-address notice, affected-session revocation. No new expiry selected. |
| DS-C06/C14/C17/C15 | Own-session list uses safe opaque references and minimal authorized metadata, current device distinction, revoke other devices and own current session. No tokens or raw IP; exact representation and bulk semantics unresolved. Revoked session clears protected context immediately. |
| DS-C03/C09/C13/C17 | Privacy request submitted/pending/completed/failed, identity proof and reviewed fulfillment; 202 not deletion complete. Restricted suspended-account privacy channel must not restore general login. Public privacy guidance separate; exact entry route and proof unresolved. Retention, lawful basis and response periods subject to legal review, no indefinite storage assumption. |
| DS-C02/C03/C15 | Feedback verified active only, separate optional contact consent; no anonymous submission or raw feedback telemetry. |
| DS-C02/C14/C26 | Own lists only, verified ownership and current authority. Capacity unknown or unapproved blocks mutations; concurrent capacity checks atomic server-side. Show safe unavailable/conflict state, no unlimited entitlement or numeric limit. No optimistic membership success. |
| DS-C07/C08/C09/C10/C11/C12/C19/C24/C25/C28 | Preserve exact server evidence, all ties, ordinal neutral order, frozen denominator, independent freshness/lifecycle/publication; no local financial calculation or B1 fallback. Synthetic examples isolated and persistently labeled, never actual market counts or research credit. |

For each state use visible text, accessible name and programmatic status; no color-only distinctions. Keep non-sensitive input only where safe; never retain tokens, credentials or revealed fields in history, local storage, analytics or stale props. Cancel animations and clear invalidated protected context immediately; focus moves to a safe notice or authorized destination without trapping the user. Already delivered bytes cannot be recalled. No new visual token or motion duration selected.

## 17. Privileged and mutation state contracts

DS-C18 composes existing buttons, forms, dialogs, tables, status labels and alerts. Separate admin guard and MFA; granular read, mutation, reveal and approval categories are not permission keys or role grants. Operational, incident, audit and mail reads remain separately scoped. Masked user lookup is default. Reveal only separately authorized field/purpose, recent authentication, reason and restricted durable audit; never secrets. Do not preload revealed data in hidden DOM or props. Clear on scope loss, close or revocation; no generic reveal. High-risk reveal requires independent approval. Audit unavailable blocks protected action.

High-risk privilege escalation, MFA recovery, restoration/hold release, suspension reversal, rights/quota/rule activation and protected publication changes require independent eligible reviewer; ambiguous classification blocks. No self-escalation or single-operator exception. Reviewer distinct from requester and beneficiary where applicable, current grant/MFA/recent auth/reason. Bind approval to immutable intent, target, version/generation and evidence; material change invalidates. Show requested/pending/rejected/invalidated/approved/committed separately; approval is not execution. Recheck requester/reviewer authority at execution and commit. Immediate authorized protective containment uses current authoritative scope, durable audit and generation fencing without waiting for reopening approval; no automatic reopening. Correction replay bounded and fenced. Content/config revisions allowlisted and versioned. No exact new routes or keys selected.

| Response | DS-C13/C15/C18/C26 treatment |
|---|---|
| 409 | Safe domain, snapshot or idempotency conflict; restart invalidated pagination or review original intent, no blind retry. |
| 412 | Supplied required version stale; reload authorized current state and explicitly reconfirm. |
| 428 | Required precondition missing; obtain authorized version before resubmission. |
| 422 | Safe field errors, preserve only non-sensitive input. |
| 202 | Durable acceptance, pending status, not completion. |
| 401/403/404 | Safe reauthentication or denial, no protected existence disclosure. |
| 503 | Safe unavailability, no optimistic success; retain containment. |

Authorization precedes revealing precondition errors; idempotent replay requires current authority. Ambiguous commit requires authoritative lookup, not blind retry. Persistent worker isolation, transaction cleanup, current authority at protected output and commit, and independent recovery fencing remain mandatory. No UI-only authority. Critical notices persist and are accessible; no toast-only failure or success claim. Exact request schemas and permission assignments remain open.

## 18. Owner policy traceability and proposed acceptance fixtures

| Policy | Exact owner direction | Component application |
|---|---|---|
| J0-P01 | Canonical instrument web route `/instruments/{instrument_id}` | C04/C22 §16 |
| J0-P02 | Require email verification before research | C01/C17 §16 |
| J0-P03 | Guest access limited to public information and synthetic previews | C28 §16 |
| J0-P04 | Guest feedback: registered users only | C03 §16 |
| J0-P05 | Defer numeric watchlist limits until capacity evidence | C26 §16 |
| J0-P06 | Defer exact privacy and retention periods to legal review | C17 §16 |
| J0-P07 | Feedback eligible only for verified accounts | C03 §16 |
| J0-P08 | Post-login and post-verification homepage or safe authorized return | C17/C27 §16 |
| J0-P09 | One logical welcome email after verification | C17 §16 |
| J0-P10 | Recent authentication; verify new email before replacing old address | C03/C17 §16 |
| J0-P11 | View and revoke own sessions; support logout from other devices | C06/C17 §16 |
| J0-P12 | Suspended accounts blocked from research; safe restricted privacy request channel retained | C17 §16 |
| J0-P13 | Granular administrator permissions, deny by default | C18 §17 |
| J0-P14 | Masked by default; separately authorized, justified and audited sensitive reveal | C18 §17 |
| J0-P15 | Independent approval for high-risk privileged changes; no self-escalation | C18 §17 |
| J0-P16 | Activation 168 hours from account creation; measure verification separately | §19 measurement |
| J0-P17 | Durable privacy request, status tracking and reviewed fulfillment | C09/C17 §16 |
| J0-P18 | Require verified protective watchlist limits before activation | C26 §16 |

All additions are proposed and NOT_RUN.

| ID | Scenario | Expected result |
|---|---|---|
| DS-T61 | Guest/unverified navbar | No actual lookup or protected props; synthetic label persists |
| DS-T62 | Canonical selection | Existing instrument route only; no alias |
| DS-T63 | Registration/verification | Atomic intent; GET non-consuming; POST once; welcome distinct from delivery |
| DS-T64 | Unsafe return | Homepage fallback; no session created by verification |
| DS-T65 | Password/email change race | Recent auth; stale token fenced; old address retained until commit; affected sessions revoked |
| DS-T66 | Own-session revoke | Opaque references; no cross-account or token disclosure; clear revoked context |
| DS-T67 | Suspended privacy | Restricted proof only; no general shell; durable status not false completion |
| DS-T68 | Feedback eligibility | Verified active only; no raw text telemetry |
| DS-T69 | Capacity missing/concurrent | Block until approved limits; no overflow or optimistic success |
| DS-T70 | Masked reveal | Separate grant, reason, recent auth and audit; clear on scope loss |
| DS-T71 | High-risk approval | Independent reviewer; stale/self approval blocked; no exception |
| DS-T72 | Protective containment | Immediate authorized audited hold; no automatic reopening |
| DS-T73 | 409/412/428 | Distinct accessible recovery; no blind retry or existence leak |
| DS-T74 | Revocation during motion | Cancel transitions; clear protected content and restore safe focus |
| DS-T75 | Measurement | No synthetic/verification-only research credit or activation reset |
| DS-T76 | Responsive privileged states | Keyboard, screen reader, 320px reflow, zoom and reduced motion; no clipped critical notices |

## 19. Reconciliation, evidence and approval boundary

DS-RC01/R10: approved brand v0.4.0 concept controls; production assets, trademark and font licensing remain open. DS-RC02: historical PS/WF revisions accepted; J3 impact review pending individually. DS-RC03/R01: canonical route aligned; REST unchanged. DS-RC04/R02–04: account/admin and precondition states propagated; exact schemas, routes, permission keys, identity proof and detailed page mapping pending. DS-RC05/R05: J1/J2 definitions accepted; page/layout propagation pending. DS-RC06/R06: guest/feedback policies accepted; numeric capacity and privacy/legal evidence open. DS-RC07: runtime/rights/legal and release evidence open. DS-RC08/R13: actual browser contrast, keyboard/assistive technology, 200% zoom, 400% reflow, motion, typography, performance and compatibility evidence open. Historical §15 rows preserved, not current contradictory policy. No R01–14 finding formally closed.

WMR counts valid authorized event detail or validated chart renders, Monday–Sunday WIB. ACT-001 first valid event detail within 168h of account creation, eligible mature registrations including unverified; ACT-002 unchanged. VER-001 seven-day verification rate and VER-002 median first verification time among successes with sample size and rate remain separate; no clock reset. Mature exact local D7/D30 unchanged. No navigation, synthetic preview, failed render or verification alone qualifies as research. Missing telemetry not zero. No raw email, token, session identifiers, feedback, watchlist contents or sensitive reveal in product telemetry. B0/B1/F/X, ADR-001–010 and A01–04 preserved.

Source approval hashes available for ADR-001 and FEATURE_MATRIX, USER_JOURNEYS, SUCCESS_METRICS, API_DESIGN, SECURITY, INFORMATION_ARCHITECTURE v0.3.0 compared independently; other approval hashes unavailable. Exact row and token table checks and dependency resolution are not exhaustive semantic certification. Original 28 components, 60 fixtures and eight reconciliation rows retained. DS-T61–76 proposed, all NOT_RUN. No new token values or production assets, application code, package installation, provisioning, provider calls, legal review or accessibility/application tests. M00/M01 remain open; production requires both accepted and explicit authorization; external release separately gated. Next PAGE_SPECIFICATIONS impact review only after explicit owner authorization.
