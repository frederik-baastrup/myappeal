<?php
/**
 * Ny guide: bedste-fugtighedscreme. Artikelfoto: mangler (sættes bagefter).
 * Fakta om produkterne kommer kun fra produktdata (feed 24. nov. 2026).
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-fugtighedscreme',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'fugtighedscreme',
	'title'    => 'Bedste fugtighedscreme: Vores bud på de 5 bedste fugtighedscremer',
	'excerpt'  => 'Den rigtige fugtighedscreme afhænger af din hud. Her er vores bud på den bedste fugtighedscreme fra de butikker, vi samarbejder med, til tør, sensitiv og fedtet hud.',
	'more_cat' => '',
	'intro'    => <<<'HTML'
<p>Fugtighedscremen er hjertet i hudplejen. Uanset om din rutine er enkel eller består af mange trin, er det cremen, der låser fugten inde og gør huden blød og smidig. Men valget kan være svært: Nogle cremer er lette og matterende, andre er rige og nærende, og nogle er lavet til sart hud.</p>
<p>Her er vores bud på den bedste fugtighedscreme fra de butikker, vi samarbejder med. Vi har valgt fem cremer til forskellige hudtyper og prisniveauer. Nederst får du en guide til, hvordan du vælger efter hudtype, og hvad du bør kigge efter i indholdslisten.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '5060486262533',
			'price'   => 66,
			'name'    => 'Q+A Hyaluronic Acid Daily Moisturiser 75 ml',
			'role'    => 'Bedst til hverdagen',
			'reviews' => [],
			'verdict' => 'Fugtgivende ansigtscreme til alle hudtyper med hyaluronsyre og en stor tube på 75 ml.',
			'why'     => <<<'HTML'
<p>Q+A Hyaluronic Acid Daily Moisturiser er en fugtgivende ansigtscreme til alle hudtyper, der giver langvarig fugt. Formlen indeholder hyaluronsyre, som er kendt for at binde fugt i huden.</p>
<p>Med 75 ml får du en rummelig pakke til en fornuftig pris. Det er en nem hverdagscreme, som du kan bruge morgen og aften, og som er et godt sted at starte, hvis du ikke ved, hvilken hudtype du har.</p>
HTML,
			'good'    => [ 'Alle hudtyper', 'Daglig brug morgen og aften', 'Overkommelig pris' ],
			'less'    => [ 'Meget tør hud, der har brug for en rigere creme' ],
		],
		[
			'ean'     => '3337875597371',
			'price'   => 79,
			'name'    => 'CeraVe Moisturising Cream Dry to Very Dry Skin 50 ml',
			'role'    => 'Bedst til tør hud',
			'reviews' => [],
			'verdict' => 'Rig fugtighedscreme fra CeraVe til tør til meget tør hud.',
			'why'     => <<<'HTML'
<p>CeraVe Moisturising Cream er lavet til tør til meget tør hud. Den er en rigere type, som passer til dig, der oplever stram og skrøbelig hud, især om vinteren.</p>
<p>Størrelsen på 50 ml er nem at have med, og den findes også i større pakninger, hvis du synes om den. Brug den på ren hud morgen og aften.</p>
HTML,
			'good'    => [ 'Tør til meget tør hud', 'Vinter og kolde dage', 'Dig, der vil have en rig creme' ],
			'less'    => [ 'Fedtet hud, hvor en let gel er bedre' ],
		],
		[
			'ean'     => '3350900002626',
			'price'   => 146,
			'name'    => 'Embryolisse Mattifying Moisturizer 50 ml',
			'role'    => 'Bedst til fedtet og kombineret hud',
			'reviews' => [],
			'verdict' => 'Fugtgivende dag- og natcreme, der matterer glans.',
			'why'     => <<<'HTML'
<p>Embryolisse Mattifying Moisturizer er en fugtgivende dag- og natcreme, der matterer glans øjeblikkeligt og hele dagen. Det gør den til et godt valg til dig med fedtet eller kombineret hud.</p>
<p>En mat creme er også god under makeup, fordi den ikke skaber en fedtet film. Brug en lille mængde ad gangen.</p>
HTML,
			'good'    => [ 'Fedtet og kombineret hud', 'Under makeup', 'Dig, der vil undgå glans' ],
			'less'    => [ 'Meget tør hud, der trænger til en rigere creme' ],
		],
		[
			'ean'     => '3522930004400',
			'price'   => 140,
			'name'    => 'Caudalie Vinohydra Deep Hydration Moisturizer 60 ml',
			'role'    => 'Bedst til sensitiv hud',
			'reviews' => [],
			'verdict' => 'Rig ansigtscreme til sensitiv hud, der bekæmper tørhed og stramhed og gør huden blød og smidig.',
			'why'     => <<<'HTML'
<p>Caudalie Vinohydra Deep Hydration Moisturizer er en rig ansigtscreme, der er skabt til sensitiv hud. Den er lavet til at bekæmpe tørhed og stramhed og give en silkeblød og smidig hud.</p>
<p>Den er et godt valg, hvis din hud ofte føles stram, og du gerne vil have en creme, der føles som en rolig belønning efter dagens rutine.</p>
HTML,
			'good'    => [ 'Sensitiv og tør hud', 'Dig, der vil have en luksuriøs følelse', 'Stramhed efter rens' ],
			'less'    => [ 'Fedtet hud' ],
		],
		[
			'ean'     => '8809598457171',
			'price'   => 200,
			'name'    => 'Cosrx The Ceramide Skin Barrier Moisturizer 80 ml',
			'role'    => 'Bedst til hudbarrieren',
			'reviews' => [],
			'verdict' => 'Ansigtscreme med ceramider og hyaluronsyre, der støtter hudbarrieren og gør huden blød og smidig.',
			'why'     => <<<'HTML'
<p>Cosrx The Ceramide Skin Barrier Moisturizer kombinerer ceramider og hyaluronsyre og er lavet til at styrke hudbarrieren, mindske irritation og rødme.</p>
<p>Flasken på 80 ml er stor, og den passer til dig, der har sensitiv eller irriteret hud og vil have en enkel rolig rutine.</p>
HTML,
			'good'    => [ 'Sensitiv og rød hud', 'Dig, der kan lide koreansk hudpleje', 'Hudbarriere-rutinen' ],
			'less'    => [ 'Dig, der leder efter den billigste løsning' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den bedste fugtighedscreme</h2>
<p>Den bedste fugtighedscreme er den, der matcher din hud og føles behagelig, når du bruger den. Se flere muligheder i <a href="/hudpleje/">hudpleje</a> fra de butikker, vi samarbejder med.</p>
<h3>Vælg efter hudtype</h3>
<ul>
<li><b>Tør hud:</b> vælg en rigere creme med ceramider, glycerin eller hyaluronsyre.</li>
<li><b>Normal hud:</b> en let eller mellemrig creme, der giver fugt uden at føles tung.</li>
<li><b>Kombineret hud:</b> en let creme eller gel-creme, der ikke fedter i T-zonen.</li>
<li><b>Fedtet hud:</b> en mat eller oliefri formel.</li>
<li><b>Sensitiv hud:</b> vælg en parfumefri og enkel formel.</li>
</ul>
<h3>Ingredienser, du kan kigge efter</h3>
<ul>
<li><b>Hyaluronsyre:</b> binder fugt i huden.</li>
<li><b>Ceramider:</b> støtter hudens barriere.</li>
<li><b>Glycerin:</b> en klassisk fugtgiver.</li>
</ul>
<h3>Dag- og natcreme</h3>
<p>Mange cremer kan bruges både dag og nat. Vælger du en creme uden solfaktor, så husk en <a href="/solcreme/">solcreme</a> om dagen.</p>
<h3>Sådan bruger du fugtighedscreme</h3>
<p>Brug cremen på ren hud efter tonic og serum. En ærtestor mængde rækker til ansigt og hals. Masser let ind, og lad den trække ind, før du lægger makeup.</p>
<h3>Hvor ofte skal du skifte creme?</h3>
<p>Huden ændrer sig med årstiden. Mange har brug for en rigere creme om vinteren og en lettere om sommeren. Har du lyst til at pleje mere målrettet, kan du supplere med et <a href="/hudpleje/">serum</a> før cremen.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste fugtighedscreme til tør hud?', 'Vælg en rig creme med ceramider, glycerin eller hyaluronsyre. Cremer, der er lavet til tør til meget tør hud, er et godt sted at starte.' ],
		[ 'Hvilken fugtighedscreme er bedst til fedtet hud?', 'En let, mat eller oliefri creme er som regel det bedste valg til fedtet hud. Fedtet hud har stadig brug for fugt.' ],
		[ 'Skal man bruge fugtighedscreme om morgenen og aftenen?', 'Ja, de fleste har gavn af at bruge fugtighedscreme både morgen og aften. Husk solcreme om dagen.' ],
		[ 'Kan man bruge samme fugtighedscreme dag og nat?', 'Ja, mange cremer er lavet til både dag og nat. Vil du have mere pleje om natten, kan du vælge en rigere natcreme.' ],
		[ 'Hvor meget fugtighedscreme skal man bruge?', 'En ærtestor mængde er nok til ansigt og hals. Bruger du for meget, kan huden føles tung.' ],
		[ 'Hvad er forskellen på fugtighedscreme og dagcreme?', 'En fugtighedscreme giver fugt, mens en dagcreme også kan indeholde solfaktor eller andet. I praksis overlapper de, og navnene bruges i flæng.' ],
		[ 'Hvad skal jeg kigge efter i en fugtighedscreme?', 'Hyaluronsyre, ceramider og glycerin er gode fugtgivere. Har du sensitiv hud, så vælg en parfumefri formel.' ],
		[ 'Kan man bruge fugtighedscreme på fedtet hud?', 'Ja, og det anbefales. Vælg en let formel, der ikke føles tung.' ],
		[ 'Skal jeg bruge fugtighedscreme under makeup?', 'Ja, en fugtighedscreme under makeup gør huden jævn og blød. Lad den trække ind i et par minutter, før du lægger foundation.' ],
	],
];
