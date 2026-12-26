<?php

namespace App\Livewire\Admin;

use App\Models\CompanySetting;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class InlineEditor extends Component
{
    private const SETTINGS_FIELDS = [
        'company_name' => ['required', 'string', 'max:120'],
        'tagline' => ['nullable', 'string', 'max:180'],
        'about' => ['nullable', 'string', 'max:5000'],
        'hero_title' => ['required', 'string', 'max:180'],
        'hero_description' => ['nullable', 'string', 'max:2000'],
        'email' => ['nullable', 'email', 'max:255'],
        'phone' => ['nullable', 'string', 'max:40'],
        'address' => ['nullable', 'string', 'max:500'],
    ];

    private const CONTENT_FIELDS = [
        'nav.about' => ['nullable', 'string', 'max:80'],
        'nav.services' => ['nullable', 'string', 'max:80'],
        'nav.projects' => ['nullable', 'string', 'max:80'],
        'nav.contact' => ['nullable', 'string', 'max:80'],
        'nav.cta' => ['nullable', 'string', 'max:120'],
        'hero.action_services' => ['nullable', 'string', 'max:120'],
        'hero.action_about' => ['nullable', 'string', 'max:120'],
        'hero.visual_idea' => ['nullable', 'string', 'max:80'],
        'hero.visual_impact' => ['nullable', 'string', 'max:80'],
        'hero.visual_caption' => ['nullable', 'string', 'max:200'],
        'hero.visual_index' => ['nullable', 'string', 'max:40'],
        'hero.footer_note' => ['nullable', 'string', 'max:200'],
        'about.label' => ['nullable', 'string', 'max:120'],
        'about.action' => ['nullable', 'string', 'max:120'],
        'services.label' => ['nullable', 'string', 'max:120'],
        'services.title' => ['nullable', 'string', 'max:180'],
        'services.intro' => ['nullable', 'string', 'max:500'],
        'services.empty' => ['nullable', 'string', 'max:200'],
        'projects.label' => ['nullable', 'string', 'max:120'],
        'projects.title' => ['nullable', 'string', 'max:180'],
        'projects.intro' => ['nullable', 'string', 'max:500'],
        'projects.empty' => ['nullable', 'string', 'max:200'],
        'contact.label' => ['nullable', 'string', 'max:120'],
        'contact.title' => ['nullable', 'string', 'max:180'],
        'contact.intro' => ['nullable', 'string', 'max:500'],
        'contact.success' => ['nullable', 'string', 'max:255'],
        'form.name' => ['nullable', 'string', 'max:80'],
        'form.email' => ['nullable', 'string', 'max:80'],
        'form.phone' => ['nullable', 'string', 'max:80'],
        'form.phone_optional' => ['nullable', 'string', 'max:40'],
        'form.subject' => ['nullable', 'string', 'max:80'],
        'form.subject_optional' => ['nullable', 'string', 'max:40'],
        'form.message' => ['nullable', 'string', 'max:80'],
        'form.submit' => ['nullable', 'string', 'max:120'],
        'social.whatsapp' => ['nullable', 'string', 'max:80'],
        'social.instagram' => ['nullable', 'string', 'max:80'],
        'social.linkedin' => ['nullable', 'string', 'max:80'],
        'footer.copyright' => ['nullable', 'string', 'max:180'],
    ];

    private const SERVICE_FIELDS = [
        'title' => ['required', 'string', 'max:120'],
        'icon' => ['nullable', 'string', 'max:40'],
        'description' => ['required', 'string', 'max:3000'],
    ];

    private const PROJECT_FIELDS = [
        'title' => ['required', 'string', 'max:160'],
        'category' => ['nullable', 'string', 'max:120'],
        'description' => ['required', 'string', 'max:3000'],
    ];

    private const MULTILINE_FIELDS = [
        'about',
        'hero_description',
        'address',
        'description',
        'hero.visual_caption',
        'services.title',
        'services.intro',
        'projects.title',
        'projects.intro',
        'contact.title',
        'contact.intro',
    ];

    private const DEFAULTS = [
        'company_name' => 'Nama Perusahaan Anda',
        'hero_title' => 'Membangun solusi untuk masa depan.',
    ];

    #[Locked]
    public string $field;

    #[Locked]
    public string $recordType = 'setting';

    #[Locked]
    public ?int $recordId = null;

    #[Locked]
    public string $value;

    public string $draft = '';

    public bool $editing = false;

    public bool $saved = false;

    public function mount(
        string $field,
        ?string $value = '',
        string $recordType = 'setting',
        ?int $recordId = null,
    ): void {
        $this->field = $field;
        $this->value = $value ?? '';
        $this->recordType = $recordType;
        $this->recordId = $recordId;
        $this->ensureEditableField();
    }

    public function startEditing(): void
    {
        $this->ensureAuthorized();
        $this->ensureEditableField();
        $this->draft = $this->value;
        $this->editing = true;
        $this->saved = false;
    }

    public function save(): void
    {
        $this->ensureAuthorized();
        $this->ensureEditableField();

        $validated = $this->validate(['draft' => $this->rulesForField()]);

        $draft = $validated['draft'] ?? '';

        match ($this->recordType) {
            'setting' => $this->saveSetting($draft),
            'content' => $this->savePublicContent($draft),
            'service' => $this->saveService($draft),
            'project' => $this->saveProject($draft),
        };

        $this->value = (string) $draft;
        $this->editing = false;
        $this->saved = true;

        $this->dispatch(
            'inline-content-updated',
            recordType: $this->recordType,
            recordId: $this->recordId,
            field: $this->field,
            value: $this->value,
        );
    }

    public function cancel(): void
    {
        $this->ensureAuthorized();
        $this->editing = false;
        $this->resetValidation();
    }

    #[On('inline-content-updated')]
    public function syncValue(string $recordType, ?int $recordId, string $field, string $value): void
    {
        if ($this->recordType === $recordType && $this->recordId === $recordId && $this->field === $field) {
            $this->value = $value;
            $this->draft = $value;
        }
    }

    private function ensureEditableField(): void
    {
        $allowedFields = match ($this->recordType) {
            'setting' => self::SETTINGS_FIELDS,
            'content' => self::CONTENT_FIELDS,
            'service' => self::SERVICE_FIELDS,
            'project' => self::PROJECT_FIELDS,
            default => [],
        };

        if (! array_key_exists($this->field, $allowedFields)
            || (in_array($this->recordType, ['service', 'project'], true) && ($this->recordId ?? 0) < 1)) {
            throw new AuthorizationException('Field ini tidak dapat diedit.');
        }
    }

    /**
     * @return array<int, string>
     */
    private function rulesForField(): array
    {
        return match ($this->recordType) {
            'setting' => self::SETTINGS_FIELDS[$this->field],
            'content' => self::CONTENT_FIELDS[$this->field],
            'service' => self::SERVICE_FIELDS[$this->field],
            'project' => self::PROJECT_FIELDS[$this->field],
        };
    }

    private function saveSetting(mixed $draft): void
    {
        $settings = $this->settings();
        $settings->setAttribute($this->field, $draft);
        $settings->save();
    }

    private function savePublicContent(mixed $draft): void
    {
        $settings = $this->settings();
        $content = $settings->public_content ?? [];
        $content[$this->field] = $draft;
        $settings->public_content = $content;
        $settings->save();
    }

    private function saveService(mixed $draft): void
    {
        $service = Service::query()->findOrFail($this->recordId);
        $service->setAttribute($this->field, $draft);
        $service->save();
    }

    private function saveProject(mixed $draft): void
    {
        $project = Project::query()->findOrFail($this->recordId);
        $project->setAttribute($this->field, $draft);
        $project->save();
    }

    private function settings(): CompanySetting
    {
        return CompanySetting::query()->first() ?? new CompanySetting(self::DEFAULTS);
    }

    private function ensureAuthorized(): void
    {
        if (! auth()->check()) {
            throw new AuthorizationException('Silakan login untuk mengedit konten website.');
        }
    }

    public function render(): View
    {
        return view('livewire.admin.inline-editor', [
            'multiline' => in_array($this->field, self::MULTILINE_FIELDS, true),
        ]);
    }
}
