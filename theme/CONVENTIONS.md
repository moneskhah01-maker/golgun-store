# Golgun theme — shared conventions (read before writing any file)

Source design: `E:\VeeJay\Golgun\design-source` (static HTML/CSS/JS, English, brand "Sève").
Target: WordPress classic theme at `E:\VeeJay\Golgun\theme\golgun`, Persian, RTL (`<html dir="rtl" lang="fa-IR">`), brand **گلگون** (Golgun).
Markup and class names stay EXACTLY as in the design so the CSS keeps working. Only text is translated and links/images are rewritten.

## PHP helpers (defined in inc/helpers.php — just call them)
- `gg_url('home'|'shop'|'categories'|'cart'|'checkout'|'account'|'journal'|'about'|'contact'|'faq')` → absolute URL (already escaped-safe; still wrap in `esc_url()`).
- `gg_url('shop', ['cat'=>'serums'])`, `gg_url('shop', ['concern'=>'dryness'])` → shop with query.
- `gg_product_url('discovery-set')` → product permalink by design slug.
- `gg_img('hero-woman.jpg')` → URL of `assets/img/hero-woman.jpg`.
- `gg_icon('arrow'|'plus'|'check'|'user'|'menu'|'swap')` → inline SVG string (echo it).
- Anchors inside FAQ keep their ids: `faq.html#shipping` → `gg_url('faq') . '#shipping'`, `#privacy`, `#terms`.

## Link map (design → theme)
index.html→home · shop.html→shop · categories.html→categories · product.html?p=X→gg_product_url('X') · cart.html→cart · checkout.html→checkout · account.html→account · blog.html→journal · article.html→the post permalink · about.html→about · contact.html→contact · faq.html→faq

## Persian writing rules
- Natural, warm, concise Persian (not word-for-word). Keep the meaning and every fact/number.
- Never use letter-spacing on Persian text; `.mono` labels become Persian words (CSS handles it).
- Use ZWNJ (نیم‌فاصله) correctly: «می‌شود»، «فرمول‌ها»، «پاک‌کننده».
- Keep prices, percentages, sizes and discount values exactly as in the design (€ stays €). Do not change any number.
- Latin INCI names (e.g. `Centella Asiatica Extract`) stay in Latin.
- "Sève" → «گلگون» everywhere. Remove "study rebuild" wording.
- The serif-italic accent `<span class="it">…</span>` stays around the equivalent Persian word.

## Glossary (use exactly these)
Products (design slug → Persian name):
- still-water-serum → سرم آب آرام
- moss-barrier-cream → کرم سد خزه
- dew-cleansing-milk → شیر پاک‌کن شبنم
- field-calm-oil → روغن آرامش دشت
- centella-water-gel → ژل آبرسان سنتلا
- cucumber-cooling-mist → میست خنک خیار
- discovery-set → ست آشنایی
- layer-ritual-trio → ست سه‌مرحله‌ای روتین

Categories: serums سرم‌ها · moisturisers مرطوب‌کننده‌ها · cleansers پاک‌کننده‌ها · oils روغن‌های صورت · mists میست‌ها · sets ست‌ها
Concerns: dryness خشکی · redness قرمزی · sensitivity حساسیت · barrier سد پوستی ضعیف
Ingredients: Aloe leaf juice آب برگ آلوئه‌ورا · Cucumber extract عصاره خیار · Centella extract عصاره سنتلا · Olive squalane اسکوالان زیتون · Oat kernel extract عصاره دانه جو دوسر · Plant glycerin گلیسیرین گیاهی · Shea butter کره شی · Jojoba oil روغن جوجوبا · Sunflower oil روغن آفتابگردان · Lavender oil روغن اسطوخودوس · Linalool لینالول · Spring water آب چشمه · Oat milk شیر جو دوسر · Ceramide NP سرامید NP · Vitamin E ویتامین E
UI words: Shop فروشگاه · Categories دسته‌ها · Journal مجله · Approach رویکرد ما · FAQ پرسش‌ها · Bag سبد · Avoiding فهرست پرهیز · Fits you مناسب شما · Contains X حاوی X · Add to bag افزودن به سبد · Checkout تسویه حساب · Account حساب کاربری · ingredients ماده · formula(s) فرمول · Discovery set ست آشنایی · avoid list فهرست پرهیز · greenhouse گلخانه · Subscribe عضویت · The monthly letter نامه ماهانه
Default avoid list: «اسطوخودوس»، «الکل».
