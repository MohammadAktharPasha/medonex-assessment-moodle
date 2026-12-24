<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace theme_medonex\output;

/**
 * Medonex core renderer: adds the drag-to-resize left menu.
 *
 * @package    theme_medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer extends \theme_boost\output\core_renderer {

    /** Menu width limits in pixels. */
    const SIDEBAR_MIN = 200;
    const SIDEBAR_MAX = 400;
    const SIDEBAR_DEFAULT = 256;

    /**
     * Head HTML plus the menu resize script. The saved width is applied
     * immediately (in the head) so the page does not jump on load.
     *
     * @return string
     */
    public function standard_head_html() {
        $output = parent::standard_head_html();

        $config = json_encode([
            'min' => self::SIDEBAR_MIN,
            'max' => self::SIDEBAR_MAX,
            'def' => self::SIDEBAR_DEFAULT,
            'label' => get_string('resizemenu', 'theme_medonex'),
            'title' => get_string('resizemenuhelp', 'theme_medonex'),
            'collapse' => get_string('collapsemenu', 'theme_medonex'),
            'expand' => get_string('expandmenu', 'theme_medonex'),
        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

        $output .= <<<HTML
<script>
(function() {
    var C = {$config};
    var KEY = 'theme_medonex_sidebar_w';
    var root = document.documentElement;
    function clamp(v) { return Math.max(C.min, Math.min(C.max, Math.round(v))); }
    function apply(v) { root.style.setProperty('--mx-sidebar-w', v + 'px'); return v; }
    function load() {
        try { var v = parseInt(window.localStorage.getItem(KEY), 10); return isNaN(v) ? null : clamp(v); }
        catch (e) { return null; }
    }
    function save(v) {
        try {
            if (v === C.def) { window.localStorage.removeItem(KEY); } else { window.localStorage.setItem(KEY, String(v)); }
        } catch (e) { /* ignore */ }
    }
    var CKEY = 'theme_medonex_nav_collapsed';
    var collapsed = false;
    try { collapsed = window.localStorage.getItem(CKEY) === '1'; } catch (e) { /* ignore */ }
    var width = load() || C.def;
    function applyState() {
        root.classList.toggle('mx-nav-collapsed', collapsed);
        root.style.setProperty('--mx-sidebar-w', (collapsed ? 0 : width) + 'px');
    }
    applyState();

    document.addEventListener('DOMContentLoaded', function() {
        if (!document.querySelector('.primary-navigation')) {
            return;
        }
        var h = document.createElement('div');
        h.className = 'mx-resizer';
        h.setAttribute('role', 'separator');
        h.setAttribute('aria-orientation', 'vertical');
        h.setAttribute('aria-label', C.label);
        h.setAttribute('aria-valuemin', C.min);
        h.setAttribute('aria-valuemax', C.max);
        h.setAttribute('tabindex', '0');
        h.title = C.title;
        document.body.appendChild(h);

        // Collapse / expand button at the left of the top bar.
        var t = document.createElement('button');
        t.type = 'button';
        t.className = 'mx-navtoggle';
        t.innerHTML = '<span class="mx-navtoggle-bars" aria-hidden="true"></span>';
        function syncToggle() {
            var label = collapsed ? C.expand : C.collapse;
            t.setAttribute('aria-label', label);
            t.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            t.title = label;
        }
        syncToggle();
        var bar = document.querySelector('nav.navbar.fixed-top');
        if (bar) { bar.insertBefore(t, bar.firstChild); }
        t.addEventListener('click', function() {
            collapsed = !collapsed;
            try {
                if (collapsed) { window.localStorage.setItem(CKEY, '1'); } else { window.localStorage.removeItem(CKEY); }
            } catch (e) { /* ignore */ }
            applyState();
            syncToggle();
            window.setTimeout(function() { window.dispatchEvent(new Event('resize')); }, 260);
        });

        function set(v) {
            if (collapsed) { return; }
            width = apply(clamp(v));
            h.setAttribute('aria-valuenow', width);
        }
        function done() {
            save(width);
            window.dispatchEvent(new Event('resize'));
        }
        set(width);

        var dragging = false;
        h.addEventListener('pointerdown', function(e) {
            if (e.button !== 0) { return; }
            e.preventDefault();
            dragging = true;
            h.setPointerCapture(e.pointerId);
            h.classList.add('is-dragging');
            document.body.classList.add('mx-resizing');
        });
        h.addEventListener('pointermove', function(e) {
            if (dragging) { set(e.clientX); }
        });
        function stop() {
            if (!dragging) { return; }
            dragging = false;
            h.classList.remove('is-dragging');
            document.body.classList.remove('mx-resizing');
            done();
        }
        h.addEventListener('pointerup', stop);
        h.addEventListener('pointercancel', stop);
        h.addEventListener('dblclick', function() { set(C.def); done(); });
        h.addEventListener('keydown', function(e) {
            var step = e.shiftKey ? 48 : 16;
            if (e.key === 'ArrowLeft') { set(width - step); }
            else if (e.key === 'ArrowRight') { set(width + step); }
            else if (e.key === 'Home') { set(C.min); }
            else if (e.key === 'End') { set(C.max); }
            else { return; }
            e.preventDefault();
            done();
        });
    });
})();
</script>
HTML;
        return $output;
    }
}
