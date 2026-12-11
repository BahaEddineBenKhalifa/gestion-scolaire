import './bootstrap';

import Alpine from 'alpinejs';
import releveGrid from './releve-grid';

window.Alpine = Alpine;

/** Comparaison sans accents ni casse : « eleves » trouve « Élèves ». */
const normalize = (value) =>
    String(value ?? '')
        .normalize('NFD')
        .replace(/[̀-ͯ]/g, '')
        .toLowerCase()
        .trim();

Alpine.magic('norm', () => normalize);

/* -------------------------------------------------------------------------------------------------
 * Coquille : barre latérale repliable (écrans larges) et tiroir (mobile).
 * L'état replié vit sur <html class="sidebar-collapsed">, posé avant l'affichage par un script du
 * <head> : la barre ne « saute » pas au chargement.
 * ---------------------------------------------------------------------------------------------- */
const SIDEBAR_KEY = 'ecole.sidebar.collapsed';

Alpine.data('shell', () => ({
    mobileOpen: false,
    collapsed: document.documentElement.classList.contains('sidebar-collapsed'),
    navQuery: '',

    toggleSidebar() {
        this.collapsed = !this.collapsed;
        document.documentElement.classList.toggle('sidebar-collapsed', this.collapsed);
        try {
            localStorage.setItem(SIDEBAR_KEY, this.collapsed ? '1' : '0');
        } catch {
            /* stockage indisponible : l'état reste valable pour la page */
        }
    },

    navMatches(label) {
        return !this.navQuery || normalize(label).includes(normalize(this.navQuery));
    },
}));

/* -------------------------------------------------------------------------------------------------
 * Fenêtre modale « distante » : un lien <a data-modal href="/…/create"> ouvre le formulaire de la
 * page visée dans une modale, sans quitter la page. Le formulaire est envoyé normalement ; en cas
 * d'erreur de validation, Laravel revient sur la page d'origine et la modale se rouvre avec les
 * valeurs saisies et les messages d'erreur. Sans JavaScript, le lien mène simplement à la page.
 * ---------------------------------------------------------------------------------------------- */
const MODAL_SIZES = {
    sm: 'max-w-md',
    md: 'max-w-lg',
    lg: 'max-w-xl',
    xl: 'max-w-2xl',
    '2xl': 'max-w-3xl',
    '3xl': 'max-w-4xl',
    '4xl': 'max-w-5xl',
};

const sameOrigin = (url) => {
    try {
        return new URL(url, window.location.origin).origin === window.location.origin;
    } catch {
        return false;
    }
};

/** Aplati l'ancienne saisie de Laravel en noms de champs HTML : presences[0][statut], parent_ids[]. */
const flattenInput = (data, prefix = '', out = {}) => {
    Object.entries(data ?? {}).forEach(([key, value]) => {
        const name = prefix ? `${prefix}[${key}]` : key;
        if (value !== null && typeof value === 'object') {
            const list = Object.values(value);
            if (list.every((item) => item === null || typeof item !== 'object')) {
                out[`${name}[]`] = list.map((item) => String(item ?? ''));
            }
            flattenInput(value, name, out);
        } else {
            out[name] = value === null ? '' : String(value);
        }
    });
    return out;
};

/** « presences.0.statut » → « presences[0][statut] ». */
const errorKeyToName = (key) => {
    const [head, ...rest] = key.split('.');
    return head + rest.map((part) => `[${part}]`).join('');
};

const restoreOldInput = (form, oldInput) => {
    const values = flattenInput(oldInput);
    form.querySelectorAll('input[name], select[name], textarea[name]').forEach((field) => {
        const { name, type } = field;
        if (['_token', '_method', '_modal'].includes(name) || ['hidden', 'password', 'file'].includes(type)) {
            return;
        }
        if (type === 'checkbox') {
            if (name.endsWith('[]')) {
                field.checked = (values[name] ?? []).includes(field.value);
            } else {
                field.checked = values[name] === field.value;
            }
            return;
        }
        if (type === 'radio') {
            field.checked = values[name] === field.value;
            return;
        }
        if (field.multiple) {
            const selected = values[name] ?? values[`${name}[]`] ?? [];
            Array.from(field.options).forEach((option) => {
                option.selected = selected.includes(option.value);
            });
            return;
        }
        if (name in values) {
            field.value = values[name];
        }
    });
};

const showErrors = (form, errors, summary) => {
    const unmatched = [];
    Object.entries(errors ?? {}).forEach(([key, messages]) => {
        const name = errorKeyToName(key);
        const base = name.replace(/\[\d+\]$/, '');
        const field =
            form.querySelector(`[name="${CSS.escape(name)}"]:not([type=hidden])`) ??
            form.querySelector(`[name="${CSS.escape(name)}[]"]`) ??
            form.querySelector(`[name="${CSS.escape(base)}[]"]`);
        if (!field) {
            unmatched.push(...messages);
            return;
        }
        if (!['checkbox', 'radio'].includes(field.type)) {
            field.classList.add('border-rose-400!', 'ring-4', 'ring-rose-500/10');
            field.dataset.invalid = '1';
        }
        const holder = field.closest('[data-field]') ?? field.parentElement?.closest('div') ?? field.parentElement;
        if (holder?.querySelector(`[data-error-for="${CSS.escape(key)}"]`)) {
            return;
        }
        const list = document.createElement('ul');
        list.dataset.errorFor = key;
        list.className = 'mt-1.5 space-y-1 text-[0.8rem] font-medium text-rose-600';
        list.setAttribute('role', 'alert');
        messages.forEach((message) => {
            const item = document.createElement('li');
            item.textContent = message;
            list.append(item);
        });
        holder?.append(list);
    });

    if (unmatched.length && summary) {
        summary.replaceChildren(
            ...unmatched.map((message) => {
                const item = document.createElement('li');
                item.textContent = message;
                return item;
            }),
        );
        summary.closest('[data-error-summary]')?.classList.remove('hidden');
    }

    form.querySelector('[data-invalid]')?.focus({ preventScroll: false });
};

/* Formulaires préchargés au survol du bouton : au clic, la modale s'ouvre déjà remplie. */
const PREFETCH_TTL = 30_000;
const prefetched = new Map();
const fetchForm = (url, { reuse = true } = {}) => {
    const cached = prefetched.get(url);
    if (reuse && cached && Date.now() - cached.at < PREFETCH_TTL) {
        return cached.promise;
    }
    const promise = fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html' },
        credentials: 'same-origin',
    }).then(async (response) => ({ ok: response.ok, status: response.status, redirected: response.redirected, finalUrl: response.url, html: await response.text() }));
    prefetched.set(url, { at: Date.now(), promise });
    promise.catch(() => prefetched.delete(url));
    return promise;
};

Alpine.data('remoteModal', (restore = null) => ({
    open: false,
    loading: false,
    failed: false,
    url: null,
    title: '',
    subtitle: '',
    sizeClass: MODAL_SIZES.lg,
    opener: null,

    init() {
        const warm = (event) => {
            const trigger = event.target.closest?.('a[data-modal]');
            if (trigger && sameOrigin(trigger.href)) {
                fetchForm(trigger.href);
            }
        };
        document.addEventListener('pointerover', warm, { passive: true });
        document.addEventListener('focusin', warm);
        document.addEventListener('touchstart', warm, { passive: true });

        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('a[data-modal]');
            if (!trigger || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }
            event.preventDefault();
            this.opener = trigger;
            this.show(trigger.href, {
                size: trigger.dataset.modalSize,
                title: trigger.dataset.modalTitle,
            });
        });

        if (restore?.url && sameOrigin(restore.url)) {
            this.show(restore.url, { size: restore.size, restore });
        }
    },

    async show(url, { size, title, restore: previous } = {}) {
        this.url = url;
        this.sizeClass = MODAL_SIZES[size] ?? MODAL_SIZES.lg;
        this.title = title ?? '';
        this.subtitle = '';
        this.failed = false;
        this.loading = true;
        this.$refs.body.replaceChildren();
        document.body.classList.add('overflow-hidden');
        // Contenu déjà là (préchargé) : la modale s'ouvre directement remplie. Sinon, le squelette
        // n'apparaît que si le serveur tarde.
        const slow = setTimeout(() => { this.open = true; }, 250);

        try {
            // Après une erreur de validation, on relit le formulaire (pas de copie du cache).
            const response = await fetchForm(url, { reuse: !previous });
            prefetched.delete(url);
            const target = new URL(url, window.location.origin);
            if (response.redirected && new URL(response.finalUrl).pathname !== target.pathname) {
                window.location.href = url;
                return;
            }
            if (!response.ok) {
                throw new Error(String(response.status));
            }

            const doc = new DOMParser().parseFromString(response.html, 'text/html');
            const root = doc.querySelector('#page-content') ?? doc.body;
            const form =
                root.querySelector('form[data-modal-form]') ??
                Array.from(root.querySelectorAll('form')).find((candidate) => (candidate.getAttribute('method') ?? '').toLowerCase() === 'post');
            if (!form) {
                throw new Error('form');
            }

            this.title = this.title || root.querySelector('[data-page-title]')?.textContent.trim() || doc.title.split('·')[0].trim();
            this.subtitle = root.querySelector('[data-page-description]')?.textContent.trim() ?? '';
            if (!size && form.dataset.modalSize) {
                this.sizeClass = MODAL_SIZES[form.dataset.modalSize] ?? this.sizeClass;
            }

            const node = document.importNode(form, true);
            const marker = document.createElement('input');
            marker.type = 'hidden';
            marker.name = '_modal';
            marker.value = target.pathname + target.search;
            node.prepend(marker);

            node.addEventListener('submit', () => {
                const button = node.querySelector('button[type=submit], button:not([type])');
                if (button) {
                    setTimeout(() => {
                        button.disabled = true;
                        button.classList.add('opacity-70', 'cursor-wait');
                    });
                }
            });

            this.$refs.body.replaceChildren(node);

            if (previous) {
                restoreOldInput(node, previous.old);
                node.dispatchEvent(new Event('modal:restored'));
                showErrors(node, previous.errors, this.$refs.summary);
            } else {
                this.$nextTick(() => node.querySelector('[autofocus], input:not([type=hidden]), select, textarea')?.focus());
            }
        } catch {
            this.failed = true;
        } finally {
            clearTimeout(slow);
            this.loading = false;
            this.open = true;
        }
    },

    close() {
        if (!this.open) {
            return;
        }
        this.open = false;
        document.body.classList.remove('overflow-hidden');
        this.$refs.summary?.closest('[data-error-summary]')?.classList.add('hidden');
        setTimeout(() => {
            if (!this.open) {
                this.$refs.body.replaceChildren();
            }
        }, 200);
        this.opener?.focus?.();
    },

    onBodyClick(event) {
        if (event.target.closest('[data-modal-cancel]')) {
            event.preventDefault();
            this.close();
        }
    },
}));

/* -------------------------------------------------------------------------------------------------
 * Notifications « toast » (modèle DentaFlow) : quatre au plus à l'écran, départ automatique,
 * compte à rebours suspendu au survol. Un script en ajoute par l'évènement window « toast ».
 * ---------------------------------------------------------------------------------------------- */
const TOAST_MAX = 4;
const TOAST_DURATION = { success: 5000, info: 5000, warning: 7000, error: 8000 };
let toastSeq = 0;

Alpine.data('toaster', (initial = []) => ({
    items: [],
    tones: {
        success: { border: 'border-emerald-300/70', tint: 'bg-emerald-500/[0.06]', chip: 'bg-emerald-500/15 text-emerald-600', bar: 'bg-emerald-500/60' },
        error: { border: 'border-rose-300/70', tint: 'bg-rose-500/[0.06]', chip: 'bg-rose-500/15 text-rose-600', bar: 'bg-rose-500/60' },
        warning: { border: 'border-amber-300/70', tint: 'bg-amber-500/[0.07]', chip: 'bg-amber-500/15 text-amber-600', bar: 'bg-amber-500/60' },
        info: { border: 'border-indigo-300/70', tint: 'bg-indigo-500/[0.06]', chip: 'bg-indigo-500/15 text-indigo-600', bar: 'bg-indigo-500/60' },
    },

    init() {
        // Un léger délai : le toast glisse à l'écran une fois la page affichée, au lieu d'y être déjà.
        setTimeout(() => initial.forEach((toast) => this.push(toast)), 120);
        window.addEventListener('toast', (event) => this.push(event.detail ?? {}));
    },

    push({ tone = 'success', text = '', title = '' }) {
        if (!text) return;
        const safeTone = this.tones[tone] ? tone : 'info';
        const toast = Alpine.reactive({
            id: ++toastSeq,
            tone: safeTone,
            text,
            title,
            visible: true,
            paused: false,
            duration: TOAST_DURATION[safeTone],
            remaining: TOAST_DURATION[safeTone],
            startedAt: Date.now(),
            timer: null,
        });
        this.items.push(toast);
        this.items.filter((t) => t.visible).slice(0, -TOAST_MAX).forEach((t) => this.dismiss(t));
        this.schedule(toast);
    },

    schedule(toast) {
        toast.startedAt = Date.now();
        toast.timer = setTimeout(() => this.dismiss(toast), toast.remaining);
    },

    pause(toast) {
        if (toast.paused || !toast.visible) return;
        clearTimeout(toast.timer);
        toast.remaining = Math.max(0, toast.remaining - (Date.now() - toast.startedAt));
        toast.paused = true;
    },

    resume(toast) {
        if (!toast.paused || !toast.visible) return;
        toast.paused = false;
        this.schedule(toast);
    },

    dismiss(toast) {
        clearTimeout(toast.timer);
        toast.visible = false;
        // On retire l'élément une fois l'animation de sortie jouée.
        setTimeout(() => { this.items = this.items.filter((t) => t.id !== toast.id); }, 250);
    },

    dismissAll() {
        [...this.items].forEach((toast) => this.dismiss(toast));
    },
}));

/* -------------------------------------------------------------------------------------------------
 * Confirmation stylée : <form data-confirm="Supprimer cette matière ?"> remplace window.confirm.
 * ---------------------------------------------------------------------------------------------- */
Alpine.data('confirmDialog', () => ({
    open: false,
    message: '',
    title: '',
    label: '',
    form: null,

    init() {
        document.addEventListener(
            'submit',
            (event) => {
                const form = event.target;
                if (!(form instanceof HTMLFormElement) || !form.dataset.confirm || form.dataset.confirmed) {
                    return;
                }
                event.preventDefault();
                this.form = form;
                this.message = form.dataset.confirm;
                this.title = form.dataset.confirmTitle ?? 'Confirmer la suppression';
                this.label = form.dataset.confirmLabel ?? 'Supprimer';
                this.open = true;
                this.$nextTick(() => this.$refs.cancel?.focus());
            },
            true,
        );
    },

    accept() {
        if (!this.form) {
            return;
        }
        this.form.dataset.confirmed = '1';
        this.open = false;
        this.form.submit();
    },

    cancel() {
        this.open = false;
        this.form = null;
    },
}));

/* -------------------------------------------------------------------------------------------------
 * Palette de recherche (Ctrl + K) : pages de l'espace et, pour l'administration, recherche d'élèves
 * et d'utilisateurs.
 * ---------------------------------------------------------------------------------------------- */
Alpine.data('commandPalette', (items = [], searches = []) => ({
    open: false,
    query: '',
    active: 0,

    init() {
        window.addEventListener('keydown', (event) => {
            const typing = ['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName) || document.activeElement?.isContentEditable;
            if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                this.toggle();
            } else if (event.key === '/' && !typing && !this.open) {
                event.preventDefault();
                this.show();
            }
        });
        window.addEventListener('open-palette', () => this.show());
    },

    get results() {
        const query = normalize(this.query);
        const pages = items
            .filter((item) => !query || normalize(`${item.label} ${item.group}`).includes(query))
            .map((item) => ({ ...item, kind: 'page' }));
        const lookups = query
            ? searches.map((search) => ({
                  label: `Rechercher « ${this.query.trim()} » dans ${search.label}`,
                  group: 'Recherche',
                  href: `${search.url}?q=${encodeURIComponent(this.query.trim())}`,
                  icon: search.icon,
                  kind: 'search',
              }))
            : [];
        return [...lookups, ...pages];
    },

    show() {
        this.open = true;
        this.query = '';
        this.active = 0;
        this.$nextTick(() => this.$refs.input?.focus());
    },

    toggle() {
        this.open ? (this.open = false) : this.show();
    },

    move(step) {
        const total = this.results.length;
        if (total) {
            this.active = (this.active + step + total) % total;
            this.$nextTick(() => this.$refs.list?.querySelector('[data-active="true"]')?.scrollIntoView({ block: 'nearest' }));
        }
    },

    go(index = this.active) {
        const result = this.results[index];
        if (result) {
            window.location.href = result.href;
        }
    },
}));

Alpine.data('releveGrid', releveGrid);

Alpine.start();
