# Goodsite — AI Builds My Website

Goodsite uses Laravel and MySQL to turn business links, owner notes, PDFs, and photos into an editable website. Gemini drafts the copy with Google Search grounding. Owners review source links and answer unresolved questions before publishing to `/s/{slug}`.

## Requirements

PHP 8.2+ with PDO MySQL, cURL, Fileinfo, Mbstring, OpenSSL, XML; Composer 2; MySQL 8+; Gemini API key.

## Local setup

```sh
cp .env.example .env
composer install
php artisan key:generate
# Create the website_builder database, or change DB_* in .env
php artisan migrate
php artisan serve
```

Open `http://127.0.0.1:8000`, register, then add a business with a link, note, or file. Put `GEMINI_API_KEY` in `.env`; it is read server-side and is never exposed in the browser or checked in.

## Flow and limitations

- Public links are fetched with timeouts and redirects disabled. Private or reserved IP addresses are rejected. Social sites may block reading; that becomes an owner question.
- Gemini reads PDFs and images inline, grounds web lookup with Google Search, and returns sections, questions, and source links. Laravel checks the response shape.
- The owner can edit JSON or regenerate one section. Drafts and published snapshots are separate.
- The owner must answer remaining questions before publish. Published photos are served through the public website route; uploaded source files otherwise stay private.
- Accepts PDF/JPG/PNG/WEBP; maximum 5 files, 10 MB per file, 13 MB combined.
- One public site template, no custom domains, billing, email verification, password reset mail, teams, or async queue. Link scraping is best-effort; do not use with sensitive documents.

See [DECISIONS.md](DECISIONS.md) and [DEMO.md](DEMO.md). A hosted demo recording still needs to be made after local setup.
