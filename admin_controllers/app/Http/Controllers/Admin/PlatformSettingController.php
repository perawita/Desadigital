<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Control\PlatformSetting;
use App\Models\Control\SystemActivity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlatformSettingController extends Controller
{
    public function index(): JsonResponse
    {
        $settings = PlatformSetting::all()->groupBy('group');

        return response()->json([
            'success' => true,
            'data' => $settings,
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $settingsInput = $request->input('settings', []);

        if (is_array($settingsInput)) {
            if (array_is_list($settingsInput)) {
                foreach ($settingsInput as $item) {
                    if (isset($item['key'])) {
                        PlatformSetting::set(
                            $item['key'],
                            $item['value'] ?? null,
                            $item['type'] ?? 'string',
                            $item['group'] ?? 'general'
                        );
                    }
                }
            } else {
                foreach ($settingsInput as $key => $value) {
                    $type = is_numeric($value) ? 'integer' : (is_bool($value) || $value === 'true' || $value === 'false' ? 'boolean' : 'string');
                    PlatformSetting::set($key, $value, $type, 'general');
                }
            }
        }

        SystemActivity::log('UPDATE_PLATFORM_SETTINGS', 'Memperbarui setelan global platform');

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan platform berhasil diperbarui.',
            'data' => PlatformSetting::all()->pluck('value', 'key'),
        ]);
    }
}
