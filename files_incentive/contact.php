<?php
// Incluir configurações
require_once 'config.php';

// Definir título da página
$page_title = 'About Us';

// Incluir header alternativo (com background azul)
include COMPONENTS_PATH . 'header_page.php';
?>

<?php include_section('login_barra'); ?>

<?php include_section('contact_content'); ?>


<?php
// Incluir footer
include_component('footer');
?>
