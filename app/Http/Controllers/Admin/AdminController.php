<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Services\ImageOptimizerService;
use App\Models\GlobalSetting;
use App\Models\NavMenu;
use App\Models\Page;
use App\Models\HomeSection;
use App\Models\HeroStat;
use App\Models\Milestone;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\Faq;
use App\Models\AboutSection;
use App\Models\ContactMessage;
use App\Models\AnalyticsStat;
use App\Models\WoodMaterial;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        $todayStr = now()->toDateString();
        $todayStat = AnalyticsStat::where('stat_date', $todayStr)->first();

        $stats = [
            'products_total' => Product::count(),
            'products_published' => Product::where('status', 'published')->count(),
            'products_draft' => Product::where('status', 'draft')->count(),
            'faqs_total' => Faq::count(),
            'messages_unread' => ContactMessage::where('is_read', false)->count(),
            'messages_total' => ContactMessage::count(),
            'home_sections_active' => HomeSection::where('is_visible', true)->count(),
            'home_sections_total' => HomeSection::count(),

            // Traffic & Click Stats
            'traffic_total' => (int) AnalyticsStat::sum('page_views'),
            'traffic_today' => (int) ($todayStat->page_views ?? 0),
            'visitors_total' => (int) AnalyticsStat::sum('unique_visitors'),
            'visitors_today' => (int) ($todayStat->unique_visitors ?? 0),
            'free_consultation_total' => (int) AnalyticsStat::sum('click_free_consultation'),
            'free_consultation_today' => (int) ($todayStat->click_free_consultation ?? 0),
            'get_in_touch_total' => (int) AnalyticsStat::sum('click_get_in_touch'),
            'get_in_touch_today' => (int) ($todayStat->click_get_in_touch ?? 0),
        ];

        // Build 30-day series
        $startDate = Carbon::today()->subDays(29);
        $rawDaily = AnalyticsStat::where('stat_date', '>=', $startDate->toDateString())
            ->get()
            ->keyBy(fn($item) => $item->stat_date->format('Y-m-d'));

        $chartSeries = [
            'labels' => [],
            'page_views' => [],
            'unique_visitors' => [],
            'click_free_consultation' => [],
            'click_get_in_touch' => [],
        ];

        for ($i = 29; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $key = $d->format('Y-m-d');
            $row = $rawDaily->get($key);

            $chartSeries['labels'][] = $d->format('d M');
            $chartSeries['page_views'][] = (int) ($row->page_views ?? 0);
            $chartSeries['unique_visitors'][] = (int) ($row->unique_visitors ?? 0);
            $chartSeries['click_free_consultation'][] = (int) ($row->click_free_consultation ?? 0);
            $chartSeries['click_get_in_touch'][] = (int) ($row->click_get_in_touch ?? 0);
        }

        $recentMessages = ContactMessage::latest()->take(5)->get();
        $homeSections = HomeSection::orderBy('sort_order')->get();

        return view('admin.dashboard', compact('stats', 'chartSeries', 'recentMessages', 'homeSections'));
    }

    public function resetAnalytics()
    {
        AnalyticsStat::truncate();
        return back()->with('success', 'Data statistik trafik & klik berhasil di-reset ke 0.');
    }

    // ==========================================
    // GLOBAL SETTINGS & MENU MANAGER
    // ==========================================
    public function settings()
    {
        $settings = GlobalSetting::getMap();
        $menus = NavMenu::orderBy('location')->orderBy('sort_order')->get()->groupBy('location');
        return view('admin.settings', compact('settings', 'menus'));
    }

    public function updateSettings(Request $request)
    {
        $inputs = $request->except(['_token', 'navbar_logo_file', 'footer_logo_file', 'site_favicon_file', 'navbar_catalog_file']);
        foreach ($inputs as $key => $val) {
            GlobalSetting::updateOrCreate(
                ['setting_key' => $key],
                ['setting_value' => $val ?? '']
            );
        }

        // Boolean checkboxes
        foreach (['navbar_dropdown_enabled', 'navbar_cta_download', 'footer_show_contact_bar', 'contact_email_notify', 'wa_badge_enabled', 'wa_badge_arrow_enabled'] as $boolKey) {
            GlobalSetting::updateOrCreate(
                ['setting_key' => $boolKey],
                ['setting_value' => $request->has($boolKey) ? '1' : '0']
            );
        }

        if ($request->hasFile('navbar_logo_file')) {
            $path = ImageOptimizerService::upload($request->file('navbar_logo_file'), 'branding');
            GlobalSetting::setVal('navbar_logo_image', $path, 'header', 'Upload Logo Navbar', 'image');
            GlobalSetting::setVal('navbar_logo_type', 'image', 'header', 'Tipe Logo Navbar');
        }

        if ($request->hasFile('site_favicon_file')) {
            $path = ImageOptimizerService::upload($request->file('site_favicon_file'), 'branding');
            GlobalSetting::setVal('site_favicon', $path, 'header', 'Favicon / Site Icon', 'image');
        }

        if ($request->hasFile('footer_logo_file')) {
            $path = ImageOptimizerService::upload($request->file('footer_logo_file'), 'branding');
            GlobalSetting::setVal('footer_logo_image', $path, 'footer', 'Logo Besar Footer', 'image');
        }

        if ($request->hasFile('navbar_catalog_file')) {
            $catFile = $request->file('navbar_catalog_file');
            $catName = time() . '_' . \Illuminate\Support\Str::random(5) . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '', $catFile->getClientOriginalName());
            $catDest = public_path('uploads/catalogs');
            if (!file_exists($catDest)) {
                mkdir($catDest, 0755, true);
            }
            $catFile->move($catDest, $catName);
            $catPath = 'uploads/catalogs/' . $catName;
            GlobalSetting::setVal('navbar_catalog_file', $catPath, 'header', 'File Dokumen Katalog', 'file');
            GlobalSetting::setVal('navbar_cta_url', $catPath, 'header', 'URL Tombol CTA Kanan', 'text');
        }

        return back()->with('success', 'Global Settings berhasil diperbarui (Real-time).');
    }

    public function storeMenu(Request $request)
    {
        $data = $request->validate([
            'label' => 'required|string|max:120',
            'url' => 'required|string|max:255',
            'location' => 'required|string|max:50',
            'css_class' => 'nullable|string|max:150',
            'sort_order' => 'nullable|integer',
        ]);

        $defaultCss = match ($data['location']) {
            'navbar' => 'nav_links hide-tablet w-nav-link',
            'footer_col_1', 'footer_col_2', 'footer_col_3' => 'footer_link w-inline-block',
            default => 'nav_dropdown-link w-dropdown-link',
        };

        NavMenu::create([
            'label' => $data['label'],
            'url' => $data['url'],
            'location' => $data['location'],
            'css_class' => $data['css_class'] ?: $defaultCss,
            'sort_order' => $data['sort_order'] ?? 99,
            'is_active' => true,
        ]);

        return back()->with('success', 'Item menu berhasil ditambahkan.');
    }

    public function updateMenu(Request $request, NavMenu $menu)
    {
        $data = $request->validate([
            'label' => 'required|string|max:120',
            'url' => 'required|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);
        $menu->update([
            'label' => $data['label'],
            'url' => $data['url'],
            'sort_order' => $data['sort_order'] ?? $menu->sort_order,
            'is_active' => $request->has('is_active'),
        ]);
        return back()->with('success', 'Menu berhasil diperbarui.');
    }

    public function deleteMenu(NavMenu $menu)
    {
        $menu->delete();
        return back()->with('success', 'Menu berhasil dihapus.');
    }

    // ==========================================
    // HOME PAGE BUILDER & SECTION MANAGER
    // ==========================================
    public function homeBuilder()
    {
        $sections = HomeSection::orderBy('sort_order')->get()->keyBy('section_key');
        $orderedSections = HomeSection::orderBy('sort_order')->get();
        $heroStats = HeroStat::orderBy('sort_order')->get();
        $milestones = Milestone::orderBy('sort_order')->get();
        $products = Product::orderBy('sort_order')->get();
        $faqs = Faq::orderBy('sort_order')->get();
        $woodMaterials = WoodMaterial::orderBy('sort_order')->get();

        return view('admin.home-builder', compact(
            'sections', 'orderedSections', 'heroStats', 'milestones', 'products', 'faqs', 'woodMaterials'
        ));
    }

    public function toggleHomeSection(Request $request, HomeSection $section)
    {
        $section->update(['is_visible' => !$section->is_visible]);
        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'is_visible' => $section->is_visible]);
        }
        return back()->with('success', "Status visibilitas section '{$section->section_label}' berhasil diubah.");
    }

    public function reorderHomeSections(Request $request)
    {
        $order = $request->input('order', []);
        foreach ($order as $idx => $id) {
            HomeSection::where('id', $id)->update(['sort_order' => $idx + 1]);
        }
        return response()->json(['success' => true]);
    }

    public function updateHomeSection(Request $request, HomeSection $section)
    {
        $data = $request->only([
            'section_number', 'section_label', 'title', 'subtitle',
            'description', 'button_text', 'button_url',
            'image_1_caption', 'image_2_caption', 'sort_order'
        ]);
        $data['is_visible'] = $request->has('is_visible');

        if ($request->hasFile('image_1_file')) {
            $data['image_1'] = ImageOptimizerService::upload($request->file('image_1_file'), 'home');
        }
        if ($request->hasFile('image_2_file')) {
            $data['image_2'] = ImageOptimizerService::upload($request->file('image_2_file'), 'home');
        }

        $extra = $section->extra_json ?? [];
        if ($request->has('extra')) {
            foreach ($request->input('extra', []) as $k => $v) {
                $extra[$k] = $v;
            }
        }

        // Handle Events items if updating events section
        if ($section->section_key === 'events' && $request->has('events_items')) {
            $items = $request->input('events_items', []);
            foreach ($items as $i => &$item) {
                if ($request->hasFile("events_files.{$i}")) {
                    $item['image'] = ImageOptimizerService::upload($request->file("events_files.{$i}"), 'home');
                }
            }
            $extra['items'] = array_values($items);
        }

        $data['extra_json'] = $extra;
        $section->update($data);

        // If Featured Products checklist submitted
        if ($section->section_key === 'featured_products' && $request->has('featured_product_ids_present')) {
            $ids = $request->input('featured_product_ids', []);
            Product::query()->update(['is_featured_home' => false]);
            if (!empty($ids)) {
                Product::whereIn('id', $ids)->update(['is_featured_home' => true]);
            }
        }

        // If Featured FAQs checklist submitted
        if ($section->section_key === 'faqs' && $request->has('featured_faq_ids_present')) {
            $ids = $request->input('featured_faq_ids', []);
            Faq::query()->update(['is_featured_home' => false]);
            if (!empty($ids)) {
                Faq::whereIn('id', $ids)->update(['is_featured_home' => true]);
            }
        }

        return back()->with('success', "Section '{$section->section_label}' berhasil diperbarui.");
    }

    // Hero Stats CRUD
    public function storeHeroStat(Request $request)
    {
        $data = $request->validate([
            'stat_number' => 'required|string|max:50',
            'stat_label' => 'required|string|max:120',
            'sort_order' => 'nullable|integer',
        ]);
        HeroStat::create([
            'stat_number' => $data['stat_number'],
            'stat_label' => $data['stat_label'],
            'sort_order' => $data['sort_order'] ?? (HeroStat::max('sort_order') + 1),
            'is_active' => true,
        ]);
        return back()->with('success', 'Angka Statistik Hero berhasil ditambahkan.');
    }

    public function bulkUpdateHeroStats(Request $request)
    {
        $statsData = $request->input('stats', []);
        foreach ($statsData as $id => $data) {
            $stat = HeroStat::find($id);
            if ($stat) {
                $stat->update([
                    'stat_number' => $data['stat_number'] ?? $stat->stat_number,
                    'stat_label' => $data['stat_label'] ?? $stat->stat_label,
                    'sort_order' => isset($data['sort_order']) ? (int)$data['sort_order'] : $stat->sort_order,
                    'is_active' => !empty($data['is_active']),
                ]);
            }
        }
        return back()->with('success', 'Semua Angka Statistik Hero berhasil disimpan.');
    }

    public function updateHeroStat(Request $request, HeroStat $stat)
    {
        $stat->update([
            'stat_number' => $request->input('stat_number', $stat->stat_number),
            'stat_label' => $request->input('stat_label', $stat->stat_label),
            'sort_order' => $request->input('sort_order', $stat->sort_order),
            'is_active' => $request->has('is_active'),
        ]);
        return back()->with('success', 'Statistik Hero berhasil diperbarui.');
    }

    public function deleteHeroStat(HeroStat $stat)
    {
        $stat->delete();
        return back()->with('success', 'Statistik Hero berhasil dihapus.');
    }

    // Milestones CRUD (Section 02)
    public function storeMilestone(Request $request)
    {
        $data = $request->validate([
            'headline' => 'required|string|max:200',
            'description' => 'required|string|max:1000',
            'sort_order' => 'nullable|integer',
        ]);

        $headline = trim($data['headline']);
        Milestone::create([
            'headline' => $headline,
            'number_value' => $headline,
            'symbol' => '',
            'description' => $data['description'],
            'sort_order' => $data['sort_order'] ?? (Milestone::max('sort_order') + 1),
            'is_active' => true,
        ]);
        return back()->with('success', 'Blok Milestone baru berhasil ditambahkan.');
    }

    public function bulkUpdateMilestones(Request $request)
    {
        $milestonesData = $request->input('milestones', []);
        foreach ($milestonesData as $id => $data) {
            $milestone = Milestone::find($id);
            if ($milestone) {
                $headline = trim($data['headline'] ?? ($milestone->headline ?: $milestone->number_value));
                $milestone->update([
                    'headline' => $headline,
                    'number_value' => $headline,
                    'symbol' => '',
                    'description' => $data['description'] ?? $milestone->description,
                    'sort_order' => isset($data['sort_order']) ? (int)$data['sort_order'] : $milestone->sort_order,
                    'is_active' => !empty($data['is_active']),
                ]);
            }
        }
        return back()->with('success', 'Semua Blok Milestones Section 02 berhasil disimpan.');
    }

    public function updateMilestone(Request $request, Milestone $milestone)
    {
        $headline = trim($request->input('headline', $request->input('number_value', $milestone->headline ?: $milestone->number_value)));
        $milestone->update([
            'headline' => $headline,
            'number_value' => $headline,
            'symbol' => '',
            'description' => $request->input('description', $milestone->description),
            'sort_order' => $request->input('sort_order', $milestone->sort_order),
            'is_active' => $request->has('is_active'),
        ]);
        return back()->with('success', 'Blok Milestone berhasil diperbarui.');
    }

    public function deleteMilestone(Milestone $milestone)
    {
        $milestone->delete();
        return back()->with('success', 'Blok Milestone berhasil dihapus.');
    }

    // Wood Materials (Section 03 Marquee Showcase)
    public function storeWoodMaterial(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'subtitle' => 'nullable|string|max:150',
            'category' => 'required|string|in:solid_wood,veneer,engineering_wood',
            'image_file' => 'nullable|image|max:5120',
            'sort_order' => 'nullable|integer',
        ]);

        $imagePath = 'uploads/materials/wood_solid_teak.webp';
        if ($request->hasFile('image_file')) {
            $imagePath = ImageOptimizerService::upload($request->file('image_file'), 'materials');
        }

        WoodMaterial::create([
            'category' => $data['category'],
            'name' => trim($data['name']),
            'subtitle' => !empty($data['subtitle']) ? trim($data['subtitle']) : null,
            'image' => $imagePath,
            'sort_order' => $data['sort_order'] ?? (WoodMaterial::where('category', $data['category'])->max('sort_order') + 1),
            'is_active' => true,
        ]);

        return back()->with('success', 'Sampel Material Kayu berhasil ditambahkan.');
    }

    public function bulkUpdateWoodMaterials(Request $request)
    {
        $materialsData = $request->input('materials', []);
        foreach ($materialsData as $id => $data) {
            $material = WoodMaterial::find($id);
            if ($material) {
                $imagePath = $material->image;
                if ($request->hasFile("materials.{$id}.image_file")) {
                    $imagePath = ImageOptimizerService::upload($request->file("materials.{$id}.image_file"), 'materials');
                }
                $material->update([
                    'category' => $data['category'] ?? $material->category,
                    'name' => trim($data['name'] ?? $material->name),
                    'subtitle' => isset($data['subtitle']) ? trim($data['subtitle']) : $material->subtitle,
                    'image' => $imagePath,
                    'sort_order' => isset($data['sort_order']) ? (int)$data['sort_order'] : $material->sort_order,
                    'is_active' => !empty($data['is_active']),
                ]);
            }
        }
        return back()->with('success', 'Semua Sampel Material Kayu (Section 03) berhasil disimpan.');
    }

    public function deleteWoodMaterial(WoodMaterial $material)
    {
        $material->delete();
        return back()->with('success', 'Sampel Material Kayu berhasil dihapus.');
    }

    // ==========================================
    // MASTER DATA PRODUK (OUR PRODUCT)
    // ==========================================
    public function products()
    {
        $products = Product::with('category')->orderBy('sort_order')->get();
        $categories = ProductCategory::orderBy('sort_order')->get();
        $page = Page::where('page_key', 'products')->first();
        return view('admin.products.index', compact('products', 'categories', 'page'));
    }

    public function createProduct()
    {
        $categories = ProductCategory::orderBy('sort_order')->get();
        $product = new Product([
            'status' => 'published',
            'is_featured_home' => true,
            'location_label' => 'Location',
            'location_text' => 'Chicago, Illinois, United Stated',
            'work_type_label' => 'Type of Work:',
            'work_type_text' => 'Residencial',
            'view_link_text' => 'View project',
            'sort_order' => Product::max('sort_order') + 1,
            'specifications_json' => [
                ['label' => 'Material', 'value' => 'Solid Wood'],
                ['label' => 'Dimensions', 'value' => 'Custom Fit'],
            ],
        ]);
        return view('admin.products.form', compact('product', 'categories'));
    }

    public function storeProduct(Request $request)
    {
        return $this->saveProduct($request, new Product());
    }

    public function editProduct(Product $product)
    {
        $categories = ProductCategory::orderBy('sort_order')->get();
        return view('admin.products.form', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        return $this->saveProduct($request, $product);
    }

    protected function saveProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:product_categories,id',
            'detail_heading' => 'nullable|string|max:255',
            'short_description' => 'nullable|string',
            'location_label' => 'nullable|string|max:100',
            'location_text' => 'nullable|string|max:255',
            'work_type_label' => 'nullable|string|max:100',
            'work_type_text' => 'nullable|string|max:255',
            'view_link_text' => 'nullable|string|max:100',
            'full_description' => 'nullable|string',
            'status' => 'required|in:draft,published',
            'sort_order' => 'nullable|integer',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        $slug = $validated['slug'] ? Str::slug($validated['slug']) : Str::slug($validated['title']);
        $slugCheck = Product::where('slug', $slug)->when($product->exists, fn($q) => $q->where('id', '!=', $product->id))->exists();
        if ($slugCheck) {
            $slug .= '-' . rand(2, 99);
        }

        $product->fill($validated);
        $product->slug = $slug;
        $product->is_featured_home = $request->has('is_featured_home');
        $product->sort_order = $validated['sort_order'] ?? ($product->sort_order ?: 1);

        // Dynamic Specifications
        $specs = [];
        $specLabels = $request->input('spec_label', []);
        $specValues = $request->input('spec_value', []);
        foreach ($specLabels as $i => $lbl) {
            if (trim((string)$lbl) !== '' || trim((string)($specValues[$i] ?? '')) !== '') {
                $specs[] = [
                    'label' => trim((string)$lbl),
                    'value' => trim((string)($specValues[$i] ?? '')),
                ];
            }
        }
        $product->specifications_json = $specs;

        // Upload images (Auto-compressed to .webp)
        if ($request->hasFile('featured_image_file')) {
            $path = ImageOptimizerService::upload($request->file('featured_image_file'), 'products');
            $product->featured_image = $path;
            if (!$product->home_card_image) {
                $product->home_card_image = $path;
            }
        }
        if ($request->hasFile('home_card_image_file')) {
            $product->home_card_image = ImageOptimizerService::upload($request->file('home_card_image_file'), 'products');
        }
        if ($request->hasFile('hero_image_file')) {
            $product->hero_image = ImageOptimizerService::upload($request->file('hero_image_file'), 'products');
        }
        if ($request->hasFile('overview_image_file')) {
            $product->overview_image = ImageOptimizerService::upload($request->file('overview_image_file'), 'products');
        }

        // Gallery Images
        $existingGallery = $request->input('existing_gallery', []);
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $gFile) {
                $existingGallery[] = ImageOptimizerService::upload($gFile, 'products/gallery');
            }
        }
        $product->gallery_images_json = array_values(array_filter($existingGallery));

        // Fallbacks if new product has no images uploaded yet
        if (!$product->featured_image) {
            $product->featured_image = 'uploads/seed/project-blog-01.webp';
        }
        if (!$product->home_card_image) {
            $product->home_card_image = $product->featured_image;
        }
        if (!$product->hero_image) {
            $product->hero_image = 'uploads/seed/internal-project-hero.webp';
        }
        if (!$product->overview_image) {
            $product->overview_image = 'uploads/seed/overview-img.webp';
        }

        $product->save();

        return redirect()->route('admin.products')->with('success', 'Data Produk berhasil disimpan (Gambar otomatis terkompresi WebP).');
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
        ]);
        ProductCategory::updateOrCreate(
            ['slug' => Str::slug($data['name'])],
            ['name' => $data['name'], 'sort_order' => ProductCategory::max('sort_order') + 1, 'is_active' => true]
        );
        return back()->with('success', 'Kategori Produk berhasil ditambahkan.');
    }

    public function deleteCategory(ProductCategory $category)
    {
        $category->delete();
        return back()->with('success', 'Kategori Produk berhasil dihapus.');
    }

    // ==========================================
    // MASTER DATA FAQ + DRAG & DROP ORDERING
    // ==========================================
    public function faqs()
    {
        $faqs = Faq::orderBy('sort_order')->get();
        $page = Page::where('page_key', 'faq')->first();
        return view('admin.faqs', compact('faqs', 'page'));
    }

    public function storeFaq(Request $request)
    {
        $data = $request->validate([
            'category' => 'required|string|max:100',
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);
        Faq::create([
            'category' => $data['category'],
            'question' => $data['question'],
            'answer' => $data['answer'],
            'is_featured_home' => $request->has('is_featured_home'),
            'is_active' => true,
            'sort_order' => Faq::max('sort_order') + 1,
        ]);
        return back()->with('success', 'Pertanyaan FAQ berhasil ditambahkan.');
    }

    public function updateFaq(Request $request, Faq $faq)
    {
        $data = $request->validate([
            'category' => 'required|string|max:100',
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);
        $faq->update([
            'category' => $data['category'],
            'question' => $data['question'],
            'answer' => $data['answer'],
            'is_featured_home' => $request->has('is_featured_home'),
            'is_active' => $request->has('is_active'),
        ]);
        return back()->with('success', 'FAQ berhasil diperbarui.');
    }

    public function deleteFaq(Faq $faq)
    {
        $faq->delete();
        return back()->with('success', 'FAQ berhasil dihapus.');
    }

    public function reorderFaqs(Request $request)
    {
        $order = $request->input('order', []);
        foreach ($order as $index => $id) {
            Faq::where('id', $id)->update(['sort_order' => $index + 1]);
        }
        return response()->json(['success' => true, 'message' => 'Urutan FAQ berhasil disimpan!']);
    }

    // ==========================================
    // ABOUT US - DYNAMIC SECTION BUILDER
    // ==========================================
    public function aboutBuilder()
    {
        $sections = AboutSection::orderBy('sort_order')->get();
        $page = Page::where('page_key', 'about')->first();
        return view('admin.about-builder', compact('sections', 'page'));
    }

    public function toggleAboutSection(Request $request, AboutSection $section)
    {
        $section->update(['is_visible' => !$section->is_visible]);
        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'is_visible' => $section->is_visible]);
        }
        return back()->with('success', "Status visibilitas section About '{$section->section_label}' berhasil diubah.");
    }

    public function updateAboutSection(Request $request, AboutSection $section)
    {
        $data = $request->only([
            'section_number', 'section_label', 'title', 'subtitle', 'content', 'sort_order'
        ]);
        $data['is_visible'] = $request->has('is_visible');

        if ($request->hasFile('image_primary_file')) {
            $data['image_primary'] = ImageOptimizerService::upload($request->file('image_primary_file'), 'about');
        }
        if ($request->hasFile('image_secondary_file')) {
            $data['image_secondary'] = ImageOptimizerService::upload($request->file('image_secondary_file'), 'about');
        }

        $extra = $section->extra_json ?? [];
        if ($request->has('extra')) {
            foreach ($request->input('extra', []) as $k => $v) {
                $extra[$k] = $v;
            }
        }

        // Mission cards
        if ($section->section_key === 'about_mission' && $request->has('mission_cards')) {
            $cards = $request->input('mission_cards', []);
            foreach ($cards as $i => &$card) {
                if ($request->hasFile("mission_icons.{$i}")) {
                    $card['icon'] = ImageOptimizerService::upload($request->file("mission_icons.{$i}"), 'about');
                }
            }
            $extra['cards'] = array_values($cards);
        }

        // Journey steps
        if ($section->section_key === 'about_journey' && $request->has('journey_steps')) {
            $extra['steps'] = array_values($request->input('journey_steps', []));
        }

        // Team members
        if ($section->section_key === 'about_team' && $request->has('team_members')) {
            $members = $request->input('team_members', []);
            foreach ($members as $i => &$member) {
                if ($request->hasFile("team_images.{$i}")) {
                    $member['image'] = ImageOptimizerService::upload($request->file("team_images.{$i}"), 'about');
                }
            }
            $extra['members'] = array_values($members);
        }

        // Partner logos upload on about_hero
        if ($section->section_key === 'about_hero') {
            $logos = $request->input('existing_partner_logos', $extra['partner_logos'] ?? []);
            if ($request->hasFile('partner_logo_files')) {
                foreach ($request->file('partner_logo_files') as $lFile) {
                    $logos[] = ImageOptimizerService::upload($lFile, 'about/logos');
                }
            }
            $extra['partner_logos'] = array_values(array_filter($logos));
        }

        $data['extra_json'] = $extra;
        $section->update($data);

        return back()->with('success', "Section About '{$section->section_label}' berhasil diperbarui.");
    }

    public function storeAboutSection(Request $request)
    {
        $data = $request->validate([
            'section_number' => 'nullable|string|max:20',
            'section_label' => 'required|string|max:100',
            'title' => 'required|string',
            'subtitle' => 'nullable|string',
            'content' => 'nullable|string',
        ]);

        $img1 = '';
        if ($request->hasFile('image_primary_file')) {
            $img1 = ImageOptimizerService::upload($request->file('image_primary_file'), 'about');
        }

        AboutSection::create([
            'section_key' => 'custom_' . time(),
            'section_number' => $data['section_number'] ?: '07',
            'section_label' => $data['section_label'],
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? '',
            'content' => $data['content'] ?? '',
            'image_primary' => $img1,
            'extra_json' => [],
            'is_visible' => true,
            'sort_order' => AboutSection::max('sort_order') + 1,
        ]);

        return back()->with('success', 'Blok Section baru di Halaman About Us berhasil ditambahkan.');
    }

    public function deleteAboutSection(AboutSection $section)
    {
        $section->delete();
        return back()->with('success', 'Section About berhasil dihapus.');
    }

    // ==========================================
    // CONTACT US & INBOX LEADS
    // ==========================================
    public function messages()
    {
        $messages = ContactMessage::latest()->get();
        $page = Page::where('page_key', 'contact')->first();
        $settings = GlobalSetting::getMap();
        return view('admin.messages', compact('messages', 'page', 'settings'));
    }

    public function toggleReadMessage(ContactMessage $message)
    {
        $message->update(['is_read' => !$message->is_read]);
        return back()->with('success', 'Status pesan berhasil diperbarui.');
    }

    public function deleteMessage(ContactMessage $message)
    {
        $message->delete();
        return back()->with('success', 'Pesan berhasil dihapus.');
    }

    public function updateContactPage(Request $request)
    {
        $page = Page::where('page_key', 'contact')->firstOrFail();
        $content = $page->content_json ?? [];
        foreach ([
            'layout_variant', 'heading', 'description',
            'placeholder_name', 'placeholder_email', 'placeholder_phone',
            'placeholder_message', 'submit_button_text', 'wait_text',
            'success_message', 'error_message'
        ] as $field) {
            if ($request->has($field)) {
                $content[$field] = $request->input($field);
            }
        }
        $content['show_contact_details'] = $request->has('show_contact_details');
        $page->update(['content_json' => $content]);

        return back()->with('success', 'Pengaturan Halaman Contact Us berhasil diperbarui.');
    }

    // ==========================================
    // SEO & DYNAMIC SLUG MANAGER
    // ==========================================
    public function seoManager()
    {
        $pages = Page::orderBy('id')->get();
        return view('admin.seo', compact('pages'));
    }

    public function updateSeoPage(Request $request, Page $page)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'navbar_variant' => 'required|in:base,bg-light',
            'footer_variant' => 'required|in:base,no-sticky',
        ]);

        if ($page->page_key !== 'home') {
            $data['slug'] = trim(Str::slug($data['slug']), '/');
        } else {
            $data['slug'] = '/';
        }

        if ($request->hasFile('og_image_file')) {
            $data['og_image'] = ImageOptimizerService::upload($request->file('og_image_file'), 'seo');
        }

        // Extra page-level texts if present (e.g. Products Page Heading, FAQ Page Heading)
        $content = $page->content_json ?? [];
        if ($request->has('content')) {
            foreach ($request->input('content', []) as $k => $v) {
                $content[$k] = $v;
            }
            if ($request->hasFile('faq_side_image_file')) {
                $content['side_image'] = ImageOptimizerService::upload($request->file('faq_side_image_file'), 'faq');
            }
            $data['content_json'] = $content;
        }

        $page->update($data);

        return back()->with('success', "SEO & URL Slug untuk halaman '{$page->title}' berhasil diperbarui.");
    }
}
