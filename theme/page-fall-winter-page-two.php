<?php
/**
 * Template Name: Early Access Collection
 * Description: Displays all WooCommerce products marked as "Private (hidden)" in catalog visibility.
 */

// --- Password protection logic (runs before output) ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$password = 'earlybird'; // change this
$page_slug = 'fall-winter-page-two'; // update to your page slug
$show_warning = false;

if (
    !isset($_SESSION['early_access_granted_' . $page_slug]) ||
    $_SESSION['early_access_granted_' . $page_slug] !== true
) {
    // Check submitted password
    if (isset($_POST['access_password'])) {
        if ($_POST['access_password'] === $password) {
            $_SESSION['early_access_granted_' . $page_slug] = true;
            wp_safe_redirect(get_permalink());
            exit;
        } else {
            $show_warning = true; // incorrect password
        }
    }

    // Show password form before loading rest of page
    get_header();
    ?>
    <main id="primary" class="site-main" style="text-align:center; margin:120px 0; font-family:'Forum', serif;">
        <h2 style="margin-bottom:16px;">FW Page Two, Silk Reveries — Early Access</h2>
        <p style="margin-bottom:24px;">Enter your access password to view this private page.</p>

        <form method="post" style="display:inline-block; text-align:center;">
            <input type="password" name="access_password" placeholder="Password"
                style="padding:8px 12px; border:1px solid #ccc; border-radius:4px;">
            <button type="submit" style="padding:8px 16px; margin-left:8px; background:black; color:white; border:none;
                           border-radius:4px; cursor:pointer;">Enter</button>
        </form>

        <?php if ($show_warning): ?>
            <p style="color:red; margin-top:16px; font-family:'Forum', serif;">
                Incorrect password. Please try again.
            </p>
        <?php endif; ?>
    </main>
    <?php
    get_footer();
    exit;
}

get_header();
?>
<?php
$header_img = get_theme_mod('early_access_header_img');
?>

<main id="primary" class="site-main">

    <!-- Early Access Hero Section -->
    <div class="early-access-hero" style="<?php if ($header_img)
        echo 'background-image: url(' . esc_url($header_img) . ');'; ?>">
        <div class="early-access-hero-darken"></div>
        <div class="early-access-hero-text">
            <h2>Silk Reveries — Early Access</h2>
            <p>
                An intimate unveiling of two heirloom silk pieces — a lace-trimmed top and dress,
                crafted in liquid silk and meant to be cherished. Available exclusively through this
                private link before the public release.
            </p>
        </div>
    </div>

    <style>
        .early-access-hero {
            position: relative;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 520px;
            /* taller for a cinematic feel */
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
        }

        /* Dark overlay to improve text legibility */
        .early-access-hero-darken {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.35);
            /* adjust darkness (0.3–0.5 for preference) */
            z-index: 1;
        }

        .early-access-hero-text {
            position: relative;
            z-index: 2;
            color: white;
            padding: 0 20px;
            max-width: 700px;
        }

        .early-access-hero-text h2 {
            font-family: 'Forum', serif;
            font-size: 34px;
            margin-bottom: 16px;
            color: white;
            letter-spacing: 0.5px;
        }

        .early-access-hero-text p {
            font-family: 'Forum', serif;
            font-size: 17px;
            line-height: 1.7;
            color: white;
        }

        @media (max-width: 768px) {
            .early-access-hero {
                height: 400px;
                padding: 0 16px;
            }

            .early-access-hero-text h2 {
                font-size: 26px;
            }

            .early-access-hero-text p {
                font-size: 14px;
                line-height: 1.6;
            }
        }

        /* Product Grid */
        .early-access-grid {
            display: grid;
            gap: 8px;
            justify-items: center;
            padding: 0 8px;
        }

        @media (min-width: 0px) {
            .early-access-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (min-width: 1024px) {
            .early-access-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        .early-access-grid .product {
            text-align: center;
            width: 100%;
            max-width: 480px;
        }

        .early-access-grid .product img {
            width: 100%;
            aspect-ratio: 3 / 4;
            object-fit: cover;
        }

        .early-access-grid .product-title {
            font-family: 'Forum', serif;
            font-size: 16px;
            margin: 8px 0 2px;
            color: black;
        }

        .early-access-grid .price {
            font-family: 'Forum', serif;
            color: rgba(0, 0, 0, 0.85);
            font-size: 15px;
        }
    </style>

    <!-- Product Grid -->
    <div class="woocommerce" style="margin: 40px auto; max-width: 1200px;">
        <?php
        // Query WooCommerce products that are hidden in catalog visibility
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => -1,
            'tax_query' => array(
                array(
                    'taxonomy' => 'product_visibility',
                    'field' => 'name',
                    'terms' => array('exclude-from-catalog'),
                    'operator' => 'IN',
                ),
            ),
            'orderby' => 'date',
            'order' => 'DESC',
            'post_status' => 'publish',
        );

        $loop = new WP_Query($args);

        if ($loop->have_posts()) {
            echo '<ul class="early-access-grid">';
            while ($loop->have_posts()):
                $loop->the_post();
                global $product;
                echo '<li class="product">';
                echo '<a href="' . esc_url(get_permalink()) . '" style="text-decoration:none; color:inherit;">';
                echo $product->get_image('large');
                echo '<h2 class="product-title">' . get_the_title() . '</h2>';
                echo '<span class="price">' . $product->get_price_html() . '</span>';
                echo '</a>';
                echo '</li>';
            endwhile;
            echo '</ul>';
        } else {
            echo '<p style="text-align:center; color:black; font-family:\'Forum\', serif;">No early access items found.</p>';
        }

        wp_reset_postdata();
        ?>
    </div>

    <div style="text-align:center; margin-top: 40px; margin-bottom:40px">
        <p style="font-family: 'Forum', serif; font-size: 14px; color: rgba(0,0,0,0.7); letter-spacing: 0.3px;">
            This page is exclusive to Cotidien early access members. Please do not share your link before the public
            launch.
        </p>
    </div>

</main>

<?php get_footer(); ?>