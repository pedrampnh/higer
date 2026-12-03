/**
 * Higer Header | هدر اختصاصی تشک هیگر، نسخهٔ بدون بیلد (v2.6)
 * =====================================================================
 * اسنیپت PHP مستقل برای افزونه WPCode، طراحی‌شده با ظرافت معماری و هماهنگ با
 * صفحه اصلی (Home Page.php)، فروشگاه (Shop Page.php) و محصول تکی (Single Product Page.php).
 *
 * ─── ویژگی‌های کلیدی ───
 *  • واتساپ، تلگرام و اینستاگرام در پایین منوی کشویی موبایل (قابل ویرایش در بخش تنظیمات)
 *  • چیدمان موبایل استاندارد و متقارن: دکمه منو سمت راست، لوگو دقیقاً در مرکز، سبد خرید سمت چپ
 *  • لوگوی بزرگ‌تر و شارپ روی نمایشگرهای Retina (هم در دسکتاپ و هم در موبایل)
 *  • قفل کامل اسکرول صفحه زیرین هنگام پیمایش داخل منوی کشویی و سبد خرید (سازگار با iOS و اندروید)
 *  • ادغام رفتار اسنیپت قدیمی (.higer-header + .higer-glass): شفاف روی هیرو در صفحه اصلی
 *    دسکتاپ/تبلت، سرمه‌ای تیره #0d132e در سایر صفحات و موبایل، شیشه‌ای در اسکرول >30px
 *    (پس از فعال‌سازی این اسنیپت، اسنیپت قبلی هدر را حذف یا غیرفعال کنید.)
 *
 * ─── تغییرات نسخه ۲.۶ ───
 *  • حذف قاب دائمی «محصولات» از نوار دسکتاپ؛ قاب فقط در منوی کشویی موبایل
 *    (off-canvas) نمایش داده می‌شود. لینک فروشگاه و دکمهٔ زیرمنو همچنان جدا هستند.
 *
 * ─── تغییرات نسخه ۲.۵ ───
 *  • بازگشت قانون سراسری overflow-x: clip روی html و body. نسخهٔ ۲.۳ آن را حذف کرده بود و
 *    فیلدهای مخفی left:-9999px در صفحه‌های دیگر (مثل فرم تماس) صفحه را به پهلو اسکرول می‌دادند.
 *
 * ─── تغییرات نسخه ۲.۴ ───
 *  • قاب محصولات و تفکیک لینک فروشگاه از دکمهٔ مگامنو در دسکتاپ.
 *  • قاب ثابت دکمهٔ محصولات موبایل، یکسان‌سازی فوکوس و بستن با Escape.
 *  • فونت منوی اصلی در دسکتاپ ۱۵ تا ۱۷ پیکسل و توضیحات مگامنو ۱۳ پیکسل.
 *  • بازگشت پس‌زمینهٔ دکمهٔ طلایی مگامنو و محدودکردن ارتفاع مگامنو در نمایشگرهای کوتاه.
 *  • مقاوم‌سازی دکمه‌ها و لینک‌ها در برابر رنگ صورتی #c36 قالب Hello Elementor در hover و focus.
 *  • منوی دسکتاپ دیگر روی شمارهٔ تلفن یا لوگو نمی‌افتد؛ شماره از ۱۴۴۰ پیکسل به بالا نمایش داده می‌شود.
 *  • جای ثابت هدر در صفحات داخلی، بدون بازنویسی padding قالب روی body.
 *
 * ─── اصلاحات حفظ‌شده از نسخهٔ ۲.۳ ───
 *  ۱. شمارهٔ نمایشی هسته از خود شمارهٔ تماس ساخته می‌شود؛ نسخهٔ ۲.۲ یک رقم کم داشت (۰۹۱۱۱۸۶۴۸۵).
 *  ۲. حالت شفاف فقط روی صفحهٔ اصلی واقعی است، نه برگهٔ نوشته‌ها.
 *  ۳. پرش اولیهٔ رنگ و فاصلهٔ بالای صفحه حذف شد (بدون انتظار برای جاوااسکریپت).
 *  ۴. شیشهٔ حالت اسکرول از شفافیت ۵۵٪ به ۸۸٪ رسید تا متن روی صفحهٔ روشن خوانا بماند.
 *  ۵. (در نسخهٔ ۲.۵ برگشت) قانون سراسری overflow-x:clip.
 *  ۶. آیکون واتساپ قابل‌تشخیص شد.
 *  ۷. زیرمنوی موبایل بسته شروع می‌شود تا «تماس با ما» پشت دکمه‌ها پنهان نماند.
 *  ۸. پل نامرئی زیر مگامنو، تا با عبور موس بسته نشود.
 *  ۹. خود هدر هم مثل کشوها به body منتقل می‌شود تا transform المنتور position:fixed را نشکند.
 *  ۱۰. کشوها و جستجو زیر نوار مدیریت وردپرس نمی‌روند و حلقهٔ فوکوس دارند.
 *  ۱۱. مقصد لنگرها (مثل تشک‌سنج) زیر هدر ثابت پنهان نمی‌شود.
 *  ۱۲. preload فونت دیگر همان CSS را دوباره بارگذاری نمی‌کند.
 *
 * ─── نصب در WPCode (۲ دقیقه) ───
 *  ۱. Code Snippets > Add Snippet > Add Your Custom Code > PHP Snippet
 *  ۲. کل محتوای اسنیپت فعلی هدر را با این فایل جایگزین کنید. تگ آغاز PHP اضافه نکنید.
 *  ۳. Insert Method: Auto Insert | Location: Run Everywhere
 *  ۴. Priority را روی 1 بگذارید تا توابع higer_core_* پیش از بقیهٔ اسنیپت‌ها آماده باشند.
 *  ۵. Save و Activate. اسنیپت قبلی هدر را غیرفعال کنید تا دو هدر روی هم نیفتد.
 *  ۶. در Elementor Pro > Theme Builder > Header ویجت‌های قبلی را حذف کرده
 *     و یک ویجت Shortcode با مقدار [higer_header] قرار دهید.
 *     (اگر از المنتور استفاده نمی‌کنید، در بخش تنظیمات 'auto_inject' را true کنید.)
 */
defined( 'ABSPATH' ) || exit;
/* ============================================================
   بخش ۰ — هسته‌ی مشترک هیگر (نسخه ۲٫۰)
   ============================================================
   این بخش تنها منبع حقیقت برای موارد زیر است و بقیه‌ی اسنیپت‌های هیگر
   (Account، Cart، Contact Us، Shop و…) از همین‌جا استفاده می‌کنند:
     • اطلاعات تماس فروشگاه (شماره، لینک واتساپ و تلگرام)
     • تبدیل ارقام فارسی و عربی به لاتین
     • نرمال‌سازی شماره همراه ایران به قالب یکتای 09xxxxxxxxx
     • IP واقعی کاربر (پشت CDN هم درست کار می‌کند)
     • محدودکننده‌ی نرخ برای ورود، ثبت‌نام و فرم تماس
     • توکن امضاشده‌ی فرم (جایگزین timestamp خام که با حذف فیلد دور زده می‌شد)
     • بارگذاری فونت در <head> به‌جای تزریق با جاوااسکریپت از CDN
   ─── نکته‌ی نصب ───
   این اسنیپت (Header.php) روی همه‌ی صفحات فعال است. در WPCode برای همین
   اسنیپت Priority را روی 1 بگذارید تا توابع زیر پیش از بقیه‌ی اسنیپت‌ها
   در دسترس باشند. بقیه‌ی اسنیپت‌ها به همین توابع وابسته‌اند.
   ─── فونت محلی (پیشنهادی) ───
   ۱. فایل Vazirmatn را در مسیر زیر آپلود کنید:
        wp-content/uploads/higer-assets/fonts/vazirmatn.css
        wp-content/uploads/higer-assets/fonts/vazirmatn-variable.woff2
   ۲. داخل vazirmatn.css نام خانواده را «Vazirmatn» بگذارید:
        @font-face{font-family:"Vazirmatn";src:url("vazirmatn-variable.woff2") format("woff2");
        font-weight:100 900;font-style:normal;font-display:swap}
   تا وقتی فایل محلی نباشد، همان فایل CDN اما این‌بار در <head> و بدون
   جاوااسکریپت بارگذاری می‌شود (نه با eval و نه با تأخیر بعد از رندر).
   ============================================================ */
if ( ! function_exists( 'higer_core_store' ) ) {
	/**
	 * اطلاعات تماس فروشگاه. تنها جایی که شماره هرگز تکرار نمی‌شود.
	 * شمارهٔ نمایشی از خود شمارهٔ تماس ساخته می‌شود تا رقم کم یا زیاد نیاورد.
	 *
	 * @param string|null $key کلید دلخواه؛ null یعنی کل آرایه.
	 * @return mixed
	 */
	function higer_core_store( $key = null ) {
		static $store = null;
		if ( null === $store ) {
			$mobile = '989111186485';
			$local  = '0' . substr( $mobile, 2 );
			$store  = array(
				'mobile'   => $mobile,
				'tel'      => 'tel:+' . $mobile,
				'phone'    => strtr(
					$local,
					array(
						'0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
						'5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
					)
				),
				'whatsapp' => 'https://wa.me/' . $mobile,
				'telegram' => 'https://t.me/+' . $mobile,
			);
		}
		if ( null === $key ) {
			return $store;
		}
		return isset( $store[ $key ] ) ? $store[ $key ] : '';
	}
}
if ( ! function_exists( 'higer_core_digits_to_en' ) ) {
	/**
	 * ارقام فارسی و عربی را به لاتین تبدیل می‌کند.
	 *
	 * @param mixed $text متن ورودی.
	 * @return string
	 */
	function higer_core_digits_to_en( $text ) {
		static $map = null;
		if ( null === $map ) {
			$map = array(
				'۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
				'۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
				'٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
				'٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
			);
		}
		return is_scalar( $text ) ? strtr( (string) $text, $map ) : '';
	}
}
if ( ! function_exists( 'higer_core_digits_to_fa' ) ) {
	/**
	 * ارقام لاتین را به فارسی تبدیل می‌کند.
	 *
	 * @param mixed $text متن ورودی.
	 * @return string
	 */
	function higer_core_digits_to_fa( $text ) {
		static $map = array(
			'0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
			'5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
		);
		return is_scalar( $text ) ? strtr( (string) $text, $map ) : '';
	}
}
if ( ! function_exists( 'higer_core_normalize_mobile' ) ) {
	/**
	 * شماره همراه ایران را به قالب یکتای 09xxxxxxxxx تبدیل می‌کند.
	 * ورودی نامعتبر رشته‌ی خالی برمی‌گرداند (نسخه‌ی قبلی هر عددی را می‌پذیرفت).
	 *
	 * @param mixed $raw ورودی کاربر: ۰۹۱۲…، +۹۸۹۱۲…، 0098912… یا 912…
	 * @return string
	 */
	function higer_core_normalize_mobile( $raw ) {
		$digits = preg_replace( '/\D+/', '', higer_core_digits_to_en( $raw ) );
		if ( ! is_string( $digits ) || '' === $digits ) {
			return '';
		}
		if ( 0 === strpos( $digits, '0098' ) ) {
			$digits = substr( $digits, 4 );
		} elseif ( 12 === strlen( $digits ) && 0 === strpos( $digits, '98' ) ) {
			$digits = substr( $digits, 2 );
		} elseif ( 11 === strlen( $digits ) && '0' === $digits[0] ) {
			$digits = substr( $digits, 1 );
		}
		return preg_match( '/^9\d{9}$/', $digits ) ? '0' . $digits : '';
	}
}
if ( ! function_exists( 'higer_core_mobile_variants' ) ) {
	/**
	 * همه‌ی قالب‌هایی که یک شماره ممکن است قبلاً با آن ذخیره شده باشد
	 * (برای سازگاری با حساب‌های قدیمی که 9xxxxxxxxx ذخیره شده‌اند).
	 *
	 * @param mixed $mobile شماره همراه.
	 * @return string[]
	 */
	function higer_core_mobile_variants( $mobile ) {
		$mobile = higer_core_normalize_mobile( $mobile );
		if ( '' === $mobile ) {
			return array();
		}
		$bare = substr( $mobile, 1 );
		return array( $mobile, $bare, '98' . $bare, '+98' . $bare );
	}
}
if ( ! function_exists( 'higer_core_client_ip' ) ) {
	/**
	 * IP واقعی کاربر را برمی‌گرداند.
	 *
	 * اگر سایت پشت CDN است، REMOTE_ADDR نشانی خود CDN است و همه‌ی کاربران
	 * یکی دیده می‌شوند (محدودیت نرخ همه را قفل می‌کند). در آن حالت فقط
	 * سربرگ مورد اعتماد را معرفی کنید:
	 *
	 *   add_filter( 'higer_trusted_ip_header', function () { return 'HTTP_CF_CONNECTING_IP'; } ); // Cloudflare
	 *   add_filter( 'higer_trusted_ip_header', function () { return 'HTTP_AR_REAL_IP'; } );       // ArvanCloud
	 *
	 * @return string
	 */
	function higer_core_client_ip() {
		$remote = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$header = (string) apply_filters( 'higer_trusted_ip_header', '' );
		if ( '' !== $header && ! empty( $_SERVER[ $header ] ) ) {
			$forwarded = sanitize_text_field( wp_unslash( $_SERVER[ $header ] ) );
			$parts     = explode( ',', $forwarded );
			$candidate = trim( $parts[0] );
			if ( filter_var( $candidate, FILTER_VALIDATE_IP ) ) {
				return $candidate;
			}
		}
		return filter_var( $remote, FILTER_VALIDATE_IP ) ? $remote : '0.0.0.0';
	}
}
if ( ! function_exists( 'higer_core_rl_count' ) ) {
	/**
	 * تعداد ضربه‌های ثبت‌شده در پنجره‌ی فعلی یک سطل.
	 *
	 * @param string $bucket نام سطل (مثلاً login_ip|1.2.3.4).
	 * @return int
	 */
	function higer_core_rl_count( $bucket ) {
		$data = get_transient( 'higer_rl_' . md5( (string) $bucket ) );
		if ( ! is_array( $data ) || ! isset( $data['count'], $data['reset'] ) || (int) $data['reset'] <= time() ) {
			return 0;
		}
		return (int) $data['count'];
	}
}
if ( ! function_exists( 'higer_core_rl_hit' ) ) {
	/**
	 * یک ضربه در سطل ثبت می‌کند و شمار جدید را برمی‌گرداند (پنجره‌ی ثابت).
	 *
	 * @param string $bucket نام سطل.
	 * @param int    $window طول پنجره به ثانیه.
	 * @return int
	 */
	function higer_core_rl_hit( $bucket, $window ) {
		$key  = 'higer_rl_' . md5( (string) $bucket );
		$now  = time();
		$data = get_transient( $key );
		if ( ! is_array( $data ) || ! isset( $data['count'], $data['reset'] ) || (int) $data['reset'] <= $now ) {
			$data = array(
				'count' => 0,
				'reset' => $now + max( 1, (int) $window ),
			);
		}
		$data['count'] = (int) $data['count'] + 1;
		set_transient( $key, $data, max( 1, (int) $data['reset'] - $now ) );
		return $data['count'];
	}
}
if ( ! function_exists( 'higer_core_rl_clear' ) ) {
	/**
	 * سطل را خالی می‌کند (مثلاً بعد از ورود موفق).
	 *
	 * @param string $bucket نام سطل.
	 * @return void
	 */
	function higer_core_rl_clear( $bucket ) {
		delete_transient( 'higer_rl_' . md5( (string) $bucket ) );
	}
}
if ( ! function_exists( 'higer_core_form_token' ) ) {
	/**
	 * توکن «زمان صدور + امضای HMAC» می‌سازد. کاربر نمی‌تواند زمان را جعل یا حذف کند.
	 *
	 * @param string $action نام عملیات (مثلاً higer_contact).
	 * @return string
	 */
	function higer_core_form_token( $action ) {
		$issued = time();
		return $issued . '.' . hash_hmac( 'sha256', $action . '|' . $issued, wp_salt( 'nonce' ) );
	}
}
if ( ! function_exists( 'higer_core_verify_form_token' ) ) {
	/**
	 * توکن فرم را اعتبارسنجی می‌کند.
	 *
	 * @param mixed  $token   توکن دریافتی.
	 * @param string $action  نام عملیات.
	 * @param int    $min_age حداقل سن به ثانیه (تله‌ی زمانی ربات‌ها).
	 * @param int    $max_age حداکثر سن به ثانیه.
	 * @return bool
	 */
	function higer_core_verify_form_token( $token, $action, $min_age = 3, $max_age = 7200 ) {
		if ( ! is_string( $token ) ) {
			return false;
		}
		$parts = explode( '.', $token, 2 );
		if ( 2 !== count( $parts ) || ! ctype_digit( $parts[0] ) ) {
			return false;
		}
		$issued   = (int) $parts[0];
		$expected = hash_hmac( 'sha256', $action . '|' . $issued, wp_salt( 'nonce' ) );
		if ( ! hash_equals( $expected, $parts[1] ) ) {
			return false;
		}
		$age = time() - $issued;
		return $age >= (int) $min_age && $age <= (int) $max_age;
	}
}
if ( ! function_exists( 'higer_core_fonts' ) ) {
	/**
	 * فونت را در <head> بارگذاری می‌کند: اول فایل محلی، وگرنه فایل CDN
	 * (بدون تزریق با جاوااسکریپت و بدون تأخیر بعد از رندر).
	 *
	 * @return void
	 */
	function higer_core_fonts() {
		$uploads   = wp_get_upload_dir();
		$local_css = trailingslashit( $uploads['basedir'] ) . 'higer-assets/fonts/vazirmatn.css';
		$local_url = trailingslashit( $uploads['baseurl'] ) . 'higer-assets/fonts/vazirmatn.css';
		if ( is_readable( $local_css ) ) {
			wp_enqueue_style( 'higer-fonts', $local_url, array(), '2.0' );
			return;
		}
		wp_enqueue_style(
			'higer-fonts',
			'https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css',
			array(),
			'33.003'
		);
	}
	add_action( 'wp_enqueue_scripts', 'higer_core_fonts', 5 );
}
if ( ! function_exists( 'higer_core_preload_font' ) ) {
	/**
	 * فایل فونت محلی را preload می‌کند تا متن بدون پرش نمایش داده شود.
	 * نسخهٔ ۲.۳ فقط خود woff2 را preload می‌کند؛ تبدیل لینک به stylesheet
	 * باعث بارگذاری دوبارهٔ همان CSS (کنار wp_enqueue_style) می‌شد.
	 *
	 * @return void
	 */
	function higer_core_preload_font() {
		$uploads = wp_get_upload_dir();
		$woff    = trailingslashit( $uploads['basedir'] ) . 'higer-assets/fonts/vazirmatn-variable.woff2';
		$url     = trailingslashit( $uploads['baseurl'] ) . 'higer-assets/fonts/vazirmatn-variable.woff2';
		if ( ! is_readable( $woff ) ) {
			return;
		}
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( $url )
		);
	}
	add_action( 'wp_head', 'higer_core_preload_font', 1 );
}
/* ============================================================
   بخش ۱ — تنظیمات (فقط اینجا را ویرایش کنید)
   ============================================================ */
if ( ! function_exists( 'higer_header_config' ) ) :
function higer_header_config() {
	$home = function_exists( 'home_url' ) ? home_url( '/' ) : 'https://higermattress.ir/';
	$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : rtrim( $home, '/' ) . '/shop/';
	$acct = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : rtrim( $home, '/' ) . '/my-account/';
	$cart = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : rtrim( $home, '/' ) . '/my-cart/';
	return array(
		/* --- هویت برند و لوگو --- */
		'brand' => array(
			'name'                => 'تشک هیگر',
			'en_name'             => 'HIGER MATTRESS',
			'heritage'            => 'تأسیس ۱۳۸۷',   // نشان ظریف کنار لوگو در دسکتاپ عریض (خالی = پنهان)
			'home_url'            => $home,
			'use_wp_logo'         => true,            // خواندن خودکار لوگو از سفارشی‌سازی وردپرس (سایز شارپ medium_large)
			'logo_url'            => 'https://higermattress.ir/wp-content/uploads/2026/08/logo-600x343.webp',
			'show_text_with_logo' => false,           // false = فقط لوگو؛ اگر لوگو لود نشود نشان اختصاصی نمایش می‌یابد
		),
		/* --- تماس سریع: از هسته، تا با فوتر و بقیهٔ اسنیپت‌ها یکی بماند --- */
		'store' => array(
			'phone' => higer_core_store( 'phone' ),
			'tel'   => higer_core_store( 'tel' ),
			'label' => 'مشاوره خرید',
		),
		/* --- رفتار فنی هدر --- */
		'behavior' => array(
			'auto_inject'        => false, // true = تزریق خودکار بدون نیاز به المنتور (wp_body_open)
			'scroll_threshold'   => 30,    // آستانه اسکرول برای حالت شیشه‌ای (پیکسل)
			'overlay_breakpoint' => 768,   // حداقل عرض برای حالت شفاف روی هیرو در صفحه اصلی (پیکسل)
			'show_search'        => true,  // جستجوی زنده محصولات
			'show_account'       => true,  // آیکون حساب کاربری
			'show_cart'          => true,  // سبد خرید و پنل کشویی AJAX
			'show_phone'         => true,  // شماره تماس مشاوره در دسکتاپ
			'open_cart_on_add'   => true,  // باز شدن خودکار سبد خرید هنگام افزودن محصول با AJAX
		),
		/* --- لینک‌های کلیدی --- */
		'urls' => array(
			'shop'    => $shop,
			'account' => $acct,
			'cart'    => $cart,
			'finder'  => rtrim( $home, '/' ) . '/#hg-finder',
		),
		/* --- آیتم‌های منوی اصلی --- */
		'nav' => array(
			array( 'label' => 'خانه',            'url' => $home,                                'key' => 'home' ),
			array( 'label' => 'محصولات',         'url' => $shop,                                'key' => 'shop',   'mega' => true ),
			array( 'label' => 'تشک‌سنج هوشمند',  'url' => rtrim( $home, '/' ) . '/#hg-finder',  'key' => 'finder', 'gem'  => true ),
			array( 'label' => 'درباره هیگر',     'url' => rtrim( $home, '/' ) . '/about/',      'key' => 'about' ),
			array( 'label' => 'تماس با ما',      'url' => rtrim( $home, '/' ) . '/contact-us/', 'key' => 'contact' ),
		),
		/* --- مگامنو: ۴ فناوری هسته تشک --- */
		'mega_cores' => array(
			array(
				'key'    => 'bonnell',
				'num'    => '۰۱',
				'title'  => 'فنر متصل',
				'en'     => 'BONNELL SPRING',
				'models' => 'کانگورو • اکونومیک • روکسانا • همر • تراست',
				'url'    => rtrim( $home, '/' ) . '/product-category/mattress/spring/bonnell-spring/',
			),
			array(
				'key'    => 'pocket',
				'num'    => '۰۲',
				'title'  => 'فنر منفصل پاکتی',
				'en'     => 'POCKET SPRING',
				'models' => 'الدورادو سوپرلوکس • تفکیک کامل لرزش',
				'url'    => rtrim( $home, '/' ) . '/product-category/mattress/spring/pocket-spring/',
			),
			array(
				'key'    => 'rebond',
				'num'    => '۰۳',
				'title'  => 'ریباند طبی',
				'en'     => 'REBOUNDED FOAM',
				'models' => 'راینو • رومانس • بدون فنر با استحکام بالا',
				'url'    => rtrim( $home, '/' ) . '/product-category/mattress/no-spring/rebound/',
			),
			array(
				'key'    => 'foam',
				'num'    => '۰۴',
				'title'  => 'فوم سنگین',
				'en'     => 'HIGH-DENSITY FOAM',
				'models' => 'نایت • کوئین • اومئا • آوینا • هلسا',
				'url'    => rtrim( $home, '/' ) . '/product-category/mattress/no-spring/high-density-foam/',
			),
		),
		/* --- مگامنو: کالای خواب مکمل --- */
		'mega_side' => array(
			array(
				'title' => 'تاپر تشک هیگر',
				'sub'   => 'لایه مکمل رویی برای تنظیم نرمی سطح خواب',
				'url'   => rtrim( $home, '/' ) . '/?s=' . rawurlencode( 'تاپر' ) . '&post_type=product',
			),
			array(
				'title' => 'محافظ تشک ضدحساسیت',
				'sub'   => 'پوشش محافظ سطح تشک در ۸ سایز استاندارد',
				'url'   => rtrim( $home, '/' ) . '/?s=' . rawurlencode( 'محافظ تشک' ) . '&post_type=product',
			),
		),
		/* --- پیام‌رسان‌ها و شبکه‌های اجتماعی (پایین منوی کشویی موبایل) ---
		   واتساپ: wa.me/شماره با کد کشور (بدون صفر و +) | تلگرام: t.me/+شماره یا t.me/نام‌کاربری
		   برای پنهان‌کردن هر مورد، مقدار url آن را خالی بگذارید. */
		'socials' => array(
			array( 'key' => 'whatsapp',  'label' => 'واتساپ',     'url' => higer_core_store( 'whatsapp' ) . '?text=' . rawurlencode( 'سلام، از سایت تشک هیگر پیام می‌دهم.' ) ),
			array( 'key' => 'telegram',  'label' => 'تلگرام',     'url' => higer_core_store( 'telegram' ) ),
			array( 'key' => 'instagram', 'label' => 'اینستاگرام', 'url' => 'https://www.instagram.com/higer.mattress/' ),
		),
	);
}
endif;
/* ============================================================
   بخش ۲ — آیکون‌ها، دیاگرام‌های فنی و اتصال به ووکامرس
   ============================================================ */
if ( ! function_exists( 'higer_header_fa' ) ) {
	function higer_header_fa( $text ) {
		return strtr( (string) $text, array(
			'0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
			'5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
		) );
	}
}
if ( ! function_exists( 'higer_header_icon' ) ) {
	function higer_header_icon( $name, $size = 18 ) {
		$icons = array(
			'search'  => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/>',
			'user'    => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
			'bag'     => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
			'phone'   => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>',
			'chevron' => '<path d="m6 9 6 6 6-6"/>',
			'arrow-l' => '<path d="M19 12H5"/><path d="m11 18-6-6 6-6"/>',
			'menu'    => '<path d="M4 7h16"/><path d="M8 12h12"/><path d="M4 17h16"/>',
			'close'   => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
			'gem'     => '<path d="M12 3l2.4 5.6L20 11l-5.6 2.4L12 19l-2.4-5.6L4 11l5.6-2.4L12 3z"/>',
			'moon'    => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
			/* نسخه ۲.۳: حباب گفتگو + گوشی؛ مسیر قبلی فقط یک دایرهٔ خالی می‌کشید. */
			'whatsapp'  => '<path d="M12 3.5a8.2 8.2 0 0 0-7.1 12.3L3.4 20.6l4.9-1.3A8.2 8.2 0 1 0 12 3.5z"/><path d="M8.7 9.4c.15.55.55 1.7 1.45 2.6s2.05 1.3 2.6 1.45"/><path d="M8.4 9.7c0-.3.25-.55.55-.55h.55c.3 0 .55.25.55.55 0 .35.08.7.2.95.08.2 0 .42-.16.55l-.32.32c.28.55.78 1.05 1.33 1.33l.32-.32c.13-.16.35-.24.55-.16.25.12.6.2.95.2.3 0 .55.25.55.55v.55c0 .3-.25.55-.55.55A5.1 5.1 0 0 1 8.4 9.7z"/>',
			'telegram'  => '<path d="M15 10l-4 4l6 6l4 -16l-18 7l4 2l2 6l3 -4"/>',
			'instagram' => '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>',
			'trash'   => '<path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>',
		);
		$path = isset( $icons[ $name ] ) ? $icons[ $name ] : '';
		return '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
	}
}
/* دیاگرام مقطع معماری ۴ هسته تشک در مگامنو */
if ( ! function_exists( 'higer_header_core_svg' ) ) {
	function higer_header_core_svg( $key ) {
		if ( 'bonnell' === $key ) {
			return '<svg viewBox="0 0 88 36" class="hh-core-svg" aria-hidden="true"><line x1="4" y1="5" x2="84" y2="5" stroke="#f3d98b" stroke-width="1.6" stroke-linecap="round" opacity=".8"/><line x1="4" y1="31" x2="84" y2="31" stroke="#f3d98b" stroke-width="1.6" stroke-linecap="round" opacity=".8"/><path d="M10 9l5 9-5 9M22 9l-5 9 5 9M34 9l5 9-5 9M46 9l-5 9 5 9M58 9l5 9-5 9M70 9l-5 9 5 9" stroke="#e7b95c" stroke-width="1.4" fill="none" stroke-linecap="round"/></svg>';
		}
		if ( 'pocket' === $key ) {
			return '<svg viewBox="0 0 88 36" class="hh-core-svg" aria-hidden="true"><rect x="6" y="6" width="16" height="24" rx="4" fill="rgba(243,217,139,.1)" stroke="#e7b95c" stroke-width="1.3"/><rect x="26" y="6" width="16" height="24" rx="4" fill="rgba(243,217,139,.1)" stroke="#e7b95c" stroke-width="1.3"/><rect x="46" y="6" width="16" height="24" rx="4" fill="rgba(243,217,139,.1)" stroke="#e7b95c" stroke-width="1.3"/><rect x="66" y="6" width="16" height="24" rx="4" fill="rgba(243,217,139,.1)" stroke="#e7b95c" stroke-width="1.3"/><path d="M10 11c8 2-2 5 8 7-8 2 2 5-8 7M30 11c8 2-2 5 8 7-8 2 2 5-8 7M50 11c8 2-2 5 8 7-8 2 2 5-8 7M70 11c8 2-2 5 8 7-8 2 2 5-8 7" stroke="#d9a13b" stroke-width="1.2" fill="none"/></svg>';
		}
		if ( 'rebond' === $key ) {
			return '<svg viewBox="0 0 88 36" class="hh-core-svg" aria-hidden="true"><rect x="5" y="7" width="78" height="22" rx="5" fill="rgba(217,161,59,.12)" stroke="#e7b95c" stroke-width="1.4"/><circle cx="15" cy="15" r="2.6" fill="#f3d98b" opacity=".85"/><circle cx="27" cy="22" r="2.2" fill="#d9a13b"/><circle cx="40" cy="14" r="2.8" fill="#e7b95c"/><circle cx="52" cy="22" r="2.4" fill="#f3d98b" opacity=".8"/><circle cx="65" cy="15" r="2.6" fill="#d9a13b"/><circle cx="75" cy="21" r="2.1" fill="#f3d98b"/></svg>';
		}
		return '<svg viewBox="0 0 88 36" class="hh-core-svg" aria-hidden="true"><path d="M5 11c22-4 56 4 78-1v7c-22 5-56-3-78 1z" fill="rgba(243,217,139,.18)" stroke="#f3d98b" stroke-width="1.3"/><path d="M5 22c22-3 56 4 78 0v6c-22 4-56-3-78 0z" fill="rgba(217,161,59,.16)" stroke="#d9a13b" stroke-width="1.3"/></svg>';
	}
}
if ( ! function_exists( 'higer_header_logo_src' ) ) {
	function higer_header_logo_src( $cfg ) {
		if ( ! empty( $cfg['brand']['use_wp_logo'] ) && function_exists( 'get_theme_mod' ) ) {
			$logo_id = (int) get_theme_mod( 'custom_logo' );
			if ( $logo_id ) {
				$img = wp_get_attachment_image_url( $logo_id, 'medium_large' );
				if ( ! $img ) {
					$img = wp_get_attachment_image_url( $logo_id, 'full' );
				}
				if ( $img ) {
					return $img;
				}
			}
		}
		return ! empty( $cfg['brand']['logo_url'] ) ? $cfg['brand']['logo_url'] : '';
	}
}
if ( ! function_exists( 'higer_header_is_active' ) ) {
	function higer_header_is_active( $key ) {
		if ( 'home' === $key ) {
			return function_exists( 'is_front_page' ) && is_front_page();
		}
		if ( 'shop' === $key ) {
			return ( function_exists( 'is_shop' ) && is_shop() )
				|| ( function_exists( 'is_product_category' ) && is_product_category() )
				|| ( function_exists( 'is_product' ) && is_product() );
		}
		if ( 'about' === $key ) {
			return function_exists( 'is_page' ) && is_page( 'about' );
		}
		if ( 'contact' === $key ) {
			return function_exists( 'is_page' ) && is_page( 'contact-us' );
		}
		return false;
	}
}
if ( ! function_exists( 'higer_header_render_cart_badge' ) ) {
	function higer_header_render_cart_badge() {
		$count = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
		$cls   = 'hh-cart-badge' . ( $count > 0 ? ' has-items' : '' );
		return '<span class="' . $cls . '">' . esc_html( higer_header_fa( $count ) ) . '</span>';
	}
}
if ( ! function_exists( 'higer_header_render_cart_body' ) ) {
	function higer_header_render_cart_body() {
		$cfg      = higer_header_config();
		$wc       = function_exists( 'WC' ) ? WC() : null;
		$cart     = ( $wc && ! empty( $wc->cart ) ) ? $wc->cart : null;
		$items    = $cart ? $cart->get_cart() : array();
		$cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : $cfg['urls']['cart'];
		$chk_url  = function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' );
		$shop_url = $cfg['urls']['shop'];
		ob_start();
		?>
		<div class="hh-drawer-cart-body">
			<?php if ( empty( $items ) ) : ?>
				<div class="hh-cart-empty">
					<div class="hh-cart-empty-ring">
						<?php echo higer_header_icon( 'bag', 26 ); // phpcs:ignore ?>
					</div>
					<p class="hh-cart-empty-title">سبد خرید شما خالی است</p>
					<p class="hh-cart-empty-sub">مجموعه تشک‌های فنری و طبی هیگر را بررسی کنید یا با تشک‌سنج هوشمند، مدل دقیق متناسب با فرم خواب خود را بیابید.</p>
					<div class="hh-cart-empty-actions">
						<a href="<?php echo esc_url( $shop_url ); ?>" class="hh-btn-gold hh-full">ورود به فروشگاه هیگر</a>
						<a href="<?php echo esc_url( $cfg['urls']['finder'] ); ?>" class="hh-btn-outline hh-full">راهنمای هوشمند انتخاب تشک</a>
					</div>
				</div>
			<?php else : ?>
				<ul class="hh-cart-list" data-hh-scroll>
					<?php foreach ( $items as $cart_item_key => $cart_item ) :
						$_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
						if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 ) {
							continue;
						}
						$name    = $_product->get_name();
						$link    = $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '';
						$thumb   = $_product->get_image( 'woocommerce_gallery_thumbnail' );
						$price   = $cart->get_product_price( $_product );
						$qty     = (int) $cart_item['quantity'];
						$rem_url = function_exists( 'wc_get_cart_remove_url' ) ? wc_get_cart_remove_url( $cart_item_key ) : '#';
						?>
						<li class="hh-cart-item">
							<div class="hh-cart-thumb">
								<?php if ( $link ) : ?><a href="<?php echo esc_url( $link ); ?>"><?php endif; ?>
									<?php echo wp_kses_post( $thumb ); ?>
								<?php if ( $link ) : ?></a><?php endif; ?>
							</div>
							<div class="hh-cart-meta">
								<?php if ( $link ) : ?>
									<a class="hh-cart-title" href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $name ); ?></a>
								<?php else : ?>
									<span class="hh-cart-title"><?php echo esc_html( $name ); ?></span>
								<?php endif; ?>
								<div class="hh-cart-price-row">
									<span class="hh-cart-qty"><?php echo esc_html( higer_header_fa( $qty ) ); ?> عدد ×</span>
									<span class="hh-cart-price"><?php echo wp_kses_post( $price ); ?></span>
								</div>
							</div>
							<a href="<?php echo esc_url( $rem_url ); ?>" class="hh-cart-remove remove_from_cart_button" aria-label="حذف از سبد خرید" data-cart_item_key="<?php echo esc_attr( $cart_item_key ); ?>">
								<?php echo higer_header_icon( 'trash', 15 ); // phpcs:ignore ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
				<div class="hh-cart-foot">
					<div class="hh-cart-total">
						<span>جمع جزء سبد خرید</span>
						<strong><?php echo wp_kses_post( $cart->get_cart_subtotal() ); ?></strong>
					</div>
					<div class="hh-cart-foot-btns">
						<a href="<?php echo esc_url( $chk_url ); ?>" class="hh-btn-gold hh-full">ادامه جهت تسویه حساب</a>
						<a href="<?php echo esc_url( $cart_url ); ?>" class="hh-btn-outline hh-full">مشاهده کامل سبد خرید</a>
					</div>
				</div>
			<?php endif; ?>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}
if ( ! function_exists( 'higer_header_cart_fragments' ) ) {
	function higer_header_cart_fragments( $fragments ) {
		$fragments['span.hh-cart-badge']      = higer_header_render_cart_badge();
		$fragments['div.hh-drawer-cart-body'] = higer_header_render_cart_body();
		return $fragments;
	}
	if ( function_exists( 'add_filter' ) ) {
		add_filter( 'woocommerce_add_to_cart_fragments', 'higer_header_cart_fragments' );
	}
}
/* فهرست سبک کاتالوگ برای جست‌وجوی زنده‌ی هدر.
   keys = واژه‌های «نام مدل» (نام، نامک، کد و توضیح کوتاه)؛ پیش‌بینی از روی همین‌هاست.
   blob = دسته‌ها و ویژگی‌ها؛ فقط وقتی به کار می‌آید که هیچ نامی با عبارت جور نباشد.
   کلید کش به نسخه‌ی محصولات ووکامرس وابسته است؛ با ویرایش هر محصول تازه می‌شود. */
if ( ! function_exists( 'higer_header_search_index' ) ) {
	function higer_header_search_index() {
		if ( ! function_exists( 'wc_get_products' ) ) {
			return array();
		}
		$version   = class_exists( 'WC_Cache_Helper' ) ? WC_Cache_Helper::get_transient_version( 'product' ) : '';
		$cache_key = 'higer_hsearch_' . md5( '3|' . $version );
		$cached    = get_transient( $cache_key );
		if ( is_array( $cached ) ) {
			return $cached;
		}
		$out   = array();
		$items = wc_get_products(
			array(
				'status'     => 'publish',
				'limit'      => 120,
				'visibility' => 'catalog',
				'orderby'    => 'menu_order',
				'order'      => 'ASC',
			)
		);
		foreach ( $items as $item ) {
			$image_id = (int) $item->get_image_id();
			$image    = $image_id ? wp_get_attachment_image_url( $image_id, 'woocommerce_thumbnail' ) : '';
			$price    = $item->is_type( 'variable' ) ? (float) $item->get_variation_price( 'min', true ) : (float) wc_get_price_to_display( $item );
			/* توضیح کوتاه معمولاً نام فارسی مدل است (مثلاً «تشک هیگر مدل هلسا»). متن‌های بلند نام نیستند. */
			$short    = trim( (string) preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $item->get_short_description() ) ) );
			$short_ok = '' !== $short && ( function_exists( 'mb_strlen' ) ? mb_strlen( $short, 'UTF-8' ) : strlen( $short ) ) <= 60;
			$cats = array();
			foreach ( (array) $item->get_category_ids() as $cid ) {
				$term = get_term( (int) $cid, 'product_cat' );
				if ( $term && ! is_wp_error( $term ) && 'uncategorized' !== $term->slug ) {
					$cats[] = $term->name;
				}
			}
			$extra = $cats;
			foreach ( (array) $item->get_attributes() as $attribute ) {
				if ( ! is_object( $attribute ) || ! $attribute->is_taxonomy() ) {
					continue;
				}
				foreach ( (array) $attribute->get_terms() as $term ) {
					if ( is_object( $term ) && ! empty( $term->slug ) ) {
						$extra[] = $term->slug . ' ' . $term->name;
					}
				}
			}
			$out[] = array(
				'name'     => (string) $item->get_name(),
				'label'    => $short_ok ? $short : '',
				'url'      => (string) $item->get_permalink(),
				'image'    => $image ? (string) $image : '',
				'category' => $cats ? $cats[0] : '',
				'price'    => $price > 0 ? $price : 0,
				'keys'     => trim( implode( ' ', array( $item->get_name(), urldecode( (string) $item->get_slug() ), (string) $item->get_sku(), $short_ok ? $short : '' ) ) ),
				'blob'     => implode( ' ', $extra ),
			);
		}
		set_transient( $cache_key, $out, 12 * HOUR_IN_SECONDS );
		return $out;
	}
}
/* ============================================================
   بخش ۳ — استایل و اسکریپت لوکس هدر (فقط یک‌بار چاپ می‌شود)
   ============================================================ */
if ( ! function_exists( 'higer_header_assets' ) ) {
	function higer_header_assets( $cfg ) {
		static $printed = false;
		if ( $printed ) {
			return '';
		}
		$printed   = true;
		$threshold = isset( $cfg['behavior']['scroll_threshold'] ) ? (int) $cfg['behavior']['scroll_threshold'] : 30;
		$bp        = isset( $cfg['behavior']['overlay_breakpoint'] ) ? (int) $cfg['behavior']['overlay_breakpoint'] : 768;
		$open_add  = ! empty( $cfg['behavior']['open_cart_on_add'] ) ? 'true' : 'false';
		$search_index = function_exists( 'higer_header_search_index' ) ? higer_header_search_index() : array();
		ob_start();
		?>
<style id="higer-header-styles">
/* ================== خنثی‌سازی فاصله‌های اضافی کانتینر المنتور ================== */
[data-elementor-type="header"],
.elementor-location-header {
  margin: 0 !important;
  padding: 0 !important;
  min-height: 0 !important;
  background: transparent !important;
  border: 0 !important;
}
[data-elementor-type="header"] .e-con,
.elementor-location-header .e-con,
[data-elementor-type="header"] .elementor-widget-container,
.elementor-location-header .elementor-widget-container {
  padding: 0 !important;
  margin: 0 !important;
  min-height: 0 !important;
  background: transparent !important;
}
/* جلوگیری از اسکرول افقی کل سایت؛ clip برخلاف hidden ظرف اسکرول نمی‌سازد و position: sticky را نمی‌شکند. */
html, body { overflow-x: clip !important; }
html.hh-scroll-lock,
body.hh-scroll-lock {
  overflow: hidden !important;
  overscroll-behavior: none !important;
}
.higer-header {
  --hh-navy-950: #070f1d;
  --hh-navy-header: #0d132e;
  --hh-navy-900: #10243e;
  --hh-navy-800: #183250;
  --hh-gold-600: #c8892a;
  --hh-gold-500: #d9a13b;
  --hh-gold-400: #e7b95c;
  --hh-gold-300: #f3d98b;
  --hh-gold-200: #f8ead0;
  --hh-cream: #faf7ef;
  --hh-nav-size: .9375rem;
  --hh-mega-title: .9375rem;
  --hh-bar-height: 74px;
  --hh-admin-offset: 0px;
  position: fixed !important;
  top: 0 !important;
  right: 0 !important;
  left: 0 !important;
  width: 100% !important;
  z-index: 9999 !important;
  background: transparent !important;
  filter: none !important;
  backdrop-filter: none !important;
  -webkit-backdrop-filter: none !important;
  transform: none !important;
  font-family: "IRANSans", "Vazirmatn", "Segoe UI", Tahoma, sans-serif;
  direction: rtl;
  text-align: right;
  color: var(--hh-cream);
  font-size: 16px;
  line-height: 1.5;
  -webkit-font-smoothing: antialiased;
  text-rendering: optimizeLegibility;
}
.higer-header *, .higer-header *::before, .higer-header *::after { box-sizing: border-box; }
.higer-header :is(ul, ol, p) { margin: 0; padding: 0; list-style: none; }
/* قالب Hello Elementor برای button:hover و :focus پس‌زمینهٔ صورتی #c36 و برای a:hover رنگ #336 می‌گذارد.
   این بازنشانی‌ها عمداً یک درجه قوی‌ترند تا رنگ قالب به هدر نرسد. */
.higer-header a, .higer-header a:is(:hover, :focus, :active) { text-decoration: none !important; color: inherit; }
.higer-header button {
  font: inherit; color: inherit; background: none; border: 0; border-radius: 0;
  padding: 0; margin: 0; cursor: pointer; box-shadow: none; text-transform: none; letter-spacing: normal;
}
:is(.higer-header, .hh-drawer, .hh-search-modal) button:is(:hover, :focus, :active) {
  background-color: transparent; color: inherit; text-decoration: none;
}
.higer-header svg { display: block; flex-shrink: 0; }
.higer-header :focus-visible,
.hh-drawer :focus-visible,
.hh-search-modal :focus-visible { outline: 2px solid var(--hh-gold-400, #e7b95c); outline-offset: 3px; }
body.admin-bar .higer-header { --hh-admin-offset: 32px; top: var(--hh-admin-offset) !important; }
@media screen and (max-width: 782px) {
  body.admin-bar .higer-header { --hh-admin-offset: 46px; }
}
body.elementor-editor-active .higer-header { position: relative !important; top: 0 !important; }
.higer-header > .higer-glass {
  position: absolute;
  inset: 0;
  z-index: -1;
  pointer-events: none;
  background-color: #0d132e;
  backdrop-filter: blur(0px);
  -webkit-backdrop-filter: blur(0px);
  border-bottom: 1px solid rgba(243, 217, 139, 0.12);
  box-shadow: none;
  transition: background-color 0.35s ease, backdrop-filter 0.35s ease, -webkit-backdrop-filter 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
}
.higer-header > .higer-glass::before {
  content: "";
  position: absolute;
  top: 0; right: 8%; left: 8%;
  height: 1px;
  background: linear-gradient(90deg, transparent, rgba(243, 217, 139, 0.28), transparent);
  opacity: 0.85;
  transition: opacity 0.35s ease;
}
@media (min-width: <?php echo (int) $bp; ?>px) {
  .higer-header[data-is-home="1"]:not(.is-scrolled) > .higer-glass {
    background-color: transparent;
    border-bottom-color: rgba(255, 255, 255, 0.07);
  }
  .higer-header[data-is-home="1"]:not(.is-scrolled) > .higer-glass::before { opacity: 0; }
}
/* نسخه ۲.۳: ۸۸٪ به‌جای ۵۵٪. روی صفحهٔ روشن، ۵۵٪ کنتراست منو را به ۳٫۲ می‌رساند. */
body .higer-header.is-scrolled > .higer-glass {
  background-color: rgba(13, 19, 46, 0.88);
  backdrop-filter: blur(22px) saturate(180%) brightness(1.05);
  -webkit-backdrop-filter: blur(22px) saturate(180%) brightness(1.05);
  border-bottom-color: rgba(235, 180, 70, 0.28);
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.14), inset 0 -1px 0 rgba(255, 255, 255, 0.05);
}
body .higer-header.is-scrolled > .higer-glass::before { opacity: 1; }
/* فاصلهٔ محتوا هنگام جمع‌شدن بصری هدر ثابت می‌ماند. */
.hh-header-space { block-size: 74px; }
@media (min-width: 1024px) { .hh-header-space { block-size: 92px; } }
@media (min-width: <?php echo (int) $bp; ?>px) {
  .higer-header[data-is-home="1"] + .hh-header-space { display: none; }
}
body.elementor-editor-active .hh-header-space { display: none; }
html:has(.hh-header-space) { scroll-padding-top: 104px; }
@media (max-width: 1023px) { html:has(.hh-header-space) { scroll-padding-top: 86px; } }
html:has(body.admin-bar .hh-header-space) { scroll-padding-top: 136px; }
.higer-header .hh-bar {
  position: relative;
  max-width: 1320px;
  margin-inline: auto;
  padding-inline: 14px;
  height: var(--hh-bar-height);
  display: grid;
  grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
  align-items: center;
  gap: 8px;
  transition: height 0.32s cubic-bezier(0.22, 1, 0.36, 1);
}
@media (min-width: 640px) { .higer-header .hh-bar { padding-inline: 24px; gap: 16px; } }
@media (min-width: 1024px) {
  /* ستون‌های کناری به اندازهٔ محتوایشان؛ منو در فضای باقی‌مانده وسط می‌نشیند و روی تلفن یا لوگو نمی‌افتد. */
  .higer-header .hh-bar { grid-template-columns: auto minmax(0, 1fr) auto; }
  .higer-header { --hh-bar-height: 92px; }
  .higer-header.is-scrolled { --hh-bar-height: 76px; }
}
@media (min-width: 1280px) { .higer-header { --hh-nav-size: 1rem; --hh-mega-title: 1rem; } }
@media (min-width: 1600px) { .higer-header { --hh-nav-size: 1.0625rem; } }
.higer-header button.hh-burger {
  grid-column: 1; justify-self: start;
  width: 44px; height: 44px; border-radius: 50%;
  border: 1px solid rgba(243, 217, 139, 0.26);
  background: rgba(7, 15, 29, 0.42);
  color: var(--hh-cream);
  display: inline-grid; place-items: center;
  transition: border-color 0.2s, color 0.2s, background-color 0.2s;
}
.higer-header button.hh-burger:hover { border-color: var(--hh-gold-400); color: var(--hh-gold-300); background: rgba(217, 161, 59, 0.12); }
@media (min-width: 1024px) { .higer-header button.hh-burger { display: none; } }
.higer-header .hh-brand-zone { grid-column: 2; justify-self: center; display: flex; align-items: center; gap: 14px; min-width: 0; }
@media (min-width: 1024px) { .higer-header .hh-brand-zone { grid-column: 1; justify-self: start; } }
.higer-header a.hh-brand { display: inline-flex; align-items: center; gap: 11px; color: var(--hh-cream); }
.higer-header .hh-logo-img { height: 50px; width: auto; max-width: 184px; object-fit: contain; display: block; transition: height 0.3s ease, transform 0.3s ease; }
@media (max-width: 374px) { .higer-header .hh-logo-img { height: 44px; max-width: 152px; } }
@media (min-width: 1024px) {
  .higer-header .hh-logo-img { height: 60px; max-width: 220px; }
  .higer-header.is-scrolled .hh-logo-img { height: 50px; }
}
.higer-header a.hh-brand:hover .hh-logo-img { transform: translateY(-1px); }
.higer-header .hh-crest-fallback { display: inline-flex; align-items: center; gap: 10px; }
.higer-header .hh-brand [hidden], .hh-drawer .hh-drawer-brand [hidden] { display: none !important; }
.higer-header .hh-crest-mark {
  width: 42px; height: 42px; border-radius: 7px;
  border: 1px solid rgba(243, 217, 139, 0.42);
  background: radial-gradient(circle at 30% 25%, rgba(236, 196, 112, 0.28), rgba(13, 19, 46, 0.7));
  display: grid; place-items: center; color: var(--hh-gold-300); font-weight: 900; font-size: 18px;
}
.higer-header .hh-crest-text b { display: block; font-size: 16.5px; font-weight: 900; color: var(--hh-cream); line-height: 1.2; }
.higer-header .hh-crest-text small { display: block; font-size: 9.5px; font-weight: 700; letter-spacing: 0.16em; color: var(--hh-gold-300); opacity: 0.85; }
.higer-header .hh-heritage { display: none; align-items: center; gap: 12px; font-size: .75rem; font-weight: 700; color: rgba(243, 217, 139, 0.82); white-space: nowrap; }
.higer-header .hh-heritage::before { content: ""; width: 1px; height: 22px; background: linear-gradient(180deg, transparent, rgba(243, 217, 139, 0.35), transparent); }
@media (min-width: 1280px) { .higer-header .hh-heritage { display: inline-flex; } }
.higer-header .hh-nav { display: none; align-items: center; }
@media (min-width: 1024px) { .higer-header .hh-nav { display: flex; grid-column: 2; justify-self: center; } }
.higer-header .hh-nav-list { display: flex; align-items: center; gap: 20px; }
@media (min-width: 1280px) { .higer-header .hh-nav-list { gap: 27px; } }
.higer-header .hh-nav-item { position: relative; }
.higer-header a.hh-nav-link {
  position: relative; display: inline-flex; align-items: center; gap: 6px;
  min-height: 44px; padding: 6px 2px; font-size: var(--hh-nav-size); font-weight: 700;
  color: rgba(250, 247, 239, 0.94); white-space: nowrap; transition: color 0.24s ease;
}
.higer-header a.hh-nav-link::after {
  content: ""; position: absolute; right: 0; left: 0; bottom: 2px; height: 1.5px; border-radius: 99px;
  background: linear-gradient(90deg, transparent, var(--hh-gold-300), var(--hh-gold-500), transparent);
  transform: scaleX(0); transform-origin: center; transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
}
.higer-header a.hh-nav-link:hover,
.higer-header a.hh-nav-link.is-active { color: var(--hh-gold-200); }
.higer-header a.hh-nav-link:hover::after,
.higer-header a.hh-nav-link.is-active::after { transform: scaleX(1); }
.higer-header a.hh-nav-link.is-gem { color: var(--hh-gold-300); }
.higer-header .hh-gem-ico { color: var(--hh-gold-400); filter: drop-shadow(0 0 6px rgba(231, 185, 92, 0.45)); }
.higer-header .hh-product-tab {
  position: relative; display: inline-flex; align-items: stretch;
}
/* دسکتاپ مثل سایر لینک‌های منو بدون کادر است؛ کادر طلایی فقط در .hh-drawer می‌ماند. */
.higer-header .hh-mega-anchor.is-open .hh-product-tab > a.hh-nav-link { color: var(--hh-gold-200); }
.higer-header .hh-mega-anchor.is-open .hh-product-tab > a.hh-nav-link::after { transform: scaleX(1); }
.higer-header button.hh-mega-trigger {
  display: none; place-items: center; width: 44px; min-height: 44px;
  color: var(--hh-gold-300);
}
.higer-header.hh-ready .hh-mega-trigger { display: inline-grid; }
.higer-header button.hh-mega-trigger:hover { background: transparent; color: var(--hh-gold-200); }
.higer-header .hh-caret, .hh-drawer .hh-caret { transition: transform 0.25s ease, color 0.25s ease; }
.higer-header .hh-mega-trigger[aria-expanded="true"] .hh-caret { transform: rotate(180deg); }
.higer-header .hh-mega-anchor.is-open .hh-product-tab::after {
  content: ""; position: absolute; inset-inline: 0; top: 100%; height: 36px;
}
.higer-header .hh-mega-anchor { position: static; }
.higer-header .hh-mega {
  position: absolute; top: calc(100% + 8px); right: 16px; left: 16px; max-width: 1080px; margin-inline: auto;
  border-radius: 13px; border: 1px solid rgba(243, 217, 139, 0.24);
  background: radial-gradient(640px 280px at 92% 0%, rgba(217, 161, 59, 0.13), transparent 65%), linear-gradient(165deg, #091326 0%, #0e1f38 55%, #132a49 100%);
  box-shadow: 0 32px 80px rgba(3, 8, 18, 0.72), inset 0 1px 0 rgba(255, 255, 255, 0.1);
  opacity: 0; visibility: hidden; transform: translateY(10px);
  transition: opacity 0.26s cubic-bezier(0.22, 1, 0.36, 1), transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.26s;
  pointer-events: none; z-index: 60;
}
.higer-header .hh-mega::before { content: ""; position: absolute; top: -10px; right: 0; left: 0; height: 10px; }
.higer-header .hh-nav-item.is-open .hh-mega { opacity: 1; visibility: visible; transform: translateY(0); pointer-events: auto; }
.higer-header .hh-mega-scroll {
  max-height: calc(100vh - var(--hh-bar-height) - var(--hh-admin-offset) - 24px);
  max-height: calc(100dvh - var(--hh-bar-height) - var(--hh-admin-offset) - 24px);
  overflow: auto; overscroll-behavior: contain; padding: 18px; border-radius: inherit;
  scrollbar-width: thin; scrollbar-color: rgba(243, 217, 139, .48) transparent;
}
.higer-header .hh-mega-layout { display: grid; grid-template-columns: minmax(0, 1.55fr) repeat(2, minmax(0, .86fr)); gap: 18px; align-items: stretch; }
.higer-header .hh-mega-eyebrow {
  display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 4px 12px;
  min-height: 35px; padding-bottom: 8px; margin-bottom: 10px; border-bottom: 1px solid rgba(243, 217, 139, 0.13);
  font-size: .875rem; font-weight: 800; color: var(--hh-gold-300);
}
.higer-header a.hh-mega-viewall { display: inline-flex; align-items: center; gap: 5px; min-height: 26px; font-size: .8125rem; font-weight: 700; color: rgba(250, 247, 239, 0.84); transition: color 0.2s, transform 0.2s; }
.higer-header a.hh-mega-viewall:hover { color: var(--hh-gold-300); transform: translateX(-2px); }
.higer-header .hh-mega-cores { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
.higer-header a.hh-core-card {
  display: flex; flex-direction: column; gap: 6px;
  padding: 11px 13px; border-radius: 9px; border: 1px solid rgba(243, 217, 139, 0.12);
  background: rgba(7, 15, 29, 0.46); white-space: normal !important;
  transition: border-color 0.22s ease, background-color 0.22s ease, transform 0.22s ease;
}
.higer-header a.hh-core-card:hover { border-color: rgba(217, 161, 59, 0.55); background: rgba(217, 161, 59, 0.09); transform: translateY(-2px); }
.higer-header .hh-core-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
.higer-header .hh-core-svg { width: 66px; height: 24px; }
.higer-header .hh-core-num { font-size: .75rem; font-weight: 800; color: var(--hh-gold-300); opacity: 0.85; }
.higer-header .hh-core-title { display: block; font-size: var(--hh-mega-title); font-weight: 800; color: var(--hh-cream); }
.higer-header .hh-core-en { display: block; font-size: .75rem; font-weight: 700; letter-spacing: .04em; color: var(--hh-gold-300); margin-top: 2px; }
.higer-header .hh-core-models { display: block; font-size: .8125rem; line-height: 1.7; color: rgba(250, 247, 239, 0.79); }
.higer-header .hh-mega-col-mid { padding-inline: 18px; border-inline: 1px solid rgba(243, 217, 139, 0.12); display: flex; flex-direction: column; }
.higer-header .hh-side-list { display: flex; flex-direction: column; gap: 8px; }
.higer-header a.hh-side-item { display: block; padding: 10px 12px; border-radius: 7px; border: 1px solid rgba(255, 255, 255, 0.06); background: rgba(255, 255, 255, 0.025); white-space: normal !important; transition: border-color 0.2s, background-color 0.2s; }
.higer-header a.hh-side-item:hover { border-color: rgba(217, 161, 59, 0.45); background: rgba(217, 161, 59, 0.08); }
.higer-header a.hh-side-item strong { display: block; font-size: var(--hh-mega-title); font-weight: 800; color: var(--hh-cream); }
.higer-header a.hh-side-item span { display: block; margin-top: 4px; font-size: .8125rem; line-height: 1.7; color: rgba(250, 247, 239, 0.79); }
.higer-header .hh-mega-concierge {
  position: relative; overflow: hidden; border-radius: 10px; padding: 18px 16px;
  border: 1px solid rgba(217, 161, 59, 0.38);
  background: radial-gradient(240px 160px at 85% 0%, rgba(236, 196, 112, 0.22), transparent 70%), linear-gradient(165deg, rgba(16, 36, 62, 0.9), rgba(7, 15, 29, 0.92));
  display: flex; flex-direction: column; justify-content: space-between; gap: 14px; white-space: normal !important;
}
.higer-header .hh-concierge-badge { display: inline-flex; align-items: center; gap: 5px; align-self: flex-start; padding: 4px 10px; border-radius: 8px; border: 1px solid rgba(243, 217, 139, 0.35); background: rgba(217, 161, 59, 0.14); font-size: .75rem; font-weight: 800; color: var(--hh-gold-300); }
.higer-header .hh-mega-concierge h4 { margin: 10px 0 6px; font-size: 1.0625rem; font-weight: 800; line-height: 1.55; color: var(--hh-cream); }
.higer-header .hh-mega-concierge p { font-size: .8125rem; line-height: 1.8; color: rgba(248, 234, 208, 0.84); }
.higer-header .hh-mega-concierge > a.hh-btn-gold { min-height: 44px; padding: 9px 12px; font-size: .875rem; text-align: center; white-space: normal; }
.higer-header .hh-actions { grid-column: 3; justify-self: end; display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
.higer-header a.hh-tel-link { display: none; align-items: center; gap: 8px; padding: 6px 12px; border-radius: 8px; color: rgba(250, 247, 239, 0.88); transition: color 0.2s, background-color 0.2s; }
@media (min-width: 1440px) { .higer-header a.hh-tel-link { display: inline-flex; } }
.higer-header a.hh-tel-link:hover { color: var(--hh-gold-300); background: rgba(243, 217, 139, 0.07); }
.higer-header .hh-tel-ring { width: 28px; height: 28px; border-radius: 50%; border: 1px solid rgba(243, 217, 139, 0.32); background: rgba(217, 161, 59, 0.1); color: var(--hh-gold-300); display: grid; place-items: center; }
.higer-header .hh-tel-num { font-size: .875rem; font-weight: 800; letter-spacing: 0.02em; direction: ltr; unicode-bidi: isolate; white-space: nowrap; }
.higer-header .hh-sep { display: none; width: 1px; height: 22px; background: linear-gradient(180deg, transparent, rgba(243, 217, 139, 0.28), transparent); }
@media (min-width: 1440px) { .higer-header .hh-sep { display: block; } }
.higer-header .hh-capsule { display: inline-flex; align-items: center; gap: 3px; padding: 3px; border-radius: 8px; border: 1px solid rgba(243, 217, 139, 0.2); background: rgba(7, 15, 29, 0.38); }
@media (min-width: 640px) { .higer-header .hh-capsule { padding: 4px; } }
.higer-header :is(button, a).hh-cap-btn { width: 34px; height: 34px; border-radius: 50%; display: inline-grid; place-items: center; color: rgba(250, 247, 239, 0.88); transition: color 0.2s ease, background-color 0.2s ease; }
@media (min-width: 640px) { .higer-header :is(button, a).hh-cap-btn { width: 36px; height: 36px; } }
.higer-header :is(button, a).hh-cap-btn:hover { color: var(--hh-gold-300); background: rgba(243, 217, 139, 0.11); }
@media (max-width: 767px) { .higer-header a.hh-cap-account { display: none; } }
.higer-header button.hh-cart-pill {
  height: 34px; padding: 0 10px 0 8px; border-radius: 8px; display: inline-flex; align-items: center; gap: 6px;
  border: 1px solid rgba(231, 185, 92, 0.38);
  background: linear-gradient(180deg, rgba(217, 161, 59, 0.22), rgba(217, 161, 59, 0.08));
  color: var(--hh-cream); transition: border-color 0.22s ease, background-color 0.22s ease;
}
@media (min-width: 640px) { .higer-header button.hh-cart-pill { height: 36px; padding: 0 12px 0 10px; gap: 7px; } }
.higer-header button.hh-cart-pill:hover { border-color: rgba(243, 217, 139, 0.75); color: var(--hh-gold-200); }
.higer-header .hh-cart-badge { min-width: 19px; height: 19px; padding: 0 5px; border-radius: 999px; background: rgba(255, 255, 255, 0.14); color: var(--hh-cream); font-size: 11px; font-weight: 900; line-height: 1; display: inline-grid; place-items: center; }
.higer-header .hh-cart-badge.has-items { background: linear-gradient(180deg, #ecc470, #d9a13b); color: var(--hh-navy-900); box-shadow: 0 2px 10px rgba(217, 161, 59, 0.45); }
@media (max-width: 479px) {
  .higer-header .hh-bar { padding-inline: 12px; gap: 6px; }
  .higer-header .hh-brand-zone { max-width: clamp(88px, calc(100vw - 232px), 184px); }
  .higer-header a.hh-brand { max-width: 100%; gap: 6px; }
  .higer-header .hh-logo-img { max-width: 100%; }
  .higer-header .hh-logo-img:not([hidden]) + .hh-crest-fallback { display: none; }
  .higer-header .hh-crest-mark { width: 32px; height: 32px; flex-shrink: 0; }
  .higer-header .hh-crest-text b { font-size: .9375rem; }
  .higer-header .hh-crest-text small { font-size: .625rem; letter-spacing: .03em; white-space: nowrap; }
}
@media (max-width: 359px) {
  .higer-header .hh-crest-mark { display: none; }
  .higer-header .hh-crest-text { text-align: center; }
  .higer-header .hh-capsule { gap: 2px; }
  .higer-header button.hh-cart-pill { padding-inline: 5px; gap: 5px; }
}
.hh-backdrop { position: fixed; inset: 0; z-index: 10010; background: rgba(4, 10, 22, 0.72); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); opacity: 0; visibility: hidden; touch-action: none; overscroll-behavior: none; transition: opacity 0.3s ease, visibility 0.3s ease; }
.hh-backdrop.is-open { opacity: 1; visibility: visible; }
.hh-drawer {
  position: fixed; top: 0; bottom: 0; box-sizing: border-box; width: min(400px, 80vw); z-index: 10020;
  display: flex; flex-direction: column; overscroll-behavior: contain;
  background: radial-gradient(420px 240px at 85% 0%, rgba(217, 161, 59, 0.12), transparent 70%), linear-gradient(170deg, #091326 0%, #0e1f38 58%, #070f1d 100%);
  color: #faf7ef; font-family: "IRANSans", "Vazirmatn", "Segoe UI", Tahoma, sans-serif; direction: rtl; text-align: right;
  visibility: hidden; pointer-events: none;
  box-shadow: 0 24px 70px rgba(0, 0, 0, 0.65);
  transition: transform 0.36s cubic-bezier(0.22, 1, 0.36, 1), visibility 0s .36s;
}
.hh-drawer *, .hh-drawer *::before, .hh-drawer *::after { box-sizing: border-box; }
.hh-drawer a, .hh-drawer a:is(:hover, :focus, :active) { text-decoration: none !important; color: inherit; }
:is(.hh-drawer, .hh-search-modal) button { font: inherit; color: inherit; background: none; border: 0; border-radius: 0; cursor: pointer; padding: 0; margin: 0; text-transform: none; white-space: normal; }
.hh-drawer-left { left: 0; border-right: 1px solid rgba(243, 217, 139, 0.22); transform: translateX(-104%); }
.hh-drawer-right { right: 0; border-left: 1px solid rgba(243, 217, 139, 0.22); transform: translateX(104%); }
.hh-drawer.is-open { transform: translateX(0); visibility: visible; pointer-events: auto; transition-delay: 0s; }
.hh-drawer-head { display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid rgba(243, 217, 139, 0.15); background: rgba(7, 15, 29, 0.42); touch-action: none; flex-shrink: 0; }
#hh-mob-drawer > .hh-drawer-head { gap: 12px; }
#hh-mob-drawer > .hh-drawer-head > .hh-drawer-brand { display: flex; align-items: center; flex: 0 1 120px; box-sizing: border-box; width: 120px; max-width: calc(100% - 56px); min-width: 0; height: 40px; margin: 0; padding: 0; line-height: 0; overflow: hidden; }
#hh-mob-drawer .hh-drawer-brand > img.hh-drawer-logo { display: block; box-sizing: border-box; width: 100%; height: 100%; max-width: 100%; max-height: 40px; min-width: 0; min-height: 0; margin: 0; padding: 0; border: 0; object-fit: contain; object-position: right center; }
#hh-mob-drawer > .hh-drawer-head > .hh-close-btn { flex: 0 0 44px; width: 44px; height: 44px; }
.hh-drawer-title { display: flex; align-items: center; gap: 9px; margin: 0; font-size: 14.5px; font-weight: 900; color: #f3d98b; }
.hh-drawer-brand .hh-drawer-title { line-height: 1.5; }
:is(.hh-drawer, .hh-search-modal) button.hh-close-btn { width: 44px; height: 44px; flex: 0 0 44px; padding: 0; border-radius: 50%; border: 1px solid rgba(243, 217, 139, 0.28); background: rgba(255, 255, 255, 0.04); color: #faf7ef; display: inline-grid; place-items: center; cursor: pointer; transition: border-color 0.2s, background-color 0.2s, color 0.2s; }
:is(.hh-drawer, .hh-search-modal) button.hh-close-btn:hover { border-color: #e7b95c; background: rgba(217, 161, 59, 0.14); color: #f3d98b; }
.hh-btn-gold { position: relative; overflow: hidden; display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 20px; border-radius: 8px; background: linear-gradient(180deg, #ecc470 0%, #d9a13b 55%, #c8892a 100%); color: #10243e !important; font-size: 12.5px; font-weight: 900; box-shadow: 0 10px 24px rgba(217, 161, 59, 0.34), inset 0 1px 0 rgba(255, 255, 255, 0.72); transition: transform 0.22s ease, filter 0.22s ease; }
.hh-btn-gold:hover { transform: translateY(-1px); filter: brightness(1.04); }
.hh-btn-outline { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 11px 18px; border-radius: 8px; border: 1px solid rgba(243, 217, 139, 0.34); color: #f3d98b !important; font-size: 12px; font-weight: 700; transition: background-color 0.2s, border-color 0.2s; }
.hh-btn-outline:hover { background: rgba(243, 217, 139, 0.09); border-color: rgba(243, 217, 139, 0.7); }
.hh-full { width: 100%; }
.hh-drawer-cart-body { display: flex; flex-direction: column; flex: 1; min-height: 0; }
.hh-cart-empty { margin: auto; padding: 36px 24px; text-align: center; touch-action: none; }
.hh-cart-empty-ring { width: 64px; height: 64px; margin: 0 auto 16px; border-radius: 50%; border: 1px solid rgba(243, 217, 139, 0.32); background: radial-gradient(circle, rgba(217, 161, 59, 0.2), rgba(7, 15, 29, 0.4)); color: #e7b95c; display: grid; place-items: center; }
.hh-cart-empty-title { margin: 0; font-size: 15px; font-weight: 900; color: #faf7ef; }
.hh-cart-empty-sub { margin: 8px 0 22px; font-size: 12px; line-height: 1.95; color: rgba(250, 247, 239, 0.68); }
.hh-cart-empty-actions { display: grid; gap: 10px; }
.hh-cart-list { flex: 1; overflow-y: auto; overscroll-behavior: contain; -webkit-overflow-scrolling: touch; touch-action: pan-y; list-style: none; margin: 0; padding: 16px 18px; display: flex; flex-direction: column; gap: 12px; }
.hh-cart-item { display: flex; align-items: center; gap: 12px; padding: 11px; border-radius: 9px; border: 1px solid rgba(243, 217, 139, 0.14); background: rgba(7, 15, 29, 0.48); }
.hh-cart-thumb { width: 60px; height: 60px; border-radius: 7px; overflow: hidden; background: #183250; border: 1px solid rgba(243, 217, 139, 0.15); flex-shrink: 0; }
.hh-cart-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
.hh-cart-meta { flex: 1; min-width: 0; }
.hh-cart-title { display: block; font-size: 12.5px; font-weight: 800; color: #faf7ef; line-height: 1.5; }
.hh-cart-price-row { display: flex; align-items: center; gap: 6px; margin-top: 4px; font-size: 12px; font-weight: 700; color: #f3d98b; }
.hh-cart-qty { opacity: 0.72; font-size: 11px; }
.hh-cart-remove { width: 30px; height: 30px; border-radius: 50%; color: rgba(250, 247, 239, 0.5); display: grid; place-items: center; flex-shrink: 0; transition: color 0.2s, background-color 0.2s; }
.hh-cart-remove:hover { color: #fca5a5; background: rgba(239, 68, 68, 0.15); }
.hh-cart-foot { padding: 16px 20px 20px; border-top: 1px solid rgba(243, 217, 139, 0.16); background: rgba(7, 15, 29, 0.62); touch-action: none; flex-shrink: 0; }
.hh-cart-total { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; font-size: 12.5px; color: rgba(250, 247, 239, 0.78); }
.hh-cart-total strong { font-size: 16px; font-weight: 900; color: #f3d98b; }
.hh-cart-foot-btns { display: grid; gap: 8px; }
.hh-mob-body { flex: 1; min-height: 0; overflow-y: auto; overscroll-behavior: contain; -webkit-overflow-scrolling: touch; touch-action: pan-y; padding: 16px 18px; display: flex; flex-direction: column; gap: 7px; }
.hh-drawer .hh-mob-link { display: flex; flex-shrink: 0; align-items: center; justify-content: space-between; gap: 8px; width: 100%; min-height: 44px; padding: 10px 14px; border-radius: 8px; font-size: .9375rem; line-height: 1.5; font-weight: 700; color: rgba(250, 247, 239, 0.92); border: 1px solid rgba(255, 255, 255, 0.09); background: rgba(255, 255, 255, 0.025); text-align: right; transition: border-color 0.2s, background-color 0.2s, color 0.2s; }
.hh-drawer .hh-mob-link:is(.is-active, :hover) { color: #f3d98b; border-color: rgba(217, 161, 59, 0.35); background: rgba(217, 161, 59, 0.09); }
.hh-drawer .hh-mob-link.is-gem { color: #f3d98b; }
.hh-drawer button.hh-mob-link { border-color: rgba(243, 217, 139, 0.55); background: rgba(217, 161, 59, 0.075); color: #f8ead0; }
.hh-drawer button.hh-mob-link:is(:hover, [aria-expanded="true"]) { border-color: rgba(243, 217, 139, 0.86); background: rgba(217, 161, 59, 0.17); }
.hh-mob-sub { display: none; flex-direction: column; gap: 4px; padding: 8px 12px 8px 4px; margin: 4px 10px 6px 0; border-right: 1.5px solid rgba(217, 161, 59, 0.38); }
.hh-mob-acc.is-open .hh-mob-sub { display: flex; }
.hh-mob-acc.is-open .hh-caret { transform: rotate(180deg); color: #e7b95c; }
.hh-mob-sub a { display: flex; align-items: center; justify-content: space-between; padding: 9px 10px; border-radius: 6px; font-size: .875rem; font-weight: 600; color: rgba(250, 247, 239, 0.86); }
.hh-mob-sub a:hover { background: rgba(217, 161, 59, 0.1); color: #f3d98b; }
.hh-mob-foot { padding: 16px 18px 20px; border-top: 1px solid rgba(243, 217, 139, 0.15); background: rgba(7, 15, 29, 0.58); display: grid; gap: 9px; touch-action: none; flex-shrink: 0; }
.hh-mob-social { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 2px; padding-top: 11px; border-top: 1px solid rgba(243, 217, 139, 0.13); }
.hh-mob-social-cap { font-size: 11.5px; font-weight: 700; color: rgba(250, 247, 239, 0.7); }
.hh-mob-social-links { display: flex; align-items: center; gap: 8px; }
.hh-drawer a.hh-social-dot { width: 38px; height: 38px; border-radius: 50%; border: 1px solid rgba(243, 217, 139, 0.3); background: rgba(217, 161, 59, 0.1); color: #f3d98b; display: inline-grid; place-items: center; transition: border-color 0.2s, background-color 0.2s, transform 0.2s; }
.hh-drawer a.hh-social-dot:hover { border-color: #e7b95c; background: rgba(217, 161, 59, 0.22); transform: translateY(-2px); }
.hh-drawer a.hh-social-dot svg { display: block; }
@media (max-width: 499px) {
  #hh-cart-drawer .hh-cart-list { padding-inline: 12px; }
  #hh-cart-drawer .hh-cart-item { display: grid; grid-template-columns: 48px minmax(0, 1fr) 30px; grid-template-areas: "photo title remove" "photo price price"; gap: 3px 8px; padding: 10px; }
  #hh-cart-drawer .hh-cart-thumb { grid-area: photo; width: 48px; height: 48px; }
  #hh-cart-drawer .hh-cart-meta { display: contents; }
  #hh-cart-drawer .hh-cart-title { grid-area: title; min-width: 0; overflow-wrap: anywhere; }
  #hh-cart-drawer .hh-cart-remove { grid-area: remove; }
  #hh-cart-drawer .hh-cart-price-row { grid-area: price; min-width: 0; margin: 0; }
  #hh-cart-drawer .hh-cart-price-row, #hh-cart-drawer .hh-cart-total { flex-wrap: wrap; gap: 3px 6px; }
  #hh-cart-drawer .hh-cart-price { max-width: 100%; overflow-wrap: anywhere; }
  #hh-mob-drawer .hh-mob-social { flex-wrap: wrap; row-gap: 6px; }
}
body.admin-bar .hh-drawer, body.admin-bar .hh-search-modal { top: 32px; }
@media screen and (max-width: 782px) {
  body.admin-bar .hh-drawer, body.admin-bar .hh-search-modal { top: 46px; }
}
.hh-search-modal {
  position: fixed; inset: 0; z-index: 10030; display: flex; align-items: flex-start; justify-content: center;
  padding: min(12vh, 96px) 16px 24px; background: rgba(4, 10, 22, 0.78);
  backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
  opacity: 0; visibility: hidden; overscroll-behavior: contain; transition: opacity 0.25s ease, visibility 0.25s ease;
  font-family: "IRANSans", "Vazirmatn", "Segoe UI", Tahoma, sans-serif; direction: rtl; text-align: right;
}
.hh-search-modal.is-open { opacity: 1; visibility: visible; }
.hh-search-box { width: min(640px, 100%); border-radius: 13px; border: 1px solid rgba(243, 217, 139, 0.28); background: linear-gradient(165deg, #091326 0%, #10243e 100%); box-shadow: 0 32px 84px rgba(0, 0, 0, 0.7), inset 0 1px 0 rgba(255, 255, 255, 0.08); overflow: hidden; transform: translateY(-10px) scale(0.99); transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1); }
.hh-search-modal.is-open .hh-search-box { transform: translateY(0) scale(1); }
.hh-search-form { display: flex; align-items: center; gap: 12px; padding: 15px 18px; border-bottom: 1px solid rgba(243, 217, 139, 0.15); color: #f3d98b; touch-action: none; }
.hh-search-input { flex: 1; min-width: 0; background: transparent; border: 0; outline: none; color: #faf7ef; font: inherit; font-size: 16px; font-weight: 700; }
.hh-search-input::placeholder { color: rgba(250, 247, 239, 0.42); font-weight: 500; }
.hh-search-results { max-height: 360px; overflow-y: auto; overscroll-behavior: contain; -webkit-overflow-scrolling: touch; touch-action: pan-y; padding: 16px 18px 18px; }
.hh-search-hint { margin: 0; font-size: 13px; color: rgba(250, 247, 239, 0.62); line-height: 1.8; }
.hh-search-chips { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 12px; }
.hh-search-modal button.hh-search-chip { padding: 6px 13px; border-radius: 8px; border: 1px solid rgba(243, 217, 139, 0.22); background: rgba(255, 255, 255, 0.035); color: #f8ead0; font: inherit; font-size: .8125rem; font-weight: 700; cursor: pointer; transition: border-color .2s, background-color .2s, color .2s; }
.hh-search-modal button.hh-search-chip:is(:hover, :focus-visible) { border-color: #d9a13b; background: rgba(217, 161, 59, 0.14); color: #f3d98b; }
.hh-search-list { display: grid; gap: 8px; list-style: none; margin: 0; padding: 0; }
.hh-search-item a { display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 8px; border: 1px solid rgba(243, 217, 139, 0.12); background: rgba(7, 15, 29, 0.46); text-decoration: none; transition: border-color 0.2s, background-color 0.2s; }
.hh-search-item a:hover { border-color: rgba(217, 161, 59, 0.52); background: rgba(217, 161, 59, 0.1); }
.hh-search-thumb { width: 48px; height: 48px; border-radius: 6px; object-fit: cover; background: #183250; flex-shrink: 0; }
.hh-search-title { display: block; font-size: 15px; font-weight: 800; color: #faf7ef; }
.hh-search-en { display: inline-block; margin: 0 8px; font-size: 12px; font-weight: 700; color: rgba(250, 247, 239, 0.6); }
.hh-search-price { display: block; font-size: 13px; font-weight: 700; color: #f3d98b; margin-top: 2px; }
@media (prefers-reduced-motion: reduce) {
  .higer-header *, .higer-header *::before, .higer-header *::after,
  .hh-drawer, .hh-drawer *, .hh-backdrop, .hh-search-modal, .hh-search-modal * { transition: none !important; animation: none !important; }
}
</style>
<script id="higer-header-script">
(function () {
  if (window.__higerHeaderInit) return;
  window.__higerHeaderInit = true;
  function boot() {
    var header = document.querySelector(".higer-header");
    if (!header) return;
    var docEl = document.documentElement;
    var body = document.body;
    var threshold = <?php echo (int) $threshold; ?>;
    var mq = window.matchMedia("(min-width: <?php echo (int) $bp; ?>px)");
    /* نسخه ۲.۳: فقط data-is-home. کلاس body.home برگهٔ نوشته‌ها را هم شفاف می‌کرد. */
    var isHome = header.getAttribute("data-is-home") === "1";
    if (!header.querySelector(".higer-glass")) {
      var glass = document.createElement("div");
      glass.className = "higer-glass";
      header.insertBefore(glass, header.firstChild);
    }
    /* نسخه ۲.۳: خروج از کانتینر المنتور تا transform آن، fixed را نشکند */
    var spacer = header.nextElementSibling;
    if (!body.classList.contains("elementor-editor-active") && header.parentNode !== body) {
      body.insertBefore(header, body.firstChild);
      if (spacer && spacer.classList.contains("hh-header-space")) body.insertBefore(spacer, header.nextSibling);
    }
    ["hh-backdrop", "hh-cart-drawer", "hh-mob-drawer", "hh-search-modal"].forEach(function (id) {
      var el = document.getElementById(id);
      if (el && el.parentNode !== body) body.appendChild(el);
    });
    function applyMode() {
      if (body.classList.contains("elementor-editor-active")) return;
      body.classList.toggle("higer-overlay", isHome && mq.matches);
    }
    function checkScroll() {
      header.classList.toggle("is-scrolled", window.scrollY > threshold);
    }
    applyMode();
    checkScroll();
    window.addEventListener("scroll", checkScroll, { passive: true });
    window.addEventListener("resize", applyMode);
    window.addEventListener("load", applyMode);
    if (mq.addEventListener) mq.addEventListener("change", applyMode);
    var megaClosers = [];
    var desktop = window.matchMedia("(min-width: 1024px)");
    header.querySelectorAll("[data-has-mega]").forEach(function (item) {
      var toggle = item.querySelector("[data-hh-mega-toggle]");
      var panel = item.querySelector(".hh-mega");
      if (!toggle || !panel) return;
      var timer = null;
      var pinned = false;
      function setOpen(open) {
        clearTimeout(timer);
        item.classList.toggle("is-open", open);
        toggle.setAttribute("aria-expanded", String(open));
        panel.toggleAttribute("inert", !open);
        panel.setAttribute("aria-hidden", String(!open));
      }
      function close(restore) {
        if (restore && panel.contains(document.activeElement)) toggle.focus({ preventScroll: true });
        pinned = false;
        setOpen(false);
      }
      megaClosers.push(close);
      item.addEventListener("pointerenter", function (e) {
        if (e.pointerType === "mouse" && desktop.matches) setOpen(true);
      });
      item.addEventListener("pointerleave", function (e) {
        if (e.pointerType !== "mouse" || pinned || panel.contains(document.activeElement)) return;
        clearTimeout(timer);
        timer = setTimeout(function () { close(false); }, 180);
      });
      item.addEventListener("focusout", function (e) {
        if (e.relatedTarget && !item.contains(e.relatedTarget)) close(false);
      });
      toggle.addEventListener("click", function () {
        /* Clicking a menu already opened by hover pins it open. */
        if (pinned) close(true);
        else { pinned = true; setOpen(true); }
      });
      item.addEventListener("keydown", function (e) {
        if (e.key !== "Escape" || !item.classList.contains("is-open")) return;
        e.preventDefault();
        e.stopPropagation();
        close(true);
        toggle.focus({ preventScroll: true });
      });
      document.addEventListener("click", function (e) {
        if (!item.contains(e.target)) close(true);
      });
      if (desktop.addEventListener) desktop.addEventListener("change", function () { if (!desktop.matches) close(false); });
    });
    header.classList.add("hh-ready");
    var backdrop = document.getElementById("hh-backdrop");
    var cartDrawer = document.getElementById("hh-cart-drawer");
    var mobDrawer = document.getElementById("hh-mob-drawer");
    var searchModal = document.getElementById("hh-search-modal");
    var searchInput = document.getElementById("hh-search-input");
    var triggers = header.querySelectorAll("[data-hh-open]");
    var activePanel = null;
    var returnFocus = null;
    var panelOpen = false;
    var lastTouchY = 0;
    var searchPushed = false;
    function pushSearchHistory() {
      try {
        history.pushState(Object.assign({}, history.state, { higerSearchModal: true }), "");
        searchPushed = true;
      } catch (e) { /* The search stays usable in embedded previews. */ }
    }
    function closeSearchModal() {
      closePanel();
      if (searchPushed && window.history && history.back) {
        searchPushed = false;
        history.back();
      }
    }
    function findScrollBox(target) {
      if (!target || !target.closest) return null;
      return target.closest("[data-hh-scroll], .hh-mob-body, .hh-cart-list, .hh-search-results");
    }
    document.addEventListener("touchstart", function (e) {
      if (!panelOpen || !e.touches || !e.touches.length) return;
      lastTouchY = e.touches[0].clientY;
    }, { passive: true });
    document.addEventListener("touchmove", function (e) {
      if (!panelOpen || !e.touches || !e.touches.length) return;
      var box = findScrollBox(e.target);
      if (!box || box.scrollHeight <= box.clientHeight + 1) { if (e.cancelable) e.preventDefault(); return; }
      var y = e.touches[0].clientY;
      var dy = lastTouchY - y;
      lastTouchY = y;
      var atTop = box.scrollTop <= 0;
      var atBottom = box.scrollTop + box.clientHeight >= box.scrollHeight - 1;
      if ((dy < 0 && atTop) || (dy > 0 && atBottom)) { if (e.cancelable) e.preventDefault(); }
    }, { passive: false });
    document.addEventListener("wheel", function (e) {
      if (!panelOpen) return;
      var box = findScrollBox(e.target);
      if (!box || box.scrollHeight <= box.clientHeight + 1) { if (e.cancelable) e.preventDefault(); return; }
      var atTop = box.scrollTop <= 0;
      var atBottom = box.scrollTop + box.clientHeight >= box.scrollHeight - 1;
      if ((e.deltaY < 0 && atTop) || (e.deltaY > 0 && atBottom)) { if (e.cancelable) e.preventDefault(); }
    }, { passive: false });
    function lockPageScroll(lock) {
      panelOpen = lock;
      docEl.classList.toggle("hh-scroll-lock", lock);
      body.classList.toggle("hh-scroll-lock", lock);
    }
    function syncTriggers() {
      triggers.forEach(function (btn) {
        btn.setAttribute("aria-expanded", String(!!activePanel && btn.getAttribute("aria-controls") === activePanel.id));
      });
    }
    function closePanel(restore) {
      if (!activePanel) return;
      var panel = activePanel;
      activePanel = null;
      if (backdrop) backdrop.classList.remove("is-open");
      lockPageScroll(false);
      syncTriggers();
      if (restore !== false && returnFocus && returnFocus.isConnected && returnFocus.getClientRects().length) {
        returnFocus.focus({ preventScroll: true });
      }
      if (panel.contains(document.activeElement)) document.activeElement.blur();
      panel.setAttribute("inert", "");
      panel.setAttribute("aria-hidden", "true");
      panel.classList.remove("is-open");
      returnFocus = null;
    }
    function openPanel(el, trigger) {
      if (!el || activePanel === el) return;
      closePanel(false);
      megaClosers.forEach(function (close) { close(false); });
      returnFocus = trigger || header.querySelector('[aria-controls="' + el.id + '"]');
      activePanel = el;
      el.removeAttribute("inert");
      el.removeAttribute("aria-hidden");
      el.classList.add("is-open");
      if (backdrop) backdrop.classList.toggle("is-open", el !== searchModal);
      lockPageScroll(true);
      syncTriggers();
      var first = el === searchModal ? searchInput : el.querySelector("[data-hh-close]");
      if (first) first.focus({ preventScroll: true });
      if (!el.contains(document.activeElement)) el.focus({ preventScroll: true });
    }
    function openSearch(trigger) {
      if (!searchModal || activePanel === searchModal) return;
      openPanel(searchModal, trigger);
      pushSearchHistory();
    }
    triggers.forEach(function (btn) {
      btn.addEventListener("click", function () {
        var t = btn.getAttribute("data-hh-open");
        if (t === "cart") openPanel(cartDrawer, btn);
        else if (t === "mob") openPanel(mobDrawer, btn);
        else if (t === "search") openSearch(btn);
      });
    });
    [mobDrawer, cartDrawer, searchModal].filter(Boolean).forEach(function (panel) {
      panel.querySelectorAll("[data-hh-close]").forEach(function (btn) {
        btn.addEventListener("click", function () {
          if (panel === searchModal) closeSearchModal();
          else closePanel();
        });
      });
    });
    [mobDrawer, cartDrawer].filter(Boolean).forEach(function (panel) {
      panel.addEventListener("click", function (e) {
        if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        var link = e.target.closest && e.target.closest("a[href]");
        if (link && link.hash && !link.target && link.origin === location.origin &&
            link.pathname === location.pathname && link.search === location.search) closePanel();
      });
    });
    if (backdrop) backdrop.addEventListener("click", function () { closePanel(); });
    if (searchModal) searchModal.addEventListener("click", function (e) { if (e.target === searchModal) closeSearchModal(); });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") {
        if (activePanel && activePanel === searchModal) closeSearchModal();
        else if (activePanel) closePanel();
        else megaClosers.forEach(function (close) { close(true); });
      }
      if (e.key === "Tab" && activePanel) {
        var items = Array.from(activePanel.querySelectorAll("a[href], button:not([disabled]), input:not([type=hidden]):not([disabled]), [tabindex='0']"))
          .filter(function (el) { return el.getClientRects().length && el.tabIndex >= 0; });
        var index = items.indexOf(document.activeElement);
        if (!items.length || index < 0 || (e.shiftKey ? index === 0 : index === items.length - 1)) {
          e.preventDefault();
          (items[e.shiftKey ? items.length - 1 : 0] || activePanel).focus();
        }
      }
    });
    window.addEventListener("popstate", function () { if (searchPushed) { searchPushed = false; closePanel(); } });
    if (mobDrawer) {
      mobDrawer.querySelectorAll("[data-hh-mob-acc]").forEach(function (btn) {
        btn.addEventListener("click", function () {
          var wrap = btn.closest(".hh-mob-acc");
          if (wrap) btn.setAttribute("aria-expanded", String(wrap.classList.toggle("is-open")));
        });
      });
      if (desktop.addEventListener) desktop.addEventListener("change", function () {
        if (desktop.matches && activePanel === mobDrawer) closePanel(false);
      });
    }
    [header, mobDrawer].filter(Boolean).forEach(function (root) {
      root.querySelectorAll("[data-hh-logo]").forEach(function (img) {
        function fallback() {
          img.hidden = true;
          if (img.nextElementSibling) img.nextElementSibling.hidden = false;
        }
        img.addEventListener("error", fallback, { once: true });
        if (img.complete && !img.naturalWidth) fallback();
      });
    });
    if (<?php echo $open_add; ?> && window.jQuery) {
      window.jQuery(document.body).on("added_to_cart", function () {
        if (!searchModal || activePanel !== searchModal) openPanel(cartDrawer);
      });
    }
    var resultsBox = document.getElementById("hh-search-results");
    var SEARCH_INDEX = <?php echo wp_json_encode( $search_index, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?>;
    var defaultHTML = resultsBox ? resultsBox.innerHTML : "";
    var timer = null;
    function faDigits(s) { return String(s).replace(/[0-9]/g, function (d) { return "۰۱۲۳۴۵۶۷۸۹"[d]; }); }
    function hhEl(tag, className, text) {
      var node = document.createElement(tag);
      if (className) node.className = className;
      if (text !== undefined && text !== null) node.textContent = text;
      return node;
    }
    function hhSafeUrl(url) {
      try {
        if (!url) return "";
        var parsed = new URL(String(url), document.baseURI);
        return (parsed.protocol === "https:" || parsed.protocol === "http:") ? parsed.href : "";
      } catch (error) { return ""; }
    }
    function hhShow(node) {
      while (resultsBox.firstChild) resultsBox.removeChild(resultsBox.firstChild);
      resultsBox.appendChild(node);
    }
    var HH_STOP = { "تشک": 1, "هیگر": 1, "مدل": 1, "higer": 1, "mattress": 1, "model": 1 };
    function normText(s) {
      return String(s == null ? "" : s)
        .replace(/[۰-۹]/g, function (d) { return String("۰۱۲۳۴۵۶۷۸۹".indexOf(d)); })
        .replace(/[٠-٩]/g, function (d) { return String("٠١٢٣٤٥٦٧٨٩".indexOf(d)); })
        .replace(/[يى]/g, "ی").replace(/ك/g, "ک").replace(/[آأإ]/g, "ا")
        .replace(/[\u064B-\u0652\u0640]/g, "").replace(/×/g, "x").toLowerCase()
        .replace(/[^0-9a-z\u0600-\u06FF]+/g, " ").trim();
    }
    function hhWords(text) { var n = normText(text); return n ? n.split(" ") : []; }
    function hhPrepare(index) {
      return (index || []).map(function (p, order) {
        return { p: p, order: order, keys: hhWords(p.keys || p.name).filter(function (w) { return !HH_STOP[w]; }), extra: hhWords(p.blob) };
      });
    }
    function hhTokenScore(entry, token) {
      var best = 0, i, w;
      for (i = 0; i < entry.keys.length; i++) {
        w = entry.keys[i];
        if (w === token) return 100;
        if (w.indexOf(token) === 0) best = Math.max(best, 80);
        else if (token.length >= 3 && w.indexOf(token) > 0) best = Math.max(best, 50);
      }
      if (best || token.length < 2) return best;
      for (i = 0; i < entry.extra.length; i++) {
        w = entry.extra[i];
        if (w === token) return 30;
        if (w.indexOf(token) === 0) best = Math.max(best, 20);
        else if (token.length >= 3 && w.indexOf(token) > 0) best = Math.max(best, 10);
      }
      return best;
    }
    function hhSearch(prepared, query, limit) {
      var all = hhWords(query);
      var tokens = all.filter(function (w) { return !HH_STOP[w]; });
      if (!tokens.length) tokens = all;
      if (!tokens.length) return [];
      var hits = [];
      prepared.forEach(function (entry) {
        var total = 0, weakest = 1000;
        var ok = tokens.every(function (token) {
          var sc = hhTokenScore(entry, token);
          total += sc;
          if (sc < weakest) weakest = sc;
          return sc > 0;
        });
        if (ok) hits.push({ p: entry.p, order: entry.order, score: total / tokens.length, byName: weakest >= 50 });
      });
      var named = hits.filter(function (h) { return h.byName; });
      var list = named.length ? named : hits;
      list.sort(function (a, b) { return b.score - a.score || a.order - b.order; });
      return list.slice(0, limit || 6).map(function (h) { return h.p; });
    }
    var SEARCH_READY = hhPrepare(SEARCH_INDEX);
    try {
      var carried = new URLSearchParams(window.location.search).get("s");
      if (carried && searchInput && !searchInput.value) searchInput.value = carried;
    } catch (e) {}
    function faMoneyText(n) {
      var v = Math.round(Number(n) || 0);
      return v ? faDigits(v.toLocaleString("en-US")) + " تومان" : "";
    }
    function renderResults(list) {
      var ul = hhEl("ul", "hh-search-list");
      list.forEach(function (p) {
        var href = hhSafeUrl(p && p.url);
        if (!href) return;
        var li = hhEl("li", "hh-search-item");
        var link = hhEl("a");
        link.href = href;
        var src = p.image ? hhSafeUrl(p.image) : "";
        if (src) {
          var img = hhEl("img", "hh-search-thumb");
          img.src = src; img.alt = ""; img.loading = "lazy"; img.width = 48; img.height = 48;
          link.appendChild(img);
        }
        var box = hhEl("div");
        var title = hhEl("span", "hh-search-title", p.label || p.name);
        if (p.label && p.label !== p.name) {
          var en = hhEl("span", "hh-search-en", p.name);
          en.dir = "ltr";
          title.appendChild(en);
        }
        box.appendChild(title);
        var price = faMoneyText(p.price);
        var meta = [p.category || "", price ? "از " + price : ""].filter(Boolean).join(" · ");
        if (meta) box.appendChild(hhEl("span", "hh-search-price", meta));
        link.appendChild(box);
        li.appendChild(link);
        ul.appendChild(li);
      });
      hhShow(ul);
    }
    function runSearch(q) {
      if (!resultsBox) return;
      q = (q || "").trim();
      if (!q) { resultsBox.innerHTML = defaultHTML; bindChips(); return; }
      var list = hhSearch(SEARCH_READY, q, 6);
      if (!list.length) { hhShow(hhEl("p", "hh-search-hint", "مدلی با «" + q + "» پیدا نشد. با Enter همه‌ی نتایج سایت را ببینید.")); return; }
      renderResults(list);
    }
    function bindChips() {
      if (!resultsBox || !searchInput) return;
      resultsBox.querySelectorAll("[data-hh-chip]").forEach(function (chip) {
        chip.addEventListener("click", function () {
          searchInput.value = chip.getAttribute("data-hh-chip");
          searchInput.focus();
          runSearch(searchInput.value);
        });
      });
    }
    bindChips();
    if (resultsBox) {
      resultsBox.addEventListener("click", function (e) {
        if (e.target.closest && e.target.closest("a") && searchPushed && history.replaceState) {
          searchPushed = false;
          history.replaceState({ higerSearchModal: false }, "");
        }
      });
    }
    if (searchInput) {
      searchInput.addEventListener("input", function () {
        clearTimeout(timer);
        timer = setTimeout(function () { runSearch(searchInput.value); }, 60);
      });
    }
  }
  if (document.readyState === "loading") document.addEventListener("DOMContentLoaded", boot);
  else boot();
})();
</script>
		<?php
		return (string) ob_get_clean();
	}
}
/* ============================================================
   بخش ۴ — خروجی HTML هدر و ثبت شورت‌کد [higer_header]
   ============================================================ */
if ( ! function_exists( 'higer_header_render' ) ) {
	function higer_header_render() {
		static $rendered = false;
		if ( $rendered ) {
			return '';
		}
		$rendered = true;
		$cfg      = higer_header_config();
		$logo_src = higer_header_logo_src( $cfg );
		/* نسخه ۲.۳: فقط صفحهٔ اصلی واقعی. is_home() برگهٔ نوشته‌ها را هم شفاف می‌کرد. */
		$is_home  = function_exists( 'is_front_page' ) && is_front_page();
		$beh      = $cfg['behavior'];
		ob_start();
		echo higer_header_assets( $cfg ); // phpcs:ignore
		?>
<header class="higer-header" role="banner" data-is-home="<?php echo $is_home ? '1' : '0'; ?>">
	<div class="higer-glass" aria-hidden="true"></div>
	<div class="hh-bar">
		<button type="button" class="hh-burger" data-hh-open="mob" aria-controls="hh-mob-drawer" aria-expanded="false" aria-haspopup="dialog" aria-label="باز کردن منو">
			<?php echo higer_header_icon( 'menu', 20 ); // phpcs:ignore ?>
		</button>
		<div class="hh-brand-zone">
			<a href="<?php echo esc_url( $cfg['brand']['home_url'] ); ?>" class="hh-brand" aria-label="<?php echo esc_attr( $cfg['brand']['name'] ); ?>">
				<?php if ( $logo_src ) : ?>
					<img class="hh-logo-img" src="<?php echo esc_url( $logo_src ); ?>" alt="<?php echo esc_attr( $cfg['brand']['name'] ); ?>" decoding="async" data-hh-logo>
					<span class="hh-crest-fallback"<?php echo empty( $cfg['brand']['show_text_with_logo'] ) ? ' hidden' : ''; ?>>
						<span class="hh-crest-mark">H</span>
						<span class="hh-crest-text">
							<b><?php echo esc_html( $cfg['brand']['name'] ); ?></b>
							<small><?php echo esc_html( $cfg['brand']['en_name'] ); ?></small>
						</span>
					</span>
				<?php else : ?>
					<span class="hh-crest-fallback">
						<span class="hh-crest-mark">H</span>
						<span class="hh-crest-text">
							<b><?php echo esc_html( $cfg['brand']['name'] ); ?></b>
							<small><?php echo esc_html( $cfg['brand']['en_name'] ); ?></small>
						</span>
					</span>
				<?php endif; ?>
			</a>
			<?php if ( ! empty( $cfg['brand']['heritage'] ) ) : ?>
				<span class="hh-heritage"><?php echo esc_html( $cfg['brand']['heritage'] ); ?></span>
			<?php endif; ?>
		</div>
		<nav class="hh-nav" aria-label="منوی اصلی تشک هیگر">
			<ul class="hh-nav-list">
				<?php foreach ( $cfg['nav'] as $nav_index => $item ) :
					$has_mega = ! empty( $item['mega'] );
					$active   = higer_header_is_active( $item['key'] );
					$current  = $active && ( 'shop' !== $item['key'] || ( function_exists( 'is_shop' ) && is_shop() ) );
					$cls      = 'hh-nav-link' . ( $active ? ' is-active' : '' ) . ( ! empty( $item['gem'] ) ? ' is-gem' : '' );
					$mega_id  = 'hh-mega-nav-' . $nav_index;
					?>
					<li class="hh-nav-item<?php echo $has_mega ? ' hh-mega-anchor' : ''; ?>"<?php echo $has_mega ? ' data-has-mega="1"' : ''; ?>>
						<?php if ( $has_mega ) : ?><div class="hh-product-tab<?php echo $active ? ' is-current' : ''; ?>"><?php endif; ?>
						<a href="<?php echo esc_url( $item['url'] ); ?>" class="<?php echo esc_attr( $cls ); ?>"<?php echo $current ? ' aria-current="page"' : ''; ?>>
							<?php if ( ! empty( $item['gem'] ) ) : ?>
								<span class="hh-gem-ico"><?php echo higer_header_icon( 'gem', 13 ); // phpcs:ignore ?></span>
							<?php endif; ?>
							<span><?php echo esc_html( $item['label'] ); ?></span>
						</a>
						<?php if ( $has_mega ) : ?>
								<button type="button" class="hh-mega-trigger" data-hh-mega-toggle aria-label="دسته‌بندی محصولات" aria-expanded="false" aria-controls="<?php echo esc_attr( $mega_id ); ?>">
									<span class="hh-caret"><?php echo higer_header_icon( 'chevron', 16 ); // phpcs:ignore ?></span>
								</button>
							</div>
							<div class="hh-mega" id="<?php echo esc_attr( $mega_id ); ?>" role="region" aria-label="مجموعه محصولات تشک هیگر" aria-hidden="true" inert>
								<div class="hh-mega-scroll">
								<div class="hh-mega-layout">
									<div>
										<div class="hh-mega-eyebrow">
											<span>چهار ساختار مهندسی هسته تشک</span>
											<a href="<?php echo esc_url( $cfg['urls']['shop'] ); ?>" class="hh-mega-viewall">
												<span>همه محصولات فروشگاه</span>
												<?php echo higer_header_icon( 'arrow-l', 13 ); // phpcs:ignore ?>
											</a>
										</div>
										<div class="hh-mega-cores">
											<?php foreach ( $cfg['mega_cores'] as $core ) : ?>
												<a href="<?php echo esc_url( $core['url'] ); ?>" class="hh-core-card">
													<div class="hh-core-head">
														<?php echo higer_header_core_svg( $core['key'] ); // phpcs:ignore ?>
														<span class="hh-core-num"><?php echo esc_html( $core['num'] ); ?></span>
													</div>
													<div>
														<span class="hh-core-title"><?php echo esc_html( $core['title'] ); ?></span>
														<span class="hh-core-en"><?php echo esc_html( $core['en'] ); ?></span>
													</div>
													<span class="hh-core-models"><?php echo esc_html( $core['models'] ); ?></span>
												</a>
											<?php endforeach; ?>
										</div>
									</div>
									<div class="hh-mega-col-mid">
										<div class="hh-mega-eyebrow"><span>کالای خواب مکمل</span></div>
										<div class="hh-side-list">
											<?php foreach ( $cfg['mega_side'] as $acc ) : ?>
												<a href="<?php echo esc_url( $acc['url'] ); ?>" class="hh-side-item">
													<strong><?php echo esc_html( $acc['title'] ); ?></strong>
													<span><?php echo esc_html( $acc['sub'] ); ?></span>
												</a>
											<?php endforeach; ?>
										</div>
									</div>
									<div class="hh-mega-concierge">
										<div>
											<span class="hh-concierge-badge">
												<?php echo higer_header_icon( 'moon', 12 ); // phpcs:ignore ?>
												<span>تشک‌سنج هوشمند هیگر</span>
											</span>
											<h4>کدام تشک دقیقاً مناسب آناتومی بدن شماست؟</h4>
											<p>با پاسخ به ۵ پرسش کوتاه درباره وزن، قد و حالت خواب، مناسب‌ترین مدل‌ها از میان تولیدات هیگر پیشنهاد می‌شوند.</p>
										</div>
										<a href="<?php echo esc_url( $cfg['urls']['finder'] ); ?>" class="hh-btn-gold hh-full">
											<span>شروع تشک‌سنج هوشمند</span>
											<?php echo higer_header_icon( 'arrow-l', 14 ); // phpcs:ignore ?>
										</a>
									</div>
								</div>
								</div>
							</div>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<div class="hh-actions">
			<?php if ( ! empty( $beh['show_phone'] ) ) : ?>
				<a href="<?php echo esc_url( $cfg['store']['tel'] ); ?>" class="hh-tel-link" aria-label="تماس مستقیم با مشاور فروش هیگر">
					<span class="hh-tel-ring"><?php echo higer_header_icon( 'phone', 13 ); // phpcs:ignore ?></span>
					<span class="hh-tel-num"><?php echo esc_html( $cfg['store']['phone'] ); ?></span>
				</a>
				<span class="hh-sep" aria-hidden="true"></span>
			<?php endif; ?>
			<div class="hh-capsule">
				<?php if ( ! empty( $beh['show_search'] ) ) : ?>
					<button type="button" class="hh-cap-btn" data-hh-open="search" aria-controls="hh-search-modal" aria-expanded="false" aria-haspopup="dialog" aria-label="جستجوی محصولات">
						<?php echo higer_header_icon( 'search', 17 ); // phpcs:ignore ?>
					</button>
				<?php endif; ?>
				<?php if ( ! empty( $beh['show_account'] ) ) : ?>
					<a href="<?php echo esc_url( $cfg['urls']['account'] ); ?>" class="hh-cap-btn hh-cap-account" aria-label="حساب کاربری">
						<?php echo higer_header_icon( 'user', 17 ); // phpcs:ignore ?>
					</a>
				<?php endif; ?>
				<?php if ( ! empty( $beh['show_cart'] ) ) : ?>
					<button type="button" class="hh-cart-pill" data-hh-open="cart" aria-controls="hh-cart-drawer" aria-expanded="false" aria-haspopup="dialog" aria-label="سبد خرید">
						<?php echo higer_header_icon( 'bag', 16 ); // phpcs:ignore ?>
						<?php echo higer_header_render_cart_badge(); // phpcs:ignore ?>
					</button>
				<?php endif; ?>
			</div>
		</div>
	</div>
</header>
<div class="hh-header-space" aria-hidden="true"></div>
<div class="hh-backdrop" id="hh-backdrop" aria-hidden="true"></div>
<?php if ( ! empty( $beh['show_cart'] ) ) : ?>
<aside class="hh-drawer hh-drawer-left" id="hh-cart-drawer" role="dialog" aria-modal="true" aria-label="سبد خرید" aria-hidden="true" inert tabindex="-1">
	<div class="hh-drawer-head">
		<p class="hh-drawer-title">
			<?php echo higer_header_icon( 'bag', 17 ); // phpcs:ignore ?>
			<span>سبد خرید شما</span>
		</p>
		<button type="button" class="hh-close-btn" data-hh-close aria-label="بستن سبد خرید">
			<?php echo higer_header_icon( 'close', 16 ); // phpcs:ignore ?>
		</button>
	</div>
	<?php echo higer_header_render_cart_body(); // phpcs:ignore ?>
</aside>
<?php endif; ?>
<aside class="hh-drawer hh-drawer-right" id="hh-mob-drawer" role="dialog" aria-modal="true" aria-label="منوی موبایل" aria-hidden="true" inert tabindex="-1">
	<div class="hh-drawer-head">
		<?php if ( $logo_src ) : ?>
			<a class="hh-drawer-brand" href="<?php echo esc_url( $cfg['brand']['home_url'] ); ?>" aria-label="<?php echo esc_attr( $cfg['brand']['name'] ); ?>">
				<img class="hh-drawer-logo" width="120" height="40" src="<?php echo esc_url( $logo_src ); ?>" alt="<?php echo esc_attr( $cfg['brand']['name'] ); ?>" decoding="async" data-hh-logo>
				<span class="hh-drawer-title" hidden><?php echo esc_html( $cfg['brand']['name'] ); ?></span>
			</a>
		<?php else : ?>
			<p class="hh-drawer-title"><span><?php echo esc_html( $cfg['brand']['name'] ); ?></span></p>
		<?php endif; ?>
		<button type="button" class="hh-close-btn" data-hh-close aria-label="بستن منو">
			<?php echo higer_header_icon( 'close', 16 ); // phpcs:ignore ?>
		</button>
	</div>
	<div class="hh-mob-body" data-hh-scroll>
		<?php foreach ( $cfg['nav'] as $nav_index => $item ) :
			$active = higer_header_is_active( $item['key'] );
			$cls    = 'hh-mob-link' . ( $active ? ' is-active' : '' ) . ( ! empty( $item['gem'] ) ? ' is-gem' : '' );
			$sub_id = 'hh-mob-sub-' . $nav_index;
			if ( ! empty( $item['mega'] ) ) : ?>
				<div class="hh-mob-acc">
					<button type="button" class="<?php echo esc_attr( $cls ); ?>" data-hh-mob-acc aria-expanded="false" aria-controls="<?php echo esc_attr( $sub_id ); ?>">
						<span><?php echo esc_html( $item['label'] ); ?></span>
						<span class="hh-caret"><?php echo higer_header_icon( 'chevron', 16 ); // phpcs:ignore ?></span>
					</button>
					<div class="hh-mob-sub" id="<?php echo esc_attr( $sub_id ); ?>">
						<a href="<?php echo esc_url( $cfg['urls']['shop'] ); ?>"><span>مشاهده همه محصولات فروشگاه</span><?php echo higer_header_icon( 'arrow-l', 13 ); // phpcs:ignore ?></a>
						<?php foreach ( $cfg['mega_cores'] as $core ) : ?>
							<a href="<?php echo esc_url( $core['url'] ); ?>"><span>تشک <?php echo esc_html( $core['title'] ); ?></span></a>
						<?php endforeach; ?>
						<?php foreach ( $cfg['mega_side'] as $acc ) : ?>
							<a href="<?php echo esc_url( $acc['url'] ); ?>"><span><?php echo esc_html( $acc['title'] ); ?></span></a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php else : ?>
				<a href="<?php echo esc_url( $item['url'] ); ?>" class="<?php echo esc_attr( $cls ); ?>">
					<span><?php echo esc_html( $item['label'] ); ?></span>
					<?php if ( ! empty( $item['gem'] ) ) echo higer_header_icon( 'gem', 14 ); // phpcs:ignore ?>
				</a>
			<?php endif;
		endforeach; ?>
	</div>
	<div class="hh-mob-foot">
		<a href="<?php echo esc_url( $cfg['store']['tel'] ); ?>" class="hh-btn-gold hh-full">
			<?php echo higer_header_icon( 'phone', 15 ); // phpcs:ignore ?>
			<span>مشاوره و سفارش <bdi dir="ltr"><?php echo esc_html( $cfg['store']['phone'] ); ?></bdi></span>
		</a>
		<a href="<?php echo esc_url( $cfg['urls']['account'] ); ?>" class="hh-btn-outline hh-full">
			<?php echo higer_header_icon( 'user', 15 ); // phpcs:ignore ?>
			<span>حساب کاربری و پیگیری سفارش</span>
		</a>
		<?php
		$hh_socials = array();
		foreach ( ( isset( $cfg['socials'] ) ? (array) $cfg['socials'] : array() ) as $hh_soc ) {
			if ( ! empty( $hh_soc['url'] ) ) {
				$hh_socials[] = $hh_soc;
			}
		}
		if ( $hh_socials ) : ?>
		<div class="hh-mob-social">
			<span class="hh-mob-social-cap">گفتگو و همراهی با هیگر</span>
			<div class="hh-mob-social-links">
				<?php foreach ( $hh_socials as $hh_soc ) : ?>
					<a class="hh-social-dot" href="<?php echo esc_url( $hh_soc['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $hh_soc['label'] . ' ' . $cfg['brand']['name'] ); ?>" title="<?php echo esc_attr( $hh_soc['label'] ); ?>">
						<?php echo higer_header_icon( $hh_soc['key'], 17 ); // phpcs:ignore ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
		<?php endif; ?>
	</div>
</aside>
<?php if ( ! empty( $beh['show_search'] ) ) : ?>
<div class="hh-search-modal" id="hh-search-modal" role="dialog" aria-modal="true" aria-label="جستجوی محصولات هیگر" aria-hidden="true" inert tabindex="-1">
	<div class="hh-search-box">
		<?php
		$search_target = ! empty( $cfg['urls']['shop'] ) ? $cfg['urls']['shop'] : $cfg['brand']['home_url'];
		?>
		<form class="hh-search-form" role="search" method="get" action="<?php echo esc_url( $search_target ); ?>">
			<?php echo higer_header_icon( 'search', 19 ); // phpcs:ignore ?>
			<input type="hidden" name="post_type" value="product">
			<input type="search" name="s" id="hh-search-input" class="hh-search-input" aria-label="نام، کد، سایز یا جنس تشک" placeholder="نام یا سایز تشک را جستجو کنید" autocomplete="off">
			<button type="button" class="hh-close-btn" data-hh-close aria-label="بستن جستجو">
				<?php echo higer_header_icon( 'close', 15 ); // phpcs:ignore ?>
			</button>
		</form>
		<div class="hh-search-results" id="hh-search-results" data-hh-scroll>
			<p class="hh-search-hint">مدل‌های پرطرفدار تشک و کالای خواب هیگر:</p>
			<div class="hh-search-chips">
				<button type="button" class="hh-search-chip" data-hh-chip="الدورادو">الدورادو سوپرلوکس</button>
				<button type="button" class="hh-search-chip" data-hh-chip="آمستردام">آمستردام</button>
				<button type="button" class="hh-search-chip" data-hh-chip="راینو">راینو طبی</button>
				<button type="button" class="hh-search-chip" data-hh-chip="کوئین">کوئین پلاس</button>
				<button type="button" class="hh-search-chip" data-hh-chip="تاپر">تاپر تشک</button>
				<button type="button" class="hh-search-chip" data-hh-chip="محافظ">محافظ تشک</button>
			</div>
		</div>
	</div>
</div>
<?php endif; ?>
		<?php
		return (string) ob_get_clean();
	}
}
if ( function_exists( 'add_shortcode' ) && ! shortcode_exists( 'higer_header' ) ) {
	add_shortcode( 'higer_header', 'higer_header_render' );
}
if ( function_exists( 'add_action' ) ) {
	add_action( 'wp_body_open', function () {
		$cfg = higer_header_config();
		if ( ! empty( $cfg['behavior']['auto_inject'] ) ) {
			echo higer_header_render(); // phpcs:ignore
		}
	}, 5 );
}
