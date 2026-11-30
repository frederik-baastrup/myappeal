<?php
/**
 * Ny guide: bedste after sun. Artikelfoto mangler (Pexels, assets/img/articles/bedste-after-sun.jpg).
 * Fakta om produkterne kommer kun fra produktdata (feed 30. nov. 2026). Ingen egen produktomtale.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-after-sun',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'after sun',
	'title'    => 'Bedste after sun: Vores bud på de 5 bedste after sun lotions og geler',
	'excerpt'  => 'After sun skal føles køligt og fugte huden efter en dag i solen. Her er vores bud på den bedste after sun fra de butikker, vi samarbejder med.',
	'more_cat' => 'after-sun',
	'intro'    => <<<'HTML'
<p>Efter en lang dag på stranden er huden varm, tør og lidt øm. En god after sun er den rolige afslutning på dagen: den føles kølig, den fugter, og den gør, at du får lyst til at pleje huden i stedet for bare at gå i seng.</p>
<p>Her får du vores bud på den bedste after sun fra de butikker, vi samarbejder med. Der er både en klassisk lotion, en kølende gel og to mere hudplejeorienterede produkter til dig, der vil forkæle huden. Nederst forklarer vi, hvordan du bruger after sun, og hvad du skal være opmærksom på.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '4005900193803',
			'price'   => 75,
			'name'    => 'Nivea Sun After Sun Moisturizing Lotion – 200 ml',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'En fugtgivende after sun lotion i 200 ml, som er let at have med på rejsen.',
			'why'     => <<<'HTML'
<p>Nivea After Sun Moisturizing Lotion er en klassisk lotion, der giver huden fugt efter en dag i solen. Den passer til hele kroppen, og du kan smøre den på, ligesom du ville gøre med en almindelig bodylotion.</p>
<p>Flasken er på 200 ml, og prisen er lav. Det gør den til et nemt valg, hvis du skal bruge after sun hver aften på ferien, eller hvis hele familien skal dele en flaske.</p>
HTML,
			'good'    => [ 'Hele kroppen', 'Ferie og strand', 'Familie' ],
			'less'    => [ 'Dig, der vil have en gel med kølende effekt' ],
		],
		[
			'ean'     => '5099821002213',
			'price'   => 69,
			'name'    => 'Hawaiian Tropic Soothing After Sun Gel – 200 ml',
			'role'    => 'Kølende gel',
			'reviews' => [],
			'verdict' => 'En aloegel i 200 ml, der føles let og kølig på varm hud.',
			'why'     => <<<'HTML'
<p>Hawaiian Tropic After Sun er en aloegel, og geler er ofte det, folk vælger, når huden føles varm. Teksturen er let og trækker hurtigt ind, så du undgår den tunge fornemmelse, som en tyk creme kan give i varmen.</p>
<p>Flasken er på 200 ml, og prisen er den laveste blandt de fem. Opbevar den evt. i køleskabet, så er den ekstra rar at smøre på efter en varm dag.</p>
HTML,
			'good'    => [ 'Varme dage', 'Dem, der kan lide gel', 'Lavt budget' ],
			'less'    => [ 'Dig, der vil have en rigere creme' ],
		],
		[
			'ean'     => '3600542624718',
			'price'   => 71,
			'name'    => 'Garnier Ambre Solaire After Sun 24h Hydrating Face & Body Lotion – 175 ml',
			'role'    => 'Til både ansigt og krop',
			'reviews' => [],
			'verdict' => 'Fugtgivende lotion til både ansigt og krop, beriget med aloe vera.',
			'why'     => <<<'HTML'
<p>Garnier Ambre Solaire After Sun er en fugtgivende lotion til både ansigt og krop. Den er beriget med aloe vera og er lavet til at berolige huden efter en dag i solen. Det er smart, hvis du gerne vil have ét produkt i tasken i stedet for to.</p>
<p>Flasken er på 175 ml, og prisen er lav. Hold dig til tynde lag på ansigtet, og undgå øjenområdet.</p>
HTML,
			'good'    => [ 'Ansigt og krop i ét', 'Dem, der rejser let', 'Aloe vera' ],
			'less'    => [ 'Dig, der vil have en separat ansigtspleje' ],
		],
		[
			'ean'     => '4005800283079',
			'price'   => 119,
			'name'    => 'Eucerin Sun After Sun Sensitive Relief Gel-Cream – 200 ml',
			'role'    => 'Til sensitiv hud',
			'reviews' => [],
			'verdict' => 'Ultralet gel-creme, der absorberes hurtigt og føles kølende på huden.',
			'why'     => <<<'HTML'
<p>Eucerin After Sun Sensitive Relief er en ultralet gel-creme, der absorberes hurtigt uden at fedte og føles kølende og beroligende. Den er lavet til sensitiv hud.</p>
<p>Flasken er på 200 ml. Prisen er højere end hos de andre, men teksturen er et sted mellem gel og creme, så den passer både til dig, der kan lide køling, og til dig, der vil have lidt mere pleje.</p>
HTML,
			'good'    => [ 'Sensitiv hud', 'Lette teksturer', 'Dem, der vil have en ultralet tekstur' ],
			'less'    => [ 'Dem, der vil have den billigste løsning' ],
		],
		[
			'ean'     => '3337875886024',
			'price'   => 139,
			'name'    => 'La Roche-Posay Anthelios Post-UV Exposure After Sun Lotion – 200 ml',
			'role'    => 'Premiumvalget',
			'reviews' => [],
			'verdict' => 'Beroligende og fugtgivende after sun til sensitiv, soleksponeret hud.',
			'why'     => <<<'HTML'
<p>La Roche-Posay Anthelios Post-UV After Sun Lotion er beskrevet som beroligende og fugtgivende og er lavet til sensitiv hud, der har været i solen. Lotionen passer godt ind i en rutine, hvor du også bruger solcreme fra samme serie.</p>
<p>Flasken er på 200 ml, og prisen er den højeste her. Du betaler for mærket, men får til gengæld en lotion, der er lavet til netop efter solen.</p>
HTML,
			'good'    => [ 'Sensitiv hud', 'Dem, der vil have et hudplejemærke', 'Kombination med LRP-solcreme' ],
			'less'    => [ 'Dig, der vil spare' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den bedste after sun</h2>
<p>After sun er hudpleje, du bruger efter solen. Vælg efter tekstur, hudtype og hvad du vil bruge den til. Se flere muligheder under <a href="/solcreme/">solcreme og solpleje</a> hos de butikker, vi samarbejder med.</p>
<h3>Lotion, gel eller creme</h3>
<ul>
<li><b>Gel:</b> let og kølig, og den trækker hurtigt ind. Rar på varm hud.</li>
<li><b>Lotion:</b> alsidig og nem at fordele over hele kroppen.</li>
<li><b>Gel-creme:</b> en mellemting, som både køler og plejer.</li>
<li><b>Spray:</b> hurtig at påføre, men fordel den med hånden.</li>
</ul>
<h3>Hvad skal after sun indeholde?</h3>
<p>Mange after sun-produkter indeholder aloe vera, som er kendt for at give en kølig og fugtgivende fornemmelse. Kig også efter fugtgivende ingredienser som glycerin. Har du sensitiv hud, så vælg en formel, der er lavet til sensitiv hud, og prøv den først på et lille område.</p>
<h3>Sådan bruger du after sun</h3>
<p>Tag et køligt brusebad, og dup huden tør. Smør derefter et tyndt lag på hele kroppen, især på de steder, der har fået mest sol. Gentag gerne flere gange i løbet af aftenen og dagen efter. Opbevar flasken i køleskabet for en ekstra kølig fornemmelse.</p>
<h3>After sun er ikke solbeskyttelse</h3>
<p>After sun plejer huden bagefter, men beskytter ikke mod solen. Brug solcreme med høj faktor, smør igen jævnligt, og søg skygge i de varmeste timer. Er huden meget rød, hævet, har blærer, eller du har feber, så kontakt læge eller apotek.</p>
<h3>Kan du bruge after sun i ansigtet?</h3>
<p>Nogle produkter er lavet til både ansigt og krop, andre kun til kroppen. Tjek flasken, før du bruger den i ansigtet, og undgå øjenområdet.</p>
HTML,
	'faq'      => [
		[ 'Hvad er after sun?', 'After sun er en lotion, gel eller creme, du smører på huden efter en dag i solen. Den fugter huden og giver en kølig fornemmelse.' ],
		[ 'Hvornår skal jeg bruge after sun?', 'Brug den efter et brusebad, når du er kommet ind fra solen. Du kan også smøre den på igen næste morgen, hvis huden føles tør.' ],
		[ 'Hvad er bedst: gel eller lotion?', 'Gel er let og kølig og passer til varm hud, mens lotion fugter mere og er nem at fordele på hele kroppen. Vælg efter, hvad du kan lide.' ],
		[ 'Kan jeg bruge almindelig bodylotion i stedet for after sun?', 'Ja, en fugtgivende bodylotion kan også bruges efter solen. After sun er ofte lettere og mere kølende, og mange indeholder aloe vera.' ],
		[ 'Kan jeg bruge after sun i ansigtet?', 'Det afhænger af produktet. Nogle er lavet til både ansigt og krop, andre kun til kroppen. Tjek flasken, og undgå øjenområdet.' ],
		[ 'Beskytter after sun mod solen?', 'Nej, after sun beskytter ikke mod solen. Den plejer huden bagefter, så du skal stadig bruge solcreme, mens du er ude.' ],
		[ 'Kan jeg opbevare after sun i køleskabet?', 'Ja, det kan du gøre, hvis du kan lide en ekstra kølig fornemmelse. Tjek, at produktet tåler kulde, ved at læse flasken.' ],
		[ 'Hvad indeholder en god after sun?', 'Mange indeholder aloe vera og fugtgivende ingredienser. Har du sensitiv hud, så kig efter en formel, der er lavet til netop det.' ],
		[ 'Hvornår skal jeg kontakte lægen efter for meget sol?', 'Er huden meget rød, hævet eller har blærer, eller har du feber, så kontakt læge eller apotek. After sun er pleje og ikke behandling.' ],
	],
];
