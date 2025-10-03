<?php
ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);

require __DIR__.'/bootstrap.php';
require __DIR__.'/config.php';
require __DIR__.'/lib/db.php';
require __DIR__.'/lib/utils.php';
require __DIR__.'/admin_layout.php';

if (!function_exists('require_admin')){
  function require_admin(){
    if (empty($_SESSION['admin_id'])) {
      header('Location: admin.php?route=login'); exit;
    }
  }
}

require_admin();

$pdo = db();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        $errors[] = 'CSRF inválido.';
    } else {
        $colors = ['hero_bg_color','hero_gradient_start','hero_gradient_end','hero_text_color','button_bg_color','button_hover_color','button_text_color','accent_color'];
        foreach ($colors as $color_key) {
            $color_value = trim($_POST[$color_key] ?? '');
            if ($color_value === '' || !preg_match('/^#[a-fA-F0-9]{6}$/', $color_value)) {
                $errors[] = "Cor inválida para {$color_key}.";
            } else {
                setting_set($color_key, $color_value);
            }
        }

        // URL da imagem do hero (opcional)
        $hero_img_url = trim($_POST['hero_image_url'] ?? '');
        if ($hero_img_url && !filter_var($hero_img_url, FILTER_VALIDATE_URL)) {
            $errors[] = "URL inválida para imagem do Hero.";
        } else {
            setting_set('hero_image_url', $hero_img_url);
        }

        if (!$errors) {
            $success = true;
        }
    }
}

admin_header('Configurações Visuais');

$hero_bg_color      = setting_get('hero_bg_color', '#B91C1C');
$hero_gradient_start= setting_get('hero_gradient_start', '#B91C1C');
$hero_gradient_end  = setting_get('hero_gradient_end', '#7F1D1D');
$hero_text_color    = setting_get('hero_text_color', '#FFFFFF');
$button_bg_color    = setting_get('button_bg_color', '#B91C1C');
$button_hover_color = setting_get('button_hover_color', '#7F1D1D');
$button_text_color  = setting_get('button_text_color', '#FFFFFF');
$accent_color       = setting_get('accent_color', '#F59E0B');
$hero_image_url     = setting_get('hero_image_url', '');

?>

<div class="p-6 max-w-3xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Configurações Visuais</h1>

    <?php if ($errors): ?>
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= sanitize_html($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
            Configurações salvas com sucesso.
        </div>
    <?php endif; ?>

    <form method="post" class="space-y-6" novalidate>
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">

        <?php
        function colorInput(string $name, string $label, string $value) {
            ?>
            <div>
                <label for="<?= $name ?>" class="block text-sm font-medium text-gray-200 mb-1"><?= $label ?></label>
                <input
                    type="color"
                    id="<?= $name ?>"
                    name="<?= $name ?>"
                    value="<?= sanitize_html($value) ?>"
                    class="w-20 h-10 rounded border border-gray-600 cursor-pointer"
                    required
                >
            </div>
            <?php
        }

        colorInput('hero_bg_color', 'Cor do Fundo do Hero (fallback se sem gradiente/imagem)', $hero_bg_color);
        colorInput('hero_gradient_start', 'Cor Inicial do Gradiente do Hero', $hero_gradient_start);
        colorInput('hero_gradient_end', 'Cor Final do Gradiente do Hero', $hero_gradient_end);
        ?>

        <div>
          <label for="hero_image_url" class="block text-sm font-medium text-gray-200 mb-1">URL da Imagem do Hero (opcional)</label>
          <input
            type="url"
            id="hero_image_url"
            name="hero_image_url"
            value="<?= sanitize_html($hero_image_url) ?>"
            class="w-full rounded border border-gray-600 px-3 py-2 bg-gray-900 text-white"
            placeholder="https://exemplo.com/imagem.jpg"
          />
        </div>

        <?php
        colorInput('hero_text_color', 'Cor do Texto do Hero', $hero_text_color);
        colorInput('button_bg_color', 'Cor de Fundo dos Botões', $button_bg_color);
        colorInput('button_hover_color', 'Cor de Hover dos Botões', $button_hover_color);
        colorInput('button_text_color', 'Cor do Texto dos Botões', $button_text_color);
        colorInput('accent_color', 'Cor de Destaque (Accent)', $accent_color);
        ?>

        <div>
            <button type="submit" class="px-6 py-3 bg-red-700 hover:bg-red-800 text-white rounded font-semibold transition">Salvar Configurações</button>
        </div>
    </form>

    <?php
    $hero_bg_style = '';
    if ($hero_image_url) {
        $hero_bg_style = "background-image: url('".sanitize_html($hero_image_url)."'); background-size: cover; background-position: center;";
    } else {
        $hero_bg_style = "background: linear-gradient(135deg, {$hero_gradient_start}, {$hero_gradient_end}); background-color: {$hero_bg_color};";
    }
    ?>

    <div class="mt-10 p-6 rounded shadow text-gray-200" style="<?= $hero_bg_style ?>">
        <h2 class="text-xl font-semibold mb-4">Preview da Seção Hero</h2>
        <p style="color: <?= sanitize_html($hero_text_color) ?>" class="text-lg font-bold mb-2">Título do Hero</p>
        <p style="color: <?= sanitize_html($hero_text_color) ?>" class="text-base">Subtítulo da seção hero demonstrando o texto e fundo configurados.</p>
    </div>

    <div class="mt-10 p-6 bg-gray-800 rounded shadow text-gray-200">
        <h2 class="text-xl font-semibold mb-4">Preview das Cores dos Botões e Destaque</h2>
        <div class="space-y-4">
            <button style="background-color: <?= sanitize_html($button_bg_color) ?>; color: <?= sanitize_html($button_text_color) ?>;" class="px-4 py-2 rounded shadow">
                Botão Normal
            </button>
            <button style="background-color: <?= sanitize_html($button_hover_color) ?>; color: <?= sanitize_html($button_text_color) ?>;" class="px-4 py-2 rounded shadow">
                Botão Hover (Simulado)
            </button>
            <span style="color: <?= sanitize_html($accent_color) ?>;" class="font-semibold">
                Texto com Cor de Destaque (Accent)
            </span>
        </div>
    </div>
</div>

<?php
admin_footer();
