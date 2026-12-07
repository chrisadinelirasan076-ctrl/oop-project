<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SystemSettingController extends Controller
{
    public function index(): View
    {
        $settings = SystemSetting::all()->keyBy('key');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'system_name' => ['required', 'string', 'max:120'],
            'institution_name' => ['required', 'string', 'max:200'],
            'support_email' => ['required', 'email', 'max:150'],
            'support_phone' => ['required', 'string', 'max:50'],
            'default_sla_days' => ['required', 'integer', 'min:1', 'max:30'],
            'auto_escalate_hazards' => ['nullable', 'boolean'],
            'operating_hours' => ['required', 'string', 'max:150'],
            'announcement_banner' => ['nullable', 'string', 'max:500'],
            'enable_announcement' => ['nullable', 'boolean'],
        ]);

        // Save each setting
        SystemSetting::set('system_name', $validated['system_name'], 'general', 'string', 'System display brand name.');
        SystemSetting::set('institution_name', $validated['institution_name'], 'general', 'string', 'Official academic institution name.');
        SystemSetting::set('support_email', $validated['support_email'], 'general', 'string', 'Facilities support contact email.');
        SystemSetting::set('support_phone', $validated['support_phone'], 'general', 'string', 'Facilities emergency hotline.');
        SystemSetting::set('default_sla_days', $validated['default_sla_days'], 'maintenance', 'integer', 'Default SLA turnaround in days.');
        SystemSetting::set('auto_escalate_hazards', $request->boolean('auto_escalate_hazards'), 'maintenance', 'boolean', 'Auto-escalate critical safety hazards.');
        SystemSetting::set('operating_hours', $validated['operating_hours'], 'maintenance', 'string', 'Maintenance crew operating hours.');
        SystemSetting::set('announcement_banner', $validated['announcement_banner'] ?? '', 'announcements', 'text', 'Broadcast notice text.');
        SystemSetting::set('enable_announcement', $request->boolean('enable_announcement'), 'announcements', 'boolean', 'Toggle announcement banner visibility.');

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'SYSTEM_SETTINGS_UPDATED',
            'subject_type' => SystemSetting::class,
            'subject_id' => 1,
            'description' => "System settings updated by administrator ".Auth::user()->name.".",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'System configuration settings updated successfully.');
    }
}
