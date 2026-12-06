/**
 * Higer Checkout — صفحه «تسویه حساب» تشک هیگر | نسخه بدون بیلد (v3)
 * =====================================================================
 * اسنیپت PHP مستقل برای افزونه WPCode، هم‌خانواده با Cart.php، Account.php، Shop.php،
 * Single Product.php و هدر/فوتر هیگر. فرم، اعتبارسنجی، درگاه‌ها و ثبت سفارش همچنان
 * توسط خود ووکامرس انجام می‌شود؛ این اسنیپت فقط چیدمان، فیلدها و ظاهر را مرتب می‌کند.
 *
 * ─── نصب در WPCode ───
 *  ۱. Code Snippets > Add Snippet > Add Your Custom Code > PHP Snippet
 *  ۲. کل همین فایل را Paste کنید.
 *  ۳. Insert Method: Auto Insert  —  Location: Run Everywhere
 *  ۴. Save و Activate
 *
 * ─── نمایش در برگه «تسویه حساب» (/checkout/) ───
 *  با المنتور: ویجت قدیمی را حذف کنید و یک ویجت Shortcode در یک کانتینر تمام‌عرض بگذارید:
 *      [higer_checkout]
 *  بدون المنتور: در تنظیمات پایین 'auto_replace' را true کنید.
 *  حتی بدون شورت‌کد هم (روی همان فرم پیش‌فرض برگه) ترتیب فیلدها، فیلد شماره همراه/ایمیل،
 *  جای «توضیحات تکمیلی» و استایل‌ها اعمال می‌شوند.
 *
 * ─── شورت‌کد ───
 *  [higer_checkout]                  تسویه حساب کامل با سربرگ و نوار مراحل
 *  [higer_checkout fullwidth="no"]   بدون کشیدگی تمام‌عرض
 *  [higer_checkout hero="no"]        بدون سربرگ سرمه‌ای
 *
 * ─── اصلاحات نسخه ۳ ───
 *  • ترتیب آدرس: استان ← شهر ← آدرس ← کد پستی ← پلاک/واحد
 *  • «توضیحات تکمیلی» دقیقاً زیر «جزئیات صورتحساب» و داخل همان کارت
 *  • فقط «شماره همراه» با ستاره (الزامی)؛ فیلد «تلفن» حذف شد. اعتبارسنجی ۰۹ و تبدیل خودکار ارقام فارسی
 *  • ایمیل اختیاری است
 *  • رفع نیمهٔ خالی کارت صورتحساب (فرم تمام‌عرض و دو ستونه)
 *  • رفع ظاهر پیش‌فرض ووکامرس: کادر آبی و آیکون‌های خراب، جدول با خطوط، select2 نامتوازن، چک‌باکس ناهمگون
 *  • صفحه «سفارش دریافت شد» دیگر با پیام «سبد خالی» جایگزین نمی‌شود
 *
 * ─── نکته‌ها ───
 *  • شماره همراه در فیلد استاندارد billing_phone ذخیره می‌شود (مثل Account.php) و ستاره‌دار (required) است.
 *  • برای برگرداندن فیلد دوم (تلفن ثابت اختیاری)، در تنظیمات 'landline' را true کنید؛
 *    در این صورت در متای billing_landline ذخیره و در پیشخوان سفارش نمایش داده می‌شود.
 *  • ایمیل اختیاری است؛ برای ساخت حساب بدون ایمیل، همان ایمیل رزرو Account.php به‌کار می‌رود
 *    و روی خود سفارش ثبت نمی‌شود.
 *  • در «چک‌اوت بلوکی» ووکامرس ایمیل همیشه اجباری است (محدودیت خود ووکامرس)؛ برای
 *    اختیاری‌بودن آن از چک‌اوت کلاسیک (شورت‌کد) استفاده کنید.
 */

defined( 'ABSPATH' ) || exit;

/* ============================================================
   بخش ۱ — تنظیمات (فقط اینجا را ویرایش کنید)
   ============================================================ */
if ( ! function_exists( 'higer_checkout_config' ) ) {
	function higer_checkout_config() {
		$home = function_exists( 'home_url' ) ? home_url( '/' ) : 'https://higermattress.ir/';
		$cart = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : rtrim( $home, '/' ) . '/my-cart/';
		$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : rtrim( $home, '/' ) . '/shop/';

		return array(
			/* --- رفتار --- */
			'auto_replace'    => false, // true = جایگزینی خودکار محتوای برگه تسویه حساب (بدون المنتور)
			'show_hero'       => true,  // سربرگ سرمه‌ای با مسیر صفحه و نوار مراحل
			'show_order_notes' => true, // نمایش «توضیحات تکمیلی» (حتی اگر در تنظیمات ووکامرس خاموش باشد)

			/* --- لینک‌ها و تماس --- */
			'home_url'        => $home,
			'cart_url'        => $cart,
			'shop_url'        => $shop,
			'phone_label'     => '۰۹۱۱۱۱۸۶۴۸۵',
			'phone_url'       => 'tel:+989111186485',

			/* --- متن‌ها --- */
			'title'           => 'تسویه حساب',
			'subtitle'        => 'اطلاعات تحویل را وارد کنید و سفارش خود را نهایی کنید.',
			'title_received'  => 'سفارش شما ثبت شد',
			'subtitle_received' => 'از اعتماد شما سپاسگزاریم؛ کارشناسان هیگر در صورت نیاز برای هماهنگی تماس می‌گیرند.',
			'button_text'     => 'پرداخت و ثبت سفارش',
			'secure_note'     => 'اتصال شما امن است و اطلاعات کارت شما ذخیره نمی‌شود.',
			'billing_title'   => 'جزئیات صورتحساب',
			'billing_sub'     => 'این اطلاعات برای صدور فاکتور و ارسال سفارش استفاده می‌شود.',
			'notes_title'     => 'توضیحات تکمیلی',
			'notes_sub'       => 'اختیاری؛ هر نکته‌ای برای تحویل یا هماهنگی سفارش دارید اینجا بنویسید.',
			'notes_placeholder' => 'مثلاً زمان مناسب تحویل، طبقه، دسترسی آسانسور یا هر توضیح دیگری که لازم است بدانیم.',
			'review_title'    => 'خلاصه سفارش',
			'help_text'       => 'سؤالی درباره سایز، ارسال یا پرداخت دارید؟ با کارشناسان هیگر تماس بگیرید.',

			/* --- فیلدهای تماس --- */
			'fields' => array(
				'mobile_label'      => 'شماره همراه',          // الزامی (ستاره‌دار)
				'mobile_hint'       => 'برای هماهنگی ارسال با همین شماره تماس می‌گیریم.',
				'landline'          => false,                   // پیش‌فرض: فقط «شماره همراه»؛ true = نمایش فیلد دوم تلفن ثابت (اختیاری)
				'landline_label'    => 'تلفن ثابت',            // اختیاری (فقط اگر landline فعال شود)
				'landline_hint'     => 'همراه با کد شهر، مثلاً ۰۱۱۳۲۲۵۴۹۹۲',
				'email_label'       => 'ایمیل',                // اختیاری
				'email_hint'        => 'برای دریافت اطلاعات سفارش (اختیاری).',
				'validate_postcode' => true,                    // کد پستی ایران باید ۱۰ رقم باشد
				'guest_email_domain' => 'guests.higermattress.ir', // دامنه ایمیل رزرو Account.php
			),

			/* --- پیام وقتی هیچ درگاه پرداختی فعال نیست --- */
			'no_payment_title' => 'روش پرداخت هنوز فعال نشده است',
			'no_payment_text'  => 'لطفاً برای تکمیل سفارش با پشتیبانی هیگر تماس بگیرید تا ثبت سفارش و پرداخت به‌صورت تلفنی یا کارت‌به‌کارت انجام شود.',

			/* --- نوار اعتماد زیر فرم --- */
			'trust' => array(
				array( 'icon' => 'lock',   'title' => 'پرداخت امن',            'sub' => 'اتصال رمزنگاری‌شده به درگاه بانکی' ),
				array( 'icon' => 'truck',  'title' => 'هماهنگی ارسال',         'sub' => 'زمان و هزینه ارسال با شما هماهنگ می‌شود' ),
				array( 'icon' => 'shield', 'title' => 'ضمانت معتبر فاکتوری',   'sub' => 'شروع گارانتی از تاریخ ثبت فاکتور' ),
			),
		);
	}
}

/* ============================================================
   بخش ۲ — توابع کمکی (ارقام، آیکون‌ها، کلیدهای فیلد)
   ============================================================ */
if ( ! function_exists( 'higer_checkout_en_digits' ) ) {
	function higer_checkout_en_digits( $value ) {
		$fa = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
		$ar = array( '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩' );
		$en = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
		return str_replace( $ar, $en, str_replace( $fa, $en, (string) $value ) );
	}
}
if ( ! function_exists( 'higer_checkout_fa_digits' ) ) {
	function higer_checkout_fa_digits( $value ) {
		return strtr( (string) $value, array(
			'0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
			'5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
		) );
	}
}

/** شماره همراه ← قالب استاندارد 09xxxxxxxxx (پیش‌شماره‌های +98 و 0098 و 98 حذف می‌شوند). */
if ( ! function_exists( 'higer_checkout_normalize_mobile' ) ) {
	function higer_checkout_normalize_mobile( $raw ) {
		$d = preg_replace( '/[\s\-\.\(\)]+/', '', higer_checkout_en_digits( $raw ) );
		if ( '' === $d ) {
			return '';
		}
		if ( preg_match( '/^(?:\+98|0098|98)(9\d{9})$/', $d, $m ) ) {
			return '0' . $m[1];
		}
		if ( preg_match( '/^9\d{9}$/', $d ) ) {
			return '0' . $d;
		}
		return $d;
	}
}

/** تلفن ثابت ← فقط ارقام انگلیسی (با پشتیبانی از پیش‌شماره 98). */
if ( ! function_exists( 'higer_checkout_normalize_landline' ) ) {
	function higer_checkout_normalize_landline( $raw ) {
		$d = preg_replace( '/[\s\-\.\(\)]+/', '', higer_checkout_en_digits( $raw ) );
		if ( preg_match( '/^(?:\+98|0098|98)(\d{9,10})$/', $d, $m ) ) {
			return '0' . $m[1];
		}
		return $d;
	}
}

if ( ! function_exists( 'higer_checkout_icon' ) ) {
	function higer_checkout_icon( $name, $size = 18 ) {
		$paths = array(
			'lock'    => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
			'truck'   => '<path d="M3 6h11v10H3z"/><path d="M14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
			'shield'  => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
			'phone'   => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
			'check'   => '<path d="m5 12.5 4.5 4.5L19 6.5"/>',
			'bag'     => '<path d="M5 8h14l-1 13H6L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
			'headset' => '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="13" width="4" height="7" rx="2"/><rect x="17" y="13" width="4" height="7" rx="2"/><path d="M19 20a3 3 0 0 1-3 2h-3"/>',
		);
		$p = isset( $paths[ $name ] ) ? $paths[ $name ] : '';
		return '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p . '</svg>';
	}
}

/**
 * کلیدهای فیلد شماره همراه و تلفن ثابت دوم.
 * پیش‌فرض: همراه = billing_phone (مثل Account.php) و تلفن دوم = billing_landline (مخفی است).
 * اگر افزونه‌ای فیلد جداگانه موبایل ساخته باشد، همان «همراه» می‌شود و billing_phone نقش فیلد دوم را دارد.
 */
if ( ! function_exists( 'higer_checkout_phone_keys' ) ) {
	function higer_checkout_phone_keys( $billing ) {
		$mobile   = 'billing_phone';
		$landline = 'billing_landline';
		$billing  = is_array( $billing ) ? $billing : array();
		foreach ( array( 'billing_mobile', 'billing_cellphone', 'billing_mobile_number', 'billing_phone_mobile' ) as $key ) {
			if ( isset( $billing[ $key ] ) ) {
				$mobile   = $key;
				$landline = 'billing_phone';
				break;
			}
		}
		return apply_filters( 'higer_checkout_phone_keys', array( $mobile, $landline ), $billing );
	}
}
if ( ! function_exists( 'higer_checkout_current_phone_keys' ) ) {
	function higer_checkout_current_phone_keys() {
		$billing = array();
		if ( function_exists( 'WC' ) && WC() && method_exists( WC(), 'checkout' ) && WC()->checkout() ) {
			$billing = WC()->checkout()->get_checkout_fields( 'billing' );
		}
		return higer_checkout_phone_keys( $billing );
	}
}

/** آیا صفحه، «تسویه حساب» (نه سفارش دریافت‌شده/پرداخت سفارش) است؟ */
if ( ! function_exists( 'higer_checkout_is_form_page' ) ) {
	function higer_checkout_is_form_page() {
		if ( ! function_exists( 'is_checkout' ) || ! is_checkout() ) {
			return false;
		}
		if ( function_exists( 'is_wc_endpoint_url' ) && ( is_wc_endpoint_url( 'order-received' ) || is_wc_endpoint_url( 'order-pay' ) ) ) {
			return false;
		}
		return true;
	}
}

/* ============================================================
   بخش ۳ — ترتیب و نوع فیلدها
   ============================================================ */

/* ترتیب آدرس: استان ← شهر ← آدرس ← کد پستی ← پلاک/واحد (اختیاری) */
if ( ! function_exists( 'higer_checkout_field_priorities' ) ) {
	function higer_checkout_field_priorities() {
		return array(
			'first_name' => 10,
			'last_name'  => 20,
			'country'    => 30,
			'state'      => 40, // استان
			'city'       => 50, // شهر
			'address_1'  => 60, // آدرس
			'postcode'   => 70, // کد پستی
			'address_2'  => 80, // پلاک، واحد و طبقه (اختیاری)
		);
	}
}

if ( ! function_exists( 'higer_checkout_order_fields' ) ) {
	/** ترتیب و برچسب فارسی فیلدهای آدرس (صورتحساب و ارسال). */
	function higer_checkout_order_fields( $fields ) {
		if ( ! is_array( $fields ) ) {
			return $fields;
		}
		$priorities = higer_checkout_field_priorities();
		$labels     = array(
			'state'     => 'استان',
			'city'      => 'شهر',
			'address_1' => 'آدرس',
			'address_2' => 'پلاک، واحد و طبقه',
			'postcode'  => 'کد پستی',
		);

		foreach ( $fields as $key => $field ) {
			$base = preg_replace( '/^(billing|shipping)_/', '', (string) $key );

			if ( isset( $priorities[ $base ] ) ) {
				$fields[ $key ]['priority'] = $priorities[ $base ];
			}
			if ( isset( $labels[ $base ] ) ) {
				$fields[ $key ]['label'] = $labels[ $base ];
			}
			if ( 'address_1' === $base ) {
				$fields[ $key ]['placeholder'] = 'نام خیابان، کوچه و پلاک ساختمان';
			}
			if ( 'address_2' === $base ) {
				/* برچسب باید دیده شود تا کنار «کد پستی» هم‌تراز بماند */
				$fields[ $key ]['label_class'] = array();
				$fields[ $key ]['placeholder'] = 'مثلاً پلاک ۴، واحد ۱۲، طبقه ۳';
				$fields[ $key ]['required']    = false;
			}
			if ( 'postcode' === $base ) {
				/* placeholder فقط ارقام است؛ متن فارسی در جهت LTR به‌هم‌ریخته نمایش داده می‌شد */
				$fields[ $key ]['input_class']       = array( 'hck-ltr' );
				$fields[ $key ]['placeholder']       = '۱۲۳۴۵۶۷۸۹۰';
				$fields[ $key ]['description']       = '۱۰ رقم، بدون خط تیره';
				$fields[ $key ]['custom_attributes'] = array( 'inputmode' => 'numeric', 'maxlength' => '10', 'data-hck' => 'postcode' );
			}
		}
		return $fields;
	}
}
if ( function_exists( 'add_filter' ) ) {
	add_filter( 'woocommerce_default_address_fields', 'higer_checkout_order_fields', 999 );
	add_filter( 'woocommerce_billing_fields', 'higer_checkout_order_fields', 999 );
	add_filter( 'woocommerce_shipping_fields', 'higer_checkout_order_fields', 999 );
}

/** چک‌اوت بلوکی ووکامرس ترتیب فیلدها را از locale کشور می‌خواند. */
if ( ! function_exists( 'higer_checkout_order_locale' ) ) {
	function higer_checkout_order_locale( $locale ) {
		if ( ! is_array( $locale ) ) {
			return $locale;
		}
		if ( ! isset( $locale['IR'] ) || ! is_array( $locale['IR'] ) ) {
			$locale['IR'] = array();
		}
		foreach ( higer_checkout_field_priorities() as $key => $priority ) {
			$locale['IR'][ $key ] = isset( $locale['IR'][ $key ] ) && is_array( $locale['IR'][ $key ] )
				? array_merge( $locale['IR'][ $key ], array( 'priority' => $priority ) )
				: array( 'priority' => $priority );
		}
		$locale['IR']['state']['label'] = 'استان';
		$locale['IR']['city']['label']  = 'شهر';
		return $locale;
	}
}
if ( function_exists( 'add_filter' ) ) {
	add_filter( 'woocommerce_get_country_locale', 'higer_checkout_order_locale', 999 );
}

/* شماره همراه الزامی (ستاره‌دار) | ایمیل اختیاری | توضیحات تکمیلی */
if ( ! function_exists( 'higer_checkout_fields_filter' ) ) {
	function higer_checkout_fields_filter( $fields ) {
		if ( ! is_array( $fields ) ) {
			return $fields;
		}
		$cfg = higer_checkout_config();
		$f   = $cfg['fields'];

		if ( isset( $fields['billing'] ) && is_array( $fields['billing'] ) ) {
			list( $mobile_key, $landline_key ) = higer_checkout_phone_keys( $fields['billing'] );
			$landline_on = ! empty( $f['landline'] );

			/* شماره همراه — الزامی و ستاره‌دار (جایگزین «تلفن» پیش‌فرض ووکامرس) */
			if ( isset( $fields['billing'][ $mobile_key ] ) ) {
				$fields['billing'][ $mobile_key ] = array_merge( $fields['billing'][ $mobile_key ], array(
					'label'             => $f['mobile_label'],
					'type'              => 'tel',
					'required'          => true,
					'placeholder'       => '۰۹۱۲۳۴۵۶۷۸۹',
					'autocomplete'      => 'tel',
					'description'       => $f['mobile_hint'],
					'class'             => array( $landline_on ? 'form-row-first' : 'form-row-wide' ),
					'input_class'       => array( 'hck-ltr' ),
					'custom_attributes' => array( 'inputmode' => 'tel', 'data-hck' => 'mobile' ),
					'validate'          => array(),
					'priority'          => 100,
				) );
			}

			/* تلفن ثابت دوم — فقط اگر در تنظیمات فعال باشد؛ در غیر این صورت هیچ فیلد «تلفن» باقی نمی‌ماند */
			if ( $landline_on ) {
				$existing = isset( $fields['billing'][ $landline_key ] ) && is_array( $fields['billing'][ $landline_key ] )
					? $fields['billing'][ $landline_key ]
					: array();
				$fields['billing'][ $landline_key ] = array_merge( $existing, array(
					'label'             => $f['landline_label'],
					'type'              => 'tel',
					'required'          => false,
					'placeholder'       => '۰۱۱۳۲۲۵۴۹۹۲',
					'autocomplete'      => 'tel-national',
					'description'       => $f['landline_hint'],
					'class'             => array( 'form-row-last' ),
					'input_class'       => array( 'hck-ltr' ),
					'custom_attributes' => array( 'inputmode' => 'tel', 'data-hck' => 'landline' ),
					'validate'          => array(),
					'priority'          => 105,
				) );
			} elseif ( isset( $fields['billing'][ $landline_key ] ) && $landline_key !== $mobile_key ) {
				unset( $fields['billing'][ $landline_key ] );
			}

			/* ایمیل — اختیاری */
			if ( isset( $fields['billing']['billing_email'] ) ) {
				$fields['billing']['billing_email'] = array_merge( $fields['billing']['billing_email'], array(
					'label'             => $f['email_label'],
					'required'          => false,
					'placeholder'       => 'name@example.com',
					'description'       => $f['email_hint'],
					'class'             => array( 'form-row-wide' ),
					'input_class'       => array( 'hck-ltr' ),
					'validate'          => array( 'email' ),
					'priority'          => 110,
				) );
			}
		}

		/* توضیحات تکمیلی (یادداشت سفارش) */
		if ( isset( $fields['order']['order_comments'] ) ) {
			$fields['order']['order_comments'] = array_merge( $fields['order']['order_comments'], array(
				'label'             => $cfg['notes_title'],
				'label_class'       => array( 'hck-sr' ),
				'placeholder'       => $cfg['notes_placeholder'],
				'custom_attributes' => array( 'rows' => 5 ),
			) );
		}
		return $fields;
	}
}
if ( function_exists( 'add_filter' ) ) {
	add_filter( 'woocommerce_checkout_fields', 'higer_checkout_fields_filter', 30 );
	/* نمایش «توضیحات تکمیلی» حتی اگر در تنظیمات ووکامرس خاموش باشد */
	add_filter( 'woocommerce_enable_order_notes_field', function ( $enabled ) {
		$cfg = higer_checkout_config();
		return ! empty( $cfg['show_order_notes'] ) ? true : $enabled;
	}, 20 );
}

/* ============================================================
   بخش ۴ — پاک‌سازی ورودی‌ها و اعتبارسنجی
   ============================================================ */

/* ارقام فارسی/عربی و فاصله‌ها پیش از اعتبارسنجی ووکامرس اصلاح می‌شوند */
if ( ! function_exists( 'higer_checkout_clean_phone' ) ) {
	function higer_checkout_clean_phone( $value, $key ) {
		list( $mobile_key ) = higer_checkout_current_phone_keys();
		return ( $key === $mobile_key )
			? higer_checkout_normalize_mobile( $value )
			: higer_checkout_normalize_landline( $value );
	}
}
if ( function_exists( 'add_filter' ) ) {
	foreach ( array( 'billing_phone', 'billing_mobile', 'billing_cellphone', 'billing_mobile_number', 'billing_phone_mobile', 'billing_landline' ) as $hck_key ) {
		add_filter( 'woocommerce_process_checkout_field_' . $hck_key, function ( $value ) use ( $hck_key ) {
			return higer_checkout_clean_phone( $value, $hck_key );
		} );
	}
	foreach ( array( 'billing_postcode', 'shipping_postcode' ) as $hck_key ) {
		add_filter( 'woocommerce_process_checkout_field_' . $hck_key, function ( $value ) {
			return preg_replace( '/[\s\-]+/', '', higer_checkout_en_digits( $value ) );
		} );
	}
}

/* اعتبارسنجی قالب شماره همراه، تلفن ثابت دوم (اگر فعال باشد) و کد پستی */
if ( ! function_exists( 'higer_checkout_validate' ) ) {
	function higer_checkout_validate( $data, $errors ) {
		if ( ! is_array( $data ) || ! is_object( $errors ) || ! method_exists( $errors, 'add' ) ) {
			return;
		}
		$cfg = higer_checkout_config();
		$f   = $cfg['fields'];
		list( $mobile_key, $landline_key ) = higer_checkout_current_phone_keys();

		$mobile = isset( $data[ $mobile_key ] ) ? (string) $data[ $mobile_key ] : '';
		if ( '' !== $mobile && ! preg_match( '/^09\d{9}$/', $mobile ) ) {
			$errors->add(
				'hck_mobile_invalid',
				'<strong>' . esc_html( $f['mobile_label'] ) . '</strong> معتبر نیست؛ باید ۱۱ رقم و با ۰۹ شروع شود (مثال: ۰۹۱۱۱۱۸۶۴۸۵).',
				array( 'id' => $mobile_key )
			);
		}

		if ( ! empty( $f['landline'] ) ) {
			$land = isset( $data[ $landline_key ] ) ? (string) $data[ $landline_key ] : '';
			if ( '' !== $land && ! preg_match( '/^\d{8,11}$/', $land ) ) {
				$errors->add(
					'hck_landline_invalid',
					'<strong>' . esc_html( $f['landline_label'] ) . '</strong> معتبر نیست؛ فقط ارقام و همراه با کد شهر وارد کنید (مثال: ۰۱۱۳۲۲۵۴۹۹۲).',
					array( 'id' => $landline_key )
				);
			}
		}

		if ( ! empty( $f['validate_postcode'] ) ) {
			$types = array( 'billing' );
			if ( ! empty( $data['ship_to_different_address'] ) ) {
				$types[] = 'shipping';
			}
			foreach ( $types as $type ) {
				$country = isset( $data[ $type . '_country' ] ) ? (string) $data[ $type . '_country' ] : '';
				$post    = isset( $data[ $type . '_postcode' ] ) ? (string) $data[ $type . '_postcode' ] : '';
				if ( 'IR' === $country && '' !== $post && ! preg_match( '/^\d{10}$/', $post ) ) {
					$errors->add(
						'hck_' . $type . '_postcode_invalid',
						'<strong>کد پستی</strong> باید ۱۰ رقم و بدون خط تیره باشد.',
						array( 'id' => $type . '_postcode' )
					);
				}
			}
		}
	}
}
if ( function_exists( 'add_action' ) ) {
	add_action( 'woocommerce_after_checkout_validation', 'higer_checkout_validate', 10, 2 );
}

/* پیام «الزامی» تمیز: «شماره همراه الزامی است» به‌جای «صورتحساب شماره همراه …» */
if ( ! function_exists( 'higer_checkout_required_notice' ) ) {
	function higer_checkout_required_notice( $notice, $field_label = '' ) {
		$label = trim( wp_strip_all_tags( (string) $field_label ) );
		if ( '' === $label ) {
			return $notice;
		}
		$strip = array_filter( array(
			trim( sprintf( _x( 'Billing %s', 'checkout-validation', 'woocommerce' ), '' ) ),
			trim( sprintf( _x( 'Shipping %s', 'checkout-validation', 'woocommerce' ), '' ) ),
		) );
		if ( $strip ) {
			$label = trim( str_replace( $strip, '', $label ) );
		}
		if ( '' === $label ) {
			return $notice;
		}
		return 'تکمیل <strong>' . esc_html( $label ) . '</strong> الزامی است.';
	}
}
if ( function_exists( 'add_filter' ) ) {
	add_filter( 'woocommerce_checkout_required_field_notice', 'higer_checkout_required_notice', 20, 2 );
}

/* ایمیل اختیاری و ساخت حساب بدون ایمیل (سازگار با Account.php) */
if ( ! function_exists( 'higer_checkout_guest_email_domain' ) ) {
	function higer_checkout_guest_email_domain() {
		$cfg = higer_checkout_config();
		return ! empty( $cfg['fields']['guest_email_domain'] ) ? (string) $cfg['fields']['guest_email_domain'] : 'guests.higermattress.ir';
	}
}
if ( ! function_exists( 'higer_checkout_posted_data' ) ) {
	function higer_checkout_posted_data( $data ) {
		if ( ! is_array( $data ) ) {
			return $data;
		}
		/* اگر افزونه‌ای فیلد موبایل جدا ساخته و فیلد دوم مخفی است، شماره همراه در billing_phone هم کپی شود
		 * تا تلفن سفارش، پیامک‌ها و افزونه‌های جانبی خالی نمانند. */
		list( $mobile_key ) = higer_checkout_current_phone_keys();
		$cfg_landline_off   = true;
		if ( function_exists( 'higer_checkout_config' ) ) {
			$tmp_cfg          = higer_checkout_config();
			$cfg_landline_off = empty( $tmp_cfg['fields']['landline'] );
		}
		if ( $cfg_landline_off && 'billing_phone' !== $mobile_key && ! empty( $data[ $mobile_key ] ) && empty( $data['billing_phone'] ) ) {
			$data['billing_phone'] = $data[ $mobile_key ];
		}
		if ( is_user_logged_in() ) {
			return $data;
		}
		$email = isset( $data['billing_email'] ) ? trim( (string) $data['billing_email'] ) : '';
		if ( '' !== $email ) {
			return $data;
		}
		$needs_account = ! empty( $data['createaccount'] );
		if ( ! $needs_account && function_exists( 'WC' ) && WC() && WC()->checkout() && method_exists( WC()->checkout(), 'is_registration_required' ) ) {
			$needs_account = (bool) WC()->checkout()->is_registration_required();
		}
		if ( ! $needs_account ) {
			return $data;
		}
		list( $mobile_key ) = higer_checkout_current_phone_keys();
		$mobile = isset( $data[ $mobile_key ] ) ? preg_replace( '/^0/', '', (string) $data[ $mobile_key ] ) : '';
		if ( preg_match( '/^9\d{9}$/', $mobile ) ) {
			$data['billing_email'] = 'customer-' . $mobile . '@' . higer_checkout_guest_email_domain();
		}
		return $data;
	}
}
if ( ! function_exists( 'higer_checkout_clear_guest_email_order' ) ) {
	function higer_checkout_clear_guest_email_order( $order, $data = array() ) {
		if ( is_object( $order ) && method_exists( $order, 'get_billing_email' ) ) {
			$email = (string) $order->get_billing_email();
			if ( '' !== $email && false !== stripos( $email, '@' . higer_checkout_guest_email_domain() ) ) {
				$order->set_billing_email( '' );
			}
		}
	}
}
if ( ! function_exists( 'higer_checkout_clear_guest_email_customer' ) ) {
	function higer_checkout_clear_guest_email_customer( $customer, $data = array() ) {
		if ( is_object( $customer ) && method_exists( $customer, 'get_billing_email' ) ) {
			$email = (string) $customer->get_billing_email();
			if ( '' !== $email && false !== stripos( $email, '@' . higer_checkout_guest_email_domain() ) ) {
				$customer->set_billing_email( '' );
			}
		}
	}
}
if ( ! function_exists( 'higer_checkout_hide_guest_email_value' ) ) {
	/** ایمیل رزرو حساب‌های فقط-موبایل نباید داخل فیلد ایمیل نمایش داده شود. */
	function higer_checkout_hide_guest_email_value( $value, $input ) {
		if ( 'billing_email' !== $input || null !== $value || isset( $_POST['billing_email'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return $value;
		}
		$current = '';
		if ( function_exists( 'WC' ) && WC() && WC()->customer ) {
			$current = (string) WC()->customer->get_billing_email();
		}
		if ( '' === $current && is_user_logged_in() ) {
			$user    = wp_get_current_user();
			$current = $user ? (string) $user->user_email : '';
		}
		if ( '' !== $current && false !== stripos( $current, '@' . higer_checkout_guest_email_domain() ) ) {
			return '';
		}
		return $value;
	}
}
if ( function_exists( 'add_filter' ) ) {
	add_filter( 'woocommerce_checkout_posted_data', 'higer_checkout_posted_data', 20 );
	add_filter( 'woocommerce_checkout_get_value', 'higer_checkout_hide_guest_email_value', 20, 2 );
	add_action( 'woocommerce_checkout_create_order', 'higer_checkout_clear_guest_email_order', 50, 2 );
	add_action( 'woocommerce_checkout_update_customer', 'higer_checkout_clear_guest_email_customer', 50, 2 );
}

/* نمایش تلفن ثابت در پیشخوان سفارش */
if ( ! function_exists( 'higer_checkout_admin_billing_fields' ) ) {
	function higer_checkout_admin_billing_fields( $fields ) {
		$cfg = higer_checkout_config();
		if ( is_array( $fields ) && ! empty( $cfg['fields']['landline'] ) && ! isset( $fields['landline'] ) ) {
			$fields['landline'] = array(
				'label'         => $cfg['fields']['landline_label'],
				'show'          => true,
				'wrapper_class' => 'form-field-wide',
			);
		}
		return $fields;
	}
}
if ( function_exists( 'add_filter' ) ) {
	add_filter( 'woocommerce_admin_billing_fields', 'higer_checkout_admin_billing_fields' );
}

/* ============================================================
   بخش ۵ — سرتیترها، پیام‌های حالت خالی و دکمه نهایی
   ============================================================ */
if ( ! function_exists( 'higer_checkout_sec_head' ) ) {
	function higer_checkout_sec_head( $num, $title, $sub ) {
		return '<div class="hck-sec-head"><span class="hck-sec-num" aria-hidden="true">' . esc_html( $num ) . '</span>'
			. '<div><h2 class="hck-sec-title">' . esc_html( $title ) . '</h2><p class="hck-sec-sub">' . esc_html( $sub ) . '</p></div></div>';
	}
}
if ( ! function_exists( 'higer_checkout_billing_head' ) ) {
	function higer_checkout_billing_head() {
		$cfg = higer_checkout_config();
		echo higer_checkout_sec_head( '۱', $cfg['billing_title'], $cfg['billing_sub'] ); // phpcs:ignore
	}
}
if ( ! function_exists( 'higer_checkout_notes_head' ) ) {
	function higer_checkout_notes_head() {
		if ( ! apply_filters( 'woocommerce_enable_order_notes_field', 'yes' === get_option( 'woocommerce_enable_order_comments', 'yes' ) ) ) {
			return;
		}
		$cfg = higer_checkout_config();
		echo higer_checkout_sec_head( '۲', $cfg['notes_title'], $cfg['notes_sub'] ); // phpcs:ignore
	}
}
if ( ! function_exists( 'higer_checkout_review_head' ) ) {
	function higer_checkout_review_head() {
		$cfg   = higer_checkout_config();
		$count = ( function_exists( 'WC' ) && WC() && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
		echo '<div class="hck-review-head"><div class="hck-review-title"><span class="hck-review-ico">' . higer_checkout_icon( 'bag', 17 ) . '</span>' // phpcs:ignore
			. '<h2>' . esc_html( $cfg['review_title'] ) . '</h2></div>'
			. '<span class="hck-count">' . esc_html( higer_checkout_fa_digits( $count ) ) . ' کالا</span></div>';
	}
}
if ( ! function_exists( 'higer_checkout_secure_note' ) ) {
	function higer_checkout_secure_note() {
		$cfg = higer_checkout_config();
		if ( empty( $cfg['secure_note'] ) ) {
			return;
		}
		echo '<p class="hck-secure-note">' . higer_checkout_icon( 'lock', 13 ) . ' ' . esc_html( $cfg['secure_note'] ) . '</p>'; // phpcs:ignore
	}
}
if ( function_exists( 'add_action' ) ) {
	add_action( 'woocommerce_before_checkout_billing_form', 'higer_checkout_billing_head', 5 );
	add_action( 'woocommerce_before_order_notes', 'higer_checkout_notes_head', 5 );
	add_action( 'woocommerce_checkout_order_review', 'higer_checkout_review_head', 5 );
	add_action( 'woocommerce_review_order_after_submit', 'higer_checkout_secure_note' );
}

if ( ! function_exists( 'higer_checkout_no_payment_message' ) ) {
	function higer_checkout_no_payment_message( $message ) {
		/* وقتی هنوز کشور انتخاب نشده، پیام اصلی ووکامرس («ابتدا اطلاعات را تکمیل کنید») درست است */
		if ( ! function_exists( 'WC' ) || ! WC() || ! WC()->customer || ! WC()->customer->get_billing_country() ) {
			return $message;
		}
		$cfg = higer_checkout_config();
		return '<strong>' . esc_html( $cfg['no_payment_title'] ) . '</strong>'
			. '<span>' . esc_html( $cfg['no_payment_text'] ) . '</span>'
			. '<a class="hck-pay-call" href="' . esc_url( $cfg['phone_url'] ) . '">تماس با پشتیبانی ' . esc_html( $cfg['phone_label'] ) . '</a>';
	}
}
if ( ! function_exists( 'higer_checkout_no_shipping_message' ) ) {
	function higer_checkout_no_shipping_message( $message ) {
		$cfg = higer_checkout_config();
		return '<div class="hck-empty-shipping"><b>هزینه ارسال پس از تأیید نشانی مشخص می‌شود</b>'
			. 'برای هماهنگی زمان و هزینه ارسال، با دفتر مرکزی هیگر تماس بگیرید: '
			. '<a href="' . esc_url( $cfg['phone_url'] ) . '">' . esc_html( $cfg['phone_label'] ) . '</a></div>';
	}
}
if ( ! function_exists( 'higer_checkout_button_text' ) ) {
	function higer_checkout_button_text( $text ) {
		$cfg = higer_checkout_config();
		return ! empty( $cfg['button_text'] ) ? $cfg['button_text'] : $text;
	}
}
if ( ! function_exists( 'higer_checkout_order_button_html' ) ) {
	/** وقتی هیچ درگاهی فعال نیست، دکمه‌ای که سفارش ناقص ثبت می‌کند نمایش داده نمی‌شود. */
	function higer_checkout_order_button_html( $html ) {
		if ( function_exists( 'WC' ) && WC() && WC()->cart && WC()->cart->needs_payment() && WC()->payment_gateways ) {
			$available = WC()->payment_gateways->get_available_payment_gateways();
			if ( empty( $available ) ) {
				return '';
			}
		}
		return $html;
	}
}
if ( function_exists( 'add_filter' ) ) {
	add_filter( 'woocommerce_no_available_payment_methods_message', 'higer_checkout_no_payment_message', 20 );
	add_filter( 'woocommerce_no_shipping_available_html', 'higer_checkout_no_shipping_message', 20 );
	add_filter( 'woocommerce_cart_no_shipping_available_html', 'higer_checkout_no_shipping_message', 20 );
	add_filter( 'woocommerce_order_button_text', 'higer_checkout_button_text' );
	add_filter( 'woocommerce_order_button_html', 'higer_checkout_order_button_html', 20 );
}

/* ============================================================
   بخش ۶ — استایل و اسکریپت (فقط یک‌بار چاپ می‌شود)
   ============================================================ */
if ( ! function_exists( 'higer_checkout_assets' ) ) {
	function higer_checkout_assets() {
		static $printed = false;
		if ( $printed ) {
			return '';
		}
		$printed = true;

		$css = <<<'CSS'
/* ================== متغیرها ================== */
.hck-page, .higer-checkout {
  --hck-navy-950: #070f1d; --hck-navy-900: #10243e; --hck-navy-800: #183250; --hck-navy-700: #1f3e63; --hck-navy-600: #2b4e77;
  --hck-gold-600: #c8892a; --hck-gold-500: #d9a13b; --hck-gold-400: #e7b95c; --hck-gold-300: #f3d98b; --hck-gold-200: #f8ead0;
  --hck-cream: #faf7ef; --hck-paper: #f3efe3; --hck-line: #e3ddcd; --hck-ok: #047857; --hck-bad: #b91c1c;
  --hck-font: "IRANSans", "Vazirmatn", "Segoe UI", Tahoma, sans-serif;
}
.hck-sr { position: absolute !important; width: 1px; height: 1px; margin: -1px; padding: 0; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; border: 0; }

/* ================== قاب اصلی (شورت‌کد) ================== */
.higer-checkout {
  position: relative; display: block; direction: rtl; text-align: right; font-family: var(--hck-font);
  font-size: 15px; line-height: 1.7; color: var(--hck-navy-900); background: var(--hck-cream);
  -webkit-font-smoothing: antialiased; text-rendering: optimizeLegibility;
}
.higer-checkout *, .higer-checkout *::before, .higer-checkout *::after { box-sizing: border-box; }
.higer-checkout svg { display: block; flex-shrink: 0; }
.higer-checkout .hck-wrap { max-width: 1240px; margin-inline: auto; padding-inline: 16px; }
@media (min-width: 640px) { .higer-checkout .hck-wrap { padding-inline: 24px; } }
.higer-checkout .hck-body { padding-block: 32px 72px; }

/* ---- سربرگ سرمه‌ای ---- */
.higer-checkout .hck-hero {
  position: relative; overflow: hidden; padding-bottom: 34px; color: var(--hck-cream);
  background: radial-gradient(960px 440px at 85% -10%, rgba(217, 161, 59, .18), transparent 60%),
              radial-gradient(800px 420px at -10% 110%, rgba(43, 78, 119, .35), transparent 55%),
              linear-gradient(160deg, #0b1a30 0%, #10243e 48%, #16304f 100%);
}
.higer-checkout .hck-hero::before {
  content: ""; position: absolute; inset: 0; pointer-events: none;
  background-image: linear-gradient(rgba(243, 217, 139, .045) 1px, transparent 1px), linear-gradient(90deg, rgba(243, 217, 139, .045) 1px, transparent 1px);
  background-size: 44px 44px;
}
.higer-checkout .hck-hero > * { position: relative; }
.higer-checkout .hck-crumbs { margin-bottom: 24px; border-bottom: 1px solid rgba(243, 217, 139, .16); }
.higer-checkout .hck-crumbs ol { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin: 0; padding: 12px 0; list-style: none; font-size: 12px; font-weight: 700; color: rgba(250, 247, 239, .72); }
.higer-checkout .hck-crumbs li { display: inline-flex; align-items: center; gap: 6px; margin: 0; }
.higer-checkout .hck-crumbs li + li::before { content: "‹"; color: var(--hck-gold-400); font-weight: 900; }
.higer-checkout .hck-crumbs a { color: inherit; text-decoration: none; transition: color .2s; }
.higer-checkout .hck-crumbs a:hover { color: var(--hck-gold-300); }
.higer-checkout .hck-crumbs [aria-current] { color: #fff; font-weight: 900; }
.higer-checkout .hck-hero-row { display: flex; flex-direction: column; gap: 22px; }
@media (min-width: 1024px) { .higer-checkout .hck-hero-row { flex-direction: row; align-items: flex-end; justify-content: space-between; } }
.higer-checkout .hck-kicker {
  display: inline-flex; align-items: center; gap: 6px; padding: 5px 14px; border-radius: 9999px;
  border: 1px solid rgba(217, 161, 59, .4); background: rgba(7, 15, 29, .55); color: var(--hck-gold-300); font-size: 11px; font-weight: 800;
}
.higer-checkout h1.hck-hero-title { margin: 12px 0 0; padding: 0; font-family: inherit; font-size: 28px; font-weight: 900; line-height: 1.4; color: #fff; }
@media (min-width: 640px) { .higer-checkout h1.hck-hero-title { font-size: 36px; } }
.higer-checkout p.hck-hero-sub { max-width: 560px; margin: 8px 0 0; font-size: 13px; line-height: 1.95; color: rgba(248, 234, 208, .84); }
.higer-checkout ol.hck-steps {
  display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin: 0; padding: 10px 12px; list-style: none;
  border-radius: 18px; border: 1px solid rgba(243, 217, 139, .22); background: rgba(7, 15, 29, .45);
}
.higer-checkout .hck-step { display: inline-flex; align-items: center; gap: 8px; margin: 0; padding: 6px 10px; border-radius: 12px; font-size: 12px; font-weight: 800; color: rgba(250, 247, 239, .58); }
.higer-checkout .hck-step a { color: inherit; text-decoration: none; }
.higer-checkout .hck-step-num { display: grid; place-items: center; width: 24px; height: 24px; border-radius: 50%; border: 1px solid rgba(243, 217, 139, .28); font-size: 11px; font-weight: 900; }
.higer-checkout .hck-step.is-done { color: var(--hck-gold-300); }
.higer-checkout .hck-step.is-done .hck-step-num { background: rgba(217, 161, 59, .18); border-color: rgba(217, 161, 59, .5); }
.higer-checkout .hck-step.is-current { background: rgba(217, 161, 59, .16); color: var(--hck-gold-200); }
.higer-checkout .hck-step.is-current .hck-step-num { border-color: transparent; background: linear-gradient(180deg, #ecc470, #c8892a); color: var(--hck-navy-900); }
.higer-checkout .hck-step-sep { width: 22px; height: 1px; margin: 0; background: rgba(243, 217, 139, .24); }
@media (max-width: 480px) { .higer-checkout .hck-step-sep { display: none; } }

/* ================== چیدمان دو ستونه فرم ================== */
.hck-page form.woocommerce-checkout {
  display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 400px); gap: 24px; align-items: start;
  direction: rtl; text-align: right; font-family: var(--hck-font); font-size: 14px; line-height: 1.7; color: var(--hck-navy-900);
}
.hck-page form.woocommerce-checkout > * { min-width: 0; }
.hck-page form.woocommerce-checkout > :not(#customer_details):not(#order_review):not(#order_review_heading) { grid-column: 1 / -1; }
.hck-page #order_review_heading { display: none !important; }

/* ================== کارت جزئیات صورتحساب + توضیحات تکمیلی ================== */
.hck-page #customer_details {
  grid-column: 1; display: flex; flex-direction: column; float: none !important; width: auto !important; max-width: none !important;
  margin: 0; padding: 28px; border: 1px solid var(--hck-line); border-radius: 26px; background: #fff;
  box-shadow: 0 20px 50px rgba(16, 36, 62, .06);
}
.hck-page #customer_details::before, .hck-page #customer_details::after { display: none !important; content: none !important; }
/* هر دو ستون قدیمی به یک ستون تمام‌عرض تبدیل می‌شوند (رفع نیمهٔ خالی) */
.hck-page #customer_details .col-1, .hck-page #customer_details .col-2 { float: none !important; width: 100% !important; max-width: none !important; margin: 0; padding: 0; }
.hck-page #customer_details .col-1 { order: 1; }
.hck-page #customer_details .col-2 { display: contents; }
.hck-page #customer_details .woocommerce-additional-fields { order: 2; margin-top: 28px; padding-top: 28px; border-top: 1px dashed var(--hck-line); }
.hck-page #customer_details .woocommerce-shipping-fields { order: 3; }
/* عنوان‌های پیش‌فرض ووکامرس؛ جایشان را سرتیترهای هیگر گرفته است */
.hck-page .woocommerce-billing-fields > h3, .hck-page .woocommerce-additional-fields > h3 { display: none; }

.hck-page .hck-sec-head { display: flex; align-items: center; gap: 14px; margin: 0 0 22px; padding-bottom: 16px; border-bottom: 1px solid var(--hck-line); }
.hck-page .hck-sec-num {
  display: grid; place-items: center; flex: none; width: 40px; height: 40px; border-radius: 50%;
  border: 1px solid rgba(217, 161, 59, .45); background: var(--hck-navy-900); color: var(--hck-gold-300);
  font-size: 15px; font-weight: 900; box-shadow: 0 8px 18px rgba(16, 36, 62, .18);
}
.hck-page h2.hck-sec-title { margin: 0; padding: 0; font-family: inherit; font-size: 17px; font-weight: 900; line-height: 1.5; color: var(--hck-navy-900); }
.hck-page p.hck-sec-sub { margin: 2px 0 0; font-size: 12px; line-height: 1.8; color: var(--hck-navy-600); }

/* ---- شبکه فیلدها: دو ستون تمام‌عرض ---- */
.hck-page .woocommerce-billing-fields__field-wrapper,
.hck-page .woocommerce-shipping-fields__field-wrapper,
.hck-page .woocommerce-additional-fields__field-wrapper { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 16px; }
.hck-page .woocommerce .form-row { grid-column: 1 / -1; float: none !important; width: auto !important; margin: 0 0 18px !important; padding: 0 !important; clear: none; }
.hck-page .woocommerce :is(
  #billing_first_name_field, #billing_last_name_field, #billing_state_field, #billing_city_field, #billing_postcode_field,
  #billing_address_2_field, #billing_phone_field, #billing_landline_field, #billing_mobile_field,
  #shipping_first_name_field, #shipping_last_name_field, #shipping_state_field, #shipping_city_field, #shipping_postcode_field,
  #shipping_address_2_field, #shipping_phone_field
) { grid-column: span 1; }
.hck-page.hck-no-landline .woocommerce #billing_phone_field { grid-column: 1 / -1; }
.hck-page .woocommerce .form-row .woocommerce-input-wrapper { display: block; width: 100%; }
.hck-page .woocommerce .form-row label { display: block; margin: 0 0 7px; padding: 0; font-size: 13px; font-weight: 800; line-height: 1.6; color: var(--hck-navy-900); }
.hck-page .woocommerce abbr.required, .hck-page .woocommerce .required { color: var(--hck-gold-600); font-weight: 900; text-decoration: none !important; border: 0; cursor: default; }
.hck-page .woocommerce .optional { margin-inline-start: 4px; font-size: 11px; font-weight: 600; color: #8a92a1; }
.hck-page .woocommerce .form-row .description { display: block; margin-top: 6px; font-size: 11px; line-height: 1.8; color: #7b8392; }

/* ---- ورودی‌ها ---- */
.hck-page .woocommerce :is(input.input-text, input[type="text"], input[type="tel"], input[type="email"], input[type="password"], input[type="number"], textarea, select:not(.select2-hidden-accessible)) {
  display: block; width: 100%; min-height: 48px; margin: 0; padding: 11px 14px; border: 1.5px solid #ddd3bd; border-radius: 12px;
  background-color: #fdfcf8; box-shadow: none; color: var(--hck-navy-900); font-family: inherit; font-size: 14px; font-weight: 600; line-height: 1.6;
  outline: none; transition: border-color .2s, box-shadow .2s, background-color .2s;
}
.hck-page .woocommerce textarea { min-height: 124px; line-height: 1.95; resize: vertical; }
.hck-page .woocommerce ::placeholder { color: #9aa3b2; font-weight: 500; opacity: 1; }
.hck-page .woocommerce .hck-ltr { direction: ltr; text-align: right; letter-spacing: .04em; }
.hck-page .woocommerce .hck-ltr::placeholder { letter-spacing: 0; text-align: right; }
.hck-page .woocommerce :is(input.input-text, input[type="text"], input[type="tel"], input[type="email"], input[type="password"], textarea, select):focus {
  border-color: var(--hck-gold-500); background-color: #fff; box-shadow: 0 0 0 4px rgba(217, 161, 59, .15);
}
.hck-page .woocommerce .woocommerce-invalid :is(input.input-text, textarea, select),
.hck-page .woocommerce .woocommerce-invalid .select2-selection { border-color: var(--hck-bad) !important; background-color: #fef2f2 !important; }
.hck-page .woocommerce select:not(.select2-hidden-accessible) {
  -webkit-appearance: none; appearance: none; padding-left: 38px; cursor: pointer;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23b67b22' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
  background-repeat: no-repeat; background-position: left 13px center; background-size: 16px;
}

/* ---- select2 (کشور / استان / شهر) هم‌شکل بقیه فیلدها ---- */
.hck-page .woocommerce .select2-container { display: block; width: 100% !important; }
.hck-page .woocommerce .select2-container--default .select2-selection--single {
  display: flex; align-items: center; height: 48px; border: 1.5px solid #ddd3bd; border-radius: 12px; background: #fdfcf8; outline: none;
  transition: border-color .2s, box-shadow .2s;
}
.hck-page .woocommerce .select2-container--default .select2-selection--single .select2-selection__rendered {
  flex: 1; padding: 0 14px 0 36px !important; line-height: 1.5 !important; color: var(--hck-navy-900); font-size: 14px; font-weight: 600; text-align: right;
  overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
}
.hck-page .woocommerce .select2-container--default .select2-selection--single .select2-selection__placeholder { color: #9aa3b2; font-weight: 500; }
.hck-page .woocommerce .select2-container--default .select2-selection--single .select2-selection__arrow { top: 0 !important; left: 10px !important; right: auto !important; width: 22px; height: 46px !important; }
.hck-page .woocommerce .select2-container--default .select2-selection--single .select2-selection__arrow b { border-color: var(--hck-gold-600) transparent transparent transparent; }
.hck-page .woocommerce .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b { border-color: transparent transparent var(--hck-gold-600) transparent; }
.hck-page .woocommerce .select2-container--default.select2-container--focus .select2-selection--single,
.hck-page .woocommerce .select2-container--default.select2-container--open .select2-selection--single { border-color: var(--hck-gold-500); background: #fff; box-shadow: 0 0 0 4px rgba(217, 161, 59, .15); }
body.hck-page .select2-dropdown { z-index: 99999; overflow: hidden; border: 1.5px solid var(--hck-gold-500); border-radius: 12px; box-shadow: 0 18px 40px rgba(7, 15, 29, .18); font-family: var(--hck-font); }
body.hck-page .select2-search--dropdown { padding: 8px; }
body.hck-page .select2-search--dropdown .select2-search__field { padding: 9px 12px; border: 1.5px solid #ddd3bd; border-radius: 10px; font-family: inherit; font-size: 13px; outline: none; }
body.hck-page .select2-search--dropdown .select2-search__field:focus { border-color: var(--hck-gold-500); }
body.hck-page .select2-results__option { padding: 9px 14px; font-size: 13px; font-weight: 600; }
body.hck-page .select2-container--default .select2-results__option--highlighted[aria-selected],
body.hck-page .select2-container--default .select2-results__option--highlighted[data-selected] { background: var(--hck-navy-900); color: var(--hck-gold-300); }
body.hck-page .select2-container--default .select2-results__option[aria-selected="true"],
body.hck-page .select2-container--default .select2-results__option[data-selected="true"] { background: var(--hck-paper); color: var(--hck-navy-900); }

/* ---- چک‌باکس و رادیو ---- */
.hck-page .woocommerce :is(input[type="checkbox"], input[type="radio"]) {
  -webkit-appearance: none; appearance: none; position: relative; flex: none; display: inline-block; width: 19px; height: 19px; min-height: 0; margin: 0;
  padding: 0; border: 1.5px solid #c9bd9f; background: #fff; box-shadow: none; cursor: pointer; vertical-align: middle; transition: background .2s, border-color .2s;
}
.hck-page .woocommerce input[type="checkbox"] { border-radius: 6px; }
.hck-page .woocommerce input[type="radio"] { border-radius: 50%; }
.hck-page .woocommerce input[type="checkbox"]:checked { border-color: var(--hck-gold-600); background: linear-gradient(180deg, #ecc470, #c8892a); }
.hck-page .woocommerce input[type="checkbox"]:checked::after {
  content: ""; position: absolute; left: 5.5px; top: 1.5px; width: 5px; height: 10px; border: solid var(--hck-navy-900); border-width: 0 2.5px 2.5px 0; transform: rotate(45deg);
}
.hck-page .woocommerce input[type="radio"]:checked { border-color: var(--hck-gold-600); background: radial-gradient(circle, #c8892a 0 40%, #fff 46%); }
.hck-page .woocommerce input[type="checkbox"]:focus-visible, .hck-page .woocommerce input[type="radio"]:focus-visible { outline: 3px solid var(--hck-gold-600); outline-offset: 2px; }
.hck-page .woocommerce h3#ship-to-different-address { margin: 26px 0 18px; padding-top: 26px; border-top: 1px dashed var(--hck-line); font-family: inherit; font-size: 14px; font-weight: 800; }
.hck-page .woocommerce h3#ship-to-different-address label { display: inline-flex; align-items: center; gap: 10px; margin: 0; cursor: pointer; font-size: 14px; }
.hck-page .woocommerce .create-account, .hck-page .woocommerce .woocommerce-account-fields { margin-top: 6px; }
.hck-page .woocommerce .woocommerce-form__label-for-checkbox { display: inline-flex; align-items: center; gap: 10px; cursor: pointer; }

/* ================== پیام‌های ووکامرس (بدون کادر آبی و آیکون خراب) ================== */
.hck-page .woocommerce :is(.woocommerce-info, .woocommerce-message, .woocommerce-error)::before { display: none !important; content: none !important; }
.hck-page .woocommerce :is(.woocommerce-info, .woocommerce-message, .woocommerce-error) {
  position: relative; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; width: auto; margin: 0 0 16px; padding: 14px 18px !important;
  border: 1px solid var(--hck-line) !important; border-top-width: 1px !important; border-radius: 16px; background: #fff !important; color: var(--hck-navy-900) !important;
  font-size: 13px; font-weight: 700; line-height: 1.9; list-style: none; box-shadow: 0 10px 24px rgba(16, 36, 62, .05);
}
.hck-page .woocommerce .woocommerce-info { border-inline-start: 4px solid var(--hck-gold-500) !important; }
.hck-page .woocommerce .woocommerce-message { border-inline-start: 4px solid var(--hck-ok) !important; }
.hck-page .woocommerce ul.woocommerce-error { display: block; border-color: rgba(185, 28, 28, .3) !important; background: #fef2f2 !important; color: #991b1b !important; }
.hck-page .woocommerce ul.woocommerce-error li { margin: 0 0 4px; padding: 0; }
.hck-page .woocommerce ul.woocommerce-error li:last-child { margin-bottom: 0; }
.hck-page .woocommerce :is(.woocommerce-info, .woocommerce-message) a:not(.button) { color: var(--hck-gold-600); font-weight: 900; text-decoration: underline; }
.hck-page .woocommerce :is(.woocommerce-info, .woocommerce-message) a.button {
  padding: 8px 16px; border-radius: 9999px; background: var(--hck-navy-900); color: var(--hck-gold-300) !important; font-size: 12px; font-weight: 800; text-decoration: none;
}
.hck-page .woocommerce form.checkout_coupon, .hck-page .woocommerce form.woocommerce-form-login {
  margin: 0 0 18px; padding: 18px; border: 1px dashed rgba(217, 161, 59, .6); border-radius: 18px; background: #fffaf0;
}
.hck-page .woocommerce form.checkout_coupon { align-items: flex-start; flex-wrap: wrap; gap: 10px; }
.hck-page .woocommerce form.checkout_coupon p { margin: 0; font-size: 12.5px; }
.hck-page .woocommerce form.checkout_coupon p:first-child { flex: 0 0 100%; }
.hck-page .woocommerce form.checkout_coupon .form-row { flex: 1 1 200px; margin: 0 !important; }
.hck-page .woocommerce form.checkout_coupon .form-row-last { flex: 0 0 auto; }
.hck-page .woocommerce form.checkout_coupon button.button, .hck-page .woocommerce form.woocommerce-form-login button.button {
  min-height: 48px; padding: 0 22px; border: 0; border-radius: 9999px; background: var(--hck-navy-900); color: var(--hck-gold-300); font-family: inherit; font-size: 13px; font-weight: 800; cursor: pointer;
}
.hck-page .woocommerce form.woocommerce-form-login .form-row { grid-column: auto; }
.hck-page .woocommerce form.woocommerce-form-login .lost_password a { color: var(--hck-gold-600); font-weight: 800; }

/* ================== کارت سرمه‌ای خلاصه سفارش و پرداخت ================== */
.hck-page #order_review {
  grid-column: 2; position: sticky; top: 96px; float: none !important; width: auto !important; margin: 0; padding: 24px; border-radius: 26px; border: 1px solid rgba(243, 217, 139, .28);
  background: radial-gradient(420px 220px at 90% 0%, rgba(217, 161, 59, .16), transparent 70%), linear-gradient(165deg, #0b1a30 0%, #10243e 58%, #142c4c 100%);
  color: var(--hck-cream); box-shadow: 0 26px 64px rgba(7, 15, 29, .28);
}
.hck-page .hck-review-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 4px; padding-bottom: 14px; border-bottom: 1px solid rgba(243, 217, 139, .16); }
.hck-page .hck-review-title { display: flex; align-items: center; gap: 10px; }
.hck-page .hck-review-ico { display: grid; place-items: center; width: 34px; height: 34px; border-radius: 10px; border: 1px solid rgba(217, 161, 59, .35); background: rgba(217, 161, 59, .12); color: var(--hck-gold-300); }
.hck-page .hck-review-head h2 { margin: 0; padding: 0; font-family: inherit; font-size: 18px; font-weight: 900; line-height: 1.5; color: #fff; }
.hck-page .hck-count { padding: 4px 12px; border-radius: 9999px; border: 1px solid rgba(243, 217, 139, .3); font-size: 11px; font-weight: 800; color: var(--hck-gold-200); white-space: nowrap; }

/* جدول سفارش: بدون کادر و خط‌های سلولی */
.hck-page #order_review table.shop_table { display: block; width: 100%; margin: 0; padding: 0; border: 0 !important; border-radius: 0; background: transparent; border-collapse: collapse; }
.hck-page #order_review table.shop_table thead { display: none; }
.hck-page #order_review table.shop_table :is(tbody, tfoot) { display: block; }
.hck-page #order_review table.shop_table tr {
  display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; margin: 0; padding: 13px 0; border: 0; border-bottom: 1px solid rgba(243, 217, 139, .12); background: transparent;
}
.hck-page #order_review table.shop_table :is(th, td) {
  display: block; width: auto; margin: 0; padding: 0; border: 0 !important; background: transparent !important; color: inherit; font-size: 13px; font-weight: 700; line-height: 1.85; text-align: start;
}
.hck-page #order_review table.shop_table th { color: rgba(250, 247, 239, .78); }
.hck-page #order_review table.shop_table td { color: #fff; font-weight: 800; }
.hck-page #order_review table.shop_table td.product-name { flex: 1; min-width: 0; }
.hck-page #order_review table.shop_table td.product-total { flex: none; color: var(--hck-gold-300); white-space: nowrap; }
.hck-page #order_review .product-quantity { margin-inline-start: 4px; color: var(--hck-gold-300); font-weight: 900; }
.hck-page #order_review dl.variation { display: flex; flex-wrap: wrap; gap: 2px 8px; margin: 4px 0 0; font-size: 11.5px; font-weight: 600; color: rgba(250, 247, 239, .62); }
.hck-page #order_review dl.variation :is(dt, dd) { display: inline; margin: 0; padding: 0; }
.hck-page #order_review dl.variation dd p { display: inline; margin: 0; }
.hck-page #order_review tr.cart-discount td { color: #6ee7b7; }
.hck-page #order_review a.woocommerce-remove-coupon { margin-inline-start: 6px; font-size: 11px; color: var(--hck-gold-300); text-decoration: underline; }
.hck-page #order_review tr.order-total { align-items: center; margin-top: 6px; padding: 16px 0 4px; border-top: 1px solid rgba(243, 217, 139, .22); border-bottom: 0; }
.hck-page #order_review tr.order-total th { font-size: 14.5px; font-weight: 900; color: #fff; }
.hck-page #order_review tr.order-total td { text-align: left; }
.hck-page #order_review tr.order-total td strong { font-size: 19px; font-weight: 900; color: var(--hck-gold-300); }
.hck-page #order_review tr.order-total small { display: block; font-size: 10.5px; font-weight: 600; color: rgba(250, 247, 239, .55); }

/* روش‌های ارسال */
.hck-page #order_review :is(tr.shipping, tr.woocommerce-shipping-totals) { flex-direction: column; gap: 10px; }
.hck-page #order_review :is(tr.shipping, tr.woocommerce-shipping-totals) td { width: 100%; }
.hck-page #order_review ul#shipping_method { display: grid; gap: 8px; margin: 0; padding: 0; list-style: none; }
.hck-page #order_review ul#shipping_method li {
  display: flex; align-items: center; gap: 10px; margin: 0; padding: 11px 13px; border: 1px solid rgba(243, 217, 139, .2); border-radius: 14px; background: rgba(7, 15, 29, .36); transition: border-color .2s, background .2s;
}
.hck-page #order_review ul#shipping_method li:has(input:checked) { border-color: var(--hck-gold-400); background: rgba(217, 161, 59, .12); }
.hck-page #order_review ul#shipping_method li label { flex: 1; margin: 0; cursor: pointer; font-size: 12.5px; font-weight: 800; color: #fff; }
.hck-page #order_review p.woocommerce-shipping-destination { margin: 8px 0 0; font-size: 11px; font-weight: 600; color: rgba(250, 247, 239, .6); }
.hck-page .hck-empty-shipping { padding: 12px 14px; border: 1px dashed rgba(243, 217, 139, .4); border-radius: 12px; background: rgba(217, 161, 59, .08); font-size: 12px; font-weight: 600; line-height: 1.9; color: rgba(250, 247, 239, .85); }
.hck-page .hck-empty-shipping b { display: block; color: #fff; }
.hck-page .hck-empty-shipping a { color: var(--hck-gold-300); font-weight: 800; direction: ltr; unicode-bidi: embed; }

/* ================== پرداخت ================== */
.hck-page #order_review #payment { margin: 18px 0 0; padding: 0; border: 0; border-radius: 0; background: transparent; color: inherit; }
.hck-page #order_review #payment ul.payment_methods { display: grid; gap: 10px; margin: 0 0 16px; padding: 0; border: 0; list-style: none; text-align: right; }
.hck-page #order_review #payment ul.payment_methods > li.wc_payment_method {
  display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin: 0; padding: 13px 14px; border: 1px solid rgba(243, 217, 139, .2); border-radius: 16px; background: rgba(7, 15, 29, .36);
  transition: border-color .2s, background .2s;
}
.hck-page #order_review #payment ul.payment_methods > li.wc_payment_method:has(> input:checked) { border-color: var(--hck-gold-400); background: rgba(217, 161, 59, .12); }
.hck-page #order_review #payment ul.payment_methods > li.wc_payment_method > label { display: flex; flex: 1; flex-wrap: wrap; align-items: center; gap: 8px; margin: 0; cursor: pointer; font-size: 13px; font-weight: 800; color: #fff; }
.hck-page #order_review #payment ul.payment_methods li img { max-height: 24px; width: auto; margin: 0; }
.hck-page #order_review #payment div.payment_box {
  flex: 0 0 100%; margin: 2px 0 0; padding: 12px 14px; border-radius: 12px; background: rgba(255, 255, 255, .06); color: rgba(250, 247, 239, .78); font-size: 12px; font-weight: 600; line-height: 1.95;
}
.hck-page #order_review #payment div.payment_box::before { display: none !important; }
.hck-page #order_review #payment div.payment_box p { margin: 0; }
.hck-page #order_review #payment div.payment_box:empty { display: none; }
/* حالت بدون درگاه: پیام مرتب طلایی به‌جای باکس سفید با کادر آبی */
.hck-page #order_review #payment ul.payment_methods > li.woocommerce-info {
  display: grid; gap: 4px; padding: 16px !important; border: 1px dashed rgba(243, 217, 139, .45) !important; border-radius: 16px; background: rgba(217, 161, 59, .09) !important;
  color: rgba(250, 247, 239, .86) !important; font-size: 12.5px; font-weight: 600; line-height: 2; box-shadow: none;
}
.hck-page #order_review #payment ul.payment_methods > li.woocommerce-info strong { font-size: 13.5px; font-weight: 900; color: #fff; }
.hck-page #order_review #payment a.hck-pay-call {
  display: inline-flex; align-items: center; justify-self: start; margin-top: 8px; padding: 8px 16px; border-radius: 9999px; background: linear-gradient(180deg, #ecc470, #c8892a);
  color: var(--hck-navy-900) !important; font-size: 12px; font-weight: 900; text-decoration: none !important; direction: ltr;
}
.hck-page #order_review #payment:has(ul.payment_methods > li.woocommerce-info) .woocommerce-terms-and-conditions-wrapper,
.hck-page #order_review #payment:has(ul.payment_methods > li.woocommerce-info) .place-order { display: none; }

/* قوانین و حریم خصوصی */
.hck-page #order_review #payment div.form-row.place-order { display: block; margin: 0 !important; padding: 0 !important; }
.hck-page #order_review .woocommerce-terms-and-conditions-wrapper { margin: 0 0 14px; font-size: 12px; line-height: 1.9; color: rgba(248, 234, 208, .82); }
.hck-page #order_review .woocommerce-privacy-policy-text p { margin: 0 0 12px; font-size: 11.5px; font-weight: 600; color: rgba(250, 247, 239, .64); }
.hck-page #order_review .woocommerce-terms-and-conditions-wrapper a { color: var(--hck-gold-300); font-weight: 800; text-decoration: underline; }
.hck-page #order_review .woocommerce-terms-and-conditions-wrapper .form-row { margin: 0 !important; }
.hck-page .woocommerce #order_review label.woocommerce-form__label-for-checkbox,
.hck-page .woocommerce #order_review label.checkbox { display: flex; align-items: flex-start; gap: 10px; margin: 0; cursor: pointer; font-size: 12.5px; font-weight: 700; line-height: 1.9; color: #fff; }
.hck-page .woocommerce #order_review label.checkbox input[type="checkbox"] { margin-top: 3px; border-color: rgba(243, 217, 139, .55); background: rgba(255, 255, 255, .06); }
.hck-page .woocommerce #order_review label.checkbox input[type="checkbox"]:checked { border-color: var(--hck-gold-600); background: linear-gradient(180deg, #ecc470, #c8892a); }
.hck-page .woocommerce #order_review label.checkbox .required { margin-inline-start: -6px; color: var(--hck-gold-300); }
.hck-page .woocommerce #order_review input[type="radio"] { border-color: rgba(243, 217, 139, .55); background: transparent; }
.hck-page .woocommerce #order_review input[type="radio"]:checked { border-color: var(--hck-gold-400); background: radial-gradient(circle, #e7b95c 0 40%, transparent 46%); }

/* دکمه نهایی */
.hck-page #order_review #place_order {
  display: flex; align-items: center; justify-content: center; gap: 9px; float: none; width: 100%; margin: 0; padding: 15px 24px; border: 0; border-radius: 9999px; cursor: pointer;
  background: linear-gradient(180deg, #ecc470 0%, #d9a13b 55%, #c8892a 100%); color: var(--hck-navy-900) !important; font-family: inherit; font-size: 14.5px; font-weight: 900; line-height: 1.6; letter-spacing: 0; text-transform: none;
  box-shadow: 0 12px 26px rgba(217, 161, 59, .34), inset 0 1px 0 rgba(255, 255, 255, .75); transition: transform .22s, filter .22s;
}
.hck-page #order_review #place_order::before {
  content: ""; width: 16px; height: 16px; background: currentColor;
  -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='5' y='11' width='14' height='10' rx='2'/%3E%3Cpath d='M8 11V7a4 4 0 0 1 8 0v4'/%3E%3C/svg%3E") center / contain no-repeat;
  mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='5' y='11' width='14' height='10' rx='2'/%3E%3Cpath d='M8 11V7a4 4 0 0 1 8 0v4'/%3E%3C/svg%3E") center / contain no-repeat;
}
.hck-page #order_review #place_order:hover { transform: translateY(-2px); filter: brightness(1.04); }
.hck-page #order_review #place_order:focus-visible { outline: 3px solid var(--hck-gold-300); outline-offset: 3px; }
.hck-page #order_review #place_order:disabled { opacity: .6; cursor: wait; transform: none; }
.hck-page .hck-secure-note { display: flex; align-items: center; justify-content: center; gap: 6px; margin: 12px 0 0; font-size: 11px; font-weight: 600; text-align: center; color: rgba(250, 247, 239, .6); }
.hck-page .blockUI.blockOverlay { border-radius: 26px; }

/* ================== نوار اعتماد و کمک زیر فرم ================== */
.higer-checkout .hck-trust { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 12px; margin-top: 26px; }
.higer-checkout .hck-trust-item { display: flex; align-items: center; gap: 12px; padding: 16px; border: 1px solid var(--hck-line); border-radius: 18px; background: #fff; }
.higer-checkout .hck-trust-ico { display: grid; place-items: center; flex: none; width: 42px; height: 42px; border-radius: 13px; background: rgba(217, 161, 59, .14); color: var(--hck-gold-600); }
.higer-checkout .hck-trust-item b { display: block; font-size: 13px; font-weight: 900; }
.higer-checkout .hck-trust-item span { display: block; font-size: 12px; line-height: 1.7; color: var(--hck-navy-600); }
.higer-checkout .hck-help { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-top: 14px; padding: 16px 20px; border-radius: 18px; background: var(--hck-navy-900); color: var(--hck-cream); font-size: 13px; }
.higer-checkout .hck-help a { display: inline-flex; align-items: center; gap: 8px; padding: 9px 18px; border-radius: 9999px; background: linear-gradient(180deg, #ecc470, #c8892a); color: var(--hck-navy-900); font-weight: 900; text-decoration: none; direction: ltr; }

/* ================== سبد خالی ================== */
.higer-checkout .hck-empty { max-width: 52rem; margin-inline: auto; padding: 46px 24px; text-align: center; border: 1px solid var(--hck-line); border-radius: 28px; background: #fff; box-shadow: 0 24px 60px rgba(16, 36, 62, .07); }
.higer-checkout .hck-empty-ring { display: grid; place-items: center; width: 74px; height: 74px; margin: 0 auto 18px; border-radius: 50%; background: var(--hck-navy-900); color: var(--hck-gold-400); box-shadow: 0 14px 32px rgba(16, 36, 62, .2); }
.higer-checkout .hck-empty h2 { margin: 0; font-family: inherit; font-size: 24px; font-weight: 900; }
.higer-checkout .hck-empty p { max-width: 34rem; margin: 10px auto 0; font-size: 13.5px; line-height: 2; color: var(--hck-navy-700); }
.higer-checkout a.hck-btn { display: inline-flex; margin-top: 22px; padding: 13px 28px; border-radius: 9999px; background: linear-gradient(180deg, #ecc470, #c8892a); color: var(--hck-navy-900); font-weight: 900; text-decoration: none; box-shadow: 0 12px 26px rgba(217, 161, 59, .34); }

/* ================== صفحه «سفارش دریافت شد» ================== */
.higer-checkout .woocommerce-order { padding: 28px; border: 1px solid var(--hck-line); border-radius: 26px; background: #fff; box-shadow: 0 20px 50px rgba(16, 36, 62, .06); }
.higer-checkout .woocommerce-order .woocommerce-notice--success { margin: 0 0 18px; padding: 16px 18px; border: 1px solid #a7f3d0; border-radius: 16px; background: #ecfdf5; color: #065f46; font-size: 14px; font-weight: 800; }
.higer-checkout .woocommerce-order ul.order_details { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; margin: 0 0 24px; padding: 0; list-style: none; }
.higer-checkout .woocommerce-order ul.order_details li { float: none; margin: 0; padding: 12px 14px; border: 1px solid var(--hck-line); border-radius: 14px; background: var(--hck-cream); font-size: 11.5px; color: var(--hck-navy-600); }
.higer-checkout .woocommerce-order ul.order_details li strong { display: block; margin-top: 4px; font-size: 14px; color: var(--hck-navy-900); }
.higer-checkout .woocommerce-order h2 { font-family: inherit; font-size: 18px; font-weight: 900; }
.higer-checkout .woocommerce-order table.shop_table { width: 100%; border: 1px solid var(--hck-line); border-radius: 16px; border-collapse: separate; border-spacing: 0; overflow: hidden; }
.higer-checkout .woocommerce-order table.shop_table :is(th, td) { padding: 12px 14px; border: 0; border-bottom: 1px solid var(--hck-line); text-align: right; font-size: 13px; }
.higer-checkout .woocommerce-order table.shop_table tfoot tr:last-child :is(th, td) { border-bottom: 0; }
.higer-checkout .woocommerce-order address { padding: 14px 16px; border: 1px solid var(--hck-line); border-radius: 14px; background: var(--hck-cream); font-style: normal; line-height: 2; }

/* ================== چک‌اوت بلوکی ووکامرس ================== */
body.hck-page .wp-block-woocommerce-checkout .wc-block-components-text-input input,
body.hck-page .wp-block-woocommerce-checkout .wc-block-components-select__container,
body.hck-page .wp-block-woocommerce-checkout .wc-block-components-textarea { border-radius: 12px !important; border-color: #ddd3bd !important; background: #fdfcf8 !important; }
body.hck-page .wp-block-woocommerce-checkout .wc-block-components-text-input input:focus,
body.hck-page .wp-block-woocommerce-checkout .wc-block-components-select__container:focus-within { border-color: #d9a13b !important; box-shadow: 0 0 0 3px rgba(217, 161, 59, .18) !important; }
body.hck-page .wp-block-woocommerce-checkout .wc-block-components-notice-banner { border-radius: 14px !important; font-size: 13px; line-height: 1.9; }
body.hck-page .wp-block-woocommerce-checkout .wc-block-components-button:not(.is-link) { border-radius: 9999px !important; background: linear-gradient(180deg, #ecc470, #c8892a) !important; color: #10243e !important; font-weight: 900 !important; }

/* ================== واکنش‌گرا ================== */
@media (max-width: 1023px) {
  .hck-page form.woocommerce-checkout { grid-template-columns: 1fr; }
  .hck-page #customer_details, .hck-page #order_review { grid-column: 1; }
  .hck-page #order_review { position: static; }
}
@media (max-width: 640px) {
  .hck-page .woocommerce-billing-fields__field-wrapper,
  .hck-page .woocommerce-shipping-fields__field-wrapper,
  .hck-page .woocommerce-additional-fields__field-wrapper { grid-template-columns: 1fr; }
  .hck-page .woocommerce .form-row { grid-column: 1 / -1 !important; }
  .hck-page #customer_details, .hck-page #order_review { padding: 20px; border-radius: 22px; }
  .higer-checkout .woocommerce-order { padding: 20px; }
}
@media (prefers-reduced-motion: reduce) {
  .hck-page *, .higer-checkout * { transition-duration: .01ms !important; }
}
CSS;

		$js = <<<'JS'
(function () {
  'use strict';
  if (window.__higerCheckout) { return; }
  window.__higerCheckout = true;

  var ORDER = ['state', 'city', 'address_1', 'postcode', 'address_2'];
  var MATCH = ORDER.map(function (key) { return { key: key, re: new RegExp('(^|[-_])' + key + '$') }; });

  /* ارقام فارسی و عربی ← انگلیسی */
  function toEn(value) {
    return String(value)
      .replace(/[\u06F0-\u06F9]/g, function (c) { return String(c.charCodeAt(0) - 1776); })
      .replace(/[\u0660-\u0669]/g, function (c) { return String(c.charCodeAt(0) - 1632); });
  }

  /* هر فیلد تماس هنگام تایپ پاک‌سازی می‌شود */
  document.addEventListener('input', function (event) {
    var el = event.target;
    if (!el || !el.classList || !el.classList.contains('hck-ltr') || el.type === 'email') { return; }
    var kind = el.getAttribute('data-hck');
    if (!kind) { return; }
    var v = toEn(el.value);
    v = (kind === 'mobile') ? v.replace(/[^\d+]/g, '') : v.replace(/[^\d]/g, '');
    if (v !== el.value) { el.value = v; }
  }, true);

  /* حساب‌هایی که شماره را بدون صفر ذخیره کرده‌اند (مثل Account.php) */
  function fixMobile() {
    var el = document.querySelector('input[data-hck="mobile"]');
    if (el && /^9\d{9}$/.test(el.value)) { el.value = '0' + el.value; }
  }

  function fieldKey(el) {
    var id = (el.id || '').trim();
    var name = (el.name || '').trim();
    for (var i = 0; i < MATCH.length; i++) {
      if (MATCH[i].re.test(id) || MATCH[i].re.test(name)) { return MATCH[i].key; }
    }
    return '';
  }

  function directChild(el, group) {
    var node = el;
    while (node && node.parentNode !== group) { node = node.parentNode; }
    return node;
  }

  /* استان ← شهر ← آدرس ← کد پستی ← پلاک؛ حتی اگر قالب یا افزونه ترتیب را بر هم زده باشد */
  function reorderGroup(group) {
    if (!group) { return; }
    var found = {};
    var current = [];
    group.querySelectorAll('input, select, textarea').forEach(function (el) {
      var key = fieldKey(el);
      if (!key) { return; }
      if (current.indexOf(key) === -1) { current.push(key); }
      if (found[key]) { return; }
      var wrapper = directChild(el, group);
      if (wrapper && wrapper !== group) { found[key] = wrapper; }
    });

    var present = ORDER.filter(function (key) { return !!found[key]; });
    if (present.length < 2) { return; }

    var currentOrder = current.filter(function (key) { return present.indexOf(key) !== -1; });
    if (currentOrder.join(',') === present.join(',')) { return; }

    var earliest = present.map(function (key) { return found[key]; }).reduce(function (a, b) {
      return (a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_PRECEDING) ? b : a;
    });
    var parent = earliest.parentNode;
    if (!parent) { return; }

    var marker = document.createComment('hck-order');
    parent.insertBefore(marker, earliest);
    present.forEach(function (key) { parent.insertBefore(found[key], marker); });
    parent.removeChild(marker);
  }

  function run() {
    document.querySelectorAll(
      '#customer_details .woocommerce-billing-fields__field-wrapper, ' +
      '#customer_details .woocommerce-shipping-fields__field-wrapper, ' +
      '.woocommerce-address-fields__field-wrapper, ' +
      '.wc-block-components-address-form'
    ).forEach(reorderGroup);
    fixMobile();
  }

  /* حالت تمام‌عرض سربرگ (همان فرمول Footer.php برای RTL) */
  function fitFullWidth() {
    document.querySelectorAll('.higer-checkout[data-hck-fw="yes"]').forEach(function (root) {
      root.style.position = 'relative';
      root.style.maxWidth = 'none';
      root.style.left = '0px';
      root.style.width = document.documentElement.clientWidth + 'px';
      root.style.left = -root.getBoundingClientRect().left + 'px';
    });
  }

  function boot() {
    if (document.querySelector('.higer-checkout') && document.body) {
      document.body.classList.add('hck-page');
    }
    fitFullWidth();
    run();
    setTimeout(run, 150);
    setTimeout(run, 700);
    setTimeout(fitFullWidth, 500);
    if (window.jQuery) {
      window.jQuery(document.body).on('updated_checkout country_to_state_changed wc_fragments_refreshed', function () {
        setTimeout(run, 60);
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
  window.addEventListener('load', function () { run(); fitFullWidth(); });
  window.addEventListener('resize', fitFullWidth);

  /* چک‌اوت بلوکی ممکن است بعد از تغییر کشور فرم را دوباره رندر کند */
  setTimeout(function () {
    var target = document.querySelector('.wc-block-components-address-form');
    if (!target || !window.MutationObserver) { return; }
    var timer = null;
    var paused = false;
    var observer = new MutationObserver(function () {
      if (paused) { return; }
      clearTimeout(timer);
      timer = setTimeout(function () {
        paused = true;
        run();
        setTimeout(function () { paused = false; }, 80);
      }, 150);
    });
    observer.observe(target.closest('form') || target, { childList: true, subtree: true });
  }, 900);
})();
JS;

		return '<style id="higer-checkout-css">' . $css . '</style><script id="higer-checkout-js">' . $js . '</script>';
	}
}

/* ============================================================
   بخش ۷ — خروجی شورت‌کد
   ============================================================ */
if ( ! function_exists( 'higer_checkout_render' ) ) {
	function higer_checkout_render( $atts = array() ) {
		if ( ! function_exists( 'WC' ) || ! function_exists( 'do_shortcode' ) ) {
			return '';
		}
		$atts = shortcode_atts( array( 'fullwidth' => 'yes', 'hero' => 'yes' ), is_array( $atts ) ? $atts : array(), 'higer_checkout' );
		$cfg  = higer_checkout_config();

		$fullwidth   = 'no' !== strtolower( (string) $atts['fullwidth'] );
		$show_hero   = ! empty( $cfg['show_hero'] ) && 'no' !== strtolower( (string) $atts['hero'] );
		$is_received = function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' );
		$is_pay      = function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-pay' );
		$is_endpoint = $is_received || $is_pay;
		/* سبد خالی فقط در خود فرم تسویه حساب مهم است؛ صفحه «سفارش دریافت شد» همیشه سبد خالی دارد */
		$is_empty    = ! $is_endpoint && WC() && WC()->cart && WC()->cart->is_empty();

		$step  = $is_received ? 3 : 2;
		$names = array( 1 => 'سبد خرید', 2 => 'تسویه حساب', 3 => 'پرداخت و تأیید' );
		$title = $is_received ? $cfg['title_received'] : $cfg['title'];
		$sub   = $is_received ? $cfg['subtitle_received'] : $cfg['subtitle'];

		ob_start();
		echo higer_checkout_assets(); // phpcs:ignore
		?>
		<div class="higer-checkout" data-hck-fw="<?php echo $fullwidth ? 'yes' : 'no'; ?>">

			<?php if ( $show_hero ) : ?>
				<section class="hck-hero">
					<div class="hck-wrap">
						<nav class="hck-crumbs" aria-label="مسیر صفحه">
							<ol>
								<li><a href="<?php echo esc_url( $cfg['home_url'] ); ?>">خانه</a></li>
								<li><a href="<?php echo esc_url( $cfg['cart_url'] ); ?>">سبد خرید</a></li>
								<li aria-current="page"><?php echo esc_html( $title ); ?></li>
							</ol>
						</nav>
						<div class="hck-hero-row">
							<div>
								<span class="hck-kicker"><?php echo higer_checkout_icon( 'lock', 12 ); // phpcs:ignore ?> پرداخت امن · گارانتی معتبر فاکتوری</span>
								<h1 class="hck-hero-title"><?php echo esc_html( $title ); ?></h1>
								<p class="hck-hero-sub"><?php echo esc_html( $sub ); ?></p>
							</div>
							<ol class="hck-steps" aria-label="مراحل خرید">
								<?php foreach ( $names as $n => $name ) :
									$state = ( $n < $step ) ? 'is-done' : ( ( $n === $step ) ? 'is-current' : 'is-next' );
									?>
									<?php if ( $n > 1 ) : ?><li class="hck-step-sep" aria-hidden="true"></li><?php endif; ?>
									<li class="hck-step <?php echo esc_attr( $state ); ?>"<?php echo ( 'is-current' === $state ) ? ' aria-current="step"' : ''; ?>>
										<span class="hck-step-num"><?php echo ( 'is-done' === $state ) ? higer_checkout_icon( 'check', 12 ) : esc_html( higer_checkout_fa_digits( $n ) ); // phpcs:ignore ?></span>
										<?php if ( 1 === $n ) : ?>
											<a href="<?php echo esc_url( $cfg['cart_url'] ); ?>"><?php echo esc_html( $name ); ?></a>
										<?php else : ?>
											<?php echo esc_html( $name ); ?>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ol>
						</div>
					</div>
				</section>
			<?php endif; ?>

			<div class="hck-wrap hck-body">
				<?php if ( $is_empty ) : ?>
					<div class="hck-empty">
						<span class="hck-empty-ring"><?php echo higer_checkout_icon( 'bag', 30 ); // phpcs:ignore ?></span>
						<h2>سبد خرید شما خالی است</h2>
						<p>برای ادامه خرید، مدل‌های تشک هیگر را مشاهده کنید یا با تشک‌سنج هوشمند، مدل مناسب خواب خود را پیدا کنید.</p>
						<a class="hck-btn" href="<?php echo esc_url( $cfg['shop_url'] ); ?>">مشاهده محصولات</a>
					</div>
				<?php else : ?>
					<?php echo do_shortcode( '[woocommerce_checkout]' ); // phpcs:ignore ?>

					<?php if ( ! $is_endpoint ) : ?>
						<div class="hck-trust">
							<?php foreach ( $cfg['trust'] as $item ) : ?>
								<div class="hck-trust-item">
									<span class="hck-trust-ico"><?php echo higer_checkout_icon( $item['icon'], 20 ); // phpcs:ignore ?></span>
									<div>
										<b><?php echo esc_html( $item['title'] ); ?></b>
										<span><?php echo esc_html( $item['sub'] ); ?></span>
									</div>
								</div>
							<?php endforeach; ?>
						</div>

						<div class="hck-help">
							<span><?php echo esc_html( $cfg['help_text'] ); ?></span>
							<a href="<?php echo esc_url( $cfg['phone_url'] ); ?>">
								<?php echo higer_checkout_icon( 'phone', 16 ); // phpcs:ignore ?>
								<?php echo esc_html( $cfg['phone_label'] ); ?>
							</a>
						</div>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}

/* ============================================================
   بخش ۸ — ثبت شورت‌کد، کلاس بدنه و چاپ استایل
   ============================================================ */
if ( function_exists( 'add_shortcode' ) && ! shortcode_exists( 'higer_checkout' ) ) {
	add_shortcode( 'higer_checkout', 'higer_checkout_render' );
}

if ( ! function_exists( 'higer_checkout_body_class' ) ) {
	function higer_checkout_body_class( $classes ) {
		if ( higer_checkout_is_form_page() ) {
			$classes[] = 'hck-page';
			$cfg       = higer_checkout_config();
			if ( empty( $cfg['fields']['landline'] ) ) {
				$classes[] = 'hck-no-landline';
			}
		}
		return $classes;
	}
}
if ( ! function_exists( 'higer_checkout_print_assets' ) ) {
	/** استایل و اسکریپت روی برگه تسویه حساب چاپ می‌شوند، حتی بدون شورت‌کد. */
	function higer_checkout_print_assets() {
		if ( higer_checkout_is_form_page() ) {
			echo higer_checkout_assets(); // phpcs:ignore
		}
	}
}
if ( ! function_exists( 'higer_checkout_auto_replace' ) ) {
	/** حالت بدون المنتور: محتوای برگه تسویه حساب با این چیدمان جایگزین می‌شود. */
	function higer_checkout_auto_replace( $content ) {
		$cfg = higer_checkout_config();
		if (
			empty( $cfg['auto_replace'] ) ||
			! function_exists( 'is_checkout' ) || ! is_checkout() ||
			! in_the_loop() || ! is_main_query() ||
			( function_exists( 'has_shortcode' ) && has_shortcode( (string) $content, 'higer_checkout' ) )
		) {
			return $content;
		}
		return higer_checkout_render();
	}
}
if ( function_exists( 'add_filter' ) ) {
	add_filter( 'body_class', 'higer_checkout_body_class' );
	add_filter( 'the_content', 'higer_checkout_auto_replace', 20 );
}
if ( function_exists( 'add_action' ) ) {
	add_action( 'wp_head', 'higer_checkout_print_assets', 99 );
}
