# Sample API Requests

All examples use `http://localhost:8000` as the base URL. Replace `YOUR_TOKEN` with the token from the login response.

## Authentication

### Login

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "demo@example.com",
    "password": "password"
  }'
```

**Response:**
```json
{
  "data": {
    "token": "1|abc123...",
    "user": {
      "id": 1,
      "name": "Demo User",
      "email": "demo@example.com"
    }
  }
}
```

---

## Tools

### SEO Meta Generator

```bash
curl -X POST http://localhost:8000/api/tools/seo-meta \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "product_name": "Wireless Bluetooth Headphones",
    "product_description": "Noise-cancelling over-ear headphones with 30h battery life and USB-C fast charging. Premium drivers for studio-quality sound.",
    "target_keywords": ["wireless headphones", "bluetooth", "noise cancelling"],
    "language": "en"
  }'
```

**Response:**
```json
{
  "data": {
    "meta_title": "Wireless Bluetooth Headphones | 30h Battery",
    "meta_description": "Premium noise-cancelling over-ear headphones with 30-hour battery life and USB-C fast charging.",
    "og_title": "Wireless Bluetooth Headphones",
    "og_description": "Experience studio-quality sound with 30h battery life.",
    "keywords": ["wireless headphones", "bluetooth headphones", "noise cancelling"],
    "h1_suggestion": "Premium Wireless Bluetooth Headphones with Noise Cancellation"
  },
  "usage": { "tokens_used": 245, "model": "gpt-4o-mini" }
}
```

### Social Post Generator

```bash
curl -X POST http://localhost:8000/api/tools/social-post \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "topic": "Launch of our new eco-friendly water bottle",
    "tone": "professional",
    "platforms": ["twitter", "linkedin", "instagram"],
    "language": "en"
  }'
```

**Response:**
```json
{
  "data": {
    "twitter": {
      "text": "Introducing our new eco-friendly water bottle...",
      "hashtags": ["#Sustainability", "#EcoFriendly"],
      "char_count": 180
    },
    "linkedin": {
      "text": "We are excited to announce the launch of our latest innovation...",
      "hashtags": ["#Sustainability", "#Innovation"]
    },
    "instagram": {
      "caption": "Say hello to your new favorite water bottle...",
      "hashtags": ["#EcoFriendly", "#Sustainable", "#WaterBottle"]
    }
  },
  "usage": { "tokens_used": 380, "model": "gpt-4o-mini" }
}
```

**Tone options:** `professional`, `casual`, `humorous`, `inspirational`

**Platform options:** `twitter`, `linkedin`, `instagram`

### Text Summarizer

```bash
curl -X POST http://localhost:8000/api/tools/summarize \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "text": "Artificial intelligence has transformed the way businesses operate across virtually every industry. From healthcare to finance, AI-powered tools are automating routine tasks, providing deeper insights from data, and enabling new capabilities that were previously impossible. In healthcare, AI algorithms can now detect diseases from medical images with accuracy rivaling that of experienced physicians. In finance, machine learning models analyze market patterns to make split-second trading decisions. The retail sector uses AI for personalized recommendations, inventory management, and demand forecasting. Manufacturing has embraced AI for quality control, predictive maintenance, and supply chain optimization.",
    "style": "bullets",
    "max_length": 100,
    "language": "en"
  }'
```

**Response:**
```json
{
  "data": {
    "summary": "- AI is transforming business operations across all industries\n- Healthcare: AI detects diseases from medical images with physician-level accuracy\n- Finance: ML models analyze market patterns for automated trading\n- Retail: AI enables personalized recommendations and demand forecasting\n- Manufacturing: AI handles quality control and predictive maintenance",
    "word_count": 45,
    "original_word_count": 112,
    "compression_ratio": "2:1"
  },
  "usage": { "tokens_used": 520, "model": "gpt-4o-mini" }
}
```

**Style options:** `bullets`, `paragraph`, `one-liner`

### Translator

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

**Response:**
```json
{
  "data": {
    "translated_text": "Dzien dobry, w czym moge Panstwu pomoc?",
    "detected_source_language": "en",
    "target_language": "pl"
  },
  "usage": { "tokens_used": 85, "model": "gpt-4o-mini" }
}
```

**Formality options:** `formal`, `informal`

### Email Copy Generator

```bash
curl -X POST http://localhost:8000/api/tools/email-copy \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "purpose": "follow_up",
    "business_name": "TechGadgets Store",
    "context": "Customer purchased headphones 7 days ago",
    "tone": "friendly",
    "language": "en"
  }'
```

**Response:**
```json
{
  "data": {
    "subject_line": "How are you enjoying your new headphones?",
    "preview_text": "We'd love to hear about your experience...",
    "body_html": "<p>Hi there!</p><p>It's been a week since your headphones arrived...</p>",
    "body_text": "Hi there!\n\nIt's been a week since your headphones arrived..."
  },
  "usage": { "tokens_used": 310, "model": "gpt-4o-mini" }
}
```

**Purpose options:** `welcome`, `follow_up`, `promotion`, `abandoned_cart`, `feedback`

**Tone options:** `professional`, `friendly`, `formal`, `casual`

---

## Usage Tracking

### Aggregate Stats

```bash
curl http://localhost:8000/api/usage \
  -H "Authorization: Bearer YOUR_TOKEN"
```

**Response:**
```json
{
  "data": {
    "total_requests": 42,
    "total_tokens": 12580
  }
}
```

### Request History (Paginated)

```bash
curl "http://localhost:8000/api/usage/history?page=1" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

**Response:**
```json
{
  "current_page": 1,
  "data": [
    {
      "id": 42,
      "user_id": 1,
      "endpoint": "seo-meta",
      "tokens_used": 245,
      "model_used": "gpt-4o-mini",
      "processing_time_ms": 1250,
      "created_at": "2025-01-15T10:30:00.000000Z"
    }
  ],
  "per_page": 20,
  "total": 42
}
```

---

## Error Responses

### Validation Error (422)

```json
{
  "message": "The target language field is required.",
  "errors": {
    "target_language": ["The target language field is required."]
  }
}
```

### Unauthenticated (401)

```json
{
  "message": "Unauthenticated."
}
```

### Rate Limited (429)

```json
{
  "message": "Too Many Attempts."
}
```
