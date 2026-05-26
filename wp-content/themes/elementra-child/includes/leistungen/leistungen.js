/**
 * STE Leistungen / Services – Interactive Section
 *
 * Powers both shortcodes:
 *   [ste_leistungen] – German
 *   [ste_services]   – English
 *
 * Per-instance data (services + labels) is read from a
 * <script type="application/json" class="ste-leistungen__data"> tag inside
 * each container, so multiple instances on the same page stay independent.
 * Falls back to window.steLeistungenData if the inline JSON is missing.
 *
 * Interaction model:
 *   - Hover on menu item or hotspot icon → immediately previews that service
 *   - Mouse leaves the component → returns to the pinned (clicked) service
 *   - Click on menu item or hotspot icon → pins that service
 *   - Initial state: service 0 is pinned and active
 */
(function ($) {
	'use strict';

	function readInstanceData($container) {
		var $json = $container.find('> .ste-leistungen__data').first();
		if ($json.length) {
			try {
				return JSON.parse($json.text());
			} catch (e) {
				// Fall through to global fallback.
			}
		}
		return window.steLeistungenData || {};
	}

	function initLeistungen($container) {
		if (!$container.length || $container.data('ste-init')) return;
		$container.data('ste-init', true);

		var data      = readInstanceData($container);
		var services  = data.services || [];
		var labels    = data.labels || {};
		var labelTools = labels.tools || 'Tools';
		var labelRefs  = labels.refs  || 'Referenzen';

		var $items    = $container.find('.ste-leistungen__item');
		var $hotspots = $container.find('.ste-leistungen__hotspot');
		var $detail   = $container.find('.ste-leistungen__detail');
		var pinned    = 0;   // index of the clicked/pinned service
		var current   = -1;  // index currently shown (avoid no-op guard)

		function activate(index) {
			if (index === current) return;
			current = index;

			$items.removeClass('is-active');
			$hotspots.removeClass('is-active');

			$items.filter('[data-index="' + index + '"]').addClass('is-active');
			$hotspots.filter('[data-index="' + index + '"]').addClass('is-active');

			updateDetail(index);
		}

		function updateDetail(index) {
			var s = services[index];
			if (!s) return;

			var hasTools = !!(s.tools && s.tools.length);
			$detail.toggleClass('no-tools', !hasTools);

			var html = '<div class="ste-leistungen__detail-main">';
			if (s.icon) {
				html += '<img class="ste-leistungen__detail-active-icon" src="' + escAttr(s.icon) + '" alt="" />';
			}
			html += '<h3 class="ste-leistungen__detail-title">' + escHtml(s.title) + '</h3>';
			html += '<p class="ste-leistungen__detail-desc">' + escHtml(s.description) + '</p>';
			html += '</div>';

			if (hasTools) {
				html += '<div class="ste-leistungen__detail-tools">';
				html += '<strong>' + escHtml(labelTools) + '</strong>';
				html += '<span>' + escHtml(s.tools.join(', ')) + '</span>';
				html += '</div>';
			}

			// Always render the canonical 4 references; greyed out if not in the
			// active service's reference list.
			var refs = s.references || [];
			html += '<div class="ste-leistungen__detail-refs">';
			html += '<span class="ste-leistungen__detail-refs-label">' + escHtml(labelRefs) + '</span>';
			for (var i = 0; i < refs.length; i++) {
				var ref = refs[i];
				var refClass = ref.active ? 'is-active' : 'is-inactive';
				html += '<span class="ste-leistungen__ref ' + refClass + '">';
				html += '<span class="ste-leistungen__ref-icon-wrap">';
				if (ref.icon) {
					html += '<img src="' + escAttr(ref.icon) + '" alt="" class="ste-leistungen__ref-icon" width="24" height="24" />';
				}
				html += '</span>';
				html += '<span class="ste-leistungen__ref-label">' + escHtml(ref.name) + '</span>';
				html += '</span>';
			}
			html += '</div>';

			$detail.html(html);
		}

		function escHtml(str) {
			var div = document.createElement('div');
			div.appendChild(document.createTextNode(str));
			return div.innerHTML;
		}

		function escAttr(str) {
			return String(str).replace(/&/g, '&amp;').replace(/"/g, '&quot;');
		}

		// --- Event handlers ---

		// Hover on menu item → preview that service
		$items.on('mouseenter', function () {
			activate(parseInt($(this).data('index'), 10));
		});

		// Hover on hotspot icon → preview that service
		$hotspots.on('mouseenter', function () {
			activate(parseInt($(this).data('index'), 10));
		});

		// Click on menu item → pin that service
		$items.on('click keydown', function (e) {
			if (e.type === 'keydown' && e.which !== 13 && e.which !== 32) return;
			e.preventDefault();
			var idx = parseInt($(this).data('index'), 10);
			pinned = idx;
			current = -1; // force re-activate even if same index
			activate(idx);
		});

		// Click on hotspot icon → pin that service
		$hotspots.on('click', function (e) {
			e.preventDefault();
			var idx = parseInt($(this).data('index'), 10);
			pinned = idx;
			current = -1;
			activate(idx);
		});

		// Mouse leaves the entire component → return to pinned service
		$container.on('mouseleave', function () {
			activate(pinned);
		});

		// Initial state
		activate(0);
	}

	$(function () {
		$('.ste-leistungen').each(function () {
			initLeistungen($(this));
		});
	});

	$(document).on('action.init_hidden_elements', function (e, container) {
		$(container).find('.ste-leistungen').each(function () {
			initLeistungen($(this));
		});
	});

})(jQuery);
