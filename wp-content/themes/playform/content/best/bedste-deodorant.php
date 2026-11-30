<?php
/**
 * Ny købsguide til Myappeal: deodorant. Produktfakta kommer kun fra produktdata (feed 30. nov. 2026).
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-deodorant',
	'date'     => '2026-11-30 10:20:00',
	'keyword'  => 'deodorant',
	'title'    => 'Bedste deodorant: Vores bud på de 5 bedste deodoranter',
	'excerpt'  => 'Roll-on, stift, creme eller spray. Her er vores bud på de 5 bedste deodoranter til kvinder fra de butikker, vi samarbejder med: fra billige klassikere til aluminiumsfri pleje.',
	'more_cat' => '',
	'intro'    => <<<'HTML'
<p>Deodorant er en af de produkter, vi bruger hver eneste dag og sjældent tænker over, før den ikke passer. Nogle vil have tør og effektiv beskyttelse, andre vil undgå aluminium, og mange vil bare have en deodorant, der er skånsom og føles rar på huden.</p>
<p>Her er vores bud på den bedste deodorant til kvinder fra de butikker, vi samarbejder med: en klassisk roll-on, en billig spray, en cremet deodorant til hele kroppen, en naturlig lavendelcreme og en stift uden aluminium. Nederst finder du råd til at vælge mellem roll-on, stift, creme og spray.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '42449140',
			'price'   => 27,
			'name'    => 'Nivea Pearl & Beauty Deo Roll On 50 ml',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Antiperspirant roll-on med perleekstrakt, der holder dig tør i op til 48 timer.',
			'why'     => <<<'HTML'
<p>Nivea Pearl & Beauty Deo Roll On er en antiperspirant, der holder dig tør i op til 48 timer. Den indeholder perleekstrakt, og skal give bløde og smukke armhuler.</p>
<p>Flasken på 50 ml er nem at have med i tasken eller træningstasken, og prisen er meget lav. Det gør den til et oplagt valg, hvis du vil have en simpel deodorant til hverdagen.</p>
HTML,
			'good'    => [ 'Dig, der vil holde dig tør', 'Hverdag og arbejde', 'Billig og nem at have med' ],
			'less'    => [ 'Dig, der vil undgå aluminium' ],
		],
		[
			'ean'     => '8720181287831',
			'price'   => 28,
			'name'    => 'Dove Original Deodorant Spray Classic 48H 200 ml',
			'role'    => 'Spray til hverdagen',
			'reviews' => [],
			'verdict' => 'Klassisk deodorant-spray fra Dove i stor flaske på 200 ml.',
			'why'     => <<<'HTML'
<p>Dove Original Deodorant Spray Classic 48H er en klassisk deodorant-spray i en stor flaske på 200 ml. Den er lavet til dig, der foretrækker spray, fordi den er hurtig at påføre og kan bruges, når du har travlt om morgenen.</p>
<p>Prisen er meget lav, og flasken holder længe. Spray er også praktisk i fitnesscentret, hvor du vil have en deodorant, der ikke kræver, at du rører ved armhulen. Hold flasken i afstand, og lad den tørre, før du tager tøj på.</p>
HTML,
			'good'    => [ 'Dig, der foretrækker spray', 'Stor flaske til prisen', 'Fitness og rejse' ],
			'less'    => [ 'Dig, der leder efter en deodorant uden aluminium' ],
		],
		[
			'ean'     => '8720181596476',
			'price'   => 39,
			'name'    => 'Dove Whole Body Deodorant Cream Lavender & Chamomile 75 ml',
			'role'    => 'Til hele kroppen',
			'reviews' => [],
			'verdict' => 'Cremet deodorant med lavendel og kamille, der også er lavet til andre steder på kroppen end armhulerne.',
			'why'     => <<<'HTML'
<p>Dove Whole Body Deodorant Cream er lavet til hele kroppen, ikke kun armhulerne. Den er en creme på 75 ml med lavendel og kamille.</p>
<p>Den passer godt til dig, der bruger deodorant flere steder, fx på varme sommerdage. Prisen er lav til en creme.</p>
HTML,
			'good'    => [ 'Dig, der vil bruge deodorant flere steder', 'Lavendelduft', 'Sommer og varme dage' ],
			'less'    => [ 'Dig, der foretrækker en roll-on eller stift' ],
		],
		[
			'ean'     => '5701058009865',
			'price'   => 37,
			'name'    => 'Urtekram Soothing Lavender Cream Deo 50 ml',
			'role'    => 'Naturligt valg',
			'reviews' => [],
			'verdict' => 'Cremet, vegansk deodorant med roll-on, hyaluronsyre, aktiv probiotika og æterisk lavendelolie.',
			'why'     => <<<'HTML'
<p>Urtekram Soothing Lavender Cream Deo er en cremet, vegansk deodorant med en praktisk roll-on til præcis påføring. Den indeholder hyaluronsyre, aktiv probiotika, zinkricinoleat og æterisk lavendelolie og er lavet til at pleje og fugte.</p>
<p>Det er et godt bud, hvis du kan lide naturlige produkter og gerne vil have en deodorant med lidt hudpleje i. Prisen er lav, og flasken på 50 ml er nem at have med i tasken. Æterisk lavendelolie giver duften.</p>
HTML,
			'good'    => [ 'Veganske produkter', 'Dig, der vil have plejende deodorant', 'Lavendelduft' ],
			'less'    => [ 'Dig, der leder efter en deodorant med stærk antiperspirant-effekt' ],
		],
		[
			'ean'     => '4260491222930',
			'price'   => 48,
			'name'    => 'Ben & Anna Deo Stick Sensitive Lemon & Lime 40 g',
			'role'    => 'Uden aluminium',
			'reviews' => [],
			'verdict' => 'Cremet deodorant-stift uden aluminium og syntetiske stoffer, med nærende sheasmør og vegetabilske olier.',
			'why'     => <<<'HTML'
<p>Ben & Annas cremede deodorant sticks findes i 7 varianter, og Sensitive Lemon & Lime er en af dem. Alle er uden aluminium og syntetiske stoffer og med nærende sheasmør og forskellige velduftende vegetabilske olier.</p>
<p>Det er stiften, du skal vælge, hvis du vil have en aluminiumsfri deodorant i et stift-format, som er nemt at tage med. Stiften på 40 g er til den lidt højere pris, men til gengæld får du en deodorant med naturlige ingredienser og frisk citrusduft.</p>
HTML,
			'good'    => [ 'Uden aluminium', 'Dig, der vil have naturlige ingredienser', 'Frisk citrusduft' ],
			'less'    => [ 'Dig, der vil have den billigste deodorant' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den bedste deodorant</h2>
<p>Den bedste deodorant er den, der holder dig frisk og føles rar på huden. Se også vores udvalg af <a href="/kropspleje/deodorant/">deodoranter</a> og anden <a href="/kropspleje/">kropspleje</a> fra de butikker, vi samarbejder med.</p>
<h3>Antiperspirant eller deodorant?</h3>
<p>En antiperspirant begrænser sved, ofte med aluminiumssalte. En deodorant uden antiperspirant dæmper lugt, men stopper ikke sveden. Vil du undgå aluminium, så kig efter produkter, der tydeligt er uden aluminium. Har du spørgsmål om sved eller hud, så tal med din læge.</p>
<h3>Roll-on, stift, creme eller spray?</h3>
<ul>
<li><b>Roll-on:</b> nem at give et jævnt lag med, men skal tørre et øjeblik.</li>
<li><b>Stift:</b> praktisk og ren at have i tasken, og nem at føre jævnt hen over huden.</li>
<li><b>Creme:</b> bredes ud med fingrene, og er ofte plejende.</li>
<li><b>Spray:</b> hurtig og nem, men hold afstand og luft ud, så du ikke indånder sprayen.</li>
</ul>
<h3>Sensitiv hud og duft</h3>
<p>Har du sart hud eller lige har barberet dig, kan du vælge en mild formel uden parfume eller alkohol. Duft er en smagssag. Nogle foretrækker en neutral deodorant, så den ikke konkurrerer med parfumen.</p>
<h3>Sådan bruger du deodorant</h3>
<p>Påfør deodorant på ren, tør hud, helst efter bad. Lad den tørre, før du tager tøj på, så undgår du pletter. Følg altid anvisningen på pakken, og stop med at bruge den, hvis huden bliver irriteret.</p>
HTML,
	'faq'      => [
		[ 'Hvad er forskellen på deodorant og antiperspirant?', 'En antiperspirant begrænser sved, mens en deodorant mest dæmper lugt. Mange produkter er en kombination af begge dele.' ],
		[ 'Hvad er den bedste deodorant uden aluminium?', 'En deodorant uden aluminium findes som stift, creme og roll-on. Se efter produkter, hvor det tydeligt står, at de er uden aluminium, som fx Ben & Anna deo-sticks.' ],
		[ 'Skal jeg vælge roll-on, stift eller spray?', 'Det er en smagssag. Roll-on og stift er nemme at påføre jævnt, creme er plejende, og spray er hurtig. Prøv dig frem, og vælg den, du bedst kan lide.' ],
		[ 'Hvornår på dagen skal jeg påføre deodorant?', 'Påfør den på ren, tør hud efter bad, om morgenen eller om aftenen. Følg anvisningen på pakken.' ],
		[ 'Må jeg bruge deodorant efter barbering?', 'Ja, men har du lige barberet dig, kan huden være sart. Vælg en mild deodorant, eller vent lidt, hvis huden føles irriteret.' ],
		[ 'Hvordan undgår jeg pletter af deodorant på tøjet?', 'Lad deodoranten tørre helt, før du tager tøj på, og brug ikke for meget. Det gælder både roll-on, creme og spray.' ],
		[ 'Kan man bruge deodorant andre steder end armhulerne?', 'Nogle deodoranter er lavet til hele kroppen, fx cremer til bryster eller fødder. Tjek produktets beskrivelse, før du bruger det andre steder.' ],
		[ 'Hvor længe holder en deodorant?', 'Det afhænger af produktet og din hverdag. Mange produkter er mærket med 24, 48 eller 72 timer, men friske dig op efter behov, og følg anvisningen.' ],
		[ 'Kan jeg bruge deodorant med duft, hvis jeg har sart hud?', 'Det kan være bedre at vælge en parfumefri eller sensitiv udgave, hvis din hud nemt bliver irriteret.' ],
	],
];
