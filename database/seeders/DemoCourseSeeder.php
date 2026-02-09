<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Section;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoCourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Creates demo courses with text-based content, quizzes, and certificates.
     */
    public function run(): void
    {
        // Get or create admin user as course creator
        // role = 'admin' for admin users in this system
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $admin = User::first();
        }

        if (!$admin) {
            $this->command->error('No user found to assign as course creator. Please create a user first.');
            return;
        }

        // Create category for rules/regulations courses
        $category = Category::firstOrCreate(
            ['slug' => 'szabalyzatok-kepzesek'],
            [
                'title' => 'Szabályzatok és képzések',
                'parent_id' => 0,
                'thumbnail' => 'placeholder.png',
                'status' => 1,
            ]
        );

        $this->command->info("Category created: {$category->title}");

        // Define courses with their content
        $coursesData = [
            [
                'title' => 'MKSZ Játékszabályok alapjai',
                'slug' => 'mksz-jatekszabalyok-alapjai',
                'short_description' => 'A kézilabda játékszabályok alapvető ismereteinek elsajátítása.',
                'description' => '<h2>Kurzus leírás</h2>
                    <p>Ez a kurzus átfogó képzést nyújt a kézilabda játékszabályairól. A tananyag végén feleletválasztós teszttel ellenőrizheti tudását, sikeres teljesítés esetén bizonyítványt kap.</p>
                    <h3>Mit fog tanulni?</h3>
                    <ul>
                        <li>A játéktér és felszerelések szabályai</li>
                        <li>Játékidő és szünetek</li>
                        <li>Szabálytalanságok és büntetések</li>
                        <li>Gólszerzés szabályai</li>
                    </ul>',
                'outcomes' => json_encode([
                    'Ismeri a pálya méreteit és jelöléseit',
                    'Tudja a labda és kapu szabványos méreteit',
                    'Érti a játékidő szabályait',
                    'Felismeri a szabálytalanságokat'
                ]),
                'requirements' => json_encode([
                    'Nincs előzetes követelmény',
                    'Alapvető kézilabda ismeretek előnyösek'
                ]),
                'credit_points' => 2,
                'level' => 'beginner',
                'sections' => [
                    [
                        'title' => '1. A játéktér',
                        'lessons' => [
                            [
                                'title' => 'A pálya méretei és jelölései',
                                'description' => '
                                    <h2>A kézilabda pálya</h2>
                                    <p>A kézilabda pálya egy téglalap alakú terület, amelynek szabványos méretei:</p>
                                    <ul>
                                        <li><strong>Hosszúság:</strong> 40 méter</li>
                                        <li><strong>Szélesség:</strong> 20 méter</li>
                                    </ul>

                                    <h3>Fontos vonalak</h3>
                                    <p>A pályán több fontos vonal található:</p>
                                    <ol>
                                        <li><strong>Középvonal:</strong> A pályát két egyenlő részre osztja</li>
                                        <li><strong>Kaputerület vonal (6 méteres):</strong> A kapu előtti félkör alakú terület határa</li>
                                        <li><strong>Szabaddobás vonal (9 méteres):</strong> Szaggatott vonal a kaputerületen kívül</li>
                                        <li><strong>7 méteres vonal:</strong> A büntetődobás helye</li>
                                    </ol>

                                    <div class="alert alert-info">
                                        <strong>Fontos!</strong> A vonalak szélessége 5 cm, kivéve a kapuvonalat, ami 8 cm széles.
                                    </div>

                                    <h3>A kaputerület</h3>
                                    <p>A kaputerület (vagy 6 méteres terület) egy félkör alakú zóna a kapu előtt. Ebbe a területbe csak a kapus léphet be.</p>
                                ',
                                'duration' => '00:10:00',
                            ],
                            [
                                'title' => 'A kapu és a labda',
                                'description' => '
                                    <h2>A kapu</h2>
                                    <p>A kézilabda kapu szabványos méretei:</p>
                                    <ul>
                                        <li><strong>Belső szélesség:</strong> 3 méter</li>
                                        <li><strong>Belső magasság:</strong> 2 méter</li>
                                    </ul>
                                    <p>A kapunak stabilnak kell lennie és a háló megfelelően rögzítve.</p>

                                    <h2>A labda</h2>
                                    <p>A labda mérete és súlya korcsoportonként változik:</p>

                                    <h3>Felnőtt férfi (méret 3)</h3>
                                    <ul>
                                        <li>Kerület: 58-60 cm</li>
                                        <li>Súly: 425-475 gramm</li>
                                    </ul>

                                    <h3>Felnőtt női (méret 2)</h3>
                                    <ul>
                                        <li>Kerület: 54-56 cm</li>
                                        <li>Súly: 325-375 gramm</li>
                                    </ul>

                                    <h3>Ifjúsági (méret 1)</h3>
                                    <ul>
                                        <li>Kerület: 50-52 cm</li>
                                        <li>Súly: 290-330 gramm</li>
                                    </ul>
                                ',
                                'duration' => '00:08:00',
                            ],
                        ],
                    ],
                    [
                        'title' => '2. A játék menete',
                        'lessons' => [
                            [
                                'title' => 'Játékidő és csapatok',
                                'description' => '
                                    <h2>Játékidő</h2>
                                    <p>A mérkőzés időtartama korcsoportonként változik:</p>

                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Korcsoport</th>
                                                <th>Játékidő</th>
                                                <th>Szünet</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Felnőtt</td>
                                                <td>2 x 30 perc</td>
                                                <td>10 perc</td>
                                            </tr>
                                            <tr>
                                                <td>Ifjúsági (16-18)</td>
                                                <td>2 x 30 perc</td>
                                                <td>10 perc</td>
                                            </tr>
                                            <tr>
                                                <td>Serdülő (12-16)</td>
                                                <td>2 x 25 perc</td>
                                                <td>10 perc</td>
                                            </tr>
                                            <tr>
                                                <td>Mini (8-12)</td>
                                                <td>2 x 20 perc</td>
                                                <td>10 perc</td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <h2>A csapatok</h2>
                                    <p>Egy csapat maximum <strong>14 játékosból</strong> állhat:</p>
                                    <ul>
                                        <li>7 játékos lehet egyszerre a pályán (6 mezőnyjátékos + 1 kapus)</li>
                                        <li>A többi játékos a kispadon várakozik</li>
                                        <li>A cserék száma korlátlan</li>
                                    </ul>
                                ',
                                'duration' => '00:12:00',
                            ],
                            [
                                'title' => 'Szabálytalanságok és büntetések',
                                'description' => '
                                    <h2>Gyakori szabálytalanságok</h2>

                                    <h3>Lépésszabály</h3>
                                    <p>A labdát tartó játékos <strong>maximum 3 lépést</strong> tehet labdavezetés nélkül.</p>

                                    <h3>Labdatartás szabály</h3>
                                    <p>A labdát <strong>maximum 3 másodpercig</strong> tarthatja a játékos mozdulatlanul.</p>

                                    <h3>Passzív játék</h3>
                                    <p>Ha a csapat nem mutat szándékot a gólszerzésre, a játékvezetők figyelmeztetik, majd labdát vesztenek.</p>

                                    <h2>Büntetések</h2>

                                    <h3>Szabaddobás</h3>
                                    <p>A legtöbb szabálytalanságért szabaddobást ítélnek. A dobást a szabálytalanság helyéről kell elvégezni.</p>

                                    <h3>7 méteres (büntető)</h3>
                                    <p>Akkor ítélik, ha a védő csapat meggátolja a tiszta gólhelyzetet szabálytalan módon.</p>

                                    <h3>Kiállítások</h3>
                                    <ul>
                                        <li><strong>Sárga lap (figyelmeztetés):</strong> Kisebb szabálytalanságokért</li>
                                        <li><strong>2 perces kiállítás:</strong> Durva szabálytalanságért</li>
                                        <li><strong>Piros lap (kizárás):</strong> Súlyos szabálytalanságért</li>
                                    </ul>
                                ',
                                'duration' => '00:15:00',
                            ],
                        ],
                    ],
                ],
                'quiz' => [
                    'duration' => 15,
                    'pass_mark' => 70,
                    'questions' => [
                        [
                            'title' => 'Mekkora a szabványos kézilabda pálya hosszúsága?',
                            'options' => json_encode(['30 méter', '35 méter', '40 méter', '45 méter']),
                            'answer' => '40 méter',
                        ],
                        [
                            'title' => 'Milyen széles a kézilabda pálya?',
                            'options' => json_encode(['15 méter', '18 méter', '20 méter', '22 méter']),
                            'answer' => '20 méter',
                        ],
                        [
                            'title' => 'Mi a kapu belső szélessége?',
                            'options' => json_encode(['2 méter', '2,5 méter', '3 méter', '3,5 méter']),
                            'answer' => '3 méter',
                        ],
                        [
                            'title' => 'Hány játékos lehet egyszerre a pályán csapatonként?',
                            'options' => json_encode(['5', '6', '7', '11']),
                            'answer' => '7',
                        ],
                        [
                            'title' => 'Mennyi a felnőtt mérkőzés játékideje?',
                            'options' => json_encode(['2 x 20 perc', '2 x 25 perc', '2 x 30 perc', '2 x 45 perc']),
                            'answer' => '2 x 30 perc',
                        ],
                        [
                            'title' => 'Maximum hány lépést tehet a játékos labdavezetés nélkül?',
                            'options' => json_encode(['2', '3', '4', '5']),
                            'answer' => '3',
                        ],
                        [
                            'title' => 'Hány másodpercig tarthatja a játékos a labdát mozdulatlanul?',
                            'options' => json_encode(['2', '3', '4', '5']),
                            'answer' => '3',
                        ],
                        [
                            'title' => 'Melyik vonalról végzik a büntetődobást?',
                            'options' => json_encode(['6 méteres', '7 méteres', '9 méteres', '10 méteres']),
                            'answer' => '7 méteres',
                        ],
                        [
                            'title' => 'Mi a felnőtt férfi labda kerülete?',
                            'options' => json_encode(['50-52 cm', '54-56 cm', '58-60 cm', '62-64 cm']),
                            'answer' => '58-60 cm',
                        ],
                        [
                            'title' => 'Mennyi ideig tart a 2 perces kiállítás?',
                            'options' => json_encode(['1 perc', '2 perc', '5 perc', '10 perc']),
                            'answer' => '2 perc',
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Sportolói magatartás és etika',
                'slug' => 'sportoloi-magatartas-es-etika',
                'short_description' => 'A sportolói magatartás és a fair play alapelvei a kézilabdában.',
                'description' => '<h2>Kurzus leírás</h2>
                    <p>A kurzus célja a sportolói magatartás és etikai alapelvek megismertetése. Kiemelten foglalkozunk a fair play-el, a dopping elleni küzdelemmel és a sportolói felelősséggel.</p>
                    <h3>Témakörök</h3>
                    <ul>
                        <li>Fair play alapelvek</li>
                        <li>Sportolói jogok és kötelességek</li>
                        <li>Dopping megelőzés</li>
                        <li>Konfliktuskezelés</li>
                    </ul>',
                'outcomes' => json_encode([
                    'Érti a fair play jelentőségét',
                    'Ismeri a sportolói kötelességeket',
                    'Tudja a dopping szabályokat',
                    'Képes konfliktusokat kezelni'
                ]),
                'requirements' => json_encode([
                    'Nincs előzetes követelmény'
                ]),
                'credit_points' => 3,
                'level' => 'beginner',
                'sections' => [
                    [
                        'title' => '1. Fair Play alapelvek',
                        'lessons' => [
                            [
                                'title' => 'Mi a fair play?',
                                'description' => '
                                    <h2>A fair play fogalma</h2>
                                    <p>A fair play több, mint szabálykövetés. Ez egy <strong>életfilozófia</strong>, amely a sportban és azon túl is érvényes.</p>

                                    <h3>A fair play pillérei</h3>
                                    <ol>
                                        <li><strong>Tisztelet:</strong> Az ellenfél, a játékvezetők, a csapattársak és a nézők iránti tisztelet</li>
                                        <li><strong>Becsületesség:</strong> A szabályok betartása akkor is, ha senki nem látja</li>
                                        <li><strong>Sportszerűség:</strong> A győzelem és vereség méltóságteljes kezelése</li>
                                        <li><strong>Felelősség:</strong> A saját tetteinkért való felelősségvállalás</li>
                                    </ol>

                                    <h3>Fair play a gyakorlatban</h3>
                                    <ul>
                                        <li>Kézfogás a mérkőzés előtt és után</li>
                                        <li>A sérült játékos segítése</li>
                                        <li>A játékvezetői döntések elfogadása</li>
                                        <li>A vereség sportszerű elfogadása</li>
                                    </ul>

                                    <blockquote>
                                        "A győzelem csak akkor ér valamit, ha tisztességesen szereztük."
                                    </blockquote>
                                ',
                                'duration' => '00:10:00',
                            ],
                            [
                                'title' => 'Tiszteletlenség következményei',
                                'description' => '
                                    <h2>A tiszteletlen viselkedés típusai</h2>

                                    <h3>A játékvezetőkkel szembeni tiszteletlenség</h3>
                                    <ul>
                                        <li>Döntések vitatása</li>
                                        <li>Sértő megjegyzések</li>
                                        <li>Provokatív gesztusok</li>
                                    </ul>
                                    <p><strong>Következmény:</strong> Figyelmeztetés, kiállítás, akár eltiltás</p>

                                    <h3>Az ellenfélel szembeni tiszteletlenség</h3>
                                    <ul>
                                        <li>Szándékos durvaság</li>
                                        <li>Verbális provokáció</li>
                                        <li>Unsportsmanlike conduct</li>
                                    </ul>
                                    <p><strong>Következmény:</strong> Kiállítás, kizárás, utólagos fegyelmi eljárás</p>

                                    <h2>A fegyelmi eljárás</h2>
                                    <p>Súlyos esetekben az MKSZ fegyelmi bizottsága jár el:</p>
                                    <ol>
                                        <li>Pénzbírság</li>
                                        <li>Eltiltás meghatározott időre</li>
                                        <li>Súlyos esetben végleges eltiltás</li>
                                    </ol>
                                ',
                                'duration' => '00:08:00',
                            ],
                        ],
                    ],
                    [
                        'title' => '2. Dopping megelőzés',
                        'lessons' => [
                            [
                                'title' => 'Tiltott szerek és módszerek',
                                'description' => '
                                    <h2>Mi a dopping?</h2>
                                    <p>A dopping olyan teljesítményfokozó szerek vagy módszerek használata, amelyeket a Nemzetközi Dopping Ellenes Ügynökség (WADA) tiltott listára helyezett.</p>

                                    <h3>Tiltott szerkategóriák</h3>
                                    <ul>
                                        <li><strong>Anabolikus szerek:</strong> Szteroidok, növekedési hormonok</li>
                                        <li><strong>Stimulánsok:</strong> Amfetamin, kokain, efedrin</li>
                                        <li><strong>Béta-blokkolók:</strong> Szívritmus csökkentők</li>
                                        <li><strong>Diuretikumok:</strong> Vizelethajtók (maszkírozásra)</li>
                                    </ul>

                                    <h3>Tiltott módszerek</h3>
                                    <ul>
                                        <li>Vérátömlesztés</li>
                                        <li>Génmanipuláció</li>
                                        <li>Mintahamisítás</li>
                                    </ul>

                                    <div class="alert alert-danger">
                                        <strong>Figyelem!</strong> Még gyógyszertári készítmények is tartalmazhatnak tiltott anyagot. Mindig ellenőrizze a WADA listán!
                                    </div>
                                ',
                                'duration' => '00:12:00',
                            ],
                            [
                                'title' => 'A sportoló felelőssége',
                                'description' => '
                                    <h2>Szigorú felelősség elve</h2>
                                    <p>A sportban érvényesül a <strong>szigorú felelősség elve</strong>, ami azt jelenti:</p>
                                    <ul>
                                        <li>A sportoló felelős mindenért, ami a szervezetébe kerül</li>
                                        <li>Nem mentség a tudatlanság</li>
                                        <li>Nem mentség a harmadik fél (edző, orvos) felelőssége</li>
                                    </ul>

                                    <h3>Teendők ellenőrzés esetén</h3>
                                    <ol>
                                        <li>Személyazonosság igazolása</li>
                                        <li>Mintaadás felügyelet mellett</li>
                                        <li>Dokumentumok aláírása</li>
                                        <li>Gyógyszerek bejelentése</li>
                                    </ol>

                                    <h3>TUE - Terápiás Célú Mentesség</h3>
                                    <p>Ha gyógyszerszedés szükséges, előzetesen TUE-t kell kérni a HUNADO-tól.</p>

                                    <h3>Büntetések dopping esetén</h3>
                                    <ul>
                                        <li>Első szabálysértés: 4 év eltiltás</li>
                                        <li>Második szabálysértés: 8 év vagy élethosszig tartó eltiltás</li>
                                        <li>Eredmények törlése</li>
                                    </ul>
                                ',
                                'duration' => '00:10:00',
                            ],
                        ],
                    ],
                ],
                'quiz' => [
                    'duration' => 10,
                    'pass_mark' => 70,
                    'questions' => [
                        [
                            'title' => 'Mi a fair play alapja?',
                            'options' => json_encode(['Győzelem minden áron', 'Tisztelet és sportszerűség', 'Szabályok kihasználása', 'Ellenfél legyőzése']),
                            'answer' => 'Tisztelet és sportszerűség',
                        ],
                        [
                            'title' => 'Mi a szigorú felelősség elve?',
                            'options' => json_encode([
                                'Az edző felel mindenért',
                                'A sportoló felel azért, ami a szervezetébe kerül',
                                'Az orvos felel a gyógyszerekért',
                                'A szövetség felel mindenért'
                            ]),
                            'answer' => 'A sportoló felel azért, ami a szervezetébe kerül',
                        ],
                        [
                            'title' => 'Mi a TUE?',
                            'options' => json_encode([
                                'Tiltott Ügynökség Ellenőrzés',
                                'Terápiás Célú Mentesség',
                                'Testnevelési Útmutató Egyesület',
                                'Torna Utáni Értékelés'
                            ]),
                            'answer' => 'Terápiás Célú Mentesség',
                        ],
                        [
                            'title' => 'Mennyi az első dopping szabálysértés büntetése?',
                            'options' => json_encode(['1 év', '2 év', '4 év', '10 év']),
                            'answer' => '4 év',
                        ],
                        [
                            'title' => 'Melyik NEM tiltott szerkategória?',
                            'options' => json_encode(['Anabolikus szerek', 'Stimulánsok', 'Vitaminok', 'Diuretikumok']),
                            'answer' => 'Vitaminok',
                        ],
                        [
                            'title' => 'Mi a játékvezetői döntéssel kapcsolatos helyes magatartás?',
                            'options' => json_encode([
                                'Hangosan reklamálni',
                                'Elfogadni a döntést',
                                'A nézőkhöz fordulni',
                                'Elhagyni a pályát'
                            ]),
                            'answer' => 'Elfogadni a döntést',
                        ],
                        [
                            'title' => 'Mi a WADA?',
                            'options' => json_encode([
                                'World Anti-Doping Agency',
                                'World Athletic Development Association',
                                'Water And Doping Analysis',
                                'World Association of Drug Athletes'
                            ]),
                            'answer' => 'World Anti-Doping Agency',
                        ],
                        [
                            'title' => 'Melyik tiltott módszer?',
                            'options' => json_encode(['Masszázs', 'Vérátömlesztés', 'Jegelés', 'Nyújtás']),
                            'answer' => 'Vérátömlesztés',
                        ],
                    ],
                ],
            ],
            [
                'title' => 'Játékvezetői jelek és kommunikáció',
                'slug' => 'jatekvezetoi-jelek-es-kommunikacio',
                'short_description' => 'A játékvezetői kézjelek és kommunikációs technikák elsajátítása.',
                'description' => '<h2>Kurzus leírás</h2>
                    <p>Ez a kurzus bemutatja a játékvezetők által használt hivatalos kézjeleket és kommunikációs technikákat. A tananyag segít megérteni a mérkőzés során alkalmazott jelzéseket.</p>
                    <h3>Célcsoport</h3>
                    <ul>
                        <li>Játékvezetők</li>
                        <li>Edzők</li>
                        <li>Játékosok</li>
                        <li>Sportkedvelők</li>
                    </ul>',
                'outcomes' => json_encode([
                    'Felismeri az összes hivatalos kézjelet',
                    'Érti a játékvezetők közötti kommunikációt',
                    'Tudja a számjelzéseket',
                    'Ismeri a különleges szituációk jelzéseit'
                ]),
                'requirements' => json_encode([
                    'Alapvető játékszabály ismeret ajánlott'
                ]),
                'credit_points' => 2,
                'level' => 'intermediate',
                'sections' => [
                    [
                        'title' => '1. Alapvető kézjelek',
                        'lessons' => [
                            [
                                'title' => 'Játékmenet jelzései',
                                'description' => '
                                    <h2>A játék irányításának jelzései</h2>

                                    <h3>Kezdődobás / Irányjelzés</h3>
                                    <p>A játékvezető egyik karját vízszintesen kinyújtja a támadó csapat irányába, mutatva melyik csapat kapja a labdát.</p>

                                    <h3>Szabaddobás</h3>
                                    <p>A kar a támadó csapat irányába mutat, kb. 45 fokos szögben felfelé.</p>

                                    <h3>Bedobás</h3>
                                    <p>A kar vízszintesen előre mutat, az ujjak a pálya irányába mutatnak.</p>

                                    <h3>Kapusdobás</h3>
                                    <p>A kar a kaputerület irányába mutat.</p>

                                    <h3>Gól</h3>
                                    <p>Mindkét kar felfelé emelve, a középkör irányába mutatva.</p>

                                    <h3>Időkérés (csapat)</h3>
                                    <p>T betűt formálunk a kezünkkel: egyik tenyér vízszintesen, a másik függőlegesen rátéve.</p>
                                ',
                                'duration' => '00:12:00',
                            ],
                            [
                                'title' => 'Szabálytalanságok jelzései',
                                'description' => '
                                    <h2>Szabálytalanságok kézjelei</h2>

                                    <h3>Lépésszabály</h3>
                                    <p>Mindkét kar könyökben behajlítva, egymás körül forgatva (kerékpározás mozdulat).</p>

                                    <h3>Labdatartás (3 másodperc)</h3>
                                    <p>Három ujj felemelése (mint a szám 3).</p>

                                    <h3>Dupla labdavezetés</h3>
                                    <p>Mindkét kéz felfelé-lefelé mozgatása, mintha labdát pattintanánk.</p>

                                    <h3>Kaputerület megsértése (támadó)</h3>
                                    <p>Kar előre nyújtva, az ujjak lefelé mutatnak, a kéz körkörös mozgást végez.</p>

                                    <h3>Passzív játék figyelmeztetés</h3>
                                    <p>Egyik kar magasra emelve, kézfej nyitott tenyérrel előre.</p>

                                    <h3>Lökés, ütés</h3>
                                    <p>Ököllel a másik tenyérbe ütés mozdulata.</p>
                                ',
                                'duration' => '00:10:00',
                            ],
                        ],
                    ],
                    [
                        'title' => '2. Büntetések jelzései',
                        'lessons' => [
                            [
                                'title' => 'Figyelmeztetés és kiállítás',
                                'description' => '
                                    <h2>Fegyelmi büntetések jelzései</h2>

                                    <h3>Figyelmeztetés (sárga lap)</h3>
                                    <p>A sárga lap felmutatása, a szabálytalanságot elkövető játékos felé fordulva.</p>

                                    <h3>2 perces kiállítás</h3>
                                    <p>A kar oldalra nyújtva, kézfej felfelé, két ujj (mutató és középső) felemelve.</p>
                                    <p>A jegyzőkönyvvezetőnek meg kell mutatni a kiállított játékos mezszámát is.</p>

                                    <h3>Kizárás (piros lap)</h3>
                                    <p>A piros lap felmutatása, a kizárt játékos felé fordulva.</p>

                                    <h3>Diszkvalifikáció</h3>
                                    <p>Piros lap felmutatása, majd mindkét kar keresztbe téve a mellkas előtt.</p>

                                    <h2>Számjelzések</h2>
                                    <p>A játékvezető a jegyzőkönyvvezetőnek mutatja a játékos számát:</p>
                                    <ul>
                                        <li>1-5: Egy kéz megfelelő számú ujjal</li>
                                        <li>6-10: Egyik kéz öt ujj, másik kéz a maradék</li>
                                        <li>11-15: Ökölbe zárt kéz + ujjak</li>
                                    </ul>
                                ',
                                'duration' => '00:10:00',
                            ],
                            [
                                'title' => '7 méteres és speciális jelzések',
                                'description' => '
                                    <h2>Büntetődobás (7 méter)</h2>
                                    <p>A játékvezető a 7 méteres pont irányába mutat, síppal jelezve a döntést.</p>

                                    <h3>Mikor ítélnek 7 méterest?</h3>
                                    <ul>
                                        <li>Tiszta gólhelyzet szabálytalan megakadályozása</li>
                                        <li>Labda szándékos visszajátszása a kapushoz a kaputerületbe</li>
                                        <li>Védő belépése a kaputerületbe védés céljából</li>
                                    </ul>

                                    <h2>Speciális szituációk</h2>

                                    <h3>Előnyszabály</h3>
                                    <p>Mindkét kar előre nyújtva, tenyerekkel felfelé, "gyerünk" jellegű mozdulattal.</p>

                                    <h3>Időmérés (stopperolás)</h3>
                                    <p>Egyik kar felemelve, kézfej nyitott tenyérrel előre - az idő megállítása.</p>

                                    <h3>Mérkőzés vége</h3>
                                    <p>Három rövid sípszó, mindkét kar felfelé emelve, majd keresztbe téve.</p>
                                ',
                                'duration' => '00:08:00',
                            ],
                        ],
                    ],
                ],
                'quiz' => [
                    'duration' => 12,
                    'pass_mark' => 70,
                    'questions' => [
                        [
                            'title' => 'Hogyan jelzi a játékvezető a lépésszabályt?',
                            'options' => json_encode([
                                'Három ujj felemelése',
                                'Karok egymás körül forgatása',
                                'Ököl a tenyérbe',
                                'Kar felfelé emelve'
                            ]),
                            'answer' => 'Karok egymás körül forgatása',
                        ],
                        [
                            'title' => 'Mit jelent a három felfelé emelt ujj?',
                            'options' => json_encode(['3 méter', '3 másodperces labdatartás', '3 lépés', '3. figyelmeztetés']),
                            'answer' => '3 másodperces labdatartás',
                        ],
                        [
                            'title' => 'Hogyan jelzik a 2 perces kiállítást?',
                            'options' => json_encode([
                                'Piros lap felmutatása',
                                'Sárga lap felmutatása',
                                'Két ujj felemelése oldalra nyújtott karral',
                                'Mindkét kar keresztbe téve'
                            ]),
                            'answer' => 'Két ujj felemelése oldalra nyújtott karral',
                        ],
                        [
                            'title' => 'Mi a passzív játék figyelmeztetés jelzése?',
                            'options' => json_encode([
                                'Sárga lap',
                                'Kar magasra emelve, nyitott tenyér',
                                'Két kar előre nyújtva',
                                'Sípjelzés háromszor'
                            ]),
                            'answer' => 'Kar magasra emelve, nyitott tenyér',
                        ],
                        [
                            'title' => 'Hogyan jelzik a gólt?',
                            'options' => json_encode([
                                'Egy kar felfelé',
                                'Mindkét kar felfelé, középkör felé',
                                'Sípjelzés kétszer',
                                'Kar a kapu felé mutat'
                            ]),
                            'answer' => 'Mindkét kar felfelé, középkör felé',
                        ],
                        [
                            'title' => 'Mit jelent a diszkvalifikáció jelzés?',
                            'options' => json_encode([
                                'Sárga lap + piros lap',
                                'Piros lap + karok keresztbe a mellkas előtt',
                                'Két perces kiállítás kétszer',
                                'Három sípjelzés'
                            ]),
                            'answer' => 'Piros lap + karok keresztbe a mellkas előtt',
                        ],
                        [
                            'title' => 'Hogyan jelzik a dupla labdavezetést?',
                            'options' => json_encode([
                                'Két ujj felemelése',
                                'Karok forgatása',
                                'Mindkét kéz pattintó mozgása',
                                'Ökölbe zárt kéz'
                            ]),
                            'answer' => 'Mindkét kéz pattintó mozgása',
                        ],
                        [
                            'title' => 'Mi az előnyszabály jelzése?',
                            'options' => json_encode([
                                'Sípjelzés nélkül folytatódik a játék',
                                'Mindkét kar előre, "gyerünk" mozdulattal',
                                'Kar a támadó csapat felé',
                                'Sárga lap felmutatása'
                            ]),
                            'answer' => 'Mindkét kar előre, "gyerünk" mozdulattal',
                        ],
                    ],
                ],
            ],
        ];

        foreach ($coursesData as $courseData) {
            $this->createCourse($courseData, $admin->id, $category->id);
        }

        $this->command->info('Demo courses with text content, quizzes, and certificates created successfully!');
    }

    /**
     * Create a course with sections, lessons, and quiz
     */
    private function createCourse(array $data, int $userId, int $categoryId): void
    {
        // Check if course already exists
        $existingCourse = Course::where('slug', $data['slug'])->first();
        if ($existingCourse) {
            $this->command->warn("Course already exists: {$data['title']} - skipping");
            return;
        }

        // Create course
        $course = Course::create([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'short_description' => $data['short_description'],
            'description' => $data['description'],
            'outcomes' => $data['outcomes'],
            'requirements' => $data['requirements'],
            'user_id' => $userId,
            'category_id' => $categoryId,
            'course_type' => 'general',
            'status' => 'active',
            'level' => $data['level'],
            'language' => 'hungarian',
            'is_paid' => 0,
            'price' => 0,
            'credit_points' => $data['credit_points'],
            'thumbnail' => 'placeholder.png',
        ]);

        $this->command->info("  Created course: {$course->title}");

        // Create sections and lessons
        $sortOrder = 1;
        foreach ($data['sections'] as $sectionIndex => $sectionData) {
            $section = Section::create([
                'title' => $sectionData['title'],
                'course_id' => $course->id,
                'sort' => $sectionIndex + 1,
            ]);

            foreach ($sectionData['lessons'] as $lessonIndex => $lessonData) {
                Lesson::create([
                    'title' => $lessonData['title'],
                    'user_id' => $userId,
                    'course_id' => $course->id,
                    'section_id' => $section->id,
                    'lesson_type' => 'text',
                    'duration' => $lessonData['duration'],
                    'description' => $lessonData['description'],
                    'is_free' => 0,
                    'sort' => $sortOrder++,
                    'status' => 1,
                ]);
            }
        }

        // Create quiz section
        $quizSection = Section::create([
            'title' => 'Záróvizsga',
            'course_id' => $course->id,
            'sort' => count($data['sections']) + 1,
        ]);

        // Create quiz - note: quizzes table uses section_id to link to course
        $quiz = Quiz::create([
            'user_id' => $userId,
            'title' => 'Záróvizsga - ' . $data['title'],
            'section_id' => $quizSection->id,
            'duration' => $data['quiz']['duration'],
            'total_mark' => count($data['quiz']['questions']) * 10,
            'pass_mark' => $data['quiz']['pass_mark'],
            'summary' => 'Ez a tanfolyam záróvizsgája. A vizsga sikeres teljesítéséhez el kell érned a megadott minimum pontszámot.',
            'attempts' => 3, // Allow 3 attempts
            'sort' => $sortOrder,
        ]);

        // Create quiz lesson
        Lesson::create([
            'title' => 'Záróvizsga - ' . $data['title'],
            'user_id' => $userId,
            'course_id' => $course->id,
            'section_id' => $quizSection->id,
            'lesson_type' => 'quiz',
            'lesson_src' => $quiz->id,
            'duration' => '00:' . str_pad($data['quiz']['duration'], 2, '0', STR_PAD_LEFT) . ':00',
            'is_free' => 0,
            'sort' => $sortOrder,
            'status' => 1,
            'total_mark' => count($data['quiz']['questions']) * 10,
            'pass_mark' => $data['quiz']['pass_mark'],
        ]);

        // Create questions
        foreach ($data['quiz']['questions'] as $qIndex => $questionData) {
            Question::create([
                'quiz_id' => $quiz->id,
                'title' => $questionData['title'],
                'type' => 'mcq',
                'options' => $questionData['options'],
                'answer' => $questionData['answer'],
                'sort' => $qIndex + 1,
            ]);
        }

        $this->command->info("    - Added {$sortOrder} lessons and " . count($data['quiz']['questions']) . " quiz questions");
    }
}
