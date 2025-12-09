<?php
/*
Template Name: About
*/
get_header();
?>

<?php

// Default image URL
$default_img = 'https://plus.unsplash.com/premium_photo-1721268770804-f9db0ce102f8?q=80&w=3870&auto=format&fit=crop';

// Fetch the custom header image (falls back to $default_img if not set)
$header_img = get_theme_mod('about_header_img', $default_img);

// Fetch images 1, 2, and 3 (also falls back to $default_img if not set)
$img1 = get_theme_mod('about_img_1', $default_img);
$img2 = get_theme_mod('about_img_2', $default_img);
$img3 = get_theme_mod('about_img_3', $default_img);
?>

<main class="threads-page">
    <div class="relative">
        <h1 class="text-xl lg:text-[38px] text-white font-forum absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 sm:text-nowrap text-center z-10"
            style="text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);">
            Our Origin
        </h1>

        <!-- Header Image -->
        <img class="w-full max-h-[743px] object-cover" src="<?php echo esc_url($header_img); ?>" />
    </div>

    <div class="main-content-width flex flex-col">
        <div class="flex flex-col md:flex-row relative mt-[55px]">
            <div class="md:w-[50%]">
                <h2 class="text-[24px] font-forum">May 2025</h2>
                <p class="mt-[40px] font-forum text-[#828282]" style="margin-right: 20px;">Cotidien began with Sophia, a
                    Boston-born designer who found her way back to creativity through sewing during the quiet days of
                    the pandemic. What started as a pastime soon became an expression of femininity and self. From the
                    very beginning, Cotidien has grown through community—each design shaped by the input, stories, and
                    imaginations of those who share our appreciation for detail and craft.</p>
                <!-- <br> -->
                <p class="mt-[40px] font-forum text-[#828282]" style="margin-right: 20px;">
                    Cotidien revives what fast fashion has forgotten: pintucks sewn with intention, delicate lace trims,
                    the patience of a well-made seam. Our collections celebrate femininity, heirloom traditions, and the
                    rhythm of the seasons through vintage-inspired designs and prose.</p>
                <!-- <br> -->
                <p class="mt-[40px] font-forum text-[#828282]" style="margin-right: 20px;">
                    Launched in 2025, Cotidien aspires to evolve as a digital atelier built on care, creativity, and
                    connection. Each collection a small reverie, an open door into our dream.
                </p>
                <h2 class="mt-[40px] text-[24px] font-forum">Our Craft</h2>
                <p class="mt-[40px] font-forum text-[#828282]" style="margin-right: 20px;">Every Cotidien piece, dreamt
                    up by creatives, is brought to life by skilled patternmakers and artisans. Each garment is proudly
                    produced in the United States, either in the NYC Garment District or the atelier in Northern
                    Virginia.
                </p>
                <!-- <br> -->
                <p class="mt-[40px] font-forum text-[#828282]" style="margin-right: 20px;">
                    The process is intentionally slow, and each production batch is small. Fabrics are cut and finished
                    with attention to durability and ease of wear. Natural and low-synthetic fibers such as cotton,
                    linen, silk are chosen for their breathability, durability, and gentleness on both the skin and
                    environment. Every decision, from pattern drafting to fabric sourcing, is made with a sense of
                    purpose and intimacy, reflecting our belief that the best-made clothing should move with us through
                    romance, adventure, and the test of time.
                </p>
            </div>
            <div class="md:w-[50%] mt-8 md:mt-0">
                <!-- Image 1 (Using Custom or Default Image) -->
                <img class="w-full max-h-[743px] object-cover" src="<?php echo esc_url($img1); ?>" />
            </div>
        </div>

    </div>
</main>

<?php get_footer(); ?>