<?php get_header(); ?>

<!-- 1. Hero Section -->
<section id="home" class="relative min-h-screen flex items-center justify-center -mt-20 overflow-hidden">
  <div class="absolute inset-0 z-0">
    <div class="absolute inset-0 bg-gradient-to-b from-primary/30 via-primary/70 to-primary z-10"></div>
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero_background.png" alt="Background" class="w-full h-full object-cover opacity-40 animate-pulse" />
  </div>

  <div class="section-padding relative z-20 text-center">
    <div class="animate-float">
      <span class="micro-label">The Gold Standard of Online Qur’an Education</span>
      <h1 class="text-6xl md:text-9xl font-bold leading-[0.9] mb-10 tracking-tighter">
        Learn Qur’an <br />
        <span class="gold-gradient-text serif-italic font-light">with Excellence</span>
      </h1>
      <p class="text-lg md:text-xl text-ink/60 mb-14 max-w-2xl mx-auto font-light leading-relaxed tracking-wide">
        Experience personalized one-on-one guidance via Zoom, Skype, and Video calls from world-class experts in a premium learning environment.
      </p>
      <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
        <button onclick="document.getElementById('contact').scrollIntoView({ behavior: 'smooth' })" class="btn-primary">
          Start Free Trial
        </button>
        <a href="https://wa.me/919353704415" target="_blank" rel="noopener noreferrer" class="btn-secondary flex items-center gap-3">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-circle"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg> Chat on WhatsApp
        </a>
      </div>
    </div>
  </div>
</section>

<!-- 2. Features Section -->
<section id="features" class="py-48 bg-primary relative">
  <div class="section-padding">
    <div class="grid md:grid-cols-2 gap-24 items-end mb-32">
      <div>
        <span class="micro-label">Our Philosophy</span>
        <h2 class="text-5xl md:text-7xl font-bold leading-tight">Why Choose <br /><span class="gold-gradient-text serif-italic">Ar-Rahman</span></h2>
      </div>
      <p class="text-xl text-ink/50 leading-relaxed max-w-md">
        We believe in quality over quantity. Every student receives a tailored curriculum designed for their unique pace and goals.
      </p>
    </div>

    <div class="grid md:grid-cols-3 gap-8">
      <div class="glass-card p-12 rounded-[2.5rem] group transition-all duration-700 hover:bg-secondary/5">
        <div class="w-16 h-16 bg-secondary/10 text-secondary rounded-2xl flex items-center justify-center mb-10 group-hover:bg-secondary group-hover:text-white transition-all duration-500">
           <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-globe"><circle cx="12" cy="12" r="10"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/><path d="M2 12h20"/></svg>
        </div>
        <h3 class="text-2xl font-bold mb-6 tracking-tight">Live Classes</h3>
        <p class="text-ink/50 leading-relaxed font-light">Interactive real-time sessions via Zoom, Skype, and Video calls with expert Qaris.</p>
      </div>
      
      <div class="glass-card p-12 rounded-[2.5rem] group transition-all duration-700 hover:bg-secondary/5">
        <div class="w-16 h-16 bg-secondary/10 text-secondary rounded-2xl flex items-center justify-center mb-10 group-hover:bg-secondary group-hover:text-white transition-all duration-500">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <h3 class="text-2xl font-bold mb-6 tracking-tight">One-to-One Learning</h3>
        <p class="text-ink/50 leading-relaxed font-light">Personalized one-on-one attention ensuring you master every rule of Tajweed.</p>
      </div>

      <div class="glass-card p-12 rounded-[2.5rem] group transition-all duration-700 hover:bg-secondary/5">
        <div class="w-16 h-16 bg-secondary/10 text-secondary rounded-2xl flex items-center justify-center mb-10 group-hover:bg-secondary group-hover:text-white transition-all duration-500">
          <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <h3 class="text-2xl font-bold mb-6 tracking-tight">Flexible Schedule</h3>
        <p class="text-ink/50 leading-relaxed font-light">Learn at your own pace with timings that suit your lifestyle.</p>
      </div>
    </div>
  </div>
</section>

<!-- 2.5 About Us Section -->
<section id="about" class="py-48 bg-primary/50 relative overflow-hidden">
  <div class="section-padding">
    <div class="grid md:grid-cols-2 gap-24 items-center mb-32">
      <div class="relative">
        <div class="aspect-video rounded-[4rem] overflow-hidden shadow-2xl">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about_student.png" alt="Young Student Learning Quran Online" class="w-full h-full object-cover" />
        </div>
        <div class="absolute -bottom-10 -right-10 glass-card p-10 rounded-3xl max-w-xs hidden md:block">
          <p class="text-sm font-light italic text-ink/70">"The best among you are those who learn the Qur'an and teach it."</p>
          <p class="text-[10px] font-bold uppercase tracking-widest mt-4 text-secondary">— Sahih Bukhari</p>
        </div>
      </div>

      <div>
        <span class="micro-label">Our Story</span>
        <h2 class="text-5xl md:text-7xl font-bold mb-10 leading-tight">A Legacy of <br /><span class="gold-gradient-text serif-italic">Sacred Learning</span></h2>
        <p class="text-lg text-ink/60 mb-8 leading-relaxed font-light">
          Founded with a vision to bridge the gap between traditional Islamic scholarship and modern digital accessibility, Ar-Rahman Academy has grown into a global sanctuary for Qur'anic studies.
        </p>
        <p class="text-lg text-ink/60 mb-12 leading-relaxed font-light">
          Our mission is simple: to provide every home with the opportunity to connect with the Divine Word through personalized, high-quality education that respects the individual pace and spiritual journey of each student.
        </p>
        
        <div class="grid grid-cols-2 gap-8 mb-12">
          <div>
            <h4 class="text-xl font-bold mb-3 flex items-center gap-3">
               <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-circle text-secondary"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg> Mission
            </h4>
            <p class="text-sm text-ink/50 font-light">To nurture a deep, lifelong connection with the Qur'an through excellence in teaching.</p>
          </div>
          <div>
            <h4 class="text-xl font-bold mb-3 flex items-center gap-3">
               <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-circle text-secondary"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg> Vision
            </h4>
            <p class="text-sm text-ink/50 font-light">To become the world's most trusted platform for authentic and accessible Islamic learning.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Latest Updates / Blog feed via WP Loop -->
<section id="blog" class="py-48 bg-surface relative">
    <div class="section-padding">
        <div class="text-center mb-20">
            <span class="micro-label">Updates</span>
            <h2 class="text-5xl md:text-7xl font-bold mb-8">Latest <span class="gold-gradient-text serif-italic">News & Insights</span></h2>
            <div class="w-20 h-[1px] bg-secondary/30 mx-auto"></div>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <?php
            if ( have_posts() ) :
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('glass-card rounded-[2.5rem] overflow-hidden group hover:shadow-2xl transition-all duration-500'); ?>>
                        
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>" class="block w-full h-48 overflow-hidden">
                                <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-700']); ?>
                            </a>
                        <?php endif; ?>

                        <div class="p-8">
                            <span class="text-[10px] uppercase font-bold text-secondary tracking-widest mb-4 block"><?php echo get_the_date(); ?></span>
                            <?php the_title( '<h3 class="text-2xl font-bold mb-4 tracking-tight"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark" class="hover:text-secondary transition-colors">', '</a></h3>' ); ?>
                            <div class="text-ink/60 font-light text-sm line-clamp-3 mb-6">
                                <?php the_excerpt(); ?>
                            </div>
                            <a href="<?php echo esc_url( get_permalink() ); ?>" class="text-sm font-bold text-secondary flex items-center gap-2 group/link">
                                Read More <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right group-hover/link:translate-x-1 transition-transform"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        </div>
                    </article>
                    <?php
                endwhile;

                the_posts_navigation();

            else :
                ?>
                <p class="text-center col-span-3 text-ink/50 text-lg">No posts found. Start publishing!</p>
                <?php
            endif;
            ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
