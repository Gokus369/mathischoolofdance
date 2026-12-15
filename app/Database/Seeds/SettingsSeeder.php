<?php

namespace App\Database\Seeds;

use App\Models\SettingModel;
use CodeIgniter\Database\Seeder;

/** Writes default settings that are not set yet (never overwrites admin edits). */
class SettingsSeeder extends Seeder
{
    public function run()
    {
        $model    = model(SettingModel::class);
        $existing = array_column($model->findAll(), 'value', 'key');
        $missing  = array_diff_key(SettingModel::DEFAULTS, $existing);
        if ($missing) {
            $model->saveMany($missing);
        }
        echo count($missing) . " setting(s) added.\n";
    }
}
