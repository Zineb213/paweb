const GAMES = [
    {
        id: 1,
        title: 'Elden Ring',
        description: 'Un action-RPG en monde ouvert signé FromSoftware offrant quêtes épiques, combats exigeants et exploration libre des Terres Interdites.',
        genre: 'Action-RPG',
        file_size: 'Grand',
        release_year: 2022,
        platform: 'PC',
        developer: 'FromSoftware',
        publisher: 'Bandai Namco',
        cover_url: '../assets/img/elden-ring.jpg',
        download_url: 'https://example.com/download/elden-ring'
    },
    {
        id: 2,
        title: 'Stardew Valley',
        description: 'Simulateur de ferme relaxant mêlant agriculture, artisanat, relations sociales et exploration de mines générées procéduralement.',
        genre: 'Simulation',
        file_size: 'Petit',
        release_year: 2016,
        platform: 'PC',
        developer: 'ConcernedApe',
        publisher: 'ConcernedApe',
        cover_url: '../assets/img/stardew-valley.jpg',
        download_url: 'https://example.com/download/stardew-valley'
    },
    {
        id: 3,
        title: 'Hades',
        description: 'Rogue-lite nerveux dans lequel Zagreus tente de quitter les Enfers avec l’aide des dieux de l’Olympe.',
        genre: 'Rogue-lite',
        file_size: 'Moyen',
        release_year: 2020,
        platform: 'PC',
        developer: 'Supergiant Games',
        publisher: 'Supergiant Games',
        cover_url: '../assets/img/hades.jpg',
        download_url: 'https://example.com/download/hades'
    },
    {
        id: 4,
        title: 'The Witcher 3: Wild Hunt',
        description: 'RPG narratif réputé pour son monde ouvert dense, ses quêtes écrites et ses combats au sabre de sorceleur.',
        genre: 'RPG',
        file_size: 'Grand',
        release_year: 2015,
        platform: 'PC',
        developer: 'CD Projekt Red',
        publisher: 'CD Projekt',
        cover_url: '../assets/img/witcher3.jpg',
        download_url: 'https://example.com/download/witcher3'
    },
    {
        id: 5,
        title: 'Celeste',
        description: 'Plateformer exigeant mais bienveillant, centré sur l’ascension d’une montagne et une narration touchante.',
        genre: 'Plateforme',
        file_size: 'Petit',
        release_year: 2018,
        platform: 'PC',
        developer: 'Matt Makes Games',
        publisher: 'Matt Makes Games',
        cover_url: '../assets/img/celeste.jpg',
        download_url: 'https://example.com/download/celeste'
    },
    {
        id: 6,
        title: 'Forza Horizon 5',
        description: 'Jeu de course arcade en monde ouvert situé au Mexique, proposant des centaines de véhicules et événements multijoueur.',
        genre: 'Course',
        file_size: 'Grand',
        release_year: 2021,
        platform: 'PC',
        developer: 'Playground Games',
        publisher: 'Xbox Game Studios',
        cover_url: '../assets/img/forza5.jpg',
        download_url: 'https://example.com/download/forza5'
    },
    {
        id: 7,
        title: 'Hollow Knight',
        description: 'Metroidvania atmosphérique rempli de secrets, avec combats précis et direction artistique soignée.',
        genre: 'Metroidvania',
        file_size: 'Moyen',
        release_year: 2017,
        platform: 'PC',
        developer: 'Team Cherry',
        publisher: 'Team Cherry',
        cover_url: '../assets/img/hollow-knight.jpg',
        download_url: 'https://example.com/download/hollow-knight'
    },
    {
        id: 8,
        title: 'Disco Elysium',
        description: 'RPG narratif centré sur des dialogues à embranchements, jouable sans combats traditionnels, dans une atmosphère rétro-futuriste.',
        genre: 'RPG',
        file_size: 'Moyen',
        release_year: 2019,
        platform: 'PC',
        developer: 'ZA/UM',
        publisher: 'ZA/UM',
        cover_url: '../assets/img/disco-elysium.jpg',
        download_url: 'https://example.com/download/disco-elysium'
    }
];

const form = document.getElementById('filterForm');
const list = document.getElementById('gameList');
const resultCount = document.querySelector('.result-count');
const yearSpan = document.getElementById('year');
const authModal = document.getElementById('authModal');
const authModalLogin = document.getElementById('authModalLogin');
const authModalSignup = document.getElementById('authModalSignup');
const isAuthenticated = document.body && document.body.getAttribute('data-authenticated') === 'true';

document.addEventListener('DOMContentLoaded', () => {
    if (!form || !list) return;

    populateFilters();
    attachListeners();
    updateYear();
    renderGames(GAMES);
});

if (!isAuthenticated) {
    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('.require-auth');
        if (trigger) {
            event.preventDefault();
            const redirect = trigger.dataset.redirect || '';
            openAuthModal(redirect);
        }

        if (authModal && (event.target === authModal || event.target.hasAttribute('data-auth-close'))) {
            closeAuthModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeAuthModal();
        }
    });
}

function populateFilters() {
    const genres = ['all', ...new Set(GAMES.map((game) => game.genre))].sort();
    const sizes = ['all', ...new Set(GAMES.map((game) => game.file_size))].sort();
    const years = ['all', ...new Set(GAMES.map((game) => game.release_year))].sort((a, b) => b - a);

    fillSelect('genre', genres);
    fillSelect('size', sizes);
    fillSelect('year', years);
}

function fillSelect(name, values) {
    const select = form.querySelector(`select[name="${name}"]`);
    if (!select) return;
    select.innerHTML = '';

    const label = name === 'genre' ? 'Genre' : name === 'size' ? 'Taille' : 'Année';
    const defaultOption = document.createElement('option');
    defaultOption.value = 'all';
    defaultOption.textContent = label;
    select.appendChild(defaultOption);

    values
        .filter((value) => value !== 'all')
        .forEach((value) => {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = value;
            select.appendChild(option);
        });
}

function attachListeners() {
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        handleFilter();
    });

    form.addEventListener('change', handleFilter);

    form.addEventListener('input', (event) => {
        if (event.target.name === 'search') {
            clearTimeout(form.dataset.timer);
            form.dataset.timer = setTimeout(handleFilter, 300);
        }
    });
}

function handleFilter() {
    const filters = Object.fromEntries(new FormData(form));
    const filtered = GAMES.filter((game) => {
        const matchesSearch = !filters.search || game.title.toLowerCase().includes(filters.search.toLowerCase());
        const matchesGenre = filters.genre === 'all' || game.genre === filters.genre;
        const matchesSize = filters.size === 'all' || game.file_size === filters.size;
        const matchesYear = filters.year === 'all' || String(game.release_year) === filters.year;

        return matchesSearch && matchesGenre && matchesSize && matchesYear;
    });

    renderGames(filtered);
}

function renderGames(games) {
    if (!games.length) {
        list.innerHTML = '<p class="empty">Aucun jeu ne correspond à votre recherche.</p>';
        updateCount(0);
        return;
    }

    list.innerHTML = games
        .map(
            (game) => `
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
                    <a class="btn btn-ghost" href="game.php?id=${game.id}">Voir la fiche</a>
                    ${renderDownloadAction(game.id)}
                </div>
            </article>
        `
        )
        .join('');

    updateCount(games.length);
}

function truncate(text, limit) {
    if (!text) return '';
    return text.length <= limit ? text : `${text.slice(0, limit)}...`;
}

function updateCount(count) {
    if (!resultCount) return;
    resultCount.textContent = `${count} jeu(x) trouvé(s)`;
}

function updateYear() {
    if (yearSpan) {
        yearSpan.textContent = new Date().getFullYear();
    }
}

function renderDownloadAction(id) {
    const detailUrl = `game.php?id=${id}`;

    if (isAuthenticated) {
        return `<a class="btn" href="${detailUrl}#telechargement">Télécharger</a>`;
    }

    return `<a class="btn btn-outline require-auth" href="access.php?redirect=${encodeURIComponent(detailUrl)}" data-redirect="${detailUrl}">Télécharger</a>`;
}

function openAuthModal(redirect) {
    const encodedRedirect = encodeURIComponent(redirect);

    if (!authModal || !authModalLogin || !authModalSignup) {
        window.location.href = `login.php?redirect=${encodedRedirect}`;
        return;
    }

    authModalLogin.href = `login.php?redirect=${encodedRedirect}`;
    authModalSignup.href = `signup.php?redirect=${encodedRedirect}`;
    authModal.removeAttribute('hidden');
    document.body.classList.add('modal-open');
}

function closeAuthModal() {
    if (!authModal) return;
    authModal.setAttribute('hidden', 'hidden');
    document.body.classList.remove('modal-open');
}

