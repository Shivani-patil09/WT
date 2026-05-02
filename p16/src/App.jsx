import { useState } from "react";

const RATE = 83.5;

export default function App() {
  const [usd, setUsd] = useState("0");
  const [inr, setInr] = useState("0");

  return (
    <div style={{ fontFamily: "Arial", padding: 40, maxWidth: 400 }}>
      <h2>Currency Converter</h2>
      <label>USD ($)</label>
      <input type="number" value={usd} onChange={(e) => {
        const value = e.target.value;
        setUsd(value);
        setInr((value * 83.5).toFixed(2));
      }}
      style={{ display: "block", margin: "8px 0", padding: 8, fontSize: 18, width: "100%" }} placeholder="Enter amount in USD" />
      {inr && <h3>₹ {inr} INR</h3>}
      <small>Rate: 1 USD = ₹{RATE}</small>
    </div>
  );
}
