<?php

use Bytic\MailTemplates\Configuration\Configuration;
use Bytic\MailTemplates\Utility\SocialIcons;
use Nip\Utility\Social\SocialNetworks;

/** @var Configuration $configuration */
$configuration = $this->configuration;
$socialLinks = $configuration->getSocialLinks();
?>
<div class="social-links">
    <row>
        <columns class="networks">
            <p>
                <?php foreach ($socialLinks as $socialSettings) { ?>
                    <?php
                    $data = is_array($socialSettings) ? $socialSettings : ['url' => $socialSettings];
                    $url = (string) ($data['url'] ?? '');
                    if ($url === '') {
                        continue;
                    }
                    $network = (string) ($data['network'] ?? SocialNetworks::fromUrl($url));
                    $label = SocialIcons::label($network, $url);
                    $src = $data['src'] ?? null;
                    ?>
                    <a href="<?= $url ?>" target="_blank"><?= $src ? SocialIcons::icon($src, $label) : $label; ?></a>
                <?php } ?>
            </p>
        </columns>
    </row>
</div>
