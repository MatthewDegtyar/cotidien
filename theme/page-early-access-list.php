<?php
/* Template Name: Waitlist Sign-Up */
get_header();
?>

<?php
$header_img = get_theme_mod('early_access_header_img');
?>

<section class="relative flex flex-col items-center justify-center min-h-screen text-center overflow-hidden bg-black">
    <!-- Background image -->
    <div class="absolute inset-0 bg-cover bg-center opacity-60"
        style="background-image: url('<?php echo esc_url($header_img); ?>');">
    </div>

    <!-- Overlay content -->
    <div class="relative z-10 px-6 py-20 max-w-lg mx-auto">
        <h1 class="font-forum text-5xl md:text-6xl text-white tracking-wide mb-4">
            Join the Early Access List
        </h1>

        <div class="text-center">
            <p class="max-w-xl mx-auto leading-relaxed font-forum text-sm text-white">
                An intimate unveiling of two heirloom silk pieces: a lace-trimmed top and dress, crafted in liquid silk
                and meant to be cherished. Join early access to shop <em>Silk Reveries</em> before the collection opens
                to the public.
            </p>
        </div>

        <div class="max-w-sm mx-auto">
            <?php echo do_shortcode('[mailpoet_form id="3"]'); ?>
        </div>

        <p class="text-xs text-white/70 mt-8 font-forum">
            By joining, you’ll receive early access emails and updates from Cotidien. You may unsubscribe anytime.
        </p>
    </div>
</section>

<?php get_footer(); ?>