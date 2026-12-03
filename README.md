# Stonegate

Client Portal Professional at Stonegate is how a Dublin office opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Stonegate](docs/screenshots/dashboard.svg)

Client Portal Professional is the professional services desk Stonegate runs in Dublin, Ireland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Stonegate
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `STON-0612`
- Three roles: owner, lead, and floor
- Sample rows that name Stonegate and are not the rows of another app
- Chat on the public site
- Ireland profile: EUR, VAT 23%, timezone Europe/Dublin, locale en_IE, address 712 Grafton Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Stonegate uses Client Portal Professional to keep the day's work in Dublin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `STON-0612`

This copy is seeded for Ireland (EUR, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Stonegate only.

## Books

### Client Portal Professional

Table `b0612_record`.

- **Matter** (`matter_code`, string)
- **Client** (`client_name`, string)
- **Handler** (`handler_name`, string)
- **Balance** (`balance_due`, decimal)
- **External reference** (`external_ref`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Client Portal Professional record 1 · Elena Novak Stonegate · Stonegate · 2068.00
- Client Portal Professional record 2 · Jonas Vogel Stonegate · Stonegate · 2092.00
- Client Portal Professional record 3 · Ines Novak Stonegate · Stonegate · 2116.00
- Client Portal Professional record 4 · Hugo Vogel Stonegate · Stonegate · 2140.00

### Accounts · Client Portal Professional

Table `b0612_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Priority** (`priority_band`, select)
- **Channel** (`channel_name`, string)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Client Portal Professional party 1 · Greta Novak Stonegate · Stonegate · 2079.00
- Client Portal Professional party 2 · Luca Vogel Stonegate · Stonegate · 2103.00
- Client Portal Professional party 3 · Freya Novak Stonegate · Stonegate · 2127.00
- Client Portal Professional party 4 · Mateo Vogel Stonegate · Stonegate · 2151.00

### Money · Stonegate

Table `b0612_cash`.

- **Money record** (`money_title`, string)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Client Portal Professional cash 1 · Clara Novak Stonegate · Stonegate · 2090.00
- Client Portal Professional cash 2 · Soren Vogel Stonegate · Stonegate · 2114.00
- Client Portal Professional cash 3 · Petra Novak Stonegate · Stonegate · 2138.00
- Client Portal Professional cash 4 · Nolan Vogel Stonegate · Stonegate · 2162.00

### Crew · Dublin

Table `b0612_crew`.

- **Person** (`crew_name`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Client Portal Professional crew 1 · Elena Novak Stonegate · Stonegate · 2101.00
- Client Portal Professional crew 2 · Jonas Vogel Stonegate · Stonegate · 2125.00
- Client Portal Professional crew 3 · Ines Novak Stonegate · Stonegate · 2149.00
- Client Portal Professional crew 4 · Hugo Vogel Stonegate · Stonegate · 2173.00

### Suppliers · Client Portal Professional

Table `b0612_supply`.

- **Supplier** (`supplier_name`, string)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Client Portal Professional supply 1 · Greta Novak Stonegate · Stonegate · 2112.00
- Client Portal Professional supply 2 · Luca Vogel Stonegate · Stonegate · 2136.00
- Client Portal Professional supply 3 · Freya Novak Stonegate · Stonegate · 2160.00
- Client Portal Professional supply 4 · Mateo Vogel Stonegate · Stonegate · 2184.00

### Diary · Stonegate

Table `b0612_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Client Portal Professional diary 1 · Clara Novak Stonegate · Stonegate · 2123.00
- Client Portal Professional diary 2 · Soren Vogel Stonegate · Stonegate · 2147.00
- Client Portal Professional diary 3 · Petra Novak Stonegate · Stonegate · 2171.00
- Client Portal Professional diary 4 · Nolan Vogel Stonegate · Stonegate · 2195.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Stonegate Owner | admin@example.com | password | Every book, settings, and users |
| Elena Novak Stonegate | manager@client-portal-professional.test | password | Money, crew, and suppliers |
| Jonas Vogel Stonegate | staff@client-portal-professional.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Client Portal Professional**. The first sample already there is “Client Portal Professional record 1 · Elena Novak Stonegate · Stonegate”.
3. The lead checks **Money · Stonegate** and marks what was paid.
4. Crew changes go on **Crew · Dublin**. Supplier changes go on **Suppliers · Client Portal Professional**.
5. The day closes with a line on **Diary · Stonegate**.
6. Settings is where the owner changes the logo, the Ireland tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Stonegate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Stonegate uses it for the desk assistant: draft a reply, summarize **Diary · Stonegate**, or turn a professional services note into a customer message in the language of Ireland.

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

Stonegate uses it when a EUR document has to print in the script Dublin actually uses. An invoice prefix `STON-0612`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Client Portal Professional stay readable in the local script. A post, a knowledge article, or a record title from **Client Portal Professional** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Stonegate in Dublin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ireland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

