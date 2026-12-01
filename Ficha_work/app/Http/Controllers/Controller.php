<?php

namespace App\Http\Controllers;

class Controller
{
    /** Landing pública. */
    public function index()
    {
        return view('public_pages.landing');
    }

    /** /robots.txt dinámico: bloquea las zonas privadas y apunta al sitemap. */
    public function robots()
    {
        $contenido = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /trabajador',
            'Disallow: /login',
            'Disallow: /registro',
            '',
            'Sitemap: ' . url('/sitemap.xml'),
            '',
        ]);

        return response($contenido, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    /** /sitemap.xml con las páginas públicas indexables. */
    public function sitemap()
    {
        // Añade aquí más URLs públicas cuando las crees (blog, contacto, legal...).
        $urls = [
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'monthly'],
        ];

        return response()
            ->view('public_pages.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
