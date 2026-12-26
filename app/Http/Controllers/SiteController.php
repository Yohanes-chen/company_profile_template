<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Service;
use App\SiteTheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function index(): View
    {
        return $this->home(false);
    }

    public function liveEdit(): View
    {
        return $this->home(true);
    }

    /** Halaman utama dengan pilihan tampilan yang belum disimpan. */
    public function previewAppearance(Request $request): View
    {
        return $this->home(false, new SiteTheme(SiteTheme::appearanceFrom($request->validate(SiteTheme::rules()))));
    }

    private function home(bool $liveEdit, ?SiteTheme $theme = null): View
    {
        $settings = CompanySetting::query()->first();
        $staticContent = $settings?->public_content ?? [];
        $staticContent['contact.title'] ??= "Ada ide?\nMari bicarakan.";

        return view('site.home', [
            'settings' => $settings,
            'theme' => $theme ?? SiteTheme::fromSettings($settings),
            'staticContent' => $staticContent,
            'services' => Service::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'projects' => Project::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'liveEdit' => $liveEdit,
        ]);
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return redirect()->route('home')->with('contact_sent', true)->withFragment('contact');
    }
}
