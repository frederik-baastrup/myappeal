<?php
/**
 * Ny guide: bedste-primer. Artikelfoto mangler (Pexels, assets/img/articles/bedste-primer.jpg).
 * Fakta om produkterne kommer kun fra produktdata (feed 24. nov. 2026). Valg bygger kun på produktdata.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-primer',
	'date'     => '2026-11-30 10:10:00',
	'keyword'  => 'primer',
	'title'    => 'Bedste primer: Vores bud på de 5 bedste primere',
	'excerpt'  => 'Vil du have en glattere base og makeup, der holder hele dagen? Her er vores bud på den bedste primer fra de butikker, vi samarbejder med, til både mat, fugtgivende og udglattende look.',
	'more_cat' => '',
	'intro'    => <<<'HTML'
<p>En primer er det lag, der kommer mellem hudpleje og foundation. Den giver makeuppen en jævnere base at sidde på, og den kan gøre huden glattere at se på, mere mat eller mere fugtig, alt efter hvilken type du vælger.</p>
<p>Her er vores bud på den bedste primer fra de butikker, vi samarbejder med. Vi har valgt fem forskellige: en gelbaseret til store porer, en fugtgivende, en mattende til olieret hud, en vegansk alt-i-en og en billig udglattende. Nederst i guiden får du råd om, hvordan du vælger efter din hudtype, og hvordan du lægger den.</p>
<p>Valgene bygger på produktdata fra butikkerne og almindelig makeupviden. Vi har ikke selv brugt produkterne.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '3600531700386',
			'price'   => 79,
			'name'    => 'Maybelline Poreless Jelly Primer 30 ml',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Let og gelbaseret primer, der skaber en jævn base og hjælper med at minimere synlige porer.',
			'why'     => <<<'HTML'
<p>Poreless Jelly Primer fra Maybelline er en let og gelbaseret primer, der skaber en jævn base før din makeup. Den hjælper med at minimere synlige porer og giver huden en glat og mat finish.</p>
<p>Gelen er nem at fordele, og 30 ml rækker i lang tid, fordi du kun skal bruge en lille mængde til hele ansigtet. Det er et godt valg, hvis du leder efter en alsidig primer til en rimelig pris.</p>
HTML,
			'good'    => [ 'Synlige porer', 'Dig, der vil have en mat finish', 'Let formel, der er nem at fordele' ],
			'less'    => [ 'Dig, der leder efter en meget fugtgivende primer' ],
		],
		[
			'ean'     => '5711914049775',
			'price'   => 110,
			'name'    => 'GOSH Copenhagen Primer Plus+ Hydration 30 ml',
			'role'    => 'Fugtgivende base',
			'reviews' => [],
			'verdict' => 'Primer med aktivt plejende formel, der giver en frisk base og efterlader huden frisk og sund at se på.',
			'why'     => <<<'HTML'
<p>Primer Plus+ Hydration fra GOSH Copenhagen er en primer med en aktivt plejende formel. Den er lavet til at efterlade huden frisk og sund at se på, og den er en af flere varianter i GOSH Plus+-serien.</p>
<p>Navnet Hydration viser, at fokus ligger på fugt. Det gør den til et oplagt valg, hvis din hud føles stram og tør under makeuppen, eller hvis du vil have en blødere base, der ikke fremhæver tørre områder.</p>
HTML,
			'good'    => [ 'Tør og stram hud', 'Dig, der vil have en frisk base', 'Pleje og primer i ét produkt' ],
			'less'    => [ 'Dig, der har meget olieret hud og vil have en mat primer' ],
		],
		[
			'ean'     => '0800897005245',
			'price'   => 125,
			'name'    => 'NYX Professional Makeup Shine Killer Primer 20 ml',
			'role'    => 'Til olieret hud',
			'reviews' => [],
			'verdict' => 'Mattende primer, der holder huden mat og fri for shine hele dagen.',
			'why'     => <<<'HTML'
<p>Shine Killer Primer fra NYX Professional Makeup er en primer for dig, der vil holde huden mat. Den er designet til at kontrollere overskydende glans og give en mat base, så foundationen ikke begynder at skinne efter få timer.</p>
<p>Med 20 ml er den en kompakt størrelse. Den er nem at målrette: tag den kun på T-zonen, hvis resten af huden ikke skinner.</p>
HTML,
			'good'    => [ 'Olieret og kombineret hud', 'Dig, der vil have mat finish', 'Lange dage med makeup' ],
			'less'    => [ 'Tør hud, der trænger til fugt' ],
		],
		[
			'ean'     => '0077802119056',
			'price'   => 68,
			'name'    => 'Wet n Wild Prime Focus The Impossible Primer',
			'role'    => 'Vegansk og billig',
			'reviews' => [],
			'verdict' => 'Vegansk alt-i-en primer, der skaber en blød base uden ujævnheder.',
			'why'     => <<<'HTML'
<p>Wet n Wild Prime Focus The Impossible Primer er beskrevet som 100 % vegansk og som en alt-i-en primer, der skaber en blød base for din makeup. Den er lavet til at give en base uden ujævnheder.</p>
<p>Prisen er lav, så den er oplagt, hvis du vil prøve en primer for første gang, eller hvis du vil have en vegansk mulighed uden at bruge mange penge.</p>
HTML,
			'good'    => [ 'Veganske produkter', 'Første primer', 'Lavt budget' ],
			'less'    => [ 'Dig, der vil have en primer med et specifikt formål, fx kun fugt' ],
		],
		[
			'ean'     => '5021769831624',
			'price'   => 49,
			'name'    => 'Technic Smooth & Blur Primer 30 ml',
			'role'    => 'Udglattende og billig',
			'reviews' => [],
			'verdict' => 'Let primer, der lægger sig som et tyndt lag og giver et blødt, sløret udtryk før foundation.',
			'why'     => <<<'HTML'
<p>Technic Smooth & Blur Primer er en let makeupprimer, der lægger sig som et tyndt lag på huden og udjævner overfladen, inden foundation påføres. Den giver et blødt, sløret udtryk.</p>
<p>Det er den billigste primer her, og med 30 ml får du en god mængde. Den passer til dig, der vil have en glattere base uden at skulle bruge en stor del af budgettet.</p>
HTML,
			'good'    => [ 'Billig udglattende base', 'Dig, der vil have et blødt look', 'Hverdagsmakeup' ],
			'less'    => [ 'Dig, der vil have en primer med særlig pleje' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den bedste primer</h2>
<p>Den bedste primer er den, der passer til din hudtype og det, du vil have ud af din makeup. Se flere muligheder i <a href="/makeup/">makeup</a> fra de butikker, vi samarbejder med.</p>
<h3>Hvad gør en primer?</h3>
<p>En primer lægges oven på fugtighedscreme og solcreme og før foundation. Den danner en glat base, så makeuppen ligger jævnere og kan holde længere. Nogle primere fylder små ujævnheder ud, andre mattere huden eller giver fugt og glød.</p>
<h3>Vælg efter hudtype</h3>
<ul>
<li><b>Olieret hud:</b> vælg en mattende primer, som holder glansen nede.</li>
<li><b>Tør hud:</b> vælg en fugtgivende primer, der ikke trækker fugt ud af huden.</li>
<li><b>Normal og kombineret hud:</b> en let, gelbaseret primer er ofte et godt valg.</li>
<li><b>Store porer:</b> vælg en primer, der udglatter og slører overfladen.</li>
</ul>
<h3>Gel, creme eller serum?</h3>
<p>Gelprimere er lette og passer til mange hudtyper. Cremeagtige primere giver mere fugt. Serumprimere føles lette på huden og kan være en god mellemvej. Silikonebaserede primere giver en meget glat overflade, men kan føles lidt tunge, hvis du lægger for meget på.</p>
<h3>Sådan påfører du primer</h3>
<p>Brug en lille ært af produktet, og fordel det med fingrene eller en svamp fra midten af ansigtet og udad. Vent et minut, så primeren sætter sig, før du lægger foundation. Har du kun problemer i T-zonen, kan du nøjes med at bruge primer der.</p>
<h3>Brug det rigtige til foundation</h3>
<p>Vælg primer og foundation med samme base, hvis det er muligt. Vandbaseret foundation fungerer ofte bedst med en vandbaseret primer. Læs mere i vores guide til <a href="/bedste-foundation/">foundation</a>.</p>
<h3>Skal man bruge primer hver dag?</h3>
<p>Det behøver du ikke. Primer er en mulighed, når du gerne vil have makeuppen til at holde ekstra godt, eller når huden kræver lidt hjælp. Til en let hverdagsmakeup kan du springe den over.</p>
HTML,
	'faq'      => [
		[ 'Hvad er en primer?', 'En primer er et produkt, der lægges på huden før foundation for at skabe en glattere base. Den kan hjælpe makeuppen med at sidde jævnt og holde længere.' ],
		[ 'Skal man bruge primer hver dag?', 'Nej, primer er et supplement og ikke et must. Brug den, når du vil have makeuppen til at holde ekstra længe eller have en glattere base.' ],
		[ 'Kommer primer før eller efter fugtighedscreme?', 'Primer lægges efter fugtighedscreme og solcreme og før foundation. Lad cremen trække ind, før du lægger primer.' ],
		[ 'Hvilken primer er bedst til olieret hud?', 'En mattende primer er som regel bedst til olieret hud, fordi den holder glansen nede. Læg den især på T-zonen.' ],
		[ 'Hvilken primer er bedst til tør hud?', 'Vælg en fugtgivende primer uden mat finish til tør hud. Den giver en blødere base og fremhæver ikke tørre områder.' ],
		[ 'Hvor meget primer skal jeg bruge?', 'En ært til hele ansigtet er normalt nok. Brug mindre, hvis den føles tung, og fordel den tyndt med fingrene eller en svamp.' ],
		[ 'Kan jeg bruge primer uden foundation?', 'Ja, mange bruger primer alene til at give huden en glattere og mere mat overflade. Det kan være en let mulighed til hverdag.' ],
		[ 'Kan primer minimere porer?', 'Nogle primere er lavet til at udglatte og sløre synlige porer, men de fjerner dem ikke. Effekten er optisk og varer, så længe primeren sidder på huden.' ],
		[ 'Skal primer og foundation være fra samme mærke?', 'Det er ikke et krav, men de skal passe sammen i formel. Vandbaseret foundation fungerer ofte bedst med vandbaseret primer.' ],
		[ 'Hvor lang tid skal jeg vente efter primer?', 'Vent cirka et minut, så primeren sætter sig, inden du lægger foundation. Så undgår du, at makeuppen glider eller bliver plettet.' ],
	],
];
