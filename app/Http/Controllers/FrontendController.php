<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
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
use App\Services\AutoTranslatorService;

class FrontendController extends Controller
{
    public function switchLanguage(string $locale)
    {
        $valid = in_array(strtolower($locale), ['id', 'en'], true) ? strtolower($locale) : 'id';
        session(['app_locale' => $valid]);
        return redirect()->back();
    }

    protected function renderView(string $viewName, array $data)
    {
        $translated = AutoTranslatorService::translateViewData($data);
        $translated['currentLocale'] = AutoTranslatorService::currentLocale();
        return view($viewName, $translated);
    }
    protected function sharedData(): array
    {
        try {
            $today = now()->toDateString();
            $isNewVisitor = session('tw_visited_date') !== $today;
            if ($isNewVisitor) {
                session(['tw_visited_date' => $today]);
            }
            AnalyticsStat::recordVisit($isNewVisitor);
        } catch (\Throwable $e) {
            // Ignore if table not migrated yet
        }

        $settings = GlobalSetting::getMap();
        $allMenus = NavMenu::where('is_active', true)->orderBy('sort_order')->get()->groupBy('location');
        $bottomCta = HomeSection::where('section_key', 'bottom_cta')->first();
        $pageSlugs = Page::pluck('slug', 'page_key')->toArray();

        return compact('settings', 'allMenus', 'bottomCta', 'pageSlugs');
    }

    public function trackEvent(Request $request)
    {
        $event = (string) $request->input('event', '');
        try {
            AnalyticsStat::recordClick($event);
        } catch (\Throwable $e) {
            // Ignore silently
        }
        return response()->json(['ok' => true]);
    }

    public function home()
    {
        $shared = $this->sharedData();
        $page = Page::where('page_key', 'home')->firstOrFail();
        $sections = HomeSection::where('is_visible', true)->orderBy('sort_order')->get();
        $heroStats = HeroStat::where('is_active', true)->orderBy('sort_order')->get();
        $milestones = Milestone::where('is_active', true)->orderBy('sort_order')->get();
        $featuredProducts = Product::where('status', 'published')
            ->where('is_featured_home', true)
            ->orderBy('sort_order')
            ->get();
        $featuredFaqs = Faq::where('is_active', true)
            ->where('is_featured_home', true)
            ->orderBy('sort_order')
            ->get();
        $woodMaterials = WoodMaterial::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return $this->renderView('frontend.home', array_merge($shared, compact(
            'page', 'sections', 'heroStats', 'milestones', 'featuredProducts', 'featuredFaqs', 'woodMaterials'
        )));
    }

    public function products(Request $request)
    {
        $shared = $this->sharedData();
        $page = Page::where('page_key', 'products')->firstOrFail();
        $categories = ProductCategory::where('is_active', true)->orderBy('sort_order')->get();

        $query = Product::with('category')->where('status', 'published')->orderBy('sort_order');
        $activeCategory = $request->query('category');
        if ($activeCategory) {
            $cat = ProductCategory::where('slug', $activeCategory)->first();
            if ($cat) {
                $query->where('category_id', $cat->id);
            }
        }
        $products = $query->get();

        return $this->renderView('frontend.products', array_merge($shared, compact(
            'page', 'categories', 'products', 'activeCategory'
        )));
    }

    public function productDetail(string $slug)
    {
        $shared = $this->sharedData();
        $product = Product::with('category')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $productsPage = Page::where('page_key', 'products')->first();
        $relatedProducts = Product::where('status', 'published')
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        $page = new Page([
            'page_key' => 'product_detail',
            'slug' => 'projects/' . $product->slug,
            'title' => $product->title,
            'meta_title' => $product->meta_title ?: ($product->title . ' — Terrawood'),
            'meta_description' => $product->meta_description ?: $product->short_description,
            'og_image' => $product->og_image ?: $product->featured_image,
            'wf_page_id' => '68e52bfcc873dfffdeea191b',
            'navbar_variant' => 'bg-light',
            'footer_variant' => 'base',
        ]);

        return $this->renderView('frontend.product-detail', array_merge($shared, compact(
            'page', 'product', 'productsPage', 'relatedProducts'
        )));
    }

    public function faq(Request $request)
    {
        $shared = $this->sharedData();
        $page = Page::where('page_key', 'faq')->firstOrFail();
        $activeCategory = $request->query('category');

        $allFaqs = Faq::where('is_active', true)->orderBy('sort_order')->get();
        $categories = $allFaqs->pluck('category')->filter()->unique()->values();

        $faqs = $activeCategory
            ? $allFaqs->where('category', $activeCategory)->values()
            : $allFaqs;

        return $this->renderView('frontend.faq', array_merge($shared, compact(
            'page', 'faqs', 'categories', 'activeCategory'
        )));
    }

    public function about()
    {
        $shared = $this->sharedData();
        $page = Page::where('page_key', 'about')->firstOrFail();
        $sections = AboutSection::where('is_visible', true)->orderBy('sort_order')->get();
        $milestones = Milestone::where('is_active', true)->orderBy('sort_order')->get();
        $faqs = Faq::where('is_active', true)->where('is_featured_home', true)->orderBy('sort_order')->get();

        return $this->renderView('frontend.about', array_merge($shared, compact(
            'page', 'sections', 'milestones', 'faqs'
        )));
    }

    public function contact(?string $variant = null)
    {
        $shared = $this->sharedData();
        $page = Page::where('page_key', 'contact')->firstOrFail();
        $content = $page->content_json ?? [];
        $activeVariant = $variant ?: ($content['layout_variant'] ?? 'v1');

        if ($activeVariant === 'v2') {
            $page->wf_page_id = '68edf57551cef1583b4fc403';
            $page->navbar_variant = 'bg-light';
        } elseif ($activeVariant === 'v3') {
            $page->wf_page_id = '68edf7c7bb15da9c1d5c3c03';
            $page->navbar_variant = 'base';
        } else {
            $page->wf_page_id = '68edece38fe1bc5e96080a90';
            $page->navbar_variant = 'base';
        }

        return $this->renderView('frontend.contact', array_merge($shared, compact('page', 'content', 'activeVariant')));
    }

    public function location()
    {
        $shared = $this->sharedData();
        $contactPage = Page::where('page_key', 'contact')->first();
        $content = $contactPage->content_json ?? [];

        $page = new Page([
            'page_key' => 'location',
            'slug' => 'location',
            'title' => 'Lokasi',
            'meta_title' => 'Lokasi — Terrawood Engineering Wood',
            'meta_description' => $contactPage->meta_description ?? 'Jadwalkan pertemuan untuk mewujudkan proyek Anda.',
            'og_image' => $contactPage->og_image ?? 'uploads/seed/og-image.webp',
            'wf_page_id' => '68ede63d903f4ba374cf2781',
            'navbar_variant' => 'bg-light',
            'footer_variant' => 'base',
        ]);

        return $this->renderView('frontend.location', array_merge($shared, compact('page', 'content')));
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:100',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $msg = ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? '',
            'subject' => $validated['subject'] ?? 'New Inquiry from Website',
            'message' => $validated['message'],
            'is_read' => false,
            'ip_address' => $request->ip(),
        ]);

        // Optional Email Alert to Admin
        $settings = GlobalSetting::getMap();
        if (!empty($settings['contact_email_notify']) && $settings['contact_email_notify'] === '1') {
            $adminEmail = $settings['contact_admin_email'] ?? 'admin@terrawood.co.id';
            try {
                Mail::raw(
                    "New Contact Us Inquiry from {$msg->name}\nEmail: {$msg->email}\nPhone: {$msg->phone}\n\nMessage:\n{$msg->message}",
                    function ($mail) use ($adminEmail, $msg) {
                        $mail->to($adminEmail)->subject("New Website Lead: {$msg->name}");
                    }
                );
            } catch (\Throwable $e) {
                // Log silently so user submission still succeeds
                \Log::warning('Contact email notification failed: ' . $e->getMessage());
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your submission has been received!',
            ]);
        }

        return back()->with('contact_success', true);
    }

    public function dynamicPage(Request $request, string $slug)
    {
        $page = Page::where('slug', $slug)->first();
        if (!$page) {
            // Check if it matches a product slug directly
            $product = Product::where('slug', $slug)->where('status', 'published')->first();
            if ($product) {
                return $this->productDetail($slug);
            }
            abort(404);
        }

        return match ($page->page_key) {
            'home' => $this->home(),
            'products' => $this->products($request),
            'faq' => $this->faq($request),
            'about' => $this->about(),
            'contact' => $this->contact(),
            default => abort(404),
        };
    }
}
