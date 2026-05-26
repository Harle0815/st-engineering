<?php
/**
 * Interactive Leistungen / Services Section
 *
 * Registers two shortcodes that render the same interactive locomotive widget:
 *   [ste_leistungen] – German content (original)
 *   [ste_services]   – English content
 *
 * Both shortcodes share the same CSS, JS, icons and locomotive background asset.
 * Per-language content is defined in clearly separated functions:
 *   ste_leistungen_get_services()         – German service data
 *   ste_leistungen_get_canonical_references() / _get_reference_icon_map() – German ref keys
 *   ste_services_get_services()           – English service data
 *   ste_services_get_canonical_references() / _get_reference_icon_map()   – English ref keys
 *
 * @package Elementra-Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ==========================================================================
   GERMAN DATA – [ste_leistungen]
   ========================================================================== */

/**
 * Service data for the 8 Leistungen (German).
 *
 * Each entry: id, title, description, tools (optional), references (optional),
 * icon (per-service SVG file name in /assets), hotspot_x/hotspot_y
 * (percentage coordinates on the locomotive graphic).
 */
function ste_leistungen_get_services() {
	return array(
		array(
			'id'          => 'anforderungsmanagement',
			'title'       => 'Anforderungs&shy;management',
			/* U+00AD soft hyphen: browser only renders it when a break is needed. */
			'title_plain' => "Anforderungs\u{00AD}management",
			'description' => 'Wir erfassen, strukturieren und priorisieren technische und funktionale Anforderungen – als Grundlage für erfolgreiche Entwicklungsprojekte.',
			'tools'       => array( 'IBM® Engineering Requirements Management DOORS', 'Jama Software', 'Redmine' ),
			'references'  => array( 'Lok', 'LRV' ),
			'icon'        => '1-1--Anforderungsmanagement.svg',
			/* Coordinates from Zugspitze_hb_p_ss_o.svg (manually mirrored master), viewBox 386.53×205.17 */
			/* hotspot-1: cx=72.69 cy=17.45 → 72.69/386.53, 17.45/205.17 */
			'hotspot_x'   => 18.8058,
			'hotspot_y'   => 8.5051,
		),
		array(
			'id'          => 'fahrzeugkonzepte',
			'title'       => 'Entwicklung von Fahrzeug&shy;konzepten',
			'title_plain' => 'Entwicklung von Fahrzeugkonzepten',
			'description' => 'Wir entwickeln innovative Fahrzeugkonzepte auf Basis der Kundenanforderungen mit Fokus auf Funktionalität, Sicherheit und Integration – von der Idee bis zur Umsetzung.',
			'tools'       => array(),
			'references'  => array(),
			'icon'        => '2-4--Fahrzeugkonzepte.svg',
			/* hotspot-2: cx=170.71 cy=34.98 → 170.71/386.53, 34.98/205.17 */
			'hotspot_x'   => 44.1647,
			'hotspot_y'   => 17.0493,
		),
		array(
			'id'          => 'risikoanalyse',
			'title'       => 'Risikoanalyse',
			'title_plain' => 'Risikoanalyse',
			'description' => 'Wir führen fundierte Risikoanalysen zur frühzeitigen Identifikation und Bewertung potenzieller Risiken durch, egal ob nach MIL-STD, SIRF oder einem anderen Verfahren – Strukturiert, nachvollziehbar und sauber dokumentiert.',
			'tools'       => array(),
			'references'  => array( 'HRV', 'LRV' ),
			'icon'        => '3-7--Risikoanalyse.svg',
			/* hotspot-3: cx=252.72 cy=76.14 → 252.72/386.53, 76.14/205.17 */
			'hotspot_x'   => 65.3817,
			'hotspot_y'   => 37.1107,
		),
		array(
			'id'          => 'systemkonzepte',
			/* U+2011 non-breaking hyphen keeps "‑integration" together so the
			   line breaks at the regular space before it instead of after the dash. */
			'title'       => "Systemkonzepte & \u{2011}integration",
			'title_plain' => "Systemkonzepte & \u{2011}integration",
			'description' => 'Wir leiten ganzheitliche Systemkonzepte auf Basis des Fahrzeugkonzepts ab, bei denen besonders der Fokus auf die funktionale Integration von Zulieferteilen in das Gesamtfahrzeug liegt.',
			'tools'       => array(),
			'references'  => array( 'Lok', 'HRV', 'LRV' ),
			'icon'        => '4-2--Schnittstellenanalyse.svg',
			/* hotspot-4: cx=319.81 cy=129.39 → 319.81/386.53, 129.39/205.17 */
			'hotspot_x'   => 82.7387,
			'hotspot_y'   => 63.0648,
		),
		array(
			'id'          => 'schnittstellen',
			'title'       => 'Analyse & Spezifikation der Schnittstellen',
			'title_plain' => 'Analyse & Spezifikation der Schnittstellen',
			'description' => 'Wir erstellen Anforderungsspezifikationen für Komponenten, elektrische Verschaltungen und Softwarefunktionalitäten, sodass Klarheit im Engineering herrscht und mögliche Projektrisiken minimiert werden können.',
			'tools'       => array( 'IBM® Engineering Requirements Management DOORS', 'Jama Software', 'Redmine' ),
			'references'  => array( 'Lok', 'HGV' ),
			'icon'        => '6-7--SpezifikationenKomponenten.svg',
			/* Lower line (4 icons): hotspot-5: cx=335.16 cy=188.32 → 335.16/386.53, 188.32/205.17 */
			'hotspot_x'   => 86.7100,
			'hotspot_y'   => 91.7873,
		),
		array(
			'id'          => 'schaltplanerstellung',
			'title'       => 'Schaltplan&shy;erstellung & Kabelsatz&shy;design',
			'title_plain' => 'Schaltplanerstellung & Kabelsatzdesign',
			'description' => 'Wir setzen die Anforderungen an die elektrische Verschaltung fachgerecht in Schaltplänen mit Zuken E3 oder Engineering Base um – inklusive Kabelsatz- und Schaltschrankplanung und leiten die für die Produktion erforderliche Dokumentation daraus ab.',
			'tools'       => array( 'ZUKEN E3 (Schematic, Formboard, Panel)', 'AUCOTEC Engineering Base' ),
			'references'  => array( 'HRV', 'LRV', 'Einzelkomponenten' ),
			'icon'        => '7-2--Schaltplanerstellung.svg',
			/* hotspot-6: cx=239.87 cy=188.32 → 239.87/386.53, 188.32/205.17 */
			'hotspot_x'   => 62.0573,
			'hotspot_y'   => 91.7873,
		),
		array(
			'id'          => 'sicherheitsnachweis',
			'title'       => 'Sicherheits&shy;nachweis gemäß CSM',
			'title_plain' => 'Sicherheitsnachweis gemäß CSM',
			'description' => 'Wir dokumentieren gemäß den Vorgaben der CSM-Verordnung, sodass am Ende eine schlüssige Nachweisführung aller sicherheitsrelevanter Anforderungen existiert, welche die Basis für das Vertrauen in die Produktsicherheit ist.',
			'tools'       => array( 'Office', 'Isograph Reliability Workbench' ),
			'references'  => array( 'HRV', 'LRV' ),
			'icon'        => '8-3--SicherheitsnachweisCSM.svg',
			/* hotspot-7: cx=145.55 cy=188.32 → 145.55/386.53, 188.32/205.17 */
			'hotspot_x'   => 37.6556,
			'hotspot_y'   => 91.7873,
		),
		array(
			'id'          => 'aenderungsmanagement',
			'title'       => 'Änderungs&shy;management & Baubetreuung',
			'title_plain' => "Änderungs\u{00AD}management & Baubetreuung",
			'description' => 'Wir begleiten die Produktionsphase als Ansprechpartner aus dem Engineering und unterstützen somit effizient im Fehler- und Änderungsmanagement – für eine reibungslose Umsetzung der Planung in die Realität.',
			'tools'       => array(),
			'references'  => array( 'HRV' ),
			'icon'        => '9-5--Änderungsmanagement.svg',
			/* hotspot-8: cx=46.56 cy=188.32 → 46.56/386.53, 188.32/205.17 */
			'hotspot_x'   => 12.0456,
			'hotspot_y'   => 91.7873,
		),
	);
}

/**
 * Reference name → icon file map (rolling stock icons, German keys).
 */
function ste_leistungen_get_reference_icon_map() {
	return array(
		'Lok'               => 'Fahrzeuge-1--Lokomotive.svg',
		'HRV'               => 'Fahrzeuge-2--Doppelstock.svg',
		'HGV'               => 'Fahrzeuge-3--Highspeed.svg',
		'LRV'               => 'Fahrzeuge-4--LRV.svg',
		'Einzelkomponenten' => '6-5--SpezifikationenKomponenten.svg',
	);
}

/**
 * Canonical 4 reference vehicles that are always rendered in the
 * Referenzen row. Order is the visual order. Per-service references
 * outside this set (e.g. "Einzelkomponenten") are not represented here.
 */
function ste_leistungen_get_canonical_references() {
	return array(
		'Lok',
		'HRV',
		'LRV',
		'HGV',
	);
}

/* ==========================================================================
   ENGLISH DATA – [ste_services]
   ========================================================================== */

/**
 * Service data for the 8 services (English translation of the Leistungen).
 *
 * Same structure as ste_leistungen_get_services(). Icons, hotspot coordinates
 * and the locomotive asset are shared with the German version.
 */
function ste_services_get_services() {
	return array(
		array(
			'id'          => 'requirements-management',
			'title'       => 'Requirements Management',
			'title_plain' => 'Requirements Management',
			'description' => 'We capture, structure and prioritise technical and functional requirements – the foundation for successful development projects.',
			'tools'       => array( 'IBM® Engineering Requirements Management DOORS', 'Jama Software', 'Redmine' ),
			'references'  => array( 'Loco', 'LRV' ),
			'icon'        => '1-1--Anforderungsmanagement.svg',
			'hotspot_x'   => 18.8058,
			'hotspot_y'   => 8.5051,
		),
		array(
			'id'          => 'vehicle-concepts',
			'title'       => 'Vehicle Concept Development',
			'title_plain' => 'Vehicle Concept Development',
			'description' => 'We develop innovative vehicle concepts based on customer requirements with a focus on functionality, safety and integration – from initial idea to implementation.',
			'tools'       => array(),
			'references'  => array(),
			'icon'        => '2-4--Fahrzeugkonzepte.svg',
			'hotspot_x'   => 44.1647,
			'hotspot_y'   => 17.0493,
		),
		array(
			'id'          => 'risk-analysis',
			'title'       => 'Risk Analysis',
			'title_plain' => 'Risk Analysis',
			'description' => 'We carry out thorough risk analyses to identify and evaluate potential risks early on – whether based on MIL-STD, SIRF or another method – structured, traceable and cleanly documented.',
			'tools'       => array(),
			'references'  => array( 'HRV', 'LRV' ),
			'icon'        => '3-7--Risikoanalyse.svg',
			'hotspot_x'   => 65.3817,
			'hotspot_y'   => 37.1107,
		),
		array(
			'id'          => 'system-concepts',
			'title'       => "System Concepts & \u{2011}Integration",
			'title_plain' => "System Concepts & \u{2011}Integration",
			'description' => 'We derive holistic system concepts from the vehicle concept, with a particular focus on the functional integration of supplier components into the overall vehicle.',
			'tools'       => array(),
			'references'  => array( 'Loco', 'HRV', 'LRV' ),
			'icon'        => '4-2--Schnittstellenanalyse.svg',
			'hotspot_x'   => 82.7387,
			'hotspot_y'   => 63.0648,
		),
		array(
			'id'          => 'interface-specification',
			'title'       => 'Interface Analysis & Specification',
			'title_plain' => 'Interface Analysis & Specification',
			'description' => 'We create requirement specifications for components, electrical wiring and software functions so that engineering stays clear and project risks can be minimised.',
			'tools'       => array( 'IBM® Engineering Requirements Management DOORS', 'Jama Software', 'Redmine' ),
			'references'  => array( 'Loco', 'HGV' ),
			'icon'        => '6-7--SpezifikationenKomponenten.svg',
			'hotspot_x'   => 86.7100,
			'hotspot_y'   => 91.7873,
		),
		array(
			'id'          => 'schematic-design',
			'title'       => 'Schematic Design & Cable Harness Design',
			'title_plain' => 'Schematic Design & Cable Harness Design',
			'description' => 'We translate electrical wiring requirements into professional schematics with Zuken E3 or Engineering Base – including cable harness and control cabinet planning – and derive the documentation required for production.',
			'tools'       => array( 'ZUKEN E3 (Schematic, Formboard, Panel)', 'AUCOTEC Engineering Base' ),
			'references'  => array( 'HRV', 'LRV', 'Single Components' ),
			'icon'        => '7-2--Schaltplanerstellung.svg',
			'hotspot_x'   => 62.0573,
			'hotspot_y'   => 91.7873,
		),
		array(
			'id'          => 'safety-case-csm',
			'title'       => 'Safety Case according to CSM',
			'title_plain' => 'Safety Case according to CSM',
			'description' => 'We document in line with the CSM Regulation so that the result is a coherent safety case covering all safety-relevant requirements – the foundation of confidence in product safety.',
			'tools'       => array( 'Office', 'Isograph Reliability Workbench' ),
			'references'  => array( 'HRV', 'LRV' ),
			'icon'        => '8-3--SicherheitsnachweisCSM.svg',
			'hotspot_x'   => 37.6556,
			'hotspot_y'   => 91.7873,
		),
		array(
			'id'          => 'change-management',
			'title'       => 'Change Management & Build Support',
			'title_plain' => 'Change Management & Build Support',
			'description' => 'We support the production phase as the engineering point of contact and provide efficient assistance with defect and change management – for a smooth transition from planning to reality.',
			'tools'       => array(),
			'references'  => array( 'HRV' ),
			'icon'        => '9-5--Änderungsmanagement.svg',
			'hotspot_x'   => 12.0456,
			'hotspot_y'   => 91.7873,
		),
	);
}

/**
 * Reference name → icon file map (English keys).
 */
function ste_services_get_reference_icon_map() {
	return array(
		'Loco'              => 'Fahrzeuge-1--Lokomotive.svg',
		'HRV'               => 'Fahrzeuge-2--Doppelstock.svg',
		'HGV'               => 'Fahrzeuge-3--Highspeed.svg',
		'LRV'               => 'Fahrzeuge-4--LRV.svg',
		'Single Components' => '6-5--SpezifikationenKomponenten.svg',
	);
}

/**
 * Canonical 4 reference vehicles for the English version.
 */
function ste_services_get_canonical_references() {
	return array(
		'Loco',
		'HRV',
		'LRV',
		'HGV',
	);
}

/* ==========================================================================
   SHARED HELPERS, ASSET REGISTRATION, RENDER
   ========================================================================== */

/**
 * Build the canonical 4 references for a given service, each with name,
 * icon URL and an active flag (true if the service's data lists it).
 *
 * @param array $service_refs       Reference names listed for the active service.
 * @param array $canonical          Ordered list of canonical reference names.
 * @param array $reference_icon_map Map of reference name → icon filename.
 */
function ste_leistungen_build_canonical_refs( $service_refs, $canonical, $reference_icon_map ) {
	$service_refs = is_array( $service_refs ) ? $service_refs : array();
	$out = array();
	foreach ( $canonical as $name ) {
		$icon_file = isset( $reference_icon_map[ $name ] ) ? $reference_icon_map[ $name ] : '';
		$out[] = array(
			'name'   => $name,
			'icon'   => ste_leistungen_resolve_icon_url( $icon_file ),
			'active' => in_array( $name, $service_refs, true ),
		);
	}
	return $out;
}

/**
 * Back-compat wrapper that uses the German canonical/icon-map sets.
 * Kept in case any external code calls it.
 */
function ste_leistungen_build_canonical_refs_for( $service_refs ) {
	return ste_leistungen_build_canonical_refs(
		$service_refs,
		ste_leistungen_get_canonical_references(),
		ste_leistungen_get_reference_icon_map()
	);
}

/**
 * Resolve an icon filename to a public URL. Falls back to icon_service.svg
 * when the file doesn't exist (so a typo or missing asset never breaks the
 * markup with a broken image).
 */
function ste_leistungen_resolve_icon_url( $filename ) {
	static $base_dir = null;
	static $base_url = null;
	if ( null === $base_dir ) {
		$base_dir = trailingslashit( get_stylesheet_directory() ) . 'includes/leistungen/assets/';
		$base_url = trailingslashit( get_stylesheet_directory_uri() ) . 'includes/leistungen/assets/';
	}
	if ( $filename && file_exists( $base_dir . $filename ) ) {
		return $base_url . $filename;
	}
	return $base_url . 'icon_service.svg';
}

/**
 * Register assets (styles and scripts) so they can be enqueued on demand.
 */
function ste_leistungen_register_assets() {
	$base_url = get_stylesheet_directory_uri() . '/includes/leistungen';
	$version  = '1.23.0';

	wp_register_style(
		'ste-leistungen',
		$base_url . '/leistungen.css',
		array(),
		$version
	);

	wp_register_style(
		'ste-leistungen-responsive',
		$base_url . '/leistungen-responsive.css',
		array( 'ste-leistungen' ),
		$version,
		'(max-width: 1440px)'
	);

	wp_register_script(
		'ste-leistungen',
		$base_url . '/leistungen.js',
		array( 'jquery' ),
		$version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'ste_leistungen_register_assets', 1600 );

/**
 * Shared render: emits the interactive locomotive widget for a given
 * services dataset and language-specific labels/references.
 *
 * @param array $services Service entries (same shape as ste_leistungen_get_services()).
 * @param array $config   {
 *     @type array $labels             ['tools' => string, 'refs' => string]
 *     @type array $canonical_refs     Ordered list of canonical reference names.
 *     @type array $reference_icon_map Map of reference name → icon filename.
 * }
 */
function ste_leistungen_render_widget( $services, $config ) {
	static $instance = 0;
	$instance++;

	wp_enqueue_style( 'ste-leistungen' );
	wp_enqueue_style( 'ste-leistungen-responsive' );
	wp_enqueue_script( 'ste-leistungen' );

	$labels         = isset( $config['labels'] ) ? $config['labels'] : array();
	$label_tools    = isset( $labels['tools'] ) ? $labels['tools'] : 'Tools';
	$label_refs     = isset( $labels['refs'] ) ? $labels['refs'] : 'Referenzen';
	$canonical_refs = isset( $config['canonical_refs'] ) ? $config['canonical_refs'] : array();
	$ref_icon_map   = isset( $config['reference_icon_map'] ) ? $config['reference_icon_map'] : array();

	// Per-service data for JS (resolved icon URLs + canonical reference set with active flag).
	$services_for_js = array_map( function( $s ) use ( $canonical_refs, $ref_icon_map ) {
		return array(
			'id'          => $s['id'],
			'title'       => $s['title_plain'],
			'description' => $s['description'],
			'tools'       => $s['tools'],
			'icon'        => ste_leistungen_resolve_icon_url( $s['icon'] ),
			'references'  => ste_leistungen_build_canonical_refs( $s['references'], $canonical_refs, $ref_icon_map ),
		);
	}, $services );

	$container_id = 'ste-leistungen-' . $instance;
	$payload      = array(
		'services' => $services_for_js,
		'labels'   => array(
			'tools' => $label_tools,
			'refs'  => $label_refs,
		),
	);

	// Back-compat: keep the legacy global so any 3rd-party hook that still
	// reads it gets the first instance's data.
	if ( 1 === $instance ) {
		wp_localize_script( 'ste-leistungen', 'steLeistungenData', $payload );
	}

	$loco_url = get_stylesheet_directory_uri() . '/includes/leistungen/assets/Zugspitze_hb_p_ss_b2.svg';

	$initial_canonical_refs = ste_leistungen_build_canonical_refs(
		$services[0]['references'],
		$canonical_refs,
		$ref_icon_map
	);

	ob_start();
	?>
	<div class="ste-leistungen" id="<?php echo esc_attr( $container_id ); ?>">

		<script type="application/json" class="ste-leistungen__data"><?php
			echo wp_json_encode( $payload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );
		?></script>

		<!-- Left column: service list only -->
		<div class="ste-leistungen__sidebar">
			<ul class="ste-leistungen__list">
				<?php foreach ( $services as $index => $service ) : ?>
					<li class="ste-leistungen__item<?php echo 0 === $index ? ' is-active' : ''; ?>"
					    data-index="<?php echo esc_attr( $index ); ?>"
					    data-service="<?php echo esc_attr( $service['id'] ); ?>"
					    role="button"
					    tabindex="0">
						<span class="ste-leistungen__item-number"><?php echo esc_html( $index + 1 ); ?>.</span>
						<span class="ste-leistungen__item-title"><?php echo wp_kses( $service['title'], array( 'shy' => array() ) ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<!-- Composition area: content zones + locomotive + hotspots -->
		<div class="ste-leistungen__graphic">

			<!-- Content column: title, description, tools, references -->
			<?php
				$detail_classes = array( 'ste-leistungen__detail' );
				if ( empty( $services[0]['tools'] ) ) {
					$detail_classes[] = 'no-tools';
				}
			?>
			<div class="<?php echo esc_attr( implode( ' ', $detail_classes ) ); ?>" aria-live="polite">
				<div class="ste-leistungen__detail-main">
					<?php $active_icon_url = ste_leistungen_resolve_icon_url( $services[0]['icon'] ); ?>
					<img class="ste-leistungen__detail-active-icon" src="<?php echo esc_url( $active_icon_url ); ?>" alt="" />
					<h3 class="ste-leistungen__detail-title"><?php echo esc_html( $services[0]['title_plain'] ); ?></h3>
					<p class="ste-leistungen__detail-desc"><?php echo esc_html( $services[0]['description'] ); ?></p>
				</div>
				<?php if ( ! empty( $services[0]['tools'] ) ) : ?>
					<div class="ste-leistungen__detail-tools">
						<strong><?php echo esc_html( $label_tools ); ?></strong>
						<span><?php echo esc_html( implode( ', ', $services[0]['tools'] ) ); ?></span>
					</div>
				<?php endif; ?>
				<div class="ste-leistungen__detail-refs">
					<span class="ste-leistungen__detail-refs-label"><?php echo esc_html( $label_refs ); ?></span>
					<?php foreach ( $initial_canonical_refs as $ref ) : ?>
						<span class="ste-leistungen__ref <?php echo $ref['active'] ? 'is-active' : 'is-inactive'; ?>">
							<span class="ste-leistungen__ref-icon-wrap">
								<img src="<?php echo esc_url( $ref['icon'] ); ?>" alt="" class="ste-leistungen__ref-icon" width="24" height="24" />
							</span>
							<span class="ste-leistungen__ref-label"><?php echo esc_html( $ref['name'] ); ?></span>
						</span>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- Stage: shared aspect-ratio container for locomotive + icons -->
			<div class="ste-leistungen__stage">
				<!-- Locomotive background: SVG only -->
				<img src="<?php echo esc_url( $loco_url ); ?>"
				     alt=""
				     class="ste-leistungen__loco-img"
				     loading="lazy" />

				<!-- Icon layer: always above locomotive AND text panels -->
				<div class="ste-leistungen__icon-layer">
					<?php foreach ( $services as $index => $service ) : ?>
						<?php $hotspot_icon_url = ste_leistungen_resolve_icon_url( $service['icon'] ); ?>
						<button class="ste-leistungen__hotspot<?php echo 0 === $index ? ' is-active' : ''; ?>"
						        data-index="<?php echo esc_attr( $index ); ?>"
						        data-service="<?php echo esc_attr( $service['id'] ); ?>"
						        style="left: <?php echo esc_attr( $service['hotspot_x'] ); ?>%; top: <?php echo esc_attr( $service['hotspot_y'] ); ?>%;"
						        aria-label="<?php echo esc_attr( $service['title_plain'] ); ?>"
						        type="button">
							<span class="ste-leistungen__hotspot-bg"></span>
							<img src="<?php echo esc_url( $hotspot_icon_url ); ?>"
							     alt=""
							     class="ste-leistungen__hotspot-icon"
							     width="60"
							     height="60" />
						</button>
					<?php endforeach; ?>
				</div>
			</div>

		</div>

	</div>
	<?php
	return ob_get_clean();
}

/**
 * Shortcode render callback for [ste_leistungen] (German).
 */
function ste_leistungen_render( $atts ) {
	return ste_leistungen_render_widget(
		ste_leistungen_get_services(),
		array(
			'labels'             => array( 'tools' => 'Tools', 'refs' => 'Referenzen' ),
			'canonical_refs'     => ste_leistungen_get_canonical_references(),
			'reference_icon_map' => ste_leistungen_get_reference_icon_map(),
		)
	);
}
add_shortcode( 'ste_leistungen', 'ste_leistungen_render' );

/**
 * Shortcode render callback for [ste_services] (English).
 */
function ste_services_render( $atts ) {
	return ste_leistungen_render_widget(
		ste_services_get_services(),
		array(
			'labels'             => array( 'tools' => 'Tools', 'refs' => 'References' ),
			'canonical_refs'     => ste_services_get_canonical_references(),
			'reference_icon_map' => ste_services_get_reference_icon_map(),
		)
	);
}
add_shortcode( 'ste_services', 'ste_services_render' );
