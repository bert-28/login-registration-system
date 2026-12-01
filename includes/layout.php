<?php
/**
 * Shared page layout: the olive card with the cat decorations around it.
 */

declare(strict_types=1);

/**
 * @param string $title     Browser tab title
 * @param string $titleImg  Hand-drawn heading image (exported from Figma)
 */
function render_header(string $title, string $titleImg): void
{
    $flash = get_flash();
    [$w, $h] = getimagesize(__DIR__ . '/../assets/img/' . $titleImg) ?: [400, 80];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="assets/img/cat-badge.svg" type="image/svg+xml">
</head>
<body>
<main class="scene">
    <div class="stage">
        <img class="deco paw" src="assets/img/hang-paw.svg" alt="" aria-hidden="true">

        <section class="card">
            <header class="card-head">
                <h1><img src="assets/img/<?= e($titleImg) ?>" alt="<?= e($title) ?>" width="<?= intdiv($w, 2) ?>" height="<?= intdiv($h, 2) ?>"></h1>
                <img class="badge" src="assets/img/cat-badge.svg" alt="" aria-hidden="true">
            </header>

            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
                    <span class="alert-icon"><?= $flash['type'] === 'success' ? '✓' : '!' ?></span>
                    <span><?= e($flash['message']) ?></span>
                </div>
            <?php endif; ?>
    <?php
}

function render_footer(): void
{
    ?>
        </section>

        <img class="deco tail" src="assets/img/tail.svg" alt="" aria-hidden="true">
        <img class="deco climber" src="assets/img/climbing-cat.svg" alt="" aria-hidden="true">
    </div>
</main>
<script src="assets/js/validation.js"></script>
</body>
</html>
    <?php
}

/** Prints a field's error text under the input. */
function field_error(array $errors, string $field): void
{
    $msg = $errors[$field] ?? '';
    echo '<p class="field-error" id="' . e($field) . '-error" aria-live="polite">' . e($msg) . '</p>';
}

/** Adds the "has-error" class when a field failed validation. */
function error_class(array $errors, string $field): string
{
    return isset($errors[$field]) ? ' has-error' : '';
}
