# Graphify Knowledge Graph Report - Catering Platform

**Corpus Summary:**
- **Framework:** Laravel 11 + Filament v3 Admin Panel + RESTful API Layer
- **Domain:** Catering Platform (Multi-kitchen catering packages, package tiers, benefits, online customer subscriptions & Filament Admin dashboard)
- **Total Models:** 11 Eloquent Models (`CateringPackage`, `CateringTier`, `TierBenefit`, `CateringSubscription`, `City`, `Category`, `Kitchen`, `CateringBonus`, `CateringPhoto`, `CateringTestimonial`, `User`)
- **Total API Controllers:** 5 REST Controllers (`CityApiController`, `CategoryApiController`, `KitchenApiController`, `CateringPackageApiController`, `CateringSubscriptionApiController`)
- **Total API Resources:** 10 JsonResource Serializers (`CityApiResource`, `CategoryApiResource`, `KitchenApiResource`, `CateringPackageApiResource`, `CateringPhotoApiResource`, `CateringBonusApiResource`, `CateringTestimonialApiResource`, `CateringTierApiResource`, `TierBenefitApiResource`, `CateringSubscriptionApiResource`)
- **Total Filament Resources:** 10 Admin Resource Suites + Analytics Widgets
- **Target Frontend:** `CateringFrontEnd` (Next.js / Vite SPA consuming `/api/*` endpoints)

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
   - **Architectural Impact:** Central catalog entity. Price & package details impact subscription calculation & API responses.

2. **`CateringTier` (Tier Subsystem Hub)**
   - Bridges `CateringPackage` and `CateringSubscription`.
   - Has many `TierBenefit` items (perks included per package level).

3. **`CateringSubscription` (Transaction Hub)**
   - Tracks customer subscriptions for catering services.
   - References both `CateringPackage` and `CateringTier`.

---

## 🧩 Subsystem Breakdown & Architecture

### 1. Master Location & Vendor Subsystem
- **Nodes:** `City`, `Kitchen`, `Category`
- **Role:** Lookups and vendor categorization for catering packages.
- **Endpoints:** `GET /api/cities`, `GET /api/categories`, `GET /api/categories/{slug}`, `GET /api/kitchens`

### 2. Package Catalog & Marketing Subsystem
- **Nodes:** `CateringPackage`, `CateringPhoto`, `CateringBonus`, `CateringTestimonial`
- **Role:** Media presentation, photo galleries, customer reviews, and promotional bonuses.
- **Endpoints:** `GET /api/packages`, `GET /api/packages/{slug}`

### 3. Tiering & Subscription Subsystem
- **Nodes:** `CateringTier`, `TierBenefit`, `CateringSubscription`
- **Role:** Package tiering options (Silver, Gold, Platinum) and customer subscriptions.
- **Endpoints:** `POST /api/subscriptions`, `POST /api/subscriptions/check`

### 4. REST API & JsonResource Layer (Backend <-> Frontend Interface)
- **API Controllers:**
  - `CityApiController`: Fetch active cities with package counts.
  - `CategoryApiController`: Fetch categories & package relations by slug.
  - `KitchenApiController`: Fetch kitchens list.
  - `CateringPackageApiController`: Fetch catering packages filtered by city/category, eager loading photos, bonuses, testimonials, and tiers.
  - `CateringSubscriptionApiController`: Handle checkout, calculate subtotal/tax/total, and generate unique booking code (`booking_trx_id`).
- **API JsonResources:** Clean payload formatting (`CityApiResource`, `CategoryApiResource`, `CateringPackageApiResource`, `CateringSubscriptionApiResource`, etc.).

### 5. Admin Management Layer (Filament Admin Panel)
- **Resources:** `CategoriesResource`, `CateringBonusesResource`, `CateringPackagesResource`, `CateringPhotosResource`, `CateringSubscriptionsResource`, `CateringTestimonialsResource`, `CateringTiersResource`, `CitiesResource`, `KitchensResource`, `TierBenefitsResource`.

---

## 🔄 Hyperedge Workflows

1. **`subscription_workflow` (End-to-End Business Transaction)**
   - **Nodes:** `CateringFrontEnd` ➔ `CateringSubscriptionApiController` ➔ `CateringPackage` + `CateringTier` ➔ `CateringSubscription` ➔ `CateringSubscriptionApiResource`
   - **Summary:** Frontend submits booking form (`POST /api/subscriptions`), controller calculates financial totals (price + tier price + tax 11%), saves subscription with unique `booking_trx_id`, and returns serialized resource.

2. **`package_discovery_workflow` (Catalog Browsing & Filtering Flow)**
   - **Nodes:** `CateringFrontEnd` ➔ `CateringPackageApiController` ➔ `City` + `Category` + `Kitchen` ➔ `CateringPackage` ➔ `CateringPackageApiResource`
   - **Summary:** User filters packages by city/category, fetches detailed package info with eager-loaded galleries & tiers.

---

## 🔍 Key Architectural Insights & Audit Trail

- **EXTRACTED Edges (Deterministic Eloquent Relationships):** 100% verified via model class definitions & API Controllers.
- **Transactional Consistency:** `CateringSubscriptionApiController::store` uses DB transactions (`DB::transaction`) to ensure zero orphaned bookings.
- **Frontend Integration (`CateringFrontEnd`):** Consumes REST API endpoints defined in `routes/api.php`.
