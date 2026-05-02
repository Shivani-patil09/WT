const express = require("express");
const app = express();
app.use(express.json());

let posts = [];
let nextId = 1;

app.get("/posts", (req, res) => res.json(posts));

app.get("/posts/:id", (req, res) => {
  const post = posts.find(p => p.id === parseInt(req.params.id));
  post ? res.json(post) : res.status(404).json({ error: "Not found" });
});

app.post("/posts", (req, res) => {
  const { title, content, author } = req.body;
  if (!title || !content) return res.status(400).json({ error: "title and content required" });
  const post = { id: nextId++, title, content, author: author || "Anonymous", createdAt: new Date() };
  posts.push(post);
  res.status(201).json(post);
});

app.put("/posts/:id", (req, res) => {
  const idx = posts.findIndex(p => p.id === parseInt(req.params.id));
  if (idx === -1) return res.status(404).json({ error: "Not found" });
  posts[idx] = { ...posts[idx], ...req.body, id: posts[idx].id };
  res.json(posts[idx]);
});

app.delete("/posts/:id", (req, res) => {
  const idx = posts.findIndex(p => p.id === parseInt(req.params.id));
  if (idx === -1) return res.status(404).json({ error: "Not found" });
  posts.splice(idx, 1);
  res.json({ message: "Deleted" });
});

app.listen(3002, () => console.log("Blog API on http://localhost:3002"));
