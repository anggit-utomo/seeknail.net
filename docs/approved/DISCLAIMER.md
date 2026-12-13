---
project: Seeknail
document: DISCLAIMER
artifact: '042'
version: 0.1.0
status: draft
last_updated: 2026-12-13
dependencies:
  ADR-001: 1.0.0
  COMPLIANCE_POLICY: 0.1.0
  LEGAL_REVIEW_CHECKLIST: 0.1.0
  DATA_LICENSING: 0.1.0
  AI_GUARDRAILS: 0.1.0
  BRAND_GUIDELINES: 0.4.0
  PAGE_SPECIFICATIONS: 0.2.0
  INFORMATION_ARCHITECTURE: 0.2.0
  EVENT_CATALOG: 0.2.0
  SYSTEM_ARCHITECTURE: 0.2.0
  PRODUCT_ROADMAP: 0.2.0
---
# Seeknail — Disclaimer

**Find patterns, not predictions.** | seeknail.net

## 1. Authority and publication boundary

Artifact 042 is the final Stage G documentation draft. English engineering requirements and Indonesian public copy are separated below. All public copy is proposed, not approved legal text or a statement that the service is operating. Owner approval closes document review only. Qualified Indonesian counsel must review the actual product, remuneration, audience, marketing and applicable regulatory classification, including Penasihat Investasi, before external release. Neither a disclaimer nor user acknowledgement establishes exemption, licensing, consent to unrelated processing, or waiver of statutory rights. Do not publish draft copy or placeholders as final legal content. No new feature, data entitlement, rule or endpoint is authorized.

## 2. Public page — Penafian (draft Indonesian copy)

Route: `/disclaimer` (IA-P08 / PS-P08). The following text is intended for the reviewed B0 service, not a claim of current availability.

### Tentang Seeknail

Seeknail menyediakan informasi pasar dan alat bantu riset untuk membantu Anda memahami pengamatan pasar saham. Seeknail menampilkan data historis dan kejadian teknikal berdasarkan kondisi yang dapat dijelaskan melalui bukti pengamatan.

Seeknail tidak memberikan rekomendasi untuk membeli, menjual, atau menahan efek (misalnya saham). Informasi yang ditampilkan bukan nasihat investasi pribadi, target harga, prediksi keuntungan, atau petunjuk kapan Anda harus bertransaksi. Seeknail tidak menjalankan transaksi untuk Anda.

### Risiko investasi

Harga saham dapat naik maupun turun. Investasi dapat menyebabkan kerugian, termasuk kehilangan sebagian atau seluruh modal. Pengamatan dan hasil historis tidak menjamin hasil di masa mendatang. Kejadian teknikal yang muncul tidak berarti harga akan bergerak ke arah tertentu.

Gunakan informasi Seeknail sebagai salah satu bahan riset, bukan satu-satunya dasar keputusan investasi. Periksa informasi dari sumber lain yang relevan dan, bila diperlukan, konsultasikan keputusan Anda dengan penasihat investasi yang memiliki izin yang sesuai.

### Sumber dan keterbatasan data

Data pasar berasal dari sumber yang digunakan Seeknail sesuai izin penggunaan yang berlaku. Nama sumber dan informasi waktu pengamatan ditampilkan sesuai jenis data dan ketentuan lisensinya.

Data dapat terlambat, tidak lengkap, mengalami kesalahan, atau berubah setelah diperbarui oleh sumbernya. Waktu pengamatan data dapat berbeda dari waktu data diterima atau ditampilkan. Informasi yang tersedia tidak selalu mencakup seluruh saham atau seluruh sesi perdagangan. Jangan menganggap data yang belum tersedia sebagai nilai nol atau harga yang tidak berubah.

Jika data tidak mencukupi, Seeknail dapat tidak menampilkan nilai atau tidak dapat mengevaluasi suatu kondisi. Tidak adanya kejadian teknikal bukan berarti tidak ada risiko atau perubahan di pasar.

### Cara membaca kejadian teknikal

Kejadian teknikal adalah kondisi yang terdeteksi dari data berdasarkan aturan tertentu. Sebagai contoh, lonjakan volume menunjukkan bahwa volume perdagangan pada suatu sesi melebihi batas perbandingan yang ditentukan. Kondisi ini tidak membuktikan adanya akumulasi, minat investor tertentu, atau kenaikan harga berikutnya.

Anda dapat melihat metode, periode pembanding, nilai pengamatan, dan bukti yang mendasari kejadian teknikal yang tersedia. Seeknail menggunakan data dari penyedia dan pengolahan dasar untuk menjelaskan kondisi tersebut. Jika indikator dari penyedia belum tersedia, Seeknail tidak membuat nilai indikator pengganti.

### Perubahan dan koreksi

Data dan kejadian teknikal dapat diperbarui apabila sumber data memberikan koreksi atau ditemukan masalah pada data. Kejadian yang sebelumnya ditampilkan dapat dikoreksi, ditarik kembali, atau tidak tersedia untuk sementara. Informasi yang tidak lagi dapat ditampilkan sesuai izin penggunaan juga dapat dibatasi.

Perhatikan status terbaru dan waktu pengamatan sebelum menggunakan informasi. Jika Anda menemukan kemungkinan kesalahan, gunakan sarana umpan balik yang tersedia.

### Ketersediaan layanan

Fitur dan cakupan data bergantung pada tahap pengembangan, ketersediaan sumber data, serta izin penggunaan yang berlaku. Selama beta, fitur yang tersedia dapat berubah atau mengalami gangguan. Seeknail tidak menjanjikan ketersediaan tanpa gangguan atau data waktu nyata.

### Informasi lebih lanjut

Lihat Metodologi, Glosarium, Status Layanan, Ketentuan Penggunaan, dan Kebijakan Privasi untuk memahami cara kerja dan batasan layanan. Penafian ini tidak mengurangi hak pengguna yang berlaku berdasarkan hukum.

## 3. Short copy library

Use stable copy IDs; replace only approved dynamic fields with authorized values. Do not show literal placeholders in production. These are proposed Indonesian strings; the full page remains accessible without registration.

| ID | Context | Draft copy |
|---|---|---|
| DC-01 | Footer / general | Seeknail menyediakan informasi pasar dan alat riset, bukan rekomendasi beli, jual, atau tahan. Data dapat terlambat atau tidak lengkap. |
| DC-02 | Historical observations | Pengamatan historis tidak menjamin hasil di masa mendatang. |
| DC-03 | Radar | Kejadian teknikal menunjukkan kondisi yang telah teramati, bukan sinyal untuk bertransaksi. |
| DC-04 | Coverage | [evaluated] dari [expected] evaluasi selesai dengan hasil yang dapat ditentukan. Cakupan ini bukan cakupan seluruh pasar. |
| DC-05 | Partial empty | Tidak ada kejadian yang cocok pada data yang telah dievaluasi. Sebagian evaluasi belum dapat diselesaikan. |
| DC-06 | Complete empty | Tidak ada kejadian yang cocok dalam cakupan dan filter yang dipilih. |
| DC-07 | Insufficient | Data belum mencukupi untuk mengevaluasi kondisi ini. |
| DC-08 | Delayed | Data mengalami keterlambatan. Pengamatan terakhir: [observation time]. |
| DC-09 | Unknown time | Waktu pengamatan tidak tersedia. |
| DC-10 | Stale | Data terakhir yang tersedia sudah melewati batas kesegaran yang ditetapkan. |
| DC-11 | Corrected | Kejadian ini telah dikoreksi. Lihat bukti pengamatan terbaru. |
| DC-12 | Retracted | Kejadian ini ditarik kembali karena bukti yang telah diperbarui tidak lagi memenuhi kondisi. |
| DC-13 | Suspended | Kejadian ini sementara tidak tersedia untuk ditinjau. |
| DC-14 | Withheld / generic | Informasi tidak tersedia. |
| DC-15 | Synthetic preview | Contoh ilustrasi dengan data sintetis, bukan pengamatan pasar aktual. |
| DC-16 | Pulse | Ringkasan hanya mencakup instrumen yang didukung dengan data yang memenuhi syarat. |
| DC-17 | Missing indicator | Data indikator dari penyedia belum tersedia atau belum dapat diverifikasi. |
| DC-18 | Beta | Layanan beta. Fitur yang tersedia dapat berubah dan mengalami gangguan. |
| DC-19 | Watchlist | Daftar pantauan adalah daftar instrumen pilihan Anda, bukan rekomendasi Seeknail. |
| DC-20 | Pending | Evaluasi kondisi ini belum selesai. |
| DC-21 | Failed | Evaluasi belum berhasil diselesaikan. |
| DC-22 | Chart gaps | Sebagian data sesi tidak tersedia. Celah pada grafik bukan berarti harga tidak berubah. |

DC-04 denominator is the frozen eligible evaluation manifest; numerator is committed matched plus not_matched, not job completion. Pending, failed and unavailable remain in denominator; disabled/deferred excluded. If denominator unknown or zero, no invented percentage. Quote coverage is a separate measure, never reuse Radar counts. DC-06 only when relevant evaluation is complete; DC-12 only valid nonmatch after correction and authorized history. DC-13 must not expose invalid evidence; DC-14 must not reveal restricted existence, identifiers or counts. Unknown time must not be replaced with receipt time. Delayed/stale notices require validated status; do not assert an exact delay without evidence. All state messages are independent of generic disclaimer.

## 4. Technical event explanations

| Rule | Beginner-facing Indonesian copy |
|---|---|
| EVT-001 Lonjakan Volume | Volume perdagangan pada sesi ini lebih dari dua kali rata-rata volume 20 sesi perdagangan sebelumnya. Ini menunjukkan perbedaan volume, bukan arah harga berikutnya. |
| EVT-002 Penembusan Tertinggi 20 Sesi | Harga penutupan sesi ini lebih tinggi daripada harga tertinggi selama 20 sesi perdagangan sebelumnya. Ini bukan prediksi bahwa harga akan terus naik. |
| EVT-003 Penembusan Terendah 20 Sesi | Harga penutupan sesi ini lebih rendah daripada harga terendah selama 20 sesi perdagangan sebelumnya. Ini bukan prediksi bahwa harga akan terus turun. |

Render only for current authorized matched evidence. Require 21 compatible completed eligible daily bars, current excluded from prior 20, no skipped expected gaps or synthetic filling. EVT-001 exact 20V > 2S, positive S; equality not matched; zero mean unavailable. EVT-002/003 strict comparison against prior extrema, all ties preserved. Not an intraday crossing or all-time record. NUM-BASIC-v1 governs exact operands; rounded display must not contradict condition. Essential evidence remains free to authorized researchers. Show rule version, session, verified unit, adjustment basis, source, revision, exact operands and full evidence window. B1 provider crossings require separate activation, verified comparable adjacent observations and rights; no local indicator fallback. No independent financial indicator calculation, proprietary scoring or predictions under ADR-001. This is internal policy, not a statement that ordinary indicator calculation is legally prohibited.

## 5. Provider attribution and provenance

Equticks is the intended provider, not a verified licensing chain. All DL-01–26 remain UNKNOWN/HOLD. Never assume IDX affiliation, endorsement, redistribution permission or real-time entitlement. Obtain written approved wording, source name, upstream attribution, trademark/logo permission, links, placement, delay requirements, audience, territory and channels. Candidate display fields (not final public text): `Sumber data: [approved source]`; `Waktu pengamatan: [verified time and zone]`; `Pengolahan: Seeknail — [rule/version]` for derived facts only. Keep observation, receipt, detection and publication timestamps distinct. Use WIB where appropriate; do not invent timestamps or units. If attribution is mandatory and cannot be rendered, withhold affected data; do not hide attribution in a footer alone. No unauthorized provider samples in public marketing. Synthetic previews must remain distinct from actual data and carry DC-15. Provider changes require new rights and copy review. No final attribution string or delay interval selected.

## 6. Contextual placement

| Surface | Required placement |
|---|---|
| Homepage | DC-15 adjacent to synthetic preview; actual access/beta status; DC-01 footer and Penafian link |
| All public/customer pages | Normal-flow footer with Penafian, terms and privacy links; no sticky disclaimer overlay |
| Radar | DC-03 near heading; coverage/freshness before filters; correct empty/error states beside results |
| Event detail/revisions | Status before measurement; rule explanation near measurement; source and evidence adjacent; DC-02 near interpretation |
| Explorer | Authorized directory scope, missing data where relevant; navbar-only global search unchanged |
| Instrument detail | Source/time near quote; chart basis, gaps and limitations near chart; expanded workspace retains notices and evidence access |
| Pulse | DC-16 and quote coverage before counts; separate Radar coverage; missing not unchanged |
| Watchlists | DC-19 near directory/detail; quote/event limitations beside affected items |
| Methodology/glossary | Rule versions, plain-language definitions and limits; link Penafian |
| Registration | Reviewed legal links near form; any required acknowledgement separate from privacy lawful basis; no invented consent requirement |
| Status/feedback | Accurate operational scope and safe feedback route; no claim of resolution before verified completion |
| Future notifications | Conditional factual condition, session, source/required attribution, limitations and authorized detail link; no trade urgency |
| Future AI | Section 7 only after separate activation |

Apply approved website-first shell, Plus Jakarta Sans and JetBrains Mono for technical values, semantic light/dark tokens and sharp editorial geometry. Critical notices readable at 320px reflow, keyboard and screen-reader accessible, not color-only, not tiny caption-only, not hidden by animation or collapsed evidence. Only main navbar sticky. No new customer sidebar, modal acceptance gate or persistent bottom bar. No forced interruption for ordinary research. Critical correction/rights notices override decorative transitions immediately. WCAG 2.2 AA target remains unverified.

## 7. Future AI disclaimer — disabled throughout beta

Draft only, not rendered in beta navigation, public feature promises or active AI interface:

> Asisten Riset AI membantu menjelaskan informasi dan bukti pengamatan yang tersedia. Jawaban dihasilkan dengan bantuan AI dan dapat mengandung kesalahan atau penjelasan yang kurang lengkap. Periksa kembali sumber, waktu pengamatan, dan bukti yang dirujuk. Asisten ini tidak memberikan rekomendasi beli, jual, atau tahan, prediksi harga, maupun nasihat investasi pribadi. Jika data yang diperlukan tidak tersedia, asisten tidak membuat nilai pengganti.

Contextual refusal: “Seeknail tidak memberikan rekomendasi transaksi. Anda dapat meninjau pengamatan dan bukti teknikal yang tersedia untuk riset mandiri.” Missing grounding: “Data terverifikasi yang diperlukan belum tersedia. Penjelasan ini tidak dapat diberikan.” Invalid output: “Penjelasan AI belum dapat ditampilkan. Silakan lihat bukti pengamatan yang tersedia.”

AI-G01–12 remain mandatory: authorized read-only grounding, minimized transfers, no unauthorized training/retention, deterministic numerical facts, validated output before display, current authority recheck, budget reservation, kill switch and evaluation. AI disclaimer never permits prohibited output. Model/vendor, transfer terms, privacy disclosures and retention must be reviewed before activation. No model selected. Core evidence independent of AI. Development AI is separate under SECURITY and architecture controls.

## 8. Content governance and release

Proposed legal content record: document key, locale, immutable version, reviewed text hash, effective date, approval evidence, owner/counsel reviewer, applicable scope, attribution grant references, publication status, superseded version and review trigger. This is a logical contract, not a schema or endpoint addition. Existing `/disclaimer` and `GET /public/legal/{document}` serve reviewed published content only. No draft or unresolved placeholder fallback. Public legal content must not leak protected data. Admin content changes require existing scoped authorization, audit and version preconditions; legal approval cannot be bypassed by admin publication. Missing approved content blocks external release. Revalidate on material product, provider, audience, law, AI, monetization, incident or contract change. Keep history subject to lawful retention and rights. Determine notice and acknowledgement requirements with counsel; no blanket liability waiver or fabricated effective date. Do not imply OJK approval, certification, guaranteed accuracy or provider endorsement. Terms and privacy are separate reviewed documents; their drafting/publication remains outstanding, not supplied by this disclaimer.

## 9. Legal review and gates

Counsel must verify current Indonesian capital-market classification, market conduct, consumer protection, PSE/business obligations, PDP obligations and enforceability of copy. Review actual screenshots and behavior, not only text. Provider and upstream rights must be independently established. Native Indonesian review must preserve strict comparisons and uncertainty. M00 documentation and reconciliation in progress; M01 provider/legal feasibility open. Both plus explicit owner authorization precede production implementation. Bounded feasibility only with separate authorization and permitted data. External alpha, limited beta and public beta require independent rights/legal/security/recovery/capacity and acceptance gates. Paid tiers and AI require separate future approval. No disclaimer approval substitutes for any gate.

## 10. Acceptance fixtures (proposed; unexecuted)

| ID | Scenario | Expected |
|---|---|---|
| DISC-T01 | Public Penafian route | Reviewed Indonesian version accessible without login |
| DISC-T02 | Missing reviewed copy | External release blocked |
| DISC-T03 | Draft or placeholder | Not publicly rendered |
| DISC-T04 | Footer links | Accessible normal-flow legal links |
| DISC-T05 | Synthetic homepage | Adjacent explicit synthetic label |
| DISC-T06 | Radar scope | Coverage before filters, frozen denominator |
| DISC-T07 | Partial empty | DC-05, not complete empty |
| DISC-T08 | Complete empty | DC-06 only for complete scope |
| DISC-T09 | Unknown observation time | DC-09, no substituted timestamp |
| DISC-T10 | Delayed/stale | Correct distinct validated notice |
| DISC-T11 | Missing quote | Not zero or unchanged |
| DISC-T12 | Pending/failed | Distinct notices |
| DISC-T13 | Volume equality or zero mean | No matched explanation; zero mean unavailable |
| DISC-T14 | High/low equality or intraday-only crossing | No matched explanation |
| DISC-T15 | Exact evidence | 21 sessions, all ties, units and rule version |
| DISC-T16 | Missing indicator | DC-17; no fallback calculation |
| DISC-T17 | Corrected event | Current revision and notice before measurement |
| DISC-T18 | Retracted event | Valid nonmatch, authorized history only |
| DISC-T19 | Suspended event | Invalid evidence removed |
| DISC-T20 | Withheld or unauthorized | Generic response without existence leakage |
| DISC-T21 | Mandatory attribution missing | Affected publication held |
| DISC-T22 | Expanded chart | Source, limitations and gap notices retained |
| DISC-T23 | Pulse coverage | Separate quote and Radar denominators |
| DISC-T24 | Watchlist | No recommendation implication |
| DISC-T25 | Mobile/reduced motion | Critical notice readable immediately |
| DISC-T26 | Marketing promises returns | Reject regardless of disclaimer |
| DISC-T27 | AI route during beta | Disabled, no inference or transfer |
| DISC-T28 | Future AI fabricated fact | Reject output, safe fallback |
| DISC-T29 | Rights revoked mid-read | Current authority blocks affected response |
| DISC-T30 | Admin attempts unreviewed publication | Deny and audit |
| DISC-T31 | User acknowledges disclaimer | No inferred regulatory clearance or unrelated consent |
| DISC-T32 | Owner approves document | M00/M01 and external release gates remain intact |

## 11. Reconciliation and approval

Carry forward CP-RC01–07: PRD/FR-016/017 verification, welcome, account privacy and homepage entry plus feature matrix/journeys/metrics; PRD/FR-026/027 admin/config/incident permissions and API mappings including 409/412/428; canonical instrument route and navbar-only search; guest research/feedback, capacity, privacy and retention; brand v0.4.0 production assets, trademark/font rights and accessibility; Stage G evidence including legal/licensing/AI/disclaimer review; runtime, security, recovery and final M00 audit. Preserve IA/DS/PS/WF obligations and ADR audit A01–A04. No prior artifact changed. Proposed copy IDs, placement and legal content record require owner approval; actual counsel/provider approval and 32 acceptance fixtures remain outstanding. No live API calls, legal research, legal clearance, provider correspondence, application implementation or acceptance testing performed. Stage G closes as documentation only upon owner approval. Next proposed artifact: DEVELOPMENT_GUIDELINES.md, subject to owner authorization.
