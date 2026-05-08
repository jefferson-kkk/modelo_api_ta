const text = (node, value) => {
    if (node) {
        node.textContent = value ?? '';
    }
};

const totalStats = (stats = {}) => Object.values(stats).reduce((sum, value) => sum + Number(value || 0), 0);

const formatLabel = (value) => String(value).replaceAll('_', ' ').replaceAll('-', ' ');

const createTypeBadge = (type) => {
    const badge = document.createElement('span');
    badge.className = `type-badge type-${type}`;
    badge.textContent = formatLabel(type);

    return badge;
};

const createChip = (value) => {
    const chip = document.createElement('span');
    chip.className = 'chip';
    chip.textContent = formatLabel(value);

    return chip;
};

const createStat = (label, value) => {
    const wrapper = document.createElement('div');
    const width = Math.min(100, (Number(value) / 180) * 100);

    wrapper.innerHTML = `
        <div class="mb-1 flex items-center justify-between text-xs font-bold uppercase text-slate-300">
            <span></span>
            <span class="text-white"></span>
        </div>
        <div class="h-2 overflow-hidden rounded bg-slate-800">
            <div class="h-full rounded bg-gradient-to-r from-emerald-300 via-cyan-300 to-white shadow-[0_0_18px_rgba(34,211,238,.65)]"></div>
        </div>
    `;

    wrapper.querySelector('span').textContent = formatLabel(label);
    wrapper.querySelector('.text-white').textContent = value;
    wrapper.querySelector('.h-full').style.width = `${width}%`;

    return wrapper;
};

const pokemonSprite = (pokemon, shiny = false) => {
    if (shiny && pokemon.sprite_shiny_url) {
        return pokemon.sprite_shiny_url;
    }

    return pokemon.sprite_default_url || pokemon.image_url || '/images/pokemon-fallback.svg';
};

const swapImage = (image, url, alt) => {
    if (! image || ! url) {
        return;
    }

    image.classList.add('is-swapping');
    image.addEventListener('load', () => image.classList.remove('is-swapping'), { once: true });
    window.setTimeout(() => image.classList.remove('is-swapping'), 500);
    image.src = url;
    image.alt = alt || image.alt;
};

const updateShinyControls = (root) => {
    const button = root.querySelector('[data-shiny-toggle]');
    const status = root.querySelector('[data-shiny-status]');
    const isShiny = root.dataset.spriteMode === 'shiny';
    const hasShiny = Boolean(root.dataset.shinySpriteUrl);

    root.classList.toggle('is-shiny', isShiny);

    if (button) {
        button.textContent = isShiny ? 'Normal' : 'Shiny';
        button.setAttribute('aria-pressed', isShiny ? 'true' : 'false');
        button.classList.toggle('is-disabled', ! hasShiny);
    }

    if (! hasShiny) {
        text(status, 'Shiny indisponivel para este registro.');
        return;
    }

    text(status, isShiny ? 'Sprite shiny ativo.' : 'Sprite normal ativo.');
};

const setSpriteMode = (root, mode) => {
    const image = root.querySelector('[data-pokemon-image]');
    const hasShiny = Boolean(root.dataset.shinySpriteUrl);
    const nextMode = mode === 'shiny' && hasShiny ? 'shiny' : 'normal';
    const nextUrl = nextMode === 'shiny' ? root.dataset.shinySpriteUrl : root.dataset.normalSpriteUrl;

    root.dataset.spriteMode = nextMode;
    swapImage(image, nextUrl, root.querySelector('[data-pokemon-name]')?.textContent);
    updateShinyControls(root);
};

const hydrateSpriteState = (root) => {
    const image = root.querySelector('[data-pokemon-image]');

    root.dataset.normalSpriteUrl = image?.dataset.normalSpriteUrl || image?.src || '/images/pokemon-fallback.svg';
    root.dataset.shinySpriteUrl = image?.dataset.shinySpriteUrl || '';
    root.dataset.spriteMode = root.dataset.spriteMode || 'normal';

    updateShinyControls(root);
};

const createEvolutionArrow = () => {
    const arrow = document.createElement('span');
    arrow.className = 'evolution-arrow';
    arrow.setAttribute('aria-hidden', 'true');
    arrow.innerHTML = '&rsaquo;';

    return arrow;
};

const createEvolutionCard = (entry) => {
    const button = document.createElement('button');
    const image = document.createElement('img');
    const label = document.createElement('span');

    button.type = 'button';
    button.className = `evolution-card${entry.is_current ? ' is-current' : ''}`;
    button.dataset.evolutionUrl = entry.lookup_url || `/api/pokemon/${encodeURIComponent(entry.name)}`;
    button.dataset.evolutionName = entry.name;

    image.src = entry.sprite_default_url || '/images/pokemon-fallback.svg';
    image.alt = entry.label || entry.name;
    image.loading = 'lazy';
    label.textContent = entry.label || formatLabel(entry.name);

    button.append(image, label);

    return button;
};

const renderEvolutions = (root, pokemon) => {
    const container = root.querySelector('[data-pokemon-evolutions]');

    if (! container) {
        return;
    }

    const chain = pokemon.evolution_chain || [];

    if (! chain.length) {
        const empty = document.createElement('span');
        empty.className = 'evolution-empty';
        empty.textContent = 'Nao informada.';
        container.replaceChildren(empty);
        return;
    }

    const children = [];

    chain.forEach((entry, index) => {
        children.push(createEvolutionCard(entry));

        if (index < chain.length - 1) {
            children.push(createEvolutionArrow());
        }
    });

    container.replaceChildren(...children);
};

const renderPokemon = (root, pokemon) => {
    const image = root.querySelector('[data-pokemon-image]');
    const types = root.querySelector('[data-pokemon-types]');
    const abilities = root.querySelector('[data-pokemon-abilities]');
    const stats = root.querySelector('[data-pokemon-stats]');
    const showUrl = root.querySelector('[data-show-url]');
    const editUrl = root.querySelector('[data-edit-url]');
    const deleteForm = root.querySelector('[data-delete-form]');
    const normalSprite = pokemonSprite(pokemon);
    const shinySprite = pokemon.sprite_shiny_url || '';

    text(root.querySelector('[data-pokedex-number]'), pokemon.numero_formatado);
    text(root.querySelector('[data-pokemon-name]'), pokemon.nome);
    text(root.querySelector('[data-pokemon-description]'), pokemon.descricao || 'Descricao nao informada.');
    text(root.querySelector('[data-pokemon-height]'), `${pokemon.altura} m`);
    text(root.querySelector('[data-pokemon-weight]'), `${pokemon.peso} kg`);
    text(root.querySelector('[data-pokemon-total]'), totalStats(pokemon.stats));
    text(root.querySelector('[data-pokemon-evolution]'), pokemon.evolucao || 'Nao informada.');

    root.dataset.normalSpriteUrl = normalSprite;
    root.dataset.shinySpriteUrl = shinySprite;
    root.dataset.spriteMode = 'normal';

    if (image) {
        image.dataset.normalSpriteUrl = normalSprite;
        image.dataset.shinySpriteUrl = shinySprite;
        swapImage(image, normalSprite, pokemon.nome);
    }

    if (types) {
        types.replaceChildren(...(pokemon.tipos || []).map(createTypeBadge));
    }

    if (abilities) {
        const chips = (pokemon.habilidades || []).map(createChip);
        abilities.replaceChildren(...(chips.length ? chips : [createChip('sem habilidades')]));
    }

    if (stats) {
        stats.replaceChildren(...Object.entries(pokemon.stats || {}).map(([label, value]) => createStat(label, value)));
    }

    if (showUrl && pokemon.show_url) {
        showUrl.href = pokemon.show_url;
    }

    if (editUrl && pokemon.edit_url) {
        editUrl.href = pokemon.edit_url;
    }

    if (deleteForm && pokemon.delete_url) {
        deleteForm.action = pokemon.delete_url;
    }

    renderEvolutions(root, pokemon);
    updateShinyControls(root);
};

const setLoading = (root, loading, message) => {
    root.classList.toggle('is-loading', loading);

    text(root.querySelector('[data-lookup-status]'), message);

    if (loading && ! root.querySelector('[data-lookup-status]')) {
        text(root.querySelector('[data-shiny-status]'), message);
    }

    root.querySelectorAll('form button').forEach((button) => {
        button.disabled = loading;
    });
};

const lookupPokemon = async (root, url, loadingMessage) => {
    setLoading(root, true, loadingMessage);

    try {
        const response = await fetch(url, {
            headers: {
                Accept: 'application/json',
            },
        });
        const json = await response.json();

        if (! response.ok) {
            throw new Error(json.message || 'Nao foi possivel carregar este Pokemon.');
        }

        renderPokemon(root, json.data);
        setLoading(root, false, 'Pokemon sincronizado no banco local.');
    } catch (error) {
        setLoading(root, false, error.message);
    }
};

const initPokemonView = (root) => {
    if (root.dataset.pokemonViewReady) {
        return;
    }

    root.dataset.pokemonViewReady = 'true';
    hydrateSpriteState(root);

    root.addEventListener('click', (event) => {
        const shinyToggle = event.target.closest('[data-shiny-toggle]');

        if (shinyToggle && root.contains(shinyToggle)) {
            const nextMode = root.dataset.spriteMode === 'shiny' ? 'normal' : 'shiny';
            setSpriteMode(root, nextMode);
            return;
        }

        const evolution = event.target.closest('[data-evolution-url]');

        if (evolution && root.contains(evolution)) {
            event.preventDefault();
            lookupPokemon(
                root,
                evolution.dataset.evolutionUrl,
                `Carregando ${evolution.dataset.evolutionName || 'evolucao'}...`
            );
        }
    });
};

const initScanner = () => {
    const root = document.querySelector('[data-scanner-root]');

    if (! root) {
        return;
    }

    const form = document.querySelector('#pokemon-lookup-form');
    const query = document.querySelector('#pokemon-query');
    const random = document.querySelector('#random-pokemon');

    form?.addEventListener('submit', (event) => {
        event.preventDefault();

        const value = query?.value.trim();

        if (! value) {
            text(root.querySelector('[data-lookup-status]'), 'Digite um nome ou numero para iniciar o scanner.');
            return;
        }

        lookupPokemon(root, `/api/pokemon/${encodeURIComponent(value)}`, 'Consultando banco local e PokeAPI...');
    });

    random?.addEventListener('click', () => {
        lookupPokemon(root, '/api/pokemon/random', 'Selecionando Pokemon aleatorio...');
    });
};

const initImagePreview = () => {
    document.querySelectorAll('[data-image-input]').forEach((input) => {
        input.addEventListener('change', () => {
            const preview = input.closest('.upload-field')?.querySelector('[data-image-preview]');
            const file = input.files?.[0];

            if (! preview || ! file) {
                return;
            }

            preview.src = URL.createObjectURL(file);
        });
    });
};

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-pokemon-view]').forEach(initPokemonView);
    initScanner();
    initImagePreview();
});
