const form = document.getElementById('filterForm');
const list = document.getElementById('gameList');
const resultCount = document.querySelector('.result-count');
const isAuthenticated = document.body && document.body.getAttribute('data-authenticated') === 'true';

if (form && list) {
    form.addEventListener('change', handleSubmit);
    form.addEventListener('keyup', (event) => {
        if (event.target.matches('input[name="search"]')) {
            window.clearTimeout(form.dataset.timer);
            form.dataset.timer = window.setTimeout(handleSubmit, 300);
        }
    });
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        handleSubmit();
    });
    handleSubmit();
}

// Note: modal behaviour removed for homepage automatic display. Require-auth links
// will now follow their href (typically `access.php?redirect=...`) which handles
// redirecting non-authenticated users to the login flow.

async function handleSubmit() {
    const params = new URLSearchParams(new FormData(form));
    const response = await fetch(`api/games.php?${params.toString()}`);
    const payload = await response.json();
    renderGames(payload.data || []);
    if (resultCount) {
        resultCount.textContent = `${payload.count} jeu(x) trouvé(s)`;
    }
}

function renderGames(games) {
    if (!games.length) {
        list.innerHTML = '<p class="empty">Aucun jeu ne correspond à votre recherche.</p>';
        return;
    }

    list.innerHTML = games
        .map((game) => {
            const detailUrl = `game.php?id=${game.id}`;
            return `
            <article class="game-card">
                <img src="${game.cover_url}" alt="Couverture de ${game.title}">
                <div class="game-meta">
                    <span class="genre">${game.genre}</span>
                    <span class="size">${game.file_size}</span>
                    <span class="year">${game.release_year}</span>
                </div>
                <h3>${game.title}</h3>
                <p>${truncate(game.description, 140)}</p>
                <div class="card-actions">
                    <a class="btn btn-ghost" href="${detailUrl}">Voir la fiche</a>
                    ${renderDownloadAction(detailUrl)}
                    ${renderFavoriteButton(game)}
                </div>
            </article>
        `;
        })
        .join('');
}

function truncate(text, limit) {
    if (!text) return '';
    if (text.length <= limit) return text;
    return `${text.slice(0, limit)}...`;
}

function renderDownloadAction(detailUrl) {
    if (isAuthenticated) {
        return `<a class="btn" href="${detailUrl}#telechargement">Télécharger</a>`;
    }

    return `<a class="btn btn-outline require-auth" href="access.php?redirect=${encodeURIComponent(detailUrl)}" data-redirect="${detailUrl}">Télécharger</a>`;
}

// openAuthModal/closeAuthModal removed: homepage should not auto-show the auth modal.

function renderFavoriteButton(game) {
    // when server doesn't provide favorite state in AJAX, render neutral button
    const label = '♡ Ajouter';
    return `<button class="btn btn-outline favorite-btn" data-game-id="${game.id}" aria-pressed="false">${label}</button>`;
}

// Global delegation for favorite buttons
document.addEventListener('click', async (event) => {
    const el = event.target.closest && event.target.closest('.favorite-btn');
    if (!el) return;

    const gameId = el.dataset.gameId;
    if (!gameId) return;

    // If not authenticated, follow existing require-auth behavior: redirect to access
    if (!isAuthenticated) {
        // redirect to access.php with redirect to game detail
        const redirect = encodeURIComponent(`game.php?id=${gameId}`);
        window.location.href = `access.php?redirect=${redirect}`;
        return;
    }

    // optimistic UI
    const wasFav = el.classList.contains('favorited');
    el.disabled = true;
    try {
        const form = new FormData();
        form.append('action', 'toggle');
        form.append('game_id', gameId);

        const res = await fetch('api/favorites.php', {
            method: 'POST',
            body: form,
        });
        const payload = await res.json();
        if (payload.status === 'added') {
            el.classList.add('favorited');
            el.setAttribute('aria-pressed', 'true');
            el.textContent = '♥ Favori';
        } else if (payload.status === 'removed') {
            el.classList.remove('favorited');
            el.setAttribute('aria-pressed', 'false');
            el.textContent = '♡ Ajouter';
        }
    } catch (err) {
        console.error(err);
    } finally {
        el.disabled = false;
    }
});

