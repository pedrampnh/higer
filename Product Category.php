<?php
/**
 * Higer Category — پل کوتاه برای صفحات دسته‌بندی محصولات (نسخه ۲٫۰)
 * =====================================================================
 * این فایل قبلاً «کپی دقیق و مستقل» Shop.php با ۳٬۷۳۹ خط بود؛ فقط پیشوند
 * توابع و کلاس‌های CSS عوض شده بود. همین تکرار باعث می‌شد هر باگی دو بار
 * رفع شود و ۲۱۲ کیلوبایت کد مرده در هر درخواست بارگذاری شود.
 *
 * ─── حالا چه کار می‌کند؟ ───
 * قالب فروشگاه (Shop.php) از قبل هم صفحات دسته‌بندی را پوشش می‌دهد:
 *   • auto_replace_categories = true  → صفحات /product-category/… خودکار
 *   • category_heroes                → هیروی اختصاصی هر دسته
 * پس این فایل فقط شورت‌کد [higer_category] را به همان کد فروشگاه وصل می‌کند.
 *
 * ─── نصب ───
 *  ۱. همین فایل کوتاه را جایگزین «Product Category.php» کنید (WPCode).
 *  ۲. اسنیپت Shop.php باید فعال باشد؛ بقیه‌ی تنظیمات دسته‌ها در همان
 *     بخش category_heroes فایل Shop.php است.
 *  ۳. اگر Elementor روی قالب آرشیو محصولات استفاده می‌شود، همان
 *     [higer_shop] را بگذارید؛ نیازی به [higer_category] نیست.
 *
 * ─── نتیجه ───
 * ۳٬۷۳۹ خط کد تکراری حذف شد و رفتار دو صفحه برای همیشه یکی می‌ماند.
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------------
   وابستگی: توابع higer_core_* (هسته‌ی مشترک) در Header.php تعریف شده‌اند.
   اسنیپت Header.php باید فعال باشد و Priority آن روی 1 باشد.
   --------------------------------------------------------------------------- */

if ( ! function_exists( 'higer_category_render' ) ) {
	/**
	 * شورت‌کد [higer_category] → همان قالب فروشگاه.
	 *
	 * @param array<string,string>|string $atts ویژگی‌های شورت‌کد.
	 * @return string
	 */
	function higer_category_render( $atts = array() ) {
		if ( ! shortcode_exists( 'higer_shop' ) ) {
			return '';
		}

		$atts = is_array( $atts ) ? $atts : array();

		return do_shortcode( '[higer_shop category="' . esc_attr( isset( $atts['category'] ) ? $atts['category'] : '' ) . '"]' );
	}
	if ( function_exists( 'add_shortcode' ) && ! shortcode_exists( 'higer_category' ) ) {
		add_shortcode( 'higer_category', 'higer_category_render' );
	}
}
