const input = document.getElementById('searchInput');
const resultsBox = document.getElementById('searchResults');
const searchBtn = document.getElementById('searchBtn');

function debounce(fn, wait=300){
    let t;
    return (...args) => {
        clearTimeout(t);
        t = setTimeout(() => fn.apply(this, args), wait);
    };
}

async function doSearch(q){
    q = q.trim();
    if(!q){
        resultsBox.style.display = 'none';
        resultsBox.innerHTML = '';
        return;
    }
    try {
        const res = await fetch('/search.php?q=' + encodeURIComponent(q));
        if(!res.ok) throw new Error('Error en la búsqueda');
        const data = await res.json();
        renderResults(data);
    } catch(err){
        console.error(err);
        resultsBox.style.display = 'none';
        resultsBox.innerHTML = '';
    }
}

function renderResults(items){
    if(!items.length){
        resultsBox.innerHTML = '<div class="item">No hay resultados</div>';
        resultsBox.style.display = 'block';
        return;
    }
    resultsBox.innerHTML = items.map(it => `
        <div class="item" role="option" data-id="${it.id}">
            <div class="title">${it.name}</div>
            <div class="meta">$${parseFloat(it.price).toFixed(2)}</div>
        </div>
    `).join('');
    resultsBox.style.display = 'block';
}

input.addEventListener('input', debounce(e => doSearch(e.target.value), 300));
searchBtn.addEventListener('click', () => doSearch(input.value));