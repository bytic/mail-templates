<?php

use Bytic\MailTemplates\Configuration\Configuration;
use Bytic\MailTemplates\Utility\SocialIcons;

/** @var Configuration $configuration */
$configuration = $this->configuration;
$socialLinks = $configuration->getSocialLinks();
$withIcons = 'name' !== $configuration->get('style.social.display');
$iconsUrl = $configuration->get('style.social.icons_url');
?>
<div class="social-links">
    <row>
        <columns class="networks">
            <p>
                <?php foreach ($socialLinks as $key => $socialSettings) { ?>
                    <?php
                    $data = is_array($socialSettings) ? $socialSettings : ['url' => $socialSettings];
                    $url = (string) ($data['url'] ?? '');
                    if ($url === '') {
                        continue;
                    }
                    $network = (string) ($data['network'] ?? SocialIcons::detect($url) ?? (is_string($key) ? $key : ''));
                    $label = SocialIcons::label($network, $url);
                    $ownIcon = $data['src'] ?? null;
                    $src = $withIcons ? ($ownIcon ?: SocialIcons::url($network, $iconsUrl, 'dark' === $configuration->get('style.theme'))) : null;
                    ?>
                    <a href="<?= $url ?>" target="_blank" class="<?= $src && !$ownIcon ? 'social-icon' : ''; ?>"><?= $src ? SocialIcons::icon($src, $label) : $label; ?></a>
                <?php } ?>
            </p>
        </columns>
    </row>
</div>
