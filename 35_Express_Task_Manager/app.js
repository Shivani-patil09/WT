const express = require("express");
const app = express();
app.use(express.json());

let tasks = [];
let nextId = 1;

app.get("/tasks", (req, res) => res.json(tasks));

app.get("/tasks/:id", (req, res) => {
  const task = tasks.find(t => t.id === parseInt(req.params.id));
  task ? res.json(task) : res.status(404).json({ error: "Not found" });
});

app.post("/tasks", (req, res) => {
  const { title, description } = req.body;
  if (!title) return res.status(400).json({ error: "title required" });
  const task = { id: nextId++, title, description: description || "", status: "pending", createdAt: new Date() };
  tasks.push(task);
  res.status(201).json(task);
});

app.put("/tasks/:id", (req, res) => {
  const task = tasks.find(t => t.id === parseInt(req.params.id));
  if (!task) return res.status(404).json({ error: "Not found" });
  if (req.body.status) task.status = req.body.status;
  if (req.body.title) task.title = req.body.title;
  if (req.body.description !== undefined) task.description = req.body.description;
  res.json(task);
});

app.patch("/tasks/:id/complete", (req, res) => {
  const task = tasks.find(t => t.id === parseInt(req.params.id));
  if (!task) return res.status(404).json({ error: "Not found" });
  task.status = "completed";
  res.json(task);
});

app.delete("/tasks/:id", (req, res) => {
  const idx = tasks.findIndex(t => t.id === parseInt(req.params.id));
  if (idx === -1) return res.status(404).json({ error: "Not found" });
  tasks.splice(idx, 1);
  res.json({ message: "Task deleted" });
});

app.listen(3003, () => console.log("Task API on http://localhost:3003"));
