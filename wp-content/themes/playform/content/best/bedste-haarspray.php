<?php
/**
 * Ny guide: bedste-haarspray. Artikelfoto mangler (tilføjes som assets/img/articles/bedste-haarspray.jpg).
 * Fakta om produkterne kommer kun fra produktdata (feed 30. nov. 2026).
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-haarspray',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'hårspray',
	'title'    => 'Bedste hårspray: Vores bud på de 5 bedste hårspray',
	'excerpt'  => 'Frisuren skal holde fra morgen til aften. Her er vores bud på den bedste hårspray fra de butikker, vi samarbejder med – fra let hold til maksimal fiksering.',
	'more_cat' => '',
	'intro'    => <<<'HTML'
<p>Hårspray er det sidste skridt, når frisuren skal holde. Den låser opsætningen, tæmmer små hår og kan give glans, volumen og beskyttelse mod fugt. Men hårspray er ikke bare hårspray: Nogle giver et blødt, bevægeligt hold, mens andre fikserer, så ingenting rokker sig.</p>
<p>Her er vores bud på den bedste hårspray fra de butikker, vi samarbejder med. Vi har valgt fem forskellige: den klassiske favorit, en stor flaske med maksimalt hold, en let spray til fint hår, en pumpespray og en luksusspray med glans. Nedenfor får du råd til at vælge hold, bruge sprayen rigtigt og få den ud af håret igen.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '3600524163662',
			'price'   => 27,
			'name'    => 'Elnett Strong Hold Hair Spray 200 ml',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Ikonisk hårspray med stærkt, fleksibelt hold og naturlig bevægelse i håret.',
			'why'     => <<<'HTML'
<p>Elnett er en klassiker, og Strong Hold giver stærkt og fleksibelt hold, så håret bevarer sin naturlige bevægelse. Det betyder, at frisuren sidder fast uden at se stiv ud.</p>
<p>Dåsen er på 200 ml, og prisen er meget lav, så det er en nem hverdagsspray, du kan have i tasken og på badeværelset.</p>
<p>Hold dåsen cirka 25-30 centimeter fra håret, og spray jævnt for at undgå klumper.</p>
HTML,
			'good'    => [ 'Hverdag og fest', 'Dig, der vil have et fleksibelt hold', 'Opsætninger og løse frisurer' ],
			'less'    => [ 'Dig, der har brug for maksimal fiksering hele dagen' ],
		],
		[
			'ean'     => '7332531123518',
			'price'   => 32,
			'name'    => 'Syoss Max Hold Hairspray 400 ml',
			'role'    => 'Maksimalt hold',
			'reviews' => [],
			'verdict' => 'Stor flaske med maksimalt hold i op til 48 timer og beskyttelse mod fugt og UV.',
			'why'     => <<<'HTML'
<p>Syoss Max Hold er til dig, der vil have hår, der bliver, hvor det er. Den giver maksimalt hold i op til 48 timer og hjælper med at beskytte håret mod høj luftfugtighed og UV-stråling.</p>
<p>Formlen klistrer ikke i håret og er let at rede ud. Dåsen på 400 ml er stor, og prisen er lav, så den er oplagt, hvis du bruger meget, eller hvis du styler til fest og bryllup.</p>
<p>Brug den på færdigstylet hår, og børst den ud næste dag, hvis du ikke vil vaske håret.</p>
HTML,
			'good'    => [ 'Opsætninger og fest', 'Fugtigt vejr', 'Dig, der bruger meget hårspray' ],
			'less'    => [ 'Dig, der vil have en blød og naturlig finish' ],
		],
		[
			'ean'     => '5037156299243',
			'price'   => 115,
			'name'    => 'John Frieda Volume Lift Lightweight Hairspray 250 ml',
			'role'    => 'Bedst til fint hår',
			'reviews' => [],
			'verdict' => 'Let hårspray til fint og fladt hår, der giver fylde og hold uden at gøre håret stift.',
			'why'     => <<<'HTML'
<p>Fint hår kan blive stift og tungt af en kraftig hårspray. John Frieda Volume Lift Lightweight er designet til fint og fladt hår og giver fylde og maksimalt hold uden at gøre håret stift. Den indeholder koffein.</p>
<p>Sprayen er lavet til at løfte ved rødderne og give volumen hele dagen. Dåsen er på 250 ml, og prisen er middel.</p>
<p>Spray lidt ved rødderne, når du tørrer håret, og afslut med en let omgang over det færdige resultat.</p>
HTML,
			'good'    => [ 'Fint og fladt hår', 'Dig, der vil have volumen', 'Let finish' ],
			'less'    => [ 'Dig, der leder efter ekstrem fiksering' ],
		],
		[
			'ean'     => '6412600549126',
			'price'   => 128,
			'name'    => 'Cutrin Muoto Super Strong Pump Hairspray 200 ml',
			'role'    => 'Pumpespray',
			'reviews' => [],
			'verdict' => 'Pumpespray med superstærkt, langvarigt hold og glans uden at tynge håret.',
			'why'     => <<<'HTML'
<p>Cutrin Muoto Super Strong er en pumpespray, så du slipper for dåsens drivgas og styrer selv, hvor meget du spritzer. Den giver et superstærkt, langvarigt hold og en pæn glans uden at tynge.</p>
<p>Pumpen giver en mere kontrolleret spray, som er rar at bruge i små rum og tæt på ansigtet. Flasken er på 200 ml, og prisen er højere end dåsesprays, fordi det er en professionel formel.</p>
<p>Pump lidt ad gangen, og hold den i afstand, så du får en jævn tåge.</p>
HTML,
			'good'    => [ 'Dig, der foretrækker pumpespray', 'Frisurer, der skal holde længe', 'Glans uden tungt hår' ],
			'less'    => [ 'Dig, der vil have en billig dåse' ],
		],
		[
			'ean'     => '7290011521585',
			'price'   => 175,
			'name'    => 'Moroccanoil Luminous Hairspray Strong 330 ml',
			'role'    => 'Luksusvalget',
			'reviews' => [],
			'verdict' => 'Hårspray med stærkt hold, anti-frizz effekt og glans, som ikke tynger.',
			'why'     => <<<'HTML'
<p>Moroccanoil Luminous Hairspray Strong giver stærkt hold, anti-frizz effekt og glans uden at tynge. Det er en hårspray, der også plejer udtrykket og gør frisuren mere skinnende.</p>
<p>Dåsen på 330 ml er stor, og prisen er den højeste i vores udvalg. Til gengæld får du en premium-spray, som passer til dig, der vil have en flot finish og gerne vil spare på frizz.</p>
<p>Vælg den, hvis dit hår let bliver krusset i fugtigt vejr.</p>
HTML,
			'good'    => [ 'Glansfuld finish', 'Hår, der let bliver krusset', 'Dig, der vil have et premium-mærke' ],
			'less'    => [ 'Dig, der vil have laveste pris' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den bedste hårspray</h2>
<p>Den bedste hårspray er den, der giver dig det hold, du har brug for, uden at gøre håret stift. Se alt i <a href="/haarpleje/">hårpleje</a> fra de butikker, vi samarbejder med.</p>
<h3>Vælg efter holdestyrke</h3>
<ul>
<li><b>Let eller medium hold:</b> giver bevægelse og er god til hverdag og løse frisurer.</li>
<li><b>Stærkt hold:</b> godt til opsætninger og frisurer, der skal holde længe.</li>
<li><b>Ekstra stærkt hold:</b> til fest, bryllup og vejr med fugt og vind.</li>
</ul>
<h3>Vælg efter hårtype</h3>
<ul>
<li><b>Fint hår:</b> vælg en let formel med volumen, der ikke tynger.</li>
<li><b>Tykt hår:</b> du kan bruge en stærkere spray.</li>
<li><b>Krøllet hår:</b> se efter en spray mod frizz.</li>
</ul>
<h3>Dåse eller pumpe?</h3>
<p>Dåser giver en fin, jævn tåge og er hurtige at bruge. Pumpesprays giver mere kontrol, og du slipper for drivgas. Vælg efter, hvad du foretrækker i hverdagen.</p>
<h3>Sådan bruger du hårspray</h3>
<p>Hold dåsen 25-30 centimeter fra håret og spray jævnt. Spray for tæt på, og håret bliver klistret. Luk øjnene, og undgå at indånde tågen. Sprøjt først, når frisuren er færdig, og spray kun lidt ad gangen.</p>
<h3>Sådan fjerner du hårspray</h3>
<p>Børst håret grundigt igennem, og vask med shampoo. Se vores guide til <a href="/bedste-shampoo/">bedste shampoo</a>, hvis du leder efter en, der renser godt. Hårspray kan opbygge sig, så brug en rensende shampoo en gang imellem.</p>
<h3>Kombinér med styling</h3>
<p>Hårspray fungerer bedst som det sidste lag oven på andre produkter. Læs også vores guides til <a href="/bedste-glattejern/">glattejern</a> og <a href="/bedste-foentoerrer/">føntørrer</a> for at få frisuren på plads.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste hårspray?', 'Den bedste hårspray er den, der giver det hold, du har brug for, uden at gøre håret stift. Til hverdag er et fleksibelt hold fint, mens fest og opsætninger kræver stærkt eller ekstra stærkt hold.' ],
		[ 'Hvordan bruger man hårspray?', 'Hold dåsen 25-30 centimeter fra håret og spray jævnt over den færdige frisure. Spray for tæt på, og det kan klistre. Luk øjnene under brug.' ],
		[ 'Hvilken hårspray er bedst til fint hår?', 'En let hårspray med volumen er bedst til fint hår. Kraftige sprays kan gøre fint hår tungt og stift, så vælg en formel, der er tænkt til fint og fladt hår.' ],
		[ 'Hvordan får jeg hårspray ud af håret?', 'Børst håret igennem, og vask det med shampoo. Hårspray kan opbygge rester, så brug en rensende shampoo en gang imellem.' ],
		[ 'Hvad er forskellen på dåse og pumpe?', 'Dåsen bruger drivgas og giver en fin tåge. En pumpespray bruger en pumpe, så du styrer selv, hvor meget du bruger. Begge kan være gode.' ],
		[ 'Gør hårspray håret stift?', 'Kraftige sprays kan give et stift resultat, hvis du bruger for meget. Vælg et fleksibelt hold til hverdag, og spray lidt ad gangen.' ],
		[ 'Hvor meget hårspray skal jeg bruge?', 'Brug så lidt som muligt. Et par sprøjt over den færdige frisure er ofte nok. Bygger du et par lag, kan du tilføje mere.' ],
		[ 'Kan jeg bruge hårspray hver dag?', 'Ja, mange bruger hårspray dagligt. Vask håret med shampoo regelmæssigt, så rester ikke bygger sig op.' ],
		[ 'Hvad er anti-frizz hårspray?', 'Anti-frizz hårspray er lavet til at holde små hår på plads og modvirke krus, især i fugtigt vejr. Den kan give håret en glattere finish.' ],
		[ 'Hvornår skal jeg bruge ekstra stærk hårspray?', 'Ekstra stærk hårspray er god til opsætninger, fest og dage med meget fugt eller vind. Til hverdag er et mildere hold ofte rarere.' ],
	],
];
