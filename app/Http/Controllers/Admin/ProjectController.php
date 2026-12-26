<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => Project::query()->orderBy('sort_order')->orderBy('id')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->saveProject($request, new Project);

        return redirect()->route('admin.projects.index')->with('status', 'Proyek berhasil ditambahkan.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $this->saveProject($request, $project);

        return redirect()->route('admin.projects.index')->with('status', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('status', 'Proyek berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'category' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:3000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'project_url' => ['nullable', 'url', 'max:2048'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ], [
            'image.image' => 'File gambar proyek harus berupa gambar.',
            'image.mimes' => 'Format gambar proyek harus JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar proyek maksimal 5 MB.',
        ]);
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function saveProject(Request $request, Project $project): void
    {
        $oldImageUrl = $project->image_url;
        $data = $this->validatedData($request);
        $uploadedPath = null;
        $image = $request->file('image');

        if ($image !== null) {
            $uploadedPath = $image->storePublicly('portfolio', 'public');

            if (! is_string($uploadedPath)) {
                throw new RuntimeException('Gagal menyimpan gambar proyek ke storage publik.');
            }

            $data['image_url'] = Storage::disk('public')->url($uploadedPath);
        }

        $project->fill($data);

        if (! $project->save()) {
            if ($uploadedPath !== null) {
                Storage::disk('public')->delete($uploadedPath);
            }

            throw new RuntimeException('Gagal menyimpan proyek.');
        }

        if ($oldImageUrl !== $project->image_url) {
            $this->deleteUnusedStoredImage($oldImageUrl);
        }
    }

    private function deleteUnusedStoredImage(?string $imageUrl): void
    {
        if ($imageUrl === null || $imageUrl === '') {
            return;
        }

        $storageUrl = rtrim(Storage::disk('public')->url(''), '/').'/';

        if (! str_starts_with($imageUrl, $storageUrl)) {
            return;
        }

        $path = substr($imageUrl, strlen($storageUrl));
        $directoryPrefix = 'portfolio/';

        if (! str_starts_with($path, $directoryPrefix)) {
            return;
        }

        $filename = substr($path, strlen($directoryPrefix));

        if (preg_match('/\A[a-z0-9][a-z0-9._-]*\.(?:jpe?g|png|webp)\z/i', $filename) !== 1) {
            return;
        }

        $projectsStillUseImage = Project::query()->where('image_url', $imageUrl)->exists();
        $settingsStillUseImage = CompanySetting::query()
            ->where('logo_url', $imageUrl)
            ->orWhere('hero_image_url', $imageUrl)
            ->exists();

        if ($projectsStillUseImage || $settingsStillUseImage) {
            return;
        }

        if (! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Gagal menghapus gambar proyek lama dari storage publik.');
        }
    }
}
