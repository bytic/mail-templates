<?php

use Bytic\MailTemplates\Configuration\Configuration;

/** @var Configuration $configuration */
$configuration = $this->get('configuration');
$headerImage = $this->get('headerImage');
$brandName = htmlspecialchars((string) $configuration->getBrandName(), ENT_QUOTES, 'UTF-8', false);
$logoDark = $configuration->getLogoPath('dark');
$hasLogoDark = $configuration->hasLogo('dark') && $logoDark !== $configuration->getLogoPath();
$logo = $configuration->getLogoPath();
$logoClass = $hasLogoDark ? 'logo-light' : 'logo-plate';
if ($hasLogoDark && 'dark' === $configuration->get('style.theme')) {
    // Everybody has the dark theme, so the other logo is not needed
    $logo = $logoDark;
    $logoClass = '';
    $hasLogoDark = false;
}
?>
<div class="header">
    <container>
        <row>
            <columns>
                <?php if ($configuration->hasLogo()) : ?>
                <a href="<?= $configuration->getBrandUrl(); ?>">
                    <img src="<?= $logo; ?>" alt="<?= $brandName; ?>" class="<?= trim('logo ' . $logoClass); ?>">
                    <?php if ($hasLogoDark) : ?>
                    <!--[if !mso]><!-->
                    <img src="<?= $logoDark; ?>" alt="<?= $brandName; ?>" class="logo logo-dark" style="display: none; max-height: 0;">
                    <!--<![endif]-->
                    <?php endif; ?>
                </a>
                <?php elseif ($brandName !== '') : ?>
                <h4 class="brand-name"><?= $brandName; ?></h4>
                <?php endif; ?>
            </columns>
        </row>
    </container>
    <?php if ($headerImage) { ?>
    <container>
        <row>
            <columns>
                <img style="width: 100%; display: block; max-width: 100%; border-radius: 12px;" src="<?= $headerImage; ?>">
            </columns>
        </row>
    </container>
    <?php } ?>
</div>
