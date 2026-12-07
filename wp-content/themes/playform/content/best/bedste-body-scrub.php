<?php
/**
 * Ny købsguide til Myappeal: body scrub. Produktfakta kommer kun fra produktdata (feed 30. nov. 2026).
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-body-scrub',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'body scrub',
	'title'    => 'Bedste body scrub: Vores bud på de 5 bedste body scrubs',
	'excerpt'  => 'Blød og glat hud fra top til tå. Her er vores bud på de 5 bedste body scrubs fra de butikker, vi samarbejder med: fra billig kokosscrub til duftende luksus.',
	'more_cat' => '',
	'intro'    => <<<'HTML'
<p>En god body scrub er en lille wellness-stund i badet. Du masserer den ind i fugtig hud, skyller af, og bagefter føles huden blødere og mere glat, så bodylotion og kropsolie lettere kan trække ind. Mange bruger den også før selvbruner, så farven lægger sig jævnt.</p>
<p>Her er vores bud på den bedste body scrub fra de butikker, vi samarbejder med: en billig og vegansk kokosscrub, en cremet scrub med fruktsyrer, en bæredygtig kaffescrub, en duftende luksusscrub og en scrub med abrikos. Nederst finder du råd til at vælge den rigtige og bruge den, uden at du gnubber huden for hårdt.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5060486266265',
			'price'   => 71,
			'name'    => 'Q+A AHA Exfoliator Body Scrub 250 ml',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Cremet, vegansk bodyscrub med AHA-syrer og naturlige korn, der kombinerer to former for eksfoliering i én tube.',
			'why'     => <<<'HTML'
<p>Q+A AHA Exfoliator Body Scrub er en scrub, der arbejder på to måder. Den indeholder mælkesyre og glykolsyre sammen med naturlige eksfolierende korn, så du får både en blid kemisk og en mekanisk eksfoliering i samme produkt. Konsistensen er cremet, og duften går i retning af vanilje og kokos.</p>
<p>Du får 250 ml til en pris, der ligger i den lave ende af feltet, og den er beskrevet som vegansk. Det gør den til et nemt førstevalg, hvis du vil have en scrub, der gør lidt mere end en klassisk sukkerscrub, uden at du skal bruge mange penge.</p>
HTML,
			'good'    => [ 'Dig, der vil have både korn og fruktsyrer', 'Veganske valg', 'God størrelse til prisen' ],
			'less'    => [ 'Dig, der helst undgår duftende produkter' ],
		],
		[
			'ean'     => '4743318140872',
			'price'   => 40,
			'name'    => 'Organic Shop Hydrating Body Scrub Coconut 250 ml',
			'role'    => 'Billigst',
			'reviews' => [],
			'verdict' => 'Naturlig og vegansk kokos-bodyscrub i 250 ml til en meget lav pris.',
			'why'     => <<<'HTML'
<p>Organic Shop Hydrating Body Scrub Coconut er den oplagte scrub, hvis du gerne vil prøve en body scrub uden at bruge mange penge. Den er beskrevet som naturlig og vegansk og har duft af kokos.</p>
<p>Tuben på 250 ml er stor, så den rækker til mange bade. Mærket har flere dufte i samme serie, så du kan vælge efter, om du foretrækker kokos, mango eller noget helt tredje. Den er også en fin gaveidé til veninden, der elsker spa-stemning derhjemme.</p>
HTML,
			'good'    => [ 'Dig, der vil prøve en scrub billigt', 'Veganske valg', 'Kokosduft' ],
			'less'    => [ 'Dig, der leder efter en formel med fruktsyrer' ],
		],
		[
			'ean'     => '5060571720139',
			'price'   => 135,
			'name'    => 'UpCircle Coffee Body Scrub Lemongrass 220 ml',
			'role'    => 'Bæredygtigt valg',
			'reviews' => [],
			'verdict' => 'Mild, økologisk og vegansk kaffescrub med genbrugt arabicakaffegrums og duft af citrongræs, lime og kokosnød.',
			'why'     => <<<'HTML'
<p>UpCircle laver sin scrub af genbrugt arabicakaffegrums fra udvalgte kaffebarer i London, og netop den idé gør den til et populært valg for dig, der kigger efter bæredygtige produkter. Scrubben er beskrevet som mild, økologisk og vegansk.</p>
<p>Duften er frisk og eksotisk med citrongræs, lime og kokosnød. Kaffegrumsen fungerer som de eksfolierende korn. Pakken er på 220 ml.</p>
HTML,
			'good'    => [ 'Dig, der går op i bæredygtighed', 'Dem, der kan lide frisk, eksotisk duft', 'Kaffegrums som korn' ],
			'less'    => [ 'Dig, der foretrækker parfumefri pleje' ],
		],
		[
			'ean'     => '3264680047459',
			'price'   => 188,
			'name'    => 'Nuxe Rêve de Miel Body Scrub 200 ml',
			'role'    => 'Luksusvalget',
			'reviews' => [],
			'verdict' => 'Kropsskrub med honning, rispulver og solsikkeolie, der fjerner døde hudceller og giver en blødere og mere glat hud.',
			'why'     => <<<'HTML'
<p>Nuxe Rêve de Miel Body Scrub er til dig, der vil forkæle dig selv. Scrubben fjerner døde hudceller med fine partikler af rispulver, og formlen indeholder honning, glycerin og solsikkeolie, så huden bliver blødere og mere glat.</p>
<p>Fordi partiklerne er fine, er den et godt bud, hvis du foretrækker en mere blid scrub end de grove sukker- og saltscrubs. Det er også en scrub, der gør sig godt i en gaveæske sammen med en kropsolie eller en bodylotion fra samme serie.</p>
HTML,
			'good'    => [ 'Gaveidé', 'Dig, der vil have fine partikler', 'Dem, der vil forkæle sig selv' ],
			'less'    => [ 'Dig, der leder efter den billigste løsning' ],
		],
		[
			'ean'     => '5707644913851',
			'price'   => 140,
			'name'    => 'Meraki Apricot Bodyscrub 200 ml',
			'role'    => 'Til spa derhjemme',
			'reviews' => [],
			'verdict' => 'Bodyscrub med naturlige korn og duft af modne abrikoser, der efterlader huden silkeblød.',
			'why'     => <<<'HTML'
<p>Meraki Apricot Bodyscrub eksfolierer med naturlige korn og efterlader huden silkeblød. Den søde, frugtige duft af modne abrikoser giver en forfriskende spa-oplevelse i dit eget badeværelse.</p>
<p>Pakken indeholder 200 ml. Er du til søde, frugtige dufte, er det en scrub, der fungerer lige så godt som gave som til eget brug.</p>
HTML,
			'good'    => [ 'Dig, der elsker frugtige dufte', 'Spa-aftener derhjemme', 'Gaveidé' ],
			'less'    => [ 'Dig, der leder efter parfumefri pleje' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den bedste body scrub</h2>
<p>Den bedste body scrub er den, der passer til din hud og din rutine. Se også vores udvalg af <a href="/kropspleje/kropsscrub/">bodyscrubs</a> og al anden <a href="/kropspleje/">kropspleje</a> fra de butikker, vi samarbejder med.</p>
<h3>Hvad gør en body scrub?</h3>
<p>En body scrub fjerner døde hudceller fra overfladen, så huden føles glattere og tager bedre imod fugtighedscreme og olie. Det kaldes også eksfoliering. Du kan bruge den på ben, arme, mave, ryg og fødder, men ikke i ansigtet, hvor huden er tyndere.</p>
<h3>Korn eller syrer?</h3>
<ul>
<li><b>Korn:</b> sukker, salt, kaffegrums eller rispulver fjerner hudceller mekanisk, når du masserer scrubben ind. Fine korn er mildest.</li>
<li><b>Fruktsyrer (AHA):</b> opløser bindingen mellem hudcellerne kemisk, så du kan komme ud med en mere blid effekt uden grov gnidning.</li>
<li><b>Kombination:</b> nogle scrubs blander begge dele, hvis du vil have en grundig følelse.</li>
</ul>
<h3>Duft, bæredygtighed og ingredienser</h3>
<p>Duft er en stor del af oplevelsen. Frugtige og søde dufte giver spa-følelse, mens kaffe og citrus er friske og vækkende. Har du sart hud, kan du kigge efter parfumefri formler. Går du op i bæredygtighed, findes der scrubs med genbrugte råvarer og økologiske ingredienser.</p>
<h3>Sådan bruger du en body scrub</h3>
<p>Skyl huden i varmt vand, tag en lille håndfuld, og massér den ind med bløde, cirkulære bevægelser. Skyl godt af, dup huden tør, og smør dig med bodylotion eller <a href="/bedste-bodylotion/">en god bodylotion</a>, mens huden stadig er lidt fugtig. De fleste bruger en scrub en til to gange om ugen. Gnub ikke hårdt, og undgå irriteret eller skadet hud. Følg altid anvisningen på pakken.</p>
HTML,
	'faq'      => [
		[ 'Hvor ofte skal man bruge body scrub?', 'De fleste bruger en body scrub en til to gange om ugen. Har du sensitiv hud, kan det være nok med en gang hver anden uge. Følg altid anvisningen på pakken.' ],
		[ 'Hvad er forskellen på body scrub og peeling?', 'I praksis er der ikke stor forskel. Scrub bruges mest om produkter med korn, mens peeling også dækker produkter med syrer, men begge har til formål at fjerne døde hudceller.' ],
		[ 'Kan jeg bruge body scrub i ansigtet?', 'Nej, brug ikke en body scrub i ansigtet. Huden i ansigtet er tyndere og mere sart, så vælg et produkt, der er lavet til ansigt.' ],
		[ 'Skal jeg smøre mig ind efter en body scrub?', 'Ja, det er en god idé. Når døde hudceller er fjernet, tager huden bedre imod bodylotion eller kropsolie, så smør dig lige efter badet, mens huden stadig er let fugtig.' ],
		[ 'Hvornår på dagen er det bedst at bruge body scrub?', 'Du kan bruge den, når det passer dig, men mange gør det i aftenbadet. Så er der tid til at smøre sig ind bagefter, og huden er blød til næste morgen.' ],
		[ 'Hvilken body scrub er bedst til sensitiv hud?', 'Vælg en scrub med fine korn eller milde fruktsyrer, og gerne uden parfume. Start med en lille mængde, og stop, hvis huden bliver irriteret.' ],
		[ 'Kan man bruge body scrub før selvbruner?', 'Ja, mange scrubber huden dagen før selvbruner, så farven lægger sig jævnt. Smør dig ind i en fugtgivende creme dagen efter, og følg anvisningen på selvbrunerens pakke.' ],
		[ 'Hvordan opbevarer jeg en body scrub i badet?', 'Luk låget godt, og brug en ren, tør ske eller hånd, så der ikke kommer vand i pakken. Så holder scrubben sig bedst.' ],
		[ 'Kan jeg lave min egen body scrub?', 'Ja, mange blander sukker eller kaffegrums med olie derhjemme. Færdige scrubs er dog lavet til at holde sig, og de er nemme at have ved hånden i badet.' ],
	],
];
