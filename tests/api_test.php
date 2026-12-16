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

/**
 * Tests for the tool_sahak API.
 *
 * @package    tool_sahak
 * @copyright  2026 Sahak
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(api::class)]
final class api_test extends \advanced_testcase {
    /**
     * Test inserting and retrieving an entry.
     */
    public function test_insert(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();

        $id = api::insert((object)[
            'courseid' => $course->id,
            'name' => 'testname1',
            'completed' => 1,
            'priority' => 0,
        ]);

        $entry = api::retrieve($id);
        $this->assertEquals($course->id, $entry->courseid);
        $this->assertEquals('testname1', $entry->name);
        $this->assertEquals(1, $entry->completed);
        $this->assertEquals(0, $entry->priority);
        $this->assertNotEmpty($entry->timecreated);
    }

    /**
     * Test inserting an entry with the description editor and an embedded file.
     */
    public function test_insert_with_description_editor(): void {
        global $USER;
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();

        // Put a file into a draft area, as the editor would do.
        $draftitemid = file_get_unused_draft_itemid();
        get_file_storage()->create_file_from_string([
            'contextid' => \context_user::instance($USER->id)->id,
            'component' => 'user',
            'filearea' => 'draft',
            'itemid' => $draftitemid,
            'filepath' => '/',
            'filename' => 'test.txt',
        ], 'hello');

        $id = api::insert((object)[
            'courseid' => $course->id,
            'name' => 'testname1',
            'description_editor' => [
                'text' => '<p>See <a href="@@PLUGINFILE@@/test.txt">file</a></p>',
                'format' => FORMAT_HTML,
                'itemid' => $draftitemid,
            ],
        ]);

        $entry = api::retrieve($id);
        $this->assertStringContainsString('@@PLUGINFILE@@/test.txt', $entry->description);
        $this->assertEquals(FORMAT_HTML, $entry->descriptionformat);

        $context = \context_course::instance($course->id);
        $files = get_file_storage()->get_area_files($context->id, 'tool_sahak', api::FILEAREA, $id, 'id', false);
        $this->assertCount(1, $files);

        // Deleting the entry also deletes its files.
        api::delete($id);
        $files = get_file_storage()->get_area_files($context->id, 'tool_sahak', api::FILEAREA, $id, 'id', false);
        $this->assertCount(0, $files);
    }

    /**
     * Test that insert requires a course.
     */
    public function test_insert_without_course(): void {
        $this->expectException(\coding_exception::class);
        api::insert((object)['name' => 'testname1']);
    }

    /**
     * Test updating an entry.
     */
    public function test_update(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $id = api::insert((object)['courseid' => $course->id, 'name' => 'testname1']);

        api::update((object)[
            'id' => $id,
            'name' => 'testname2',
            'completed' => 1,
            // Course id can not be changed by update.
            'courseid' => $course->id + 1,
        ]);

        $entry = api::retrieve($id);
        $this->assertEquals($course->id, $entry->courseid);
        $this->assertEquals('testname2', $entry->name);
        $this->assertEquals(1, $entry->completed);
    }

    /**
     * Test retrieving with course check.
     */
    public function test_retrieve_wrong_course(): void {
        $this->resetAfterTest();
        $course1 = $this->getDataGenerator()->create_course();
        $course2 = $this->getDataGenerator()->create_course();
        $id = api::insert((object)['courseid' => $course1->id, 'name' => 'testname1']);

        $this->assertNotEmpty(api::retrieve($id, $course1->id));
        $this->assertFalse(api::retrieve($id, $course2->id, IGNORE_MISSING));

        $this->expectException(\dml_missing_record_exception::class);
        api::retrieve($id, $course2->id);
    }

    /**
     * Test deleting an entry.
     */
    public function test_delete(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $id = api::insert((object)['courseid' => $course->id, 'name' => 'testname1']);

        api::delete($id);

        $this->assertFalse(api::retrieve($id, 0, IGNORE_MISSING));
    }
}
