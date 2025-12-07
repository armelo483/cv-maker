import { useEffect, useState } from "react";

function App() {
  const [templates, setTemplates] = useState([]);
  console.log((`${import.meta.env.VITE_API_URL}/api/templates`));
  useEffect(() => {
    fetch(`${import.meta.env.VITE_API_URL}/api/templates`)
      .then((res) => res.json())
      .then(setTemplates)
      .catch(console.error);
  }, []);

  return (
    <main style={{ padding: "2rem" }}>
      <h1>MyCV Builder – Templates</h1>
      <ul>
        {templates.map((tpl) => (
          <li key ={tpl.id}>
            {tpl.name} ({tpl.slug})
          </li>
        ))}
      </ul>
    </main>
  );
}

export default App;
