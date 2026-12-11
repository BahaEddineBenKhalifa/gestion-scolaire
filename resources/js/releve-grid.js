/* -------------------------------------------------------------------------------------------------
 * Grille de vérification d'un relevé OCR, sur le modèle de la visionneuse du service OCR :
 *   ok       lu avec certitude : retenu tel quel ;
 *   concord  « à confirmer » pour l'OCR, mais lecture assez sûre (≥ 20 %, quart de point) : vert doux ;
 *   confirm  à confirmer, confiance faible ou valeur inhabituelle : un clic (✓) si c'est juste ;
 *   check    à regarder sur le scan : lecteurs en désaccord, nombre de chiffres… (rien de pré-rempli,
 *            les valeurs candidates sont proposées, la suggérée est soulignée) ;
 *   error    aucune valeur exploitable ; empty : rien d'écrit (à saisir) ; mark : mot au lieu d'une note.
 * « Valider le relevé » enregistre toutes les cellules : celles que l'utilisateur n'a pas touchées
 * partent avec la valeur lue par l'OCR (le candidat suggéré pour « check »).
 * ---------------------------------------------------------------------------------------------- */

const FLAG_TEXT = {
    touches_border: 'touche le bord', low_confidence: 'confiance faible', unreadable: 'illisible',
    not_a_number: 'pas un nombre', multiple_values: 'plusieurs valeurs', out_of_range: 'hors barème',
    column_missing: 'colonne absente', readers_disagree: 'lecteurs en désaccord', invalid_decimal: 'décimale invalide',
    small_mark: 'petite marque', digit_in_tens_box: 'case des dizaines seule', digit_count_mismatch: 'nombre de chiffres',
    tick_without_digits: 'coche sans chiffre', arabic_digits: 'chiffres arabes', teacher_lookalike: 'chiffre ambigu',
    overwritten_digit: 'chiffre surchargé', word_mark: 'mot', missing_digit: 'chiffre manquant',
    reading_inconsistent: 'lectures incohérentes',
};

const WHY_TEXT = {
    readers_disagree: 'les deux lecteurs donnent des valeurs différentes',
    digit_count_mismatch: 'un lecteur voit un autre nombre de chiffres que de cases remplies',
    teacher_lookalike: 'cet enseignant écrit souvent ce chiffre comme un autre',
    low_confidence: 'un lecteur n’est pas sûr de lui',
    missing_digit: 'un chiffre semble manquer',
    touches_border: 'l’encre déborde de la case',
    digit_in_tens_box: 'un seul chiffre, écrit dans la case des dizaines',
    out_of_range: 'valeur hors du barème',
    invalid_decimal: 'décimale non autorisée',
    unreadable: 'rien n’a pu être lu',
    not_a_number: 'la lecture n’est pas un nombre',
    arabic_digits: 'chiffres arabes lus',
    overwritten_digit: 'une case contient un chiffre corrigé : le plus net est suggéré',
    word_mark: 'un mot plutôt qu’une note',
    column_missing: 'la colonne n’a pas été trouvée sur la fiche',
    reading_inconsistent: 'les lectures ne concordent pas entre elles',
};

const DECISION_TEXT = {
    readers_agree: 'les deux lecteurs sont d’accord et sûrs d’eux',
    validator_confirmed: 'les lecteurs sont d’accord, l’un hésitait, le validateur a confirmé',
    validator_tie_break: 'les lecteurs divergeaient, le validateur a tranché',
    impossible_rejected: 'suggestion : l’autre lecture n’a pas le bon nombre de chiffres pour les cases',
    out_of_range_rejected: 'suggestion : l’autre lecture n’est pas une note possible',
    box_tie_break: 'suggestion : chaque lecteur, case par case, donne cette valeur',
    validator_count_confirmed: 'l’autre lecture a un mauvais nombre de chiffres ; le validateur lit celle-ci',
    validator_supports: 'valeur suggérée, lue aussi par le validateur',
    dashes: 'seuls des tirets sont écrits (- - - -)',
    mark_suggested: 'suggestion : le validateur lit ce mot dans la case',
};

const LEVEL = {
    ok: { label: 'Lue', cell: 'bg-[#e6f5ed] text-[#0f7a47] shadow-[inset_4px_0_0_#0f7a47]', chip: 'bg-[#e6f5ed] text-[#0f7a47] ring-[#0f7a47]/25', dot: 'bg-[#3fbf7f]' },
    concord: { label: 'Concordante', cell: 'bg-[#f1f9ec] text-[#3d7a2a] shadow-[inset_4px_0_0_#8cc37a]', chip: 'bg-[#f1f9ec] text-[#3d7a2a] ring-[#8cc37a]/40', dot: 'bg-[#8cc37a]' },
    confirm: { label: 'À confirmer', cell: 'bg-[#fff3c4] text-[#946200] shadow-[inset_4px_0_0_#946200]', chip: 'bg-[#fff3c4] text-[#946200] ring-[#946200]/25', dot: 'bg-[#e0a91c]' },
    check: { label: 'À vérifier', cell: 'bg-[#ffe4e0] text-[#d0352a] shadow-[inset_4px_0_0_#d0352a]', chip: 'bg-[#ffe4e0] text-[#d0352a] ring-[#d0352a]/25', dot: 'bg-[#f0584b]' },
    error: { label: 'Erreur', cell: 'bg-[#fbe3ec] text-[#9e1a4a] shadow-[inset_4px_0_0_#9e1a4a]', chip: 'bg-[#fbe3ec] text-[#9e1a4a] ring-[#9e1a4a]/25', dot: 'bg-[#d6457a]' },
    empty: { label: 'Vide', cell: 'bg-[repeating-linear-gradient(135deg,#f1f4f8_0_4px,#dfe5ee_4px_6px)] text-[#5b6b82] shadow-[inset_4px_0_0_#5b6b82]', chip: 'bg-[#f1f4f8] text-[#5b6b82] ring-[#5b6b82]/25', dot: 'bg-[#8b9ab0]' },
    mark: { label: 'Mention', cell: 'bg-[#efe9fc] text-[#6c3fc4] shadow-[inset_4px_0_0_#6c3fc4]', chip: 'bg-[#efe9fc] text-[#6c3fc4] ring-[#6c3fc4]/25', dot: 'bg-[#9a72ec]' },
    done: { label: 'Revue', cell: 'bg-[#e6efff] text-[#1d5fd1] shadow-[inset_4px_0_0_#1d5fd1]', chip: 'bg-[#e6efff] text-[#1d5fd1] ring-[#1d5fd1]/25', dot: 'bg-[#1d5fd1]' },
    off: { label: 'Non rattachée', cell: 'bg-slate-50 text-slate-400', chip: 'bg-slate-100 text-slate-500 ring-slate-300', dot: 'bg-slate-300' },
};

const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

export const fmt = (v) => (v === null || v === undefined || v === '' ? '' : String(v).replace('.', ','));
const parse = (text) => {
    const clean = String(text ?? '').trim().replace(',', '.').replace(/\s/g, '');
    return clean !== '' && !Number.isNaN(Number(clean)) ? Number(clean) : null;
};
const engineName = (engine) => (engine || '').replace(/_PP-OCRv5_mobile_rec$/, '').replace(/^en$/, 'lecteur EN').replace(/^latin$/, 'lecteur latin');

export default (grille, bareme = 20, anciennes = null) => ({
    g: grille,
    bareme,
    values: {},   // clé « élève:colonne » → valeur retenue (texte)
    review: {},   // clé → 'confirmed' | 'corrected' | 'entered' | 'saved' | 'auto'
    editing: null,
    draft: '',
    draftError: '',
    showScans: true,
    plain: false,
    flash: null,
    LEVEL,

    init() {
        for (const row of this.g.lignes) {
            for (const col of this.g.colonnes) {
                const cell = row.cellules[col.id];
                if (!this.mapped(row, col)) continue;
                const key = this.key(row, col);
                if (cell.note && cell.note.statut === 'validee') {
                    this.values[key] = fmt(cell.note.valeur);
                    this.review[key] = 'saved';
                } else if (this.level(cell) === 'ok' && cell.value !== null) {
                    this.values[key] = fmt(cell.value);
                    this.review[key] = 'auto';
                }
            }
        }
        // Après une erreur de validation : on reprend ce qui avait été saisi.
        if (anciennes && typeof anciennes === 'object') {
            for (const [sid, cols] of Object.entries(anciennes)) {
                for (const [cid, v] of Object.entries(cols || {})) {
                    if (v !== null && v !== '') {
                        this.values[`${sid}:${cid}`] = v;
                        this.review[`${sid}:${cid}`] = 'corrected';
                    }
                }
            }
        }
    },

    key: (row, col) => `${row.id}:${col.id}`,
    mapped: (row, col) => !!row.eleve && !!col.enseignementId,
    cell(row, col) { return row.cellules[col.id]; },

    /** Niveau d'affichage d'une cellule, tel que lu par l'OCR. */
    level(cell) {
        if (!cell) return 'empty';
        if (cell.mark && cell.value !== null && cell.value < 0) return 'mark';
        if (cell.status === 'ok') return 'ok';
        if (cell.status === 'review') return cell.level === 'check' ? 'check' : (cell.level === 'concordant' ? 'concord' : 'confirm');
        if (cell.status === 'error') return 'error';
        if (cell.status === 'empty') return 'empty';
        return cell.level === 'check' ? 'check' : 'confirm';
    },

    state(row, col) {
        if (!this.mapped(row, col)) return 'off';
        const r = this.review[this.key(row, col)];
        if (r && r !== 'auto') return 'done';
        return this.level(this.cell(row, col));
    },

    cellClass(row, col) {
        const st = this.state(row, col);
        return this.plain ? 'bg-white text-slate-900' : LEVEL[st].cell;
    },

    /** Ce que la case affiche : la valeur retenue, sinon la lecture (candidats pour « check »). */
    display(row, col) {
        const key = this.key(row, col);
        const cell = this.cell(row, col);
        if (this.review[key] && this.review[key] !== 'auto') return esc(this.values[key]) || '—';
        if (this.level(cell) === 'check' && cell.candidates?.length) {
            return cell.candidates.map((c) => (c.suggested ? `<u class="decoration-2 underline-offset-4">${fmt(c.value)}</u>` : fmt(c.value))).join(' <span class="opacity-40">/</span> ');
        }
        if (cell.value !== null && cell.value !== undefined) return fmt(cell.value);
        return this.level(cell) === 'empty' ? 'à saisir' : '?';
    },

    tag(row, col) {
        if (!this.mapped(row, col)) return '';
        const r = this.review[this.key(row, col)];
        if (r === 'saved') return '✓ ENREGISTRÉE';
        if (r === 'confirmed') return '✓ CONFIRMÉE';
        if (r === 'corrected') return '✎ CORRIGÉE';
        if (r === 'entered') return '✎ SAISIE';
        const lvl = this.level(this.cell(row, col));
        return { concord: 'CONCORDANTE', confirm: 'CONFIRMER', check: 'VÉRIFIER', error: 'ERREUR', empty: 'VIDE', mark: 'MENTION' }[lvl] ?? '';
    },

    flagsText(cell) {
        // Vert = lecture retenue : on n'affiche pas d'alerte qui contredirait la couleur.
        if (['ok', 'concord'].includes(this.level(cell))) return '';
        return (cell?.flags || []).filter((f) => f !== 'low_confidence' || cell.status !== 'error').map((f) => FLAG_TEXT[f] || f).join(' · ');
    },

    confidence(cell) {
        return cell?.confidence !== null && cell?.confidence !== undefined && cell.status !== 'empty' ? `${Math.round(cell.confidence * 100)} %` : '';
    },

    title(row, col) {
        const cell = this.cell(row, col);
        const lines = [`${row.name} — ${col.label}${col.matiere ? ` (${col.matiere})` : ''}`];
        if (cell.raw) lines.push(`Texte lu : « ${cell.raw} »`);
        for (const r of cell.readings || []) lines.push(`  ${engineName(r.engine)}${r.role === 'box' ? ' (case par case)' : ''} : « ${r.text} » ${r.confidence !== null ? Math.round(r.confidence * 100) + ' %' : ''}`);
        if (cell.decision) lines.push(DECISION_TEXT[cell.decision] || cell.decision);
        if (cell.flags?.length) lines.push(`Signaux : ${cell.flags.map((f) => FLAG_TEXT[f] || f).join(', ')}`);
        if (!this.mapped(row, col)) lines.push(row.eleve ? 'Matière non rattachée à un enseignement' : 'Élève inconnu dans la classe');
        return lines.join('\n');
    },

    /* --- Actions ----------------------------------------------------------------------------- */

    confirm(row, col) {
        const cell = this.cell(row, col);
        if (!this.mapped(row, col) || cell.value === null) return;
        const key = this.key(row, col);
        this.values[key] = fmt(cell.value);
        this.review[key] = 'confirmed';
    },

    open(row, col) {
        if (!this.mapped(row, col)) return;
        const key = this.key(row, col);
        const cell = this.cell(row, col);
        const lvl = this.level(cell);
        this.editing = { row, col };
        this.draftError = '';
        // Comme la visionneuse : jamais de valeur pré-remplie pour « check », « error » ou « empty ».
        this.draft = this.review[key] ? this.values[key] ?? '' : ['ok', 'concord', 'confirm'].includes(lvl) ? fmt(cell.value) : '';
        this.$nextTick(() => this.$refs.draft?.select());
    },

    close() { this.editing = null; },

    pick(value) { this.draft = fmt(value); this.apply(); },

    apply() {
        const { row, col } = this.editing;
        const key = this.key(row, col);
        const cell = this.cell(row, col);
        if (String(this.draft).trim() === '') {
            delete this.values[key];
            delete this.review[key];
            this.close();
            return;
        }
        const v = parse(this.draft);
        if (v === null || v < 0 || v > this.bareme) {
            this.draftError = `Saisissez une note entre 0 et ${this.bareme} (ex. 12,75).`;
            return;
        }
        this.values[key] = fmt(v);
        this.review[key] = cell.value !== null && Math.abs(v - cell.value) < 0.001 ? 'confirmed' : (cell.value === null ? 'entered' : 'corrected');
        this.close();
        this.moveNext(row, col);
    },

    /** Après une décision, l'éditeur passe à la prochaine cellule qui reste à revoir. */
    moveNext(row, col) {
        const cells = [];
        for (const r of this.g.lignes) for (const c of this.g.colonnes) cells.push([r, c]);
        const start = cells.findIndex(([r, c]) => r === row && c === col);
        for (let i = 1; i < cells.length; i++) {
            const [r, c] = cells[(start + i) % cells.length];
            if (this.needsLook(r, c)) {
                this.highlight(r, c);
                return;
            }
        }
    },

    highlight(row, col) {
        this.flash = this.key(row, col);
        document.getElementById(`cell-${row.id}-${col.id}`)?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        setTimeout(() => { if (this.flash === this.key(row, col)) this.flash = null; }, 1600);
    },

    focusIssue(issue) {
        const row = this.g.lignes.find((r) => r.id === String(issue.studentId));
        const col = this.g.colonnes.find((c) => c.id === String(issue.subjectId));
        if (row && col) this.highlight(row, col);
    },

    /* --- Compteurs ---------------------------------------------------------------------------- */

    /** Cellule jaune ou rouge que l'utilisateur n'a pas encore traitée. */
    needsLook(row, col) {
        return this.mapped(row, col) && !this.review[this.key(row, col)]
            && !['ok', 'concord'].includes(this.level(this.cell(row, col)));
    },

    get remaining() {
        const out = [];
        for (const row of this.g.lignes) for (const col of this.g.colonnes) if (this.needsLook(row, col)) out.push({ row, col });
        return out;
    },

    /** Ouvre la prochaine cellule jaune ou rouge non traitée. */
    openNext() {
        const next = this.remaining[0];
        if (next) { this.highlight(next.row, next.col); this.open(next.row, next.col); }
    },

    /**
     * Valeur que l'OCR propose pour une cellule non revue : sa lecture, ou le candidat suggéré pour
     * « check ». null si rien d'utilisable (erreur, case vide, mention, hors barème).
     */
    ocrValue(cell) {
        const lvl = this.level(cell);
        if (lvl === 'error' || lvl === 'empty' || lvl === 'mark') return null;
        let v = cell.value;
        if (lvl === 'check') v = cell.candidates?.find((c) => c.suggested)?.value ?? cell.value;
        return v !== null && v !== undefined && v >= 0 && v <= this.bareme ? v : null;
    },

    /**
     * Ce que « Valider le relevé » enregistre : TOUTES les cellules rattachées. L'utilisateur a relu
     * le relevé ; il n'a corrigé que ce qui était faux. Une cellule non touchée part donc avec la
     * valeur lue par l'OCR. Seules les cellules sans aucune valeur restent de côté.
     */
    get envoi() {
        const items = []; const missing = []; let fromOcr = 0;
        for (const row of this.g.lignes) {
            for (const col of this.g.colonnes) {
                if (!this.mapped(row, col)) continue;
                const key = this.key(row, col);
                const r = this.review[key];
                if (r === 'saved') continue;
                let value = r ? this.values[key] : null;
                if (!value) {
                    const v = this.ocrValue(this.cell(row, col));
                    if (v === null) { missing.push({ row, col }); continue; }
                    value = fmt(v);
                    if (r !== 'auto') fromOcr++;
                }
                items.push({ name: `cellules[${row.id}][${col.id}]`, value });
            }
        }
        return { items, fromOcr, missing };
    },

    get pending() { return this.envoi.items; },

    /** Amène l'utilisateur sur la première cellule qui n'a aucune valeur. */
    showMissing() {
        const first = this.envoi.missing[0];
        if (first) this.open(first.row, first.col);
    },

    /** Valeur qui sera enregistrée pour une cellule : la décision de l'utilisateur, sinon la lecture OCR. */
    finalValue(row, col) {
        const key = this.key(row, col);
        return this.review[key] ? parse(this.values[key]) : this.ocrValue(this.cell(row, col));
    },

    rowAverage(row) {
        if (!row.eleve) return '';
        const vals = this.g.colonnes.map((col) => this.finalValue(row, col)).filter((v) => v !== null);
        return vals.length === this.g.colonnes.length && vals.length ? fmt(Math.round((vals.reduce((a, b) => a + b, 0) / vals.length) * 100) / 100) : '';
    },

    why(cell) {
        const parts = (cell?.flags || []).map((f) => WHY_TEXT[f] || FLAG_TEXT[f] || f);
        if (cell?.decision && DECISION_TEXT[cell.decision]) parts.push(DECISION_TEXT[cell.decision]);
        return parts.join(' · ') || (cell?.status === 'ok' ? 'lue avec certitude par les deux lecteurs' : '');
    },

    engineName,
    fmt,
});
