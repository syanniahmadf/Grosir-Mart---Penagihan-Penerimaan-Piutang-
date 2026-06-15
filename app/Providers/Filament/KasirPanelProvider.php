<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;

class KasirPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('kasir')
            ->path('kasir')
            ->login()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->brandLogo(asset('images/logo.png'))
            ->brandLogoHeight('3rem') // atur tinggi logo
            ->sidebarCollapsibleOnDesktop()
            ->favicon(asset('images/favicon.png'))
            ->colors([
                'primary' => \Filament\Support\Colors\Color::Amber, // Aksen Gold/Emas
                'gray' => \Filament\Support\Colors\Color::Slate,    // Background diubah jadi Slate (abu-abu logam) agar kontras dengan kotak putih
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => Blade::render('
                    <style>
                        /* 1. Background utama diubah menjadi abu-abu muda */
                        html:not(.dark) body {
                            background-color: #f3f4f6 !important; 
                        }
                        
                        /* 2. Navbar (Header Atas) dibuat gelap */
                        html:not(.dark) .fi-topbar {
                            background-color: #1e293b !important;
                            border-bottom: none !important;
                        }
                        
                        /* 3. Mengubah ikon dan teks di Navbar menjadi terang */
                        html:not(.dark) .fi-topbar svg,
                        html:not(.dark) .fi-topbar span,
                        html:not(.dark) .fi-topbar button {
                            color: #f8fafc !important;
                        }

                        /* 4. FIX: Kembalikan warna di dalam Dropdown Menu menjadi gelap */
                        html:not(.dark) .fi-dropdown-panel svg,
                        html:not(.dark) .fi-dropdown-panel span,
                        html:not(.dark) .fi-dropdown-panel button {
                            color: #4b5563 !important; /* Warna teks abu-abu gelap */
                        }
                        
                        html:not(.dark) .fi-dropdown-panel button:hover span,
                        html:not(.dark) .fi-dropdown-panel button:hover svg {
                            color: #1f2937 !important; /* Semakin gelap saat di-hover */
                        }
                    </style>
                ')
            )
            ->discoverResources(in: app_path('Filament/Kasir/Resources'), for: 'App\Filament\Kasir\Resources')
            ->discoverPages(in: app_path('Filament/Kasir/Pages'), for: 'App\Filament\Kasir\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Kasir/Widgets'), for: 'App\Filament\Kasir\Widgets')
            ->widgets([
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
