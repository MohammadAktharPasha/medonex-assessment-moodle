// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Snapshot gallery: click a thumbnail to enlarge it, filter by flag type.
 *
 * @module     quizaccess_medonexflags/gallery
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define(['core/modal'], function(Modal) {
    'use strict';

    return {
        /**
         * Wire up the gallery on the attempt detail page.
         */
        init: function() {
            document.addEventListener('click', function(e) {
                var link = e.target.closest('[data-medonexflags-enlarge]');
                if (!link) {
                    return;
                }
                e.preventDefault();
                var img = document.createElement('img');
                img.src = link.getAttribute('href');
                img.alt = link.getAttribute('data-title');
                img.className = 'img-fluid w-100';
                Modal.create({
                    title: link.getAttribute('data-title'),
                    body: img.outerHTML,
                    large: true,
                    show: true,
                    removeOnClose: true
                });
            });

            var filter = document.getElementById('medonexflags-filter');
            if (filter) {
                filter.addEventListener('change', function() {
                    var type = filter.value;
                    document.querySelectorAll('[data-medonexflags-type]').forEach(function(el) {
                        el.classList.toggle('d-none', type !== '' && el.getAttribute('data-medonexflags-type') !== type);
                    });
                });
            }
        }
    };
});
