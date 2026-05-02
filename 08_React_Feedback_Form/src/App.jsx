import { useState, useRef } from "react";

export default function App() {
  const [form, setForm] = useState({ name: "", course: "", rating: "", comment: "" });
  const [errors, setErrors] = useState({});
  const [list, setList] = useState([]);
  const nameRef = useRef();

  const validate = () => {
    let e = {};
    if (!form.name) e.name = "Name required";
    if (!form.course) e.course = "Course required";
    if (!form.rating) e.rating = "Rating required";
    return e;
  };

  const handleSubmit = () => {
    const e = validate();
    if (Object.keys(e).length) { setErrors(e); return; }
    setList(prev => [...prev, { ...form, id: Date.now() }]);
    setForm({ name: "", course: "", rating: "", comment: "" });
    setErrors({});
    nameRef.current.focus();
  };

  const inp = { display:"block", margin:"6px 0", padding:6, width:300 };
  const err = { color:"red", fontSize:12 };

  return (
    <div style={{padding:20,fontFamily:"Arial"}}>
      <h2>Course Feedback Form</h2>
      <input ref={nameRef} placeholder="Your Name" value={form.name}
        onChange={e => setForm({...form, name: e.target.value})} style={inp} />
      {errors.name && <span style={err}>{errors.name}</span>}
      <input placeholder="Course" value={form.course}
        onChange={e => setForm({...form, course: e.target.value})} style={inp} />
      {errors.course && <span style={err}>{errors.course}</span>}
      <select value={form.rating} onChange={e => setForm({...form, rating: e.target.value})} style={inp}>
        <option value="">Select Rating</option>
        {[1,2,3,4,5].map(r => <option key={r} value={r}>{r} Star{r>1?"s":""}</option>)}
      </select>
      {errors.rating && <span style={err}>{errors.rating}</span>}
      <textarea placeholder="Comments" value={form.comment}
        onChange={e => setForm({...form, comment: e.target.value})} style={{...inp, height:80}} />
      <button onClick={handleSubmit} style={{padding:"8px 20px"}}>Submit Feedback</button>

      {list.length > 0 && (
        <div style={{marginTop:20}}>
          <h3>Submitted Feedback</h3>
          {list.map(f => (
            <div key={f.id} style={{border:"1px solid #ccc",padding:10,marginBottom:8,borderRadius:4}}>
              <strong>{f.name}</strong> — {f.course} — ⭐{f.rating}
              {f.comment && <p style={{margin:"4px 0"}}>{f.comment}</p>}
            </div>
          ))}
        </div>
      )}
    </div>
  );
}
