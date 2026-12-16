<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PortailController extends AbstractController
{
    #[Route('/', name: 'app_accueil')]
    public function index(): Response
    {
        return $this->render('portail/index.html.twig');
    }

    #[Route('/projets', name: 'app_projets')]
    public function projets(): Response
    {
        return $this->render('portail/projets.html.twig');
    }

    #[Route('/contact', name: 'app_contact')]
    public function contact(): Response
    {
        return $this->render('portail/contact.html.twig');
    }

    #[Route('/portfolio', name: 'app_portfolio')]
    public function portfolio(): Response
    {
        return $this->render('portail/portfolio.html.twig');
    }

    #[Route('/hobbies', name: 'app_hobbies')]
    public function hobbies(): Response
    {
        return $this->render('portail/hobbies.html.twig');
    }

    #[Route('/cv', name: 'app_cv')]
    public function cv(): Response
    {
        return $this->render('portail/cv.html.twig');
    }

    #[Route('/cv/telecharger', name: 'app_cv_telecharger')]
    public function telechargerCv(): Response
    {
        $html = <<<'HTML'
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>CV - Martin Hoarau--Marty</title>
<style>
    body {
        font-family: Arial, Helvetica, sans-serif;
        color: #111111;
        margin: 24px;
        line-height: 1.45;
    }
    .header {
        border-bottom: 2px solid #1A66FF;
        padding-bottom: 14px;
        margin-bottom: 18px;
    }
    .badge {
        display: inline-block;
        background-color: #1A66FF;
        color: #ffffff;
        font-size: 11px;
        font-weight: bold;
        padding: 4px 10px;
        border-radius: 12px;
        margin-bottom: 6px;
    }
    h1 {
        font-size: 24px;
        margin: 4px 0;
        color: #000000;
    }
    .poste {
        font-size: 14px;
        font-weight: bold;
        color: #1A66FF;
        margin: 0 0 8px 0;
    }
    .accroche {
        font-size: 12px;
        color: #222222;
        margin: 0;
    }
    table.layout {
        width: 100%;
        border-collapse: collapse;
    }
    td.sidebar {
        width: 35%;
        vertical-align: top;
        padding-right: 16px;
    }
    td.main {
        width: 65%;
        vertical-align: top;
        padding-left: 16px;
        border-left: 1px solid #dddddd;
    }
    .box {
        background-color: #f4f7fb;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 14px;
    }
    h2 {
        font-size: 15px;
        color: #000000;
        border-bottom: 1px solid #cccccc;
        padding-bottom: 4px;
        margin: 0 0 10px 0;
    }
    h3 {
        font-size: 12px;
        color: #000000;
        margin: 8px 0 4px 0;
    }
    .subtitle {
        font-size: 11px;
        font-weight: bold;
        color: #1A66FF;
        margin: 2px 0 4px 0;
    }
    p, li {
        font-size: 11.5px;
        color: #111111;
    }
    ul {
        margin: 4px 0 8px 0;
        padding-left: 18px;
    }
    .entry {
        border-left: 3px solid #1A66FF;
        padding-left: 10px;
        margin-bottom: 14px;
    }
    .entry-secondary {
        border-left: 3px solid #888888;
        padding-left: 10px;
        margin-bottom: 10px;
    }
    .periode {
        font-size: 11px;
        color: #555555;
        font-weight: bold;
    }
</style>
</head>
<body>
    <div class="header">
        <div class="badge">CURRICULUM VITAE — BUT1 R&amp;T</div>
        <h1>Martin Hoarau--Marty</h1>
        <div class="poste">Candidat Alternance / Stage — Technicien Réseaux &amp; Télécoms / Administrateur Systèmes &amp; Réseaux</div>
        <p class="accroche">
            Étudiant en première année de BUT Réseaux et Télécommunications à l'IUT de Roanne, motivé par l'administration des réseaux locaux, les systèmes Linux et le développement web avec Symfony.
        </p>
    </div>

    <table class="layout">
        <tr>
            <td class="sidebar">
                <div class="box">
                    <h2>Compétences</h2>
                    <h3>Réseaux &amp; Télécoms</h3>
                    <ul>
                        <li>Configuration réseau local &amp; switchs</li>
                        <li>Analyse de trames &amp; diagnostic</li>
                        <li>Principes d'adressage &amp; protocoles</li>
                    </ul>

                    <h3>Systèmes &amp; Web</h3>
                    <ul>
                        <li>Administration Linux &amp; services/daemons</li>
                        <li>PHP / Symfony / Twig</li>
                        <li>HTML5 / CSS3 / Bootstrap</li>
                    </ul>

                    <h3>Outils &amp; Méthodes</h3>
                    <ul>
                        <li>Git &amp; GitHub, VS Code, Wamp64</li>
                        <li>Résolution méthodique d'incidents</li>
                        <li>Travail en équipe &amp; autonomie</li>
                    </ul>
                </div>

                <div class="box">
                    <h2>Coordonnées &amp; Langues</h2>
                    <p><strong>Lieu :</strong> Roanne (IUT de Roanne)</p>
                    <p><strong>E-mail :</strong> martin.hoarau-marty@exemple.fr</p>
                    <p><strong>Français :</strong> Langue maternelle</p>
                    <p><strong>Anglais :</strong> Niveau intermédiaire</p>
                </div>
            </td>

            <td class="main">
                <h2>Formations</h2>
                <div class="entry">
                    <div><strong>BUT Réseaux et Télécommunications (BUT1 R&amp;T)</strong> <span class="periode">— 2026 – En cours</span></div>
                    <div class="subtitle">IUT de Roanne — Université Jean Monnet</div>
                    <p>Réseaux locaux, systèmes d'exploitation, télécommunications et développement d'applications web (SAE 1.04).</p>
                </div>
                <div class="entry-secondary">
                    <div><strong>Baccalauréat (à personnaliser)</strong> <span class="periode">— Année d'obtention</span></div>
                    <p>Lycée — Spécialités / filière et mentions éventuelles.</p>
                </div>

                <h2>Expériences Professionnelles</h2>
                <div class="entry">
                    <div><strong>Projets &amp; Travaux Pratiques — Réseaux, Linux &amp; Symfony</strong> <span class="periode">— 2026</span></div>
                    <div class="subtitle">IUT de Roanne — SAE 1.04 &amp; TP</div>
                    <ul>
                        <li>Développement d'un site portfolio multi-pages sous Symfony, Twig et Bootstrap avec gestion des routes et du versioning Git.</li>
                        <li>Configuration d'interfaces sur switchs, suivi de services Linux et résolution de problèmes d'environnement PHP/OpenSSL.</li>
                    </ul>
                </div>
                <div class="entry-secondary">
                    <div><strong>Expérience professionnelle / Job étudiant (à compléter)</strong> <span class="periode">— Période</span></div>
                    <p>Ajoute ici tes stages, jobs d'été ou missions ponctuelles en mettant en avant l'accueil, la rigueur et le travail en équipe.</p>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;

        return new Response($html, 200, [
            'Content-Type' => 'application/msword; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="CV_Martin_Hoarau_Marty.doc"',
        ]);
    }
}