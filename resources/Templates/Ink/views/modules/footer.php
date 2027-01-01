<?php

use Bytic\MailTemplates\Configuration\Configuration;

/** @var Configuration $configuration */
$configuration = $this->configuration;
?>
<div class="footer">
    <container>
        <div class="footer-line">&nbsp;</div>
        <?php if ($configuration->hasSocialLinks()) : ?>
            <?= $this->load('Emails::/modules/components/social_links'); ?>
        <?php endif; ?>

        <row>
            <columns>
                <h5 class="brand-name">
                    <?= htmlspecialchars((string) $configuration->getBrandName(), ENT_QUOTES, 'UTF-8', false); ?>
                </h5>
                <div class="text-sm">
                    <?= $configuration->get('footer.copyright'); ?>
                </div>
            </columns>
        </row>

        <?php if ($configuration->hasFooterLinks()) : ?>
            <?= $this->load('Emails::/modules/components/footer_links'); ?>
        <?php endif; ?>
    </container>
</div>
