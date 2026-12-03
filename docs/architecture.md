# Content Delivery: architecture

Source: [SK-ARCH-13 v13.0 Rev 3](https://github.com/Silokit/docs/blob/main/spec/sk-arch-13-r3-PROPOSED.md) §10.11, §11.
Rulings that bind this module: [D31](https://github.com/Silokit/docs/blob/main/decisions.md#d31),
[D33](https://github.com/Silokit/docs/blob/main/decisions.md#d33),
[D37](https://github.com/Silokit/docs/blob/main/decisions.md#d37).
Catalogue entry: [module-catalogue.md](https://github.com/Silokit/docs/blob/main/architecture/module-catalogue.md).

## Place in the platform

```
app ──► SiloKit facade (module-core) ──► Registry ──► module-content-delivery
                    │                                   │
                    └── Policy, Audit, Silo context ◄───┘  (every call)
module-content-delivery ──build-time──► module-core-contracts ──pinned──► Silokit/contracts
```

## Boundaries

**Owns:** CDN and edge delivery, and provider-specific purge.

**Does not own:**

- Application content
- Cache abstractions (`module-cache`)

## Design notes

None yet. Record each design decision as an ADR in [decisions/](decisions/).
