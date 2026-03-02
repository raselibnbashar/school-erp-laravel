<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';
    protected $description = 'Generate the sitemap';

    public function handle()
    {
        try {
            $sitemap = '<?xml version="1.0" encoding="UTF-8"?>';
            $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

            // Fetch all registered routes
            $routes = collect(Route::getRoutes());

            foreach ($routes as $route) {
                if (strtoupper($route->methods()[0]) === 'GET') {
                    $routeUri = $route->uri();

                    $sitemap .= '<url>';
                    $sitemap .= '<loc>' . url($routeUri) . '</loc>';
                    
                    $sitemap .= '<lastmod>' . now()->toAtomString() . '</lastmod>';
                    
                    $sitemap .= '</url>';
                }
            }

            $sitemap .= '</urlset>';

            // Save the sitemap XML to public directory
            File::put(public_path('sitemap.xml'), $sitemap);

            $this->info('Sitemap generation completed');
        } catch (\Exception $e) {
            $this->error('Sitemap generation failed: ' . $e->getMessage());
        }
    }
}
