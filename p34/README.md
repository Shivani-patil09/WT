# Blog API (p34)

Minimal Node + Express blog API with in-memory storage.

## Quick Start
```bash
cd d:\wt_projects\p34
npm install
node app.js
# API running on http://localhost:3002
```

## Endpoints
- `GET /posts` — List all posts
- `GET /posts/:id` — Get single post
- `POST /posts` — Create post (requires `title`, `content`; optional `author`)
- `PUT /posts/:id` — Update post
- `DELETE /posts/:id` — Delete post

## Test Examples
```bash
# Create a post
curl -X POST http://localhost:3002/posts \
  -H "Content-Type: application/json" \
  -d '{"title":"Hello","content":"World","author":"Alice"}'

# Get all posts
curl http://localhost:3002/posts

# Get post 1
curl http://localhost:3002/posts/1
```

## Notes
- In-memory storage (resets on restart).
- No database required.
