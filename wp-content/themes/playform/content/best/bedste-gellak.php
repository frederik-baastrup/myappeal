<?php
/**
 * Ny guide: bedste gellak. Artikelfoto mangler (Pexels, ligger i assets/img/articles/bedste-gellak.jpg).
 * Fakta om produkterne kommer kun fra produktdata (feed 30. nov. 2026). Ingen egen produktomtale.
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-gellak',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'gellak',
	'title'    => 'Bedste gellak: Vores bud på de 5 bedste gellakker og startsæt til hjemmebrug',
	'excerpt'  => 'Gellak giver skinnende negle, der holder i over en uge. Her er vores bud på den bedste gellak fra de butikker, vi samarbejder med – fra 3-i-1-lak til startsæt og topcoat.',
	'more_cat' => 'gellak',
	'intro'    => <<<'HTML'
<p>Gellak er til dig, der gerne vil have negle, som ser nylakerede ud i flere dage uden at skulle tænke på dem. Lakken hærder i en lampe, og derfor sidder den fast uden at smitte af, afskalle eller sætte aftryk, mens du pakker indkøbsposer eller taster på telefonen.</p>
<p>Herunder finder du vores bud på den bedste gellak til hjemmebrug fra de butikker, vi samarbejder med: en 3-i-1-lak, to fyldige flasker til prisen, et komplet sæt til dig, der starter fra bunden, og en topcoat, der giver glansen. Nederst gennemgår vi, hvad du skal have i skabet, og hvordan du får gellaken til at sidde pænt.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '3770004692323',
			'price'   => 104,
			'name'    => 'Le Mini Macaron Gel Polish Peach',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'En 3-i-1 gellak, der er farve, topcoat og basecoat i samme flaske, og som hærder på 30 sekunder.',
			'why'     => <<<'HTML'
<p>Det, der gør Le Mini Macaron nem at holde af, er 3-i-1-formlen. Farven, topcoaten og basecoaten er samlet i én flaske, så du slipper for at købe og holde styr på tre forskellige produkter. Det passer godt til dig, der gerne vil i gang uden en lang indkøbsliste.</p>
<p>Lakken hærder under en LED-lampe på omkring 30 sekunder pr. lag og får en blank finish. Den er parabenfri og beskrives som afskalningsfri med en holdbarhed på 7–10 dage. Farven her er en fersken, men mærket fås i mange nuancer, så du kan finde din egen.</p>
HTML,
			'good'    => [ 'Dig, der vil have få produkter', 'Hurtig hærdetid', 'Begyndere, der vil have en nem løsning' ],
			'less'    => [ 'Dig, der vil have den billigste flaske pr. ml' ],
		],
		[
			'ean'     => '5744007580008',
			'price'   => 62,
			'name'    => 'Nailura Gel Polish 01 – White',
			'role'    => 'Mest for pengene',
			'reviews' => [],
			'verdict' => 'UV/LED-hærdende gellak i en klassisk, dækkende hvid til en lav pris.',
			'why'     => <<<'HTML'
<p>Nailura Gel Polish hærder under både UV- og LED-lampe, så den passer til de fleste lamper, du kan købe til hjemmebrug. Hvid 01 er en klassisk, dækkende hvid med ren og skarp pigmentering, og den giver en jævn finish.</p>
<p>Hvid er en nyttig farve at have i skabet. Du kan bruge den alene til et rent look, som grundlag til et fransk udtryk eller til at lave nail art på. Flasken er på 10 ml, og prisen er en af de laveste blandt gellakkerne her.</p>
HTML,
			'good'    => [ 'Lavt budget', 'Fransk manicure og nail art', 'Både UV- og LED-lampe' ],
			'less'    => [ 'Dig, der vil have en 3-i-1-lak uden separat topcoat' ],
		],
		[
			'ean'     => '3770007896032',
			'price'   => 263,
			'name'    => 'Le Mini Macaron Manicure Kit Rose Gold',
			'role'    => 'Bedst som startsæt',
			'reviews' => [],
			'verdict' => 'Et manicuresæt med 3-i-1-gellak, som du bruger sammen med en LED-lampe, og som holder op til 10 dage.',
			'why'     => <<<'HTML'
<p>Et sæt er en god vej ind i gellak, fordi du får de ting, der hører sammen, i samme pakke. Le Mini Macaron Manicure Kit er bygget op om 3-i-1-formlen med basecoat, farve og topcoat, og holdbarheden er op til 10 dage.</p>
<p>Husk, at gellak skal hærdes i en LED-lampe. Sættet bruges sammen med lampen, så tjek, at du har en, før du går i gang. Prisen er højere end for en enkelt flaske, men så får du også mere med hjem på én gang.</p>
HTML,
			'good'    => [ 'Dig, der starter fra bunden', 'Gaveidé til en veninde', 'Alt i én pakke' ],
			'less'    => [ 'Dig, der allerede har lak og lampe og bare mangler en farve' ],
		],
		[
			'ean'     => '5712568003410',
			'eans'    => [ '5712568003403', '5712568003328', '5712568003335', '5712568003366', '5712568003380', '5712568003304', '5712568003229', '5712568003069' ],
			'price'   => 69,
			'name'    => 'Nailfreak Gel Polish – 15 ml',
			'role'    => 'Stor flaske',
			'reviews' => [],
			'verdict' => 'En gellak i en stor flaske på 15 ml, så den rækker til mange manicurer.',
			'why'     => <<<'HTML'
<p>Nailfreak Gel Polish kommer i en flaske på 15 ml, som er større end de fleste. Det er en fordel, hvis du lakerer ofte, eller hvis du vælger en farve, du ved, du kommer til at bruge meget. Serien findes i flere nuancer, så du kan vælge en, der passer til din stil.</p>
<p>Som alle gellakker skal den hærdes i en lampe mellem hvert lag, og du skal bruge base- og topcoat til den. Regn derfor med at købe de to ting separat, hvis du ikke allerede har dem.</p>
HTML,
			'good'    => [ 'Dem, der lakerer tit', 'Flere nuancer i samme serie', 'Mere lak for pengene' ],
			'less'    => [ 'Dig, der vil have base, farve og top i samme flaske' ],
		],
		[
			'ean'     => '5744007584846',
			'price'   => 62,
			'name'    => 'Nailura Top Coat UV – 10 ml',
			'role'    => 'Til finishen',
			'reviews' => [],
			'verdict' => 'UV/LED-hærdende topcoat med klæbrigt lag, der forsegler gellakken og giver en skinnende finish.',
			'why'     => <<<'HTML'
<p>Topcoaten er det sidste lag, og den er det, der afgør, hvor blank manicuren bliver, og hvor længe den holder. Nailura Top Coat UV er en UV/LED-hærdende topcoat, der forsegler gellakken og efterlader en intens og holdbar glans.</p>
<p>Den har et klæbrigt lag, som du fjerner med en fnugfri serviet og lakfjerner, hvis du vil have en glat overflade.</p>
HTML,
			'good'    => [ 'Dig, der bruger gellak uden indbygget topcoat', 'Ekstra glans og forsegling' ],
			'less'    => [ 'Dig, der allerede har en 3-i-1-lak' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den bedste gellak</h2>
<p>Den bedste gellak er den, der passer til din lampe, dit niveau og din hverdag. Her er de ting, der gør forskellen. Du kan se flere muligheder under <a href="/negle/">negle</a> hos de butikker, vi samarbejder med.</p>
<h3>Hvad er gellak, og hvad skal du bruge?</h3>
<p>Gellak er en lak, der hærder i en UV- eller LED-lampe i stedet for at lufttørre. Det giver en blank, holdbar overflade, der som regel holder en til to uger. Du skal bruge en lampe, en basecoat, selve farven og en topcoat. Med en 3-i-1-lak er de tre lag samlet i én flaske, og så mangler du kun lampen.</p>
<h3>UV eller LED?</h3>
<p>LED-lamper hærder hurtigt, ofte på 30–60 sekunder pr. lag. UV-lamper bruger lidt længere tid. Nogle gellakker, som Nailura, er lavet til begge typer, mens andre kræver LED. Tjek altid, hvad der står på flasken, og at lampen passer til lakken.</p>
<h3>Sådan lakerer du i fire trin</h3>
<ul>
<li><b>Forbered neglene:</b> skub neglebåndet tilbage, fil let og tør efter, så lakken kan få fat.</li>
<li><b>Tynde lag:</b> pensl meget tyndt, og hærd hvert lag i lampen. To tynde lag holder bedre end ét tykt.</li>
<li><b>Luk kanten:</b> før penslen hen over neglespidsen, så kanten forsegles.</li>
<li><b>Topcoat til sidst:</b> hærd, og tør det klæbrige lag af, hvis din topcoat efterlader et.</li>
</ul>
<h3>Sådan fjerner du gellak skånsomt</h3>
<p>Riv eller pil aldrig gellak af, for så følger der ofte et lag af selve neglen med. Fil det yderste lag let, læg vat med remover på neglen, pak den ind, og lad den virke, til lakken løsner sig. Smør neglebånd og negle med olie bagefter. Mange removere indeholder acetone, så brug dem i et rum med åbent vindue.</p>
<h3>Hvad koster det at komme i gang?</h3>
<p>Selve lakken er billig i forhold til et salonbesøg, men lampen er den største engangsudgift. Starter du fra bunden, giver et sæt overblik, fordi du får de nødvendige produkter i samme pakke. Har du allerede lampen, kan du vælge enkeltflasker og bygge samlingen op i dit eget tempo.</p>
HTML,
	'faq'      => [
		[ 'Hvad er gellak?', 'Gellak er en neglelak, der hærder i en UV- eller LED-lampe i stedet for at tørre i luften. Det giver en blank og slidstærk overflade, der holder længere end almindelig neglelak.' ],
		[ 'Hvor længe holder gellak?', 'Det varierer fra produkt til produkt. Le Mini Macaron nævner 7–10 dage, og mange gellakker holder omkring to uger, hvis de er lagt rigtigt på. Neglenes vækst og din hverdag spiller også ind.' ],
		[ 'Skal man bruge en lampe til gellak?', 'Ja, gellak hærder kun i en UV- eller LED-lampe. Uden lampe forbliver lakken våd og klistret, så lampen er en nødvendig del af udstyret.' ],
		[ 'Kan jeg bruge gellak fra ét mærke i en lampe fra et andet?', 'Som regel ja, hvis lampen har den rigtige type lys. Tjek, om lakken kræver LED eller kan hærdes i både UV og LED, og følg hærdetiden på flasken.' ],
		[ 'Skal jeg bruge base- og topcoat til gellak?', 'Ja, med mindre du har en 3-i-1-gellak, hvor de to lag er indbygget. Basecoaten hjælper lakken med at sidde fast, og topcoaten forsegler og giver glans.' ],
		[ 'Hvordan fjerner jeg gellak uden at ødelægge neglene?', 'Fil det yderste lag let, læg vat med remover på neglen, og pak den ind, mens lakken løsner sig. Pil ikke lakken af med fingrene, for det kan tage et lag af neglen med.' ],
		[ 'Hvad er forskellen på gellak og almindelig neglelak?', 'Almindelig neglelak lufttørrer og holder som regel nogle få dage. Gellak hærder i lampe og er mere slidstærk, men kræver lampe, lag for lag og en remover til at fjerne den.' ],
		[ 'Er et startsæt eller enkeltflasker bedst?', 'Et startsæt er nemmest, hvis du starter fra bunden, fordi det samler de nødvendige produkter. Har du allerede lampe og basics, er enkeltflasker billigere og lader dig vælge farver frit.' ],
		[ 'Hvorfor afskaller min gellak?', 'Det skyldes ofte fugt eller fedt på neglen, for tykke lag eller en kant, der ikke er forseglet. Fil neglen let, tør den af, og tag tynde lag, så lakken får bedre fæste.' ],
	],
];
