<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function index(): View
    {
        $settings = CompanySetting::query()->first();

        return view('site.home', [
            'settings' => $settings,
            'services' => Service::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'projects' => Project::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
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
