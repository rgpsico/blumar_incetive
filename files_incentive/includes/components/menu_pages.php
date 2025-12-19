<div class="content_links">
    <?php
    $menu_items_page = $GLOBALS['menu_items_page'] ?? [];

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