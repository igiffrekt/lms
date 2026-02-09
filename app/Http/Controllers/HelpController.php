<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelpController extends Controller
{
    /**
     * Help categories and articles (static for now, can be database-driven later)
     * Hungarian content for the LMS user guide
     */
    protected $helpContent = [
        'alapok' => [
            'title' => 'Alapok',
            'icon' => 'fi-rr-book-open-cover',
            'articles' => [
                'elso-lepesek' => [
                    'title' => 'Első lépések',
                    'content' => 'help.articles.elso-lepesek'
                ],
                'profil-beallitasok' => [
                    'title' => 'Profil beállítások',
                    'content' => 'help.articles.profil-beallitasok'
                ],
            ]
        ],
        'licenc' => [
            'title' => 'Licenc és kreditpontok',
            'icon' => 'fi-rr-id-badge',
            'articles' => [
                'licenc-attekintes' => [
                    'title' => 'Licenc áttekintés',
                    'content' => 'help.articles.licenc-attekintes'
                ],
                'kreditpont-gyujtes' => [
                    'title' => 'Kreditpont gyűjtés',
                    'content' => 'help.articles.kreditpont-gyujtes'
                ],
                'licenc-megujitas' => [
                    'title' => 'Licenc megújítás',
                    'content' => 'help.articles.licenc-megujitas'
                ],
            ]
        ],
        'tananyagok' => [
            'title' => 'Tananyagok',
            'icon' => 'fi-rr-play-circle',
            'articles' => [
                'kurzus-inditas' => [
                    'title' => 'Kurzus indítás',
                    'content' => 'help.articles.kurzus-inditas'
                ],
                'video-megtekintes' => [
                    'title' => 'Videó megtekintés',
                    'content' => 'help.articles.video-megtekintes'
                ],
            ]
        ],
        'vizsgak' => [
            'title' => 'Vizsgák',
            'icon' => 'fi-rr-document-signed',
            'articles' => [
                'vizsga-tipusok' => [
                    'title' => 'Vizsga típusok',
                    'content' => 'help.articles.vizsga-tipusok'
                ],
                'vizsgazas-menete' => [
                    'title' => 'Vizsgázás menete',
                    'content' => 'help.articles.vizsgazas-menete'
                ],
            ]
        ],
    ];

    /**
     * Display the help landing page with all categories
     */
    public function index()
    {
        $categories = $this->helpContent;
        return view('frontend.default.help.index', compact('categories'));
    }

    /**
     * Display a specific help article
     */
    public function show($category, $article)
    {
        if (!isset($this->helpContent[$category]['articles'][$article])) {
            abort(404);
        }

        $articleData = $this->helpContent[$category]['articles'][$article];
        $categoryData = $this->helpContent[$category];
        $allCategories = $this->helpContent;

        return view('frontend.default.help.article', compact('articleData', 'categoryData', 'allCategories', 'category', 'article'));
    }
}
