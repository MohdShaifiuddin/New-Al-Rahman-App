<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  
  <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
  
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-primary/80 backdrop-blur-xl py-4 border-b border-secondary/10 shadow-xl">
  <div class="max-w-7xl mx-auto px-6 md:px-12 flex justify-between items-center">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-4 cursor-pointer group">
      <div class="relative w-14 h-14 flex items-center justify-center">
        <!-- Main Logo Icon Container -->
        <div class="relative z-10 w-10 h-10 bg-secondary rounded-2xl flex items-center justify-center text-white shadow-lg group-hover:shadow-secondary/50 group-hover:-translate-y-1 transition-all duration-500">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-book-open group-hover:scale-110 transition-transform duration-500"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
        </div>
      </div>
      
      <div class="flex flex-col">
        <span class="text-2xl font-serif font-bold tracking-tight leading-none group-hover:text-secondary transition-colors duration-300">
          Ar-Rahman
        </span>
        <span class="text-[10px] uppercase tracking-[0.3em] gold-text font-bold mt-1">
          Academy
        </span>
      </div>
    </a>

    <!-- Desktop Nav -->
    <div class="hidden md:flex items-center gap-10">
      <?php
      wp_nav_menu( array(
          'theme_location' => 'primary',
          'menu_class'     => 'flex items-center gap-10',
          'container'      => false,
          'item_classes'   => 'text-sm font-medium text-ink/70 hover:text-secondary transition-colors tracking-wide uppercase',
          'link_classes'   => 'text-sm font-medium text-ink/70 hover:text-secondary transition-colors tracking-wide uppercase'
      ) );
      ?>
      <a href="/login" class="btn-primary py-2 px-6 text-sm">LOGIN</a>
    </div>

    <!-- Mobile Toggle (Simplified for static WP) -->
    <button class="md:hidden text-secondary" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
      <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-menu"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
    </button>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu" class="hidden absolute top-full left-0 right-0 bg-primary border-b border-secondary/10 shadow-2xl overflow-hidden md:hidden">
    <div class="p-8 flex flex-col gap-6">
      <?php
      wp_nav_menu( array(
          'theme_location' => 'primary',
          'menu_class'     => 'flex flex-col gap-6',
          'container'      => false,
          'item_classes'   => 'text-xl font-bold text-ink/80 hover:text-secondary text-left',
          'link_classes'   => 'text-xl font-bold text-ink/80 hover:text-secondary text-left'
      ) );
      ?>
    </div>
  </div>
</nav>

<div id="page" class="site overflow-x-hidden pt-20">
