<?php
/**
 * Ny guide: bedste-balsam. Artikelfoto mangler (tilføjes som assets/img/articles/bedste-balsam.jpg).
 * Fakta om produkterne kommer kun fra produktdata (feed 30. nov. 2026).
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-balsam',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'balsam',
	'title'    => 'Bedste balsam: Vores bud på de 5 bedste balsamer',
	'excerpt'  => 'Tørt, fint, langt eller farvet hår – balsam gør håret blødt og nemt at rede. Her er vores bud på den bedste balsam fra de butikker, vi samarbejder med.',
	'more_cat' => '',
	'intro'    => <<<'HTML'
<p>Balsam er det skridt i hårvasken, der gør forskellen mellem strithår og bløde længder. Efter shampoo er hårets overflade ofte ru, og en god balsam glatter den, så håret bliver nemt at rede og får mere glans. Men en balsam, der er rigtig god til tørt hår, kan tynge fint hår helt ned.</p>
<p>Her er vores bud på den bedste balsam fra de butikker, vi samarbejder med. Vi har valgt fem, der dækker de mest almindelige behov: tørt hår, langt hår, fint hår, meget tørt og stresset hår samt farvet brunt hår. Længere nede forklarer vi forskellen på balsam, kur og leave-in, og hvordan du bruger balsam, så du får mest ud af den.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '3600542318334',
			'price'   => 40,
			'name'    => 'Garnier Fructis Hair Food Banana Balsam 350 ml',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'Stor, dybdenærende balsam med bananekstrakt til hår, der trænger til ekstra pleje.',
			'why'     => <<<'HTML'
<p>Garnier Fructis Hair Food Banana er beskrevet som en dybdenærende balsam, der mætter hår, som trænger til ekstra pleje. Formlen er beriget med bananekstrakt og har 98 procent naturlige ingredienser.</p>
<p>Flasken er på 350 ml og koster meget lidt, så du kan være gavmild og lade balsammen sidde i længderne, uden at det kniber på økonomien. Det gør den til vores valg til dig, der vil have mest muligt for pengene.</p>
<p>Brug den efter hver hårvask, og lad den virke et par minutter, før du skyller ud.</p>
HTML,
			'good'    => [ 'Tørt hår, der trænger til pleje', 'Dig, der vil have en stor flaske til en lav pris', 'Hele familien' ],
			'less'    => [ 'Fint hår, der hurtigt bliver fladt' ],
		],
		[
			'ean'     => '7332531118286',
			'price'   => 24,
			'name'    => 'Schwarzkopf Gliss Supreme Length Balsam 200 ml',
			'role'    => 'Bedst til langt hår',
			'reviews' => [],
			'verdict' => 'Balsam lavet til langt hår, der let bliver tørt eller slidt, med et biotinkompleks i formlen.',
			'why'     => <<<'HTML'
<p>Jo længere håret bliver, jo mere slid har spidserne været udsat for. Gliss Supreme Length er en balsam, der er udviklet specielt til langt hår, som hurtigt bliver tørt eller skadet, og formlen indeholder et biotinkompleks.</p>
<p>Den skal især bruges i længderne og spidserne, hvor håret har mest brug for pleje, og hvor filtre typisk opstår. Flasken er på 200 ml, og prisen er blandt de laveste i guiden, så den er nem at have stående i badet til hver hårvask.</p>
<p>Fordel balsammen fra ørerne og ned, og red håret igennem med en bred kam, mens den sidder i. Så går udredningen lettere, og du river mindre i håret.</p>
HTML,
			'good'    => [ 'Langt hår', 'Tørre og slidte spidser', 'Dig, der gror håret ud' ],
			'less'    => [ 'Meget kort hår med lidt behov for udredning' ],
		],
		[
			'ean'     => '3574661681719',
			'price'   => 100,
			'name'    => 'OGX Lightweight Conditioner 385 ml',
			'role'    => 'Bedst til fint hår',
			'reviews' => [],
			'verdict' => 'Let balsam med arganolie og vitamin B5, der fugter fint hår uden at tynge hårstråene.',
			'why'     => <<<'HTML'
<p>Fint hår er ofte hurtigt tungt og fladt, hvis balsammen er for fed. OGX Lightweight er en letvægtsblanding med arganolie og vitamin B5, der fugter fint hår uden at tynge hårstråene ned.</p>
<p>Flasken er stor med 385 ml, og du får et produkt, der passer til daglig brug. Det er en god balsam, hvis du vasker hår ofte og vil have blødhed uden at miste volumen.</p>
<p>Passer med fordel sammen med OGX Lightweight Shampoo, hvis du vil have en serie, der er lavet til at spille sammen.</p>
HTML,
			'good'    => [ 'Fint og tyndt hår', 'Dig, der vil bevare volumen', 'Hyppig hårvask' ],
			'less'    => [ 'Meget tørt og grovt hår, der har brug for en tung formel' ],
		],
		[
			'ean'     => '4064666585567',
			'price'   => 170,
			'name'    => 'Wella Professionals Invigo Nutri Enrich Conditioner Dry Hair 200 ml',
			'role'    => 'Til tørt og stresset hår',
			'reviews' => [],
			'verdict' => 'Giver tørt eller stresset hår fornyet blødhed og næring med gojibær.',
			'why'     => <<<'HTML'
<p>Nutri Enrich er en balsam til tørt eller stresset hår. Den tilfører intens fugt med gojibær, så håret efterlades blødt og glansfuldt.</p>
<p>Det er en salonformel i den dyrere ende, men 200 ml rækker, hvis du doserer fornuftigt. Passer til dig, der har varmestylet, farvet eller i øvrigt belastet håret, og som vil have noget kraftigere end hverdagsbalsammen.</p>
<p>Har du en matchende shampoo fra samme serie, kan du bruge dem sammen, men du kan også sagtens kombinere med en shampoo, du allerede kan lide.</p>
HTML,
			'good'    => [ 'Tørt og stresset hår', 'Varmestylet hår', 'Dig, der vil have en salonformel' ],
			'less'    => [ 'Fint hår, der hurtigt føles tungt' ],
		],
		[
			'ean'     => '5037156298987',
			'price'   => 105,
			'name'    => 'John Frieda Brilliant Brunette Colour Protecting Conditioner 250 ml',
			'role'    => 'Til farvet brunt hår',
			'reviews' => [],
			'verdict' => 'Fugtgivende balsam, der beskytter og plejer farvet brunt hår.',
			'why'     => <<<'HTML'
<p>Er dit hår farvet i en brun nuance, er Brilliant Brunette lavet til dig. Den er en fugtgivende balsam, der beskytter og plejer farvet brunt hår.</p>
<p>Brunt hår kan ofte få en flad tone med tiden, og en balsam, der er tænkt til netop brunt hår, hjælper med at holde nuancen pæn. Du får 250 ml, og prisen er middel.</p>
<p>Kombinér med Brilliant Brunette Shampoo fra samme serie, hvis du vil have en komplet rutine.</p>
HTML,
			'good'    => [ 'Farvet brunt hår', 'Dig, der vil beskytte sin farve', 'Hår, der trænger til fugt' ],
			'less'    => [ 'Lyst eller blondt hår, hvor en toningsbalsam er mere relevant' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den bedste balsam</h2>
<p>Den bedste balsam passer til din hårtype og dit behov. Se flere muligheder i <a href="/haarpleje/">hårpleje</a> fra de butikker, vi samarbejder med.</p>
<h3>Hvad gør balsam?</h3>
<p>Balsam lukker hårets overflade efter shampoo, gør det glattere og nemmere at rede igennem og giver mere glans. Den bruges hver gang du vasker hår og er mildere og lettere end en kur.</p>
<h3>Vælg efter hårtype</h3>
<ul>
<li><b>Fint hår:</b> vælg en let balsam, og brug den kun i længder og spidser.</li>
<li><b>Tykt eller groft hår:</b> du kan bruge en mere næringsrig balsam.</li>
<li><b>Tørt hår:</b> vælg en fugtgivende eller nærende udgave.</li>
<li><b>Farvet hår:</b> se efter balsam, der beskytter farven.</li>
<li><b>Krøllet hår:</b> vælg en tung, fugtgivende balsam, og brug rigeligt.</li>
<li><b>Langt hår:</b> en balsam, der hjælper med udredning, er guld værd.</li>
</ul>
<h3>Balsam, kur og leave-in</h3>
<p>Balsam skyller du ud efter få minutter, og du bruger den ved hver vask. En kur er kraftigere og bruges ugentligt eller hver anden uge. Leave-in bliver siddende i håret og giver ekstra pleje og beskyttelse. Læs mere i vores guides til <a href="/bedste-haarkur/">hårkur</a> og <a href="/bedste-leave-in-balsam/">leave-in balsam</a>.</p>
<h3>Sådan bruger du balsam</h3>
<p>Tryk vandet ud af håret efter shampoo. Fordel balsam fra ørerne og ned i længder og spidser. Lad den sidde i to til tre minutter, og redt eventuelt igennem med en bred kam. Skyl grundigt med lunkent vand.</p>
<h3>Undgå balsam på hovedbunden</h3>
<p>Er dit hår fint eller hurtigt fedtet, så hold balsammen væk fra hovedbunden. Brug den kun fra ørerne og ned, så rødderne ikke bliver tunge.</p>
<h3>Hvor meget skal du bruge?</h3>
<p>En mønt-stor mængde er nok til kort og fint hår. Har du langt eller tykt hår, kan du tage en større mængde. Mere er ikke altid bedre, fordi for meget kan efterlade håret tungt.</p>
HTML,
	'faq'      => [
		[ 'Hvad er forskellen på balsam og hårkur?', 'Balsam bruger du ved hver hårvask, og den er let og hurtigt virkende. En hårkur er kraftigere og bruges sjældnere, typisk en gang om ugen eller hver anden uge.' ],
		[ 'Skal jeg bruge balsam hver gang jeg vasker hår?', 'Ja, de fleste har gavn af balsam efter hver vask. Fint hår kan klare sig med en let balsam i spidserne, mens tørt hår gerne må bruge mere.' ],
		[ 'Hvor skal jeg putte balsam?', 'Fordel balsam fra ørerne og ned i længder og spidser. Hold den væk fra hovedbunden, især hvis dit hår hurtigt bliver fedtet.' ],
		[ 'Hvor længe skal balsam sidde i håret?', 'To til tre minutter er nok til de fleste. Følg anvisningen på flasken, og lad den gerne sidde lidt længere, hvis dit hår er meget tørt.' ],
		[ 'Hvilken balsam er bedst til fint hår?', 'En let balsam uden tunge olier er bedst til fint hår. Den giver blødhed uden at tynge, så håret bevarer sit løft. Brug den kun i spidserne.' ],
		[ 'Hvilken balsam er bedst til tørt hår?', 'En fugtgivende eller nærende balsam er bedst til tørt hår. Se efter formler med olier eller smør, og lad den sidde et par minutter, før du skyller.' ],
		[ 'Kan jeg bruge balsam uden shampoo?', 'Ja, nogle bruger kun balsam til at vaske håret, især krøllet eller meget tørt hår. Det kaldes co-washing og passer ikke til alle. Fedtet hår kan have brug for shampoo.' ],
		[ 'Skal balsam skylles ud?', 'Ja, almindelig balsam skylles ud efter få minutter. Leave-in balsam skal ikke skylles ud, men bliver siddende i håret.' ],
		[ 'Gør balsam håret fedtet?', 'For meget balsam eller en for tung formel kan gøre håret fedtet og fladt. Brug en let balsam, og hold den væk fra hovedbunden.' ],
		[ 'Skal shampoo og balsam være fra samme mærke?', 'Nej, men det kan være nemt, fordi serier ofte er lavet til at spille sammen. Det vigtigste er, at begge passer til din hårtype.' ],
	],
];
