<?php

namespace App\DataFixtures;

use App\Entity\Page;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class PageFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. ONZE KAMERS
        |--------------------------------------------------------------------------
        */

        $kamers = (new Page())
            ->setTitle('Onze Kamers')
            ->setSlug('ontdek-onze-kamers')
            ->setContent(<<<HTML
<h1 class="text-center mb-4" style="color: #B5925C;">Ontdek Onze Kamers</h1>
<div class="container text-center" style="max-width: 850px;">
    <p class="mt-5 text-muted">
        Welkom in het 3-duimen <strong>Hotel De Zonne Vallei</strong>, waar luxe en comfort hand in hand gaan.
        Gelegen in het hart van Alkmaar, bieden onze kamers een perfecte balans tussen modern design en gezelligheid.
        Of u nu voor een romantisch uitje, een familievakantie of een zakelijke bijeenkomst komt, ons hotel heeft precies
        wat u nodig heeft voor een onvergetelijk verblijf. Geniet van de rust en elegantie van onze kamers en ervaar de
        uitzonderlijke gastvrijheid die ons hotel kenmerkt.
    </p>

    <h2 class="mt-5" style="color: #B5925C;">Kamertypes</h2>

    <h3 class="mt-4" style="color: #B5925C;">1. Comfort Kamer</h3>
    <p class="text-muted">
        Onze Comfort Kamer biedt een serene ontsnapping met alle basisvoorzieningen die u nodig heeft.
        Geniet van een comfortabel bed, een moderne badkamer en een prachtig uitzicht op de stad.
        Perfect voor een kort verblijf of een zakenreis.
    </p>

    <h3 class="mt-4" style="color: #B5925C;">2. Deluxe Kamer</h3>
    <p class="text-muted">
        Voor degenen die net dat beetje extra comfort willen, is onze Deluxe Kamer de perfecte keuze.
        Deze kamers zijn ruimer en beschikken over luxere voorzieningen, zoals een zithoek en een Nespresso-apparaat.
        De ideale plek om te ontspannen na een dag vol ontdekkingen in Alkmaar.
    </p>

    <h3 class="mt-4" style="color: #B5925C;">3. Junior Suite</h3>
    <p class="text-muted">
        Onze Junior Suites bieden een ultieme combinatie van ruimte en luxe.
        Met een aparte woonkamer, een ruime badkamer en een balkon met een adembenemend uitzicht,
        is deze kamer perfect voor een romantisch uitje of een speciale gelegenheid.
    </p>

    <h3 class="mt-4" style="color: #B5925C;">4. Familie Suite</h3>
    <p class="text-muted">
        Speciaal ontworpen voor gezinnen, biedt onze Familie Suite voldoende ruimte en comfort voor iedereen.
        Deze suites beschikken over twee aparte slaapkamers, een ruime woonkamer en extra voorzieningen zoals een kitchenette
        en een speelhoek voor de kinderen. De perfecte thuisbasis voor een onvergetelijke familievakantie.
    </p>

    <h3 class="mt-4" style="color: #B5925C;">5. Bruidssuite</h3>
    <p class="text-muted">
        Onze Bruidssuite is de ultieme romantische ontsnapping voor pasgetrouwde stellen.
        Deze luxueuze suite biedt een ruime slaapkamer met een kingsize bed, een stijlvolle woonkamer en een eigen balkon
        met een prachtig uitzicht op Alkmaar. Geniet van extra's zoals een bubbelbad, rozenblaadjes op het bed en een fles
        champagne om uw speciale gelegenheid in stijl te vieren.
    </p>
</div>
HTML)
            ->setIsPublished(true)
            ->setShowInMenu(true)
            ->setPosition(1);

        $manager->persist($kamers);


        /*
        |--------------------------------------------------------------------------
        | 2. RESTAURANT
        |--------------------------------------------------------------------------
        */

        $restaurant = (new Page())
            ->setTitle('Ons Restaurant')
            ->setSlug('restaurant')
            ->setContent(<<<HTML
<h1 class="text-center mb-4" style="color: #B5925C;">Welkom in Ons Restaurant</h1>

<div class="container text-center" style="max-width: 850px;">
    <p class="mt-5 text-muted">
        Bij <strong>Hotel De Zonne Vallei</strong> zijn we trots op ons wereldberoemde restaurant, waar culinaire dromen
        werkelijkheid worden. Onze 2-duimen chef-kok brengt zijn passie voor koken tot leven in elk gerecht.
    </p>

    <h2 class="mt-5" style="color: #B5925C;">Menu</h2>

    <h3 class="mt-4" style="color: #B5925C;">Voorgerechten</h3>
    <p class="text-muted">
        Geroosterde Bietensalade – Met geitenkaas, walnoten en honing-balsamico dressing.<br>
        Carpaccio van Rundvlees – Met truffelmayonaise en Parmezaanse kaas.<br>
        Gerookte Zalm – Met dillecrème en kappertjes.<br>
        Ravioli met Spinazie en Ricotta – In een romige tomatensaus.<br>
        Gegratineerde Champignons – Gevuld met knoflook en kruiden.
    </p>

    <h3 class="mt-4" style="color: #B5925C;">Hoofdgerechten</h3>
    <p class="text-muted">
        Gegrilde Zalmfilet – Met citroen-dillesaus.<br>
        Ribeye Steak – Met pepersaus en frietjes.<br>
        Kipfilet Supreme – Met champignonroomsaus.<br>
        Vegetarische Lasagne – Met ricotta en tomatensaus.<br>
        Gebakken Zeebaars – Met beurre blanc saus.
    </p>

    <h3 class="mt-4" style="color: #B5925C;">Nagerechten</h3>
    <p class="text-muted">
        Tiramisu – Italiaans dessert.<br>
        Crème Brûlée – Vanille custard.<br>
        Chocolade Fondant – Met vloeibare kern.<br>
        Lemon Cheesecake – Met citroen.<br>
        Vers Fruit met Sorbet.
    </p>

    <h3 class="mt-4" style="color: #B5925C;">Kinder Menu's</h3>
    <p class="text-muted">
        Mini Burger – Met frietjes.<br>
        Kipnuggets – Met appelmoes.<br>
        Spaghetti Bolognese.<br>
        Pannenkoeken – Met stroop.<br>
        Fish and Chips – Met ketchup.
    </p>
</div>
HTML)
            ->setIsPublished(true)
            ->setShowInMenu(true)
            ->setPosition(2);

        $manager->persist($restaurant);


        /*
        |--------------------------------------------------------------------------
        | 3. OVER ONS
        |--------------------------------------------------------------------------
        */

        $about = (new Page())
            ->setTitle('Over Ons')
            ->setSlug('over-ons')
            ->setContent(<<<HTML
<h1 class="text-center mb-4" style="color: #B5925C;">Welkom bij Hotel De Zonne Vallei</h1>

<div class="container text-center" style="max-width: 850px;">

    <p class="mt-5 text-muted">
        Bij <strong>Hotel De Zonne Vallei</strong> streven we ernaar om elke gast een onvergetelijke ervaring te bieden,
        doordrenkt met luxe, comfort en uitzonderlijke gastvrijheid.
    </p>

    <h2 class="mt-5" style="color: #B5925C;">Ons Verhaal</h2>
    <p class="text-muted">
        Hotel De Zonne Vallei is opgericht door Bouke van Zon, een visionaire ondernemer met passie voor gastvrijheid.
    </p>

    <h2 class="mt-5" style="color: #B5925C;">Onze Waarden</h2>
    <p class="text-muted">
        Kwaliteit, gastvrijheid en persoonlijke service staan centraal in alles wat wij doen.
    </p>

    <h2 class="mt-5" style="color: #B5925C;">Ons Team</h2>
    <p class="text-muted">
        Ons team van enthousiaste professionals staat klaar om elke gast een warm welkom te bieden.
    </p>
</div>
HTML)
            ->setIsPublished(true)
            ->setShowInMenu(true)
            ->setPosition(3);

        $manager->persist($about);


        // Save all pages
        $manager->flush();
    }
}
