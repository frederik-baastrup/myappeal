<?php
/**
 * Ny købsguide til Myappeal: håndcreme. Produktfakta kommer kun fra produktdata (feed 30. nov. 2026).
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-haandcreme',
	'date'     => '2026-11-30 10:10:00',
	'keyword'  => 'håndcreme',
	'title'    => 'Bedste håndcreme: Vores bud på de 5 bedste håndcremer',
	'excerpt'  => 'Bløde hænder i frostvejr og efter en vask for meget. Her er vores bud på de 5 bedste håndcremer fra de butikker, vi samarbejder med: fra billig tube til gaveset.',
	'more_cat' => '',
	'intro'    => <<<'HTML'
<p>Vi vasker hænder mange gange om dagen, og om vinteren kommer kulde og tør indeluft oveni. Resultatet er hænder, der føles stramme og rå. En god håndcreme i tasken, ved vasken og på natbordet er den nemmeste måde at holde dem bløde på.</p>
<p>Her er vores bud på den bedste håndcreme fra de butikker, vi samarbejder med: en billig klassiker, en norsk formel til meget tørre hænder, en reparerende creme med hyaluronsyre og ceramider, en havtorncreme og et gaveset med håndcreme og natlig fodcreme. Nederst finder du råd til at vælge og bruge den.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '3337875597319',
			'price'   => 46,
			'name'    => 'CeraVe Reparative Hand Cream 50 ml',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Hurtigtabsorberende, ikke-fedtende håndcreme med hyaluronsyre og tre essentielle ceramider til tørre hænder.',
			'why'     => <<<'HTML'
<p>CeraVe Reparative Hand Cream er lavet til tørre hænder og indeholder hyaluronsyre og tre essentielle ceramider. Den er beskrevet som hurtigtabsorberende og ikke-fedtende, så du kan bruge den midt på dagen og stadig tage fat på tastaturet eller mobilen med det samme.</p>
<p>Tuben på 50 ml er lige til tasken. Prisen er lav til en formel med ceramider, og netop kombinationen af fugt og let tekstur gør den til et godt allround-valg til hverdagen.</p>
HTML,
			'good'    => [ 'Dig, der bruger håndcreme mange gange om dagen', 'Ikke-fedtende finish', 'Tasken og kontoret' ],
			'less'    => [ 'Dig, der vil have en duftende luksuscreme' ],
		],
		[
			'ean'     => '8710847963469',
			'price'   => 20,
			'name'    => 'Dove Essential Hand Cream 75 ml',
			'role'    => 'Billigst',
			'reviews' => [],
			'verdict' => 'Klassisk håndcreme fra Dove i 75 ml til en meget lav pris.',
			'why'     => <<<'HTML'
<p>Dove Essential Hand Cream er den billigste i vores udvalg og et nemt valg, hvis du vil have en håndcreme i hver jakkelomme, ved vasken og i bilen. Dove er et kendt mærke, og tuben på 75 ml er stor nok til at holde i et godt stykke tid.</p>
<p>Det er en klassisk, enkel håndcreme uden hverken luksuspriser eller store løfter. Den passer til dig, der bare vil have noget i tuben til de dage, hvor hænderne trænger.</p>
HTML,
			'good'    => [ 'Flere tuber rundt omkring', 'Dem, der vil have en billig hverdagscreme', 'Kendt mærke' ],
			'less'    => [ 'Dig, der leder efter en specialformel til meget tørre hænder' ],
		],
		[
			'ean'     => '3574660600094',
			'price'   => 42,
			'name'    => 'Neutrogena Norwegian Formula Hand Cream 50 ml',
			'role'    => 'Til meget tørre hænder',
			'reviews' => [],
			'verdict' => 'Håndcreme med glycerin, der blødgør hænderne og er lavet til meget tørre hænder.',
			'why'     => <<<'HTML'
<p>Neutrogena Norwegian Formula Hand Cream indeholder glycerin, som blødgør hænderne, og du skal kun bruge en lille mængde. Hænderne føles hurtigt mere smidige efter påføring, og cremen er lavet til meget tørre hænder.</p>
<p>Tuben på 50 ml fylder ikke meget i tasken. Prisen er lav, så du kan have både en derhjemme og en på arbejdet.</p>
HTML,
			'good'    => [ 'Meget tørre hænder', 'Vinterkulde', 'Klassisk formel' ],
			'less'    => [ 'Dig, der leder efter en let, duftende creme' ],
		],
		[
			'ean'     => '3596200097492',
			'price'   => 63,
			'name'    => 'Weleda Sea Buckthorn Hand Cream 50 ml',
			'role'    => 'Naturlig pleje',
			'reviews' => [],
			'verdict' => 'Håndcreme med havtorn og sesamolie, der giver fugt og beskytter huden.',
			'why'     => <<<'HTML'
<p>Weleda Sea Buckthorn Hand Cream indeholder havtorn og sesamolie og er lavet til tørre hænder. Cremen beskytter huden og giver den fugt, og Weleda er et mærke, mange vælger, når de vil have naturlig hudpleje.</p>
<p>Tuben på 50 ml er nem at have med, og prisen ligger i midten af feltet. Den passer til dig, der kan lide naturlige og lidt mere nærende produkter.</p>
HTML,
			'good'    => [ 'Dig, der foretrækker naturlig hudpleje', 'Tørre hænder', 'Mellemklasse i pris' ],
			'less'    => [ 'Dig, der vil have en helt neutral duft' ],
		],
		[
			'ean'     => '5712350506761',
			'price'   => 215,
			'name'    => 'Ecooking Soft Hands & Feet Hydrating Hand & Foot Cream Set',
			'role'    => 'Gavesættet',
			'reviews' => [],
			'verdict' => 'Plejesæt med håndcreme og natlig fodcreme med 15 % carbamid (urea) og mælkesyre.',
			'why'     => <<<'HTML'
<p>Ecooking Soft Hands & Feet er et plejesæt til dig, der vil forkæle både hænder og fødder. Sættet indeholder en håndcreme og en natlig fodcreme, hvor fodcremen arbejder natten over med 15 % carbamid (urea) og mælkesyre.</p>
<p>Det er den dyreste mulighed i guiden, men det er også et komplet sæt, der egner sig godt som gave til veninden, mor eller dig selv. Det er især oplagt i vintermånederne eller som lille julepakke.</p>
HTML,
			'good'    => [ 'Gaveidé', 'Både hænder og fødder', 'Vinter og jul' ],
			'less'    => [ 'Dig, der kun leder efter en enkelt tube til tasken' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den bedste håndcreme</h2>
<p>Den bedste håndcreme er den, du faktisk bruger flere gange om dagen. Derfor skal den føles behagelig og passe til din hverdag. Se også vores udvalg af <a href="/kropspleje/haandcreme/">håndcremer</a> og anden <a href="/kropspleje/">kropspleje</a> fra de butikker, vi samarbejder med.</p>
<h3>Let eller rig creme?</h3>
<ul>
<li><b>Let og hurtigtabsorberende:</b> god til dagen, hvor du skal bruge hænderne med det samme.</li>
<li><b>Rig og nærende:</b> god til aftenen, natten og meget tørre hænder. Mange tager bomuldshandsker på over cremen.</li>
<li><b>Med duft eller uden:</b> duft er en lille luksus, men har du sart hud, er parfumefri det trygge valg.</li>
</ul>
<h3>Ingredienser, der ofte går igen</h3>
<p>Glycerin og hyaluronsyre binder fugt, ceramider er en del af hudens naturlige barriere, og sheasmør og olier giver blødhed. Urea og mælkesyre bruges også i cremer til tør hud. Kigger du efter naturlig pleje, findes der cremer med havtorn, aloe og økologiske olier.</p>
<h3>Tube, bøtte eller gaveæske</h3>
<p>Små tuber passer i tasken, store i badeværelset eller på kontoret. Et gaveset er oplagt, når du skal give en gave til veninden, og de fleste har brug for flere tuber rundt omkring.</p>
<h3>Sådan bruger du håndcreme</h3>
<p>Smør håndcreme på efter hver håndvask, og tag særligt neglebånd og knoer med. Brug en lille mængde ad gangen. Om natten kan du smøre et lidt tykkere lag på og lade det sidde. Har du en hudlidelse, så tal med din læge, og følg altid producentens anvisning. Vil du blive ved med at pleje resten af kroppen, kan du også se vores guide til <a href="/bedste-bodylotion/">bodylotion</a>.</p>
HTML,
	'faq'      => [
		[ 'Hvor ofte skal man smøre håndcreme?', 'Smør håndcreme efter hver håndvask og gerne flere gange om dagen. Er dine hænder meget tørre, kan du også smøre et tykkere lag om aftenen.' ],
		[ 'Hvad er den bedste håndcreme til meget tørre hænder?', 'Vælg en rig, nærende creme med fugtbindere som glycerin eller urea og gerne en olie eller smør. Smør den på flere gange om dagen og igen om aftenen.' ],
		[ 'Hvad er forskellen på håndcreme og bodylotion?', 'Håndcreme er som regel tykkere og mere nærende, fordi hænderne vaskes ofte og udsættes for kulde. Bodylotion er lettere og lavet til store områder.' ],
		[ 'Kan jeg bruge håndcreme på fødderne?', 'Det kan du godt i en snæver vending, men fodcreme er ofte lavet til tykkere hud. Se vores guide til fodcreme, hvis fødderne er meget tørre.' ],
		[ 'Skal håndcreme være parfumefri?', 'Nej, det behøver den ikke, men har du sart hud, er en parfumefri håndcreme ofte det trygge valg. Elsker du duft, er en parfumeret creme en lille luksus.' ],
		[ 'Hvorfor bliver mine hænder så tørre om vinteren?', 'Kold luft og tør indeluft tager fugt fra huden, og hyppig håndvask gør det værre. Håndcreme flere gange om dagen hjælper med at holde dem bløde.' ],
		[ 'Hvad betyder ikke-fedtende håndcreme?', 'Det betyder, at cremen trækker hurtigt ind og ikke efterlader en glat film, så du kan bruge hænderne med det samme.' ],
		[ 'Kan jeg lave en natkur med håndcreme?', 'Ja, smør et godt lag på inden sengetid, og tag evt. bomuldshandsker på. Så trækker cremen ind i løbet af natten.' ],
		[ 'Er håndcreme en god gave?', 'Ja, håndcreme er en billig og brugbar gave, især i gavesæt eller med en lækker duft. Vælg en parfumefri, hvis du er i tvivl om modtagerens smag.' ],
	],
];
