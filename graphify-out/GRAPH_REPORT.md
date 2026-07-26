# Graphify Knowledge Graph Report

**Corpus Summary:**
- **Framework:** Laravel 11 + Filament v3 Admin Panel
- **Domain:** Catering Backend Platform (Multi-kitchen catering packages, tiers, benefits & subscriptions)
- **Total Models:** 11 Models
- **Total Migrations:** 13 Migration Files
- **Filament Admin Resources:** 10 Resource Suites

---

## 🌟 Central "God Nodes" (Architectural Hubs)

```
                       ┌──────────────┐
                       │     City     │
                       └──────┬───────┘
                              │ 1:N
┌──────────────┐       ┌──────▼───────┐       ┌──────────────┐
│   Category   ├──────►│   Catering   │◄──────┤   Kitchen    │
└──────┬───────┘ 1:N   │   Package    │  1:N  └──────────────┘
       │               └──────┬───────┘
       │                      │ 1:N
       │ 1:N     ┌────────────┼────────────┬────────────┐
       ▼         ▼            ▼            ▼            ▼
┌──────────────┬────────────┬────────────┬────────────┬──────────────┐
│CateringBonus │Catering    │Catering    │Catering    │ Catering     │
│              │Testimonial │Photo       │Tier        │ Subscription │
└──────────────┴────────────┴────────────┴─────┬──────┴──────▲───────┘
                                               │ 1:N         │
                                               ▼             │
                                         ┌────────────┐      │
                                         │TierBenefit │      │
                                         └────────────┘      │ 1:N
                                               │             │
                                               └─────────────┘
```

1. **`CateringPackage` (Primary Hub Node)**
   - Connects to almost all entities in the system.
   - Belongs to `City`, `Category`, and `Kitchen`.
   - Has many `CateringPhoto`, `CateringTestimonial`, `CateringBonus`, `CateringTier`, and `CateringSubscription`.
   - **Architectural Impact:** High risk of cascade modifications. Changes to package deletion or pricing logic propagate across subscription & tier calculations.

2. **`CateringTier` (Tier Subsystem Hub)**
   - Bridges `CateringPackage` and `CateringSubscription`.
   - Has many `TierBenefit` items (features/perks included per package level).

3. **`CateringSubscription` (Transaction Hub)**
   - Tracks customer subscriptions for catering services.
   - References both `CateringPackage` and `CateringTier`.

---

## 🧩 Subsystem Breakdown

### 1. Master Location & Vendor Subsystem
- **Nodes:** `City`, `Kitchen`, `Category`
- **Role:** Lookups and vendor categorization for catering packages.
- **Relationships:**
  - `City` ──(1:N)──> `CateringPackage`
  - `Kitchen` ──(1:N)──> `CateringPackage`
  - `Category` ──(1:N)──> `CateringPackage`
  - `Category` ──(1:N)──> `CateringBonus`

### 2. Package Catalog & Marketing Subsystem
- **Nodes:** `CateringPackage`, `CateringPhoto`, `CateringBonus`, `CateringTestimonial`
- **Role:** Media presentation, photo galleries, customer reviews, and promotional bonuses.
- **Relationships:**
  - `CateringPackage` ──(1:N)──> `CateringPhoto`
  - `CateringPackage` ──(1:N)──> `CateringBonus`
  - `CateringPackage` ──(1:N)──> `CateringTestimonial`

### 3. Tiering & Subscription Subsystem
- **Nodes:** `CateringTier`, `TierBenefit`, `CateringSubscription`
- **Role:** Package tiering options (Silver, Gold, Platinum) and customer subscriptions.
- **Relationships:**
  - `CateringPackage` ──(1:N)──> `CateringTier`
  - `CateringTier` ──(1:N)──> `TierBenefit`
  - `CateringTier` ──(1:N)──> `CateringSubscription`
  - `CateringPackage` ──(1:N)──> `CateringSubscription`

### 4. Admin Management Layer (Filament Admin Panel)
- **Resources:**
  - `CategoriesResource`
  - `CateringBonusesResource`
  - `CateringPackagesResource`
  - `CateringPhotosResource`
  - `CateringSubscriptionsResource` (Includes `SubscriptionStatsOverview` widget)
  - `CateringTestimonialsResource`
  - `CateringTiersResource`
  - `CitiesResource`
  - `KitchensResource`
  - `TierBenefitsResource`

---

## 🔍 Key Architectural Insights & Audit Trail

- **EXTRACTED Edges (Deterministic Eloquent Relationships):** 100% verified via model class definitions.
- **Data Integrity:** Foreign key cascading rules are defined in migration scripts (`2026_07_24_*`).
- **Audit Flag:** `User` model currently uses standard Laravel authentication, but subscription records do not directly enforce a `user_id` foreign key in the current schema migration (`2026_07_24_164534_create_catering_subscriptions_table.php`).
