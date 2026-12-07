<?php
/**
 * Ny guide: bedste eltandbørste. Artikelfoto: Pexels 27177598.
 * Fakta om produkterne kommer kun fra produktdata (feed 24. nov. 2026). Vi har ikke selv afprøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-eltandboerste',
	'date'     => '2026-11-24 10:00:00',
	'keyword'  => 'eltandbørste',
	'title'    => 'Bedste eltandbørste: Vores bud på de 5 bedste eltandbørster',
	'excerpt'  => 'Fra Philips Sonicare til Oral-B iO: Her er vores bud på den bedste eltandbørste fra de butikker, vi samarbejder med, uanset om du vil spare eller vil have det nyeste.',
	'more_cat' => '',
	'intro'    => <<<'HTML'
<p>En eltandbørste gør det nemmere at få en ensartet tandbørstning hver morgen og aften. Børsten arbejder for dig, så du kan koncentrere dig om at føre den rundt i munden. Der findes modeller til alle budgetter, og derfor kan det være svært at vælge.</p>
<p>Her er vores bud på den bedste eltandbørste fra de butikker, vi samarbejder med. Du får fem modeller fra Philips og Oral-B i forskellige prisklasser. Nederst forklarer vi forskellen på sonisk og oscillerende, og hvad du skal tænke på med børstehoveder.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '8720689050852',
			'price'   => 247,
			'name'    => 'Philips Sonicare 2100 Elektrisk Tandbørste',
			'role'    => 'Bedst til prisen',
			'reviews' => [],
			'verdict' => 'Genopladelig sonisk eltandbørste fra Philips Sonicare til grundig daglig tandrensning – en enkel og billig vej ind i verden af eltandbørster.',
			'why'     => <<<'HTML'
<p>Philips Sonicare 2100 er en genopladelig eltandbørste, som er lavet til grundig daglig tandrensning. Den tilhører Sonicare 2000-serien, som er en af Philips' mere enkle serier.</p>
<p>Den er et godt valg, hvis du skifter fra manuel børste til el for første gang. Du får et kendt mærke uden mange ekstra funktioner, du ikke skal bruge.</p>
<p>Husk at skifte børstehoved efter producentens anbefaling, så børsten bliver ved med at fungere godt.</p>
HTML,
			'good'    => [ 'Første eltandbørste', 'Dig, der vil have et kendt mærke til en lav pris', 'Hverdag' ],
			'less'    => [ 'Dig, der vil have flere indstillinger og app' ],
		],
		[
			'ean'     => '4210201426967',
			'price'   => 299,
			'name'    => 'Oral-B Vitality Pro Elektrisk Tandbørste Lilac',
			'role'    => 'Kendt mærke, enkel model',
			'reviews' => [],
			'verdict' => 'Elektrisk tandbørste fra Oral-B i en flot lilla farve, designet til at gøre din daglige tandbørstning nemmere.',
			'why'     => <<<'HTML'
<p>Oral-B Vitality Pro er en eltandbørste, der er lavet til at hjælpe dig med en bedre mundhygiejne i hverdagen. Den kommer i farven Lilac Violet, der giver et friskt udtryk på badeværelset.</p>
<p>Oral-B er et af de mest kendte navne inden for eltandbørster, og Vitality er en af mærkets mere enkle serier. Børstehoveder til Oral-B findes bredt, så det er nemt at finde nye.</p>
<p>Prisen er mellem Sonicare 2100 og de dyrere iO-modeller, og den passer til dig, der vil have et ordentligt basisvalg.</p>
HTML,
			'good'    => [ 'Dem, der vil have Oral-B uden iO-prisen', 'Hverdag', 'Dig, der går op i farve og design' ],
			'less'    => [ 'Dig, der vil have trykfølere og flere børsteprogrammer' ],
		],
		[
			'ean'     => '8720689043526',
			'price'   => 328,
			'name'    => 'Philips Sonicare 3100 Elektrisk Tandbørste Hvid',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Genopladelig sonisk tandbørste med tre intensiteter og smart børstetimer – et godt mellemvalg.',
			'why'     => <<<'HTML'
<p>Philips Sonicare 3100 er vores favorit blandt de mellemdyre modeller. Den tilhører 3000-serien og har tre intensiteter, så du kan vælge en blidere eller kraftigere børstning, alt efter hvad du har brug for.</p>
<p>Den har desuden en smart børstetimer, som hjælper dig med at holde tiden, så du børster længe nok i hver omgang.</p>
<p>Modellen er i en klassisk hvid farve, og den findes også i blå og som duo-pakke. Det er et godt valg til dig, der vil have lidt mere end basis, uden at betale for de dyreste modeller.</p>
HTML,
			'good'    => [ 'Dem, der vil have flere intensiteter', 'Hverdag', 'Dem, der skal bruge to børster' ],
			'less'    => [ 'Dem, der vil have den billigste løsning' ],
		],
		[
			'ean'     => '8006540730843',
			'eans'    => [ '8006540730935', '8006540730898' ],
			'price'   => 799,
			'name'    => 'Oral-B iO3S Elektrisk Tandbørste',
			'role'    => 'iO-teknologi',
			'reviews' => [],
			'verdict' => 'Oral-B iO3S er en eltandbørste med iO-teknologi, der er lavet til en professionel børsteoplevelse morgen og aften.',
			'why'     => <<<'HTML'
<p>Oral-B iO3S bygger på mærkets iO-teknologi, som er Oral-Bs nyere generation af eltandbørster. Den er beskrevet som en genial eltandbørste, der giver en professionel børsteoplevelse to gange om dagen.</p>
<p>Udtrykket er stilrent, og børsten er nem at passe ind på et moderne badeværelse. Prisen er højere end de enkle modeller, men du får en nyere serie og et lidt mere avanceret produkt.</p>
<p>Passer til dig, der vil have noget mere moderne end Vitality-serien.</p>
HTML,
			'good'    => [ 'Dem, der vil have iO-serien', 'Stilrent design', 'Dig, der vil have noget mere moderne' ],
			'less'    => [ 'Dem, der vil spare penge' ],
		],
		[
			'ean'     => '4210201427407',
			'price'   => 1499,
			'name'    => 'Oral-B iO6S Elektrisk Tandbørste White',
			'role'    => 'Topmodellen',
			'reviews' => [],
			'verdict' => 'Oral-B iO6S er toppen af mærkets tandpleje-teknologi med iO-teknologi og mikrovibrationer.',
			'why'     => <<<'HTML'
<p>Vil du have den mest avancerede eltandbørste på listen, er Oral-B iO6S svaret. Den er beskrevet som toppen af mærkets tandpleje-teknologi, og den bygger på iO-teknologi og mikrovibrationer.</p>
<p>Børsten er lavet til en nænsom og professionel tandbørsteoplevelse, og den hvide farve er klassisk og ren.</p>
<p>Prisen er høj, så den er til dig, der gerne vil investere i din daglige rutine og få det bedste fra Oral-B.</p>
HTML,
			'good'    => [ 'Dig, der vil have det mest avancerede', 'Premium-oplevelse', 'Gaveidé' ],
			'less'    => [ 'Dem, der kun vil have en enkel, billig børste' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den bedste eltandbørste</h2>
<p>Den bedste eltandbørste er den, du bruger hver dag, og som passer til din økonomi. Se flere modeller under <a href="/tandpleje/">tandpleje</a> hos de butikker, vi samarbejder med.</p>
<h3>Sonisk eller oscillerende</h3>
<p>Sonicare er sonisk: børstehovedet vibrerer hurtigt fra side til side. Oral-B er oscillerende-roterende: børstehovedet roterer og pulserer. Begge typer er udbredte, så vælg den, der føles bedst i munden.</p>
<h3>Funktioner at kigge efter</h3>
<ul>
<li><b>Børstetimer:</b> hjælper dig med at holde tiden.</li>
<li><b>Intensiteter og programmer:</b> gør det nemt at tilpasse børstningen.</li>
<li><b>Batteri:</b> genopladelig model er praktisk, og rejseetui er rart.</li>
<li><b>Børstehoveder:</b> tjek, at nye børstehoveder er nemme at få fat i.</li>
</ul>
<h3>Børstehoveder</h3>
<p>Børstehovedet skal skiftes jævnligt. Følg producentens anbefaling, som typisk er hver tredje måned. Husk at medregne prisen på nye hoveder i dit budget.</p>
<h3>Sensitiv tandkød og tandbehandling</h3>
<p>Har du følsomt tandkød eller er i tandbehandling, så tal med din tandlæge om, hvilken børste og hvilket program der passer til dig. Følg altid producentens anvisning.</p>
<p>Find også tandpasta og andet tilbehør under <a href="/tandpleje/">tandpleje</a>. Kort sagt: den bedste eltandbørste er en, du bruger to gange om dagen.</p>
HTML,
	'faq'      => [
		[ 'Hvor ofte skal jeg skifte børstehoved?', 'Følg producentens anbefaling. Mange anbefaler at skifte omkring hver tredje måned eller før, hvis hårene er slidte.' ],
		[ 'Er en dyr eltandbørste bedre end en billig?', 'Dyre modeller har typisk flere programmer, trykføler og app-funktioner. Mange er godt tilfredse med en enkel model til hverdagsbrug.' ],
		[ 'Hvor længe skal jeg børste tænder?', 'Mange anbefaler to minutter to gange om dagen. En børstetimer kan hjælpe dig med at holde tiden.' ],
		[ 'Kan børn bruge en eltandbørste?', 'Der findes eltandbørster til børn. Vælg en model lavet til børn og følg anvisningen.' ],
	],
];
