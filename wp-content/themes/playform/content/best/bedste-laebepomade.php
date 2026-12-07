<?php
/**
 * Ny guide: bedste læbepomade. Artikelfoto: mangler (Pexels, tilføjes som assets/img/articles/bedste-laebepomade.jpg).
 * Fakta om produkterne kommer kun fra produktdata (feed 30. nov. 2026). Vi har ikke selv prøvet produkterne.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-laebepomade',
	'date'     => '2026-11-30 10:05:00',
	'keyword'  => 'læbepomade',
	'title'    => 'Bedste læbepomade: Vores bud på de 5 bedste læbepomader',
	'excerpt'  => 'Fra klassikeren i lommen til rig pleje og solbeskyttelse. Her er vores bud på den bedste læbepomade fra de butikker, vi samarbejder med.',
	'more_cat' => '',
	'intro'    => <<<'HTML'
<p>Vinterluft, varme i huset og en travl hverdag er ikke læbernes bedste venner. Derfor ligger der en læbepomade i de fleste tasker, jakkelommer og natbordsskuffer. Den er billig, nem at bruge og gør læberne bløde og behagelige på få sekunder.</p>
<p>Her er vores bud på den bedste læbepomade fra de butikker, vi samarbejder med. Vi har valgt fem forskellige typer: den kendte klassiker, den rige og naturbaserede, den med kølende effekt, en med høj solbeskyttelse og en luksuriøs en til natbordet. Under valgene får du en guide til, hvad du skal kigge efter.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '4005900978264',
			'price'   => 15,
			'name'    => 'Labello Original Care Lip Balm',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Klassikeren, der fugter og plejer læberne, med naturlige olier og sheasmør i formlen.',
			'why'     => <<<'HTML'
<p>Labello er en af de mest kendte læbepomader herhjemme, og Original Care er grundmodellen. Den er beskrevet som fugtgivende, og formlen indeholder naturlige olier og sheasmør, som plejer læberne og holder dem bløde.</p>
<p>Prisen er lav, og pomaden er lille nok til at ligge i lommen, bilen og håndtasken på samme tid. Det er den slags produkt, du har flere af, uden at det gør noget, når en af dem forsvinder.</p>
<p>Vil du have en enkel, ukompliceret læbepomade til hverdagen, så start her.</p>
HTML,
			'good'    => [ 'Hverdagsbrug', 'Lommen, tasken og natbordet', 'Dig, der vil have en sikker, billig løsning' ],
			'less'    => [ 'Dig, der vil have høj solbeskyttelse eller en luksuriøs oplevelse' ],
		],
		[
			'ean'     => '4001638501989',
			'price'   => 56,
			'name'    => 'Weleda Skin Food Lip Balm 8 ml',
			'role'    => 'Mest plejende',
			'reviews' => [],
			'verdict' => 'Intenst plejende læbepomade fra Skin Food-serien til tørre og ømme læber, med naturlige ingredienser.',
			'why'     => <<<'HTML'
<p>Weleda Skin Food Lip Balm hører til mærkets Skin Food-serie og er lavet til at pleje tørre og ømme læber intensivt. Den nærer og beroliger, og formlen bygger på naturlige ingredienser, så den er et godt bud, hvis du foretrækker produkter i den ende.</p>
<p>Duften er mild med noter af appelsin, lavendel og citrus. Der er 8 ml i pakken, og et tyndt lag rækker, når du smører den på før sengetid eller inden du går ud i kulden.</p>
<p>Den passer godt til natten og til de kolde dage, hvor læberne gerne må have noget ekstra.</p>
HTML,
			'good'    => [ 'Rig pleje til tørre og ømme læber', 'Natbordet og vinterdage', 'Dig, der foretrækker naturlige ingredienser' ],
			'less'    => [ 'Dig, der vil have en pomade uden duft' ],
		],
		[
			'ean'     => '0083078611149',
			'price'   => 30,
			'name'    => 'Carmex Lip Balm i tube 10 g',
			'role'    => 'Til kølende effekt',
			'reviews' => [],
			'verdict' => 'Klassiker fra Carmex med kamfer og mentol, let kølende effekt og mild solbeskyttelse.',
			'why'     => <<<'HTML'
<p>Carmex har en helt egen karakter. Pomaden indeholder blandt andet kamfer og mentol, som giver en let kølende fornemmelse på læberne. Den er udviklet til at nære og beskytte læberne mod vind og vejr og har en mild solbeskyttelsesfaktor.</p>
<p>Tuben på 10 g er stor nok til, at den holder i lang tid, og den er nem at bruge med én hånd. Den kølende fornemmelse er noget, mange elsker, men det er også en smagssag.</p>
<p>Er du ude i kulde og blæst, eller kan du godt lide at mærke, at der sker noget, er Carmex et naturligt valg.</p>
HTML,
			'good'    => [ 'Dig, der kan lide en kølende fornemmelse', 'Ture i blæst og kulde', 'Praktisk tube' ],
			'less'    => [ 'Dig, der vil have en helt neutral pomade uden mentol' ],
		],
		[
			'ean'     => '4005900982568',
			'price'   => 28,
			'name'    => 'Labello Sun Protect Lip Balm SPF50',
			'role'    => 'Bedst med solbeskyttelse',
			'reviews' => [],
			'verdict' => 'Læbepomade med SPF50, der er beskrevet som beskyttende mod UVA- og UVB-stråler, og med naturlige olier og sheasmør.',
			'why'     => <<<'HTML'
<p>Solen rammer også læberne, og de glemmes ofte, når vi smører solcreme. Labello Sun Protect har SPF50 og er beskrevet som en pomade, der beskytter mod både UVA- og UVB-stråler.</p>
<p>Formlen er lavet med naturlige olier og sheasmør, så den plejer læberne på samme tid. Den er lille og nem at have med på stranden, på skiferien og på cykelturen.</p>
<p>Husk at smøre den på igen i løbet af dagen, især hvis du har drukket eller spist. Se også vores udvalg af <a href="/solcreme/">solcreme</a>.</p>
HTML,
			'good'    => [ 'Ferie og udendørs aktiviteter', 'Skiture og strandture', 'Hurtig solbeskyttelse til læberne' ],
			'less'    => [ 'Dig, der vil have en rig natpomade' ],
		],
		[
			'ean'     => '0785364134423',
			'price'   => 59,
			'name'    => 'Mario Badescu Lip Balm 10 g',
			'role'    => 'Luksuriøs pleje',
			'reviews' => [],
			'verdict' => 'Nærende læbebalsam med kakaosmør, sheasmør, kokosolie og sødmandelolie i en rig, blød konsistens.',
			'why'     => <<<'HTML'
<p>Mario Badescu Lip Balm er til dig, der vil forkæle læberne. Konsistensen er rig og blød, og formlen indeholder kakaosmør, sheasmør, kokosolie og sødmandelolie, som plejer og blødgør tørre læber.</p>
<p>Prisen er højere end for de mest kendte pomader, men du får en stor 10 g-beholder, som er rar at give sig tid med. Den passer godt til aftenrutinen, hvor du kan bruge lidt ekstra og lade den arbejde natten over.</p>
<p>Der findes flere varianter, blandt andet med smag af vandmelon og basilikum, granatæble og guava, rose og mynte.</p>
HTML,
			'good'    => [ 'Aftenrutinen og natbordet', 'Dig, der vil forkæle læberne', 'En gave til en veninde' ],
			'less'    => [ 'Dem, der vil have den billigste løsning til lommen' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den bedste læbepomade</h2>
<p>Den bedste læbepomade er den, du faktisk får brugt. Tænk over, hvornår på dagen du bruger den, og om du har brug for solbeskyttelse, ekstra pleje eller bare noget, der er nemt at tage med. Hvis du bruger makeup, kan du også se vores udvalg af <a href="/makeup/laebepleje/">læbepleje</a> og <a href="/makeup/">makeup</a> fra de butikker, vi samarbejder med.</p>
<h3>Typer af læbepomade</h3>
<ul>
<li><b>Klassisk stift:</b> nem at have med, og den kan bruges med én hånd. Passer til hverdagen.</li>
<li><b>Krukke eller tube med rig balsam:</b> giver et tykkere lag og er god til natten.</li>
<li><b>Med solbeskyttelse:</b> en SPF-pomade til sol, sne og vind.</li>
<li><b>Farvet læbepleje:</b> giver et hint af farve, så den kan erstatte læbestift på hverdage.</li>
</ul>
<h3>Hvad indeholder pomaden?</h3>
<p>Mange pomader er baseret på sheasmør, kakaosmør eller naturlige olier, som holder fugten på læberne. Andre indeholder mentol og kamfer, som giver en kølende fornemmelse. Kig på ingredienslisten, hvis du er følsom over for dufte eller bestemte stoffer, og vælg uden duft, hvis du er i tvivl.</p>
<h3>Solbeskyttelse på læberne</h3>
<p>Læberne har ikke samme naturlige beskyttelse som resten af huden. Brug en pomade med SPF, når du er udendørs i solskin eller på sneen, og påfør den igen i løbet af dagen. En læbepomade med SPF afløser ikke solcreme i ansigtet.</p>
<h3>Sådan bruger du læbepomade</h3>
<ol>
<li>Påfør et tyndt lag på rene læber morgen, i løbet af dagen og inden sengetid.</li>
<li>Brug en rigere pomade om aftenen, så den kan arbejde natten over.</li>
<li>Vil du bruge den under makeup, så lad den trække ind i et par minutter, før du lægger lipgloss eller læbestift på. Se vores guide til <a href="/bedste-lipgloss/">bedste lipgloss</a>.</li>
</ol>
<h3>Hold den ren</h3>
<p>Brug din egen læbepomade, og undgå at dele den med andre. Opbevar den et køligt sted, og skift den ud, hvis konsistens eller duft ændrer sig.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste læbepomade til tørre læber?', 'En pomade med sheasmør, kakaosmør eller andre plejende olier er et godt valg til tørre læber. Brug den flere gange om dagen og en rig udgave om aftenen.' ],
		[ 'Hvor ofte skal jeg bruge læbepomade?', 'Mange bruger den morgen, midt på dagen og inden sengetid. Har du særligt tørre læber, kan du bruge den oftere, især når det er koldt og blæsende.' ],
		[ 'Hvilken læbepomade skal jeg have med i tasken?', 'Vælg en lille og nem stift eller tube, du kan bruge med én hånd. Labello og Carmex er kendte eksempler, og med SPF er den også god til ferien.' ],
		[ 'Skal jeg vælge læbepomade med SPF?', 'Ja, hvis du er meget udendørs i sol eller på sneen. SPF på læberne beskytter et område, som ofte glemmes ved solcreme.' ],
		[ 'Kan jeg bruge læbepomade under læbestift?', 'Ja, en læbepomade er en god base under læbestift og lipgloss. Lad den trække ind et par minutter, så farven lægger sig pænere.' ],
		[ 'Hvad er forskellen på læbepomade og læbebalsam?', 'Ordene bruges ofte i flere betydninger, men begge dele er produkter, der plejer og fugter læberne. Balsam har typisk en blødere og rigere konsistens end en hård stift.' ],
		[ 'Hvad betyder mentol og kamfer i læbepomade?', 'Mentol og kamfer giver en kølende fornemmelse. Mange kan lide effekten, men har du følsomme læber, kan en pomade uden disse stoffer være bedre.' ],
		[ 'Hvilken læbepomade passer til om natten?', 'Vælg en rig pomade eller balsam, som sidder godt på læberne. Påfør et ekstra lag lige inden sengetid.' ],
		[ 'Hvordan opbevarer jeg læbepomade?', 'Opbevar den et køligt sted uden direkte sol, så den ikke smelter eller ændrer konsistens. Smid den ud, hvis den lugter anderledes end første gang.' ],
		[ 'Findes der farvet læbepomade til hverdag?', 'Du kan købe farvet læbepleje, som giver et hint af farve og pleje på samme tid. Vil du have dyb farve, så brug en lipgloss eller læbestift oven på.' ],
	],
];
