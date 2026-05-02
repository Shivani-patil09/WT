import { configureStore, createSlice } from "@reduxjs/toolkit";
import { Provider, useSelector, useDispatch } from "react-redux";

const products = [
  { id:1, name:"Laptop",    category:"Electronics", price:50000 },
  { id:2, name:"Phone",     category:"Electronics", price:20000 },
  { id:3, name:"Shirt",     category:"Clothing",    price:800   },
  { id:4, name:"Jeans",     category:"Clothing",    price:1500  },
  { id:5, name:"Headphones",category:"Electronics", price:3000  },
  { id:6, name:"Jacket",    category:"Clothing",    price:2500  },
];

const filterSlice = createSlice({
  name: "filter",
  initialState: { category: "All", maxPrice: 100000 },
  reducers: {
    setCategory: (state, action) => { state.category = action.payload; },
    setMaxPrice:  (state, action) => { state.maxPrice  = action.payload; },
    resetFilters: (state) => { state.category = "All"; state.maxPrice = 100000; },
  }
});

const store = configureStore({ reducer: { filter: filterSlice.reducer } });
const { setCategory, setMaxPrice, resetFilters } = filterSlice.actions;

function ProductList() {
  const { category, maxPrice } = useSelector(s => s.filter);
  const dispatch = useDispatch();
  const filtered = products.filter(p =>
    (category === "All" || p.category === category) && p.price <= maxPrice
  );

  return (
    <div style={{ fontFamily:"Arial", padding:20 }}>
      <h2>Product Filter (Redux)</h2>
      <div style={{ marginBottom:16 }}>
        <label>Category: </label>
        <select value={category} onChange={e => dispatch(setCategory(e.target.value))}>
          <option>All</option><option>Electronics</option><option>Clothing</option>
        </select>
        &nbsp;&nbsp;
        <label>Max Price: ₹{maxPrice} </label>
        <input type="range" min="500" max="100000" step="500" value={maxPrice}
          onChange={e => dispatch(setMaxPrice(Number(e.target.value)))} />
        &nbsp;
        <button onClick={() => dispatch(resetFilters())}>Reset</button>
      </div>
      {filtered.length === 0 ? <p>No products match.</p> : (
        <table border="1" cellPadding="8" style={{ borderCollapse:"collapse" }}>
          <thead><tr><th>Name</th><th>Category</th><th>Price</th></tr></thead>
          <tbody>
            {filtered.map(p => (
              <tr key={p.id}><td>{p.name}</td><td>{p.category}</td><td>₹{p.price}</td></tr>
            ))}
          </tbody>
        </table>
      )}
    </div>
  );
}

export default function App() {
  return <Provider store={store}><ProductList /></Provider>;
}
