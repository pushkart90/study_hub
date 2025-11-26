// app.js - search/filter/theme toggles
document.addEventListener('DOMContentLoaded',function(){
  const search = document.getElementById('search');
  const catFilter = document.getElementById('catFilter');
  const cards = Array.from(document.querySelectorAll('.platform'));

  function applyFilter(){
    const q = search.value.trim().toLowerCase();
    const cat = catFilter.value;
    cards.forEach(c=>{
      const name = c.dataset.name.toLowerCase();
      const catId = c.dataset.cat;
      const matchesQ = (!q) || name.includes(q);
      const matchesCat = (!cat) || (cat === catId);
      c.style.display = (matchesQ && matchesCat) ? 'flex' : 'none';
    });
  }
  search.addEventListener('input', applyFilter);
  catFilter.addEventListener('change', applyFilter);

  // theme toggle
  const themeBtn = document.getElementById('themeToggle');
  const root = document.documentElement;
  function setTheme(t){
    if(t === 'dark'){
      root.style.setProperty('--card-bg','rgba(20,23,30,0.9)');
      document.body.style.background = 'linear-gradient(135deg,#0f172a,#0b1221)';
      themeBtn.textContent = '☀️';
      localStorage.setItem('hub_theme','dark');
    } else {
      root.style.setProperty('--card-bg','rgba(255,255,255,0.95)');
      document.body.style.background = 'linear-gradient(135deg,#e6f0ff,#fff6f0)';
      themeBtn.textContent = '🌙';
      localStorage.setItem('hub_theme','light');
    }
  }
  themeBtn.addEventListener('click', ()=>{
    const cur = localStorage.getItem('hub_theme') || 'light';
    setTheme(cur==='light' ? 'dark' : 'light');
  });
  // initialize
  setTheme(localStorage.getItem('hub_theme') || 'light');
});
