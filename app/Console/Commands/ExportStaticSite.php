<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ExportStaticSite extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'site:export {--dist=dist : The target output directory relative to project root}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export the website as pure static HTML, CSS, JS, and images (no PHP or Laravel needed on production).';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🚀 Starting Static Site Export...');

        // 1. Ensure Vite production assets are built
        $hotFile = public_path('hot');
        if (File::exists($hotFile)) {
            File::delete($hotFile);
        }

        if (!File::exists(public_path('build/manifest.json'))) {
            $this->warn('⚠️ Production build not found. Running "npm run build"...');
            exec('npm run build');
        }

        // 2. Prepare target dist folder
        $distDir = $this->option('dist');
        $distPath = base_path($distDir);

        if (File::exists($distPath)) {
            $this->info("Cleaning existing {$distDir} directory...");
            File::deleteDirectory($distPath);
        }
        File::makeDirectory($distPath, 0755, true);

        // 3. Copy static asset folders
        $this->info('📦 Copying compiled assets, images, and icons...');

        // Copy build directory (CSS, JS, Fonts)
        if (File::exists(public_path('build'))) {
            File::copyDirectory(public_path('build'), $distPath . '/build');
        }

        // Copy images directory
        if (File::exists(public_path('images'))) {
            File::copyDirectory(public_path('images'), $distPath . '/images');
        }

        // Copy standalone root assets (favicon, robots, etc.)
        $rootAssets = ['favicon.png', 'favicon.ico', 'robots.txt'];
        foreach ($rootAssets as $asset) {
            if (File::exists(public_path($asset))) {
                File::copy(public_path($asset), $distPath . '/' . $asset);
            }
        }

        // Google Search Console HTML verification file(s), e.g. public/google1234abcd.html
        foreach (File::glob(public_path('google*.html')) as $verificationFile) {
            File::copy($verificationFile, $distPath . '/' . basename($verificationFile));
        }

        // 4. Render English Version (Default / index.html)
        $this->info('📄 Generating English static page (index.html)...');
        app()->setLocale('en');
        $htmlEn = view('home', ['locale' => 'en'])->render();
        $htmlEn = $this->sanitizeStaticHtml($htmlEn, 'en', 'home');
        File::put($distPath . '/index.html', $htmlEn);

        // 4b. Render English Careers Page (careers.html & careers/index.html)
        $this->info('📄 Generating English Careers static page (careers/index.html & careers.html)...');
        $careersEn = view('careers', ['locale' => 'en'])->render();
        $careersEn = $this->sanitizeStaticHtml($careersEn, 'en', 'careers');
        File::put($distPath . '/careers.html', $careersEn);
        File::makeDirectory($distPath . '/careers', 0755, true);
        File::put($distPath . '/careers/index.html', $careersEn);

        // 5. Render Indonesian Version (/id/index.html & /id.html)
        $this->info('📄 Generating Indonesian static page (id/index.html & id.html)...');
        app()->setLocale('id');
        $htmlId = view('home', ['locale' => 'id'])->render();
        $htmlId = $this->sanitizeStaticHtml($htmlId, 'id', 'home');

        File::put($distPath . '/id.html', $htmlId);
        File::makeDirectory($distPath . '/id', 0755, true);
        File::put($distPath . '/id/index.html', $htmlId);

        // 5b. Render Indonesian Careers Page (/id/careers/index.html & /id/careers.html)
        $this->info('📄 Generating Indonesian Careers static page (id/careers/index.html & id/careers.html)...');
        $careersId = view('careers', ['locale' => 'id'])->render();
        $careersId = $this->sanitizeStaticHtml($careersId, 'id', 'careers');
        File::put($distPath . '/id/careers.html', $careersId);
        File::makeDirectory($distPath . '/id/careers', 0755, true);
        File::put($distPath . '/id/careers/index.html', $careersId);

        // 6. Create fallback 404 & hosting helper files
        File::put($distPath . '/404.html', $htmlEn);
        File::put($distPath . '/.nojekyll', ''); // For GitHub Pages

        // 7. Generate sitemap.xml (with hreflang alternates for EN / ID)
        $this->info('🗺️  Generating sitemap.xml...');
        File::put($distPath . '/sitemap.xml', $this->buildSitemap());

        $this->newLine();
        $this->info('✅ Export completed successfully!');
        $this->line("📁 Output directory: <comment>{$distPath}</comment>");
        $this->newLine();

        $this->line('Generated files:');
        $this->line('  ├── index.html             (English Homepage)');
        $this->line('  ├── careers/index.html     (English Careers Page)');
        $this->line('  ├── id.html                (Indonesian Homepage)');
        $this->line('  ├── id/index.html          (Indonesian Sub-path)');
        $this->line('  ├── id/careers/index.html  (Indonesian Careers Page)');
        $this->line('  ├── 404.html               (Fallback Page)');
        $this->line('  ├── build/                 (Production CSS, JS, and Web Fonts)');
        $this->line('  └── images/                (Optimized Logo & Graphics)');
        $this->newLine();

        $this->info('How to deploy:');
        $this->line('  1. Vercel / Netlify / Cloudflare Pages:');
        $this->line("     Upload or set publish directory to \"{$distDir}\".");
        $this->line('  2. GitHub Pages:');
        $this->line("     Push the contents of \"{$distDir}\" to the gh-pages branch.");
        $this->line('  3. Shared Hosting / cPanel (Apache / Nginx):');
        $this->line("     Upload the contents of \"{$distDir}\" directly into your public_html folder.");
        $this->line('     No PHP, Laravel, or MySQL server is required on the host!');

        return Command::SUCCESS;
    }

    /**
     * Public production URL used in sitemap.xml. Keep in sync with
     * resources/views/components/layout.blade.php and public/robots.txt.
     */
    protected const SITE_URL = 'https://artenu.id';

    /**
     * Build sitemap.xml for every exported page in both locales.
     */
    protected function buildSitemap(): string
    {
        // page path => [changefreq, priority]
        $pages = [
            '' => ['monthly', '1.0'],
            'careers/' => ['monthly', '0.7'],
        ];
        $lastmod = now()->toDateString();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

        foreach ($pages as $path => [$changefreq, $priority]) {
            $enUrl = self::SITE_URL . '/' . $path;
            $idUrl = self::SITE_URL . '/id/' . $path;

            foreach ([$enUrl, $idUrl] as $loc) {
                $xml .= "  <url>\n";
                $xml .= "    <loc>{$loc}</loc>\n";
                $xml .= "    <xhtml:link rel=\"alternate\" hreflang=\"en\" href=\"{$enUrl}\"/>\n";
                $xml .= "    <xhtml:link rel=\"alternate\" hreflang=\"id\" href=\"{$idUrl}\"/>\n";
                $xml .= "    <xhtml:link rel=\"alternate\" hreflang=\"x-default\" href=\"{$enUrl}\"/>\n";
                $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
                $xml .= "    <changefreq>{$changefreq}</changefreq>\n";
                $xml .= "    <priority>{$priority}</priority>\n";
                $xml .= "  </url>\n";
            }
        }

        return $xml . "</urlset>\n";
    }

    /**
     * Clean up and transform rendered HTML into standalone static links.
     */
    protected function sanitizeStaticHtml(string $html, string $locale, string $page = 'home'): string
    {
        // 1. Remove local development hostnames (e.g. http://localhost:8000, http://127.0.0.1:8000)
        $baseUrl = url('/');
        $html = str_replace($baseUrl, '', $html);
        $html = str_replace(['http://localhost:8000', 'http://127.0.0.1:8000', 'http://localhost'], '', $html);

        // 2. Adjust language switcher links for static hosting
        $idTarget = $page === 'careers' ? '/id/careers/' : '/id/';
        $enTarget = $page === 'careers' ? '/careers/' : '/';
        $html = preg_replace('/href="[^"]*\/lang\/id"/i', 'href="' . $idTarget . '"', $html);
        $html = preg_replace('/href="[^"]*\/lang\/en"/i', 'href="' . $enTarget . '"', $html);

        // 3. Ensure internal page & section links point to the right locale path in static export
        if ($locale === 'id') {
            $html = str_replace('href="/careers"', 'href="/id/careers/"', $html);
            $html = str_replace('href=""', 'href="/id/"', $html);
            $html = preg_replace('/href="#(hero|tentang|pendekatan|layanan|portofolio|kontak)"/', $page === 'careers' ? 'href="/id/#$1"' : 'href="#$1"', $html);
            $html = str_replace('<a href="/" class="group flex items-center', '<a href="/id/" class="group flex items-center', $html);
            $html = str_replace('<a href="/" class="inline-block', '<a href="/id/" class="inline-block', $html);
        } else {
            $html = str_replace('href="/careers"', 'href="/careers/"', $html);
            $html = str_replace('href=""', 'href="/"', $html);
            if ($page === 'careers') {
                $html = preg_replace('/href="#(hero|tentang|pendekatan|layanan|portofolio|kontak)"/', 'href="/#$1"', $html);
            }
        }

        return $html;
    }
}

