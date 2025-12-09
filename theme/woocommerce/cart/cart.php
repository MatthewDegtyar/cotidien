<?php
/**
 * Cart Page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.9.0
 */

defined('ABSPATH') || exit;

do_action('woocommerce_before_cart'); ?>

<style>
	.entry-title {
		display: none !important;
	}
</style>
<div
	class="w-full main-content-width flex flex-col items-center lg:flex-row justify-center gap-8 lg:items-start sm:px-24 lg:p-0 px-4">
	<form class="woocommerce-cart-form w-full lg:w-[600px]" action="<?php echo esc_url(wc_get_cart_url()); ?>"
		method="post">
		<?php do_action('woocommerce_before_cart_table'); ?>

		<div class="shop_table cart woocommerce-cart-form__contents border-neutral-200" cellspacing="0">

			<div class="">
				<?php do_action('woocommerce_before_cart_contents'); ?>

				<?php
				foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
					$_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
					$product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);
					/**
					 * Filter the product name.
					 *
					 * @since 2.1.0
					 * @param string $product_name Name of the product in the cart.
					 * @param array $cart_item The product in the cart.
					 * @param string $cart_item_key Key for the product in the cart.
					 */
					$product_name = apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key);

					if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)) {
						$product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);
						?>
						<div
							class="flex items-start gap-4 py-4 border-b border-neutral-200 <?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>">

							<!-- IMAGE -->
							<div class="cart-menu-img-wrapper">
								<?php
								$thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image('woocommerce_thumbnail', ['class' => 'w-24 h-24 object-cover rounded-lg']), $cart_item, $cart_item_key);
								echo $product_permalink ? '<a href="' . esc_url($product_permalink) . '">' . $thumbnail . '</a>' : $thumbnail;
								?>
							</div>

							<!-- INFO + QUANTITY -->
							<div class="flex flex-col justify-between w-full">

								<div class="flex justify-between items-start">

									<!-- LEFT SIDE: NAME + VARIATIONS + QTY -->
									<div class="flex flex-col h-[150px] justify-between">

										<div class="flex flex-col">
											<a href="<?php echo esc_url($product_permalink); ?>"
												class="text-black no-underline hover:underline">
												<?php echo wp_kses_post($product_name); ?>
											</a>

											<div class="text-sm mt-1">
												<?php echo wc_get_formatted_cart_item_data($cart_item); ?>
											</div>
										</div>

										<div class="product-quantity mt-2"
											data-title="<?php esc_attr_e('Quantity', 'woocommerce'); ?>">
											<div
												class="quantity-wrapper flex items-center <?php echo ($cart_item['quantity'] >= $max_quantity) ? 'quantity-maxed' : ''; ?>">


												<!-- Minus button -->
												<button type="button" class="qty-btn minus">−</button>

												<?php
												if ($_product->is_sold_individually()) {
													$min_quantity = 1;
													$max_quantity = 1;
												} else {
													$min_quantity = 1;
													$max_quantity = $_product->get_max_purchase_quantity();
												}
												?>

												<!-- Visible quantity number -->
												<div class="current-qty-display mx-3 font-forum text-lg">
													<?php echo $cart_item['quantity']; ?>
												</div>

												<!-- Hidden WooCommerce quantity input -->
												<div class="hidden">
													<?php
													echo woocommerce_quantity_input(
														[
															'input_name' => "cart[{$cart_item_key}][qty]",
															'input_value' => $cart_item['quantity'],
															'max_value' => $max_quantity,
															'min_value' => $min_quantity,
															'step' => 1,
														],
														$_product,
														false
													);
													?>
												</div>

												<!-- Plus button -->
												<button type="button" class="qty-btn plus">+</button>

											</div>
										</div>


									</div>

									<!-- RIGHT SIDE: PRICE + REMOVE -->
									<div class="flex flex-col text-right">

										<div class="font-medium">
											<?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); ?>
										</div>

										<a href="<?php echo esc_url(wc_get_cart_remove_url($cart_item_key)); ?>"
											class="mt-4 text-sm text-gray-700 hover:underline">
											Remove
										</a>

									</div>

								</div>

							</div>

						</div>


						<div class="w-full h-[1px] bg-neutral-200"></div>
						<?php
					}
				}
				?>

				<?php do_action('woocommerce_cart_contents'); ?>

				<div class="p-2 w-full flex flex-col md:flex-row gap-4 custom-cart-coupon">


					<?php if (wc_coupons_enabled()) { ?>
						<div class="coupon">
							<label for="coupon_code"
								class="screen-reader-text"><?php esc_html_e('Coupon:', 'woocommerce'); ?></label> <input
								type="text" name="coupon_code" class="input-text" id="coupon_code" value=""
								placeholder="<?php esc_attr_e('Coupon code', 'woocommerce'); ?>" /> <button type="submit"
								class="button<?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?>"
								name="apply_coupon"
								value="<?php esc_attr_e('Apply coupon', 'woocommerce'); ?>"><?php esc_html_e('Apply coupon', 'woocommerce'); ?></button>
							<?php do_action('woocommerce_cart_coupon'); ?>
						</div>
					<?php } ?>

					<button type="submit"
						class="button<?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?>"
						name="update_cart"
						value="<?php esc_attr_e('Update cart', 'woocommerce'); ?>"><?php esc_html_e('Update cart', 'woocommerce'); ?></button>

					<?php do_action('woocommerce_cart_actions'); ?>

					<?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>

				</div>

				<?php do_action('woocommerce_after_cart_contents'); ?>
			</div>
		</div>

		<?php do_action('woocommerce_after_cart_table'); ?>
	</form>

	<?php
	if (WC()->cart):
		$cart_subtotal = WC()->cart->get_cart_subtotal(); // Formatted subtotal
		$cart_total = WC()->cart->get_total(); // Formatted total
		$checkout_url = wc_get_checkout_url(); // Checkout URL
		?>
		<div class="flex flex-col w-full lg:w-[300px]">

			<div class="custom-cart-summary border-neutral-200">
				<p class="cart-subtotal p-2 border-b-[1px] border-neutral-200">
					<strong>Subtotal:</strong> <?php echo $cart_subtotal; ?>
				</p>

				<p class="cart-total p-2">
					<strong>Total:</strong> <?php echo $cart_total; ?>
				</p>

			</div>

			<div class="h-8"></div>

			<a href="<?php echo esc_url($checkout_url); ?>" class=" wc-forward checkout-button-1">
				Checkout
			</a>
		</div>

	<?php endif; ?>


</div>


<?php do_action('woocommerce_after_cart'); ?>


<style>
	@media (min-width:1024px) {
		.entry-header {
			margin-left: 55px;
		}
	}

	@media (max-widthL1024px) {
		.entry-header {
			margin-left: 16px;
		}
	}
</style>

<script>
	jQuery(document).ready(function ($) {
		// Event delegation for dynamic elements
		$(document).on('click', '.qty-btn', function () {
			var $button = $(this); // The button clicked (either minus or plus)
			var $input = $button.closest('.quantity-wrapper').find('input.qty'); // Find the closest input element
			var currentValue = parseInt($input.val(), 10); // Convert the value to an integer (base 10)
			var minQuantity = parseInt($input.attr('min'), 10); // Minimum allowed quantity
			var maxQuantity = parseInt($input.attr('max'), 10); // Maximum allowed quantity
			var step = parseInt($input.attr('step'), 10); // Step value (should be 1)

			// Set a fallback value for maxQuantity if it's NaN
			if (isNaN(maxQuantity)) {
				maxQuantity = Infinity; // Set it to a very large value if max is missing or invalid
			}

			// Ensure we increase or decrease by exactly 1
			if ($button.hasClass('minus')) {
				// Decrease the value but not below minQuantity
				if (currentValue > minQuantity) {
					$input.val(currentValue - 1);  // Decrease by 1
					$input.trigger('input'); // Trigger input event
					$button.closest('.quantity-wrapper').find('.current-qty-display').text($input.val());

				}
			} else if ($button.hasClass('plus')) {
				// Increase the value but not above maxQuantity
				if (currentValue < maxQuantity) {
					$input.val(currentValue + 1);  // Increase by 1
					$input.trigger('input'); // Trigger input event
					$button.closest('.quantity-wrapper').find('.current-qty-display').text($input.val());

				}
			}
		});
	});
</script>

<script>
	document.addEventListener("DOMContentLoaded", function () {
		console.log("=== CART QUANTITY DEBUG START ===");

		const items = document.querySelectorAll(".cart_item");

		if (!items.length) {
			console.log("No cart items found.");
			return;
		}

		items.forEach((item, index) => {
			console.log(`\nItem ${index + 1}`);

			const nameEl = item.querySelector("a[href*='/product/']");
			const qtyInput = item.querySelector("input.qty");
			const minusBtn = item.querySelector(".qty-btn.minus");
			const plusBtn = item.querySelector(".qty-btn.plus");

			const name = nameEl ? nameEl.innerText.trim() : "(no name found)";

			if (!qtyInput) {
				console.log("❌ No qty input for", name);
				return;
			}

			console.log("Product:", name);
			console.log("Type:", qtyInput.type);
			console.log("Current value:", qtyInput.value);
			console.log("Min:", qtyInput.min);
			console.log("Max:", qtyInput.max);
			console.log("Hidden?:", qtyInput.type === "hidden" ? "YES" : "NO");
			console.log("Minus button exists:", !!minusBtn);
			console.log("Plus button exists:", !!plusBtn);
		});

		console.log("=== CART QUANTITY DEBUG END ===");
	});
</script>