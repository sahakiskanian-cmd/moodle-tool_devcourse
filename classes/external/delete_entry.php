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

namespace tool_sahak\external;

use context_course;
use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_value;
use tool_sahak\api;

/**
 * Web service tool_sahak_delete_entry: deletes an entry.
 *
 * @package    tool_sahak
 * @copyright  2026 Sahak
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class delete_entry extends external_api {
    /**
     * Describes the parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'id' => new external_value(PARAM_INT, 'Id of the entry'),
        ]);
    }

    /**
     * Delete an entry.
     *
     * @param int $id Id of the entry
     */
    public static function execute(int $id): void {
        ['id' => $id] = self::validate_parameters(self::execute_parameters(), ['id' => $id]);

        $entry = api::retrieve($id);
        $context = context_course::instance($entry->courseid);
        self::validate_context($context);
        require_capability('tool/sahak:edit', $context);

        api::delete($entry->id);
    }

    /**
     * Describes the return value: nothing.
     *
     * @return null
     */
    public static function execute_returns() {
        return null;
    }
}
