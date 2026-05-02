import { useState } from "react";

export default function App() {
  const [dark, setDark] = useState(false);

  const style = {
    minHeight: "100vh",
    background: dark ? "#1a1a2e" : "#f0f0f0",
    color: dark ? "#e0e0e0" : "#111",
    fontFamily: "Arial",
    display: "flex", flexDirection: "column", alignItems: "center",
    justifyContent: "center", transition: "all 0.3s"
  };

  return (
    <div style={style}>
      <h1>{dark ? "🌙 Dark Mode" : "☀️ Light Mode"}</h1>
      <p>Current theme: <strong>{dark ? "Dark" : "Light"}</strong></p>
      <button
        onClick={() => setDark(d => !d)}
        style={{ padding:"10px 24px", fontSize:16, cursor:"pointer", borderRadius:6,
          background: dark ? "#e0e0e0" : "#1a1a2e", color: dark ? "#111" : "#fff", border:"none" }}
      >
        Switch to {dark ? "Light" : "Dark"} Mode
      </button>
    </div>
  );
}
