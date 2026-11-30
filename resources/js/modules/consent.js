/**
 * Banner de consentimiento + Consent Mode v2.
 *
 * El estado por defecto ("denied" en todo salvo security_storage) ya lo declara
 * components/analytics/gtm.blade.php ANTES de cargar GTM. Este modulo solo se
 * encarga de la decision de la persona: pintar el banner si no hay decision
 * vigente, actualizar el consentimiento cuando la haya y volver a abrir el
 * banner desde el boton «Configurar cookies» del pie.
 *
 * Por que importa para SEO/medicion: sin Consent Mode, quien rechaza cookies
 * desaparece de GA4 por completo. Con Consent Mode, Google recibe pings sin
 * cookies y modela esas conversiones, asi que los datos con los que se juzga
 * el plan de contenidos son bastante mas fiables.
 */
const CLAVE = 'rankpro_consent';

const TODO_CONCEDIDO = {
    ad_storage: 'granted',
    ad_user_data: 'granted',
    ad_personalization: 'granted',
    analytics_storage: 'granted',
    functionality_storage: 'granted',
    personalization_storage: 'granted',
    security_storage: 'granted',
};

const SOLO_NECESARIO = {
    ad_storage: 'denied',
    ad_user_data: 'denied',
    ad_personalization: 'denied',
    analytics_storage: 'denied',
    functionality_storage: 'denied',
    personalization_storage: 'denied',
    security_storage: 'granted',
};

/**
 * Cookies que Google y Microsoft Clarity escriben en NUESTRO dominio al aceptar
 * (GA4, Google Ads, Clarity: _clck y _clsk). Las de dominios ajenos (IDE en
 * doubleclick.net, MUID/CLID en dominios de Microsoft) no se pueden borrar desde
 * aqui; la politica de cookies lo explica.
 */
const COOKIES_DE_MEDICION = /^(_ga|_ga_.+|_gid|_gat.*|_gcl_.+|_clck|_clsk)$/;

const almacenamientoDisponible = () => {
    try {
        window.localStorage.setItem('__rp', '1');
        window.localStorage.removeItem('__rp');
        return true;
    } catch (e) {
        return false;
    }
};

const decisionVigente = (dias) => {
    if (!almacenamientoDisponible()) {
        return null;
    }

    try {
        const guardado = JSON.parse(window.localStorage.getItem(CLAVE));

        if (!guardado || !guardado.ts) {
            return null;
        }

        return Date.now() - guardado.ts < dias * 86400000 ? guardado.estado : null;
    } catch (e) {
        return null;
    }
};

const guardarDecision = (estado) => {
    if (almacenamientoDisponible()) {
        window.localStorage.setItem(CLAVE, JSON.stringify({ estado, ts: Date.now() }));
    }
};

/**
 * Al retirar el consentimiento no basta con dejar de escribir: las cookies que
 * ya estaban seguirian ahi hasta caducar (hasta 2 anos en _ga). Se borran en el
 * host actual y en cada dominio padre, porque GA4 las escribe en el dominio
 * raiz (.rankprosolutions.com.mx) aunque se visite www.
 */
const borrarCookiesDeMedicion = () => {
    const partes = window.location.hostname.split('.');
    const dominios = [''];

    for (let i = 0; i < partes.length - 1; i += 1) {
        dominios.push(`; domain=.${partes.slice(i).join('.')}`);
    }

    document.cookie.split(';').forEach((par) => {
        const nombre = par.split('=')[0].trim();

        if (COOKIES_DE_MEDICION.test(nombre)) {
            dominios.forEach((dominio) => {
                document.cookie = `${nombre}=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/${dominio}`;
            });
        }
    });
};

const aplicar = (estado) => {
    // gtag() lo define el bloque inline de gtm.blade.php. Si GTM no esta activo
    // (entorno local, sin GTM_ID) no existe: guardamos la decision igual, para
    // que el banner no reaparezca, pero no hay nada que actualizar.
    if (typeof window.gtag === 'function') {
        window.gtag('consent', 'update', estado);
    }

    if (estado.analytics_storage !== 'granted') {
        borrarCookiesDeMedicion();
    }

    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
        event: 'consentimiento_actualizado',
        consentimiento: estado.analytics_storage === 'granted' ? 'aceptado' : 'rechazado',
    });
};

document.addEventListener('DOMContentLoaded', () => {
    const banner = document.querySelector('[data-cookie-banner]');

    if (!banner) {
        return;
    }

    const dias = Number(banner.dataset.dias || 180);

    // Se muestra con clase, no con display inline, para que el CSS controle la
    // animacion y para que el banner no ocupe espacio en el HTML inicial.
    const mostrar = () => {
        banner.removeAttribute('hidden');
        banner.classList.add('is-visible');
    };

    const cerrar = (estado) => {
        guardarDecision(estado);
        aplicar(estado);
        banner.classList.remove('is-visible');
        banner.setAttribute('hidden', '');
    };

    banner.querySelector('[data-cookie-aceptar]')?.addEventListener('click', () => cerrar(TODO_CONCEDIDO));
    banner.querySelector('[data-cookie-rechazar]')?.addEventListener('click', () => cerrar(SOLO_NECESARIO));

    // «Configurar cookies» (pie): reabre el banner aunque haya decision vigente,
    // para poder retirar el consentimiento con la misma facilidad con que se dio.
    // El foco va al banner para que teclado y lector de pantalla lleguen a el.
    document.querySelectorAll('[data-cookie-configurar]').forEach((boton) => {
        boton.addEventListener('click', () => {
            mostrar();
            banner.focus();
        });
    });

    // La politica de cookies promete que la decision se puede cambiar en cualquier
    // momento: este boton (en /politica-de-cookies) vuelve a abrir el mismo banner.
    // La decision nueva sobrescribe la anterior al pulsar una de sus dos opciones.
    document.querySelectorAll('[data-cookie-reabrir]').forEach((boton) => {
        boton.addEventListener('click', mostrar);
    });

    if (!decisionVigente(dias)) {
        mostrar();
    }
});
