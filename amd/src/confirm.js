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
 * Ask for confirmation before deleting an entry.
 *
 * @module     tool_sahak/confirm
 * @copyright  2026 Sahak
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {deleteCancelPromise} from 'core/notification';
import {getString} from 'core/str';

const SELECTORS = {
    deleteLink: '[data-action="tool_sahak-delete"]',
};

let registered = false;

/**
 * Register the click listener on the delete links.
 */
export const init = () => {
    if (registered) {
        return;
    }
    registered = true;

    document.addEventListener('click', (e) => {
        const link = e.target.closest(SELECTORS.deleteLink);
        if (!link) {
            return;
        }
        e.preventDefault();

        deleteCancelPromise(
            getString('delete'),
            getString('confirmdeleteentry', 'tool_sahak'),
            getString('delete'),
            {triggerElement: link},
        )
        .then(() => {
            window.location.href = link.href;
            return;
        })
        .catch(() => {
            // The user cancelled.
            return;
        });
    });
};
