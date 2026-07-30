# IT Support Chatbot

An AI-powered IT support system built with Laravel 12. Users can chat with the
assistant, which searches a Knowledge Base and FAQ database using semantic
embeddings (Gemini) and keyword fallback (Groq). When the AI cannot resolve an
issue it offers to escalate the conversation into a support ticket.

---

## Features

- **AI Chat** — RAG pipeline: Gemini embeddings → cosine similarity search → Gemini 2.0 Flash generation (Groq llama-3.3-70b fallback)
- **Knowledge Base** — admins author articles; published articles are auto-embedded for semantic search
- **FAQ Management** — categorised FAQs with semantic + keyword search
- **Ticket System** — users raise tickets; agents are assigned and manage status/priority
- **Three-role access** — Admin, IT Support Agent, End User
- **User Management** — admins create, edit, activate/deactivate accounts

---

## Tech Stack

| Layer | Technology |
|---|---|
| Framework | Laravel 12 (PHP 8.2+) |
| Frontend | Blade + Vite + Tailwind CSS |
| Database | MySQL / SQLite |
| AI — Generation | Google Gemini 2.0 Flash |
| AI — Embeddings | Google Gemini Embedding 2 |
| AI — Fallback | Groq (LLaMA 3.3 70B) |

---

## Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+
- A Gemini API key ([aistudio.google.com](https://aistudio.google.com))
- A Groq API key ([console.groq.com](https://console.groq.com))

### Installation

```bash
# 1. Install PHP dependencies
composer install

# 2. Copy environment file and generate app key
cp .env.example .env
php artisan key:generate

# 3. Configure your database and API keys in .env
#    GEMINI_API_KEY=...
#    GROQ_API_KEY=...

# 4. Run migrations
php artisan migrate

# 5. Install JS dependencies and start Vite
npm install
npm run dev
```

### Running

```bash
composer dev
```

This starts the Laravel dev server, queue worker, log viewer, and Vite concurrently.

---

## Environment Variables

| Variable | Description |
|---|---|
| `DB_CONNECTION` | Database driver (`mysql` or `sqlite`) |
| `GEMINI_API_KEY` | Google Gemini API key |
| `GROQ_API_KEY` | Groq API key |
| `QUEUE_CONNECTION` | Queue driver (`sync` for local, `database` for prod) |

---

## Testing

```bash
php artisan test
```

---

## License

MIT
