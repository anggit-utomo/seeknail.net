---
project: Seeknail
document: EQUTICKS_API_REFERENCE
version: 0.2.0
status: draft
last_updated: 2026-12-12
depends_on:
  - ADR-001.md@1.0.0
  - DATA_PROVIDER.md@0.2.0
  - PRODUCT_SCOPE.md@0.2.0
  - FUNCTIONAL_REQUIREMENTS.md@0.2.0
  - NON_FUNCTIONAL_REQUIREMENTS.md@0.2.0
sources:
  - equticks-market-data-api.json
  - equticks-api-test-results(1).md
---
# Seeknail — Equticks API Reference

**Find patterns, not predictions.** | seeknail.net

## 1. Purpose and source contract

Engineering reference for all nine operations in the supplied Equticks market-data API version 1.0, OpenAPI 3.0.3. Base URL: `https://api.equticks.com`. Source SHA-256: `fa1305ec12b9dbb6a454ea4a944cdfa0daaa55ba9c63ce073e5fd7373b0f187a`.

DOCUMENTED means present in this source, not live verified. PROPOSED means Seeknail integration policy. UNKNOWN means not established by the source. VERIFIED requires authorized evidence. OBSERVED means reported in the supplied 2026-12-12 test report, not independently repeated or guaranteed. No new live tests were run for this revision. Test report SHA-256: `97a28beec96c70aa3130c90ef1da66346465af41b1355a7196679aa7f5bccbdc`. This document does not authorize requests, purchases, implementation or release. Prior approvals are recorded in conversation; original files remain unchanged.

B0 is supported IDX equities and completed daily candles. Data may be delayed; plan controls timeframes, bar counts and requests. No commercial redistribution rights are established by the specification.

## 2. Authentication and request conventions

DOCUMENTED: global security scheme `ApiKey`, type `apiKey`, header `X-API-Key`; description also accepts `Authorization: Bearer <key>`. Obtain key from Account → API keys. Use HTTPS. No OAuth, token expiry or rotation contract is documented. OBSERVED: a quote request without a key returned 200; invalid-key rejection and Bearer authentication were not established. Continue authenticated server-side requests; investigate PV-01, do not exploit unauthenticated access.

PROPOSED: one authentication method per request; server-side secret injection, no keys in URLs, client bundles, logs or fixtures. Use URL encoding for query values. Examples below are unexecuted request targets, not verified responses. For authorized testing only, an illustrative shell request is:

```sh
curl --get 'https://api.equticks.com/api/candles' \
  --header "X-API-Key: ${EQUTICKS_API_KEY:?missing key}" \
  --data-urlencode 'symbol=IDX:BBCA' \
  --data-urlencode 'timeframe=D' \
  --data-urlencode 'count=21'
```

The example assumes the key is securely injected; avoid shell tracing and process/log exposure. Count 21 is a candidate logical request, not verified plan entitlement. Production secret handling and timeouts are deferred.

Market enum (exact strings): `idx`, `us`, `japan`, `hongkong`, `crypto`. Only `idx` is in B0. Market enum is not the same as qualified symbol prefix; do not infer accepted prefixes for other markets.

## 3. Endpoint reference

All operations document HTTP 200 referencing `components.responses.Ok` and a `default` error referencing `components.responses.Error`. All successful JSON bodies are generic objects, with no documented properties or examples. Required below means required by the supplied schema; optional does not imply a known default. No numerical minimum/maximum is defined for integer parameters.

### 3.1 GET `/api/quotes` — Latest prices

Source: `paths["/api/quotes"].get`.

**Seeknail disposition:** Required B0 — Basic Pulse and Stock Explorer snapshots, DP-004; PV-07.

| Query parameter | Type | Required | Documented constraints / description |
|---|---|---|---|
| `symbols` | string | Yes | Comma-separated EXCHANGE:TICKER symbols, up to the plan's limit.  Example: `IDX:BBCA,IDX:BBRI` |

Illustrative request target (not executed):

```http
GET /api/quotes?symbols=IDX%3ABBCA%2CIDX%3ABBRI
Host: api.equticks.com
X-API-Key: <redacted>
```


**Documented response:** HTTP 200 generic JSON object.

**Observed request:** `symbols=IDX:BBCA` → HTTP 200. Reported sample (historical, not a guaranteed schema):

```json
{
  "quotes": {
    "IDX:BBCA": {
      "symbol": "IDX:BBCA",
      "ticker": "BBCA",
      "name": "PT Bank Central Asia Tbk",
      "last": 5900,
      "change": -125,
      "changePercent": -2.07,
      "currency": "IDR"
    }
  }
}
```

Field presence and types are observed only; requiredness, nullability and universal coverage remain unverified.

**Validation / integration policy:** Verify batch maximum, partial results, identity, price/currency, observation timestamp, delay and comparison basis. Never treat latest quote as completed daily close.

### 3.2 GET `/api/candles` — Historical bars

Source: `paths["/api/candles"].get`.

**Seeknail disposition:** Required B0 — Radar, Explorer, condition engine; DP-002/003/004/006; PV-03/04/05/06/10.

| Query parameter | Type | Required | Documented constraints / description |
|---|---|---|---|
| `symbol` | string | Yes | Example: `IDX:BBCA` |
| `timeframe` | string | No | Allowed: `1`, `5`, `15`, `60`, `240`, `D`, `W` |
| `count` | integer | No | Bars to return, up to the plan's limit. |
| `adjustment` | string | No | No further constraints specified |
| `session` | string | No | No further constraints specified |

Illustrative request target (not executed):

```http
GET /api/candles?symbol=IDX%3ABBCA&timeframe=D&count=21
Host: api.equticks.com
X-API-Key: <redacted>
```


**Documented response:** HTTP 200 generic JSON object.

**Observed request:** `symbol=IDX:BBCA&timeframe=D&count=2` → HTTP 200. Reported sample (historical, not a guaranteed schema):

```json
{
  "candles": [
    {"time": 1796868000, "open": 5875, "high": 6025, "low": 5875, "close": 6025, "volume": 93600300},
    {"time": 1796954400, "open": 6000, "high": 6000, "low": 5875, "close": 5900, "volume": 82010000}
  ],
  "meta": {"symbol": "IDX:BBCA", "timeframe": "D", "requested": 2, "returned": 2}
}
```

Field presence and types are observed only; requiredness, nullability and universal coverage remain unverified.

**Validation / integration policy:** Verify OHLCV names/types/units, timestamp and timezone, session finality, order, duplicate bars, count truncation, gaps, adjustment basis, corporate actions and revisions. No date-range or pagination parameter is documented. Require 21 completed sessions for volume/high/low rules; No independent indicator calculation or warm-up is permitted under ADR-001. Count 21 is a logical minimum, not a verified entitlement; the sample contains only two bars.

### 3.3 GET `/api/search` — Find symbols

Source: `paths["/api/search"].get`.

**Seeknail disposition:** Required B0 — instrument discovery; DP-001; PV-02.

| Query parameter | Type | Required | Documented constraints / description |
|---|---|---|---|
| `q` | string | Yes | No further constraints specified |
| `market` | string (Market enum) | Yes | Allowed: `idx`, `us`, `japan`, `hongkong`, `crypto` |

Illustrative request target (not executed):

```http
GET /api/search?q=BBCA&market=idx
Host: api.equticks.com
X-API-Key: <redacted>
```


**Documented response:** HTTP 200 generic JSON object.

**Observed request:** `q=BBCA&market=idx` → HTTP 200. Reported sample (historical, not a guaranteed schema):

```json
{"results":[{"symbol":"IDX:BBCA","ticker":"BBCA","exchange":"IDX","description":"PT Bank Central Asia Tbk","type":"stock"}]}
```

Field presence and types are observed only; requiredness, nullability and universal coverage remain unverified.

**Validation / integration policy:** Verify matching semantics, result limits, pagination if any, qualified identities, instrument type and listing status. Search is not proof of complete IDX coverage.

### 3.4 GET `/api/movers` — Top movers

Source: `paths["/api/movers"].get`.

**Seeknail disposition:** Conditional B1 — enhanced Market Pulse; DP-005; PV-08.

| Query parameter | Type | Required | Documented constraints / description |
|---|---|---|---|
| `market` | string (Market enum) | Yes | Allowed: `idx`, `us`, `japan`, `hongkong`, `crypto` |
| `sort` | string | No | No further constraints specified |
| `limit` | integer | No | No further constraints specified |

Illustrative request target (not executed):

```http
GET /api/movers?market=idx
Host: api.equticks.com
X-API-Key: <redacted>
```


**Documented response:** HTTP 200 generic JSON object.

**Observed request:** `market=idx&limit=3` → HTTP 502. Reported sample (historical, not a guaranteed schema):

`error code: 502` (plain text as reported).

Successful response contract remains unverified.

**Validation / integration policy:** Verify sort values/default, limit range/default, ranking metric, comparison period, universe and timestamp. Display observed movement only, not stock recommendations.

### 3.5 GET `/api/breadth` — Advancers, decliners and unchanged

Source: `paths["/api/breadth"].get`.

**Seeknail disposition:** Conditional B1 — enhanced Market Pulse; DP-005; PV-08.

| Query parameter | Type | Required | Documented constraints / description |
|---|---|---|---|
| `market` | string (Market enum) | Yes | Allowed: `idx`, `us`, `japan`, `hongkong`, `crypto` |

Illustrative request target (not executed):

```http
GET /api/breadth?market=idx
Host: api.equticks.com
X-API-Key: <redacted>
```


**Documented response:** HTTP 200 generic JSON object.

**Observed request:** `market=idx` → HTTP 502. Reported sample (historical, not a guaranteed schema):

`error code: 502` (plain text as reported).

Successful response contract remains unverified.

**Validation / integration policy:** Verify denominator, advancing/declining/unchanged definitions, comparison basis, excluded or suspended instruments, partial coverage and timestamp.

### 3.6 GET `/api/stats` — Indicators and key statistics for one symbol

Source: `paths["/api/stats"].get`.

**Seeknail disposition:** Conditional B1 — verified provider indicators; PV-13. Disabled by default.

| Query parameter | Type | Required | Documented constraints / description |
|---|---|---|---|
| `symbol` | string | Yes | No further constraints specified |
| `market` | string (Market enum) | Yes | Allowed: `idx`, `us`, `japan`, `hongkong`, `crypto` |

Illustrative request target (not executed):

```http
GET /api/stats?symbol=IDX%3ABBCA&market=idx
Host: api.equticks.com
X-API-Key: <redacted>
```


**Documented response:** HTTP 200 generic JSON object.

**Observed request:** `symbol=BBCA&market=idx` → HTTP 502. Reported sample (historical, not a guaranteed schema):

`error code: 502` (plain text as reported).

Successful response contract remains unverified.

**Validation / integration policy:** Symbol format here is unspecified; example is a candidate only. Verify indicator names, formulas, parameters, timeframe, units and timestamps. Only individually verified provider values may support enabled B1 rules. Verify adjacent eligible session values, methodology, parameters, units, finality, revision behavior and rights. No local or AI fallback; no advisory ratings.

### 3.7 GET `/api/analysis` — Aggregate technical ratings

Source: `paths["/api/analysis"].get`.

**Seeknail disposition:** Restricted — no beta integration or user-facing advisory ratings.

| Query parameter | Type | Required | Documented constraints / description |
|---|---|---|---|
| `symbol` | string | Yes | No further constraints specified |
| `market` | string (Market enum) | Yes | Allowed: `idx`, `us`, `japan`, `hongkong`, `crypto` |

Illustrative request target (not executed):

```http
GET /api/analysis?symbol=IDX%3ABBCA&market=idx
Host: api.equticks.com
X-API-Key: <redacted>
```


**Documented response:** HTTP 200 generic JSON object.

**Observed request:** `symbol=BBCA&market=idx` → HTTP 502. Reported sample (historical, not a guaranteed schema):

`error code: 502` (plain text as reported).

Successful response contract remains unverified.

**Validation / integration policy:** Symbol format here is unspecified. Rating labels and formulas are unknown. Do not expose, translate or repackage recommendation-like ratings. Any future use needs separate scope and legal review.

### 3.8 GET `/api/symbol` — Details for one symbol

Source: `paths["/api/symbol"].get`.

**Seeknail disposition:** Required B0 — instrument metadata; DP-001; PV-02.

| Query parameter | Type | Required | Documented constraints / description |
|---|---|---|---|
| `symbol` | string | Yes | No further constraints specified |

Illustrative request target (not executed):

```http
GET /api/symbol?symbol=IDX%3ABBCA
Host: api.equticks.com
X-API-Key: <redacted>
```


**Documented response:** HTTP 200 generic JSON object.

**Observed request:** `symbol=IDX:BBCA` → HTTP 200. Reported sample (historical, not a guaranteed schema):

```json
{"symbol":{"symbol":"IDX:BBCA","ticker":"BBCA","name":"PT Bank Central Asia Tbk","exchange":"IDX","type":"stock","currency":"IDR","resolutions":["1","5","15","60","240","D","W"]}}
```

Field presence and types are observed only; requiredness, nullability and universal coverage remain unverified.

**Validation / integration policy:** Symbol format here is unspecified. Verify accepted identifier, exchange, ticker, name, asset type, currency, listing status and symbol changes. Observed fields are shown above; listing status and symbol changes remain unverified.

### 3.9 POST `/api/screen` — Run a screen

Source: `paths["/api/screen"].post`.

**Seeknail disposition:** Deferred — no beta integration; PV-14.

Required request body: `application/json`, schema `type: object`; no properties specified. No query parameters documented. No executable example body is supplied because the filter contract is unknown.

**Documented response:** HTTP 200 generic JSON object.

**Observed request:** `JSON {}` → HTTP 400. Reported sample (historical, not a guaranteed schema):

```json
{"error":{"code":"INVALID_INPUT","message":"Market must be one of idx, us, crypto, forex, japan, hongkong, singapore, futures or bond."}}
```

Successful response contract remains unverified.

**Validation / integration policy:** Request properties, filter operators, pagination, sorting and full-window size are unspecified. Provider free plans see first 20 results; paid plans see full window. This is not Seeknail tier policy. Do not assume an empty object is accepted or send a live request until body contract is verified.

## 4. Common success and quota contract

Source: `components.responses.Ok`. Content type `application/json`; schema `{"type":"object"}`. Do not assume a universal envelope. `results` and `candles` are observed for their respective endpoints only. The OpenAPI does not specify OHLCV key names, nullability, timestamp format, pagination envelope or partial-success semantics.

| Header | Documented type | Meaning |
|---|---|---|
| `X-Quota-Remaining` | integer | Requests left today; absent when plan has no daily cap |
| `X-Quota-Period-Remaining` | integer | Requests left this period; absent when plan has none |
| `Retry-After` | integer | Seconds to wait on 429, per error description |

PROPOSED: parse headers case-insensitively; validate nonnegative integer values; preserve absent versus malformed versus zero. Do not infer unlimited access from an unexpected missing header until plan terms are verified. Track both applicable windows and in-flight reservations. Reset timezone, period duration, charging of failed requests, rate/concurrency limits and batch accounting are UNKNOWN. Never bypass quotas. Candidate 70% warning and 85% protective thresholds are inherited from NFR; exact policy follows API_QUOTA_STRATEGY.md.

## 5. Error contract

Source: `components.schemas.Error` and `components.responses.Error`. Nested `error.code` (string enum) and `error.message` (string) are described, but neither the outer error nor inner properties are declared required. Example below is synthetic, not an observed provider payload:

```json
{"error":{"code":"NO_DATA","message":"Synthetic test message"}}
```

| HTTP status | Documented description | Proposed action |
|---|---|---|
| 400 | Invalid input or key | Stop affected request; investigate parameters or credentials |
| 403 | Plan limit | Stop unsupported operation; no automatic upgrade |
| 404 | Not found | Verify identity; distinguish absent observation |
| 429 | Over a limit | Respect valid Retry-After and applicable budgets |
| 502 / 504 | Upstream | Bounded retry for eligible reads |
| 500 | Internal | Record sanitized diagnostics; bounded retry if appropriate |

Exact status-to-code mappings are not specified. No 401 behavior is documented. Unknown statuses must be handled defensively, not treated as success.

| Documented code | Proposed action |
|---|---|
| INVALID_INPUT | Validate request and configuration; no blind retry |
| NOT_FOUND | Verify instrument or requested resource |
| NO_DATA | Mark affected data unavailable, never zero |
| TIER_LIMITED | Stop unsupported operation and escalate |
| RATE_LIMITED | Defer according to quota and retry policy |
| UPSTREAM_TIMEOUT | Bounded retry with jitter and deadline |
| UPSTREAM_UNAVAILABLE | Degrade safely; bounded retry where eligible |
| INTERNAL | Investigate; bounded retry where eligible |

The Retry-After header definition contains anomalous member `"on 429.": null`; this is a source defect, not another header. The status description explicitly refers to Retry-After on 429. Do not silently modify the original file. Verify actual header behavior.

## 6. Proposed adapter contract and safe processing

The following are conceptual Seeknail responsibilities, not provider response fields or final Go interfaces:

- Build validated requests from approved configuration; enforce B0 endpoint and market allowlists.
- Reserve quota before dispatch, apply bounded deadlines, capture status and permitted headers, reconcile consumption conservatively.
- Decode only verified endpoint-specific contracts; reject malformed JSON, unexpected types and invalid required observations. A 200 alone does not establish usable data.
- Normalize instrument identity, session, price, volume and provenance only after mapping evidence exists. Keep provider DTOs separate from canonical models.
- Distinguish matched, not matched and unavailable evaluations. Never fabricate missing observations or mark an incomplete bar confirmed.
- Persist only authorized data; maintain revision provenance, deduplicate and propagate corrections. Serve last valid data only with appropriate timestamp and stale/delayed disclosure.
- Retry only eligible operations within budget and deadline; no automatic retry of POST screen while semantics are unknown. Avoid retry storms; use synthetic fixtures for error and load testing.
- Log sanitized operation, status, latency, quota and correlation ID; never log credentials or unauthorized payloads. Exact retention and schema follow later artifacts.

## 7. Response mapping register (initially unverified)

| Operation | Required semantic evidence | Provider JSON mapping |
|---|---|---|
| candles | Identity, session, OHLCV, units, finality, adjustment, revisions | Observed `candles[].time/open/high/low/close/volume`, `meta.symbol/timeframe/requested/returned`; semantics pending |
| quotes | Identity, price, currency, timestamp, partial results | Observed `quotes[qualified_symbol].symbol/ticker/name/last/change/changePercent/currency`; timestamp absent in sample |
| search / symbol | Qualified identity, name, type, listing status, coverage | Observed `results[].symbol/ticker/exchange/description/type`; `symbol.symbol/ticker/name/exchange/type/currency/resolutions` |
| breadth | Counts, denominator, universe, comparison period, timestamp | TBD |
| movers | Identity, observed change, ranking basis, period, timestamp | TBD |
| stats | Definitions, parameters, timeframe, units | TBD; optional |
| analysis | Rating semantics and compliance review | Restricted |
| screen | Request filter contract, result shape and window | Deferred |

These are desired semantic inputs, not claims about provider fields. Record each verified mapping with JSON path, type, unit, nullability, sample reference, normalization rule, validation rule, source version and reviewer. No production mapping is approved yet. DATA_DICTIONARY.md will define canonical fields independently.

## 8. Contract validation and evidence

Reuse approved DATA_PROVIDER.md PV-01–14. Before live tests obtain test-use rights, owner approval, secure scoped credentials, approved budget and stop conditions. No new live tests have been run; supplied observations are partial evidence.

| Test group | Coverage | Trace |
|---|---|---|
| API-C01 | Authentication and plan, redacted headers | PV-01 |
| API-C02 | Search/symbol identity and universe | PV-02 |
| API-C03 | Candle schema, history, finality, adjustments, gaps | PV-03–06 |
| API-C04 | Quote batch and partial results | PV-07 |
| API-C05 | Breadth and movers semantics | PV-08 |
| API-C06 | Quota headers, errors, malformed payloads, timeout | PV-09 |
| API-C07 | Revisions and repeat ingestion | PV-10 |
| API-C08 | Measured cost, capacity and rights | PV-11–12 |
| API-C09 | Provider indicator contract and adjacent observations | PV-13 |
| API-C10 | Future screen request and result contract | PV-14 |

Synthetic tests must include absent/invalid headers, 429 with missing or malformed Retry-After, unknown error code, missing error object, malformed JSON, unexpected success shape, duplicate bars, missing values and interrupted requests. Do not deliberately exhaust live quota. Store sanitized evidence only where permitted; record UTC time, endpoint, redacted inputs, status, latency, schema fingerprint, quota observations, limitations and reviewer. Mark PASS/FAIL/BLOCKED/NOT RUN. A sample is not proof of universal coverage.

## 9. Unknowns and change control

No documented streaming, date-range retrieval, pagination, complete instrument master, calendar, corporate-action endpoint, response examples, SLA or commercial terms. Supplied test samples are separate from OpenAPI examples. Absence from this file is not proof of provider incapability. Defaults, maximum counts, adjustment/session/sort values, exact symbol format for stats/analysis/symbol, delays, history, quota resets, pricing and rights remain unknown.

Version the source and adapter mapping separately. On schema drift quarantine affected data, preserve authorized evidence, assess impact, update contract fixtures and mappings with review, then reprocess and validate before restoration. Do not silently alter approved rules or substitute providers. Critical feasibility failures hold M01 and require owner decision.

## 10. Approval and next artifact

Proposed: endpoint dispositions, adapter responsibilities, mapping register, contract test groups and defensive error handling. Documented facts are extracted from the supplied OpenAPI; no new live calls, legal review or implementation performed. Commercial display, storage, derived analytics and redistribution rights remain unverified. Approval does not establish M01 or release readiness.

Next: DATA_DICTIONARY.md — canonical instrument, candle, quote, market context, provenance and data-quality definitions, explicitly separated from unknown provider response fields.


## 11. Observed mapping and discrepancy register

| Field group | Observed JSON type | Required verification before production |
|---|---|---|
| Quote map key and symbol | string | Key/payload identity agreement, batch omissions and duplicates |
| Quote last/change/changePercent | number | Price basis, units, rounding, comparison period, observation time |
| Quote currency | string | Currency and price scale; do not infer candle currency solely from quote |
| Candle time | integer | Epoch unit, timezone, session association and finality; do not assume from magnitude |
| Candle OHLCV | number | Precision, volume unit, adjustment basis, corporate actions, finality |
| Candle meta | object | Requested/returned counts, truncation, identity, timeframe, gaps |
| Search results | array of objects | Matching, limits, completeness, type and listing status |
| Symbol detail | object | Identity, currency, type, supported resolutions versus plan entitlement |

These are sample-derived types, not a replacement OpenAPI schema. Do not infer that absent fields never exist. Preserve decimal precision, distinguish missing/null/zero, validate identity against request, and reject incompatible observations. Never use receipt time as provider observation time without explicit labeling. Do not infer completed sessions from timestamp or array order alone. No successful stats, breadth, movers, analysis or screen response is available in the report.

Observed missing-symbol error (HTTP 400):

```json
{"error":{"code":"INVALID_INPUT","message":"At least one symbol is required."}}
```

The screen error lists idx, us, crypto, forex, japan, hongkong, singapore, futures and bond; the documented Market enum contains only idx, us, japan, hongkong and crypto. Do not expand supported markets or infer a complete screen body. A candidate `{"market":"idx"}` is untested and may be insufficient; do not dispatch without authorized investigation. The stats and analysis report used bare BBCA; qualified IDX:BBCA examples above remain untested. The 502 does not establish that identifier format caused the failure.

Observed quota pairs changed from 29998/299998 to 29990/299990. They are remaining counts, not total limits or proof of per-call charging. Record each applicable window, reserve atomically before dispatch, and reconcile uncertain consumption conservatively. Unknown capacity blocks normal dispatch; authorized bounded feasibility probes require separate approval. Never infer reset time or unlimited access from missing headers. Respect valid Retry-After, bound retries, and isolate optional endpoint failures. Parse errors defensively even if content type or body differs from documentation; never expose raw upstream diagnostics to users.

## 12. API-first integration invariants

B0: supported IDX equities, daily timeframe D, four intended core endpoints. EVT-001 compares current completed volume strictly above twice the mean of previous 20 eligible completed volumes; zero baseline unavailable. EVT-002 compares current completed close strictly above prior 20 maximum high; EVT-003 strictly below prior 20 minimum low. All require 21 compatible completed eligible candles, no skipped expected gaps, no synthetic fill. Equality is not matched. Prefer verified equivalent provider measurements only if semantics and evidence match. Basic Pulse uses authorized supported-subset quote observations and factual counts, not reconstructed full-market breadth; missing quotes are not unchanged.

B1: stats, breadth and movers individually disabled until approved. Provider RSI14, EMA20/50 and MACD line/signal values require verified methodology, parameters, units, timeframe, adjacent eligible sessions, finality, revisions and rights. No independent financial formulas, recursive warm-up, proprietary scores, advisory ratings or hidden library/SQL/chart/AI fallback. AI and billing outside beta; no external AI data transfer until separate rights, privacy, legal, safety and budget approval.

Freeze expected evaluation manifest before processing. Record matched/not_matched/unavailable/pending/failed separately; disabled rules excluded, expected missing inputs retained. Publish only complete authorized evidence, preserve provider versus derived provenance and exact operands. Corrections may affect own and next 20 eligible sessions for rolling B0 rules; provider crossings depend on adjacent observations and any further provider revisions. Fence stale concurrent results and suspend invalidated publication. No recursive local indicator replay.

## 13. Proposed offline acceptance fixtures

| ID | Fixture | Expected result |
|---|---|---|
| API-T01 | Observed quote sample | Parse endpoint envelope; timestamp remains unknown |
| API-T02 | Two candle sample | Insufficient B0 history |
| API-T03 | Search and symbol samples | Map observed identity; no universe claim |
| API-T04 | Plain-text 502 | Safe upstream failure, bounded eligible retry |
| API-T05 | Missing symbols 400 | Invalid input, no blind retry |
| API-T06 | Empty screen 400 | Contract unresolved; no automatic retry |
| API-T07 | Unauthenticated 200 | No authentication waiver |
| API-T08 | Remaining quota headers | No inferred total cap |
| API-T09 | Missing or malformed quota header | Unknown unless verified uncapped |
| API-T10 | 429 with Retry-After | Honor valid delay and quota controls |
| API-T11 | 200 with malformed or incompatible payload | Reject affected observation |
| API-T12 | Optional stats/breadth/movers failure | Core independent |
| API-T13 | Single RSI value or advisory rating | No crossing or rating publication |
| API-T14 | Missing quote | Not unchanged |
| API-T15 | Historical correction during evaluation | Fence stale result |
| API-T16 | Unknown rights or critical contract | Hold M01 |

All fixtures are proposed, not executed. API-C01–08 preserved; API-C09–10 added to trace PV-13–14. No provider correspondence, new requests, legal review or implementation performed. M01 remains open. No production schema, quota, budget or release authorized. Original v0.1.0 and both supplied source files preserved. Next: DATA_DICTIONARY.md v0.2.0 after approval. Artifact 026 remains paused.
