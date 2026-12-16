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
 * Ask for confirmation, then delete an entry with AJAX and re-render the list.
 *
 * @module     tool_sahak/confirm
 * @copyright  2026 Sahak
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {call as fetchMany} from 'core/ajax';
import {deleteCancelPromise, exception as displayException} from 'core/notification';
import {getString} from 'core/str';
import Templates from 'core/templates';

const SELECTORS = {
    deleteLink: '[data-action="tool_sahak-delete"]',
    region: '[data-region="tool_sahak-entries-list"]',
};

let registered = false;

/**
 * Delete the entry and fetch the new data for the list, in one request.
 *
 * @param {Number} entryid
 * @param {Number} courseid
 * @returns {Promise<Object>} Data for the template tool_sahak/entries_list
 */
const deleteEntry = (entryid, courseid) => Promise.all(fetchMany([
    {methodname: 'tool_sahak_delete_entry', args: {id: entryid}},
    {methodname: 'tool_sahak_get_entries_list', args: {courseid}},
])).then((responses) => responses[1]);

/**
 * Re-render the list of entries.
 *
 * @param {HTMLElement} region
 * @param {Object} data
 */
const reloadList = async(region, data) => {
    const {html, js} = await Templates.renderForPromise('tool_sahak/entries_list', data);
    Templates.replaceNode(region, html, js);
};

/**
 * Register the click listener on the delete links.
 */
export const init = () => {
    if (registered) {
        return;
    }
    registered = true;

    document.addEventListener('click', async(e) => {
        const link = e.target.closest(SELECTORS.deleteLink);
        const region = link?.closest(SELECTORS.region);
        if (!region) {
            return;
        }
        e.preventDefault();

        try {
            await deleteCancelPromise(
                getString('delete'),
                getString('confirmdeleteentry', 'tool_sahak'),
                getString('delete'),
                {triggerElement: link},
            );
        } catch {
            // The user cancelled.
            return;
        }

        try {
            const data = await deleteEntry(parseInt(link.dataset.entryid, 10), parseInt(region.dataset.courseid, 10));
            await reloadList(region, data);
        } catch (error) {
            displayException(error);
        }
    });
};
