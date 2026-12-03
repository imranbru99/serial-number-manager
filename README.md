# Stoneforge

Serial Number Manager at Stoneforge is how a Cairo plant opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Stoneforge](docs/screenshots/dashboard.svg)

Serial Number Manager is the manufacturing desk Stoneforge runs in Cairo, Egypt. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EGP. Tax is seeded as VAT at 14%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Stoneforge
- Admin at `/admin` with a dashboard that counts every book in EGP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `STON-0212`
- Three roles: owner, lead, and floor
- Sample rows that name Stoneforge and are not the rows of another app
- Chat on the public site
- Egypt profile: EGP, VAT 14%, timezone Africa/Cairo, locale ar_EG, address 312 Talaat Harb
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Stoneforge uses Serial Number Manager to keep the day's work in Cairo: the main record, the people who pay, the money in EGP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `STON-0212`

This copy is seeded for Egypt (EGP, VAT 14%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Stoneforge only.

## Books

### Serial Number Manager

Table `b0212_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Opened** (`opened_on`, date)
- **Amount** (`money_amount`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Serial Number Manager record 1 · Omar Farouk Stoneforge · Stoneforge · 4068.00
- Serial Number Manager record 2 · Layla Rahal Stoneforge · Stoneforge · 4092.00
- Serial Number Manager record 3 · Hassan Farouk Stoneforge · Stoneforge · 4116.00
- Serial Number Manager record 4 · Yara Rahal Stoneforge · Stoneforge · 4140.00

### Accounts · Serial Number Manager

Table `b0212_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Due** (`due_on`, date)
- **Handler** (`handler_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Serial Number Manager party 1 · Karim Farouk Stoneforge · Stoneforge · 4079.00
- Serial Number Manager party 2 · Hiba Rahal Stoneforge · Stoneforge · 4103.00
- Serial Number Manager party 3 · Samir Farouk Stoneforge · Stoneforge · 4127.00
- Serial Number Manager party 4 · Dina Rahal Stoneforge · Stoneforge · 4151.00

### Money · Stoneforge

Table `b0212_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Serial Number Manager cash 1 · Rashid Farouk Stoneforge · Stoneforge · 4090.00
- Serial Number Manager cash 2 · Salma Rahal Stoneforge · Stoneforge · 4114.00
- Serial Number Manager cash 3 · Farid Farouk Stoneforge · Stoneforge · 4138.00
- Serial Number Manager cash 4 · Amira Rahal Stoneforge · Stoneforge · 4162.00

### Crew · Cairo

Table `b0212_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Serial Number Manager crew 1 · Omar Farouk Stoneforge · Stoneforge · 4101.00
- Serial Number Manager crew 2 · Layla Rahal Stoneforge · Stoneforge · 4125.00
- Serial Number Manager crew 3 · Hassan Farouk Stoneforge · Stoneforge · 4149.00
- Serial Number Manager crew 4 · Yara Rahal Stoneforge · Stoneforge · 4173.00

### Suppliers · Serial Number Manager

Table `b0212_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Serial Number Manager supply 1 · Karim Farouk Stoneforge · Stoneforge · 4112.00
- Serial Number Manager supply 2 · Hiba Rahal Stoneforge · Stoneforge · 4136.00
- Serial Number Manager supply 3 · Samir Farouk Stoneforge · Stoneforge · 4160.00
- Serial Number Manager supply 4 · Dina Rahal Stoneforge · Stoneforge · 4184.00

### Diary · Stoneforge

Table `b0212_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Minutes** (`minutes_spent`, int)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Serial Number Manager diary 1 · Rashid Farouk Stoneforge · Stoneforge · 4123.00
- Serial Number Manager diary 2 · Salma Rahal Stoneforge · Stoneforge · 4147.00
- Serial Number Manager diary 3 · Farid Farouk Stoneforge · Stoneforge · 4171.00
- Serial Number Manager diary 4 · Amira Rahal Stoneforge · Stoneforge · 4195.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Stoneforge Owner | admin@example.com | password | Every book, settings, and users |
| Omar Farouk Stoneforge | manager@serial-number-manager.test | password | Money, crew, and suppliers |
| Layla Rahal Stoneforge | staff@serial-number-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Serial Number Manager**. The first sample already there is “Serial Number Manager record 1 · Omar Farouk Stoneforge · Stoneforge”.
3. The lead checks **Money · Stoneforge** and marks what was paid.
4. Crew changes go on **Crew · Cairo**. Supplier changes go on **Suppliers · Serial Number Manager**.
5. The day closes with a line on **Diary · Stoneforge**.
6. Settings is where the owner changes the logo, the Egypt tax, or the EGP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Stoneforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Stoneforge uses it for the desk assistant: draft a reply, summarize **Diary · Stoneforge**, or turn a manufacturing note into a customer message in the language of Egypt.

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

Stoneforge uses it when a EGP document has to print in the script Cairo actually uses. An invoice prefix `STON-0212`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Serial Number Manager stay readable in the local script. A post, a knowledge article, or a record title from **Serial Number Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Stoneforge in Cairo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in EGP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Egypt and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

