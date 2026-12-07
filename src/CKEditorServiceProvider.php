<?php

namespace MenqzAdmin\Admin\CKEditor;

use Illuminate\Support\ServiceProvider;
use MenqzAdmin\Admin\Admin;
use MenqzAdmin\Admin\Form;

class CKEditorServiceProvider extends ServiceProvider
{
    /**
     * {@inheritdoc}
     */
    public function boot(CKEditor $extension)
    {
        if (!CKEditor::boot()) {
            return;
        }

        if ($views = $extension->views()) {
            $this->loadViewsFrom($views, 'menqz-admin-ckeditor');
        }

        if ($this->app->runningInConsole() && $assets = $extension->assets()) {
            $this->publishes(
                [$assets => public_path('vendor/menqz-admin-ext/ckeditor')],
                'menqz-admin-ckeditor'
            );
        }

        Admin::booting(function () {
            Admin::js('vendor/menqz-admin-ext/ckeditor/ckeditor.js', false); // prevent minifying (last arg)
            Form::extend('ckeditor', Editor::class);
        });
    }
}
