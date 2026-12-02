# Orchardworks

Orchardworks keeps Daily Sales Restaurant on one screen so a restaurant team in Sydney can see jobs, stock, and cash together.

![Dashboard of Orchardworks](docs/screenshots/dashboard.svg)

Daily Sales Restaurant is the restaurant desk Orchardworks runs in Sydney, Australia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in AUD. Tax is seeded as GST at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Orchardworks
- Admin at `/admin` with a dashboard that counts every book in AUD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ORCH-0091`
- Three roles: owner, lead, and floor
- Sample rows that name Orchardworks and are not the rows of another app
- Chat on the public site
- Australia profile: AUD, GST 10%, timezone Australia/Sydney, locale en_AU, address 191 George Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Orchardworks uses Daily Sales Restaurant to keep the day's work in Sydney: the main record, the people who pay, the money in AUD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ORCH-0091`

This copy is seeded for Australia (AUD, GST 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Orchardworks only.

## Books

### Daily Sales Restaurant

Table `b0091_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Opened** (`opened_on`, date)
- **Location** (`location_name`, string)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Daily Sales Restaurant record 1 · Elena Berg Orchardworks · Orchardworks · 1769.00
- Daily Sales Restaurant record 2 · Jonas Rossi Orchardworks · Orchardworks · 1793.00
- Daily Sales Restaurant record 3 · Ines Berg Orchardworks · Orchardworks · 1817.00
- Daily Sales Restaurant record 4 · Hugo Rossi Orchardworks · Orchardworks · 1841.00

### Accounts · Daily Sales Restaurant

Table `b0091_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **House account** (`house_account`, bool)
- **Opened** (`opened_on`, date)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Daily Sales Restaurant party 1 · Greta Berg Orchardworks · Orchardworks · 1780.00
- Daily Sales Restaurant party 2 · Luca Rossi Orchardworks · Orchardworks · 1804.00
- Daily Sales Restaurant party 3 · Freya Berg Orchardworks · Orchardworks · 1828.00
- Daily Sales Restaurant party 4 · Mateo Rossi Orchardworks · Orchardworks · 1852.00

### Money · Orchardworks

Table `b0091_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Daily Sales Restaurant cash 1 · Clara Berg Orchardworks · Orchardworks · 1791.00
- Daily Sales Restaurant cash 2 · Soren Rossi Orchardworks · Orchardworks · 1815.00
- Daily Sales Restaurant cash 3 · Petra Berg Orchardworks · Orchardworks · 1839.00
- Daily Sales Restaurant cash 4 · Nolan Rossi Orchardworks · Orchardworks · 1863.00

### Crew · Sydney

Table `b0091_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Daily Sales Restaurant crew 1 · Elena Berg Orchardworks · Orchardworks · 1802.00
- Daily Sales Restaurant crew 2 · Jonas Rossi Orchardworks · Orchardworks · 1826.00
- Daily Sales Restaurant crew 3 · Ines Berg Orchardworks · Orchardworks · 1850.00
- Daily Sales Restaurant crew 4 · Hugo Rossi Orchardworks · Orchardworks · 1874.00

### Suppliers · Daily Sales Restaurant

Table `b0091_supply`.

- **Supplier** (`supplier_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Daily Sales Restaurant supply 1 · Greta Berg Orchardworks · Orchardworks · 1813.00
- Daily Sales Restaurant supply 2 · Luca Rossi Orchardworks · Orchardworks · 1837.00
- Daily Sales Restaurant supply 3 · Freya Berg Orchardworks · Orchardworks · 1861.00
- Daily Sales Restaurant supply 4 · Mateo Rossi Orchardworks · Orchardworks · 1885.00

### Diary · Orchardworks

Table `b0091_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Daily Sales Restaurant diary 1 · Clara Berg Orchardworks · Orchardworks · 1824.00
- Daily Sales Restaurant diary 2 · Soren Rossi Orchardworks · Orchardworks · 1848.00
- Daily Sales Restaurant diary 3 · Petra Berg Orchardworks · Orchardworks · 1872.00
- Daily Sales Restaurant diary 4 · Nolan Rossi Orchardworks · Orchardworks · 1896.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Orchardworks Owner | admin@example.com | password | Every book, settings, and users |
| Elena Berg Orchardworks | manager@daily-sales-restaurant.test | password | Money, crew, and suppliers |
| Jonas Rossi Orchardworks | staff@daily-sales-restaurant.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Daily Sales Restaurant**. The first sample already there is “Daily Sales Restaurant record 1 · Elena Berg Orchardworks · Orchardworks”.
3. The lead checks **Money · Orchardworks** and marks what was paid.
4. Crew changes go on **Crew · Sydney**. Supplier changes go on **Suppliers · Daily Sales Restaurant**.
5. The day closes with a line on **Diary · Orchardworks**.
6. Settings is where the owner changes the logo, the Australia tax, or the AUD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Orchardworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Orchardworks uses it for the desk assistant: draft a reply, summarize **Diary · Orchardworks**, or turn a restaurant note into a customer message in the language of Australia.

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

Orchardworks uses it when a AUD document has to print in the script Sydney actually uses. An invoice prefix `ORCH-0091`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Daily Sales Restaurant stay readable in the local script. A post, a knowledge article, or a record title from **Daily Sales Restaurant** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Orchardworks in Sydney
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in AUD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Australia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

