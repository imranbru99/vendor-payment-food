# Fielddesk

Vendor Payment Food at Fielddesk is how a Paris kitchen opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Fielddesk](docs/screenshots/dashboard.svg)

Vendor Payment Food is the restaurant desk Fielddesk runs in Paris, France. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as TVA at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Fielddesk
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `FIEL-0108`
- Three roles: owner, lead, and floor
- Sample rows that name Fielddesk and are not the rows of another app
- Chat on the public site
- France profile: EUR, TVA 20%, timezone Europe/Paris, locale fr_FR, address 208 Rue de Rivoli
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Fielddesk uses Vendor Payment Food to keep the day's work in Paris: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, TVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `FIEL-0108`

This copy is seeded for France (EUR, TVA 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Fielddesk only.

## Books

### Vendor Payment Food

Table `b0108_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Priority** (`priority_band`, select)
- **Tax** (`tax_amount`, decimal)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Vendor Payment Food record 1 · Elena Lind Fielddesk · Fielddesk · 2092.00
- Vendor Payment Food record 2 · Jonas Keller Fielddesk · Fielddesk · 2116.00
- Vendor Payment Food record 3 · Ines Lind Fielddesk · Fielddesk · 2140.00
- Vendor Payment Food record 4 · Hugo Keller Fielddesk · Fielddesk · 2164.00

### Accounts · Vendor Payment Food

Table `b0108_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Guest note** (`guest_note`, text)
- **Credit ok** (`credit_ok`, bool)
- **Reference** (`reference_code`, string)

Sample rows already loaded:

- Vendor Payment Food party 1 · Greta Lind Fielddesk · Fielddesk · 2103.00
- Vendor Payment Food party 2 · Luca Keller Fielddesk · Fielddesk · 2127.00
- Vendor Payment Food party 3 · Freya Lind Fielddesk · Fielddesk · 2151.00
- Vendor Payment Food party 4 · Mateo Keller Fielddesk · Fielddesk · 2175.00

### Money · Fielddesk

Table `b0108_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Vendor Payment Food cash 1 · Clara Lind Fielddesk · Fielddesk · 2114.00
- Vendor Payment Food cash 2 · Soren Keller Fielddesk · Fielddesk · 2138.00
- Vendor Payment Food cash 3 · Petra Lind Fielddesk · Fielddesk · 2162.00
- Vendor Payment Food cash 4 · Nolan Keller Fielddesk · Fielddesk · 2186.00

### Crew · Paris

Table `b0108_crew`.

- **Person** (`crew_name`, string)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)

Sample rows already loaded:

- Vendor Payment Food crew 1 · Elena Lind Fielddesk · Fielddesk · 2125.00
- Vendor Payment Food crew 2 · Jonas Keller Fielddesk · Fielddesk · 2149.00
- Vendor Payment Food crew 3 · Ines Lind Fielddesk · Fielddesk · 2173.00
- Vendor Payment Food crew 4 · Hugo Keller Fielddesk · Fielddesk · 2197.00

### Suppliers · Vendor Payment Food

Table `b0108_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Vendor Payment Food supply 1 · Greta Lind Fielddesk · Fielddesk · 2136.00
- Vendor Payment Food supply 2 · Luca Keller Fielddesk · Fielddesk · 2160.00
- Vendor Payment Food supply 3 · Freya Lind Fielddesk · Fielddesk · 2184.00
- Vendor Payment Food supply 4 · Mateo Keller Fielddesk · Fielddesk · 2208.00

### Diary · Fielddesk

Table `b0108_diary`.

- **Entry** (`entry_title`, string)
- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Vendor Payment Food diary 1 · Clara Lind Fielddesk · Fielddesk · 2147.00
- Vendor Payment Food diary 2 · Soren Keller Fielddesk · Fielddesk · 2171.00
- Vendor Payment Food diary 3 · Petra Lind Fielddesk · Fielddesk · 2195.00
- Vendor Payment Food diary 4 · Nolan Keller Fielddesk · Fielddesk · 2219.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Fielddesk Owner | admin@example.com | password | Every book, settings, and users |
| Elena Lind Fielddesk | manager@vendor-payment-food.test | password | Money, crew, and suppliers |
| Jonas Keller Fielddesk | staff@vendor-payment-food.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Vendor Payment Food**. The first sample already there is “Vendor Payment Food record 1 · Elena Lind Fielddesk · Fielddesk”.
3. The lead checks **Money · Fielddesk** and marks what was paid.
4. Crew changes go on **Crew · Paris**. Supplier changes go on **Suppliers · Vendor Payment Food**.
5. The day closes with a line on **Diary · Fielddesk**.
6. Settings is where the owner changes the logo, the France tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Fielddesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Fielddesk uses it for the desk assistant: draft a reply, summarize **Diary · Fielddesk**, or turn a restaurant note into a customer message in the language of France.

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

Fielddesk uses it when a EUR document has to print in the script Paris actually uses. An invoice prefix `FIEL-0108`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Vendor Payment Food stay readable in the local script. A post, a knowledge article, or a record title from **Vendor Payment Food** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Fielddesk in Paris
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for France and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

