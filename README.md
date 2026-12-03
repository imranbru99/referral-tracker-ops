# Driftandco

In Mexico City, Driftandco runs Referral Tracker as the daily book of the clinic, from the first quote to the paid invoice.

![Dashboard of Driftandco](docs/screenshots/dashboard.svg)

Referral Tracker is the healthcare desk Driftandco runs in Mexico City, Mexico. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MXN. Tax is seeded as IVA at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Driftandco
- Admin at `/admin` with a dashboard that counts every book in MXN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `DRIF-0330`
- Three roles: owner, lead, and floor
- Sample rows that name Driftandco and are not the rows of another app
- Chat on the public site
- Mexico profile: MXN, IVA 16%, timezone America/Mexico_City, locale es_MX, address 430 Avenida Reforma
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Driftandco uses Referral Tracker to keep the day's work in Mexico City: the main record, the people who pay, the money in MXN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `DRIF-0330`

This copy is seeded for Mexico (MXN, IVA 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Driftandco only.

## Books

### Referral Tracker

Table `b0330_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Priority** (`priority_band`, select)
- **Handler** (`handler_name`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Referral Tracker record 1 · Mateo Cunha Driftandco · Driftandco · 1510.00
- Referral Tracker record 2 · Sofia Duarte Driftandco · Driftandco · 1534.00
- Referral Tracker record 3 · Camila Cunha Driftandco · Driftandco · 1558.00
- Referral Tracker record 4 · Andre Duarte Driftandco · Driftandco · 1582.00

### Accounts · Referral Tracker

Table `b0330_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Next visit** (`next_visit`, date)
- **Location** (`location_name`, string)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Referral Tracker party 1 · Lucia Cunha Driftandco · Driftandco · 1521.00
- Referral Tracker party 2 · Diego Duarte Driftandco · Driftandco · 1545.00
- Referral Tracker party 3 · Valentina Cunha Driftandco · Driftandco · 1569.00
- Referral Tracker party 4 · Noah Duarte Driftandco · Driftandco · 1593.00

### Money · Driftandco

Table `b0330_cash`.

- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Referral Tracker cash 1 · Isabella Cunha Driftandco · Driftandco · 1532.00
- Referral Tracker cash 2 · Leo Duarte Driftandco · Driftandco · 1556.00
- Referral Tracker cash 3 · Maya Cunha Driftandco · Driftandco · 1580.00
- Referral Tracker cash 4 · Owen Duarte Driftandco · Driftandco · 1604.00

### Crew · Mexico City

Table `b0330_crew`.

- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)

Sample rows already loaded:

- Referral Tracker crew 1 · Mateo Cunha Driftandco · Driftandco · 1543.00
- Referral Tracker crew 2 · Sofia Duarte Driftandco · Driftandco · 1567.00
- Referral Tracker crew 3 · Camila Cunha Driftandco · Driftandco · 1591.00
- Referral Tracker crew 4 · Andre Duarte Driftandco · Driftandco · 1615.00

### Suppliers · Referral Tracker

Table `b0330_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Referral Tracker supply 1 · Lucia Cunha Driftandco · Driftandco · 1554.00
- Referral Tracker supply 2 · Diego Duarte Driftandco · Driftandco · 1578.00
- Referral Tracker supply 3 · Valentina Cunha Driftandco · Driftandco · 1602.00
- Referral Tracker supply 4 · Noah Duarte Driftandco · Driftandco · 1626.00

### Diary · Driftandco

Table `b0330_diary`.

- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Referral Tracker diary 1 · Isabella Cunha Driftandco · Driftandco · 1565.00
- Referral Tracker diary 2 · Leo Duarte Driftandco · Driftandco · 1589.00
- Referral Tracker diary 3 · Maya Cunha Driftandco · Driftandco · 1613.00
- Referral Tracker diary 4 · Owen Duarte Driftandco · Driftandco · 1637.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Driftandco Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Cunha Driftandco | manager@referral-tracker-ops.test | password | Money, crew, and suppliers |
| Sofia Duarte Driftandco | staff@referral-tracker-ops.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Referral Tracker**. The first sample already there is “Referral Tracker record 1 · Mateo Cunha Driftandco · Driftandco”.
3. The lead checks **Money · Driftandco** and marks what was paid.
4. Crew changes go on **Crew · Mexico City**. Supplier changes go on **Suppliers · Referral Tracker**.
5. The day closes with a line on **Diary · Driftandco**.
6. Settings is where the owner changes the logo, the Mexico tax, or the MXN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Driftandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Driftandco uses it for the desk assistant: draft a reply, summarize **Diary · Driftandco**, or turn a healthcare note into a customer message in the language of Mexico.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Driftandco uses it when a MXN document has to print in the script Mexico City actually uses. An invoice prefix `DRIF-0330`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Referral Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Referral Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Driftandco in Mexico City
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in MXN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Mexico and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

