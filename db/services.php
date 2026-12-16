<?php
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
 * Web service definitions for tool_sahak.
 *
 * @package    tool_sahak
 * @copyright  2026 Sahak
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'tool_sahak_delete_entry' => [
        'classname' => \tool_sahak\external\delete_entry::class,
        'description' => 'Delete an entry',
        'type' => 'write',
        'capabilities' => 'tool/sahak:edit',
        'ajax' => true,
    ],
    'tool_sahak_get_entries_list' => [
        'classname' => \tool_sahak\external\get_entries_list::class,
        'description' => 'Data for the template that lists the entries of a course',
        'type' => 'read',
        'capabilities' => 'tool/sahak:view',
        'ajax' => true,
    ],
];
