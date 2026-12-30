<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;

class InitController extends Controller
{
    private static $models = [
        'ReactionType',
        'User',
        'Comment',
        'Reply',
        'Reaction',
    ];

    public function allModels()
    {
        foreach (self::$models as $model) {

            // Create Model + Migration + Factory + Seeder + Policy + Controller
            Artisan::call('make:model', [
                'name' => $model,
                '-a' => true,
            ]);

            // Create API Controller (5 methods)
            Artisan::call('make:controller', [
                'name' => "{$model}Controller",
                '--api' => true,
                '--force' => true
            ]);
        }

        return 'All files created successfully!';
    }
}
