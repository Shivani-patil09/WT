# Task API (p35)

Minimal Node + Express task management API with in-memory storage.

## Quick Start
```bash
cd d:\wt_projects\p35
npm install
node app.js
# API running on http://localhost:3003
```

## Endpoints
- `GET /tasks` — List all tasks
- `GET /tasks/:id` — Get single task
- `POST /tasks` — Create task (requires `title`; optional `description`)
- `PUT /tasks/:id` — Update task fields (title, description, status)
- `PATCH /tasks/:id/complete` — Mark task as completed
- `DELETE /tasks/:id` — Delete task

## Test Examples
```bash
# Create a task
curl -X POST http://localhost:3003/tasks \
  -H "Content-Type: application/json" \
  -d '{"title":"Buy groceries","description":"Milk, eggs, bread"}'

# List tasks
curl http://localhost:3003/tasks

# Mark task 1 as completed
curl -X PATCH http://localhost:3003/tasks/1/complete

# Update task 1
curl -X PUT http://localhost:3003/tasks/1 \
  -H "Content-Type: application/json" \
  -d '{"status":"in-progress"}'
```

## Notes
- In-memory storage (resets on restart).
- No database required.
- Task statuses: `pending`, `in-progress`, `completed`.
