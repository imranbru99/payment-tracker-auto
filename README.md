# Nimbusloft

Payment Tracker Auto at Nimbusloft is how a Kathmandu garage opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Nimbusloft](docs/screenshots/dashboard.svg)

Payment Tracker Auto is the automotive desk Nimbusloft runs in Kathmandu, Nepal. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NPR. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Nimbusloft
- Admin at `/admin` with a dashboard that counts every book in NPR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NIMB-0740`
- Three roles: owner, lead, and floor
- Sample rows that name Nimbusloft and are not the rows of another app
- Chat on the public site
- Nepal profile: NPR, VAT 13%, timezone Asia/Kathmandu, locale ne_NP, address 840 Durbar Marg
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Nimbusloft uses Payment Tracker Auto to keep the day's work in Kathmandu: the main record, the people who pay, the money in NPR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NIMB-0740`

This copy is seeded for Nepal (NPR, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Nimbusloft only.

## Books

### Payment Tracker Auto

Table `b0740_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Opened** (`opened_on`, date)
- **External reference** (`external_ref`, string)
- **Renewal** (`renewal_on`, date)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Payment Tracker Auto record 1 · Amina Ali Nimbusloft · Nimbusloft · 4500.00
- Payment Tracker Auto record 2 · Yusuf Akter Nimbusloft · Nimbusloft · 4524.00
- Payment Tracker Auto record 3 · Noor Ali Nimbusloft · Nimbusloft · 4548.00
- Payment Tracker Auto record 4 · Farid Akter Nimbusloft · Nimbusloft · 4572.00

### Accounts · Payment Tracker Auto

Table `b0740_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Due** (`due_on`, date)
- **Channel** (`channel_name`, string)
- **Quantity** (`quantity_count`, int)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Payment Tracker Auto party 1 · Hana Ali Nimbusloft · Nimbusloft · 4511.00
- Payment Tracker Auto party 2 · Imran Akter Nimbusloft · Nimbusloft · 4535.00
- Payment Tracker Auto party 3 · Sadia Ali Nimbusloft · Nimbusloft · 4559.00
- Payment Tracker Auto party 4 · Rahim Akter Nimbusloft · Nimbusloft · 4583.00

### Money · Nimbusloft

Table `b0740_cash`.

- **Payer** (`payer_name`, string)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Payment Tracker Auto cash 1 · Lamia Ali Nimbusloft · Nimbusloft · 4522.00
- Payment Tracker Auto cash 2 · Kabir Akter Nimbusloft · Nimbusloft · 4546.00
- Payment Tracker Auto cash 3 · Nusrat Ali Nimbusloft · Nimbusloft · 4570.00
- Payment Tracker Auto cash 4 · Tariq Akter Nimbusloft · Nimbusloft · 4594.00

### Crew · Kathmandu

Table `b0740_crew`.

- **Role title** (`role_title`, string)
- **Active** (`active_crew`, bool)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Payment Tracker Auto crew 1 · Amina Ali Nimbusloft · Nimbusloft · 4533.00
- Payment Tracker Auto crew 2 · Yusuf Akter Nimbusloft · Nimbusloft · 4557.00
- Payment Tracker Auto crew 3 · Noor Ali Nimbusloft · Nimbusloft · 4581.00
- Payment Tracker Auto crew 4 · Farid Akter Nimbusloft · Nimbusloft · 4605.00

### Suppliers · Payment Tracker Auto

Table `b0740_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Payment Tracker Auto supply 1 · Hana Ali Nimbusloft · Nimbusloft · 4544.00
- Payment Tracker Auto supply 2 · Imran Akter Nimbusloft · Nimbusloft · 4568.00
- Payment Tracker Auto supply 3 · Sadia Ali Nimbusloft · Nimbusloft · 4592.00
- Payment Tracker Auto supply 4 · Rahim Akter Nimbusloft · Nimbusloft · 4616.00

### Diary · Nimbusloft

Table `b0740_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Visible to the team** (`public_flag`, bool)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Payment Tracker Auto diary 1 · Lamia Ali Nimbusloft · Nimbusloft · 4555.00
- Payment Tracker Auto diary 2 · Kabir Akter Nimbusloft · Nimbusloft · 4579.00
- Payment Tracker Auto diary 3 · Nusrat Ali Nimbusloft · Nimbusloft · 4603.00
- Payment Tracker Auto diary 4 · Tariq Akter Nimbusloft · Nimbusloft · 4627.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Nimbusloft Owner | admin@example.com | password | Every book, settings, and users |
| Amina Ali Nimbusloft | manager@payment-tracker-auto.test | password | Money, crew, and suppliers |
| Yusuf Akter Nimbusloft | staff@payment-tracker-auto.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Payment Tracker Auto**. The first sample already there is “Payment Tracker Auto record 1 · Amina Ali Nimbusloft · Nimbusloft”.
3. The lead checks **Money · Nimbusloft** and marks what was paid.
4. Crew changes go on **Crew · Kathmandu**. Supplier changes go on **Suppliers · Payment Tracker Auto**.
5. The day closes with a line on **Diary · Nimbusloft**.
6. Settings is where the owner changes the logo, the Nepal tax, or the NPR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Nimbusloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Nimbusloft uses it for the desk assistant: draft a reply, summarize **Diary · Nimbusloft**, or turn a automotive note into a customer message in the language of Nepal.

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

Nimbusloft uses it when a NPR document has to print in the script Kathmandu actually uses. An invoice prefix `NIMB-0740`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Payment Tracker Auto stay readable in the local script. A post, a knowledge article, or a record title from **Payment Tracker Auto** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Nimbusloft in Kathmandu
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in NPR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nepal and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

