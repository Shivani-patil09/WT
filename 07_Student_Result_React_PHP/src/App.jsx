import { useState } from "react";
import Student from "./Student";
import Result from "./Result";

const subjects = ["Maths", "Physics", "Chemistry", "English"];

export default function App() {
  const [name, setName] = useState("");
  const [course, setCourse] = useState("B.Tech");
  const [marks, setMarks] = useState({ Maths:[0,0], Physics:[0,0], Chemistry:[0,0], English:[0,0] });
  const [submitted, setSubmitted] = useState(false);

  const updateMark = (sub, idx, val) => {
    setMarks(prev => ({ ...prev, [sub]: prev[sub].map((m, i) => i === idx ? Number(val) : m) }));
  };

  return (
    <div style={{padding:20,fontFamily:"Arial"}}>
      <h2>VIT Semester Result</h2>
      {!submitted ? (
        <Student name={name} course={course} marks={marks} subjects={subjects}
          setName={setName} setCourse={setCourse} updateMark={updateMark}
          onSubmit={() => setSubmitted(true)} />
      ) : (
        <Result name={name} course={course} marks={marks} subjects={subjects}
          onBack={() => setSubmitted(false)} />
      )}
    </div>
  );
}
