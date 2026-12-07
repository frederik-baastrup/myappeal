<?php
/**
 * Ny guide: bedste-shampoo. Artikelfoto mangler (tilføjes som assets/img/articles/bedste-shampoo.jpg).
 * Fakta om produkterne kommer kun fra produktdata (feed 30. nov. 2026).
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-shampoo',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'shampoo',
	'title'    => 'Bedste shampoo: Vores bud på de 5 bedste shampooer',
	'excerpt'  => 'Fedtet hår, tørre længder eller fint hår, der falder sammen? Her er vores bud på den bedste shampoo fra de butikker, vi samarbejder med, og en guide til at vælge efter din hårtype.',
	'more_cat' => '',
	'intro'    => <<<'HTML'
<p>Shampoo er den hårpleje, du bruger hyppigst, så det betaler sig at vælge en, der passer til dit hår. En shampoo til fedtet hår gør noget helt andet end en, der er lavet til tørre længder, og en let formel til fint hår føles ikke som en tung og fugtgivende udgave til slidt hår.</p>
<p>Her er vores bud på den bedste shampoo fra de butikker, vi samarbejder med. Vi har valgt fem forskellige: en billig allrounder til tørt hår, en let udgave til fint hår, en stor flaske uden duft, en rensende shampoo til fedtet hovedbund og en premium-shampoo med protein. Længere nede gennemgår vi, hvordan du vælger efter hårtype, hvor meget du skal bruge, og hvor ofte du bør vaske hår.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '3600522870548',
			'price'   => 51,
			'name'    => 'L\'Oréal Paris Elvital Anti-Breakage Shampoo 250 ml',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Skånsom shampoo til tørt, slidt og svækket hår, der tilfører fugt – til en lav pris.',
			'why'     => <<<'HTML'
<p>Elvital Anti-Breakage er vores bedste samlede valg, fordi den rammer et meget almindeligt behov: længder, der er tørre og slidte af varme, farve og børstning. Shampooen er beskrevet som en skånsom, reparerende formel, der vasker rent og samtidig tilfører håret fugt.</p>
<p>Flasken på 250 ml er en klassisk hverdagsstørrelse, og prisen er så lav, at det er nemt at prøve den af. Du får en shampoo, der fungerer som fast bruser-makker, uden at du behøver at tænke over det.</p>
<p>Har du meget slidte spidser, så kombiner den med en balsam bagefter. Shampoo renser, men det er balsammen, der lukker længderne og gør håret nemt at rede.</p>
HTML,
			'good'    => [ 'Tørt og slidt hår', 'Hverdagsbrug', 'Dig, der vil have en billig og nem løsning' ],
			'less'    => [ 'Dig, der vil have en shampoo uden parfume' ],
		],
		[
			'ean'     => '3574661681092',
			'price'   => 80,
			'name'    => 'OGX Lightweight Shampoo 385 ml',
			'role'    => 'Bedst til fint hår',
			'reviews' => [],
			'verdict' => 'Let formel med arganolie og vitamin B5, der fugter fint hår uden at tynge hårstråene.',
			'why'     => <<<'HTML'
<p>Fint hår har en tendens til at blive fladt og tungt, hvis shampooen er for fed. OGX Lightweight er lavet netop til det: en let blanding med arganolie og vitamin B5, der fugter håret uden at tynge hårstråene ned.</p>
<p>Flasken er stor med sine 385 ml, så den holder længe, og prisen pr. vask bliver lav. Det gør den til et fornuftigt valg, hvis du vasker hår ofte og alligevel vil have en formel, der ikke fylder.</p>
<p>Passer din balsam også til fint hår, så vælg gerne OGX Lightweight som balsam til samme serie, så de to arbejder sammen.</p>
HTML,
			'good'    => [ 'Fint og let hår', 'Dig, der vasker hår ofte', 'Stor flaske til prisen' ],
			'less'    => [ 'Meget tørt og groft hår, der trænger til en tung fugtkur' ],
		],
		[
			'ean'     => '5701058011943',
			'price'   => 62,
			'name'    => 'Urtekram Fragrance Free Shampoo 500 ml',
			'role'    => 'Uden duft',
			'reviews' => [],
			'verdict' => 'Stor flaske uden duft, beriget med aloe vera – en enkel hverdagsshampoo.',
			'why'     => <<<'HTML'
<p>Nogle vil bare have en rolig og neutral shampoo uden parfume. Urtekram Fragrance Free er netop det: en duftfri formel beriget med aloe vera, som du kan kombinere med mærkets balsam.</p>
<p>Flasken på 500 ml er stor, så den passer godt til en husstand med flere, eller til dig, der vasker hår tit. Pr. ml hører den til blandt de billigste i vores udvalg.</p>
<p>Fordi den ikke dufter, giver den plads til din egen hårparfume eller stylingprodukter, uden at dufte kolliderer.</p>
HTML,
			'good'    => [ 'Dig, der foretrækker duftfri produkter', 'Stor flaske', 'Enkel hverdagsrutine' ],
			'less'    => [ 'Dig, der gerne vil have en duftoplevelse i badet' ],
		],
		[
			'ean'     => '4064666585291',
			'price'   => 161,
			'name'    => 'Wella Professionals Invigo Scalp Balance Oily Scalp Shampoo 300 ml',
			'role'    => 'Bedst til fedtet hår',
			'reviews' => [],
			'verdict' => 'Rensende shampoo til fedtet hår og hovedbund, som renser i dybden.',
			'why'     => <<<'HTML'
<p>Bliver dit hår hurtigt fedtet ved rødderne, er en rensende shampoo vejen frem. Invigo Scalp Balance Oily Scalp er udviklet til at rense en fedtet hovedbund i dybden og fjerne overskydende fedt.</p>
<p>Det er en professionel salonshampoo, og prisen følger med, men du får 300 ml og en formel, der er målrettet netop det her behov i stedet for en blød allround.</p>
<p>Brug den på hovedbunden, og lad skummet løbe ned gennem længderne frem for at gnubbe det ind i spidserne. Så undgår du at tørre de nederste centimeter ud.</p>
HTML,
			'good'    => [ 'Hår, der hurtigt bliver fedtet ved rødderne', 'Dig, der vil have en dyb rens', 'Dig, der vasker hår hver anden til tredje dag' ],
			'less'    => [ 'Tørt hår og tør hovedbund' ],
		],
		[
			'ean'     => '7350016331753',
			'price'   => 230,
			'name'    => 'Sachajuan Ocean Mist Shampoo 250 ml',
			'role'    => 'Premium-valget',
			'reviews' => [],
			'verdict' => 'Proteinshampoo fra Sachajuan, vegansk og fri for parfume, der efterlader håret stærkt og skinnende.',
			'why'     => <<<'HTML'
<p>Sachajuan er et af de skandinaviske mærker, der ofte står i salonhylderne, og Ocean Mist er deres proteinshampoo. Den er vegansk og fri for parfume og efterlader håret stærkt og skinnende.</p>
<p>Du betaler mere end for de andre, men får et mærke med et rent design og en formel til dig, der gerne bruger lidt flere penge på badeværelset. 250 ml rækker langt, hvis du doserer sparsomt.</p>
<p>Vil du gå hele vejen, kan du følge op med balsam fra samme mærke.</p>
HTML,
			'good'    => [ 'Dig, der vil forkæle sit hår', 'Veganske og parfumefri produkter', 'Fine, flotte flasker i badet' ],
			'less'    => [ 'Dig, der leder efter den billigste shampoo' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den bedste shampoo</h2>
<p>Den bedste shampoo er den, der passer til dit hår og din hovedbund. Start med at tænke over, hvad du ofte bemærker: bliver håret hurtigt fedtet, føles længderne tørre, eller falder det fladt? Se hele udvalget i <a href="/haarpleje/">hårpleje</a> fra de butikker, vi samarbejder med.</p>
<h3>Vælg efter hårtype</h3>
<ul>
<li><b>Fint hår:</b> vælg en let formel, der ikke lægger en tung film på håret.</li>
<li><b>Tykt eller groft hår:</b> du kan bruge en mere næringsrig shampoo, især hvis længderne er tørre.</li>
<li><b>Fedtet hovedbund:</b> en rensende shampoo gør mest nytte ved rødderne.</li>
<li><b>Tørt eller slidt hår:</b> vælg en fugtgivende eller reparerende udgave, og brug balsam hver gang.</li>
<li><b>Farvet hår:</b> se efter shampoo lavet til farvet hår, så du passer på nuancen.</li>
<li><b>Krøllet hår:</b> mild og fugtgivende shampoo er ofte et godt udgangspunkt.</li>
</ul>
<h3>Sulfatfri, duftfri eller almindelig?</h3>
<p>Sulfatfri shampoo skummer mindre, men renser stadig. Den er et godt valg, hvis du har farvet hår og vil være skånsom. Duftfri shampoo er til dig, der foretrækker neutrale produkter. En almindelig shampoo med duft er helt fint, hvis du ikke har særlige ønsker.</p>
<h3>Sådan bruger du shampoo</h3>
<p>Vask håret grundigt igennem med lunkent vand først. Tag en mønt-stor mængde shampoo i hånden, og fordel den på hovedbunden. Massér med fingerspidserne, og lad skyllevandet rense længderne. Skyl godt ud, og følg op med balsam i længder og spidser.</p>
<h3>Hvor ofte skal du vaske hår?</h3>
<p>Det afhænger af dit hår. Fedtet hår har ofte brug for at blive vasket hyppigere end tørt eller krøllet hår. Mærk efter, hvordan håret har det, og juster derefter. Vil du forlænge tiden mellem vaskene, kan en <a href="/bedste-toershampoo/">tørshampoo</a> hjælpe.</p>
<h3>Husk balsam og kur</h3>
<p>Shampoo renser, men balsam og kur plejer. Har du slidt hår, så læs også vores guide til <a href="/bedste-balsam/">bedste balsam</a>, og få inspiration til ekstra pleje i <a href="/bedste-haarkur/">hårkur</a>.</p>
<h3>Små vaner, der gør forskel</h3>
<p>Brug ikke for varmt vand, for det kan tørre hår og hovedbund ud. Brug heller ikke mere shampoo end nødvendigt: en lille mængde giver nok skum. Skift af og til til en dybderensende shampoo, hvis dit hår føles belagt af stylingprodukter.</p>
HTML,
	'faq'      => [
		[ 'Hvilken shampoo er bedst til fedtet hår?', 'En rensende shampoo lavet til fedtet hår er bedst. Den renser hovedbunden grundigt, så rødderne holder sig friske længere. Brug den ved rødderne, og vælg en mildere balsam kun i længderne.' ],
		[ 'Hvilken shampoo er bedst til fint hår?', 'En let shampoo uden tunge olier er bedst til fint hår. Den fugter uden at tynge, så håret får mere løft. Undgå meget næringsrige formler, hvis dit hår hurtigt falder sammen.' ],
		[ 'Hvilken shampoo er bedst til tørt hår?', 'En fugtgivende eller reparerende shampoo er bedst til tørt hår. Kombinér den med balsam hver gang, og lad balsammen sidde et par minutter, før du skyller.' ],
		[ 'Hvor ofte skal man vaske hår?', 'Det afhænger af dit hår og din hverdag. Fedtet hår kræver ofte vask hver anden dag, mens tørt eller krøllet hår kan klare længere imellem. Mærk efter, og tilpas rutinen.' ],
		[ 'Er sulfatfri shampoo bedre?', 'Sulfatfri shampoo er mildere og skummer mindre, men ikke nødvendigvis bedre for alle. Den er et godt valg til farvet hår, mens almindelig shampoo er fin til de fleste andre.' ],
		[ 'Hvor meget shampoo skal jeg bruge?', 'Cirka en mønt-stor mængde er nok til de fleste. Har du langt eller tykt hår, kan du tage lidt mere. Mere shampoo giver ikke renere hår, kun mere skum.' ],
		[ 'Skal jeg skifte shampoo af og til?', 'Det behøver du ikke, hvis du er tilfreds. Mange bruger dog en dybderensende shampoo en gang imellem, hvis håret føles belagt af produkter. Skift, hvis dit hår ændrer sig.' ],
		[ 'Kan jeg bruge shampoo til hele familien?', 'Ja, en mild shampoo uden duft egner sig ofte til flere i husstanden. En stor flaske er økonomisk, men børn kan have brug for en shampoo lavet til børn.' ],
		[ 'Skal jeg bruge balsam hver gang?', 'Ja, de fleste har gavn af balsam efter hver hårvask. Shampoo renser, men balsam gør håret blødt og nemt at rede. Brug den i længder og spidser, ikke ved hovedbunden.' ],
		[ 'Hvad er forskellen på billig og dyr shampoo?', 'Prisen siger ikke alt. Dyre shampooer har ofte salonmærker og specielle formler, mens billige kan fungere fint i hverdagen. Vælg efter hårtype og dine ønsker, ikke kun prisen.' ],
	],
];
