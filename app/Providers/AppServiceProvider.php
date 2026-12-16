<?php

namespace App\Providers;

use App\Models\Parametre;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Lien du groupe WhatsApp (modifiable dans Admin > Paramètres), partagé avec les pages publiques.
        View::composer(['layouts.header', 'layouts.footer', 'layouts.chatbot'], function ($view) {
            static $lien = false;
            if ($lien === false) {
                try {
                    $lien = Parametre::whatsappGroupe();
                } catch (\Throwable $e) {
                    $lien = Parametre::WHATSAPP_GROUPE_DEFAUT;
                }
            }
            $view->with('whatsappGroupe', $lien);
        });
    }
}
