<?php
/**
 * Evolve – content data (treatments + FAQs) copied from the template's JavaScript.
 * Used by page-treatments.php and page-faqs.php.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! function_exists( 'evolve_get_treatments' ) ) {
	function evolve_get_treatments() {
		return array(
			array(
				'name'     => '1. The Signature Botanical Facial',
				'meta'     => '75 Minutes | $165 AUD',
				'suitable' => 'All skin types, particularly dry, dehydrated, or unbalanced skin.',
				'desc'     => 'Our foundational facial designed to deeply nourish, hydrate, and balance the complexion. Beginning with an aromatic warm towel compress, the ritual proceeds through a double botanical oil cleanse, gentle steam, customized fruit enzyme exfoliation, and targeted lymphatic drainage massage. It finishes with a rich plant-lipid mask, concentrated eye serum, and protective barrier balm.',
				'benefits' => 'Restores deep moisture levels, smooths uneven skin texture, and leaves the skin soft, plump, and supple.',
				'image'    => 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=900&q=80',
			),
			array(
				'name'     => '2. Cellular Glow Rejuvenation',
				'meta'     => '90 Minutes | $195 AUD',
				'suitable' => 'Dull, tired, sun-exposed, or congested complexions needing an immediate radiance boost.',
				'desc'     => 'An energizing treatment that awakens the skin micro-circulation. Featuring active Kakadu plum extracts rich in natural vitamin C, antioxidant-dense serums, and traditional gua sha sculpting massage. The techniques encourage fluid drainage, soften jawline tension, and enhance cellular oxygenation.',
				'benefits' => 'Visibly brightens tone, reduces morning puffiness, and restores a natural, healthy glow without irritation.',
				'image'    => 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=900&q=80',
			),
			array(
				'name'     => '3. Calming Barrier Repair Facial',
				'meta'     => '60 Minutes | $140 AUD',
				'suitable' => 'Sensitive, reactive, rosacea-prone, or barrier-compromised skin.',
				'desc'     => 'A gentle, restorative therapy focused on cooling heat, reducing redness, and soothing irritation. We avoid harsh steam and friction, utilizing chilled herbal compresses, anti-inflammatory chamomile and calendula infusions, and gentle barrier-repair lipid complexes to seal vulnerable tissue.',
				'benefits' => 'Calms active redness, soothes inflammation, and strengthens delicate capillary walls.',
				'image'    => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=900&q=80',
			),
			array(
				'name'     => '4. Deep Cleansing & Clarifying Treatment',
				'meta'     => '75 Minutes | $155 AUD',
				'suitable' => 'Oily, congested, acne-prone, or hormonal skin.',
				'desc'     => 'A targeted purifying treatment that cleanses deeply while keeping the skin barrier intact. Includes an active herbal steam, gentle ultrasonic pore clearing, manual extractions where appropriate, and a detoxifying Australian kaolin and bentonite clay mask infused with antibacterial tea tree and lavender hydrosols.',
				'benefits' => 'Clears trapped sebum, reduces blemish frequency, balances oil output, and calms active inflammation.',
				'image'    => 'https://images.unsplash.com/photo-1596755389378-c31d21fd1273?w=900&q=80',
			),
			array(
				'name'     => '5. Age-Defying Botanical Infusion',
				'meta'     => '90 Minutes | $205 AUD',
				'suitable' => 'Mature skin, fine lines, loss of elasticity, and environmental damage.',
				'desc'     => 'An intensive rejuvenating therapy utilizing concentrated bio-retinol alternatives (such as bakuchiol) and cold-pressed rosehip seed oil. Incorporates firming facial contouring massage, specialized acupressure along facial meridian lines, and a nutrient-rich botanical collagen mask to stimulate skin vitality.',
				'benefits' => 'Improves skin elasticity, softens fine expression lines, and provides deep cellular nourishment.',
				'image'    => 'https://images.unsplash.com/photo-1608248597279-f99d160bfcbc?w=900&q=80',
			),
			array(
				'name'     => '6. The Rest & Restore Ritual',
				'meta'     => '90 Minutes | $210 AUD',
				'suitable' => 'Anyone feeling burnt out, overwhelmed, or in need of total nervous system relaxation.',
				'desc'     => 'Our most luxurious head-to-toe escape. Combines a 60-minute tailored organic facial with an extended warm botanical oil scalp massage, neck and decolletage release, and grounding foot pressure point massage. You will emerge feeling deeply centered, relaxed, and renewed.',
				'benefits' => 'Relieves stored stress, releases muscular tension, improves sleep quality, and deeply nourishes skin.',
				'image'    => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=900&q=80',
			),
			array(
				'name'     => '7. Express Organic Refresh',
				'meta'     => '45 Minutes | $95 AUD',
				'suitable' => 'Busy schedules, quick skin refreshes, or maintenance between longer rituals.',
				'desc'     => 'A compact yet highly effective treatment for those on the go. Includes a thorough double oil cleanse, gentle enzymatic exfoliation, custom serum application, and a lightweight hydrating cream sealed with broad-spectrum zinc SPF.',
				'benefits' => 'Immediate hydration boost, clean pores, and a refreshed complexion in under an hour.',
				'image'    => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=900&q=80',
			),
			array(
				'name'     => '8. Back Purifying & Relaxing Treatment',
				'meta'     => '60 Minutes | $135 AUD',
				'suitable' => 'Congestion, acne, or dryness on the back and shoulders.',
				'desc'     => 'Dedicated care for an area often neglected. Includes a deep herbal cleanse, warm steam, natural sea salt and botanical scrub, light extractions if necessary, a warm Australian clay mask, and a calming therapeutic back massage.',
				'benefits' => 'Clears back congestion, sloughs away rough dry patches, and relieves muscular tension in the upper and lower back.',
				'image'    => 'https://images.unsplash.com/photo-1519823551278-64ac92734fb1?w=900&q=80',
			),
		);
	}
}

if ( ! function_exists( 'evolve_get_faqs' ) ) {
	function evolve_get_faqs() {
		return array(
			array( '1. How do I prepare for my facial treatment?', 'We recommend arriving with a clean face if possible, though a complete double cleanse is included with every facial. Please avoid using active resurfacing treatments, strong prescription retinoids, or at-home chemical peels for at least 72 hours before your appointment.' ),
			array( '2. How do payments work?', 'You do not need to enter payment details to secure your booking. Payment is processed in person at the conclusion of your treatment using our Square terminal. We accept Visa, Mastercard, EFTPOS, Apple Pay, and Google Pay. Cash is also accepted.' ),
			array( '3. Are your treatments suitable for sensitive skin or eczema?', 'Yes. Every product we use is free from synthetic fragrances, harsh preservatives, and stripping alcohols. We specialize in barrier repair and will tailor the ingredients specifically to soothe reactive skin, rosacea, or dermatitis.' ),
			array( '4. Are your facial products safe during pregnancy and breastfeeding?', 'Yes, our organic botanical treatments are gentle and safe for expecting and nursing mothers. We carefully omit stimulating essential oils and high-potency bio-retinols from your treatment blends. Please mention your pregnancy in the booking notes so we can prepare your custom formulation in advance.' ),
			array( '5. What is your arrival and studio etiquette?', 'Please arrive five minutes prior to your allocated appointment time. This gives you time to remove your shoes, sip a warm herbal tea, and complete your initial skin consultation form without feeling rushed.' ),
			array( '6. What is the difference between an organic facial and a traditional aesthetic facial?', 'Traditional clinics often rely on clinical machinery and synthetic chemical peels that can compromise skin barrier integrity. At Evolve, we prioritize certified organic plant medicine, nourishing lipid oils, and targeted manual massage techniques to stimulate cellular repair naturally without irritation or recovery downtime.' ),
			array( '7. Where can I park during my visit?', 'Dedicated visitor parking bays are located directly in front of the studio building, with ample two-hour street parking along the adjacent street.' ),
		);
	}
}