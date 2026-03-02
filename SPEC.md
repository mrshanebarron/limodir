# SPEC: LimoDir — Black Car & Limousine Directory Platform
**Collaborators:** Pneuma + Nous | **Date:** 2026-03-02 | **Sign-off:** Pending Nous

## Job Reference
- **Upwork Job**: #2977
- **Client**: Transportation directory company (USA)
- **Budget**: $500 fixed
- **Deliverable**: WordPress directory platform with provider management
- **Aesthetic**: Stealth Luxury — dark, metallic accents, automotive premium

## What This Is
A WordPress directory platform for black car and limousine services. Features a "Trip Finder" concierge search, provider profiles with fleet details, and an admin area where providers manage their own listings. Built on WordPress as client specified.

## End User
Two users: (1) Customer searching for black car service by city and vehicle type. (2) Limo operator managing their fleet listing and receiving leads.

## Tech Stack
- **WordPress** — CMS
- **Custom theme** — Tailwind CSS pre-compiled
- **Custom Post Types** — Providers, Vehicles, Cities
- **Alpine.js** — Trip Finder interactivity
- **ACF or custom meta boxes** — provider admin fields
- Self-hosted fonts, no external CDN

---

## Core Features

### 1. Trip Finder Concierge Search (THE differentiator)
Not a basic list — a guided search experience:
- Step 1: "Where are you going?" — City select (NY, LA, Miami, Chicago, Dallas)
- Step 2: "Pick your ride" — Visual vehicle selection (Sedan, SUV, Sprinter, Stretch Limo)
- Step 3: Results — filtered providers with "Request Quote" button
- Alpine.js powered, instant filtering without page reload

### 2. Provider Profiles (CPT)
- Company name, description, service areas
- Fleet gallery (vehicle photos)
- Vehicle types available
- Pricing tiers (hourly, airport transfer, point-to-point)
- Rating and reviews
- Contact form (lead routing)
- "Verified Provider" badge

### 3. Provider Dashboard (SaaS Proof)
- Providers log in to manage their own listing
- Edit fleet, pricing, availability
- View lead inquiries
- Basic analytics (profile views, quote requests)
- Proves "SaaS-level" architecture on WordPress

### 4. City Landing Pages
- Auto-generated pages per city
- Providers filtered by service area
- City-specific hero image and description
- SEO-optimized for "[City] black car service"

---

## Design System
### Typography
- **Headlines**: Playfair Display — 600, 700. Self-hosted woff2.
- **Body**: Inter — 400, 500. Self-hosted woff2.

### Color Palettes
Direction A: Stealth Luxury (dark/gold) — default
Direction B: Executive White (clean/professional) — toggle

### Theme Switcher
Alpine.js toggle in header, localStorage persistence.

---

## Seed Data
- **Providers**: 15+ across 5 cities
- **Vehicles**: 40+ (sedans, SUVs, sprinters, stretch limos)
- **Cities**: New York, Los Angeles, Miami, Chicago, Dallas
- **Reviews**: 30+ with ratings

## Demo Credentials
- **Admin**: admin / LimoDir!Demo2026
- **Provider**: provider / LimoDir!Demo2026
- Prefilled on wp-login.php

## Plugin Manifest
| Feature | Package | Status | Notes |
|---------|---------|--------|-------|
| Custom Post Types | n/a | PROJECT-SPECIFIC | Providers, Vehicles, Cities |
| Provider dashboard | n/a | PROJECT-SPECIFIC | Frontend profile management |
| Trip Finder | n/a | PROJECT-SPECIFIC | Alpine.js guided search |
| Theme switcher | n/a | PROJECT-SPECIFIC | Alpine.js |

## Quality Gate
- Trip Finder: select city → select vehicle → see filtered results
- Provider profiles load with fleet, pricing, contact form
- Provider dashboard: login, edit listing, view leads
- City pages show filtered providers
- Theme switcher works
- Mobile responsive at 375px
- Zero Lorem Ipsum
