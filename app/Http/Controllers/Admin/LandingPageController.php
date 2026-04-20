<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPageSetting;
use App\Support\LandingPageContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if (! $request->session()->get('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        return view('admin.dashboard', [
            'sections' => $this->sections(),
            'page' => $this->page(),
        ]);
    }

    public function edit(Request $request, string $section): View|RedirectResponse
    {
        if (! $request->session()->get('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        abort_unless(array_key_exists($section, $this->sections()), 404);

        return view('admin.section-editor', [
            'section' => $section,
            'sectionMeta' => $this->sections()[$section],
            'sections' => $this->sections(),
            'page' => $this->page(),
        ]);
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        if (! $request->session()->get('admin_authenticated')) {
            return redirect()->route('admin.login');
        }

        abort_unless(array_key_exists($section, $this->sections()), 404);

        $validated = $request->validate($this->rulesFor($section));
        $page = array_replace_recursive($this->page(), $this->payloadFor($section, $validated));

        LandingPageSetting::query()->updateOrCreate(
            ['page_key' => 'home'],
            ['content' => $page]
        );

        return redirect()
            ->route('admin.landing-page.edit', $section)
            ->with('status', 'Section berhasil diperbarui.');
    }

    private function page(): array
    {
        $setting = LandingPageSetting::query()
            ->where('page_key', 'home')
            ->first();

        return LandingPageContent::fromSetting($setting);
    }

    private function sections(): array
    {
        return [
            'hero' => [
                'title' => 'Brand & Hero',
                'description' => 'Ubah identitas brand, hero utama, statistik, dan panel ringkasan.',
            ],
            'services' => [
                'title' => 'Layanan',
                'description' => 'Atur empat kartu layanan yang tampil di halaman utama.',
            ],
            'process' => [
                'title' => 'Proses',
                'description' => 'Isi penjelasan kenapa dipilih dan alur kerja singkat.',
            ],
            'proof' => [
                'title' => 'Bukti & FAQ',
                'description' => 'Testimoni, keunggulan, dan pertanyaan yang sering muncul.',
            ],
            'closing' => [
                'title' => 'Closing & Footer',
                'description' => 'Ubah penutup CTA, kontak, dan info area layanan.',
            ],
        ];
    }

    private function rulesFor(string $section): array
    {
        return match ($section) {
            'hero' => [
                'brand.title' => ['required', 'string', 'max:120'],
                'brand.subtitle' => ['required', 'string', 'max:160'],
                'hero.eyebrow' => ['required', 'string', 'max:160'],
                'hero.title' => ['required', 'string', 'max:220'],
                'hero.lead' => ['required', 'string', 'max:280'],
                'hero.primary_cta_label' => ['required', 'string', 'max:80'],
                'hero.primary_cta_url' => ['required', 'string', 'max:255'],
                'hero.secondary_cta_label' => ['required', 'string', 'max:80'],
                'hero.secondary_cta_url' => ['required', 'string', 'max:255'],
                'stats' => ['required', 'array', 'size:3'],
                'stats.*.value' => ['required', 'string', 'max:60'],
                'stats.*.label' => ['required', 'string', 'max:80'],
                'panel.tag' => ['required', 'string', 'max:80'],
                'panel.live_label' => ['required', 'string', 'max:80'],
                'panel.items' => ['required', 'array', 'size:3'],
                'panel.items.*.title' => ['required', 'string', 'max:80'],
                'panel.items.*.description' => ['required', 'string', 'max:160'],
                'panel.footer' => ['required', 'array', 'size:2'],
                'panel.footer.*.label' => ['required', 'string', 'max:80'],
                'panel.footer.*.value' => ['required', 'string', 'max:160'],
            ],
            'services' => [
                'services' => ['required', 'array', 'size:4'],
                'services.*.theme' => ['required', 'string'],
                'services.*.index' => ['required', 'string', 'max:10'],
                'services.*.tag' => ['required', 'string', 'max:80'],
                'services.*.title' => ['required', 'string', 'max:160'],
                'services.*.copy' => ['required', 'string', 'max:220'],
                'services.*.bullets' => ['required', 'array', 'size:3'],
                'services.*.bullets.*' => ['required', 'string', 'max:140'],
                'services.*.cta_label' => ['required', 'string', 'max:80'],
                'services.*.cta_url' => ['required', 'string', 'max:255'],
            ],
            'process' => [
                'process.eyebrow' => ['required', 'string', 'max:80'],
                'process.title' => ['required', 'string', 'max:180'],
                'process.lead' => ['required', 'string', 'max:220'],
                'process.points' => ['required', 'array', 'size:3'],
                'process.points.*' => ['required', 'string', 'max:160'],
                'process.cards' => ['required', 'array', 'size:3'],
                'process.cards.*.title' => ['required', 'string', 'max:80'],
                'process.cards.*.description' => ['required', 'string', 'max:180'],
                'steps' => ['required', 'array', 'size:3'],
                'steps.*.number' => ['required', 'string', 'max:10'],
                'steps.*.title' => ['required', 'string', 'max:80'],
                'steps.*.description' => ['required', 'string', 'max:180'],
            ],
            'proof' => [
                'testimonials' => ['required', 'array', 'size:3'],
                'testimonials.*.text' => ['required', 'string', 'max:220'],
                'testimonials.*.name' => ['required', 'string', 'max:80'],
                'testimonials.*.role' => ['required', 'string', 'max:80'],
                'facts' => ['required', 'array', 'size:4'],
                'facts.*.title' => ['required', 'string', 'max:80'],
                'facts.*.description' => ['required', 'string', 'max:160'],
                'faq' => ['required', 'array', 'size:3'],
                'faq.*.question' => ['required', 'string', 'max:180'],
                'faq.*.answer' => ['required', 'string', 'max:220'],
            ],
            'closing' => [
                'closing.eyebrow' => ['required', 'string', 'max:80'],
                'closing.title' => ['required', 'string', 'max:180'],
                'closing.lead' => ['required', 'string', 'max:220'],
                'closing.primary_label' => ['required', 'string', 'max:80'],
                'closing.primary_url' => ['required', 'string', 'max:255'],
                'closing.secondary_label' => ['required', 'string', 'max:80'],
                'closing.secondary_url' => ['required', 'string', 'max:255'],
                'footer.brand' => ['required', 'string', 'max:120'],
                'footer.text' => ['required', 'string', 'max:220'],
                'footer.contact_title' => ['required', 'string', 'max:80'],
                'footer.whatsapp' => ['required', 'string', 'max:30'],
                'footer.hours' => ['required', 'string', 'max:80'],
                'footer.area_title' => ['required', 'string', 'max:80'],
                'footer.area' => ['required', 'string', 'max:120'],
            ],
            default => abort(404),
        };
    }

    private function payloadFor(string $section, array $validated): array
    {
        return match ($section) {
            'hero' => [
                'brand' => $validated['brand'],
                'hero' => $validated['hero'],
                'stats' => $validated['stats'],
                'panel' => $validated['panel'],
            ],
            'services' => [
                'services' => $validated['services'],
            ],
            'process' => [
                'process' => $validated['process'],
                'steps' => $validated['steps'],
            ],
            'proof' => [
                'testimonials' => $validated['testimonials'],
                'facts' => $validated['facts'],
                'faq' => $validated['faq'],
            ],
            'closing' => [
                'closing' => $validated['closing'],
                'footer' => $validated['footer'],
            ],
            default => abort(404),
        };
    }
}
