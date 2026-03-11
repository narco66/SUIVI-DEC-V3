<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSystemSettingRequest;
use App\Models\SystemSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Crypt;

class SystemSettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:settings.manage');
    }

    public function index(): View
    {
        $settings = SystemSetting::query()->orderBy('key')->paginate(20);

        return view('admin.settings.index', compact('settings'));
    }

    public function create(): View
    {
        return view('admin.settings.create');
    }

    public function store(UpdateSystemSettingRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        SystemSetting::query()->create([
            'key' => (string) $validated['key'],
            'value' => $this->normalizedValue($validated),
            'is_encrypted' => (bool) ($validated['is_encrypted'] ?? false),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('admin.settings.index')->with('status', 'Parametre ajoute.');
    }

    public function edit(SystemSetting $setting): View
    {
        return view('admin.settings.edit', compact('setting'));
    }

    public function update(UpdateSystemSettingRequest $request, SystemSetting $setting): RedirectResponse
    {
        $validated = $request->validated();

        $setting->update([
            'key' => (string) $validated['key'],
            'value' => $this->normalizedValue($validated),
            'is_encrypted' => (bool) ($validated['is_encrypted'] ?? false),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('admin.settings.index')->with('status', 'Parametre mis a jour.');
    }

    public function destroy(SystemSetting $setting): RedirectResponse
    {
        $setting->delete();

        return redirect()->route('admin.settings.index')->with('status', 'Parametre supprime.');
    }

    private function normalizedValue(array $validated): array
    {
        $raw = (string) ($validated['value'] ?? '');
        $type = (string) $validated['type'];
        $isEncrypted = (bool) ($validated['is_encrypted'] ?? false);

        $value = match ($type) {
            'number' => is_numeric($raw) ? (float) $raw : 0,
            'boolean' => in_array(strtolower($raw), ['1', 'true', 'yes', 'on'], true),
            'json' => $this->safeJsonDecode($raw),
            default => $raw,
        };

        if ($isEncrypted) {
            return [
                'encrypted' => true,
                'payload' => Crypt::encryptString(json_encode($value)),
            ];
        }

        return [
            'encrypted' => false,
            'payload' => $value,
        ];
    }

    private function safeJsonDecode(string $json): mixed
    {
        if ($json === '') {
            return [];
        }

        try {
            $decoded = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
            return $decoded;
        } catch (\JsonException) {
            return [];
        }
    }
}
