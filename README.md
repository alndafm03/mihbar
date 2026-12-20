# Mihbar — محبر

An Arabic publishing and reading platform built with Laravel 12 and Blade, with a contemporary Arabic literary visual identity.

## Features

- Article creation, editing and reading.
- Editorial categories, covers, introductions and featured articles.
- User profiles, follows, comments and reactions.
- Reporting and administrative moderation.
- Browser-local saved articles.

## Technology stack

PHP 8.2+, Laravel 12, Blade, CSS, JavaScript, Vite, SQLite or MySQL.

## Getting started

For a fresh local installation:

```bash
git clone https://github.com/alndafm03/mihbar.git
cd mihbar
composer install
cp .env.example .env
php artisan key:generate
php -r "if (!file_exists('database/database.sqlite')) touch('database/database.sqlite');"
php artisan migrate
php artisan serve
```

For frontend development, run `npm ci` and `npm run dev` (or `npm run build`).

Optional demo data: `php artisan db:seed --class=MihbarDemoSeeder` on an empty local database only. Never use demo credentials in production.

## Reading demo

<img src="public/mihbar/icon.svg" width="56" alt="Mihbar logo">

```mermaid
flowchart LR
    Catalog["المقالات"] --> Read["قراءة مقال"]
    Read --> Save["حفظ في المتصفح"]
    Save --> Saved["المحفوظات"]
    Saved --> Read
```

1. On a local installation with sample articles, open `/articles` and select a title.
2. Save the article, then open `/saved` and refresh. The same browser profile should retain the entry.
3. Open `/saved` in a fresh browser profile. Expect the empty state **احفظ مقالًا لتعود إليه هنا.**
4. Return to the first profile and remove the saved entry.

The [browser script](public/mihbar/site.js) stores the list under `mihbar.saved`. The [saved page](resources/views/saved.blade.php) provides the list container and empty state.

## Design and architecture

- [Arabic visual identity guide](محبر.md)
- Article and social workflows: `app/Http/Controllers/` and `app/Models/`
- Blade templates: `resources/views/`
- Styles and scripts: `resources/css/` and `resources/js/`
- Brand assets: `public/mihbar/`

Saved articles are currently browser-local and do not synchronize across devices. The previous documentation records local testing; this revision does not independently rerun it.

## Detailed documentation (Arabic)

مشروع Laravel 12 وBlade. استُكملت مجلدات bootstrap وconfig وstorage وملفات الدخول والاختبارات من هيكل Laravel 12.x الرسمي. راجع محبر.md لدليل الهوية. يتضمن public/mihbar الخطوط وتراخيصها والشعار وأغلفة القراءة والبطاقات والمشاركة. ملفات Vite المبنية مرفقة، ويعمل القالب أيضًا من ملفات CSS وJS الاحتياطية إذا غاب بيان البناء.

## تحديث مشروع قائم

احتفظ بنسخة احتياطية من قاعدة البيانات والكود. ادمج app/Models/Article.php وapp/Http/Controllers/ArticleController.php وroutes/web.php ومجلد resources وpublic/mihbar وترحيل add_editorial_fields_to_articles. احتفظ بملف .env ومفتاح APP_KEY الحاليين. لا تستبدل إعداداتك المحلية أو ملفات Laravel المخصصة لديك. نفّذ من جذر المشروع بعد الدمج

```sh
php artisan migrate
php artisan view:clear
npm install
npm run build
```

يضيف الترحيل حقولًا اختيارية فقط. تظهر المقالات السابقة ضمن «منوّعات» مع رسوم تلقائية. عند تعديل مقال، اختر القسم والغلاف وأضف مقدمة إن رغبت. يتيح حساب المدير تعيين مقال للرئيسية من أسفل نص المقال أو إلغاء الاختيار. تظل أولوية العرض لأحدث مقال عند غياب اختيار المحرّر. المحفوظات روابط محلية في المتصفح تتشاركها الحسابات على الجهاز نفسه ولا تتزامن بين الأجهزة.

## تشغيل نسخة جديدة محليًا

تحتاج PHP 8.2 أو أحدث وComposer وامتدادات Laravel وقاعدة SQLite أو MySQL. هذه الأوامر لنُسخة جديدة فقط، وتشغّل SQLite افتراضيًا.

```sh
composer install
cp .env.example .env
php artisan key:generate
php -r "if (!file_exists('database/database.sqlite')) touch('database/database.sqlite');"
php artisan migrate
php artisan serve
```

لاستخدام MySQL اضبط الاتصال في .env قبل الترحيل. لا ترفع ملف .env. اجعل جذر خادم الويب public وأوقف APP_DEBUG في الإنتاج.

لتجربة أمثلة المعاينة في قاعدة محلية فارغة فقط شغّل الأمر التالي بعد الترحيل. ينشئ حسابات تجريبية بكلمات مرور معروفة، فلا تستخدمها في الإنتاج.

```sh
php artisan db:seed --class=MihbarDemoSeeder
```

للتطوير استخدم npm ci ثم npm run dev أو npm run build. المصادر في resources/css وresources/js. عند تعديل التصميم أعد بناء Vite. جرى التحقق محليًا من البناء والترحيلات وتصفّح القوالب والنشر والتعديل والحفظ على SQLite وChromium.

## رفع أغلفة المقالات

نفّذ `php artisan storage:link` مرة واحدة إذا لم يكن رابط public/storage موجودًا. احفظ مجلد storage/app/public/covers في مساحة دائمة قابلة للكتابة عند النشر. تظهر الصور علنًا. يقبل النموذج JPG وPNG وWebP بحد أقصى ٢ ميغابايت و٦٠٠٠ بكسل لكل بُعد. اختر غلافًا مقترحًا أو تلقائيًا لإزالة الصورة المرفوعة عند حفظ التعديل.
