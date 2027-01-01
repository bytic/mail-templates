<?php

$footerLinks = $this->configuration->getFooterLinks();
?>
<div class="footer-links">
    <row>
        <columns>
            <p>
                <?php foreach ($footerLinks as $link) { ?>
                    <a href="<?= $link['href'] ?? $link['url'] ?? ''; ?>"><?= $link['label']; ?></a>
                <?php } ?>
            </p>
        </columns>
    </row>
</div>
