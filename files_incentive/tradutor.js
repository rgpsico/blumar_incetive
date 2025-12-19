/* ========================================================
   GOOGLE TRANSLATE – VERSÃO FINAL 100% FUNCIONAL 2025
   Troca bandeira + texto + emoji | Nunca duplica domínio
   ======================================================== */
alert("aaa")

const BASE_URL = "https://www.blumar.com.br";
const STORAGE_KEY = 'selectedLanguageLabelNew';
const LEGACY_KEY = 'selectedLanguage';
const LEGACY_LABEL_KEY = 'selectedLanguageLabel';


document.addEventListener('DOMContentLoaded', () => {

    const LANGUAGE_PRESETS = {
    pt: { label: "Português", flag: "files_incentive/img/flags/br.png", emoji: "🇧🇷" },
    en: { label: "English", flag: "files_incentive/img/flags/us.png", emoji: "🇺🇸" },
    es: { label: "Español", flag: "files_incentive/img/flags/es.png", emoji: "🇪🇸" },
    fr: { label: "Français", flag: "files_incentive/img/flags/france.png", emoji: "🇫🇷" },
    de: { label: "Deutsch", flag: "files_incentive/img/flags/germany.png", emoji: "🇩🇪" },
    it: { label: "Italiano", flag: "files_incentive/img/flags/italy.png", emoji: "🇮🇹" },
    ja: { label: "日本語", flag: "files_incentive/img/flags/japan.png", emoji: "🇯🇵" },
    ar: { label: "Arabic", flag: "files_incentive/img/flags/saudi.png", emoji: "🇸🇦" }
};

});
function normalizePath(path) {
    if (!path) return '';
    return path.replace(/^https?:\/\/(www\.)?blumar\.com\.br\/?/i, '').replace(/^\/+/, '');
}

function translateTo(lang) {
    let attempts = 0;
    const tryTranslate = () => {
        const select = document.querySelector("select.goog-te-combo");
        if (select && select.options.length > 0) {
            select.value = lang;
            select.dispatchEvent(new Event('change', { bubbles: true }));
            return;
        }
        if (attempts++ < 50) setTimeout(tryTranslate, 200);
    };
    tryTranslate();
}

// ATUALIZAÇÃO CORRETA DO BOTÃO (bandeira + texto + emoji)
function updateLanguageButton(flagPath, label, flagEmoji = '') {
    const btn = document.getElementById('translateBtn');
    if (!btn) return;

    const img = btn.querySelector('img.bandeiras_drop');
    const labelSpan = btn.querySelector('.drop_label');
    const emojiSpan = btn.querySelector('.drop_flag_emoji');

    const cleanPath = normalizePath(flagPath);
    const fullSrc = BASE_URL + '/' + cleanPath;

    // Atualiza a bandeira
    if (img) {
        img.src = fullSrc;
        img.alt = label;
        img.style.display = 'inline-block';
    }

    // Atualiza o TEXTO (agora GARANTIDO!)
    if (labelSpan) {
        labelSpan.textContent = label;
    } else {
        // Se não tiver problema com o span, força direto no botão
        // (garante que o texto sempre mude)
        const textNode = Array.from(btn.childNodes).find(node => node.nodeType === 3);
        if (textNode) textNode.textContent = ' ' + label;
    }

    // Atualiza o emoji
    if (emojiSpan) {
        if (flagEmoji) {
            emojiSpan.textContent = flagEmoji;
            emojiSpan.style.display = 'inline-block';
        } else {
            emojiSpan.style.display = 'none';
        }
    }
}

// FUNÇÃO ÚNICA — use em todos os links
function translateLanguage(lang, flagPath, label, flagEmoji = '') {
    const cleanPath = normalizePath(flagPath);

    // Atualiza visual imediatamente
    updateLanguageButton(cleanPath, label, flagEmoji);

    // Salva formato novo (JSON)
    localStorage.setItem(STORAGE_KEY, JSON.stringify({
        lang,
        flagPath: cleanPath,
        label,
        flagEmoji
    }));

    // Salva formato antigo (compatível com site legado)
    const legacyHTML = `<img class="bandeiras_drop" src="images/bandeiras/${lang}.jpg" alt="${label}"> ${label}`;
    localStorage.setItem(LEGACY_KEY, lang);
    localStorage.setItem(LEGACY_LABEL_KEY, legacyHTML);

    // Traduz
    translateTo(lang);

    // Fecha dropdown
    const dropdown = document.getElementById('langDropdown');
    if (dropdown) dropdown.classList.remove('show');
}

// Fecha ao clicar fora
document.addEventListener('click', () => {
    const d = document.getElementById('langDropdown');
    if (d) d.classList.remove('show');
});

// INICIALIZAÇÃO
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('translateBtn');
    const dropdown = document.getElementById('langDropdown');

    if (btn && dropdown) {
        btn.addEventListener('click', e => {
            e.stopPropagation();
            dropdown.classList.toggle('show');
        });
    }

    const voltar_storage = localStorage.getItem('selectedLanguage');
    // Restaura idioma salvo
    const saved = localStorage.getItem(STORAGE_KEY);
    if (saved) {
        try {
            const data = JSON.parse(saved);
            updateLanguageButton(data.flagPath, data.label, data.flagEmoji || '');
            translateTo(data.lang);
            return;
        } catch (e) {}
    }

    // Legado
    const legLang = localStorage.getItem(LEGACY_KEY);
    const legLabel = localStorage.getItem(LEGACY_LABEL_KEY);
    if (legLang && legLabel) {
        btn.innerHTML = legLabel;
        translateTo(legLang);
        return;
    }

    // Padrão: Português
    updateLanguageButton('files_incentive/img/flags/br.png', 'Português');
    translateTo('pt');
});
