/**
 * Consentimento de cookies (LGPD).
 * Categorias: "necessarios" (sempre ativos) e "terceiros" (estatística/serviços de terceiros:
 * Google Maps, widget de avaliações e Google Analytics). Nada de terceiros carrega antes do aceite.
 */
const STORAGE_KEY = 'bs_consentimento_v1';

function readStored() {
    try {
        return JSON.parse(window.localStorage.getItem(STORAGE_KEY) ?? 'null');
    } catch {
        return null;
    }
}

/**
 * Insere um HTML que pode conter <script>, garantindo que os scripts executem.
 */
export function injectHtml(target, html) {
    const template = document.createElement('template');
    template.innerHTML = html;

    template.content.querySelectorAll('script').forEach((oldScript) => {
        const script = document.createElement('script');
        [...oldScript.attributes].forEach((attr) => script.setAttribute(attr.name, attr.value));
        script.textContent = oldScript.textContent;
        oldScript.replaceWith(script);
    });

    target.replaceChildren(template.content);
}

function loadAnalytics(measurementId) {
    if (!measurementId || window.gtag) {
        return;
    }

    const script = document.createElement('script');
    script.async = true;
    script.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(measurementId)}`;
    document.head.appendChild(script);

    window.dataLayer = window.dataLayer || [];
    window.gtag = function gtag() {
        window.dataLayer.push(arguments);
    };
    window.gtag('js', new Date());
    window.gtag('config', measurementId, { anonymize_ip: true });
}

export default function registerConsent(Alpine) {
    const stored = readStored();

    Alpine.store('consent', {
        decided: stored !== null,
        terceiros: stored?.terceiros === true,
        panelOpen: false,

        save(terceiros) {
            this.terceiros = terceiros;
            this.decided = true;
            this.panelOpen = false;
            window.localStorage.setItem(
                STORAGE_KEY,
                JSON.stringify({ terceiros, data: new Date().toISOString() }),
            );
            this.apply();
        },

        acceptAll() {
            this.save(true);
        },

        rejectOptional() {
            this.save(false);
        },

        openPanel() {
            this.panelOpen = true;
        },

        apply() {
            if (this.terceiros) {
                const meta = document.querySelector('meta[name="ga4-id"]');
                loadAnalytics(meta?.getAttribute('content'));
            }
        },
    });

    /**
     * Bloco que só carrega conteúdo de terceiros após consentimento
     * (ou após clique explícito em "Carregar", que vale só para aquele bloco).
     */
    Alpine.data('thirdPartyEmbed', () => ({
        loaded: false,

        init() {
            this.$watch('$store.consent.terceiros', (value) => value && this.load());
            if (Alpine.store('consent').terceiros) {
                this.load();
            }
        },

        load() {
            if (this.loaded) {
                return;
            }
            this.loaded = true;
            const template = this.$refs.content;
            if (template) {
                injectHtml(this.$refs.target, template.innerHTML);
            }
        },
    }));

    document.addEventListener('alpine:initialized', () => Alpine.store('consent').apply());
}
