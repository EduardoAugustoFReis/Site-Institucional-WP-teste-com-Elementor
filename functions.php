<?php

// =========================
// HELPERS
// =========================
function starter_get_page_link_or_default($slug)
{
  $page = get_page_by_path($slug);
  return $page ? get_permalink($page->ID) : '#';
}

// Include seguro (evita erro fatal)
function starter_include($file)
{
  $path = get_template_directory() . $file;

  if (file_exists($path)) {
    require $path;
  }
}

// Mostrar admin bar (opcional)
add_filter('show_admin_bar', '__return_true');


// =========================
// SETUP DO TEMA
// =========================
function starter_theme_setup()
{
  // Suportes básicos
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('custom-logo');

  // HTML5
  add_theme_support('html5', [
    'search-form',
    'comment-form',
    'gallery',
    'caption'
  ]);

  // Editor / Gutenberg
  add_theme_support('align-wide');
  add_theme_support('responsive-embeds');
  add_theme_support('editor-styles');
  add_theme_support('wp-block-styles');
}

add_action('after_setup_theme', 'starter_theme_setup');


// =========================
// ENQUEUE DE ESTILOS
// =========================
function starter_theme_enqueue_assets()
{
  // CSS global
  $style_path = get_template_directory() . '/style.css';

  wp_enqueue_style(
    'starter-theme-style',
    get_stylesheet_uri(),
    [],
    file_exists($style_path) ? filemtime($style_path) : null
  );

  // CSS produtos
  if (is_post_type_archive('produto') || is_singular('produto')) {
    $products_path = get_template_directory() . '/assets/css/products.css';

    wp_enqueue_style(
      'starter-theme-products',
      get_template_directory_uri() . '/assets/css/products.css',
      ['starter-theme-style'],
      file_exists($products_path) ? filemtime($products_path) : null
    );
  }

  // JS do menu mobile
  $script_path = get_template_directory() . '/assets/js/menu.js';

  wp_enqueue_script(
    'starter-theme-menu',
    get_template_directory_uri() . '/assets/js/menu.js',
    [],
    file_exists($script_path) ? filemtime($script_path) : null,
    true
  );
}

add_action('wp_enqueue_scripts', 'starter_theme_enqueue_assets');


// =========================
// CUSTOM POST TYPE - PRODUTO
// =========================
function starter_register_cpt_produtos()
{
  register_post_type('produto', [
    'labels' => [
      'name' => 'Cardápio',
      'singular_name' => 'Item do Cardápio',
    ],
    'description' => 'Confira nosso cardápio completo',
    'public' => true,
    'has_archive' => true,
    'rewrite' => ['slug' => 'cardapio'],
    'supports' => ['title', 'editor', 'thumbnail'],
    'menu_icon' => 'dashicons-cart',
    'show_in_rest' => true, // importante
  ]);
}

add_action('init', 'starter_register_cpt_produtos');


// =========================
// FORMULÁRIO DE CONTATO
// =========================

// Não logados
add_action('admin_post_nopriv_handle_contact_form', 'starter_handle_contact_form');

// Logados
add_action('admin_post_handle_contact_form', 'starter_handle_contact_form');

function starter_handle_contact_form()
{
  // Campos obrigatórios
  if (
    empty($_POST['nome']) ||
    empty($_POST['email']) ||
    empty($_POST['mensagem'])
  ) {
    wp_redirect(wp_get_referer() . '?error=1');
    exit;
  }

  // Honeypot
  if (!empty($_POST['leaveblank']) || ($_POST['dontchange'] ?? '') !== 'http://') {
    wp_redirect(wp_get_referer() . '?error=1');
    exit;
  }

  // Nonce
  if (
    !isset($_POST['contato_form_nonce']) ||
    !wp_verify_nonce($_POST['contato_form_nonce'], 'contato_form_action')
  ) {
    wp_redirect(wp_get_referer() . '?error=1');
    exit;
  }

  // Sanitização
  $nome = sanitize_text_field($_POST['nome']);
  $email = sanitize_email($_POST['email']);
  $telefone = sanitize_text_field($_POST['telefone'] ?? '');
  $mensagem = sanitize_textarea_field($_POST['mensagem']);

  // Validação email
  if (!is_email($email)) {
    wp_redirect(wp_get_referer() . '?error=1');
    exit;
  }

  // Corpo do email
  $body  = "Nome: $nome\n";
  $body .= "Email: $email\n";
  $body .= "Telefone: $telefone\n\n";
  $body .= "Mensagem:\n$mensagem";

  $to = get_option('admin_email');
  $subject = 'Novo contato do site';

  $headers = ['Content-Type: text/plain; charset=UTF-8'];

  $enviado = wp_mail($to, $subject, $body, $headers);

  wp_redirect(wp_get_referer() . ($enviado ? '?success=1' : '?error=1'));
  exit;
}


// =========================
// LIMPEZA (opcional, mas profissional)
// =========================
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');


// =========================
// INCLUI CMB2
// =========================
starter_include('/inc/cmb2/home/home.php');
starter_include('/inc/cmb2/header/header.php');
starter_include('/inc/cmb2/footer/footer.php');
starter_include('/inc/cmb2/produtos/produtos.php');
starter_include('/inc/cmb2/contatos/contato.php');
starter_include('/inc/cmb2/sobre/sobre.php');
