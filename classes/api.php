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

namespace tool_sahak;

use coding_exception;
use context;
use context_course;
use stdClass;

/**
 * API to work with the entries of tool_sahak.
 *
 * @package    tool_sahak
 * @copyright  2026 Sahak
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class api {
    /** @var string[] Fields that can be set when inserting or updating an entry. */
    protected const EDITABLE_FIELDS = ['name', 'completed', 'priority', 'description', 'descriptionformat'];

    /** @var string File area for files embedded in the description. */
    public const FILEAREA = 'entry';

    /**
     * Retrieve an entry.
     *
     * @param int $id Entry id
     * @param int $courseid Optional course id, the entry must belong to this course
     * @param int $strictness MUST_EXIST or IGNORE_MISSING
     * @return stdClass|false
     */
    public static function retrieve(int $id, int $courseid = 0, int $strictness = MUST_EXIST) {
        global $DB;
        $params = ['id' => $id];
        if ($courseid) {
            $params['courseid'] = $courseid;
        }
        return $DB->get_record('tool_sahak', $params, '*', $strictness);
    }

    /**
     * Insert an entry.
     *
     * @param stdClass $data Must contain courseid and name, may contain description_editor from the form
     * @return int Id of the new entry
     */
    public static function insert(stdClass $data): int {
        global $DB;
        if (empty($data->courseid)) {
            throw new coding_exception('Object data must contain property courseid');
        }
        $record = self::filter_fields($data);
        $record['courseid'] = $data->courseid;
        $record['timecreated'] = $record['timemodified'] = time();
        $id = $DB->insert_record('tool_sahak', $record);

        // Files can only be saved once the entry id is known.
        if (isset($data->description_editor)) {
            $context = context_course::instance($data->courseid);
            $data = file_postupdate_standard_editor(
                $data,
                'description',
                self::editor_options($context),
                $context,
                'tool_sahak',
                self::FILEAREA,
                $id
            );
            $DB->update_record('tool_sahak', [
                'id' => $id,
                'description' => $data->description,
                'descriptionformat' => $data->descriptionformat,
            ]);
        }

        event\entry_created::create([
            'context' => context_course::instance($data->courseid),
            'objectid' => $id,
        ])->trigger();

        return $id;
    }

    /**
     * Update an entry. Only name, completed, priority and description can be changed.
     *
     * @param stdClass $data Must contain id, may contain description_editor from the form
     */
    public static function update(stdClass $data): void {
        global $DB;
        if (empty($data->id)) {
            throw new coding_exception('Object data must contain property id');
        }
        $entry = self::retrieve($data->id);
        $context = context_course::instance($entry->courseid);
        if (isset($data->description_editor)) {
            $data = file_postupdate_standard_editor(
                $data,
                'description',
                self::editor_options($context),
                $context,
                'tool_sahak',
                self::FILEAREA,
                $data->id
            );
        }
        $record = self::filter_fields($data);
        $record['id'] = $data->id;
        $record['timemodified'] = time();
        $DB->update_record('tool_sahak', $record);

        $event = event\entry_updated::create([
            'context' => $context,
            'objectid' => $entry->id,
        ]);
        $event->add_record_snapshot('tool_sahak', self::retrieve($entry->id));
        $event->trigger();
    }

    /**
     * Delete an entry and its files. Does nothing if it does not exist.
     *
     * @param int $id Entry id
     */
    public static function delete(int $id): void {
        global $DB;
        if (!$entry = self::retrieve($id, 0, IGNORE_MISSING)) {
            return;
        }
        $DB->delete_records('tool_sahak', ['id' => $id]);
        $context = context_course::instance($entry->courseid);
        get_file_storage()->delete_area_files($context->id, 'tool_sahak', self::FILEAREA, $id);

        $event = event\entry_deleted::create([
            'context' => $context,
            'objectid' => $entry->id,
        ]);
        $event->add_record_snapshot('tool_sahak', $entry);
        $event->trigger();
    }

    /**
     * Options for the description editor.
     *
     * @param context $context Course context of the entry
     * @return array
     */
    public static function editor_options(context $context): array {
        return [
            'maxfiles' => EDITOR_UNLIMITED_FILES,
            'maxbytes' => 0,
            'context' => $context,
            'noclean' => false,
        ];
    }

    /**
     * Keep only the fields that can be inserted or updated.
     *
     * @param stdClass $data
     * @return array
     */
    protected static function filter_fields(stdClass $data): array {
        return array_intersect_key((array)$data, array_flip(static::EDITABLE_FIELDS));
    }
}
