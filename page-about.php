<?php
/**
 * Template Name: About Page
 */
get_header();
?>
<main id="primary" class="site-main">
    <!-- AB-1: Hero Banner -->
    <section class="lp-section text-center bg-cover bg-center text-white min-h-[60vh] flex items-center justify-center" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://placehold.co/1920x1080/161b22/FFFFFF?text=Our+Team');">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-4xl md:text-6xl font-extrabold"><?php echo esc_html__( 'About Us', 'soheil' ); ?></h1>
            <p class="mt-4 text-lg md:text-xl text-white/80"><?php echo esc_html__( "We're a passionate team dedicated to making complex topics simple and accessible for everyone.", 'soheil' ); ?></p>
        </div>
    </section>

    <!-- AB-2: Mission Statement -->
    <section class="lp-section">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-3xl md:text-4xl font-extrabold"><?php echo esc_html__( 'Our Mission', 'soheil' ); ?></h2>
            <div class="mission-statement mt-6 text-lg" style="color: var(--text-muted);">
                <p><?php echo esc_html__( 'To empower developers and creators by providing high-quality, practical, and engaging educational content. We believe that learning should be an inspiring journey, not a chore. Through our articles and videos, we break down complex concepts into easy-to-understand tutorials that help you build better, faster, and smarter.', 'soheil' ); ?></p>
            </div>
        </div>
    </section>

    <!-- AB-3: Story Timeline -->
    <section class="lp-section" style="background-color: var(--surface);">
        <div class="max-w-3xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-extrabold"><?php echo esc_html__( 'Our Journey', 'soheil' ); ?></h2>
                <p class="mt-4 text-lg" style="color: var(--text-muted);"><?php echo esc_html__( 'How we got from a simple idea to a thriving community.', 'soheil' ); ?></p>
            </div>
            <div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="font-bold text-lg"><?php echo esc_html__( '2021 - The Spark', 'soheil' ); ?></div>
                    <p class="text-sm" style="color: var(--text-muted);"><?php echo esc_html__( 'Our founder, Alex, published the first tutorial on YouTube, driven by a passion for sharing knowledge.', 'soheil' ); ?></p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="font-bold text-lg"><?php echo esc_html__( '2022 - First Milestone', 'soheil' ); ?></div>
                    <p class="text-sm" style="color: var(--text-muted); "><?php echo esc_html__( 'Reached 10,000 subscribers on YouTube and launched this official blog to host in-depth articles.', 'soheil' ); ?></p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="font-bold text-lg"><?php echo esc_html__( '2024 - Team Growth', 'soheil' ); ?></div>
                    <p class="text-sm" style="color: var(--text-muted); "><?php echo esc_html__( 'Expanded the team with Jane, a content strategist, and John, a video editor, to scale up production.', 'soheil' ); ?></p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="font-bold text-lg"><?php echo esc_html__( '2025 - Looking Ahead', 'soheil' ); ?></div>
                    <p class="text-sm" style="color: var(--text-muted); "><?php echo esc_html__( 'Planning to launch our first premium course and expand our content to cover new technologies.', 'soheil' ); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- AB-5: Stats Counters -->
    <section class="lp-section">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 text-center">
                <div>
                    <div class="stat-counter" data-target="100000">0</div>
                    <div class="text-lg font-bold" style="color: var(--text-muted);"><?php echo esc_html__( 'Subscribers', 'soheil' ); ?></div>
                </div>
                <div>
                    <div class="stat-counter" data-target="250">0</div>
                    <div class="text-lg font-bold" style="color: var(--text-muted); "><?php echo esc_html__( 'Videos Published', 'soheil' ); ?></div>
                </div>
                <div>
                    <div class="stat-counter" data-target="150">0</div>
                    <div class="text-lg font-bold" style="color: var(--text-muted); "><?php echo esc_html__( 'Articles Written', 'soheil' ); ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- AB-6: Team Profiles -->
    <section class="lp-section" style="background-color: var(--surface);">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-extrabold"><?php echo esc_html__( 'Meet the Team', 'soheil' ); ?></h2>
                <p class="mt-4 text-lg max-w-2xl mx-auto" style="color: var(--text-muted);"><?php echo esc_html__( 'The people behind the content.', 'soheil' ); ?></p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="text-center">
                    <img src="https://placehold.co/256x256/e6edf3/161b22?text=Alex" alt="Alex Doe" class="w-40 h-40 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-bold">Alex Doe</h3>
                    <p class="font-semibold" style="color: var(--primary); "><?php echo esc_html__( 'Founder & Creator', 'soheil' ); ?></p>
                    <p class="text-sm mt-2" style="color: var(--text-muted); "><?php echo esc_html__( 'The visionary who started it all. Alex leads content creation and technical strategy.', 'soheil' ); ?></p>
                </div>
                <div class="text-center">
                    <img src="https://placehold.co/256x256/e6edf3/161b22?text=Jane" alt="Jane Smith" class="w-40 h-40 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-bold">Jane Smith</h3>
                    <p class="font-semibold" style="color: var(--primary); "><?php echo esc_html__( 'Content Strategist', 'soheil' ); ?></p>
                    <p class="text-sm mt-2" style="color: var(--text-muted); "><?php echo esc_html__( 'Jane ensures every piece of content is valuable, well-researched, and easy to understand.', 'soheil' ); ?></p>
                </div>
                <div class="text-center">
                    <img src="https://placehold.co/256x256/e6edf3/161b22?text=John" alt="John Appleseed" class="w-40 h-40 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-bold">John Appleseed</h3>
                    <p class="font-semibold" style="color: var(--primary); "><?php echo esc_html__( 'Video Producer', 'soheil' ); ?></p>
                    <p class="text-sm mt-2" style="color: var(--text-muted); "><?php echo esc_html__( 'The magic behind our videos. John handles editing, motion graphics, and production.', 'soheil' ); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- AB-7: Media Mentions -->
    <section class="lp-section">
        <div class="max-w-7xl mx-auto text-center">
            <h2 class="text-2xl font-bold mb-8" style="color: var(--text-muted); "><?php echo esc_html__( 'As Featured In', 'soheil' ); ?></h2>
            <div class="relative w-full overflow-hidden">
                <div class="marquee">
                    <div class="marquee-item"><img src="https://placehold.co/120x40/d0d7de/57606a?text=Logo+1" alt="Company 1"></div>
                    <div class="marquee-item"><img src="https://placehold.co/120x40/d0d7de/57606a?text=Logo+2" alt="Company 2"></div>
                    <div class="marquee-item"><img src="https://placehold.co/120x40/d0d7de/57606a?text=Logo+3" alt="Company 3"></div>
                    <div class="marquee-item"><img src="https://placehold.co/120x40/d0d7de/57606a?text=Logo+4" alt="Company 4"></div>
                    <div class="marquee-item"><img src="https://placehold.co/120x40/d0d7de/57606a?text=Logo+1" alt="Company 1"></div>
                    <div class="marquee-item"><img src="https://placehold.co/120x40/d0d7de/57606a?text=Logo+2" alt="Company 2"></div>
                    <div class="marquee-item"><img src="https://placehold.co/120x40/d0d7de/57606a?text=Logo+3" alt="Company 3"></div>
                    <div class="marquee-item"><img src="https://placehold.co/120x40/d0d7de/57606a?text=Logo+4" alt="Company 4"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- AB-8: Call-to-Action Banner -->
    <section class="lp-section">
        <div class="max-w-7xl mx-auto p-8 md:p-12 rounded-lg text-center text-white" style="background: linear-gradient(90deg, var(--accent-1), var(--accent-3));">
            <h2 class="text-3xl md:text-4xl font-extrabold"><?php echo esc_html__( 'Join Our Community', 'soheil' ); ?></h2>
            <p class="mt-4 text-lg max-w-2xl mx-auto text-white/80"><?php echo esc_html__( 'Subscribe to our YouTube channel and never miss a tutorial.', 'soheil' ); ?></p>
            <a href="#" class="btn mt-8" style="background-color: white; color: var(--text-primary);"><?php echo esc_html__( 'Subscribe on YouTube', 'soheil' ); ?></a>
        </div>
    </section>
</main>
<?php get_footer(); ?>
