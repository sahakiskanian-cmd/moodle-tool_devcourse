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

namespace tool_sahak\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

use moodleform;

/**
 * Form to add or edit an entry.
 *
 * Custom data: 'context' - the course context of the entry.
 *
 * @package    tool_sahak
 * @copyright  2026 Sahak
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class entry extends moodleform {
    /**
     * Form definition.
     */
    public function definition() {
        $mform = $this->_form;

        $mform->addElement('hidden', 'courseid');
        $mform->setType('courseid', PARAM_INT);

        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);

        $mform->addElement('text', 'name', get_string('name', 'tool_sahak'), ['maxlength' => 255]);
        $mform->setType('name', PARAM_NOTAGS);
        $mform->addRule('name', null, 'required', null, 'client');
        $mform->addRule('name', get_string('maximumchars', '', 255), 'maxlength', 255, 'client');

        $mform->addElement('advcheckbox', 'completed', get_string('completed', 'tool_sahak'));

        $mform->addElement('advcheckbox', 'priority', get_string('priority', 'tool_sahak'));

        $mform->addElement(
            'editor',
            'description_editor',
            get_string('description', 'tool_sahak'),
            null,
            \tool_sahak\api::editor_options($this->_customdata['context'])
        );

        $this->add_action_buttons();
    }

    /**
     * Form validation.
     *
     * @param array $data
     * @param array $files
     * @return array
     */
    public function validation($data, $files) {
        global $DB;
        $errors = parent::validation($data, $files);

        // The name must be unique within the course.
        if (
            $DB->record_exists_select(
                'tool_sahak',
                'name = :name AND id <> :id AND courseid = :courseid',
                ['name' => $data['name'], 'id' => (int)$data['id'], 'courseid' => (int)$data['courseid']]
            )
        ) {
            $errors['name'] = get_string('errornameexists', 'tool_sahak');
        }

        return $errors;
    }
}
