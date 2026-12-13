---
project: Seeknail
document: LEGAL_REVIEW_CHECKLIST
artifact: '039'
version: 0.1.0
status: draft
last_updated: 2026-12-13
dependencies:
  COMPLIANCE_POLICY: 0.1.0
  ADR-001: 1.0.0
  PRODUCT_ROADMAP: 0.2.0
  DATA_PROVIDER: 0.2.0
  BUSINESS_MODEL: 0.2.0
  SECURITY: 0.1.0
---
# Seeknail — Legal Review Checklist

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and authority

Counsel-facing due diligence for Indonesian market intelligence software. Artifact 038 is approved in conversation; this document is a draft, not a legal opinion, licence, regulatory clearance or authorization to implement. All review items start OPEN. Source inspection is not an applicability determination. Qualified Indonesian counsel must verify current consolidated law, amendments, implementing instruments, regulator practice and release-date applicability. Record contrary interpretations and residual risks. No owner waiver of legal or contractual obligations.

## 2. Product facts to present to counsel

- B0: supported IDX equities, completed daily observations, Radar, Event Details, Explorer, basic subset Pulse, Watchlists, Accounts & Feedback, Data Operations, Public Info and Admin. Verified-account research baseline; guest research unresolved. Free beta, including invited users, is external distribution.
- EVT-001 compares current completed volume strictly above twice the prior 20 eligible sessions' arithmetic mean; EVT-002 compares current close strictly above prior 20 highs' maximum; EVT-003 compares current close strictly below prior 20 lows' minimum. Compatible 21-session evidence, exact operands, neutral chronological discovery, corrections and coverage. No claim of predictive power.
- ADR-001 permits basic processing and condition matching; independent financial indicator formulas, proprietary scores and predictions are excluded by internal policy, not asserted to be illegal in themselves. Verified provider indicators only in separately accepted B1. Missing data stays unavailable.
- No buy/sell/hold, target prices, entry/exit, allocation, suitability, execution, custody or customer funds. Watchlists are user-selected research collections. Essential evidence remains free for authorized researchers.
- Equticks intended, not accepted; supplied test evidence is limited and rights unknown. No live requests performed here. No AI, billing, market email alerts or historical studies in B0. Future Pro/Plus subscriptions, factual notifications and AI require separate review; no approved prices.
- Website-first Indonesian UI, synthetic labeled public preview, separate admin MFA and restricted operations. Brand v0.4.0 and logo concept approved; production assets and trademark review open.

## 3. Source register (inspected excerpts, 2026-12-13)

These official-source excerpts were retrieved in this drafting session. VERIFIED-EXCERPT means only the stated passage was inspected; it does not certify completeness, current legal force or application to Seeknail. Guidance is not legislation.

| ID | Source and type | Supported observation | Remaining verification |
|---|---|---|---|
| LS-01 | [OJK Pengelolaan Investasi](https://ojk.go.id/id/kanal/pasar-modal/Pages/Pengelolaan-Investasi.aspx), regulator explanation | Investment adviser description concerns advice on securities purchases or sales for remuneration, including written/media advice | Current statutory definition, exceptions and classification |
| LS-02 | [OJK Buku Saku Pasar Modal 2023, section 1.4.4](https://ojk.go.id/id/berita-dan-kegiatan/publikasi/Documents/Pages/Buku-Saku-Pasar-Modal/BUKU%20SAKU%20PSR%20MODAL%20OJK%202023.pdf#page=34), guidance | Describes OJK licensing for individual and corporate investment advisers | Current licensing rules and whether applicable |
| LS-03 | [UU 27/2022, Pasal 1](https://peraturan.bpk.go.id/Download/224884/UU_Nomor_27_Tahun_2022.pdf#page=2), statutory excerpt | Defines personal data and controller | Complete duties and implementing rules |
| LS-04 | [UU 27/2022, Pasal 20–21 excerpt](https://peraturan.bpk.go.id/Home/Download/224884/UU%20Nomor%2027%20Tahun%202022.pdf#page=11), statutory excerpt | Multiple lawful bases; consent-related information duties | Purpose-specific basis, notices and current rules |
| LS-05 | [Komdigi PSE criteria](https://pse.komdigi.go.id/panduan/kriteria-pendaftaran-pse-lingkup-privat), official guidance | Criteria include electronic information services and certain personal-data processing | Seeknail classification and registration timing |
| LS-06 | [Komdigi PSE FAQ](https://pse.komdigi.go.id/pertanyaan-umum), official guidance | Identifies PP 71/2019, Permenkominfo 5/2020 and amendment 10/2021; lists registration information | Current procedure and obligations |
| LS-07 | [Permenkominfo 5/2020, Pasal 2](https://jdih.komdigi.go.id/produk_hukum/view/id/759/t/peraturan%2Bmenteri%2Bkomunikasi%2Bdan%2Binformatika%2Bnomor%2B5%2Btahun%2B2020?search=y2+meta+app), regulatory excerpt | Registration criteria and pre-use timing in original text | Consolidated amended text and applicability |
| LS-08 | [SE Kominfo 9/2023](https://jdih.komdigi.go.id/produk_hukum/view/id/883/t/surat%2Bedaran%2Bmenteri%2Bkomunikasi%2Bdan%2Binfomatika%2Bnomor%2B9%2Btahun%2B2023), circular | AI ethics guidance for relevant businesses and electronic system operators | Legal effect, subsequent instruments and sectoral rules |

### Unverified research queue

UU 8/1995 as amended by UU 4/2023 (P2SK), current OJK investment adviser licensing/conduct and market abuse rules, possible other regulated financial technology activities, current OSS risk-based licensing and KBLI (including applicability of PP 28/2025), UU ITE as amended, PP 71/2019 and consolidated PSE rules, consumer protection and electronic commerce, tax, copyright and trademark law, PDP implementing rules, breach notification and cross-border provisions, current AI instruments and IDX/upstream data agreements. These are research leads, not verified current conclusions. Counsel must supply official links, exact articles, effective dates and applicability reasoning. No provider agreement or regulator correspondence was supplied.

## 4. Review checklist

Every row is OPEN; evidence must be attached to a versioned decision record. M01 = resolve legal path and blockers before production implementation; EXT = complete applicable obligations before any external user access; FUT = separate activation gate. If an EXT item affects feasibility, resolve its legal path at M01 as well.

| ID | CP area | Question for counsel / reviewer | Required evidence | Gate |
|---|---|---|---|---|
| LRC-01 | LR-01 | Does factual Radar, including threshold selection and event naming, constitute investment advice or another regulated activity? | Written classification against actual UI, rules and current statutory provisions | M01 |
| LRC-02 | LR-01 | Does free invited/public beta alter classification, including indirect remuneration? | Separate free-model opinion; no exemption assumption | M01 |
| LRC-03 | LR-01 | Does future paid access to research tools alter classification? | Separate paid-model analysis and required permissions | M01 |
| LRC-04 | LR-01 | Do watchlists, filtering or factual alerts become personalized advice? | Review actual examples and permitted boundaries | M01 |
| LRC-05 | LR-01 | Do provider analytics or automated delivery change obligations? | Review provider outputs and ADR-001 boundary | M01 |
| LRC-06 | LR-01 | Are other OJK licences, registrations or consultations needed? | Applicable categories, official requirements and regulator contact plan | M01 |
| LRC-07 | LR-01 | If licensing is required, what lawful redesign or licensing route is available? | Written options, prerequisites and owner scope decision | M01 |
| LRC-08 | LR-02 | Could event labels, ranking or charts mislead or encourage transactions? | Review Indonesian copy, neutral ordering and synthetic screenshots | M01 |
| LRC-09 | LR-02 | What market conduct and manipulation restrictions apply? | Current provisions and prohibited conduct examples | M01 |
| LRC-10 | LR-02 | How must conflicts, sponsorship and holdings be disclosed? | Conflict policy and disclosure triggers | M01 |
| LRC-11 | LR-02 | What correction, complaint and incident duties apply? | Reviewed correction workflow and reporting obligations | M01 |
| LRC-12 | LR-04 | Which legal entity, domicile and contracting party should operate Seeknail? | Entity options and registration plan | M01 |
| LRC-13 | LR-04 | Which KBLI, NIB and risk-based business permissions apply? | Current OSS classification and official requirements | M01 |
| LRC-14 | LR-04 | Does private PSE registration apply to free and invited beta? | Written applicability and registration timing | M01 |
| LRC-15 | LR-04 | What hosting, system access and electronic-system duties apply? | Hosting map and applicable obligations | M01 |
| LRC-16 | LR-04 | What consumer and electronic contracting rules apply? | Reviewed terms, assent and complaint process | M01 |
| LRC-17 | LR-04 | What tax and accounting duties apply before and after monetization? | Qualified tax review and filing plan | M01 |
| LRC-18 | LR-03 | Who is controller and processor for each data flow? | Data inventory and role map | EXT |
| LRC-19 | LR-03 | What lawful basis applies to each account, telemetry and support purpose? | Purpose/basis register; consent where applicable | EXT |
| LRC-20 | LR-03 | What notices and user rights workflows are required? | Reviewed privacy notice and request procedures | EXT |
| LRC-21 | LR-03 | What retention, deletion and backup exceptions are lawful? | Retention schedule and restore/deletion reconciliation | EXT |
| LRC-22 | LR-03 | What processor agreements and international transfer safeguards apply? | Vendor contracts, countries and transfer assessment | EXT |
| LRC-23 | LR-03 | What incident deadlines, recipients and content are required? | Verified statutory and contractual notification matrix | EXT |
| LRC-24 | LR-03 | Is a privacy officer, impact assessment or special child-data policy required? | Applicability assessment and age/access decision | EXT |
| LRC-25 | LR-03 | Are security, admin reveal and audit practices proportionate? | Security review and minimized audit evidence | EXT |
| LRC-26 | LR-05 | Who owns or licenses each Equticks dataset and upstream IDX data? | Written chain of authority and contract | M01 |
| LRC-27 | LR-05 | Are feasibility collection, storage, cache and backups allowed? | Purpose, retention, environment and quota terms | M01 |
| LRC-28 | LR-05 | Are derived events and exact evidence permitted? | Written derived-data and display rights | M01 |
| LRC-29 | LR-05 | Are invited beta and public free display separately permitted? | Audience, territory, attribution and redistribution terms | M01 |
| LRC-30 | LR-05 | Are paid services, exports, alerts and AI transfers permitted? | Separate written rights per purpose; future hold | M01 |
| LRC-31 | LR-05 | What happens at expiry, revocation or termination? | Deletion/return, backup and audit retention terms | M01 |
| LRC-32 | LR-05 | Are logo, trademark, domain, fonts and dependencies cleared? | Trademark search and licence inventory; production asset review | M01 |
| LRC-33 | LR-06 | Do future factual notifications trigger additional obligations? | Channel consent, rights and legal review | FUT |
| LRC-34 | LR-06 | Does AI explanation create regulated advice risk? | Reviewed prompts, outputs and refusal boundaries | FUT |
| LRC-35 | LR-06 | May data be sent to model providers and retained or trained on? | Explicit rights, processor terms and transfer assessment | FUT |
| LRC-36 | LR-06 | What AI transparency, oversight and incident obligations apply? | Current law and ethics guidance review | FUT |
| LRC-37 | LR-06 | Are future paid tiers and AI marketing compliant? | Reviewed claims, billing terms and consumer remedies | FUT |
| LRC-38 | LR-06 | How are changes in models, markets or personalization re-reviewed? | Versioned change approval and regression evidence | FUT |

## 5. Counsel evidence package

Provide approved scope, ADR-001, COMPLIANCE_POLICY, event catalog and exact synthetic evidence, IA/DS/PS/WF, brand copy, business model and beta strategy, data provider specification and supplied API test report, data flow diagram, SECURITY, account/guest access baseline, admin permissions, incident/correction workflows, proposed terms/privacy/disclaimer, provider contract and planned hosting/vendor list. Identify missing documents explicitly; never send credentials, raw user data or unauthorized provider samples. Use synthetic examples by default. Ask counsel to review both intended and actual behavior before external release. Do not represent a draft screenshot as implemented software.

## 6. Review record template

For each LRC item record: item ID; product version and feature; jurisdiction and audience; reviewer name, qualifications and date; official source URL, article, effective date and amendment status; factual assumptions; applicability reasoning; obligations and exceptions; required evidence; responsible owner; deadline relative to gate; disposition; residual risk; next review trigger. Attach counsel's written conclusion and any regulator response separately. Record whether response is informal guidance or binding authorization. Do not infer clearance from silence.

Disposition: OPEN (unreviewed), HOLD (missing evidence or blocker), REWORK (redesign required), SATISFIED (documented obligation met), NOT_APPLICABLE (reasoned counsel conclusion). A future item can remain disabled, not silently marked satisfied. A conditional opinion must record conditions and verify them before use. Keep evidence access restricted and versioned; retain only lawfully authorized records.

## 7. Release decision matrix

| Stage | Required decision | Status |
|---|---|---|
| Bounded feasibility | Separate owner authorization, permitted test data, budget and stop conditions; no external distribution | Not authorized here |
| M00 | Documentation approvals, targeted reconciliation and dependency audit | In progress |
| M01 | B0 provider feasibility, written intended-use rights, counsel-reviewed legal path and resolved blocking findings, owner acceptance | Open |
| Production implementation | M00 and M01 accepted plus explicit owner authorization | Blocked |
| Invited alpha/beta and public beta | Actual behavior reviewed, applicable registrations/licences completed, external data rights, privacy/security/recovery/acceptance/capacity and reviewed disclosures, owner release decision | Blocked |
| Stable Free | Continuing rights and legal compliance, accepted operational evidence | Future |
| Pro/Plus | Separate paid rights, regulatory classification, tax/billing/consumer review, approved pricing and scope | Future |
| AI/notifications | Separate rights, privacy, legal, technical, safety and budget review plus owner activation | Disabled |

No disclaimer, free access, API subscription or owner approval substitutes for legal or contractual obligations. If mandatory B0 cannot be lawfully delivered, hold and request explicit scope change; do not silently remove or substitute functionality.

## 8. Reconciliation and follow-up

Preserve CP-RC01–07 and all IA/DS/PS/WF obligations: PRD/FR-016/017 verification, welcome, account/privacy and homepage entry; PRD/FR-026/027 admin/config/incident permissions and audit; API action mapping and 409/412/428; canonical instrument route and navbar-only global search; guest research/feedback, watchlist capacity and retention; feature matrix, journeys and metrics; brand production assets and final dependency audit; runtime, security and recovery verification. Preserve ADR audit A01–A04. No prior document modified. Artifact 040 expands licensing; 041 AI guardrails; 042 disclaimer. None grants rights or legal clearance.

## 9. Acceptance fixtures (proposed, unexecuted)

| ID | Scenario | Expected disposition |
|---|---|---|
| LR-T01 | OJK guidance cited without statutory applicability review | OPEN, not clearance |
| LR-T02 | Free beta assumed exempt | HOLD |
| LR-T03 | Paid tier changes remuneration | Separate review |
| LR-T04 | Provider supplies advisory rating | Reject under ADR-001 |
| LR-T05 | Missing indicator | Unavailable, no fallback |
| LR-T06 | PSE applicability unresolved | HOLD external release |
| LR-T07 | Required registration not completed | HOLD affected release |
| LR-T08 | Privacy basis missing | HOLD affected processing |
| LR-T09 | Incident deadline uncertain | Escalate promptly; verify applicable duties |
| LR-T10 | Provider permits internal tests only | Block external distribution |
| LR-T11 | Derived-data rights unknown | HOLD affected processing |
| LR-T12 | AI transfer rights absent | Block transfer |
| LR-T13 | Counsel opinion conditional | Verify conditions before release |
| LR-T14 | M00 accepted but M01 open | Block production implementation |
| LR-T15 | Both milestones accepted but no owner authorization | Block implementation |
| LR-T16 | Mandatory B0 legal blocker | Owner-approved lawful redesign or hold |
| LR-T17 | Rights revoked after release | Contain, invalidate and review restoration |
| LR-T18 | New regulation or material feature change | Reopen affected review |

## 10. Current status and limitations

All 38 checklist items remain OPEN; 18 fixtures unexecuted. Eight official-source excerpts inspected, not a comprehensive legal search. No counsel retained, no regulator contacted, no provider rights verified, no registration submitted, no live API requests or implementation. Architecture v0.2.0 was absent from the current directory inventory; this checklist relies on inspected compliance, ADR, roadmap, provider, business and security sources rather than substituting the older architecture. Recover the approved architecture for final dependency audit. Proposed checklist IDs, evidence template and gate assignments require owner approval. No legal clearance is claimed.
