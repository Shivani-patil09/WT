const express = require("express");
const mysql = require("mysql2");
const app = express();

app.use(express.json());
app.use(express.urlencoded({ extended: true }));

const dbConfig = { host:"localhost", user:"root", password:"", database:"library_db" };
let db = mysql.createConnection(dbConfig);

function ensureDatabaseAndConnect(cb) {
  db.connect(err => {
    if (!err) return cb();
    console.error('Initial DB connect error:', err.message);
    if (err && err.code === 'ER_BAD_DB_ERROR') {
      // create database then reconnect
      const admin = mysql.createConnection({ host: 'localhost', user: 'root', password: '' });
      admin.query('CREATE DATABASE IF NOT EXISTS library_db DEFAULT CHARSET=utf8mb4', (e) => {
        admin.end();
        if (e) return cb(e);
        // recreate connection with database
        db = mysql.createConnection(dbConfig);
        db.connect(cb);
      });
    } else {
      cb(err);
    }
  });
}

ensureDatabaseAndConnect((err) => {
  if (err) return console.error('DB error:', err);
  console.log('DB connected');

  db.query(`CREATE TABLE IF NOT EXISTS books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200), author VARCHAR(100), year INT
  )`, err => { if (err) console.error(err); });
});

app.get("/books", (req, res) => {
  db.query("SELECT * FROM books", (err, rows) => {
    if (err) return res.status(500).json({ error: err.message });
    res.json(rows);
  });
});

app.post("/books", (req, res) => {
  const { title, author, year } = req.body;
  db.query("INSERT INTO books (title, author, year) VALUES (?, ?, ?)", [title, author, year], (err, result) => {
    if (err) return res.status(500).json({ error: err.message });
    res.json({ book_id: result.insertId, title, author, year });
  });
});

app.get("/", (req, res) => {
  db.query("SELECT * FROM books", (err, rows) => {
    let html = `<h2>Library</h2>
    <form method="POST" action="/books-form">
      <input name="title" placeholder="Title"> <input name="author" placeholder="Author">
      <input name="year" placeholder="Year" type="number"> <button>Add Book</button>
    </form>
    <table border="1" cellpadding="6"><tr><th>ID</th><th>Title</th><th>Author</th><th>Year</th></tr>`;
    (rows || []).forEach(r => {
      html += `<tr><td>${r.book_id}</td><td>${r.title}</td><td>${r.author}</td><td>${r.year}</td></tr>`;
    });
    res.send(html + "</table>");
  });
});

app.post("/books-form", (req, res) => {
  const { title, author, year } = req.body;
  db.query("INSERT INTO books (title, author, year) VALUES (?, ?, ?)", [title, author, year], () => res.redirect("/"));
});

app.listen(3001, () => console.log("Library app on http://localhost:3001"));
