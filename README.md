# Quarryloft

Quarryloft's Multi Garage Manager is the automotive record: a customer, a job, a price, and the person who did the work.

![Dashboard of Quarryloft](docs/screenshots/dashboard.svg)

Multi Garage Manager is the automotive desk Quarryloft runs in Toronto, Canada. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CAD. Tax is seeded as HST at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quarryloft
- Admin at `/admin` with a dashboard that counts every book in CAD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUAR-0743`
- Three roles: owner, lead, and floor
- Sample rows that name Quarryloft and are not the rows of another app
- Chat on the public site
- Canada profile: CAD, HST 13%, timezone America/Toronto, locale en_CA, address 843 Queen Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quarryloft uses Multi Garage Manager to keep the day's work in Toronto: the main record, the people who pay, the money in CAD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, HST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUAR-0743`

This copy is seeded for Canada (CAD, HST 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quarryloft only.

## Books

### Multi Garage Manager

Table `b0743_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Due** (`due_on`, date)
- **Priority** (`priority_band`, select)
- **Amount** (`money_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Multi Garage Manager record 1 · Mateo Ibarra Quarryloft · Quarryloft · 4557.00
- Multi Garage Manager record 2 · Sofia Fernandes Quarryloft · Quarryloft · 4581.00
- Multi Garage Manager record 3 · Camila Ibarra Quarryloft · Quarryloft · 4605.00
- Multi Garage Manager record 4 · Andre Fernandes Quarryloft · Quarryloft · 4629.00

### Accounts · Multi Garage Manager

Table `b0743_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Due** (`due_on`, date)
- **Channel** (`channel_name`, string)
- **Balance** (`balance_due`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Multi Garage Manager party 1 · Lucia Ibarra Quarryloft · Quarryloft · 4568.00
- Multi Garage Manager party 2 · Diego Fernandes Quarryloft · Quarryloft · 4592.00
- Multi Garage Manager party 3 · Valentina Ibarra Quarryloft · Quarryloft · 4616.00
- Multi Garage Manager party 4 · Noah Fernandes Quarryloft · Quarryloft · 4640.00

### Money · Quarryloft

Table `b0743_cash`.

- **Payer** (`payer_name`, string)
- **Paid** (`paid_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Multi Garage Manager cash 1 · Isabella Ibarra Quarryloft · Quarryloft · 4579.00
- Multi Garage Manager cash 2 · Leo Fernandes Quarryloft · Quarryloft · 4603.00
- Multi Garage Manager cash 3 · Maya Ibarra Quarryloft · Quarryloft · 4627.00
- Multi Garage Manager cash 4 · Owen Fernandes Quarryloft · Quarryloft · 4651.00

### Crew · Toronto

Table `b0743_crew`.

- **Role title** (`role_title`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Multi Garage Manager crew 1 · Mateo Ibarra Quarryloft · Quarryloft · 4590.00
- Multi Garage Manager crew 2 · Sofia Fernandes Quarryloft · Quarryloft · 4614.00
- Multi Garage Manager crew 3 · Camila Ibarra Quarryloft · Quarryloft · 4638.00
- Multi Garage Manager crew 4 · Andre Fernandes Quarryloft · Quarryloft · 4662.00

### Suppliers · Multi Garage Manager

Table `b0743_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Supplier contact** (`contact_name`, string)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Multi Garage Manager supply 1 · Lucia Ibarra Quarryloft · Quarryloft · 4601.00
- Multi Garage Manager supply 2 · Diego Fernandes Quarryloft · Quarryloft · 4625.00
- Multi Garage Manager supply 3 · Valentina Ibarra Quarryloft · Quarryloft · 4649.00
- Multi Garage Manager supply 4 · Noah Fernandes Quarryloft · Quarryloft · 4673.00

### Diary · Quarryloft

Table `b0743_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Multi Garage Manager diary 1 · Isabella Ibarra Quarryloft · Quarryloft · 4612.00
- Multi Garage Manager diary 2 · Leo Fernandes Quarryloft · Quarryloft · 4636.00
- Multi Garage Manager diary 3 · Maya Ibarra Quarryloft · Quarryloft · 4660.00
- Multi Garage Manager diary 4 · Owen Fernandes Quarryloft · Quarryloft · 4684.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quarryloft Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Ibarra Quarryloft | manager@multi-garage-manager.test | password | Money, crew, and suppliers |
| Sofia Fernandes Quarryloft | staff@multi-garage-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Multi Garage Manager**. The first sample already there is “Multi Garage Manager record 1 · Mateo Ibarra Quarryloft · Quarryloft”.
3. The lead checks **Money · Quarryloft** and marks what was paid.
4. Crew changes go on **Crew · Toronto**. Supplier changes go on **Suppliers · Multi Garage Manager**.
5. The day closes with a line on **Diary · Quarryloft**.
6. Settings is where the owner changes the logo, the Canada tax, or the CAD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quarryloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quarryloft uses it for the desk assistant: draft a reply, summarize **Diary · Quarryloft**, or turn a automotive note into a customer message in the language of Canada.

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

Quarryloft uses it when a CAD document has to print in the script Toronto actually uses. An invoice prefix `QUAR-0743`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Multi Garage Manager stay readable in the local script. A post, a knowledge article, or a record title from **Multi Garage Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quarryloft in Toronto
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in CAD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Canada and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

