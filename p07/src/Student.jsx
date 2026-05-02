export default function Student({ name, course, marks, subjects, setName, setCourse, updateMark, onSubmit }) {
  return (
    <div>
      <input placeholder="Student Name" value={name} onChange={e => setName(e.target.value)} style={{display:"block",margin:"8px 0",padding:6}} />
      <input placeholder="Course" value={course} onChange={e => setCourse(e.target.value)} style={{display:"block",margin:"8px 0",padding:6}} />
      <table border="1" cellPadding="8" style={{borderCollapse:"collapse",marginTop:10}}>
        <thead><tr><th>Subject</th><th>MSE (30)</th><th>ESE (70)</th></tr></thead>
        <tbody>
          {subjects.map(sub => (
            <tr key={sub}>
              <td>{sub}</td>
              <td><input type="number" min="0" max="30" value={marks[sub][0]} onChange={e => updateMark(sub, 0, e.target.value)} style={{width:60}} /></td>
              <td><input type="number" min="0" max="70" value={marks[sub][1]} onChange={e => updateMark(sub, 1, e.target.value)} style={{width:60}} /></td>
            </tr>
          ))}
        </tbody>
      </table>
      <button onClick={onSubmit} style={{marginTop:10,padding:"8px 20px"}}>Calculate Result</button>
    </div>
  );
}
