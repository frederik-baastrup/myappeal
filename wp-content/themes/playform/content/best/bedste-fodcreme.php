<?php
/**
 * Ny købsguide til Myappeal: fodcreme. Produktfakta kommer kun fra produktdata (feed 30. nov. 2026).
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-fodcreme',
	'date'     => '2026-11-30 10:15:00',
	'keyword'  => 'fodcreme',
	'title'    => 'Bedste fodcreme: Vores bud på de 5 bedste fodcremer',
	'excerpt'  => 'Bløde fødder hele året, også i sokker og støvler. Her er vores bud på de 5 bedste fodcremer fra de butikker, vi samarbejder med: fra billig fodcreme-smør til intensiv urea-creme.',
	'more_cat' => '',
	'intro'    => <<<'HTML'
<p>Fødderne bærer os rundt hele dagen, men vi glemmer dem hurtigt, når vi smører ind efter badet. Alligevel bliver huden på hæle og fodsåler tør og ru, især når sokker, støvler og tør indeluft kommer i spil. En god fodcreme gør en mærkbar forskel.</p>
<p>Her er vores bud på den bedste fodcreme fra de butikker, vi samarbejder med: en billig fodcreme-smør, en stor tube til hverdagen, en rig creme med sheasmør, en intensiv creme med 10 % urea og en luksuriøs version med vitamin B12. Nederst finder du råd til at vælge og bruge fodcreme, så du får bløde fødder til sandalsæsonen.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5701092114563',
			'price'   => 64,
			'name'    => 'Dr. Scholl\'s Intense Nourish Foot Cream 150 ml',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Blødgørende fodcreme i stor tube på 150 ml til meget tør og ru hud på fødderne.',
			'why'     => <<<'HTML'
<p>Dr. Scholl's Intense Nourish Foot Cream er en blødgørende fodcreme, der øger fugtniveauet i meget tør og ru hud. Du får hele 150 ml, og det er den største tube i vores udvalg, så den holder længe, også hvis du smører både morgen og aften.</p>
<p>Prisen er mellemlav, og Dr. Scholl's er et mærke, de fleste kender fra fodpleje. Det gør den til et nemt valg, hvis du ikke vil bruge lang tid på at sammenligne og bare vil have en solid fodcreme, der gør jobbet i hverdagen.</p>
HTML,
			'good'    => [ 'Meget tør og ru hud', 'Stor tube til prisen', 'Kendt mærke' ],
			'less'    => [ 'Dig, der leder efter en økologisk formel' ],
		],
		[
			'ean'     => '4744183012370',
			'price'   => 20,
			'name'    => 'Organic Shop Nourishing Foot Cream-Butter Tea Tree & Patchouli 75 ml',
			'role'    => 'Billigst',
			'reviews' => [],
			'verdict' => 'Rig, vegansk fodcreme-smør med økologisk tea tree-olie, patchouliolie og sandeltræsekstrakt.',
			'why'     => <<<'HTML'
<p>Organic Shop Nourishing Foot Cream-Butter er den billigste i vores udvalg og alligevel en rig, vegansk fodcreme-smør. Den indeholder økologisk tea tree-olie, patchouliolie og sandeltræsekstrakt og er lavet til at nære og blødgøre huden i dybden.</p>
<p>Tørre fødder skal ende med at føles bløde, friske og velplejede i hverdagen. Tuben på 75 ml er lille nok til tasken eller gymtasken, og den lave pris gør, at du kan have en både ved sengen og på badeværelset.</p>
HTML,
			'good'    => [ 'Billig pleje', 'Veganske produkter', 'Duft af tea tree og patchouli' ],
			'less'    => [ 'Dig, der foretrækker en duftfri creme' ],
		],
		[
			'ean'     => '4533213040571',
			'price'   => 62,
			'name'    => 'Baby Foot Fodcreme Moisture Extra Rich 80 g',
			'role'    => 'Rig med sheasmør',
			'reviews' => [],
			'verdict' => 'Plejende fodcreme med sheasmør og intens fugt, særligt velegnet til tørre fødder.',
			'why'     => <<<'HTML'
<p>Baby Foot Foot Cream Extra Rich er en nærende fodcreme med sheasmør, intens fugt og blødgørende effekt. Den hjælper med at bevare hudens fugt og elasticitet og er særligt velegnet til tørre fødder.</p>
<p>Du får 80 g, og prisen er mellemlav. Den er et godt bud, hvis du vil have en rigere tekstur, end du får fra en let lotion.</p>
HTML,
			'good'    => [ 'Tørre fødder', 'Sheasmør', 'Kendt mærke inden for fodpleje' ],
			'less'    => [ 'Dig, der leder efter en meget let creme' ],
		],
		[
			'ean'     => '4005800036101',
			'price'   => 99,
			'name'    => 'Eucerin UreaRepair Plus 10 % Urea Foot Cream 100 ml',
			'role'    => 'Intensiv pleje',
			'reviews' => [],
			'verdict' => 'Fodcreme med 10 % urea til meget tørre og ru fødder med intensiv fugt og pleje.',
			'why'     => <<<'HTML'
<p>Eucerin UreaRepair Plus 10 % Urea Fodcreme er udviklet til at give intensiv fugt og pleje til meget tørre og ru fødder. Urea er en fugtbinder, der ofte går igen i cremer til tør hud, og her er koncentrationen 10 %.</p>
<p>Tuben på 100 ml er nem at have ved sengen. Prisen er højere end de enkle cremer, men til gengæld er det en mere målrettet formel, hvis dine fødder har brug for ekstra fugt, især om vinteren eller efter en sommer i sandaler.</p>
HTML,
			'good'    => [ 'Meget tørre og ru fødder', 'Dig, der vil have en målrettet formel', 'Vinter og efter sandalsæsonen' ],
			'less'    => [ 'Dig, der bare vil have en billig hverdagscreme' ],
		],
		[
			'ean'     => '5709455020162',
			'price'   => 172,
			'name'    => 'Australian Bodycare B12 Foot Cream 100 ml',
			'role'    => 'Luksusvalget',
			'reviews' => [],
			'verdict' => 'Nærende fodcreme med 10 % urea og vitamin B12, der fugter tørre, ru fødder.',
			'why'     => <<<'HTML'
<p>Australian Bodycare B12 Foot Cream fugter og plejer tørre, ru fødder med 10 % urea og vitamin B12. Formlen er nærende og giver intensiv fugt til fødderne.</p>
<p>Tuben på 100 ml er den dyreste i guiden. Den passer til dig, der vil forkæle fødderne med noget ekstra, og som en gave sammen med et par bløde sokker.</p>
HTML,
			'good'    => [ 'Forkælelse af fødderne', 'Gaveidé', 'Tørre og ru fødder' ],
			'less'    => [ 'Dig, der vil spare penge' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den bedste fodcreme</h2>
<p>Den bedste fodcreme er en, der passer til tilstanden af dine fødder, og som du gider smøre på hver dag. Se også vores udvalg af <a href="/kropspleje/fodpleje/">fodpleje</a> og anden <a href="/kropspleje/">kropspleje</a> fra de butikker, vi samarbejder med.</p>
<h3>Hvad skal en fodcreme kunne?</h3>
<p>Huden på fødderne er tykkere og har færre talgkirtler end huden andre steder på kroppen, så den bliver let tør. En fodcreme er derfor ofte rigere end en almindelig bodylotion og indeholder fugtbindere, smør eller urea.</p>
<h3>Hvilken type fodcreme passer til dig?</h3>
<ul>
<li><b>Daglig fodcreme:</b> let til middel rig creme, du kan smøre på hver dag efter badet.</li>
<li><b>Rig fodcreme med smør:</b> til tørre fødder og vintersæsonen. Mange bruger den om aftenen.</li>
<li><b>Urea-creme:</b> en målrettet formel til meget tørre og ru fødder. Følg altid anvisningen på pakken.</li>
</ul>
<h3>Duft, størrelse og pris</h3>
<p>Mange fodcremer har en frisk duft af mynte eller tea tree. Har du sart hud, kan du vælge en uden parfume. En stor tube er økonomisk, hvis du smører hver dag. En lille passer til tasken og rejsen.</p>
<h3>Sådan bruger du fodcreme</h3>
<p>Smør fodcreme på rene, tørre fødder efter bad, og massér den ind med fokus på hæle og fodsåler. Undgå mellem tæerne. For en intensiv aftenrutine kan du tage bomuldssokker på over cremen. Vil du fjerne tør hud først, kan du bruge en <a href="/bedste-body-scrub/">body scrub</a> eller en fodfil. Har du en hudlidelse eller diabetes, så tal med din læge eller en fodterapeut.</p>
HTML,
	'faq'      => [
		[ 'Hvor ofte skal jeg smøre fodcreme?', 'Smør fodcreme en gang om dagen, gerne om aftenen efter badet. Har du meget tørre fødder, kan du også smøre om morgenen.' ],
		[ 'Hvad er den bedste fodcreme til tørre fødder?', 'En rig fodcreme med smør eller en formel med urea er et godt valg til tørre fødder. Brug den regelmæssigt, og smør den ind på rene fødder.' ],
		[ 'Hvad gør urea i en fodcreme?', 'Urea er en fugtbindende ingrediens, der ofte findes i cremer til tør og ru hud. Den hjælper med at holde på fugten og gøre huden blødere.' ],
		[ 'Kan jeg bruge bodylotion på fødderne?', 'Ja, men en bodylotion er ofte for let til tørre hæle. En fodcreme er rigere og lavet til fødder.' ],
		[ 'Hvornår på dagen er det bedst at smøre fodcreme?', 'Aften er ofte bedst, fordi cremen kan trække ind natten over. Tag evt. bomuldssokker på over cremen.' ],
		[ 'Skal jeg scrubbe fødderne, før jeg smører creme?', 'Det kan hjælpe at fjerne tør hud med en blid scrub eller fodfil, så cremen trænger bedre ind. Vær skånsom og gør det ikke hver dag.' ],
		[ 'Kan jeg bruge fodcreme på hænderne?', 'Du kan godt, men en håndcreme er lavet til hænder og trækker typisk hurtigere ind. Brug fodcreme på fødderne, hvor huden er tykkere.' ],
		[ 'Skal fodcreme smøres mellem tæerne?', 'Nej, undgå mellem tæerne. Fugt kan blive hængende der, og tæerne har som regel ikke brug for en rig creme.' ],
		[ 'Er fodcreme en god gave?', 'Ja, fodcreme er en fin gave, især sammen med bløde sokker eller en fodbadssalt. Vælg gerne en frisk duft eller en parfumefri version.' ],
	],
];
