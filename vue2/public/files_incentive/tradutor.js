const BASE_URL = window.BASE_URL || window.location.origin;
const STORAGE_KEY = "selectedLanguageLabelNew";
const LEGACY_KEY = "selectedLanguage";
const LEGACY_LABEL_KEY = "selectedLanguageLabel";

function normalizePath(path) {
  if (!path) return "";
  const trimmed = String(path).trim();
  if (/^https?:\/\//i.test(trimmed)) {
    try {
      return new URL(trimmed).pathname.replace(/^\/+/, "");
    } catch (e) {
      return trimmed;
    }
  }
  return trimmed.replace(/^\/+/, "");
}

function resolveFlagSrc(flagPath) {
  if (!flagPath) return "";
  if (/^https?:\/\//i.test(flagPath)) return flagPath;
  const cleanPath = normalizePath(flagPath);
  return BASE_URL.replace(/\/+$/, "") + "/" + cleanPath;
}

function translateTo(lang) {
  let attempts = 0;
  const tryTranslate = () => {
    const select = document.querySelector("select.goog-te-combo");
    if (select && select.options.length > 0) {
      select.value = lang;
      select.dispatchEvent(new Event("change", { bubbles: true }));
      return;
    }
    if (attempts++ < 50) setTimeout(tryTranslate, 200);
  };
  tryTranslate();
}

function updateLanguageButton(flagPath, label, flagEmoji = "") {
  const btn = document.getElementById("translateBtn");
  if (!btn) return;

  const img = btn.querySelector("img.bandeiras_drop");
  const labelSpan = btn.querySelector(".drop_label") || document.getElementById("currentLabel");
  const emojiSpan = btn.querySelector(".drop_flag_emoji");

  const fullSrc = resolveFlagSrc(flagPath);

  if (img && fullSrc) {
    img.src = fullSrc;
    img.alt = label || "";
    img.style.display = "inline-block";
  }

  if (labelSpan && label) {
    labelSpan.textContent = label;
  }

  if (emojiSpan) {
    if (flagEmoji) {
      emojiSpan.textContent = flagEmoji;
      emojiSpan.style.display = "inline-block";
    } else {
      emojiSpan.style.display = "none";
    }
  }
}

function translateLanguage(lang, flagPath, label, flagEmoji = "") {
  const cleanPath = normalizePath(flagPath);
  updateLanguageButton(cleanPath, label, flagEmoji);

  localStorage.setItem(
    STORAGE_KEY,
    JSON.stringify({
      lang,
      flagPath: cleanPath,
      label,
      flagEmoji
    })
  );

  const legacyHTML = `<img class="bandeiras_drop" src="images/bandeiras/${lang}.jpg" alt="${label}"> ${label}`;
  localStorage.setItem(LEGACY_KEY, lang);
  localStorage.setItem(LEGACY_LABEL_KEY, legacyHTML);

  translateTo(lang);

  const dropdown = document.getElementById("langDropdown");
  if (dropdown) dropdown.classList.remove("show");
}

window.translateLanguage = translateLanguage;

document.addEventListener("click", (event) => {
  const dropdown = document.getElementById("langDropdown");
  if (!dropdown) return;

  const btn = event.target.closest("#translateBtn");
  if (btn) {
    event.preventDefault();
    event.stopPropagation();
    dropdown.classList.toggle("show");
    return;
  }

  dropdown.classList.remove("show");
});

document.addEventListener("DOMContentLoaded", () => {
  const saved = localStorage.getItem(STORAGE_KEY);
  if (saved) {
    try {
      const data = JSON.parse(saved);
      updateLanguageButton(data.flagPath, data.label, data.flagEmoji || "");
      translateTo(data.lang);
      return;
    } catch (e) {}
  }

  const legLang = localStorage.getItem(LEGACY_KEY);
  const legLabel = localStorage.getItem(LEGACY_LABEL_KEY);
  if (legLang && legLabel) {
    const btn = document.getElementById("translateBtn");
    if (btn) btn.innerHTML = legLabel;
    translateTo(legLang);
    return;
  }

  updateLanguageButton("files_incentive/img/flags/br.png", "Português");
  translateTo("pt");
});
