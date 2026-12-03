---
name: silokit-module-content-delivery
description: Use when an app needs: CDN and edge delivery, purge, public-only caching. Not yet built (skeleton).
---

1. Reach this module only through Core: `$kit->extension('content-delivery')`. Never import its classes.
2. It is a skeleton. Don't call anything beyond the Registry entry until its contracts exist.
3. It does not own: Application content.
