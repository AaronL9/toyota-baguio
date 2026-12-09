<?php

/**
 * @var array $js
 */

use App\Libraries\Vite;

$vite = new Vite();
$tags = $vite->tags(...$js)
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= $config['SITE_NAME']->value ?></title>
    <meta name="description" content="The small framework with powerful features">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= csrf_meta() ?>

    <link rel="shortcut icon" type="image/png" href="/favicon.ico">
    <base href="<?= base_url() ?>">

    <?= $tags->css ?>
</head>

<body class="flex flex-col min-h-screen">

    <?= $this->renderSection("login_content") ?>
    <?= $this->renderSection("sidebar") ?>
    <?= $this->renderSection("adminContent") ?>

    <div id="hs-scale-animation-modal"
        class="hs-overlay hidden size-full fixed top-0 inset-s-0 z-80 overflow-hidden pointer-events-none"
        role="dialog"
        tabindex="-1"
        aria-labelledby="hs-scale-animation-modal-label">

        <div class="hs-overlay-animation-target size-full flex items-center justify-center pointer-events-auto">
            <div class="inline-flex" role="status" aria-label="loading">
                <svg class="animate-spin size-8 shrink-0 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <g stroke="currentColor" stroke-linecap="round" stroke-width="2">
                        <path d="M12 2.75V5.25" opacity="0.15" />
                        <path d="M16.95 4.08L15.7 6.25" opacity="0.22" />
                        <path d="M19.92 7.05L17.75 8.3" opacity="0.32" />
                        <path d="M21.25 12H18.75" opacity="0.42" />
                        <path d="M19.92 16.95L17.75 15.7" opacity="0.54" />
                        <path d="M16.95 19.92L15.7 17.75" opacity="0.66" />
                        <path d="M12 21.25V18.75" opacity="0.78" />
                        <path d="M7.05 19.92L8.3 17.75" opacity="0.9" />
                        <path d="M4.08 16.95L6.25 15.7" opacity="1" />
                        <path d="M2.75 12H5.25" opacity="0.86" />
                        <path d="M4.08 7.05L6.25 8.3" opacity="0.7" />
                        <path d="M7.05 4.08L8.3 6.25" opacity="0.5" />
                    </g>
                </svg>
                <span class="sr-only">Loading...</span>
            </div>
        </div>
    </div>

    <?= $tags->js ?>
</body>

</html>