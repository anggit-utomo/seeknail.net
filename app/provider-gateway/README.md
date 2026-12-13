# Synthetic provider gateway (M02.3)

This module is internal, synthetic-only adapter groundwork. It implements the
four B0 operation shapes (`search`, `symbol`, `candles`, and `quotes`) through
`EquticksAdapter`. It does not normalize observations, persist responses,
interpret timestamps as session finality, admit quota, retry, or perform HTTP.

## Lossless JSON numbers

PHP's native `json_decode()` converts fractional JSON numbers to binary floats
and therefore cannot retain their original decimal tokens. The module instead
uses a small recursive-descent JSON parser. It recognizes JSON structure and
creates `JsonNumber` values from the exact source token; it uses PHP's JSON
extension only to validate/decode an already isolated quoted-string token.
`JsonObject` stores an ordered member list so numeric-looking property names
are not coerced to PHP integer array keys. Duplicate decoded property names
(including escaped-equivalent names) are rejected. `LosslessJsonCodec::encode()`
emits `JsonNumber` lexemes unchanged and rejects PHP floats and unsupported
types.

The local defensive limits are:

| Limit | Value | Rationale |
|---|---:|---|
| Input | 1 MiB | Bound response memory and parser work |
| Nesting | 64 levels | Bound recursive parser depth |
| Numeric token | 128 bytes | Bound per-token scanning and storage |
| Mantissa | 100 digits | Bound exact numeric operand size |
| Exponent magnitude | 1,000 | Preserve useful exponent notation without expanding it |

These are local rejection thresholds, not Equticks limits, precision promises,
or verified provider numeric bounds. Exponents are never expanded. Values over
any limit are rejected, not rounded, truncated, or converted to infinity.
The codec preserves syntax, not numeric equivalence (`1.0`, `1.00`, and `1e0`
remain distinct lexemes).

## Adapter boundary and evidence

`ProviderTransport` is injectable for contract testing, but the adapter
constructor accepts only the final `MockTransport` implementation. The mock
has no URL, socket, credential, redirect, or retry facility; it records
requests and consumes fixed synthetic responses FIFO. There is no live
transport implementation or dispatch configuration.

The API reference documents request parameters and generic object success
schemas. Endpoint fields used here are based on observed examples and are
required by these synthetic fixtures only; they are not provider guarantees.
Structural mismatches fail closed. Response objects retain source fields and
exact numeric lexemes. Every response carries `ResponseCompleteness::UNKNOWN`;
in particular, quote subsets are returned with their missing requested symbols
listed rather than being represented as complete. Provider timestamps, when
present in extra fields, remain uninterpreted strings or exact source values.

HTTP error categories are local adapter classifications, not claims about
provider error-code mappings. A synthetic 401 is categorized as
authentication for testability although the approved reference does not
specify 401 behavior. 400, 403, 404, 429 and 5xx mappings follow the proposed
reference dispositions; no body is trusted or exposed for classification.
Quota and `Retry-After` headers preserve absent, valid (including zero), and
malformed states. No automatic retries are made.

The contract tests use original fictional `IDX:TEST*` identities and synthetic
values only. API-T fixture labels are exercised only where applicable; B1,
screen, and indicator fixtures remain outside this module's scope.
