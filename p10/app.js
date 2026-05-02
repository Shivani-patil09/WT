const express = require("express");
const mysql = require("mysql2");
const app = express();

app.use(express.json());
app.use(express.urlencoded({ extended: true }));

const db = mysql.createConnection({
  host: "localhost", user: "root", password: "", database: "student_db"
});

db.connect(err => { if (err) console.error("DB Error:", err); else console.log("DB Connected"); });

db.query(`CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100), email VARCHAR(100), course VARCHAR(100)
)`, err => { if (err) console.error(err); });

app.get("/students", (req, res) => {
  db.query("SELECT * FROM students", (err, rows) => {
    if (err) return res.status(500).json({ error: err.message });
    res.json(rows);
  });
});

app.post("/students", (req, res) => {
  const { name, email, course } = req.body;
  db.query("INSERT INTO students (name, email, course) VALUES (?, ?, ?)", [name, email, course], (err, result) => {
    if (err) return res.status(500).json({ error: err.message });
    res.json({ id: result.insertId, name, email, course });
  });
});

app.get("/", (req, res) => {
  db.query("SELECT * FROM students", (err, rows) => {
    let html = `<h2>Students</h2>
    <form method="POST" action="/students-form">
      <input name="name" placeholder="Name"> <input name="email" placeholder="Email">
      <input name="course" placeholder="Course"> <button>Add</button>
    </form>
    <table border="1"><tr><th>ID</th><th>Name</th><th>Email</th><th>Course</th></tr>`;
    (rows || []).forEach(r => {
      html += `<tr><td>${r.id}</td><td>${r.name}</td><td>${r.email}</td><td>${r.course}</td></tr>`;
    });
    res.send(html + "</table>");
  });
});

app.post("/students-form", (req, res) => {
  const { name, email, course } = req.body;
  db.query("INSERT INTO students (name, email, course) VALUES (?, ?, ?)", [name, email, course], () => {
    res.redirect("/");
  });
});

app.listen(3000, () => console.log("Server running on http://localhost:3000"));
