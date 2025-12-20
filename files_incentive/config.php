<?php
// Configurações do Projeto - PHP 7.2
// Incentive - Blumar

// Iniciar sessão se ainda não foi iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Definir timezone
date_default_timezone_set('America/Sao_Paulo');

// Definir encoding
header('Content-Type: text/html; charset=UTF-8');

// Carrega .env quando existir
require_once __DIR__ . '/env.php';
$env = [];
if (file_exists(__DIR__ . '/.env')) {
    $env = loadEnv(__DIR__ . '/.env');
}

// Constantes do projeto
define('SITE_NAME', 'Incentive');
define('BASE_URL', rtrim($env['BASE_URL'] ?? 'http://localhost/incetive', '/'));
define('BASE_URL_ASSETS', BASE_URL . '/files_incentive/');
define('SITE_LANG', 'en');
define('BASE_PATH', '/incetive/');

// Paths
define('INCLUDES_PATH', __DIR__ . '/includes/');
define('SECTIONS_PATH', INCLUDES_PATH . 'sections/');
define('COMPONENTS_PATH', INCLUDES_PATH . 'components/');

// Informações da empresa
define('COMPANY_NAME', 'Blumar');
define('COMPANY_ADDRESS', 'Rua Siqueira Campos, 43 - cob 2 - Copacabana - Rio de Janeiro - RJ - Brazil - CEP: 22031-901');
define('COMPANY_PHONE', '+ 55 21 2142-9300');
define('COMPANY_EMAIL', 'operacao@blumar.com.br');

// Menu Items - Declarado como global
$GLOBALS['menu_items'] = array(
    array('url' => 'index_incetive.php',         'label' => 'Home',              'target' => '_self'),     // mesma aba
    array('url' => 'files_incentive/about.php',  'label' => 'About Us',          'target' => '_blank'),
    array('url' => 'files_incentive/our_commit.php', 'label' => 'Our Commitment', 'target' => '_self'),
    array('url' => 'files_incentive/brazil.php', 'label' => 'Brazil',            'target' => '_self'),
    array('url' => 'https://eventos.blumar.com.br/calendar','label' => 'Congress and Events','target' => '_blank'),     // não abre nada
    array('url' => 'https://www.blumar.com.br/blog/','label' => 'Blog',              'target' => '_blank'),
    array('url' => 'files_incentive/contact.php','label' => 'Contact Us',        'target' => '_self'),
);
  
// Atalho para acessar menu_items
$menu_items = &$GLOBALS['menu_items'];



$GLOBALS['menu_items_page'] = array(
    array('url' => 'https://www.blumar.com.br/index_incetive.php',         'label' => 'Home',              'target' => '_self'),     // mesma aba
    array('url' => 'about.php',  'label' => 'About Us',          'target' => '_blank'),
    array('url' => 'our_commit.php', 'label' => 'Our Commitment', 'target' => '_self'),
    array('url' => 'brazil.php', 'label' => 'Brazil',            'target' => '_self'),
    array('url' => 'https://eventos.blumar.com.br/calendar','label' => 'Congress and Events','target' => '_blank'),     // não abre nada
    array('url' => 'https://www.blumar.com.br/blog/','label' => 'Blog',              'target' => '_blank'),
    array('url' => 'contact.php','label' => 'Contact Us',        'target' => '_self'),
);

// Atalho para acessar menu_items
$menu_items_page = &$GLOBALS['menu_items_page'];
// Função helper para gerar URL absoluta
function url($path = '')
{
    // Remove barra inicial se existir
    $path = ltrim($path, '/');
    return BASE_PATH . $path;
}

// Função helper para incluir arquivos
function include_section($section_name)
{
    $file_path = SECTIONS_PATH . $section_name . '.php';
    if (file_exists($file_path)) {
        include $file_path;
    } else {
        echo "<!-- Section {$section_name} not found -->";
    }
}

function include_component($component_name)
{
    $file_path = COMPONENTS_PATH . $component_name . '.php';
    if (file_exists($file_path)) {
        include $file_path;
    } else {
        echo "<!-- Component {$component_name} not found -->";
    }
}
