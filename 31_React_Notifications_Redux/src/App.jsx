import { configureStore, createSlice } from "@reduxjs/toolkit";
import { Provider, useSelector, useDispatch } from "react-redux";
import { useState } from "react";

const notifSlice = createSlice({
  name: "notifications",
  initialState: { list: [] },
  reducers: {
    addNotification: (state, action) => {
      state.list.push({ id: Date.now(), ...action.payload });
    },
    removeNotification: (state, action) => {
      state.list = state.list.filter(n => n.id !== action.payload);
    },
  }
});

const store = configureStore({ reducer: { notifications: notifSlice.reducer } });
const { addNotification, removeNotification } = notifSlice.actions;

const typeStyle = { info:"#2196f3", success:"#4caf50", warning:"#ff9800", error:"#f44336" };

function NotifApp() {
  const [msg, setMsg] = useState("");
  const [type, setType] = useState("info");
  const notifications = useSelector(s => s.notifications.list);
  const dispatch = useDispatch();

  const add = () => {
    if (!msg.trim()) return;
    dispatch(addNotification({ message: msg, type }));
    setMsg("");
  };

  return (
    <div style={{ fontFamily:"Arial", padding:20 }}>
      <h2>Notification System (Redux)</h2>
      <div style={{ marginBottom:16 }}>
        <input value={msg} onChange={e => setMsg(e.target.value)} placeholder="Notification message"
          style={{ padding:8, width:280 }} onKeyDown={e => e.key === "Enter" && add()} />
        &nbsp;
        <select value={type} onChange={e => setType(e.target.value)}>
          <option value="info">Info</option>
          <option value="success">Success</option>
          <option value="warning">Warning</option>
          <option value="error">Error</option>
        </select>
        &nbsp;
        <button onClick={add} style={{ padding:"8px 16px" }}>Add</button>
      </div>
      <div>
        {notifications.length === 0 && <p style={{ color:"#999" }}>No notifications.</p>}
        {notifications.map(n => (
          <div key={n.id} style={{
            background: typeStyle[n.type], color:"#fff", padding:"10px 16px",
            borderRadius:6, marginBottom:8, display:"flex", justifyContent:"space-between", alignItems:"center",
            maxWidth:480
          }}>
            <span><strong>{n.type.toUpperCase()}:</strong> {n.message}</span>
            <button onClick={() => dispatch(removeNotification(n.id))}
              style={{ background:"transparent", border:"none", color:"#fff", cursor:"pointer", fontSize:18, marginLeft:12 }}>
              ✕
            </button>
          </div>
        ))}
      </div>
    </div>
  );
}

export default function App() {
  return <Provider store={store}><NotifApp /></Provider>;
}
