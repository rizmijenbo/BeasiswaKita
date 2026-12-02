<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ScholarshipRequest;
use App\Models\DocumentGuide;
use App\Models\Requirement;
use App\Models\Scholarship;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ScholarshipController extends Controller
{
    private const PER_PAGE = 15;

    public function index(Request $request): View
    {
        $keyword = $request->query('q');
        $keyword = is_string($keyword) ? mb_substr(trim($keyword), 0, 100) : '';

        $scholarships = Scholarship::query()
            ->search($keyword)
            ->withCount('requirements')
            ->latest()
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('admin.scholarships.index', [
            'scholarships' => $scholarships,
            'keyword' => $keyword,
        ]);
    }

    public function create(): View
    {
        return view('admin.scholarships.form', [
            'scholarship' => new Scholarship([
                'is_active' => true,
                'open_date' => Carbon::today(),
                'deadline' => Carbon::today()->addMonth(),
            ]),
            'guides' => DocumentGuide::orderBy('sort_order')->get(),
            'selectedGuides' => [],
            'requirementText' => ['akademik' => '', 'administrasi' => '', 'umum' => ''],
        ]);
    }

    public function store(ScholarshipRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $scholarship = DB::transaction(function () use ($data): Scholarship {
            $scholarship = Scholarship::create(
                $this->attributes($data) + ['slug' => $this->uniqueSlug($data['name'])]
            );

            $this->syncRequirements($scholarship, $data);
            $scholarship->documentGuides()->sync($data['document_guides'] ?? []);

            return $scholarship;
        });

        return redirect()
            ->route('admin.scholarships.index')
            ->with('success', "Beasiswa \"{$scholarship->name}\" berhasil ditambahkan.");
    }

    public function edit(Scholarship $scholarship): View
    {
        $scholarship->load(['requirements', 'documentGuides']);

        return view('admin.scholarships.form', [
            'scholarship' => $scholarship,
            'guides' => DocumentGuide::orderBy('sort_order')->get(),
            'selectedGuides' => $scholarship->documentGuides->pluck('id')->all(),
            'requirementText' => collect(Requirement::CATEGORIES)
                ->mapWithKeys(fn (array $meta, string $category): array => [
                    $category => $scholarship->requirements
                        ->where('category', $category)
                        ->pluck('description')
                        ->implode("\n"),
                ])
                ->all(),
        ]);
    }

    public function update(ScholarshipRequest $request, Scholarship $scholarship): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($scholarship, $data): void {
            // Slug tidak diubah agar URL yang sudah dibagikan tetap berlaku.
            $scholarship->update($this->attributes($data));

            $this->syncRequirements($scholarship, $data);
            $scholarship->documentGuides()->sync($data['document_guides'] ?? []);
        });

        return redirect()
            ->route('admin.scholarships.index')
            ->with('success', "Beasiswa \"{$scholarship->name}\" berhasil diperbarui.");
    }

    public function destroy(Scholarship $scholarship): RedirectResponse
    {
        $name = $scholarship->name;

        $scholarship->delete();

        return redirect()
            ->route('admin.scholarships.index')
            ->with('success', "Beasiswa \"{$name}\" telah dihapus.");
    }

    /**
     * Hanya kolom yang boleh diisi massal yang diteruskan ke model.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function attributes(array $data): array
    {
        return [
            'name' => $data['name'],
            'organizer' => $data['organizer'],
            'level' => $data['level'],
            'summary' => $data['summary'],
            'description' => $data['description'],
            'benefits' => $data['benefits'],
            'open_date' => $data['open_date'],
            'deadline' => $data['deadline'],
            'official_url' => $data['official_url'],
            'is_active' => (bool) ($data['is_active'] ?? false),
        ];
    }

    /**
     * Ganti seluruh persyaratan beasiswa dengan isian terbaru dari form.
     *
     * @param  array<string, mixed>  $data
     */
    private function syncRequirements(Scholarship $scholarship, array $data): void
    {
        $scholarship->requirements()->delete();

        $sort = 0;

        foreach (array_keys(Requirement::CATEGORIES) as $category) {
            foreach ($data['requirements_'.$category] ?? [] as $description) {
                $scholarship->requirements()->create([
                    'category' => $category,
                    'description' => $description,
                    'sort_order' => ++$sort,
                ]);
            }
        }
    }

    /** Buat slug unik dari nama beasiswa. */
    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'beasiswa';
        $slug = $base;
        $suffix = 2;

        while (Scholarship::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
