---
project: Seeknail
document: BRAND_GUIDELINES
version: 0.4.0
supersedes: 0.3.0
status: draft
last_updated: 2026-12-13
depends_on:
  - PRODUCT_VISION.md@0.1.0
  - ADR-001.md@1.0.0
  - PRODUCT_PRINCIPLES.md@0.2.0
  - PRODUCT_SCOPE.md@0.2.0
  - PRODUCT_GLOSSARY.md@0.2.0
  - INFORMATION_ARCHITECTURE_v0.2.0.md@0.2.0
  - DESIGN_SYSTEM_v0.2.0.md@0.2.0
  - PAGE_SPECIFICATIONS_v0.2.0.md@0.2.0
  - WIREFRAMES_v0.2.0.md@0.2.0
  - SYSTEM_ARCHITECTURE_v0.2.0.md@0.2.0
  - PRODUCT_ROADMAP_v0.2.0.md@0.2.0
---

# Seeknail — Brand Guidelines

**Find patterns, not predictions.**

Domain: seeknail.net

## 1. Purpose and authority

Define a consistent brand for the website, application, documentation, notifications, social channels and future integrations. The four approved foundation artifacts and accepted ADR-001 govern this document. This targeted revision records the owner-approved UI/UX direction in artifacts 034–037 v0.2.0. New wording and reconciliation dispositions await approval of this revision. The approved Design System controls detailed component tokens; historical references to brand v0.2.0 are preserved and resolved through the explicit reconciliation in section 16. MUST and MUST NOT express mandatory inherited boundaries or proposed requirements upon approval. This records an approved logo concept, not a final production logo package, component design system or legal opinion.

## 2. Brand identity

| Attribute | Standard |
|---|---|
| Official name | Seeknail |
| Approved concept wordmark | Seeknail. (visual lockup; official prose name unchanged) |
| Domain | seeknail.net |
| Tagline | Find patterns, not predictions. |
| Category | Market intelligence platform |
| Flagship | Market Radar |
| Initial audience | Independent researchers, self-directed market participants and technical analysis learners |
| Initial market | Supported IDX equities |
| Launch | Free public beta, subject to release gates |

Use Seeknail in prose and headings. Do not split the name, invent an acronym, or change spelling. Use the lowercase domain in links. The brand does not imply affiliation with IDX, OJK or Equticks. Verify trademark availability and third-party naming rights before public launch.

## 3. Positioning and promise

Seeknail helps users discover, monitor and understand observable market conditions through explainable technical event detection and independent research tools.

The promise is access to evidence and methodology, not a profitable outcome, complete market coverage, uninterrupted availability or real-time data. Describe only released and verified capabilities as available. Market Radar is the flagship; Market Research and Custom Monitoring are supporting pillars. Do not position Seeknail as a trading signal service, broker, adviser, portfolio manager or prediction engine.

## 4. Personality and voice

| Trait | Express through | Avoid |
|---|---|---|
| Objective | Measured facts and disclosed criteria | Hype and subjective stock picks |
| Precise | Units, timestamps, thresholds and limitations | Vague certainty |
| Calm | Clear, proportionate messages | Urgency, fear and FOMO |
| Accessible | Plain language, optional technical detail | Unexplained jargon |
| Transparent | Sources, methodology and corrections | Concealed limitations |
| Independent | User-defined research and monitoring | Prescriptive transactions |

Use short sentences, active voice and concrete observations. Distinguish fact from interpretation. Explain acronyms on first use for general audiences. Use sentence case for UI labels, except established module names and identifiers. Avoid excessive punctuation, emojis, sensational headlines and anthropomorphizing the event engine. Never imply that an AI or indicator knows what prices will do next.

## 5. Tagline and message hierarchy

The official tagline is exactly “Find patterns, not predictions.” Preserve capitalization, comma and final period. Use it on the landing page, brand lockup, onboarding and selected marketing materials; it need not appear on every screen. Do not append performance promises. The English tagline remains canonical; a proposed explanatory Indonesian rendering is “Temukan pola, bukan prediksi.” It is not a replacement tagline without approval.

Message hierarchy: brand → tagline → factual description → relevant capability → limitations or methodology → neutral action.

## 6. Logo direction (owner-approved concept)

The owner approved the final generated concept in conversation on 2026-12-13. Reference: `SEEKNAIL_LOGO_APPROVED_CONCEPT.png` (unchanged copy of the approved raster image). SHA-256: ffec8bafe0acf3cb4201d5b177a837008b831be265f7e3a2a3170665c921469d.

The mark combines two unequal white circular outlines on dark navy with solid teal abstract finger-inspired bars. The larger circle contains four bars; the smaller contains three in the approved image. The larger group evokes natural finger heights: middle tallest, index and ring approximately comparable, little shortest. Preserve the approved visual rather than silently replacing it with a different bar count or literal hand. The meaning is discovery (seek) and fingernails (nail), with a secondary resemblance to market chart bars. No binocular housing, reflections, literal anatomy, gradients or 3D effects in the production mark. The reference presentation has decorative corner treatments; these are not part of the mark. The mark is not a financial observation or directional recommendation.

The reference wordmark reads Seeknail. with white Seek and teal nail. on dark navy. The official prose name remains Seeknail and the tagline is unchanged. Use existing palette tokens for production; raster colors and typography are not verified token or font masters. Light-mode adaptation, exact vector geometry, clear space, monochrome and reversed variants, favicon, SVG master and PNG exports require separate validation. Preliminary clear space one quarter icon width, minimum 24 CSS px with 16px favicon test remain candidates. No stretching or arbitrary recoloring. Trademark and asset rights review remain mandatory before public use.

## 7. Color direction (retained)

| Token | Hex | Role |
|---|---|---|
| brand-primary | #0D9488 | Teal identity, decorative emphasis |
| brand-action-light | #0F766E | Primary action background on light UI, white text |
| brand-action-dark | #5EEAD4 | Accent/action on dark UI, dark text |
| ink | #0F172A | Primary light-mode text |
| canvas-light | #F8FAFC | Light canvas |
| surface-light | #FFFFFF | Light surface |
| canvas-dark | #020617 | Dark canvas |
| surface-dark | #0F172A | Dark surface |
| text-dark | #F8FAFC | Primary dark-mode text |
| muted-light | #475569 | Secondary text on light canvas |
| muted-dark | #94A3B8 | Secondary text on dark canvas |
| movement-up | #22C55E | Upward price movement, chart accent |
| movement-down | #EF4444 | Downward price movement, chart accent |
| warning | #D97706 | Data delay or attention, not trade urgency |
| neutral | #64748B | Neutral chart accents and borders |

Use semantic tokens, not raw colors in components. Brand teal is not a buy indicator. Green/red describe observed direction only; pair with signed values, text or shapes. Use darker green/red text on light surfaces (candidate #166534/#B91C1C), lighter variants on dark surfaces (candidate #86EFAC/#FCA5A5). Do not assume every listed accent meets text contrast. White on brand-primary is not approved for normal text. Use action-light instead. Separate operational success/error from price direction through labels and icons. Detailed semantic mappings and component states belong in DESIGN_SYSTEM_v0.2.0.md; actual contrast verification remains outstanding.

## 8. Typography and kinetic editorial identity

Primary family: Plus Jakarta Sans with system sans-serif fallback, superseding Inter. Technical family: JetBrains Mono with system monospace fallback for exact evidence, native measurements and selected dense data. Use tabular numerals for comparable values; avoid monospace body prose. Prefer self-hosted WOFF2 variable fonts where supported, necessary weights only, no external font request by default. Verify licensing, fallback metrics, delivery and layout shift before bundling.

| Role | Desktop size / line height | Mobile size / line height | Weight |
|---|---|---|---|
| Display | 48/56 | 36/44 | 800 |
| Native measurement hero | 64/72 | 48/56 | 600 mono or 800 sans |
| H1 | 40/48 | 32/40 | 700–800 |
| H2 | 24/32 | 24/32 | 600–700 |
| H3 | 20/28 | 20/28 | 600 |
| Body | 16/24 | 16/24 | 400–500 |
| Navigation | 14/20 | 14/20 | 500–600 |
| Button | 14/20 | 14/20 | 600–700 |
| Table | 14/20 | 14/20 | 400–500 |
| Caption | 12/16 | 12/16 | 400 |

Values are CSS px reference sizes from approved DS v0.2.0; use rem equivalents and respect scaling. Essential evidence and warnings must not be caption-only. Indonesian number formatting, explicit verified units, signed changes and observation-time disclosure remain mandatory.

### Visual composition

Kinetic Editorial Market Intelligence combines energetic visual hierarchy with calm, factual language. Use strong typography, asymmetric ordered grids, numbered sections, open content, generous whitespace, 1px separators and 2px editorial rules; optional 3px accent edge. Radius tokens 0/2/4px; compact status/filter chips may be pills where useful. Restrained overlay shadows only. Avoid generic rounded widget grids, gratuitous gradients, glass effects and decorative badges. Teal marks observation and identity, never desirability. Static observation-grid motifs and earlier illustrative `seeknail.` wordmarks are not final logo assets; use the approved concept in section 6 as the design reference. Third-party references are conceptual, not permission to copy assets.

Customer surfaces use a normal website shell: sticky main navbar only, desktop global navigation and mobile hamburger/search, non-sticky contextual tabs, no customer sidebar or persistent bottom navigation. Admin retains a separate permission-filtered sidebar/drawer. Split authentication composition becomes form-first on mobile. Apply the same identity to editorial reports, market pages, watchlists and public information; do not introduce new routes or capabilities.

### Expressive motion

Motion communicates hierarchy, navigation and committed interaction, not market urgency. Use DS v0.2.0 timing ranges: headline 300–500ms desktop / 300–400ms mobile; rule reveal 250–400 / 250–350ms; evidence graphic 400–650 / 300–450ms; tab underline 150–200 / 150ms; menu 200–250ms; search 180–220ms; sheets 220–280ms; evidence disclosure 180–250 / 180–220ms; chart expansion 250–350 / 250–300ms; desktop row hover 120–150ms; stagger 40–60ms, candidate first four visible rows only. Prefer transform/opacity, native CSS and measured need before adding dependencies. Reduced motion removes decorative movement and stagger. Essential content, focus and interaction must not wait for animation. No continuous radar sweep, flashing prices, animated counters, synthetic ticks, heavy parallax or scroll hijacking. Corrections, suspension and rights revocation immediately clear invalidated content; never crossfade restricted evidence. Security and privacy confirmations remain restrained; success only after committed response.

## 9. Data visualization and accessibility

Target WCAG 2.2 AA for web interfaces; this is a proposed target, not a conformance claim. Normal text contrast at least 4.5:1, large text and relevant non-text controls at least 3:1. Test actual foreground/background pairs, focus states and chart labels in both themes. Support keyboard navigation, visible focus, meaningful labels, reduced motion and readable zoom/reflow. Do not rely on color alone. Provide accessible textual summaries or data alternatives for meaningful charts.

Charts must distinguish provider observations from Seeknail-derived observations. Financial indicators may only be displayed from verified, authorized provider values; no local or chart-library fallback. Charts must disclose instrument, timeframe, units, source and relevant observation time; distinguish missing data from zero, and avoid misleading axes, cherry-picked periods or decorative forecasts. Use neutral chart annotations for events, not buy/sell markers. Show delayed/stale status where applicable. Never hide event evidence behind a paywall. Demo data must be explicitly marked simulated; do not fabricate live market screenshots or performance results.

## 10. Module and plan naming

Use PRODUCT_GLOSSARY.md v0.2.0 as the naming authority, including beginner-friendly Indonesian public labels: Market Radar, Event Details, Stock Explorer, Market Pulse, Watchlist, Screener, Event Analytics, Alert and AI Research Assistant. Prefix with Seeknail when needed for external context, not every navigation label. Avoid separate sub-brands for each module. Public beta is a release stage, not a subscription plan. Future plan names: Seeknail Free, Seeknail Pro, Seeknail Plus. Do not announce prices, entitlements or release dates before approval. Pro/Plus expand research and monitoring, never access to recommendations or essential event evidence.

## 11. Editorial and compliance rules

| Avoid | Prefer |
|---|---|
| Strong buy signal | Volume Spike detected |
| Buy at breakout | Close exceeded the previous 20-session high |
| Best stocks to buy | Technical events in neutral chronological order |
| Buy confidence | Native Measurement (Nilai Pengamatan), with units and evidence; not a score |
| Guaranteed profits | Historical observations, with limitations |
| Real-time market radar | Latest available market observations |
| AI investment advisor | AI Research Assistant (future) |
| Never miss a profitable trade | Find patterns, not predictions. |

No proprietary financial scoring or advisory provider ratings may be displayed. Future AI-assisted research is not a beta feature; it must distinguish interpretation from verified observations, disclose limitations and never substitute for missing indicators. No direct or indirect buy/sell/hold recommendations, suggested entry/exit levels, stop-loss/take-profit instructions, personalized allocation, investment suitability rankings or profit predictions. Do not use disclaimers to justify prohibited content. No fabricated testimonials, unverified user counts, fake scarcity or implied regulatory endorsement. Neutral actions include Explore market, View event details, Add to watchlist and View methodology. A user-defined threshold notification is conditional on separate activation, rights and legal approval; a system-prescribed trade level is not.

## 12. Sample copy library (draft)

### Landing page — after release gates are satisfied

Seeknail — Find patterns, not predictions.

Discover measurable market events, explore their evidence and conduct your own research. Start with supported Indonesian equities and daily technical observations.

CTA: Explore Market Radar. Secondary: View methodology.

### Pre-launch

Seeknail is in development. We are building a market intelligence platform focused on explainable technical events. Public beta availability will be announced after validation.

### Public beta banner

Public beta · Free access to available core features. Coverage and features may change as we validate the platform. Market data may be delayed or incomplete.

### Event card (simulated example)

ANTM · Volume Spike. Relative volume: 3.4× the average of the previous 20 trading sessions. Threshold: greater than 2×. View event details. Actual cards show identity, completed observation session, native measurement and applicable status; source and rule version are accessible in the linked evidence. Label provider data separately from Seeknail basic arithmetic and comparisons.

### Empty and error states

No matching events: No events matched your selected filters in the evaluated data. Insufficient data: Required market data is unavailable; this condition could not be evaluated. Delayed data: Latest available observation: [timestamp and timezone]. Correction: This event was revised following a market data correction. View updated evidence.

### Short disclaimer (draft; not a legal substitute)

Seeknail provides market information and research tools, not recommendations to buy, sell or hold securities. Data may be delayed or incomplete. Historical observations do not guarantee future outcomes.

### Indonesian examples (draft)

- CTA: Lihat detail kejadian.
- Event: Lonjakan volume terdeteksi. Volume mencapai 3,4 kali rata-rata 20 sesi sebelumnya.
- Missing data: Data belum mencukupi untuk mengevaluasi kondisi ini.
- Beta: Beta publik. Akses gratis ke fitur dasar yang tersedia.
- Disclaimer: Seeknail menyediakan informasi pasar dan alat riset, bukan rekomendasi untuk membeli, menjual, atau menahan efek. Data dapat mengalami keterlambatan atau tidak lengkap. Hasil historis tidak menjamin hasil di masa mendatang.

English remains canonical for engineering; preserve meaning and uncertainty in translations. Beginner-friendly Indonesian is the approved public-facing terminology direction; detailed UI localization strategy remains deferred. Indonesian copy requires native-language and legal review. Do not translate ticker codes or stable identifiers. Use locale-appropriate numbers, explicit currency and timezone.

## 13. Brand application and governance

Use consistent name, tagline, typography and semantic colors across landing page, app, documentation, email, social posts and future Telegram/AI surfaces. Do not advertise future features as currently available. Marketing must distinguish provider data, basic processing and future AI interpretation; never imply independently calculated financial indicators or certified analysis. The approved website-first same-origin architecture uses seeknail.net as the intended public/customer domain. Separate subdomains are not approved deployment decisions; do not imply any domain is operational.

Future asset repository should contain versioned logo masters, exports, color tokens, font license references, copy templates and usage examples. Product owner approves material brand changes; record rationale, version and affected surfaces. Coding agents must use approved glossary and semantic tokens, avoid inventing brand claims, and flag unresolved decisions. DESIGN_SYSTEM_v0.2.0.md defines component contracts and tokens; COMPLIANCE_POLICY.md will define detailed review controls.

## 14. Release and acceptance checklist

- [ ] Brand name and tagline match approved wording.
- [ ] Approved logo concept is converted into tested production assets and rights reviewed before public use.
- [ ] Color and typography pairs are tested for accessibility.
- [ ] Plus Jakarta Sans and JetBrains Mono delivery, fallback and licenses verified.
- [ ] Sharp geometry, responsive website shell and editorial hierarchy verified against DS.
- [ ] Reduced motion, immediate correction/rights removal and non-urgent motion verified.
- [ ] Synthetic previews isolated and labeled; no implied live observations.
- [ ] UI and marketing use approved glossary and neutral actions.
- [ ] No explicit or implicit transaction recommendation or prediction.
- [ ] Market coverage, freshness and feature availability claims are verified.
- [ ] Demo data is labeled and event evidence is accessible.
- [ ] Provider observations and derived observations are distinguished; no proprietary scores or advisory ratings.
- [ ] Conditional provider indicators and future AI are not marketed as available before approval.
- [ ] Indonesian copy and legal disclosures reviewed.
- [ ] Trademark, font and third-party asset rights checked.
- [ ] Provider licensing and Indonesian capital-market legal review completed before public beta.
- [ ] Product owner approves public-facing brand materials.

## 15. Decision status and approval

Confirmed by owner: name, domain, exact English tagline, non-advisory positioning, free public beta subject to gates, future Pro/Plus, retained palette, Plus Jakarta Sans, JetBrains Mono, kinetic editorial identity, sharp geometry, expressive motion, website-first shell and artifacts 034–037 v0.2.0. The four-artifact UI/UX revision program is closed by owner approval of 037. This does not close implementation verification.

Pending: approval of this consolidated brand document; production logo asset package, trademark and font/asset rights, actual accessibility and performance, detailed localization, pricing and limits, final legal copy and deployment details. No public launch or implementation authorization. Prior draft metadata remains historical.

## 16. Revision record and reconciliation

Version 0.4.0 incorporates the owner-approved logo concept into the v0.3.0 brand reconciliation. All three earlier versions are preserved. This consolidated document awaits approval; no new product capability, event rule, provider request, entitlement or legal determination. The three B0 events and six conditional B1 events remain governed by approved scope; AI research remains future only.

| Reference | Disposition |
|---|---|
| IA-RC01 / DS-RC01 / PS-RC06 | Brand typography, geometry and motion conflict reconciled in this draft; close document-content conflict upon owner approval, not verification obligations. |
| IA-RC02 / DS-RC02 / PS-RC07 | Four UI/UX revisions approved in conversation; document revision program closed. |
| IA-RC03–04 / DS-RC03–04 / PS-RC01–04 | Canonical instrument route, mutation preconditions and missing account/admin action mappings remain open. |
| IA-RC05 / DS-RC05 / PS-RC05 | Targeted PRD/FR-016/017/026/027, feature matrix, journeys and registration/activation metrics remain open. |
| IA-RC06 / DS-RC06 / PS-RC08 | Guest access/feedback, watchlist capacity and privacy policies remain open. |
| IA-RC07 / DS-RC07 / PS-RC09 | Final dependency audit, runtime compatibility, rights and legal gates remain open. |
| DS-RC08 / PS-RC10 | Actual typography, motion, contrast, responsive accessibility and performance verification remain open. |

Historical references in approved 034–037 and other documents are not silently rewritten. On approval use this revision for brand direction and DS v0.2.0 for detailed tokens; record version-reference reconciliation in the final M00 dependency audit. These cross-references describe reconciliation evidence, not a circular implementation dependency.

ADR-001 remains controlling: verified authorized provider values, permitted basic processing only, no independent financial indicator formulas or hidden fallback, no scores or recommendations, neutral chronology and free essential evidence for authorized researchers. Rights restrictions override presentation. M00 documentation and M01 provider/legal feasibility must both be accepted, followed by explicit owner implementation authorization; external release separately gated. No live requests, implementation, licensing verification, accessibility testing or legal review performed.

Next: artifact 038 COMPLIANCE_POLICY.md only after owner approval of this consolidated revision. The logo concept itself is already approved; no further concept selection is required.
