<!DOCTYPE html>
<html lang="<?php echo SITE_LANG; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/files_incentive/estilo.css">
     <link rel="stylesheet" href="<?php echo BASE_URL; ?>/files_incentive/responsivo.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        window.BASE_URL = "<?php echo rtrim(BASE_URL, '/'); ?>";
    </script>

    <style>
        header {
            background: linear-gradient(135deg, #103349 0%, #1a4d6d 100%);
        }

        /* REMOVE BANNERS DO GOOGLE */
        .goog-te-banner-frame.skiptranslate {
            display: none !important;
        }

        body {
            top: 0 !important;
        }

        /* REMOVE O POPUP DE CONFIRMAÇÃO DO GOOGLE */
        .goog-te-spinner-pos,
        div#goog-gt-tt,
        .goog-te-balloon-frame,
        .goog-te-menu-frame,
        .goog-te-banner,
        .goog-te-menu2,
        .goog-tooltip,
        .goog-tooltip:hover,
        .goog-text-highlight,
        VIpgJd-ZVi9od-ORHb,
        body.VIpgJd-ZVi9od-ORHb,
        html.VIpgJd-ZVi9od-ORHb {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
        }

        /* REMOVE O FUNDO E O OVERLAY */
        .VIpgJd-ZVi9od-aZ2wEe {
            display: none !important;
        }

        .VIpgJd-ZVi9od-ORHb-OEVmcd {
            display: none !important;
        }

        .VIpgJd-ZVi9od-xl07Ob-lTBxed {
            display: none !important;
        }

        .goog-te-menu-frame {
            display: none !important;
            visibility: hidden !important;
        }

        iframe.goog-te-banner-frame {
            display: none !important;
        }

        /* GARANTIR QUE NADA MAIS APAREÇA */
        iframe[id^=":"] {
            display: none !important;
        }
    </style>


    <!-- Remove banner do Google Translate -->
    <style>
        .goog-te-banner-frame.skiptranslate {
            display: none !important;
        }

        body {
            top: 0 !important;
        }

        /* Evitar problemas de altura */
        .goog-te-gadget-icon {
            display: none !important;
        }

        .goog-tooltip,
        .goog-tooltip:hover {
            display: none !important;
        }

        .goog-text-highlight {
            background: none !important;
            box-shadow: none !important;
        }

        
    </style>

    <!-- Google Translate INIT -->
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'pt',
                includedLanguages: 'pt,en,es,fr,de,it,ja,ar',
                autoDisplay: false
            }, 'google_translate_element');
        }
    </script>

    <!-- GOOGLE SCRIPT -->
    <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

   <script src="<?php echo BASE_URL; ?>/files_incentive/tradutor.js"> </script>

    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME; ?></title>
</head>

<body>

    <header>

        <div class="container_top">
            <img class="logo" src="<?php echo BASE_URL; ?>/files_incentive/img/logo_blumar.png" width="10%" alt="<?php echo COMPANY_NAME; ?>" >

            <!-- Google Translator oculto -->
            <div id="google_translate_element" style="display:none;"></div>

            <div class="header_right_actions">
                <!-- Language Selector Dropdown -->
              <div class="header_right_actions">
    <!-- Language Selector Dropdown - SOMENTE BANDEIRA NO BOTÃO -->
                <div class="language_selector">
                    <div class="dropdown">
                        <button id="translateBtn" class="dropbtn flag-only-btn">
                            <!-- Só a bandeira aparece aqui -->
                            <img class="bandeiras_drop" id="currentFlag" src="<?php echo BASE_URL; ?>/files_incentive/img/flags/br.png" alt="Flag">
                            <span class="drop_flag_emoji" id="currentEmoji" style="display:none;"></span>
                            <!-- Texto escondido visualmente (só para acessibilidade) -->
                            <span class="sr-only" id="currentLabel">Português</span>
                        </button>

                        <div class="dropdown-content" id="langDropdown">
                            <a onclick="translateLanguage('pt', '<?php echo BASE_URL; ?>/files_incentive/img/flags/br.png', 'Português', '')">
                                <img class="bandeiras_drop" src="<?php echo BASE_URL; ?>/files_incentive/img/flags/br.png" alt=""> Português
                            </a>
                            <a onclick="translateLanguage('en', '<?php echo BASE_URL; ?>/files_incentive/img/flags/us.png', 'English', '')">
                                <img class="bandeiras_drop" src="<?php echo BASE_URL; ?>/files_incentive/img/flags/us.png" alt=""> English
                            </a>
                            <a onclick="translateLanguage('es', '<?php echo BASE_URL; ?>/files_incentive/img/flags/es.png', 'Español', '')">
                                <img class="bandeiras_drop" src="<?php echo BASE_URL; ?>/files_incentive/img/flags/es.png" alt=""> Español
                            </a>
                            <a onclick="translateLanguage('fr', '<?php echo BASE_URL; ?>/files_incentive/img/flags/france.png', 'Français', 'FR')">
                                <img class="bandeiras_drop" src="<?php echo BASE_URL; ?>/files_incentive/img/flags/france.png" alt=""> Français
                            </a>
                            <a onclick="translateLanguage('de', '<?php echo BASE_URL; ?>/files_incentive/img/flags/germany.png', 'Deutsch', 'DE')">
                                <img class="bandeiras_drop" src="<?php echo BASE_URL; ?>/files_incentive/img/flags/germany.png" alt=""> Deutsch
                            </a>
                            <a onclick="translateLanguage('it', '<?php echo BASE_URL; ?>/files_incentive/img/flags/italy.png', 'Italiano', 'IT')">
                                <img class="bandeiras_drop" src="<?php echo BASE_URL; ?>/files_incentive/img/flags/italy.png" alt=""> Italiano
                            </a>
                            <a onclick="translateLanguage('ja', '<?php echo BASE_URL; ?>/files_incentive/img/flags/japan.png', '日本語', 'JP')">
                                <img class="bandeiras_drop" src="<?php echo BASE_URL; ?>/files_incentive/img/flags/japan.png" alt=""> 日本語
                            </a>
                            <a onclick="translateLanguage('ar', '<?php echo BASE_URL; ?>/files_incentive/img/flags/saudi.png', 'العربية', 'SA')">
                                <img class="bandeiras_drop" src="<?php echo BASE_URL; ?>/files_incentive/img/flags/saudi.png" alt=""> العربية
                            </a>
                        </div>
                    </div>
                </div>
            </div>

                <!-- Menu Hamburguer -->
                <div class="menu_top">
                    <div class="line_burg"></div>
                    <div class="line_burg02"></div>
                    <div class="line_burg03"></div>
                </div>

            </div>
        </div>

        <div class="open_menu">
            <div class="close_menu">
                <div class="line_close"></div>
                <div class="line_close02"></div>
            </div>
            <div class="content_links">
                <?php
                $menu_items_page = $GLOBALS['menu_items'] ?? [];

                foreach ($menu_items_page as $item) :
                    // Define o target: se não tiver definido, usa _self (mesma aba)
                    $target = $item['target'] ?? '_self';
                  
                    // Só adiciona rel="noopener" se for _blank (segurança)
                    $rel = ($target === '_blank') ? ' rel="noopener noreferrer"' : '';
                ?>
                    <a href="<?= htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8') ?>"
                    target="<?= $target ?>"
                    <?= $rel ?>>
                        <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

    </header>
