# AI Content Toolkit API

A collection of AI-powered content generation tools exposed as a clean REST API.
Built with Laravel 11 and OpenAI GPT-4o-mini.

![Laravel](https://img.shields.io/badge/Laravel-11-red)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue)
![License](https://img.shields.io/badge/license-MIT-green)

## What It Does

Five ready-to-use AI tools for businesses, accessible via simple API calls:

| Tool | Endpoint | Use Case |
|------|----------|----------|
| **SEO Meta** | `POST /api/tools/seo-meta` | Generate meta tags for product pages |
| **Social Posts** | `POST /api/tools/social-post` | Create platform-specific social content |
| **Summarizer** | `POST /api/tools/summarize` | Condense long texts into key points |
| **Translator** | `POST /api/tools/translate` | Translate with tone control |
| **Email Copy** | `POST /api/tools/email-copy` | Generate marketing emails |

## Quick Start

### With Docker

```bash
git clone <repo-url> ai-content-toolkit
cd ai-content-toolkit
cp .env.example .env
# Add your OPENAI_API_KEY to .env
docker compose up -d
```

### Without Docker

```bash
git clone <repo-url> ai-content-toolkit
cd ai-content-toolkit
composer install
cp .env.example .env
# Add your OPENAI_API_KEY to .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

### Get Your Token

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email": "demo@example.com", "password": "password"}'
```

## API Examples

### Generate SEO Meta Tags

```bash
curl -X POST http://localhost:8000/api/tools/seo-meta \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "product_name": "Wireless Bluetooth Headphones",
    "product_description": "Premium noise-cancelling over-ear headphones with 30h battery life and USB-C charging."
  }'
```

```json
{
  "data": {
    "meta_title": "Wireless Bluetooth Headphones | 30h Battery",
    "meta_description": "Premium noise-cancelling over-ear headphones with 30-hour battery life and USB-C fast charging. Experience studio-quality sound anywhere.",
    "og_title": "Wireless Bluetooth Headphones",
    "og_description": "Premium noise-cancelling headphones with 30h battery life.",
    "keywords": ["wireless headphones", "bluetooth headphones", "noise cancelling"],
    "h1_suggestion": "Premium Wireless Bluetooth Headphones with Noise Cancellation"
  },
  "usage": { "tokens_used": 245, "model": "gpt-4o-mini" }
}
```

### Generate Social Media Posts

```bash
curl -X POST http://localhost:8000/api/tools/social-post \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "topic": "Launch of our new eco-friendly water bottle",
    "tone": "professional",
    "platforms": ["twitter", "linkedin"],
    "language": "en"
  }'
```

### Summarize Text

```bash
curl -X POST http://localhost:8000/api/tools/summarize \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "text": "Your long article text here...",
    "style": "bullets",
    "max_length": 100
  }'
```

### Translate Text

```bash
curl -X POST http://localhost:8000/api/tools/translate \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "text": "Hello, how can I help you today?",
    "target_language": "pl",
    "formality": "formal"
  }'
```

### Generate Email Copy

```bash
curl -X POST http://localhost:8000/api/tools/email-copy \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "purpose": "follow_up",
    "business_name": "TechGadgets Store",
    "context": "Customer purchased headphones 7 days ago",
    "tone": "friendly"
  }'
```

## Usage Tracking

Every API call is logged. Check your usage:

```bash
# Aggregate stats
curl http://localhost:8000/api/usage \
  -H "Authorization: Bearer YOUR_TOKEN"

# Detailed history
curl http://localhost:8000/api/usage/history \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## Architecture

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php        # Login endpoint
│   │   ├── ToolController.php        # All 5 tool endpoints
│   │   └── UsageController.php       # Usage stats & history
│   ├── Requests/                     # Form Request per tool
│   └── Middleware/
│       └── LogApiUsage.php           # Automatic usage logging
├── Models/
│   ├── User.php
│   └── ApiUsageLog.php
└── Services/
    ├── OpenAIService.php             # HTTP Client wrapper for OpenAI
    ├── AIResponse.php                # Response value object
    └── Tools/
        ├── SeoMetaTool.php           # Builds prompt, parses response
        ├── SocialPostTool.php
        ├── SummarizeTool.php
        ├── TranslateTool.php
        └── EmailCopyTool.php
```

- **Service Layer**: Each tool is a separate service class that builds prompts and parses structured responses
- **Single OpenAI wrapper**: All tools use one `OpenAIService` that talks to OpenAI via Laravel HTTP Client
- **Request validation**: Dedicated Form Request for each tool with strict enum/type validation
- **Usage middleware**: Automatic logging of all tool API calls (tokens, model, processing time)
- **Rate limiting**: 60 req/min global, 20 req/min per tool endpoint

## Testing

```bash
php artisan test
```

6 feature tests with mocked OpenAI responses:
- Response structure validation
- Platform selection handling
- Input validation (required fields)
- Authentication enforcement
- Usage log creation
- Rate limit enforcement

## Environment Variables

| Variable | Description | Default |
|---|---|---|
| `OPENAI_API_KEY` | Your OpenAI API key | — |
| `OPENAI_MODEL` | Model to use | `gpt-4o-mini` |

## License

MIT
