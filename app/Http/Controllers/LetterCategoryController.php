<?php

namespace App\Http\Controllers;

use App\Models\LetterCategory;
use App\Services\LetterTemplateService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LetterCategoryController extends Controller
{
    public function index(): View
    {
        $categories = LetterCategory::withCount('letters')->latest()->paginate(10);

        return view('categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'template_type' => 'required|in:manual,import',
            'template_html' => 'nullable|string',
            'import_file' => 'nullable|file|mimes:doc,docx,html,htm,txt|max:5120',
        ]);

        $templateHtml = $validated['template_html'] ?? '';

        if ($validated['template_type'] === 'import' && $request->hasFile('import_file')) {
            $file = $request->file('import_file');
            $extension = strtolower($file->getClientOriginalExtension());

            if (in_array($extension, ['html', 'htm', 'txt'])) {
                $templateHtml = file_get_contents($file->getRealPath());
            } else {
                $templateHtml = '<p>Template diimpor dari dokumen Word. Silakan sesuaikan isi template di bawah ini.</p>'
                    . LetterTemplateService::defaultTemplate();
            }
        }

        if (empty(trim(strip_tags($templateHtml)))) {
            $templateHtml = LetterTemplateService::defaultTemplate();
        }

        LetterCategory::create([
            'name' => $validated['name'],
            'template_type' => $validated['template_type'],
            'template_html' => $templateHtml,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori surat berhasil ditambahkan.');
    }

    public function edit(LetterCategory $category): View
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, LetterCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'template_type' => 'required|in:manual,import',
            'template_html' => 'nullable|string',
            'import_file' => 'nullable|file|mimes:doc,docx,html,htm,txt|max:5120',
        ]);

        $templateHtml = $validated['template_html'] ?? $category->template_html;

        if ($validated['template_type'] === 'import' && $request->hasFile('import_file')) {
            $file = $request->file('import_file');
            $extension = strtolower($file->getClientOriginalExtension());

            if (in_array($extension, ['html', 'htm', 'txt'])) {
                $templateHtml = file_get_contents($file->getRealPath());
            }
        }

        $category->update([
            'name' => $validated['name'],
            'template_type' => $validated['template_type'],
            'template_html' => $templateHtml,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori surat berhasil diperbarui.');
    }

    public function destroy(LetterCategory $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori surat berhasil dihapus.');
    }
}
