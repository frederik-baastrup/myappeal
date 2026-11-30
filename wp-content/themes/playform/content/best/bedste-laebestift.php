<?php
/**
 * Ny guide: bedste-laebestift. Artikelfoto: mangler (Pexels, fri licens) – læg bedste-laebestift.jpg i assets/img/articles/.
 * Fakta om produkterne kommer kun fra produktdata (feed 30. nov. 2026).
 */
defined( 'ABSPATH' ) || exit;

return [
	'slug'     => 'bedste-laebestift',
	'date'     => '2026-11-30 10:00:00',
	'keyword'  => 'læbestift',
	'title'    => 'Bedste læbestift: Vores bud på de 5 bedste læbestifter',
	'excerpt'  => 'Mat, cremet, plejende eller langtidsholdbar? Her er vores bud på den bedste læbestift fra de butikker, vi samarbejder med – fra billig klassiker til flydende, langtidsholdbar mat.',
	'more_cat' => '',
	'intro'    => <<<'HTML'
<p>En læbestift kan gøre hele forskellen på et makeuplook. Den rigtige farve og finish får dig til at se samlet ud på få sekunder, mens den forkerte kan føles tør, klistret eller forsvinde efter første kop kaffe.</p>
<p>Her er vores bud på den bedste læbestift fra de butikker, vi samarbejder med. Vi har valgt fem forskellige finish og prisniveauer: en billig klassiker, en fløjlsblød mat, en flydende og langtidsholdbar, en cremet satin og en plejende stift. Alle fem findes i flere farver, så du kan vælge den nuance, der klæder dig. Nederst får du råd til at vælge farve efter hudtone og finish.</p>
HTML,
	'picks'    => [
		[
			'ean'     => '3600521114629',
			'eans'    => [ '3600521114629', '3054080009061', '3600523801954', '3600523801930', '3600523801794', '3600521114636', '3600521342015', '3600521459201', '3600521796221', '3054080055846', '3600520032276', '3600521966402', '3600520277363', '3600522851288' ],
			'price'   => 91,
			'name'    => 'L\'Oréal Paris Color Riche Satin Lipstick',
			'role'    => 'Bedst samlet',
			'reviews' => [],
			'verdict' => 'Fløjlsblød og fugtgivende læbestift med pigmenteret farve, i 14 forskellige nuancer.',
			'why'     => <<<'HTML'
<p>L'Oréal Paris Color Riche Satin er en fløjlsblød, fugtgivende læbestift med en smuk, pigmenteret farve. Den findes i 14 forskellige nuancer, blandt andet nude, røde og bærfarvede toner, så der er noget til de fleste hudtoner og anledninger.</p>
<p>Den cremede satinfinish giver en blød glans, som er rar på læberne i hverdagen. Det er en klassisk læbestift, som mange kender, og den passer godt til dig, der vil have en nem, pæn og alsidig løsning.</p>
HTML,
			'good'    => [ 'Hverdagsmakeup og kontor', 'Alle, der vil have mange farver at vælge imellem', 'Dem, der vil have en cremet, behagelig finish' ],
			'less'    => [ 'Dig, der vil have en helt mat finish' ],
		],
		[
			'ean'     => '3600531411107',
			'eans'    => [ '3600531411107', '3600531469481', '3600531469498', '3600531411114' ],
			'price'   => 73,
			'name'    => 'Maybelline SuperStay Matte Ink Liquid Lipstick 5 ml',
			'role'    => 'Langtidsholdbar',
			'reviews' => [],
			'verdict' => 'Flydende, mat læbestift med lang holdbarhed og højpigmenteret farve med fuld dækning.',
			'why'     => <<<'HTML'
<p>Maybelline SuperStay Matte Ink er en flydende, mat læbestift med lang holdbarhed. Formlen er højpigmenteret og giver fuld dækning, så farven står tydeligt, også når dagen er lang.</p>
<p>Den er et godt valg til fester, fotografering og dage, hvor du ikke vil nå at rette til hele tiden.</p>
HTML,
			'good'    => [ 'Lange dage og fester', 'Dem, der vil have fuld dækning', 'Mat finish med tydelig farve' ],
			'less'    => [ 'Dig, der foretrækker en blød, fugtgivende fornemmelse' ],
		],
		[
			'ean'     => '5711914099244',
			'eans'    => [ '5711914099244', '5701278672245', '5711914064228', '5701278671880' ],
			'price'   => 77,
			'name'    => 'GOSH Copenhagen Velvet Touch Lipstick',
			'role'    => 'Fløjlsblød klassiker',
			'reviews' => [],
			'verdict' => 'Klassisk læbestift med blød, cremet tekstur og intens farve fra et dansk mærke.',
			'why'     => <<<'HTML'
<p>GOSH Copenhagen Velvet Touch er en fløjlsblød læbestift med intens farve. Stiften er formuleret med en blød og cremet tekstur, og den passer til dig, der er på jagt efter en helt klassisk læbestift i en flot farve.</p>
<p>GOSH er et dansk mærke, og Velvet Touch findes i en række nuancer, fra matte toner til nude og dybere farver. Prisen ligger i midten, og du får en stift, der er nem at påføre direkte fra stiften.</p>
HTML,
			'good'    => [ 'Klassisk stift direkte fra stiften', 'Dem, der vil have et dansk mærke', 'Intens farve med blød tekstur' ],
			'less'    => [ 'Dig, der vil have en flydende formel' ],
		],
		[
			'ean'     => '5713584004436',
			'eans'    => [ '5713584004436', '5713584004443', '5713584004450', '5713584004467', '5713584004474', '5713584004481', '5713584004498', '5713584004504', '5713584004511', '5713584004528' ],
			'price'   => 82,
			'name'    => 'Sandstone Intense Care Lipstick',
			'role'    => 'Plejende finish',
			'reviews' => [],
			'verdict' => 'Fugtgivende læbestift med plejende ingredienser, cremet formulering og let, behagelig følelse på læberne.',
			'why'     => <<<'HTML'
<p>Sandstone Intense Care Lipstick kombinerer intens farve med nærende pleje og en let, behagelig følelse på læberne. Den cremede formulering er fugtgivende og indeholder plejende ingredienser.</p>
<p>Stiften findes i mange farver, fra nøgne og naturlige toner til dybere nuancer. Den passer til dig, der ofte oplever tørre læber, og som vil have en stift, der føles blød hele dagen.</p>
HTML,
			'good'    => [ 'Tørre læber og dagligt brug', 'Dem, der vil have fugtgivende pleje', 'Naturlige og nøgne farver' ],
			'less'    => [ 'Dig, der vil have en helt mat, langtidsholdbar farve' ],
		],
		[
			'ean'     => '0077802117267',
			'eans'    => [ '0077802117267', '0077802117489', '0077802117397', '0077802117380', '0077802117458', '0077802117250', '0077802117335', '0077802117359', '0077802117328' ],
			'price'   => 36,
			'name'    => 'Wet N Wild Megalast Lip Stick',
			'role'    => 'Billigste valg',
			'reviews' => [],
			'verdict' => 'Billig læbestift med mange farver – et godt sted at starte, hvis du vil prøve forskellige nuancer.',
			'why'     => <<<'HTML'
<p>Wet N Wild Megalast Lip Stick er en klassisk læbestift i mange farver til en lav pris. Det er det billigste valg på listen og gør det nemt at eksperimentere med røde, bærfarvede og nøgne nuancer.</p>
<p>Med så lav en pris kan du prøve flere farver, uden at det bliver dyrt. Den er et godt valg til dig, der vil prøve nye farver, eller til tasken, hvis du ikke vil bekymre dig om at miste den.</p>
HTML,
			'good'    => [ 'Små budgetter', 'Dem, der vil prøve flere farver', 'Ekstra stift i tasken' ],
			'less'    => [ 'Dig, der vil have en plejende eller meget langtidsholdbar formel' ],
		],
	],
	'guide'    => <<<'HTML'
<h2>Sådan vælger du den bedste læbestift</h2>
<p>Den bedste læbestift er den, der klæder dig og føles behagelig på læberne. Tænk på finish, farve og hvor længe den skal holde. Se flere muligheder i <a href="/makeup/">makeup</a> fra de butikker, vi samarbejder med.</p>
<h3>Vælg finish</h3>
<ul>
<li><b>Mat:</b> flot og intens, men kan føles tørrere. God til fester og fotos.</li>
<li><b>Cremet eller satin:</b> blød og behagelig, med let glans. Passer til hverdag og tørre læber.</li>
<li><b>Flydende og langtidsholdbar:</b> sidder længe og flytter sig ikke, men kan føles mere stram.</li>
<li><b>Plejende:</b> fugtgivende og let, ofte med sheer eller semi-sheer farve.</li>
</ul>
<h3>Vælg farve efter hudtone</h3>
<p>Har du en lys hud med kølige undertoner, klæder rosa, bær og blålige røde ofte dig. Har du varme undertoner, kan koral, ferskenfarvet og orangerøde nuancer flatere. Til dybere hudtoner fungerer både dybe bær, brune nuancer og klare røde godt, mens lyse nude kan virke kridhvide. En ægte rød findes i versioner til alle hudtoner.</p>
<h3>Sådan påfører du læbestift</h3>
<p>Start med at udjævne læberne, så farven ikke sætter sig i tørre pletter. Påfør stiften direkte fra midten og ud mod hjørnerne, eller brug en lille pensel til præcise konturer. Duppe med et papirsnæsetørklæde for at fjerne overskydende produkt, og gentag for ekstra holdbarhed.</p>
<h3>Kombinér med anden makeup</h3>
<p>Læberne vil stå mere tydeligt, hvis resten af ansigtet er afdæmpet. Jævn huden ud med en <a href="/bedste-foundation/">foundation</a> og en <a href="/bedste-concealer/">concealer</a>, og afslut med <a href="/bedste-mascara/">mascara</a>, så får du et fuldendt look.</p>
HTML,
	'faq'      => [
		[ 'Hvad er den bedste læbestift?', 'Den bedste læbestift afhænger af, hvad du vil have: L\'Oréal Paris Color Riche Satin er et alsidigt valg, mens Maybelline SuperStay Matte Ink er til dig, der vil have noget langtidsholdbart.' ],
		[ 'Hvordan får jeg læbestift til at holde længere?', 'Påfør et tyndt lag, duppe med papir, og gentag. Flydende, matte læbestifter som Maybelline SuperStay Matte Ink er beskrevet til lang holdbarhed.' ],
		[ 'Hvilken læbestiftfarve passer til min hudtone?', 'Kølige undertoner klædes ofte af rosa og bær, mens varme undertoner klædes af koral og ferskenfarvet. En klassisk rød findes i nuancer til de fleste.' ],
		[ 'Hvad er forskellen på mat og cremet læbestift?', 'En mat læbestift giver intens farve uden glans, mens en cremet læbestift giver en blød finish med lidt glans. Cremede stifter føles ofte mere behagelige på læberne.' ],
		[ 'Kan jeg bruge læbestift på tørre læber?', 'Ja, men vælg en cremet eller plejende formel som Sandstone Intense Care, og udjævn læberne først, så farven ikke sætter sig i tørre pletter.' ],
		[ 'Hvordan påfører jeg læbestift uden at komme udenfor kanten?', 'Brug en lille pensel eller tegn konturen med stiften først. Duppe med et papirsnæsetørklæde bagefter for at fjerne overskydende farve.' ],
		[ 'Hvad er en flydende læbestift?', 'En flydende læbestift er en læbestift i flydende form, der påføres med applikator. Den er ofte matte og langtidsholdbar, som Maybelline SuperStay Matte Ink.' ],
		[ 'Hvilken læbestift er billigst?', 'Wet N Wild Megalast Lip Stick er den billigste på vores liste og findes i mange farver.' ],
		[ 'Skal jeg bruge læbepomade under læbestift?', 'Det kan hjælpe, især til tørre læber. Lad pomaden trække ind, og duppe overskydende af, før du påfører stiften.' ],
		[ 'Hvordan fjerner jeg langtidsholdbar læbestift?', 'Brug en makeupfjerner eller en olie, og tør forsigtigt af. Langtidsholdbar læbestift kan være svær at fjerne med almindeligt vand.' ],
	],
];
