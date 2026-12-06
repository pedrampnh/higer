/**
 * Higer About — صفحه «درباره ما» تشک هیگر | نسخه بدون بیلد (v1.3 — بازطراحی و رفع ایرادات ظاهری)
 * =====================================================================
 * اسنیپت PHP مستقل برای افزونه WPCode، هم‌خانواده با Home Page.php،
 * Shop Page.php، Single Product Page.php، Contact Us.php و هدر/فوتر اختصاصی هیگر.
 *
 * ─── تغییرات نسخه ۱.۳ (رفع کامل ایرادات ظاهری و فنی) ───
 *  ۱. رفع به‌هم‌ریختگی حروف فارسی (گسستگی حروف چسبان) در کپشن تصویر داستان برند که به دلیل
 *     اعمال letter-spacing لاتین روی متن ترکیبی فارسی-انگلیسی رخ می‌داد.
 *  ۲. بازطراحی کپشن و قاب تصویر داستان برند: رفع تداخل حاشیهٔ طلایی داخلی با باکس کپشن و
 *     جلوگیری از فشرده‌شدن دو ستونی متن روی موبایل + پشتیبان خودکار در صورت عدم بارگذاری تصویر.
 *  ۳. رفع باگ جدا شدن نقطهٔ طلایی خط زمانی (Timeline) از روی خط افقی هنگام هاور روی کارت‌ها در دسکتاپ،
 *     و افزودن ریل عمودی طلایی واقعی برای خط زمانی در موبایل و تبلت.
 *  ۴. اصلاح آیکون واتساپ (رفع مشکل دایرهٔ خالی در سایز کوچک) و حذف آیکون پین تکراری در کارت شوروم.
 *  ۵. یکسان‌سازی کامل دکمه‌های مسیریابی کارت شوروم (گوگل مپ، نشان، بلد) با فوتر نسخهٔ ۲.۳:
 *     کپسول‌های یکدست با آیکون اختصاصی هر اپ + نام اپ و اتصال به Place ID و مختصات دقیق فروشگاه.
 *  ۶. هماهنگ‌سازی اطلاعات شوروم با صفحهٔ تماس با ما (پاسخگویی ۲۴ ساعته، ساعت شوروم شنبه تا پنج‌شنبه
 *     ۹ تا ۲۱، و افزودن خط ثابت دفتر مرکزی کنار خط همراه).
 *  ۷. بهبود خوانایی و بزرگ‌تر شدن متن‌های ریز ۱۲ پیکسلی، محدود کردن درخشش (Shimmer) دکمه‌های طلایی
 *     فقط به حالت هاور، تمام‌عرض شدن دکمه‌ها در موبایل، و چیدمان متوازن سرفصل سکشن‌ها.
 *  ۸. مقاوم‌سازی در برابر استایل‌های قالب Hello Elementor (#c36 / #336)، افزودن overflow-x:clip،
 *     اصلاح فاصلهٔ پرش لنگرها (scroll-margin-top)، حذف پرش اولیهٔ نوار آمار بالای صفحه،
 *     و ایمن‌سازی وابستگی به Header.php (جلوگیری از خطای بحرانی در صورت غیرفعال بودن هدر).
 *
 * ─── نصب در WPCode ───
 *  ۱. Code Snippets > Add Snippet > Add Your Custom Code > PHP Snippet
 *  ۲. کل این فایل را Paste کنید. (تگ آغاز PHP اضافه نکنید.)
 *  ۳. Insert Method: Auto Insert  —  Location: Run Everywhere
 *  ۴. Save و Activate
 *
 * ─── نمایش در برگه «درباره ما» (/about/) ───
 *  با المنتور: محتوای قبلی برگه را حذف کنید و یک ویجت Shortcode در یک بخش
 *  تمام‌عرض قرار دهید:            [higer_about]
 *  بدون المنتور: در تنظیمات پایین 'auto_content' را true کنید تا محتوای برگه
 *  با نامک 'about' خودکار جایگزین شود.
 *
 * ─── شورت‌کدها ───
 *  [higer_about]                 صفحه کامل
 *  [higer_about cores="no"]      بدون بخش چهار ساختار هسته
 *  [higer_about fullwidth="no"]  بدون حالت تمام‌عرض
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------------
   وابستگی: توابع higer_core_* در Header.php تعریف شده‌اند.
   نسخه ۱.۳: اگر Header.php موقتاً غیرفعال باشد، مقادیر جایگزین استفاده می‌شود
   تا صفحه هرگز با خطای بحرانی متوقف نشود.
   --------------------------------------------------------------------------- */
if ( ! function_exists( 'higer_about_store_value' ) ) {
	function higer_about_store_value( $key, $fallback ) {
		$value = function_exists( 'higer_core_store' ) ? higer_core_store( $key ) : '';
		return '' !== $value ? $value : $fallback;
	}
}

/* ============================================================
   بخش ۱ — تنظیمات (فقط اینجا را ویرایش کنید)
   ============================================================ */

if ( ! function_exists( 'higer_about_config' ) ) :
function higer_about_config() {
	$home = function_exists( 'home_url' ) ? home_url( '/' ) : 'https://higermattress.ir/';
	$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : rtrim( $home, '/' ) . '/shop/';

	return array(

		/* --- برند --- */
		'brand' => array(
			'name'          => 'تشک هیگر',
			'en'            => 'HIGER MATTRESS',
			'est_fa'        => '۱۳۸۷',
			'reg_fa'        => '۱۳۹۷',
			'founding_year' => '2008', // برای داده ساختاریافته
			'use_wp_logo'   => true,
			'logo_url'      => 'https://higermattress.ir/wp-content/uploads/2026/08/logo-600x343.webp',
			'origin'        => 'بابل، مازندران',
		),

		/* --- تصاویر --- */
		'images' => array(
			'story' => 'https://higermattress.ir/wp-content/uploads/2026/11/higer-factory.webp', // تصویر بخش داستان (خالی = پس‌زمینه گرافیکی)
		),

		/* --- فروشگاه و تماس (هماهنگ با Contact Us.php و Footer.php) --- */
		'store' => array(
			'phone'           => higer_about_store_value( 'phone', '۰۹۱۱۱۱۸۶۴۸۵' ),
			'tel'             => higer_about_store_value( 'tel', 'tel:+989111186485' ),
			'landline'        => '۰۱۱-۳۲۲۵۴۹۹۲',
			'land_tel'        => 'tel:+981132254992',
			'address'         => 'بابل، خیابان ولیعصر، خیابان نواب صفوی، نبش اشرفی ۲۷، فروشگاه و دفتر مرکزی هیگر',
			'support_hours'   => 'پاسخگویی و مشاوره ۲۴ ساعته، هر روز هفته',
			'hours'           => 'شوروم حضوری: شنبه تا پنج‌شنبه، ساعت ۹ تا ۲۱',
			'map_query'       => 'Higer Mattress, Babol, Mazandaran Province, Iran',
			'lat'             => 36.5430369,
			'lng'             => 52.6898647,
			'google_place_id' => 'ChIJCW5s5AuJjz8RW-H1FpJ7phQ',
			'map_url'         => '', // اختیاری: لینک دلخواه گوگل‌مپ؛ خالی = ساخت خودکار از مختصات + Place ID
			'neshan_url'      => '', // اختیاری: لینک دلخواه نشان؛ خالی = مسیریابی خودکار
			'balad_url'       => '', // اختیاری: لینک دلخواه بلد؛ خالی = مسیریابی خودکار
		),

		/* --- پیام‌رسان‌ها و شبکه‌های اجتماعی (در کارت شوروم انتهای صفحه) --- */
		'socials' => array(
			array( 'key' => 'whatsapp',  'label' => 'واتساپ',     'url' => higer_about_store_value( 'whatsapp', 'https://wa.me/989111186485' ) . '?text=' . rawurlencode( 'سلام، از سایت تشک هیگر پیام می‌دهم.' ) ),
			array( 'key' => 'telegram',  'label' => 'تلگرام',     'url' => higer_about_store_value( 'telegram', 'https://t.me/+989111186485' ) ),
			array( 'key' => 'instagram', 'label' => 'اینستاگرام', 'url' => 'https://www.instagram.com/higer.mattress/', 'profile' => true ),
		),

		/* --- رفتار اسنیپت --- */
		'behavior' => array(
			'auto_content'        => false,   // true = جایگزینی خودکار محتوای برگه (بدون المنتور)
			'page_slug'           => 'about', // نامک برگه درباره ما
			'show_timeline'       => true,
			'show_cores'          => true,
			'structured_data'     => true,    // خروجی Schema.org (AboutPage + Organization)
			'suppress_footer_cta' => true,    // پنهان‌کردن بنر مشاوره Footer.php در این صفحه
		),

		/* --- سربرگ --- */
		'hero' => array(
			'kicker'     => 'داستان هیگر',
			'title_a'    => 'تشک هیگر؛ ',
			'title_b'    => 'از ۱۳۸۷ تا امروز',
			'lead'       => 'بیش از یک دهه حضور در صنعت تشک و تولید تخصصی با نام هیگر، با یک هدف روشن: خوابی راحت با کیفیتی درخور اعتماد.',
			'btn1'       => 'مشاهده محصولات',
			'btn1_url'   => $shop,
			'btn2'       => 'تماس با ما',
			'btn2_url'   => rtrim( $home, '/' ) . '/contact-us/',
			'card_title' => 'تولید تخصصی تشک در بابل',
			'card_sub'   => 'ثبت رسمی برند هیگر در سال ۱۳۹۷ پس از یک دهه تجربه در صنعت تشک',
		),

		/* --- نوار آمار زیر سربرگ --- */
		'stats' => array(
			array( 'value' => '۱۳۸۷', 'label' => 'آغاز فعالیت در صنعت تشک' ),
			array( 'value' => '۱۳۹۷', 'label' => 'ثبت رسمی برند هیگر' ),
			array( 'value' => '۴',    'label' => 'ساختار مهندسی هسته تشک' ),
			array( 'value' => '۹+',   'label' => 'سایز استاندارد و دوخت سفارشی' ),
		),

		/* --- داستان برند (متن اصلی صفحه درباره ما) --- */
		'story' => array(
			'kicker'     => 'ما که هستیم',
			'title_a'    => 'داستان ',
			'title_b'    => 'هیگر',
			'paragraphs' => array(
				'فعالیت ما در صنعت تشک از سال ۱۳۸۷ آغاز شد و طی سال‌ها فعالیت، تجربه و شناخت عمیقی از این صنعت به دست آوردیم. در سال ۱۳۹۷ با ثبت رسمی برند هیگر، تولید تخصصی تشک را آغاز کردیم.',
				'در طراحی و تولید محصولات، همواره تولیدات برترین برندهای تشک جهان را بررسی کرده‌ایم و با بهره‌گیری از استانداردها و فناوری‌های روز، محصولاتی باکیفیت و ماندگار ارائه می‌دهیم.',
				'هیگر با تنوع بالای محصولات، شامل تشک‌های فنر متصل، فنر منفصل، فوم سنگین و ریباند، تلاش می‌کند برای هر سلیقه و بودجه‌ای گزینه‌ای مناسب فراهم کند.',
			),
			'quote'      => 'هدف ما ارائه خوابی راحت با کیفیتی درخور اعتماد است.',
			'caption_en' => 'HIGER MATTRESS',
			'caption_fa' => 'تولید تخصصی تشک',
		),

		/* --- خط زمانی --- */
		'timeline' => array(
			array( 'year' => '۱۳۸۷',  'title' => 'آغاز فعالیت در صنعت تشک',      'desc' => 'شروع مسیر با فعالیت در صنعت تشک و کسب تجربه و شناخت عمیق از نیازهای واقعی خواب خانواده‌های ایرانی.' ),
			array( 'year' => '۱۳۹۷',  'title' => 'ثبت رسمی برند هیگر',            'desc' => 'آغاز تولید تخصصی تشک با نام هیگر، با تمرکز بر استانداردها و فناوری‌های روز و بررسی تولیدات برترین برندهای جهان.' ),
			array( 'year' => 'امروز', 'title' => 'سبد کامل محصول و فروش آنلاین', 'desc' => 'تنوع در چهار ساختار هسته (فنر متصل، فنر منفصل، فوم سنگین و ریباند) همراه با تاپر، محافظ و تشک‌سنج هوشمند برای انتخاب دقیق‌تر.' ),
		),

		/* --- اصول کاری --- */
		'values' => array(
			array( 'icon' => 'globe',  'title' => 'الگوبرداری از برترین‌های جهان', 'desc' => 'در طراحی و تولید، همواره تولیدات برترین برندهای تشک جهان را بررسی و تحلیل می‌کنیم.' ),
			array( 'icon' => 'cog',    'title' => 'استاندارد و فناوری روز',       'desc' => 'بهره‌گیری از استانداردها و فناوری‌های روز برای محصولاتی باکیفیت و ماندگار.' ),
			array( 'icon' => 'layers', 'title' => 'تنوع برای هر سلیقه و بودجه',   'desc' => 'از تشک‌های فنر متصل و منفصل تا فوم سنگین و ریباند؛ گزینه‌ای مناسب برای هر نیاز.' ),
			array( 'icon' => 'shield', 'title' => 'کیفیت درخور اعتماد',           'desc' => 'گارانتی معتبر از تاریخ ثبت فاکتور و پشتیبانی مستقیم دفتر مرکزی هیگر.' ),
		),

		/* --- چهار ساختار هسته (کلید key را تغییر ندهید) --- */
		'cores' => array(
			array( 'key' => 'bonnell', 'num' => '۰۱', 'title' => 'فنر متصل',        'en' => 'BONNELL SPRING',    'desc' => 'شبکه فنری یکپارچه و بادوام برای توزیع متوازن وزن در تمام سطح تشک.',     'url' => rtrim( $home, '/' ) . '/product-category/mattress/spring/bonnell-spring/' ),
			array( 'key' => 'pocket',  'num' => '۰۲', 'title' => 'فنر منفصل پاکتی', 'en' => 'POCKET SPRING',     'desc' => 'واکنش مستقل هر پاکت فنری به انحنای بدن بدون انتقال حرکت به سمت مقابل.', 'url' => rtrim( $home, '/' ) . '/product-category/mattress/spring/pocket-spring/' ),
			array( 'key' => 'rebond',  'num' => '۰۳', 'title' => 'ریباند طبی',       'en' => 'REBOUNDED FOAM',    'desc' => 'ساختار متراکم فوم فشرده‌شده برای حمایت ارتوپدیک از ستون فقرات.',        'url' => rtrim( $home, '/' ) . '/product-category/mattress/no-spring/rebound/' ),
			array( 'key' => 'foam',    'num' => '۰۴', 'title' => 'فوم سنگین',        'en' => 'HIGH-DENSITY FOAM', 'desc' => 'هسته تمام‌فوم یکنواخت و بی‌صدا با ماندگاری طولانی در استفاده روزمره.',  'url' => rtrim( $home, '/' ) . '/product-category/mattress/no-spring/high-density-foam/' ),
		),

		/* --- بند پایانی: تعهد هیگر --- */
		'promise' => array(
			'kicker'   => 'تعهد هیگر',
			'title_a'  => 'خوابی راحت، ',
			'title_b'  => 'با کیفیتی درخور اعتماد',
			'lead'     => 'هر تشک هیگر با این تعهد به خانه شما می‌رسد:',
			'items'    => array(
				'گارانتی معتبر از تاریخ ثبت فاکتور',
				'۹ سایز استاندارد به‌همراه دوخت سفارشی ابعاد خاص',
				'پرداخت آنلاین با درگاه امن یا کارت‌به‌کارت',
				'مشاوره تخصصی حضوری و تلفنی پیش از خرید',
			),
			'btn1'     => 'شروع تشک‌سنج هوشمند',
			'btn1_url' => rtrim( $home, '/' ) . '/#hg-finder',
			'btn2'     => 'تماس با ما',
			'btn2_url' => rtrim( $home, '/' ) . '/contact-us/',
		),

		'urls' => array(
			'shop' => $shop,
		),
	);
}
endif;

/* ============================================================
   بخش ۲ — توابع کمکی، آیکون‌ها و دیاگرام‌های فنی
   ============================================================ */

if ( ! function_exists( 'higer_about_icon' ) ) {
	function higer_about_icon( $name, $size = 18 ) {
		$icons = array(
			'phone'     => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>',
			'pin'       => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
			'store'     => '<path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/><path d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7"/>',
			'headset'   => '<path d="M3 14v-2a9 9 0 0 1 18 0v2"/><rect width="4" height="7" x="3" y="13" rx="1.5"/><rect width="4" height="7" x="17" y="13" rx="1.5"/><path d="M19 20a3 3 0 0 1-3 2h-3"/>',
			'navigate'  => '<polygon points="3 11 22 2 13 21 11 13 3 11"/>',
			'clock'     => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
			'shield'    => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/>',
			'layers'    => '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>',
			'globe'     => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
			'cog'       => '<path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/>',
			'award'     => '<circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>',
			'gem'       => '<path d="M12 3l2.4 5.6L20 11l-5.6 2.4L12 19l-2.4-5.6L4 11l5.6-2.4L12 3z"/>',
			'moon'      => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
			/* نسخه ۱.۳: حباب گفتگو + گوشی واضح؛ مسیر قبلی دایرهٔ خالی نمایش می‌داد */
			'whatsapp'  => '<path d="M12 3.5a8.2 8.2 0 0 0-7.1 12.3L3.4 20.6l4.9-1.3A8.2 8.2 0 1 0 12 3.5z"/><path d="M8.7 9.4c.15.55.55 1.7 1.45 2.6s2.05 1.3 2.6 1.45"/><path d="M8.4 9.7c0-.3.25-.55.55-.55h.55c.3 0 .55.25.55.55 0 .35.08.7.2.95.08.2 0 .42-.16.55l-.32.32c.28.55.78 1.05 1.33 1.33l.32-.32c.13-.16.35-.24.55-.16.25.12.6.2.95.2.3 0 .55.25.55.55v.55c0 .3-.25.55-.55.55A5.1 5.1 0 0 1 8.4 9.7z"/>',
			'telegram'  => '<path d="M15 10l-4 4l6 6l4 -16l-18 7l4 2l2 6l3 -4"/>',
			'instagram' => '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>',
			'check'     => '<path d="M20 6 9 17l-5-5"/>',
			'arrow-l'   => '<path d="M19 12H5"/><path d="m11 18-6-6 6-6"/>',
			'quote'     => '<path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/>',
		);
		$path = isset( $icons[ $name ] ) ? $icons[ $name ] : '';
		return '<svg class="ha-i" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
	}
}

/* نشان‌های اختصاصی اپ‌های مسیریابی (گوگل‌مپ، نشان، بلد) — هماهنگ با Footer.php v2.3 و Contact Us.php v1.5 */
if ( ! function_exists( 'higer_about_map_icon' ) ) {
	function higer_about_map_icon( $provider ) {
		$paths = array(
			'google' => array(
				'viewbox' => '0 0 24 24',
				'content' => '<path fill="currentColor" stroke="none" d="M19.527 4.799c1.212 2.608.937 5.678-.405 8.173-1.101 2.047-2.744 3.74-4.098 5.614-.619.858-1.244 1.75-1.669 2.727-.141.325-.263.658-.383.992-.121.333-.224.673-.34 1.008-.109.314-.236.684-.627.687h-.007c-.466-.001-.579-.53-.695-.887-.284-.874-.581-1.713-1.019-2.525-.51-.944-1.145-1.817-1.79-2.671L19.527 4.799zM8.545 7.705l-3.959 4.707c.724 1.54 1.821 2.863 2.871 4.18.247.31.494.622.737.936l4.984-5.925-.029.01c-1.741.601-3.691-.291-4.392-1.987a3.377 3.377 0 0 1-.209-.716c-.063-.437-.077-.761-.004-1.198l.001-.007zM5.492 3.149l-.003.004c-1.947 2.466-2.281 5.88-1.117 8.77l4.785-5.689-.058-.05-3.607-3.035zM14.661.436l-3.838 4.563a.295.295 0 0 1 .027-.01c1.6-.551 3.403.15 4.22 1.626.176.319.323.683.377 1.045.068.446.085.773.012 1.22l-.003.016 3.836-4.561A8.382 8.382 0 0 0 14.67.439l-.009-.003zM9.466 5.868L14.162.285l-.047-.012A8.31 8.31 0 0 0 11.986 0a8.439 8.439 0 0 0-6.169 2.766l-.016.018 3.665 3.084z"/>',
			),
			'neshan' => array(
				'viewbox' => '0 0 48 48',
				'content' => implode( '', array_map( static function ( $d ) { return '<path d="' . $d . '"/>'; }, array(
					'm6.656 13.966l6.557 3.784m21.456 12.42l6.562 3.788m-24.643 2.64q2.116 0 4.227-.102c9.161-.499 14.27-3.68 14.926-12.232c0-6.606-5.247-11.75-12.154-12c-5.814.378-11.274 4.006-11.628 11.615c.28 4.31 1.346 6.422 4.63 12.72z',
					'm34.908 5l5.015 10.642c2.766 5.932 2.215 10.538.783 14.79l1.164 2.306c.586 1.193.265 1.947-.784 2.35l-3.068.126c-3.224 4.14-7.561 6.788-13.604 7.151L13.093 43L8.037 32.93c-2.943-5.588-2.488-10.631-.889-15.489L5.943 15.05c-.344-1.504.221-1.961.995-2.18l3.11-.147c4.782-5.576 8.962-6.076 13.076-6.771z',
					'm21.811 15.996l1.842 1.092c2.312-1.145 6.106.318 6.296 3.634l1.927 1.113l-1.1 1.906c1.491 2.935-1.116 6.41-3.59 6.217l-1.145 1.984l-1.834-1.059c-2.812 1.264-5.995-.66-6.324-3.651l-1.927-1.112l1.097-1.9c-1.293-3.356 1.25-6.204 3.664-6.347z',
				) ) ),
			),
			'balad' => array(
				'viewbox' => '32 32 36 36',
				'content' => '<path d="M50 63.25c7.318 0 13.25-5.932 13.25-13.25S57.318 36.75 50 36.75H36.75V50c0 7.318 5.932 13.25 13.25 13.25Z"/><circle cx="50" cy="50" r="8.28"/><circle cx="50" cy="50" r="4.14"/>',
			),
		);
		if ( ! isset( $paths[ $provider ] ) ) {
			return '';
		}
		$icon = $paths[ $provider ];
		return '<svg class="ha-map-icon" width="20" height="20" viewBox="' . $icon['viewbox'] . '" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">' . $icon['content'] . '</svg>';
	}
}

/* دیاگرام مقطع چهار هسته تشک (هماهنگ با Home Page.php و Header.php) */
if ( ! function_exists( 'higer_about_core_svg' ) ) {
	function higer_about_core_svg( $key ) {
		if ( 'bonnell' === $key ) {
			return '<svg viewBox="0 0 88 36" class="ha-core-svg" aria-hidden="true"><line x1="4" y1="5" x2="84" y2="5" stroke="#f3d98b" stroke-width="1.6" stroke-linecap="round" opacity=".8"/><line x1="4" y1="31" x2="84" y2="31" stroke="#f3d98b" stroke-width="1.6" stroke-linecap="round" opacity=".8"/><path d="M10 9l5 9-5 9M22 9l-5 9 5 9M34 9l5 9-5 9M46 9l-5 9 5 9M58 9l5 9-5 9M70 9l-5 9 5 9" stroke="#e7b95c" stroke-width="1.4" fill="none" stroke-linecap="round"/></svg>';
		}
		if ( 'pocket' === $key ) {
			return '<svg viewBox="0 0 88 36" class="ha-core-svg" aria-hidden="true"><rect x="6" y="6" width="16" height="24" rx="4" fill="rgba(243,217,139,.1)" stroke="#e7b95c" stroke-width="1.3"/><rect x="26" y="6" width="16" height="24" rx="4" fill="rgba(243,217,139,.1)" stroke="#e7b95c" stroke-width="1.3"/><rect x="46" y="6" width="16" height="24" rx="4" fill="rgba(243,217,139,.1)" stroke="#e7b95c" stroke-width="1.3"/><rect x="66" y="6" width="16" height="24" rx="4" fill="rgba(243,217,139,.1)" stroke="#e7b95c" stroke-width="1.3"/><path d="M10 11c8 2-2 5 8 7-8 2 2 5-8 7M30 11c8 2-2 5 8 7-8 2 2 5-8 7M50 11c8 2-2 5 8 7-8 2 2 5-8 7M70 11c8 2-2 5 8 7-8 2 2 5-8 7" stroke="#d9a13b" stroke-width="1.2" fill="none"/></svg>';
		}
		if ( 'rebond' === $key ) {
			return '<svg viewBox="0 0 88 36" class="ha-core-svg" aria-hidden="true"><rect x="5" y="7" width="78" height="22" rx="5" fill="rgba(217,161,59,.12)" stroke="#e7b95c" stroke-width="1.4"/><circle cx="15" cy="15" r="2.6" fill="#f3d98b" opacity=".85"/><circle cx="27" cy="22" r="2.2" fill="#d9a13b"/><circle cx="40" cy="14" r="2.8" fill="#e7b95c"/><circle cx="52" cy="22" r="2.4" fill="#f3d98b" opacity=".8"/><circle cx="65" cy="15" r="2.6" fill="#d9a13b"/><circle cx="75" cy="21" r="2.1" fill="#f3d98b"/></svg>';
		}
		return '<svg viewBox="0 0 88 36" class="ha-core-svg" aria-hidden="true"><path d="M5 11c22-4 56 4 78-1v7c-22 5-56-3-78 1z" fill="rgba(243,217,139,.18)" stroke="#f3d98b" stroke-width="1.3"/><path d="M5 22c22-3 56 4 78 0v6c-22 4-56-3-78 0z" fill="rgba(217,161,59,.16)" stroke="#d9a13b" stroke-width="1.3"/></svg>';
	}
}

if ( ! function_exists( 'higer_about_logo_src' ) ) {
	function higer_about_logo_src( $cfg ) {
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

/* ============================================================
   بخش ۳ — استایل و اسکریپت (فقط یک‌بار در هر صفحه چاپ می‌شود)
   ============================================================ */

if ( ! function_exists( 'higer_about_assets' ) ) {
	function higer_about_assets() {
		static $printed = false;
		if ( $printed ) {
			return '';
		}
		$printed = true;
		ob_start();
		?>
<style id="higer-about-styles">
/* ================== هیگر — استایل صفحه درباره ما (نسخه ۱.۳ اصلاح‌شده) ================== */
.higer-about{
  --ha-navy-950:#070f1d;--ha-navy-900:#10243e;--ha-navy-800:#183250;--ha-navy-700:#1f3e63;--ha-navy-600:#2b4e77;
  --ha-gold-700:#9a6516;--ha-gold-600:#c8892a;--ha-gold-500:#d9a13b;--ha-gold-400:#e7b95c;--ha-gold-300:#f3d98b;--ha-gold-200:#f8ead0;
  --ha-cream:#faf7ef;--ha-paper:#f3efe3;--ha-line:#e3ddcd;
  display:block;font-family:"IRANSans","Vazirmatn","Segoe UI",Tahoma,sans-serif;color:var(--ha-navy-900);background:var(--ha-cream);
  direction:rtl;text-align:right;font-size:16px;line-height:1.65;-webkit-font-smoothing:antialiased;text-rendering:optimizeLegibility;
  overflow-x:clip;
}
.higer-about *,.higer-about *::before,.higer-about *::after{box-sizing:border-box}
.higer-about :is(h1,h2,h3,h4,p,ul,ol,figure,blockquote){margin:0;padding:0;border:0}
.higer-about :is(h1,h2,h3,h4){font-family:inherit;color:inherit;letter-spacing:normal;text-transform:none;font-weight:900;line-height:1.5}
.higer-about :is(ul,ol){list-style:none}
/* مقاوم‌سازی در برابر استایل‌های قالب Hello Elementor (#336 روی لینک و #c36 روی دکمه) */
.higer-about a,.higer-about a:is(:hover,:focus,:active){color:inherit;text-decoration:none;background:none}
.higer-about button{font:inherit;color:inherit;background:none;border:0;padding:0;margin:0;cursor:pointer;box-shadow:none}
.higer-about img{display:block;max-width:100%;height:auto;border:0}
.higer-about svg{flex:none;display:block}
.higer-about .ha-i{display:inline-block;vertical-align:middle}
.higer-about [hidden]{display:none!important}
.higer-about [id]{scroll-margin-top:24px}
.higer-about :focus-visible{outline:2.5px solid var(--ha-gold-500);outline-offset:3px;border-radius:6px}
.higer-about .ha-wrap{width:100%;max-width:1280px;margin-inline:auto;padding-inline:16px}
@media(min-width:640px){.higer-about .ha-wrap{padding-inline:24px}}
.higer-about .ha-sec{padding-block:60px}
@media(min-width:1024px){.higer-about .ha-sec{padding-block:84px}}

/* ---------- نشان‌ها و دکمه‌ها ---------- */
.higer-about .ha-kicker{display:inline-flex;align-items:center;gap:6px;border:1px solid rgba(217,161,59,.5);background:rgba(255,255,255,.82);color:var(--ha-gold-700);border-radius:8px;padding:5px 14px;font-size:13px;font-weight:800;line-height:1.6}
.higer-about .ha-kicker.is-dark{background:rgba(7,15,29,.55);color:var(--ha-gold-300);border-color:rgba(217,161,59,.4)}
.higer-about .ha-gold-text{background:linear-gradient(175deg,#f8ead0 8%,#e7b95c 35%,#d9a13b 52%,#a86f1c 78%,#e7b95c 100%);-webkit-background-clip:text;background-clip:text;color:transparent}
.higer-about .ha-gold-text.on-light{background:linear-gradient(175deg,#d9a13b 0%,#c8892a 50%,#a86f1c 100%);-webkit-background-clip:text;background-clip:text}
.higer-about .ha-h2{margin-top:12px;font-size:26px}
@media(min-width:640px){.higer-about .ha-h2{font-size:32px}}
@media(min-width:1280px){.higer-about .ha-h2{font-size:35px}}
.higer-about .ha-lead{margin-top:10px;font-size:14.5px;line-height:2;color:var(--ha-navy-700);max-width:44rem}
@media(min-width:1024px){.higer-about .ha-lead{font-size:15.5px}}
.higer-about .ha-sec-head{display:flex;flex-direction:column;align-items:flex-start;gap:4px}
.higer-about .ha-sec-head.is-center{align-items:center;text-align:center}
.higer-about .ha-sec-head.is-center .ha-lead{margin-inline:auto}
.higer-about .ha-sec-head-row{display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:16px}
.higer-about a.ha-view-all{display:inline-flex;align-items:center;gap:7px;padding:9px 16px;border-radius:8px;border:1px solid rgba(200,137,42,.38);background:#fff;color:var(--ha-navy-900);font-size:13px;font-weight:800;transition:border-color .22s,color .22s,transform .22s}
.higer-about a.ha-view-all:hover{border-color:var(--ha-gold-500);color:var(--ha-gold-700);transform:translateX(-2px)}

.higer-about a.ha-btn-gold{position:relative;display:inline-flex;align-items:center;justify-content:center;gap:8px;overflow:hidden;min-height:46px;border-radius:8px;padding:12px 24px;background:linear-gradient(180deg,#ecc470 0%,#d9a13b 55%,#c8892a 100%);color:var(--ha-navy-900);font-size:14px;font-weight:900;line-height:1.4;white-space:nowrap;box-shadow:0 10px 24px rgba(217,161,59,.34),inset 0 1px 0 rgba(255,255,255,.75);transition:transform .2s,filter .2s}
.higer-about a.ha-btn-gold:is(:hover,:focus){background:linear-gradient(180deg,#ecc470 0%,#d9a13b 55%,#c8892a 100%);color:var(--ha-navy-900);transform:translateY(-2px);filter:brightness(1.04)}
/* نسخه ۱.۳: برق دکمهٔ طلایی فقط در هاور اجرا می‌شود تا تمرکز متن به‌هم نخورد */
.higer-about a.ha-btn-gold::after{content:"";position:absolute;top:-60%;inset-inline-start:-90%;width:55%;height:220%;background:linear-gradient(105deg,transparent,rgba(255,255,255,.72),transparent);transform:skewX(-18deg);pointer-events:none}
.higer-about a.ha-btn-gold:hover::after{animation:ha-shimmer .9s ease-out}
@keyframes ha-shimmer{from{inset-inline-start:-90%}to{inset-inline-start:140%}}
.higer-about a.ha-btn-outline{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:46px;border:1px solid rgba(243,217,139,.42);color:var(--ha-gold-300);border-radius:8px;padding:11px 22px;font-size:14px;font-weight:800;transition:background-color .25s,border-color .25s,color .25s}
.higer-about a.ha-btn-outline:is(:hover,:focus){background:rgba(243,217,139,.1);border-color:rgba(243,217,139,.8);color:var(--ha-gold-200)}

/* ---------- سربرگ ---------- */
.higer-about .ha-hero{position:relative;overflow:hidden;padding-block:0 92px;background:radial-gradient(960px 440px at 85% -10%,rgba(217,161,59,.18),transparent 60%),radial-gradient(800px 420px at -10% 110%,rgba(43,78,119,.35),transparent 55%),linear-gradient(160deg,#0b1a30 0%,#10243e 48%,#16304f 100%);color:var(--ha-cream)}
.higer-about .ha-hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgba(243,217,139,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(243,217,139,.045) 1px,transparent 1px);background-size:44px 44px;pointer-events:none}
.higer-about .ha-hero>*{position:relative}
.higer-about .ha-crumbs{margin-bottom:34px;border-bottom:1px solid rgba(243,217,139,.16)}
.higer-about .ha-crumbs ol{display:flex;flex-wrap:wrap;align-items:center;gap:6px;padding-block:13px;font-size:13px;font-weight:700;color:rgba(250,247,239,.76)}
.higer-about .ha-crumbs li{display:inline-flex;align-items:center;gap:6px}
.higer-about .ha-crumbs li+li::before{content:"‹";color:var(--ha-gold-400);font-weight:900}
.higer-about .ha-crumbs a:is(:hover,:focus){color:var(--ha-gold-300)}
.higer-about .ha-crumbs [aria-current]{color:#fff;font-weight:900}
.higer-about .ha-hero-grid{display:grid;gap:30px;align-items:center}
@media(min-width:1024px){.higer-about .ha-hero-grid{grid-template-columns:minmax(0,1.4fr) minmax(0,410px);gap:40px}}
.higer-about .ha-hero-title{margin-top:14px;font-size:32px;line-height:1.4;color:#fff}
@media(min-width:640px){.higer-about .ha-hero-title{font-size:42px}}
@media(min-width:1280px){.higer-about .ha-hero-title{font-size:48px}}
.higer-about .ha-hero-sub{margin-top:12px;max-width:630px;font-size:15px;line-height:2.05;color:rgba(248,234,208,.88)}
@media(min-width:1024px){.higer-about .ha-hero-sub{font-size:16px}}
.higer-about .ha-hero-actions{display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin-top:24px}
@media(max-width:639px){.higer-about .ha-hero-actions{flex-direction:column;align-items:stretch}.higer-about .ha-hero-actions a{width:100%}}

.higer-about .ha-brand-card{position:relative;overflow:hidden;padding:30px 26px;border-radius:14px;border:1px solid rgba(243,217,139,.3);background:radial-gradient(360px 180px at 85% 0%,rgba(217,161,59,.24),transparent 70%),rgba(7,15,29,.54);box-shadow:0 26px 60px rgba(4,10,22,.45),inset 0 1px 0 rgba(255,255,255,.08);text-align:center}
.higer-about .ha-brand-card::before{content:"";position:absolute;inset:11px;border:1px solid rgba(243,217,139,.2);border-radius:10px;pointer-events:none}
.higer-about .ha-brand-logo{height:74px;width:auto;max-width:230px;margin:4px auto 0;object-fit:contain}
.higer-about .ha-brand-crest{display:inline-grid;place-items:center;width:64px;height:64px;margin-top:4px;border-radius:10px;border:1px solid rgba(243,217,139,.45);background:radial-gradient(circle at 30% 25%,rgba(236,196,112,.3),rgba(13,19,46,.8));color:var(--ha-gold-300);font-size:26px;font-weight:900}
.higer-about .ha-brand-en{display:block;margin-top:14px;font-size:11.5px;font-weight:800;letter-spacing:.2em;direction:ltr;unicode-bidi:isolate;color:var(--ha-gold-300);opacity:.88}
.higer-about .ha-brand-card b{display:block;margin-top:8px;font-size:17.5px;font-weight:900;color:#fff}
.higer-about .ha-brand-card small{display:block;margin-top:6px;font-size:13px;line-height:1.9;color:rgba(250,247,239,.78)}
.higer-about .ha-brand-years{display:flex;flex-wrap:wrap;justify-content:center;gap:8px;margin-top:16px;padding-top:14px;border-top:1px solid rgba(243,217,139,.18)}
.higer-about .ha-brand-years span{display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:8px;border:1px solid rgba(243,217,139,.28);background:rgba(255,255,255,.03);font-size:12.5px;font-weight:800;color:var(--ha-gold-200)}

/* ---------- نوار آمار ---------- */
.higer-about .ha-stats{position:relative;z-index:2;margin-top:-52px}
.higer-about .ha-stats-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1px;overflow:hidden;border:1px solid var(--ha-line);border-radius:13px;background:var(--ha-line);box-shadow:0 20px 50px rgba(16,36,62,.1)}
@media(min-width:1024px){.higer-about .ha-stats-grid{grid-template-columns:repeat(4,minmax(0,1fr))}}
.higer-about .ha-stat{position:relative;padding:24px 16px 22px;background:#fff;text-align:center}
.higer-about .ha-stat::before{content:"";display:block;width:28px;height:2px;margin:0 auto 10px;border-radius:99px;background:linear-gradient(90deg,transparent,var(--ha-gold-500),transparent)}
.higer-about .ha-stat b{display:block;font-size:30px;font-weight:900;line-height:1.2;color:var(--ha-navy-900)}
@media(min-width:640px){.higer-about .ha-stat b{font-size:33px}}
.higer-about .ha-stat span{display:block;margin-top:6px;font-size:13.5px;font-weight:700;color:var(--ha-navy-600)}

/* ---------- داستان برند ---------- */
.higer-about .ha-story-grid{display:grid;gap:32px;align-items:center}
@media(min-width:1024px){.higer-about .ha-story-grid{grid-template-columns:minmax(0,.96fr) minmax(0,1.04fr);gap:44px}}
.higer-about .ha-figure{position:relative;overflow:hidden;border-radius:14px;background:var(--ha-navy-900);box-shadow:0 28px 64px rgba(16,36,62,.18)}
.higer-about .ha-figure::before{content:"";position:absolute;inset:12px;z-index:2;border:1px solid rgba(243,217,139,.38);border-radius:10px;pointer-events:none}
.higer-about .ha-figure::after{content:"";position:absolute;inset:0;z-index:1;background:linear-gradient(180deg,transparent 48%,rgba(7,15,29,.78) 100%);pointer-events:none}
.higer-about .ha-figure img{width:100%;aspect-ratio:4/3;object-fit:cover}
.higer-about .ha-figure-ph{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;aspect-ratio:4/3;padding:24px;text-align:center;color:var(--ha-gold-200);background:radial-gradient(520px 260px at 80% 0%,rgba(217,161,59,.22),transparent 70%),linear-gradient(160deg,#0b1a30,#16304f);background-image:linear-gradient(rgba(243,217,139,.055) 1px,transparent 1px),linear-gradient(90deg,rgba(243,217,139,.055) 1px,transparent 1px),linear-gradient(160deg,#0b1a30,#16304f);background-size:36px 36px,36px 36px,100% 100%}
.higer-about .ha-figure-ph-mark{display:grid;place-items:center;width:58px;height:58px;border-radius:12px;border:1px solid rgba(243,217,139,.4);background:rgba(217,161,59,.14);color:var(--ha-gold-300);font-size:24px;font-weight:900}
/* نسخه ۱.۳: کپشن درون قاب طلایی می‌نشیند و حروف فارسی دیگر letter-spacing نمی‌گیرند */
.higer-about .ha-figcaption{position:absolute;bottom:20px;inset-inline:20px;z-index:3;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:6px 12px;padding:11px 15px;border-radius:8px;border:1px solid rgba(243,217,139,.24);background:rgba(7,15,29,.8);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);color:var(--ha-cream);font-size:13px;font-weight:800}
.higer-about .ha-figcaption-meta{display:inline-flex;flex-wrap:wrap;align-items:center;gap:6px;font-size:12px;font-weight:700;color:var(--ha-gold-300);letter-spacing:normal}
.higer-about .ha-en-tag{direction:ltr;unicode-bidi:isolate;font-size:11px;font-weight:800;letter-spacing:.12em;color:var(--ha-gold-200)}
.higer-about .ha-story-text p{margin-top:14px;font-size:14.5px;line-height:2.12;color:var(--ha-navy-700)}
@media(min-width:1024px){.higer-about .ha-story-text p{font-size:15px}}
.higer-about .ha-quote{display:flex;gap:14px;align-items:flex-start;margin-top:22px;padding:18px 20px;border:1px solid var(--ha-line);border-inline-start:3.5px solid var(--ha-gold-500);border-start-start-radius:4px;border-end-start-radius:4px;border-start-end-radius:12px;border-end-end-radius:12px;background:#fff;box-shadow:0 14px 34px rgba(16,36,62,.06)}
.higer-about .ha-quote-ico{display:grid;place-items:center;flex:none;width:36px;height:36px;border-radius:8px;background:rgba(217,161,59,.12);color:var(--ha-gold-600)}
.higer-about .ha-quote p{margin:0;font-size:15.5px;font-weight:900;line-height:1.95;color:var(--ha-navy-900)}

/* ---------- خط زمانی (با ریل واقعی موبایل و نقطهٔ ثابت دسکتاپ) ---------- */
.higer-about .ha-timeline{background:radial-gradient(1100px 520px at 85% -10%,rgba(217,161,59,.16),transparent 60%),radial-gradient(900px 600px at -15% 110%,rgba(43,78,119,.35),transparent 55%),linear-gradient(160deg,#0b1a30 0%,#10243e 45%,#16304f 100%);color:var(--ha-cream)}
.higer-about .ha-timeline .ha-h2{color:#fff}
.higer-about .ha-timeline .ha-lead{color:rgba(248,234,208,.84)}
.higer-about .ha-tl{position:relative;display:grid;gap:18px;margin-top:36px;padding-inline-start:28px}
.higer-about .ha-tl::before{content:"";position:absolute;top:12px;bottom:12px;inset-inline-start:7px;width:1.5px;background:linear-gradient(180deg,var(--ha-gold-400),rgba(243,217,139,.25))}
.higer-about .ha-tl-item{position:relative;display:flex}
.higer-about .ha-tl-dot{position:absolute;top:24px;inset-inline-start:-26px;width:11px;height:11px;border-radius:50%;background:var(--ha-gold-400);box-shadow:0 0 0 5px rgba(217,161,59,.22);z-index:1;pointer-events:none}
.higer-about .ha-tl-card{flex:1;padding:24px 22px;border-radius:12px;border:1px solid rgba(243,217,139,.22);background:rgba(7,15,29,.48);transition:border-color .22s,transform .22s,background-color .22s}
.higer-about .ha-tl-card:hover{border-color:rgba(231,185,92,.62);background:rgba(7,15,29,.62);transform:translateY(-3px)}
@media(min-width:900px){
  .higer-about .ha-tl{grid-template-columns:repeat(3,minmax(0,1fr));gap:22px;padding-inline-start:0;padding-top:32px}
  .higer-about .ha-tl::before{top:5px;bottom:auto;inset-inline:8%;width:auto;height:1.5px;background:linear-gradient(90deg,transparent,rgba(243,217,139,.6),transparent)}
  .higer-about .ha-tl-dot{top:-32px;inset-inline-start:auto;right:50%;transform:translateX(50%)}
  .higer-about .ha-tl-dot::after{content:"";position:absolute;top:11px;left:50%;width:1px;height:21px;background:linear-gradient(180deg,rgba(243,217,139,.45),transparent);transform:translateX(-50%)}
}
.higer-about .ha-tl-year{display:inline-flex;align-items:center;padding:5px 14px;border-radius:8px;background:linear-gradient(180deg,#ecc470,#c8892a);color:var(--ha-navy-900);font-size:12.5px;font-weight:900}
.higer-about .ha-tl-card h3{margin-top:14px;font-size:16.5px;color:#fff}
.higer-about .ha-tl-card p{margin-top:8px;font-size:13.5px;line-height:2;color:rgba(248,234,208,.84)}

/* ---------- اصول کاری ---------- */
.higer-about .ha-values-grid{display:grid;gap:16px;margin-top:32px}
@media(min-width:640px){.higer-about .ha-values-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(min-width:1024px){.higer-about .ha-values-grid{grid-template-columns:repeat(4,minmax(0,1fr))}}
.higer-about .ha-value{display:flex;flex-direction:column;padding:24px 22px;border:1px solid var(--ha-line);border-radius:13px;background:#fff;box-shadow:0 14px 34px rgba(16,36,62,.05);transition:transform .22s,border-color .22s,box-shadow .22s}
.higer-about .ha-value:hover{transform:translateY(-4px);border-color:var(--ha-gold-500);box-shadow:0 20px 44px rgba(16,36,62,.09)}
.higer-about .ha-value-ico{display:grid;place-items:center;width:48px;height:48px;border-radius:10px;border:1px solid rgba(243,217,139,.28);background:var(--ha-navy-900);color:var(--ha-gold-400)}
.higer-about .ha-value h3{margin-top:16px;font-size:15.5px;color:var(--ha-navy-900)}
.higer-about .ha-value p{margin-top:8px;font-size:13.5px;line-height:2;color:var(--ha-navy-700)}

/* ---------- چهار ساختار هسته ---------- */
.higer-about .ha-cores{background:var(--ha-paper)}
.higer-about .ha-cores-grid{display:grid;gap:16px;margin-top:32px}
@media(min-width:640px){.higer-about .ha-cores-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(min-width:1024px){.higer-about .ha-cores-grid{grid-template-columns:repeat(4,minmax(0,1fr))}}
.higer-about a.ha-core{display:flex;flex-direction:column;overflow:hidden;border:1px solid var(--ha-line);border-radius:13px;background:#fff;box-shadow:0 14px 34px rgba(16,36,62,.05);transition:transform .22s,border-color .22s,box-shadow .22s}
.higer-about a.ha-core:hover{transform:translateY(-4px);border-color:var(--ha-gold-500);box-shadow:0 22px 46px rgba(16,36,62,.1);color:inherit}
.higer-about .ha-core-top{position:relative;display:flex;flex-direction:column;align-items:center;gap:10px;padding:22px 18px 18px;background:radial-gradient(240px 120px at 85% 0%,rgba(217,161,59,.18),transparent 70%),linear-gradient(160deg,#0b1a30,#183250)}
.higer-about .ha-core-num{position:absolute;top:12px;inset-inline-start:14px;font-size:11.5px;font-weight:800;color:var(--ha-gold-300);opacity:.78}
.higer-about .ha-core-svg{width:148px;height:56px}
.higer-about .ha-core-en{font-size:11.5px;font-weight:800;letter-spacing:.13em;direction:ltr;unicode-bidi:isolate;color:var(--ha-gold-300);opacity:.9}
.higer-about .ha-core-body{padding:18px 20px 8px}
.higer-about .ha-core-body b{display:block;font-size:16px;font-weight:900;color:var(--ha-navy-900)}
.higer-about .ha-core-body p{margin-top:8px;font-size:13.5px;line-height:1.95;color:var(--ha-navy-700)}
.higer-about .ha-core-link{display:flex;align-items:center;justify-content:space-between;gap:6px;margin-top:auto;padding:13px 20px 17px;border-top:1px solid rgba(227,221,205,.55);font-size:13px;font-weight:800;color:var(--ha-gold-700);transition:color .2s}
.higer-about a.ha-core:hover .ha-core-link{color:var(--ha-navy-900)}
.higer-about a.ha-core:hover .ha-core-link .ha-i{transform:translateX(-3px)}
.higer-about .ha-core-link .ha-i{transition:transform .2s}

/* ---------- تعهد هیگر و کارت شوروم ---------- */
.higer-about .ha-promise{padding-block:60px;background:radial-gradient(1100px 520px at 85% -10%,rgba(217,161,59,.16),transparent 60%),linear-gradient(160deg,#0b1a30 0%,#10243e 45%,#16304f 100%);color:var(--ha-cream)}
@media(min-width:1024px){.higer-about .ha-promise{padding-block:80px}}
.higer-about .ha-promise-grid{display:grid;gap:28px;align-items:center}
@media(min-width:1024px){.higer-about .ha-promise-grid{grid-template-columns:minmax(0,1.18fr) minmax(0,.82fr);gap:36px}}
.higer-about .ha-promise .ha-h2{color:#fff}
.higer-about .ha-promise .ha-lead{color:rgba(248,234,208,.84)}
.higer-about .ha-promise-list{display:grid;gap:10px;margin-top:20px}
@media(min-width:640px){.higer-about .ha-promise-list{grid-template-columns:repeat(2,minmax(0,1fr))}}
.higer-about .ha-promise-list li{display:flex;align-items:flex-start;gap:10px;padding:13px 15px;border-radius:9px;border:1px solid rgba(243,217,139,.18);background:rgba(255,255,255,.05);font-size:13.5px;font-weight:700;line-height:1.85}
.higer-about .ha-promise-list .ha-i{flex:none;margin-top:4px;color:var(--ha-gold-400)}
.higer-about .ha-promise-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:24px}
@media(max-width:639px){.higer-about .ha-promise-actions{flex-direction:column;align-items:stretch}.higer-about .ha-promise-actions a{width:100%}}

.higer-about .ha-promise-card{padding:24px;border-radius:14px;border:1px solid rgba(243,217,139,.28);background:radial-gradient(340px 180px at 90% 0%,rgba(217,161,59,.16),transparent 70%),rgba(7,15,29,.54);box-shadow:0 24px 54px rgba(4,10,22,.42),inset 0 1px 0 rgba(255,255,255,.06)}
.higer-about .ha-promise-card h3{display:flex;align-items:center;gap:8px;font-size:15.5px;color:var(--ha-gold-300)}
.higer-about .ha-support-badge{display:flex;align-items:center;gap:9px;margin-top:14px;padding:10px 12px;border-radius:8px;border:1px solid rgba(52,211,153,.32);background:rgba(52,211,153,.08);font-size:12.5px;font-weight:800;color:#d1fae5}
.higer-about .ha-support-badge .ha-i{color:#6ee7b7;flex:none}
.higer-about .ha-promise-card p{display:flex;align-items:flex-start;gap:9px;margin-top:12px;font-size:13px;line-height:1.9;color:rgba(250,247,239,.84)}
.higer-about .ha-promise-card p .ha-i{flex:none;margin-top:4px;color:var(--ha-gold-400)}

/* کپسول‌های مسیریابی هم‌سبک فوتر نسخه ۲.۳ (گوگل مپ / نشان / بلد) */
.higer-about .ha-map-block{margin-top:14px;padding-top:12px;border-top:1px solid rgba(243,217,139,.14)}
.higer-about .ha-map-caption{display:block;margin-bottom:8px;font-size:11.5px;font-weight:700;color:var(--ha-gold-300);opacity:.9}
.higer-about .ha-map-links{display:flex;align-items:center;flex-wrap:wrap;gap:8px;margin:0;padding:0}
.higer-about a.ha-map-link{display:inline-flex;align-items:center;gap:7px;box-sizing:border-box;padding:7px 14px;border-radius:8px;border:1px solid rgba(243,217,139,.22)!important;background:rgba(255,255,255,.03)!important;font-size:12px;font-weight:700;color:var(--ha-gold-200)!important;transition:all .22s ease}
.higer-about a.ha-map-link svg.ha-map-icon{display:block;box-sizing:content-box;width:15px;height:15px;max-width:15px;max-height:15px;flex:none;color:inherit}
.higer-about a.ha-map-link:hover{border-color:var(--ha-gold-400)!important;background:rgba(217,161,59,.14)!important;color:var(--ha-gold-200)!important;transform:translateY(-2px)}

.higer-about .ha-phones{display:flex;flex-wrap:wrap;align-items:center;gap:10px 18px;margin-top:14px;padding-top:14px;border-top:1px solid rgba(243,217,139,.16)}
.higer-about a.ha-phone{font-size:21px;font-weight:900;color:#fff;direction:ltr;unicode-bidi:isolate;letter-spacing:.02em;transition:color .2s}
.higer-about a.ha-phone.is-land{font-size:16px;color:rgba(250,247,239,.84)}
.higer-about a.ha-phone:is(:hover,:focus){color:var(--ha-gold-300)}
.higer-about .ha-phone-sep{width:1px;height:18px;background:rgba(243,217,139,.22)}

.higer-about .ha-social{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;margin-top:14px;padding-top:14px;border-top:1px solid rgba(243,217,139,.16)}
.higer-about .ha-social>span{font-size:12px;font-weight:700;color:rgba(250,247,239,.74)}
.higer-about .ha-social-links{display:flex;flex-wrap:wrap;gap:8px}
.higer-about .ha-social-links a{display:inline-flex;align-items:center;gap:7px;padding:7px 13px;border-radius:8px;border:1px solid rgba(243,217,139,.22);background:rgba(255,255,255,.03);font-size:12px;font-weight:700;color:var(--ha-gold-200);transition:border-color .22s,background-color .22s,transform .22s}
.higer-about .ha-social-links a:hover{border-color:var(--ha-gold-400);background:rgba(217,161,59,.14);color:var(--ha-gold-200);transform:translateY(-2px)}

@media(prefers-reduced-motion:reduce){.higer-about *,.higer-about *::before,.higer-about *::after{animation:none!important;transition:none!important}}
</style>

<script id="higer-about-script">
(function () {
  if (window.__higerAboutInit) return;
  window.__higerAboutInit = true;

  function mount(root) {
    if (root.getAttribute('data-ha-mounted')) return;
    root.setAttribute('data-ha-mounted', '1');

    /* حالت تمام‌عرض حتی داخل ستون محدود المنتور */
    if (root.getAttribute('data-ha-fw') === 'yes' && !document.body.classList.contains('elementor-editor-active')) {
      var fit = function () {
        root.style.position = 'relative';
        root.style.maxWidth = 'none';
        root.style.left = '0px';
        root.style.width = document.documentElement.clientWidth + 'px';
        root.style.left = -root.getBoundingClientRect().left + 'px';
      };
      fit();
      window.addEventListener('resize', fit);
      window.addEventListener('load', fit);
      window.setTimeout(fit, 600);
    }

    /* جایگزین امن در صورت خطا در بارگذاری لوگو یا تصویر داستان */
    Array.prototype.forEach.call(root.querySelectorAll('[data-ha-img]'), function (img) {
      var fallback = function () {
        img.hidden = true;
        if (img.nextElementSibling) img.nextElementSibling.hidden = false;
      };
      img.addEventListener('error', fallback, { once: true });
      if (img.complete && !img.naturalWidth) fallback();
    });

    /* نمایش نرم کارت‌های پایین صفحه (بدون مخفی‌کردن نوار آمار بالای صفحه و بدون دست‌زدن به نقطهٔ خط زمانی) */
    if ('IntersectionObserver' in window &&
        !document.body.classList.contains('elementor-editor-active') &&
        !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      var items = root.querySelectorAll('.ha-tl-card, .ha-value, .ha-core');
      Array.prototype.forEach.call(items, function (el) {
        el.style.opacity = '0';
        el.style.transform = 'translateY(14px)';
        el.style.transition = 'opacity .48s ease, transform .48s ease';
      });
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          var el = entry.target;
          el.style.opacity = '1';
          el.style.transform = 'none';
          io.unobserve(el);
          window.setTimeout(function () {
            el.style.opacity = '';
            el.style.transform = '';
            el.style.transition = '';
          }, 600);
        });
      }, { threshold: 0.12 });
      Array.prototype.forEach.call(items, function (el) { io.observe(el); });
    }
  }

  function init() {
    Array.prototype.forEach.call(document.querySelectorAll('.higer-about'), mount);
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
</script>
		<?php
		return (string) ob_get_clean();
	}
}

/* ============================================================
   بخش ۴ — خروجی HTML و ثبت شورت‌کد [higer_about]
   ============================================================ */

if ( ! function_exists( 'higer_about_render' ) ) {
	function higer_about_render( $atts = array() ) {
		$atts = function_exists( 'shortcode_atts' )
			? shortcode_atts( array( 'fullwidth' => 'yes', 'cores' => 'yes' ), is_array( $atts ) ? $atts : array(), 'higer_about' )
			: array( 'fullwidth' => 'yes', 'cores' => 'yes' );

		$cfg     = higer_about_config();
		$brand   = $cfg['brand'];
		$hero    = $cfg['hero'];
		$story   = $cfg['story'];
		$promise = $cfg['promise'];
		$store   = $cfg['store'];
		$beh     = $cfg['behavior'];

		$fullwidth   = 'no' !== strtolower( (string) $atts['fullwidth'] );
		$show_cores  = 'no' !== strtolower( (string) $atts['cores'] ) && ! empty( $beh['show_cores'] );
		$uid         = 'ha-' . substr( md5( uniqid( 'higer-about', true ) ), 0, 6 );
		$home        = function_exists( 'home_url' ) ? home_url( '/' ) : '/';
		$logo_src    = higer_about_logo_src( $cfg );
		$map_q       = ! empty( $store['map_query'] ) ? $store['map_query'] : '';
		$has_coords  = isset( $store['lat'], $store['lng'] ) && is_numeric( $store['lat'] ) && is_numeric( $store['lng'] );
		$destination = $has_coords ? $store['lat'] . ',' . $store['lng'] : $map_q;

		$map_url = ! empty( $store['map_url'] )
			? $store['map_url']
			: ( '' !== $destination
				? 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( $destination )
					. ( ! empty( $store['google_place_id'] ) ? '&destination_place_id=' . rawurlencode( $store['google_place_id'] ) : '' )
				: '' );
		$neshan_url = ! empty( $store['neshan_url'] )
			? $store['neshan_url']
			: ( $has_coords ? 'https://nshn.ir?destination=' . rawurlencode( $store['lat'] . ',' . $store['lng'] ) . '&vehicle=d' : '' );
		$balad_url  = ! empty( $store['balad_url'] )
			? $store['balad_url']
			: ( $has_coords ? 'https://balad.ir/directions/driving?destination=' . rawurlencode( $store['lng'] . ',' . $store['lat'] ) : '' );

		$map_providers = array(
			'google' => array( 'label' => 'گوگل مپ', 'url' => $map_url ),
			'neshan' => array( 'label' => 'نشان',    'url' => $neshan_url ),
			'balad'  => array( 'label' => 'بلد',     'url' => $balad_url ),
		);
		$map_providers = array_filter( $map_providers, static function ( $provider ) {
			return ! empty( $provider['url'] ) && '' !== esc_url( $provider['url'], array( 'https', 'http' ) );
		} );

		if ( ! empty( $beh['suppress_footer_cta'] ) ) {
			$GLOBALS['higer_suppress_footer_cta'] = true;
		}

		ob_start();
		echo higer_about_assets(); // phpcs:ignore
		?>
<div class="higer-about" id="<?php echo esc_attr( $uid ); ?>" dir="rtl" lang="fa" data-ha-fw="<?php echo $fullwidth ? 'yes' : 'no'; ?>">

	<!-- ===== سربرگ ===== -->
	<section class="ha-hero">
		<div class="ha-wrap">
			<nav class="ha-crumbs" aria-label="مسیر صفحه">
				<ol>
					<li><a href="<?php echo esc_url( $home ); ?>">خانه</a></li>
					<li aria-current="page">درباره ما</li>
				</ol>
			</nav>
			<div class="ha-hero-grid">
				<div>
					<span class="ha-kicker is-dark"><?php echo higer_about_icon( 'gem', 13 ); // phpcs:ignore ?> <?php echo esc_html( $hero['kicker'] ); ?></span>
					<h1 class="ha-hero-title"><?php echo esc_html( $hero['title_a'] ); ?><span class="ha-gold-text"><?php echo esc_html( $hero['title_b'] ); ?></span></h1>
					<p class="ha-hero-sub"><?php echo esc_html( $hero['lead'] ); ?></p>
					<div class="ha-hero-actions">
						<a class="ha-btn-gold" href="<?php echo esc_url( $hero['btn1_url'] ); ?>"><?php echo esc_html( $hero['btn1'] ); ?> <?php echo higer_about_icon( 'arrow-l', 15 ); // phpcs:ignore ?></a>
						<a class="ha-btn-outline" href="<?php echo esc_url( $hero['btn2_url'] ); ?>"><?php echo higer_about_icon( 'phone', 14 ); // phpcs:ignore ?> <?php echo esc_html( $hero['btn2'] ); ?></a>
					</div>
				</div>
				<aside class="ha-brand-card" aria-label="شناسنامه برند">
					<?php if ( $logo_src ) : ?>
						<img class="ha-brand-logo" src="<?php echo esc_url( $logo_src ); ?>" alt="<?php echo esc_attr( $brand['name'] ); ?>" loading="lazy" decoding="async" data-ha-img>
						<span class="ha-brand-crest" hidden>H</span>
					<?php else : ?>
						<span class="ha-brand-crest">H</span>
					<?php endif; ?>
					<span class="ha-brand-en"><?php echo esc_html( $brand['en'] ); ?></span>
					<b><?php echo esc_html( $hero['card_title'] ); ?></b>
					<small><?php echo esc_html( $hero['card_sub'] ); ?></small>
					<div class="ha-brand-years">
						<span><?php echo higer_about_icon( 'clock', 13 ); // phpcs:ignore ?> تأسیس <?php echo esc_html( $brand['est_fa'] ); ?></span>
						<span><?php echo higer_about_icon( 'award', 13 ); // phpcs:ignore ?> ثبت برند <?php echo esc_html( $brand['reg_fa'] ); ?></span>
					</div>
				</aside>
			</div>
		</div>
	</section>

	<!-- ===== نوار آمار ===== -->
	<?php if ( ! empty( $cfg['stats'] ) ) : ?>
	<section class="ha-stats" aria-label="آمار هیگر">
		<div class="ha-wrap">
			<div class="ha-stats-grid">
				<?php foreach ( (array) $cfg['stats'] as $st ) : ?>
					<div class="ha-stat"><b><?php echo esc_html( $st['value'] ); ?></b><span><?php echo esc_html( $st['label'] ); ?></span></div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- ===== داستان برند ===== -->
	<section class="ha-sec" id="ha-story">
		<div class="ha-wrap ha-story-grid">
			<figure class="ha-figure">
				<?php if ( ! empty( $cfg['images']['story'] ) ) : ?>
					<img src="<?php echo esc_url( $cfg['images']['story'] ); ?>" alt="<?php echo esc_attr( $brand['name'] ); ?>" loading="lazy" decoding="async" data-ha-img>
					<div class="ha-figure-ph" hidden><span class="ha-figure-ph-mark">H</span></div>
				<?php else : ?>
					<div class="ha-figure-ph"><span class="ha-figure-ph-mark">H</span></div>
				<?php endif; ?>
				<figcaption class="ha-figcaption">
					<span><?php echo esc_html( $brand['name'] ); ?> — <?php echo esc_html( $brand['origin'] ); ?></span>
					<span class="ha-figcaption-meta">
						<?php if ( ! empty( $story['caption_en'] ) ) : ?><bdi class="ha-en-tag"><?php echo esc_html( $story['caption_en'] ); ?></bdi><?php endif; ?>
						<?php if ( ! empty( $story['caption_en'] ) && ! empty( $story['caption_fa'] ) ) : ?><span aria-hidden="true">•</span><?php endif; ?>
						<?php if ( ! empty( $story['caption_fa'] ) ) : ?><span><?php echo esc_html( $story['caption_fa'] ); ?></span><?php endif; ?>
					</span>
				</figcaption>
			</figure>
			<div class="ha-story-text">
				<span class="ha-kicker"><?php echo esc_html( $story['kicker'] ); ?></span>
				<h2 class="ha-h2"><?php echo esc_html( $story['title_a'] ); ?><span class="ha-gold-text on-light"><?php echo esc_html( $story['title_b'] ); ?></span></h2>
				<?php foreach ( (array) $story['paragraphs'] as $p ) : ?>
					<p><?php echo esc_html( $p ); ?></p>
				<?php endforeach; ?>
				<?php if ( ! empty( $story['quote'] ) ) : ?>
					<blockquote class="ha-quote">
						<span class="ha-quote-ico"><?php echo higer_about_icon( 'quote', 18 ); // phpcs:ignore ?></span>
						<p><?php echo esc_html( $story['quote'] ); ?></p>
					</blockquote>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- ===== خط زمانی ===== -->
	<?php if ( ! empty( $beh['show_timeline'] ) && ! empty( $cfg['timeline'] ) ) : ?>
	<section class="ha-sec ha-timeline" id="ha-timeline">
		<div class="ha-wrap">
			<div class="ha-sec-head is-center">
				<span class="ha-kicker is-dark"><?php echo higer_about_icon( 'clock', 12 ); // phpcs:ignore ?> مسیر هیگر</span>
				<h2 class="ha-h2">از تجربه تا <span class="ha-gold-text">تولید تخصصی</span></h2>
				<p class="ha-lead">ایستگاه‌های مهم مسیری که هیگر را به امروز رسانده است.</p>
			</div>
			<ol class="ha-tl">
				<?php foreach ( (array) $cfg['timeline'] as $t ) : ?>
					<li class="ha-tl-item">
						<span class="ha-tl-dot" aria-hidden="true"></span>
						<div class="ha-tl-card">
							<span class="ha-tl-year"><?php echo esc_html( $t['year'] ); ?></span>
							<h3><?php echo esc_html( $t['title'] ); ?></h3>
							<p><?php echo esc_html( $t['desc'] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>
	<?php endif; ?>

	<!-- ===== اصول کاری ===== -->
	<?php if ( ! empty( $cfg['values'] ) ) : ?>
	<section class="ha-sec" id="ha-values">
		<div class="ha-wrap">
			<div class="ha-sec-head is-center">
				<span class="ha-kicker">اصول ما</span>
				<h2 class="ha-h2">چه چیزی هیگر را <span class="ha-gold-text on-light">هیگر می‌کند؟</span></h2>
				<p class="ha-lead">چهار اصلی که در طراحی، تولید و پشتیبانی هر تشک هیگر رعایت می‌شود.</p>
			</div>
			<div class="ha-values-grid">
				<?php foreach ( (array) $cfg['values'] as $v ) : ?>
					<article class="ha-value">
						<span class="ha-value-ico"><?php echo higer_about_icon( $v['icon'], 21 ); // phpcs:ignore ?></span>
						<h3><?php echo esc_html( $v['title'] ); ?></h3>
						<p><?php echo esc_html( $v['desc'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- ===== چهار ساختار هسته ===== -->
	<?php if ( $show_cores && ! empty( $cfg['cores'] ) ) : ?>
	<section class="ha-sec ha-cores" id="ha-cores">
		<div class="ha-wrap">
			<div class="ha-sec-head-row">
				<div class="ha-sec-head">
					<span class="ha-kicker">محصولات هیگر</span>
					<h2 class="ha-h2">چهار ساختار <span class="ha-gold-text on-light">مهندسی هسته تشک</span></h2>
					<p class="ha-lead">برای هر سلیقه، وزن و بودجه‌ای، یکی از این چهار ساختار پاسخ مناسب‌تری دارد.</p>
				</div>
				<?php if ( ! empty( $cfg['urls']['shop'] ) ) : ?>
					<a class="ha-view-all" href="<?php echo esc_url( $cfg['urls']['shop'] ); ?>">مشاهده همه مدل‌ها در فروشگاه <?php echo higer_about_icon( 'arrow-l', 14 ); // phpcs:ignore ?></a>
				<?php endif; ?>
			</div>
			<div class="ha-cores-grid">
				<?php foreach ( (array) $cfg['cores'] as $core ) : ?>
					<a class="ha-core" href="<?php echo esc_url( $core['url'] ); ?>">
						<div class="ha-core-top">
							<?php if ( ! empty( $core['num'] ) ) : ?><span class="ha-core-num"><?php echo esc_html( $core['num'] ); ?></span><?php endif; ?>
							<?php echo higer_about_core_svg( $core['key'] ); // phpcs:ignore ?>
							<span class="ha-core-en"><?php echo esc_html( $core['en'] ); ?></span>
						</div>
						<div class="ha-core-body">
							<b><?php echo esc_html( $core['title'] ); ?></b>
							<p><?php echo esc_html( $core['desc'] ); ?></p>
						</div>
						<span class="ha-core-link"><span>مشاهده مدل‌ها</span> <?php echo higer_about_icon( 'arrow-l', 14 ); // phpcs:ignore ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- ===== تعهد هیگر ===== -->
	<section class="ha-promise" id="ha-promise">
		<div class="ha-wrap ha-promise-grid">
			<div>
				<span class="ha-kicker is-dark"><?php echo higer_about_icon( 'shield', 12 ); // phpcs:ignore ?> <?php echo esc_html( $promise['kicker'] ); ?></span>
				<h2 class="ha-h2"><?php echo esc_html( $promise['title_a'] ); ?><span class="ha-gold-text"><?php echo esc_html( $promise['title_b'] ); ?></span></h2>
				<p class="ha-lead"><?php echo esc_html( $promise['lead'] ); ?></p>
				<ul class="ha-promise-list">
					<?php foreach ( (array) $promise['items'] as $item ) : ?>
						<li><?php echo higer_about_icon( 'check', 15 ); // phpcs:ignore ?><span><?php echo esc_html( $item ); ?></span></li>
					<?php endforeach; ?>
				</ul>
				<div class="ha-promise-actions">
					<a class="ha-btn-gold" href="<?php echo esc_url( $promise['btn1_url'] ); ?>"><?php echo higer_about_icon( 'moon', 15 ); // phpcs:ignore ?> <?php echo esc_html( $promise['btn1'] ); ?></a>
					<a class="ha-btn-outline" href="<?php echo esc_url( $promise['btn2_url'] ); ?>"><?php echo esc_html( $promise['btn2'] ); ?> <?php echo higer_about_icon( 'arrow-l', 14 ); // phpcs:ignore ?></a>
				</div>
			</div>
			<aside class="ha-promise-card" aria-label="اطلاعات شوروم و دفتر مرکزی">
				<h3><?php echo higer_about_icon( 'store', 17 ); // phpcs:ignore ?> شوروم و دفتر مرکزی</h3>
				<?php if ( ! empty( $store['support_hours'] ) ) : ?>
					<div class="ha-support-badge"><?php echo higer_about_icon( 'headset', 16 ); // phpcs:ignore ?><span><?php echo esc_html( $store['support_hours'] ); ?></span></div>
				<?php endif; ?>
				<p><?php echo higer_about_icon( 'pin', 14 ); // phpcs:ignore ?> <span><?php echo esc_html( $store['address'] ); ?></span></p>
				<p><?php echo higer_about_icon( 'clock', 14 ); // phpcs:ignore ?> <span><?php echo esc_html( $store['hours'] ); ?></span></p>

				<?php if ( $map_providers ) : ?>
				<div class="ha-map-block">
					<strong class="ha-map-caption">مسیریابی</strong>
					<nav class="ha-map-links" aria-label="مسیریابی به فروشگاه هیگر">
						<?php foreach ( $map_providers as $provider_key => $provider ) : ?>
							<a class="ha-map-link" href="<?php echo esc_url( $provider['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( 'مسیریابی با ' . $provider['label'] . ' (در تب جدید)' ); ?>" title="<?php echo esc_attr( $provider['label'] ); ?>">
								<?php echo higer_about_map_icon( $provider_key ); // phpcs:ignore ?>
								<span><?php echo esc_html( $provider['label'] ); ?></span>
							</a>
						<?php endforeach; ?>
					</nav>
				</div>
				<?php endif; ?>

				<div class="ha-phones">
					<a class="ha-phone" href="<?php echo esc_url( $store['tel'] ); ?>"><?php echo esc_html( $store['phone'] ); ?></a>
					<?php if ( ! empty( $store['landline'] ) && ! empty( $store['land_tel'] ) ) : ?>
						<span class="ha-phone-sep" aria-hidden="true"></span>
						<a class="ha-phone is-land" href="<?php echo esc_url( $store['land_tel'] ); ?>"><?php echo esc_html( $store['landline'] ); ?></a>
					<?php endif; ?>
				</div>

				<?php
				$ha_socials = array();
				foreach ( ( isset( $cfg['socials'] ) ? (array) $cfg['socials'] : array() ) as $ha_soc ) {
					if ( ! empty( $ha_soc['url'] ) ) {
						$ha_socials[] = $ha_soc;
					}
				}
				if ( $ha_socials ) : ?>
				<div class="ha-social">
					<span>همراه هیگر باشید</span>
					<div class="ha-social-links">
						<?php foreach ( $ha_socials as $ha_soc ) : ?>
							<a href="<?php echo esc_url( $ha_soc['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $ha_soc['label'] . ' ' . $brand['name'] ); ?>"><?php echo higer_about_icon( $ha_soc['key'], 15 ); // phpcs:ignore ?> <span><?php echo esc_html( $ha_soc['label'] ); ?></span></a>
						<?php endforeach; ?>
					</div>
				</div>
				<?php endif; ?>
			</aside>
		</div>
	</section>

	<?php if ( ! empty( $beh['structured_data'] ) ) :
		$schema = array(
			'@context' => 'https://schema.org',
			'@graph'   => array(
				array( '@type' => 'AboutPage', 'name' => 'درباره ' . $brand['name'], 'url' => ( function_exists( 'get_queried_object_id' ) && get_queried_object_id() ) ? get_permalink( get_queried_object_id() ) : $home ),
				array(
					'@type'        => 'Organization',
					'name'         => $brand['name'],
					'alternateName'=> $brand['en'],
					'url'          => $home,
					'logo'         => $logo_src,
					'foundingDate' => $brand['founding_year'],
					'telephone'    => str_replace( 'tel:', '', $store['tel'] ),
					'address'      => array( '@type' => 'PostalAddress', 'streetAddress' => $store['address'], 'addressLocality' => 'بابل', 'addressRegion' => 'مازندران', 'addressCountry' => 'IR' ),
				),
			),
		);
		$same_as = array();
		foreach ( ( isset( $cfg['socials'] ) ? (array) $cfg['socials'] : array() ) as $ha_soc ) {
			if ( ! empty( $ha_soc['profile'] ) && ! empty( $ha_soc['url'] ) ) {
				$same_as[] = $ha_soc['url'];
			}
		}
		if ( $same_as ) {
			$schema['@graph'][1]['sameAs'] = $same_as;
		}
		?>
		<script type="application/ld+json"><?php echo wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?></script>
	<?php endif; ?>
</div>
		<?php
		return (string) ob_get_clean();
	}
}

if ( function_exists( 'add_shortcode' ) && ! shortcode_exists( 'higer_about' ) ) {
	add_shortcode( 'higer_about', 'higer_about_render' );
}

/* حالت بدون المنتور: جایگزینی خودکار محتوای برگه درباره ما */
if ( ! function_exists( 'higer_about_auto_content' ) ) {
	function higer_about_auto_content( $content ) {
		$cfg = higer_about_config();
		if ( empty( $cfg['behavior']['auto_content'] ) || ! function_exists( 'is_page' ) || ! is_page( $cfg['behavior']['page_slug'] ) || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		return higer_about_render();
	}
	if ( function_exists( 'add_filter' ) ) {
		add_filter( 'the_content', 'higer_about_auto_content', 20 );
	}
}
