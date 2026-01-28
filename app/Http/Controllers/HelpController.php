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
                    'title' => 'Elso lepesek',
                    'content' => 'help.articles.elso-lepesek'
                ],
                'profil-beallitasok' => [
                    'title' => 'Profil beallitasok',
                    'content' => 'help.articles.profil-beallitasok'
                ],
            ]
        ],
        'licenc' => [
            'title' => 'Licenc es kreditpontok',
            'icon' => 'fi-rr-id-badge',
            'articles' => [
                'licenc-attekintes' => [
                    'title' => 'Licenc attekintes',
                    'content' => 'help.articles.licenc-attekintes'
                ],
                'kreditpont-gyujtes' => [
                    'title' => 'Kreditpont gyujtes',
                    'content' => 'help.articles.kreditpont-gyujtes'
                ],
                'licenc-megujitas' => [
                    'title' => 'Licenc megujitas',
                    'content' => 'help.articles.licenc-megujitas'
                ],
            ]
        ],
        'tananyagok' => [
            'title' => 'Tananyagok',
            'icon' => 'fi-rr-play-circle',
            'articles' => [
                'kurzus-inditas' => [
                    'title' => 'Kurzus inditas',
                    'content' => 'help.articles.kurzus-inditas'
                ],
                'video-megtekintes' => [
                    'title' => 'Video megtekintes',
                    'content' => 'help.articles.video-megtekintes'
                ],
            ]
        ],
        'vizsgak' => [
            'title' => 'Vizsgak',
            'icon' => 'fi-rr-document-signed',
            'articles' => [
                'vizsga-tipusok' => [
                    'title' => 'Vizsga tipusok',
                    'content' => 'help.articles.vizsga-tipusok'
                ],
                'vizsgazas-menete' => [
                    'title' => 'Vizsgazas menete',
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
