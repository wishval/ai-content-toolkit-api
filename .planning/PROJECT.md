# AI Content Toolkit API

## What This Is

A Laravel 11 REST API that bundles five AI-powered content generation tools (SEO meta, social posts, summarizer, translator, email copy) behind a clean, authenticated interface. Built as a portfolio piece to demonstrate rapid AI integration skills to Upwork clients.

## Core Value

Each API endpoint solves one concrete content task using OpenAI — simple to call, structured JSON output, ready to integrate into any frontend or workflow.

## Requirements

### Validated

(None yet — ship to validate)

### Active

- [ ] User registration and login with Laravel Sanctum tokens
- [ ] SEO Meta Generator endpoint (title, description, OG tags, keywords, H1 suggestion)
- [ ] Social Post Generator endpoint (Twitter, LinkedIn, Instagram with tone control)
- [ ] Text Summarizer endpoint (bullets, paragraph, one-liner styles)
- [ ] Translator endpoint (auto-detect source, formality control)
- [ ] Email Copy Generator endpoint (welcome, follow-up, promotion, abandoned cart, feedback)
- [ ] Consistent JSON response format: `{ "data": {...}, "usage": {...} }`
- [ ] Usage tracking — log every API call to DB (tokens, model, payload, processing time)
- [ ] Usage statistics endpoint (total requests, tokens used)
- [ ] Usage history endpoint with pagination
- [ ] Rate limiting (60 req/min global, 20 req/min per tool per user)
- [ ] Strict request validation with dedicated Form Requests
- [ ] Minimum 6 tests with mocked OpenAI responses
- [ ] README.md with badges, curl examples, architecture overview
- [ ] SAMPLE_REQUESTS.md with curl examples for every endpoint

### Out of Scope

- Frontend / UI — API only, this is a backend demo
- OAuth / social login — email/password sufficient for portfolio
- Paid plans / billing — no real users expected
- Image generation / DALL-E — text tools only
- Websocket / streaming responses — simple request/response
- Docker / deployment config — local dev only
- openai-php/client package — use Laravel HTTP Client directly to show raw API understanding

## Context

- Portfolio project targeting Upwork freelance clients
- Demonstrates: Laravel API design, OpenAI integration, clean architecture, testing
- Uses GPT-4o-mini for cost efficiency (sufficient for text tasks)
- No real users expected — quality of code matters more than scale
- SQLite for simplicity (no external DB dependencies)

## Constraints

- **Tech stack**: PHP 8.2+, Laravel 11, SQLite, Laravel Sanctum
- **AI model**: GPT-4o-mini via direct HTTP calls (no SDK packages)
- **Architecture**: Simple service layer — not enterprise, but clean
- **Budget**: Minimal OpenAI spend (GPT-4o-mini is cheap)

## Key Decisions

| Decision | Rationale | Outcome |
|----------|-----------|---------|
| GPT-4o-mini over GPT-4o | Cost efficiency, sufficient for text generation tasks | — Pending |
| Laravel HTTP Client over openai-php/client | Shows direct API understanding to potential clients | — Pending |
| Single ToolController over separate controllers | 5 tools is small enough, keeps routing simple | — Pending |
| SQLite over MySQL/Postgres | Zero-config for portfolio demo, easy to clone and run | — Pending |
| Middleware-based usage logging | Automatic, doesn't pollute tool logic | — Pending |

---
*Last updated: 2026-02-20 after initialization*
