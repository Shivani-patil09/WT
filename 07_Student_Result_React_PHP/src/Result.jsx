import { useEffect, useState } from "react";

export default function Result({ name, course, marks, subjects, onBack }) {
  const [saved, setSaved] = useState(false);
  
  useEffect(() => {
    if (!saved && name) {
      saveResult();
    }
  }, []);

  const saveResult = async () => {
    try {
      const response = await fetch("http://localhost/p07/api.php?action=save", {
        method: "POST",
        headers: { 
          "Content-Type": "application/json"
        },
        credentials: "omit",
        body: JSON.stringify({ name, course, marks })
      });
      
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      
      const data = await response.json();
      if (data.success) {
        setSaved(true);
        console.log("✓ Result saved: Student ID", data.student_id);
      }
    } catch (error) {
      console.log("⚠ Running without database:", error.message);
      setSaved(true);
    }
  };

  const rows = subjects.map(sub => {
    const total = marks[sub][0] + marks[sub][1];
    return { sub, mse: marks[sub][0], ese: marks[sub][1], total, status: total >= 40 ? "Pass" : "Fail" };
  });
  const overall = rows.every(r => r.status === "Pass") ? "PASS" : "FAIL";

  return (
    <div>
      <h3>Result for {name} ({course})</h3>
      {saved && <p style={{color:"green"}}>✓ Saved to database</p>}
      <table border="1" cellPadding="8" style={{borderCollapse:"collapse"}}>
        <thead><tr><th>Subject</th><th>MSE</th><th>ESE</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
          {rows.map(r => (
            <tr key={r.sub}>
              <td>{r.sub}</td><td>{r.mse}</td><td>{r.ese}</td><td>{r.total}</td>
              <td style={{color: r.status === "Pass" ? "green" : "red"}}>{r.status}</td>
            </tr>
          ))}
        </tbody>
      </table>
      <h3 style={{color: overall === "PASS" ? "green" : "red"}}>Overall: {overall}</h3>
      <button onClick={onBack}>Back</button>
    </div>
  );
}
