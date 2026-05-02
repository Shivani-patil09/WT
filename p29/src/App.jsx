import { useState, useEffect, useRef } from "react";

export default function App() {
  const [time, setTime] = useState(new Date());
  const [running, setRunning] = useState(true);
  const intervalRef = useRef(null);

  useEffect(() => {
    if (running) {
      intervalRef.current = setInterval(() => setTime(new Date()), 1000);
    } else {
      clearInterval(intervalRef.current);
    }
    return () => clearInterval(intervalRef.current);
  }, [running]);

  const pad = n => String(n).padStart(2, "0");
  const formatted = `${pad(time.getHours())}:${pad(time.getMinutes())}:${pad(time.getSeconds())}`;

  return (
    <div style={{ fontFamily:"Arial", display:"flex", flexDirection:"column", alignItems:"center", justifyContent:"center", minHeight:"100vh", background:"#0d0d0d", color:"#00ff88" }}>
      <h1 style={{ fontSize:72, letterSpacing:8, fontFamily:"monospace" }}>{formatted}</h1>
      <p style={{ fontSize:18, color:"#aaa" }}>{time.toDateString()}</p>
      <button
        onClick={() => setRunning(r => !r)}
        style={{ padding:"10px 28px", fontSize:16, cursor:"pointer", borderRadius:6, background:"#00ff88", color:"#0d0d0d", border:"none", marginTop:16 }}
      >
        {running ? "Stop" : "Start"}
      </button>
    </div>
  );
}
