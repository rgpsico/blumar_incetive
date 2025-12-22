const LANG_STORAGE_KEY = 'selectedLanguageLabelNew';
const BASE_URL = window.BASE_URL || window.location.origin;

function resolveFlagSrc(flagPath) {
    if (!flagPath) return '';
    if (/^https?:\/\//i.test(flagPath)) return flagPath;
    return BASE_URL.replace(/\/+$/, '') + '/' + String(flagPath).replace(/^\/+/, '');
}

        function translateTo(lang) {
            let attempts = 0;
            const maxAttempts = 50;

            function tryTranslate() {
                const select = document.querySelector("select.goog-te-combo");

                if (select) {
                    select.value = lang;

                    // evento do Google
                    select.dispatchEvent(new Event("change", {
                        bubbles: true
                    }));

                    console.log("Idioma altesssrado para:", lang);
                    return;
                }

                attempts++;

                if (attempts < maxAttempts) {
                    console.log("Tentando carregar tradutor... tentativa " + attempts);
                    setTimeout(tryTranslate, 200);
                } else {
                    console.error("Google Translate não carregou.");
                }
            }

            tryTranslate();
        }

        function updateLanguageButtonHome(flagPath, label, flagEmoji) {
            const btn = document.getElementById('translateBtn');
            const labelSpan = document.querySelector('.drop_label');
            const img = btn ? btn.querySelector('img.bandeiras_drop') : null;
            const emojiSpan = btn ? btn.querySelector('.drop_flag_emoji') : null;
            img.src  = '';
            if (img) {
                if (flagPath) {
                    // monta o caminho final automaticamente
                    img.src = resolveFlagSrc(flagPath);
                    img.style.display = 'inline-block';
                } else {
                    img.style.display = 'none';
                }
            }

            if (emojiSpan) {
                if (flagEmoji) {
                    emojiSpan.textContent = flagEmoji;
                    emojiSpan.style.display = 'inline-block';
                } else {
                    emojiSpan.style.display = 'none';
                }
            }

            if (labelSpan && label) {
                labelSpan.textContent = label;
            }
        }


        function updateLanguageButtonPage(flagPath, label, flagEmoji) {
            const btn = document.getElementById('translateBtn');
            const labelSpan = document.querySelector('.drop_label');
            const img = btn ? btn.querySelector('img.bandeiras_drop') : null;
            const emojiSpan = btn ? btn.querySelector('.drop_flag_emoji') : null;

            if (img) {
                if (flagPath) {
                    // monta o caminho final automaticamente
                    img.src = resolveFlagSrc(flagPath);
                    img.style.display = 'inline-block';
                } else {
                    img.style.display = 'none';
                }
            }

            if (emojiSpan) {
                if (flagEmoji) {
                    emojiSpan.textContent = flagEmoji;
                    emojiSpan.style.display = 'inline-block';
                } else {
                    emojiSpan.style.display = 'none';
                }
            }

            if (labelSpan && label) {
                labelSpan.textContent = label;
            }
        }


        function translateLanguage(lang, flagPath, label, flagEmoji) {
            updateLanguageButtonHome(flagPath, label, flagEmoji);            
            localStorage.setItem(LANG_STORAGE_KEY, JSON.stringify({
                lang,
                flagPath,
                label,
                flagEmoji
            }));
            translateTo(lang);
            closeDropdown();
          
        }


        function translateLanguagePage(lang, flagPath, label, flagEmoji) {
            console.log("Translating page to:", flagPath);
            updateLanguageButtonPage(flagPath, label, flagEmoji);
           
            localStorage.setItem(LANG_STORAGE_KEY, JSON.stringify({
                lang,
                flagPath,
                label,
                flagEmoji
            }));
            translateTo(lang);
            closeDropdown();
          
        }

        function fixFlagUrl() {
    const img = document.getElementById("currentFlag");

    if (!img) return null; // se não existir a imagem

    let src = img.getAttribute("src") || "";

    // Se já começa com o prefixo, retorna o src atual
    if (src.startsWith(BASE_URL)) {
        return src;
    }

    // Se for caminho relativo, adiciona o prefixo
    // Ex: "files_incentive/img/flags/fr.png"
    const newSrc = BASE_URL.replace(/\/+$/, '') + '/' + src.replace(/^\/+/, ""); // remove / duplos

    // Atualiza o src da imagem
    img.setAttribute("src", newSrc);

    return newSrc;
}




        function closeDropdown() {
            const dropdown = document.getElementById('langDropdown');
            if (dropdown) dropdown.classList.remove('show');
        }

        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('translateBtn');
            const dropdown = document.getElementById('langDropdown');
            if (btn && dropdown) {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    dropdown.classList.toggle('show');
                });
            }

            document.addEventListener('click', function() {
                closeDropdown();
            });

            // Keep the selected flag/label when navigating between pages.
            const saved = localStorage.getItem(LANG_STORAGE_KEY);
            if (saved) {
                try {
                    const data = JSON.parse(saved);
                    if (data && data.lang) {
                        updateLanguageButtonHome(data.flagPath, data.label, data.flagEmoji);
                        translateTo(data.lang);
                        fixFlagUrl() 
                    }
                } catch (err) {
                    console.warn('Erro ao restaurar idioma salvo', err);
                    localStorage.removeItem(LANG_STORAGE_KEY);
                }
            }
        });
