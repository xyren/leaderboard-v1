<?php

include_once('function.php');

?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>FIFA WORLD CUP 2026 LEADERBOARD </title>
	<link rel="icon" href="favicon.png">
	<!-- CSS FILES -->
	<link rel="stylesheet" type="text/css" href="assets/uikit-3.24.2/css/uikit.min.css">
	
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Sofia+Sans:ital,wght@0,1..1000;1,1..1000&display=swap" rel="stylesheet">

	<script>

		var init = {};
		var siteContent = {};

	</script>


	<script src="assets/language/cn.js?a8"></script>
	<script src="assets/language/en.js?a8"></script>
	<script src="assets/language/id.js?a8"></script>
	<script src="assets/language/my.js?a8"></script>
	<script src="assets/language/th.js?a8"></script>
	<script src="assets/language/vn.js?a8"></script>

	<script>

		// deep merge language content
		function deepMerge(a, b) {
			const result = { ...a };

			for (const key in b) {
				// If both sides are plain objects → merge deeper
				if (
						typeof b[key] === "object" &&
						b[key] !== null &&
						!Array.isArray(b[key]) &&
						typeof a[key] === "object" &&
						!Array.isArray(a[key])
					) {
					result[key] = deepMerge(a[key], b[key]);
				}

				// If array → overwrite or merge depending on your preference
				else if (Array.isArray(b[key])) {
					result[key] = [...b[key]]; // overwrite array completely
				}
				else {
					result[key] = b[key];
				}
			}

			return result;
		}

		// ES6 async function to detect country and language
		const detectCountryAndLanguage = async () => {
			try {
				const response = await fetch('https://ipapi.co/json/');
				if (!response.ok) throw new Error('Failed to fetch IP info');

				const data = await response.json();
				const country = data.country_name;   // Country name
				const countryCode = data.country;    // Country code (ISO)
				const language = navigator.language || navigator.userLanguage; // Browser language

				console.log(`Country: ${country} (${countryCode})`);
				console.log(`Language: ${language}`);

				return { country, countryCode, language };
			} catch (error) {
				console.error('Error detecting country and language:', error);
				return null;
			}
		};


		const currencyToCountry = (currency) => {
			const countries = {
				'usd': 'en',
				'thb': 'th',
				'vnd': 'vn',
				'myr': 'my',
				'idr': 'id',
				'sgd': 'cn',
			}
			return countries[currency] || 'th';
		}

		const countryToCurrency = (country) => {
		  const currencies = {
		    'th': 'thb',
		    'vn': 'vnd',
		    'my': 'myr',
		    'id': 'idr',
		    'sg': 'sgd',
		    'en': 'usd',
		  };
		  
		  // Returns the currency, or 'thb' as a default if not found
		  return currencies[country.toLowerCase()] || 'thb';
		};

		// Get current URL parameters
		const params = new URLSearchParams(window.location.search);
		// usage
		// const lang = params.get('lang') || 'en';       // default to 'en' if missing

		const USER_CURRENCY = params.get('currency') || '';
		const USER_LANGUAGE = params.get('lang') || 'en';

		// 2. Use the param if it exists, otherwise derive it from the language code
		const SET_USER_CURRENCY = USER_CURRENCY || countryToCurrency(USER_LANGUAGE);

		const USER_COUNTRY = currencyToCountry(SET_USER_CURRENCY);

	</script>
	
	<link rel="stylesheet" type="text/css" href="assets/css/styles.css">

<script>


init.site = {};

// apply user language selection
init.site = siteContent[USER_LANGUAGE];


init.site.currency = {

	"eur": {
		"text": "EUR",
		"symbol": "€",
		"caption": "%__{SYMBOL}__%%__{AMOUNT}__%", // $10 - result
	},
	"usd": {
		"text": "USD",
		"symbol": "$",
		"caption": "%__{SYMBOL}__%%__{AMOUNT}__%", // $10 - result
	},
	"cny": {
		"text": "CNY",
		"symbol": "¥",
		"caption": "%__{AMOUNT}__%%__{SYMBOL}__%", // 10 CNY - result
	},
	"thb": {
		"text": "THB",
		"symbol": "฿",
		"caption": "%__{TEXT}__% %__{AMOUNT}__%", // 10 CNY - result
	},
	"vnd": {
		"text": "VND",
		"symbol": "₫",
		"caption": "%__{TEXT}__% %__{AMOUNT}__%", // 10 CNY - result
	},
	"myr": {
		"text": "MYR",
		"symbol": "RM",
		"caption": "%__{TEXT}__% %__{AMOUNT}__%", // 10 CNY - result
	},
	"idr": {
		"text": "IDR",
		"symbol": "Rp",
		"caption": "%__{TEXT}__% %__{AMOUNT}__%", // 10 CNY - result
	},
	"sgd": {
		"text": "SGD",
		"symbol": "$",
		"caption": "%__{TEXT}__% %__{AMOUNT}__%", // 10 CNY - result
	},
}

// currency table
//

init.site.currency_table = {

	"EUR_100": {
		"amount": 100,
		"currency": "usd",
		"convert": {
			"usd": 120.00,
			"thb": 97.23,
			"vnd": '79,131',
			"myr": 12.45,
			"idr": '50,166',
			"sgd": 3.912,
		}
	},
	"EUR_50": {
		"amount": 50,
		"currency": "usd",
		"convert": {
			"usd": 60.00,
			"thb": 162.05,
			"vnd": '131,885',
			"myr": 20.75,
			"idr": 83610,
			"sgd": 6.52,
		}
	},
	"EUR_200": {
		"amount": 200,
		"currency": "usd",
		"convert": {
			"usd": 240.00,
			"thb": 324.1,
			"vnd": '263,770',
			"myr": 41.5,
			"idr": '167,220',
			"sgd": 13.04,
		}
	},
	

}

</script>
</head>
<body>

	<header>
		<div class="uk-container">

			<nav id="navbar" uk-navbar>
				<div class="uk-navbar-left">
					<a class="uk-navbar-item uk-logo" href="#" title="Logo"><img src="assets/img/logo.svg" alt="Logo"></a>
				</div>

				<div class="uk-navbar-right nav-overlay">
					
					<ul class="uk-navbar-nav">
						<li>
							<a class="uk-button uk-button-default" href="#modal-language" uk-toggle>
								<img src="assets/img/en.png" class="user-flag"> <span class="user-lang">EN</span>
							</a>
						</li>
			        </ul>

				</div>
			</nav>

			</div>
		</div>
	</header>

	<section class="uk-section" id="promo-banner">
		<div class="uk-container" uk-parallax="bgy: -100" style="background-image: url('assets/img/leaderboard-v1.png');">
		</div>

	</section>

	<section class="uk-section" id="promo-content">
		<div class="uk-container uk-container-small " uk-scrollspy="target: > h2, > h1, > div ; cls: uk-animation-slide-top-medium; delay: 200">
			<h1 data-text="promo[title]">Promo Description</h1>
		</div>
	</section>



	<section class="uk-section" id="leaderboard-content">
		<div class="uk-container uk-container-small " uk-scrollspy="target: > h2, > h1, > div ; cls: uk-animation-slide-top-medium; delay: 200">
			<div class="info uk-child-width-1-1 uk-grid-collapse" uk-grid>
				<div class="uk-text-center">
					<span data-text="leaderboard[last_update]"></span>
				</div>
			</div>

			<!-- <div class="info uk-child-width-1-1 uk-grid-collapse uk-child-width-1-2@m" uk-grid>
				<div class="uk-text-center uk-text-left@m">
					<span data-text="leaderboard[week]"></span>
					(<span data-text="leaderboard[duration]"></span>)
				</div>
				<div class="uk-text-center uk-text-right@m">
					<span data-text="leaderboard[last_update]"></span> : <span class="file_last_update">--</span>
				</div>
			</div> -->

			<div class="table-container">



				<div style="clear: both;"></div>

			<?php 
			$rows = [];
			$csvToRead = fopen('list.csv', 'r');


			$max = 20;
			$x = 0;
			while (! feof($csvToRead)) {

				$row = fgetcsv($csvToRead, 1000, ',');

				if (is_array($row)) {
					
					

					$rows[] = $row;

					if ($x >= $max )
						break;

					$x++;

				}
			}
			fclose($csvToRead);

			?>
			
			<table class="uk-table">
				<thead>
					<tr>
						<th><span data-text="leaderboard[rank]"></span> </th>
						<th><span data-text="leaderboard[country]"></span></th>
						<th><span data-text="leaderboard[username]"></span></th>
						<th><span data-text="leaderboard[points]"></span></th>
					</tr>
				</thead>
				<tbody>
				<?php 

				$get_langauge = empty($_GET['lang']) ? 'en' : $_GET['lang'];


					unset($rows[0]);

					$rank = 0;
					// Print the sorted and grouped data
					foreach ($rows as $row => $data) {

						$country = $data[0];

						if (!array_key_exists($country, COUNTRY_RANK)){
							$country = 'NA';
						}
						// $rank = COUNTRY_RANK[$country];
						$rank++;

						$rank_code = translateRank($rank, LANGUAGE_RANK[$get_langauge]);
						$username = unEncrypt($data[1]);
						$points = number_format($data[2], 2);
						$flag = display_flag($data[0]);

						echo '
						<tr>
							<td>'. $rank_code .'</td>
							<td><img src="'. $flag .'"></td>
							<td>'. $username .'</td>
							<td>'. $points .'</td>
						</tr>';
					}
				?>
				</tbody>
      		</table>

          	<?php 

			if (sizeof($rows) <= 1) { ?>
				<table class="uk-table">
					<tbody>
						<tr class="no-list">
							<td translate="TXT_MODAL_WINNER_SOON"> Winner list will be posted soon</td>
						</tr>
					</tbody>
				</table>
			<?php } ?>

				
			</div>

		</div>
	</section>

	<section class="uk-section" id="tnc_container">
		<div class="uk-container uk-container-small" uk-scrollspy="target: > h3, > div ; cls: uk-animation-slide-top-medium; delay: 200">
			<h3 class="uk-text-center" data-text="tnc[title]">Terms & Conditions</h3>


			<div id="terms-and-conditions" class="uk-container uk-container-xsmall uk-overflow-hidden uk-position-relative">
				<ol class="uk-list uk-list-decimal uk-margin-remove tnc-content" data-text="terms_and_condition" >
					<li><a href="#">General terms and conditions apply</a></li>
					<li>18+ Eligible Players only</li>
				</ol>
				<div class="fade-overlay"></div>
			</div>


			<div class="uk-text-center uk-margin-small-top">
    			<a id="show_tnc" class="uk-text-bold uk-link-toggle" href="#" uk-toggle="target: #show_tnc .show_more, #show_tnc .show_less; cls: uk-hidden;">

      				<span data-text="tnc[show_more]" class="show_more">more</span>
      				<span data-text="tnc[show_less]" class="show_less uk-hidden">less</span>
      				<img src="assets/img/arrows.svg">
    			</a>
  			</div>

  			<hr>

		</div>
	</section>




	<section class="uk-section" id="mechanics_container">
		<div class="uk-container uk-container-small" uk-scrollspy="target: > h3, > div ; cls: uk-animation-slide-top-medium; delay: 200">
			<h3 class="uk-text-center" data-text="tnc[mechanics]">Mechanics</h3>


			<div id="terms-and-conditions" class="uk-container uk-container-xsmall uk-overflow-hidden uk-position-relative">
				<ol class="uk-list uk-list-decimal uk-margin-remove list-content"  data-text="mechanics">
					
				</ol>
			</div>

		</div>
	</section>

	<footer>
		<div id="footer" class="uk-container uk-container">

			<div class="dark-button uk-hidden" data-text="footer[dark-buttons]">
				<a class="button dark" href="#modal-language" uk-toggle>
					<img src="assets/img/en.png"> English
				</a>

				<a href="#" class="button dark">
					<img src="assets/img/icon-view-box.svg"> Help Centre
				</a>
			</div>

			<div class="links-container  uk-hidden">
				<ul class="links" data-text="footer[links]" uk-scrollspy="target: > li ; cls: uk-animation-slide-top-medium; delay: 100"> 
					<li><a href="#">Home</a></li>
					<li><a href="#">Casino</a></li>
					<li><a href="#">Live Casino</a></li>
					<li><a href="#">Fishing</a></li>
					<li><a href="#">Jackpots</a></li>
					<li><a href="#">P2P</a></li>
					<li><a href="#">Fast Games</a></li>
					<li><a href="#">Sports</a></li>
					<li><a href="#">Lottery</a></li>
				</ul>
			</div>
				
			<div class="payments uk-margin-small  uk-hidden" data-text="footer[payments]">
				<button><img src="assets/img/visa-icon.svg"></button>
				<button><img src="assets/img/mastercard-icon.png"></button>
				<a href="#"> More <img src="assets/img/arrows.svg"> </a>
			</div>


			<div class="copyrights">
				<p>
					<img src="assets/img/18plus.svg">
				</p>

				<p data-caption="game_addition" class="uk-margin-small-top">
					Gambling can be addictive. Play responsibly. LONGFU88.com accepts customers only over 18 years of age.
				</p>
				<p data-caption="copyright">
					2019-2025 © LONGFU88.com All rights reserved. 
				</p>
				
			</div>

		</div>
	</footer>


<div id="modal-language" class="uk-flex-top" uk-modal="bg-close: false; esc-close: false;">
    <div class="uk-modal-dialog uk-margin-auto-vertical">
	    <div class="uk-modal-body">

	    	<h3 class="uk-text-italic">Region and Language</h3>
	        <button class="uk-modal-close-default" type="button" uk-close style="stroke: blue;stroke-width: 3px !important;"></button>

	        <ul class="language-list">
	        	<li> 
	        		<img src="assets/img/th-flag.svg" class="flag">
	        		<div class="language-details">
	        			<h4>Thailand</h4>

	        			<div data-country="th">
		        			<button type="button" class="lang-toggle font-regular" data-href="?currency=thb&lang=en" data-lang="en">
		        				English
		        			</button>
		        			<button type="button" class="lang-toggle font-regular" data-href="?currency=thb&lang=th" data-lang="th">
		        				 ภาษาไทย 
		        			</button>
		        			<button type="button" class="lang-toggle font-regular" data-href="?currency=thb&lang=cn" data-lang="cn">
		        				  中文  
		        			</button>
	        			</div>
	        		</div>
	        	</li>

	        	<li> 
	        		<img src="assets/img/vn-flag.svg" class="flag">
	        		<div class="language-details">
	        			<h4>Vietnam</h4>

	        			<div data-country="vn">
		        			<button type="button" class="lang-toggle font-regular" data-href="?currency=vnd&lang=en" data-lang="en">
		        				English
		        			</button>
		        			<button type="button" class="lang-toggle font-regular" data-href="?currency=vnd&lang=cn" data-lang="cn">
		        				中文  
		        			</button>
		        			<button type="button" class="lang-toggle font-regular" data-href="?currency=vnd&lang=vn" data-lang="vn">
		        				Tiếng Việt 
		        			</button>
	        			</div>
	        		</div>
	        	</li>

	        	<li> 
	        		<img src="assets/img/my-flag.svg" class="flag">
	        		<div class="language-details">
	        			<h4>Malaysia</h4>

	        			<div data-country="my">
		        			<button type="button" class="lang-toggle font-regular" data-href="?currency=myr&lang=en" data-lang="en">
		        				English
		        			</button>
		        			<button type="button" class="lang-toggle font-regular" data-href="?currency=myr&lang=my" data-lang="my">
		        				Melayu
		        			</button>
		        			<button type="button" class="lang-toggle font-regular" data-href="?currency=myr&lang=cn" data-lang="cn">
		        				中文  
		        			</button>
	        			</div>
	        		</div>
	        	</li>

	        	<li> 
	        		<img src="assets/img/id-flag.svg" class="flag">
	        		<div class="language-details">
	        			<h4>Indonesia</h4>

	        			<div data-country="id">
		        			<button type="button" class="lang-toggle font-regular" data-href="?currency=idr&lang=en" data-lang="en">
		        				English
		        			</button>
		        			<button type="button" class="lang-toggle font-regular" data-href="?currency=idr&lang=id" data-lang="id">
		        				Bahasa Indonesia
		        			</button>
		        			<button type="button" class="lang-toggle font-regular" data-href="?currency=idr&lang=cn" data-lang="cn">
		        				中文  
		        			</button>
	        			</div>
	        		</div>
	        	</li>

	        	<li> 
	        		<img src="assets/img/sg-flag.svg" class="flag">
	        		<div class="language-details">
	        			<h4>Singapore</h4>

	        			<div data-country="sg">
		        			<button type="button" class="lang-toggle font-regular" data-href="?currency=sgd&lang=en" data-lang="en">
		        				English
		        			</button>
		        			<button type="button" class="lang-toggle font-regular" data-href="?currency=sgd&lang=cn" data-lang="cn">
		        				中文  
		        			</button>
	        			</div>
	        		</div>
	        	</li>
	        </ul>
	    </div>
    </div>
</div>

	<!-- JS FILES -->
	<script src="assets/js/jquery-3.7.1.min.js"></script>
	<script src="assets/uikit-3.24.2/js/uikit.min.js"></script>
	<script src="assets/uikit-3.24.2/js/uikit-icons.min.js"></script>

	<script>

		// Usage
		/**
		detectCountryAndLanguage().then(info => {
		if (info) {
			

			console.log(info);


		}
		});

		**/

		// CSV file date added
		var file_last_update = "2026-10-22 | 12:30 AM";


		document.getElementById('show_tnc').addEventListener('click', function(e) {
  			// e.preventDefault();

			const termsBox = document.getElementById('terms-and-conditions');
			// const textSpan = this.querySelector('span:first-child');
			// const icon = this.querySelector('[uk-icon]');
			termsBox.classList.toggle('expanded');
		});



// set active langauge checked
const countryContainer = document.querySelector(`[data-country="${USER_COUNTRY}"]`);
if (countryContainer){
	const activeBtn = countryContainer.querySelector(`button[data-lang="${USER_LANGUAGE}"]`);
	if (activeBtn) {

		// Create the <span> element
		const icon = document.createElement('span');
		icon.setAttribute('uk-icon', 'icon: check;');

		// Prepend the icon to the button
		activeBtn.prepend(icon);
		activeBtn.classList.add("active");
	}
}




// Select all buttons inside ul > li
const buttons = document.querySelectorAll("ul.language-list li button");
buttons.forEach(button => {
	button.addEventListener("click", () => {

		// Find parent div with data-country
		const parentCountry = button.closest("[data-country]")?.dataset.country;

		console.log("Country:", parentCountry);
		const language = button.dataset.lang;   // data-language

		console.log("Language:", language);

		// return ;
		const url = button.dataset.href;
		if (url) window.location.href = url;


    // Get data attributes
    // const language = button.dataset.language;   // data-language
    // const currency = button.dataset.currency;   // data-currency

    // console.log("Button clicked:", button.textContent);
    // console.log("Language:", language);
    // console.log("Currency:", currency);

    // const button = e.target;
  });
});

		async function loadJSON() {
			try {
				const response = await fetch('assets/language/en.json');
				if (!response.ok) throw new Error('Network error');
				const data = await response.json();
				console.log('Loaded JSON:', data);
			} catch (error) {
				console.error('Error loading JSON:', error);
			}
		}
		// loadJSON();



// ** Text Replacement  - DYNAMIC **
$(document).ready(() => {


	// set flag and language
	$('.user-flag').attr('src', `assets/img/${USER_COUNTRY}-flag.svg`);
	$('.user-lang').html(init.site.language);

	$('.file_last_update').html(file_last_update);
	// $('.user-lang').html(USER_LANGUAGE);
	// <img src="assets/img/en.png" class="user-flag"> <span class="user-lang">EN</span>


	const captions = init?.site || {};

	/**
	 * key: e.g. "usd_10"
	 * targetCurrency: optional, e.g. "cny"
	 */
	const convertAndFormatCurrency = async (key, targetCurrency = null) => {
		const table = init.site.currency_table;
		const types = init.site.currency;

		const data = table[key];
		if (!data) return null;

		let currencyCode = data.currency; // original currency
		let amount = data.amount;

		// If target currency exists in convert map, apply conversion
		if (targetCurrency && data.convert && data.convert[targetCurrency] != null) {
			amount = data.convert[targetCurrency];
			currencyCode = targetCurrency;
		}

		const type = types[currencyCode];
		if (!type) return null;

		const { text, symbol, caption } = type;

		// Replace placeholders in caption
		return caption
			.replace(/%__\{SYMBOL\}__%/g, symbol)
			.replace(/%__\{AMOUNT\}__%/g, amount)
			.replace(/%__\{TEXT\}__%/g, text);
	};

	// helper: safely get nested property by string like "promo[description]"
	const getNestedValue = (obj, keyPath) => {
		try {
			return keyPath
				.replace(/\]/g, "")
				.split("[")
				.reduce((o, k) => o?.[k], obj);
		} catch (e) {
			console.error(`❌ Error accessing keyPath "${keyPath}":`, e);
			return undefined;
		}
	};

	// handle CTA element
	const handleCTA = ($el, value) => {
		const $container = $el.closest(".action-btn"); // get the .action-btn container
		if (!$container.length) {
			console.warn("⚠️ .action-btn container not found for CTA");
			return;
		}

		// remove existing CTA links inside container
		$container.empty();

		if (Array.isArray(value)) {
			// multiple CTAs
			value.forEach(item => {
				// create the <a> element
				const $a = $("<a>")
					.attr("href", item.link || "#")
					.addClass("button primary")
					.text(item.text);

				// wrap <a> in a <div> and append to container
				$("<div>").append($a).appendTo($container);
			});

		} else {
			console.warn("⚠️ CTA should array");
		}

		$container.css("visibility", "visible");
	};

	// handle Footer dark buttons element
	const handlefooterdarkButtons = ($el, value) => {
		const $container = $el; // get the .action-btn container

		if (!$container.length) {
			console.warn("⚠️ .links container not found for footer");
			return;
		}

		// remove existing links inside container
		$container.empty();

		if (Array.isArray(value)) {

			value.forEach(item => {
				const $a = $("<a>")
				.addClass("button dark")
				.attr("href", item.link || "#");

				// Apply custom attributes (supports multiple)
				if (item.attr && item.attr.trim() !== "") {
					const attrs = item.attr.trim().split(/\s+/);  // split by spaces
					attrs.forEach(a => $a.attr(a, ""));           // boolean attribute
				}

				// Add icon
				if (item.icon) {
					$("<img>").attr("src", item.icon).appendTo($a);
				}

				// Add text
				if (item.text) {
					$a.append(document.createTextNode(item.text));
				}

				$container.append($a);
			});

		} else {
			console.warn("⚠️ Links should array");
		}

		$container.css("visibility", "visible");
	};

	// handle Footer Links element
	const handlefooterLinks = ($el, value) => {
		const $container = $el; // get the .action-btn container

		if (!$container.length) {
			console.warn("⚠️ .links container not found for footer");
			return;
		}

		// remove existing links inside container
		$container.empty();

		if (Array.isArray(value)) {
			// multiple CTAs
			value.forEach(item => {
				// create the <a> element
				const $a = $("<a>")
					.attr("href", item.link || "#")
					// .addClass("button primary")
					.text(item.text);

				// wrap <a> in a <div> and append to container
				$("<li>").append($a).appendTo($container);
			});

		} else {
			console.warn("⚠️ Links should array");
		}

		$container.css("visibility", "visible");
	};
  
	// handle Footer payment element
	const handlefooterPayment = ($el, value) => {
		const $container = $el; // get the .action-btn container

		if (!$container.length) {
			console.warn("⚠️ .links container not found for footer");
			return;
		}

		// remove existing links inside container
		$container.empty();

		if (Array.isArray(value)) {
			const caption_more = getNestedValue(captions, 'footer[captions][payment_more]');

			// multiple payment icon
			value.forEach(item => {
				const $a = $("<img>")
					.attr("src", item.icon || "#");
					// .addClass("button primary")
					// .text(item.text);

				// wrap <a> in a <div> and append to container
				$("<button>").append($a).appendTo($container);
			});

			$(`<a href="#"> ${caption_more} <img src="assets/img/arrows.svg"> </a>`).appendTo($container);
		} else {
			console.warn("⚠️ payment should array");
		}

		$container.css("visibility", "visible");
	};


	console.log('w0w', captions.leaderboard);

	const handleLeaderboard = ($el, value) => {
		const $container = $el; // get the .action-btn container

		if (!$container.length) {
			console.warn("⚠️ .links container not found for leaderboard");
			return;
		}

		// remove existing links inside container
		$container.empty();

		if (Array.isArray(value)) {
			const caption_more = getNestedValue(captions, 'leaderboard');

			// multiple payment icon
			value.forEach(item => {
				const $a = $("<img>")
					.attr("src", item.icon || "#");
					// .addClass("button primary")
					// .text(item.text);

				// wrap <a> in a <div> and append to container
				$("<button>").append($a).appendTo($container);
			});

			$(`<a href="#"> ${caption_more} <img src="assets/img/arrows.svg"> </a>`).appendTo($container);
		} else {
			console.warn("⚠️ payment should array");
		}

		$container.css("visibility", "visible");
	};
	


	// function handles
	const handlers = [
		{ match: "cta",           fn: handleCTA },
		// { match: "leaderboard",   fn: handleLeaderboard },
		{ match: "dark-buttons",  fn: handlefooterdarkButtons },
		{ match: "links",         fn: handlefooterLinks },
		{ match: "payments",      fn: handlefooterPayment }
	];
	
	// dynamically update all elements
	$("[data-text]").each(function () {
		const $el = $(this);
		const keyPath = $el.attr("data-text");
		const value = getNestedValue(captions, keyPath);

		console.log(keyPath, value);

		if (value !== undefined) {
			const key = keyPath.toLowerCase();

			// Find the matching handler
			const handler = handlers.find(h => key.includes(h.match));

			if (handler) {
				handler.fn($el, value);
			} else {
				$el.html(value).css("visibility", "visible");
			}

		} else {
			console.warn(`⚠️ Value not found for data-text="${keyPath}"`);
		}
	});

	// dynamic text footer update
	const captionFooter = captions?.footer?.captions || {};
	$("[data-caption]").each(function () {
		const $el = $(this);
		const keyPath = $el.attr("data-caption");
		$el.html(captionFooter[keyPath]).css("visibility", "visible");
	});

	const replaceAllCurrencyPlaceholders = async () => {
		const walker = document.createTreeWalker(
			document.body,
			NodeFilter.SHOW_TEXT,
			null,
			false
		);

		const regex = /%__([a-z0-9_]+)__%/gi;
		let node;

		while ((node = walker.nextNode())) {
			const text = node.nodeValue;

			// Check if text contains placeholder
			if (regex.test(text)) {

				// Replace all matches asynchronously
				const newText = await text.replace(regex, async (match, key) => {
					// Call your async formatter/converter
					const formatted = await convertAndFormatCurrency(key, USER_CURRENCY);
					return formatted || match; // fallback to original
				});

				// Note: .replace with async inside doesn't await properly in JS, 
				// so we need a workaround using Promise.all for multiple matches
				const matches = [...text.matchAll(regex)];
				if (matches.length) {
					const promises = matches.map(async m => {
						const k = m[1];
						return await convertAndFormatCurrency(k, USER_CURRENCY) || m[0];
					});

					const results = await Promise.all(promises);

					// Reconstruct text replacing sequentially
					let updatedText = text;
					results.forEach((res, i) => {
						updatedText = updatedText.replace(matches[i][0], res);
					});

					node.nodeValue = updatedText;
				}
			}
		}
	};

	document.title = captions.promo.title;


	// Convert USD 10 to CNY
	replaceAllCurrencyPlaceholders();

});

	</script>
</body>
</html>