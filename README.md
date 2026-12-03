# silokit/module-content-delivery: Content Delivery

> **Status: SCAFFOLD. Interfaces and implementation are not yet complete. Read the architecture and open decisions before contributing.**

| | |
| --- | --- |
| **Module ID** | `content-delivery` (`$kit->extension('content-delivery')`) |
| **Composer** | `silokit/module-content-delivery` |
| **Platform** | Infrastructure Platform |
| **Scheduled** | Gate 4 ([D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33)) |
| **Status** | SCAFFOLDED, 0.1.0-dev, not released |
| **Owner** | TBD (`silokit-content-delivery`) |
| **Architecture** | [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §10.11, §11; this module approved by the BDFL on 3 Dec 2026 ([D36](https://github.com/Silokit/docs/blob/main/decisions.md#d36)) |

## 1. Purpose

Coordinate public content delivery and edge caching (storefronts, catalogues, product images, static assets) through provider-neutral CDN adapters. Public caching is opt-in.

## 2. What this module must achieve

- CDN and edge-provider integration
- Public content caching policy
- Purge and invalidation
- Surrogate keys and tags where supported
- Static asset and image delivery
- Cache-control policy generation
- Provider capability discovery

## 3. Scope and ownership

CDN and edge delivery, and provider-specific purge.

## 4. Non-responsibilities

- Application content
- Cache abstractions (`module-cache`)

## 5. Consumers

`module-frontend`, public storefronts in `module-ecommerce`, `module-domain`. Applications never import this module's classes: they reach it through Core
(`$kit->extension('content-delivery')`), and `silokit module install content-delivery` adds it to their `composer.json`.

## 6. Dependencies

- `silokit/module-core-contracts` (the only build-time dependency, D27)
- `module-cache` contracts (SK-ARCH-13 §20)
- CDN adapters (Cloudflare, Fastly, CloudFront, Nginx)

Dependencies between modules go through declared contracts, never another module's classes or
tables (SK-ARCH-13 §20). The manifest declares no module dependencies yet.

## 7. Public contracts and capabilities

| Capability | Contract | Status |
| --- | --- | --- |
| `content-delivery.extension` | `SiloKit\Contracts\Module\Extension` (Registry entry: `ContentDeliveryExtension`) | Implemented (placeholder) |
| The responsibilities in §2 | To be drafted in `Silokit/contracts`, then `module-core-contracts` | Proposed |

## 8. Events

Consumes domain events from the Outbox to purge; purges are idempotent and retryable. Every event is versioned, carries Silo and correlation context, goes through the
Outbox and never carries secrets (SK-ARCH-13 §13).

## 9. Security and isolation

Public eligibility is explicit and denied by default. Authenticated, private, financial and token-bearing responses are never stored in a shared cache.

Deny by default: every action passes Core Policy and is audited. Never Raw: no raw database, HTTP,
shell or environment access outside approved adapters; Sniffer Dog's install scan enforces this.
The manifest grants **no** database, network, secret or Policy-action permissions yet; widen it only
together with the code and tests that need it.

## 10. Persistence and lifecycle

Delivery configuration only. Migrations only add; Core runs them (D31 C5). Every business table carries
`silo_id` and is protected with `silokit_protect_table()`.

## 11. Testing and conformance

Authenticated responses are never edge-cached; purge failures never expose private data.

Each module needs unit, integration (PostgreSQL), contract/conformance, failure-mode and
Silo-isolation tests (SK-ARCH-13 §22.2). Adapters must pass the canonical conformance suite (§22.6).

## 12. Development status

- **Exists:** the Registry entry (`src/ContentDelivery/ContentDeliveryExtension.php`), a least-privilege manifest
  (`silokit-module.json`), a unit test that the extension and manifest names match, a conformance
  test that validates the manifest against contracts 0.2.0, and CI.
- **Missing:** everything in §2. Nothing in §2 is built.
- **Verified:** `composer test` passes; Core's Registry accepts the module.

## 13. Where to start

1. Read this README, `docs/architecture.md` and SK-ARCH-13 §10.11, §11.
2. Define the public-eligibility declaration and cache-control generation
3. Build purge with a test adapter
4. Add Silo-isolation and Policy tests before any feature code.
5. Open an ADR in `docs/decisions/` before changing a boundary above.

```bash
COMPOSER=composer.local.json composer install   # path repos to ../module-core-contracts and ../module-core
git clone https://github.com/Silokit/contracts .contracts && git -C .contracts checkout v0.2.0
composer test
```

## 14. Open decisions

- First CDN adapter (Cloudflare is already the domain default)
- Every interface below is proposed until it is approved in `Silokit/contracts`.
