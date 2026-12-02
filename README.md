# Nimbusworks

In Manila, Nimbusworks runs Customer Feedback Food as the daily book of the kitchen, from the first quote to the paid invoice.

![Dashboard of Nimbusworks](docs/screenshots/dashboard.svg)

Customer Feedback Food is the restaurant desk Nimbusworks runs in Manila, Philippines. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PHP. Tax is seeded as VAT at 12%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Nimbusworks
- Admin at `/admin` with a dashboard that counts every book in PHP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NIMB-0090`
- Three roles: owner, lead, and floor
- Sample rows that name Nimbusworks and are not the rows of another app
- Chat on the public site
- Philippines profile: PHP, VAT 12%, timezone Asia/Manila, locale en_PH, address 190 Ayala Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Nimbusworks uses Customer Feedback Food to keep the day's work in Manila: the main record, the people who pay, the money in PHP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NIMB-0090`

This copy is seeded for Philippines (PHP, VAT 12%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Nimbusworks only.

## Books

### Customer Feedback Food

Table `b0090_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Opened** (`opened_on`, date)
- **Priority** (`priority_band`, select)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Customer Feedback Food record 1 · Hana Pham Nimbusworks · Nimbusworks · 1750.00
- Customer Feedback Food record 2 · Kenji Tan Nimbusworks · Nimbusworks · 1774.00
- Customer Feedback Food record 3 · Mei Pham Nimbusworks · Nimbusworks · 1798.00
- Customer Feedback Food record 4 · Sora Tan Nimbusworks · Nimbusworks · 1822.00

### Accounts · Customer Feedback Food

Table `b0090_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **House account** (`house_account`, bool)
- **Owner** (`owner_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Customer Feedback Food party 1 · Minh Pham Nimbusworks · Nimbusworks · 1761.00
- Customer Feedback Food party 2 · Aya Tan Nimbusworks · Nimbusworks · 1785.00
- Customer Feedback Food party 3 · Wei Pham Nimbusworks · Nimbusworks · 1809.00
- Customer Feedback Food party 4 · Haruto Tan Nimbusworks · Nimbusworks · 1833.00

### Money · Nimbusworks

Table `b0090_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Customer Feedback Food cash 1 · Linh Pham Nimbusworks · Nimbusworks · 1772.00
- Customer Feedback Food cash 2 · Jiwoo Tan Nimbusworks · Nimbusworks · 1796.00
- Customer Feedback Food cash 3 · An Pham Nimbusworks · Nimbusworks · 1820.00
- Customer Feedback Food cash 4 · Riku Tan Nimbusworks · Nimbusworks · 1844.00

### Crew · Manila

Table `b0090_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Review** (`review_on`, date)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Customer Feedback Food crew 1 · Hana Pham Nimbusworks · Nimbusworks · 1783.00
- Customer Feedback Food crew 2 · Kenji Tan Nimbusworks · Nimbusworks · 1807.00
- Customer Feedback Food crew 3 · Mei Pham Nimbusworks · Nimbusworks · 1831.00
- Customer Feedback Food crew 4 · Sora Tan Nimbusworks · Nimbusworks · 1855.00

### Suppliers · Customer Feedback Food

Table `b0090_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Customer Feedback Food supply 1 · Minh Pham Nimbusworks · Nimbusworks · 1794.00
- Customer Feedback Food supply 2 · Aya Tan Nimbusworks · Nimbusworks · 1818.00
- Customer Feedback Food supply 3 · Wei Pham Nimbusworks · Nimbusworks · 1842.00
- Customer Feedback Food supply 4 · Haruto Tan Nimbusworks · Nimbusworks · 1866.00

### Diary · Nimbusworks

Table `b0090_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Severity** (`severity`, select)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Customer Feedback Food diary 1 · Linh Pham Nimbusworks · Nimbusworks · 1805.00
- Customer Feedback Food diary 2 · Jiwoo Tan Nimbusworks · Nimbusworks · 1829.00
- Customer Feedback Food diary 3 · An Pham Nimbusworks · Nimbusworks · 1853.00
- Customer Feedback Food diary 4 · Riku Tan Nimbusworks · Nimbusworks · 1877.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Nimbusworks Owner | admin@example.com | password | Every book, settings, and users |
| Hana Pham Nimbusworks | manager@customer-feedback-food.test | password | Money, crew, and suppliers |
| Kenji Tan Nimbusworks | staff@customer-feedback-food.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Customer Feedback Food**. The first sample already there is “Customer Feedback Food record 1 · Hana Pham Nimbusworks · Nimbusworks”.
3. The lead checks **Money · Nimbusworks** and marks what was paid.
4. Crew changes go on **Crew · Manila**. Supplier changes go on **Suppliers · Customer Feedback Food**.
5. The day closes with a line on **Diary · Nimbusworks**.
6. Settings is where the owner changes the logo, the Philippines tax, or the PHP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Nimbusworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Nimbusworks uses it for the desk assistant: draft a reply, summarize **Diary · Nimbusworks**, or turn a restaurant note into a customer message in the language of Philippines.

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

Nimbusworks uses it when a PHP document has to print in the script Manila actually uses. An invoice prefix `NIMB-0090`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Customer Feedback Food stay readable in the local script. A post, a knowledge article, or a record title from **Customer Feedback Food** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Nimbusworks in Manila
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in PHP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Philippines and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

