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

namespace tool_sahak\event;

use tool_sahak\api;

/**
 * Tests for the events of tool_sahak.
 *
 * @package    tool_sahak
 * @copyright  2026 Sahak
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(entry_created::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(entry_updated::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(entry_deleted::class)]
final class events_test extends \advanced_testcase {
    /**
     * Test the entry_created event.
     */
    public function test_entry_created(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();

        $sink = $this->redirectEvents();
        $id = api::insert((object)['courseid' => $course->id, 'name' => 'testname1']);
        $events = $sink->get_events();
        $sink->close();

        $this->assertCount(1, $events);
        $event = reset($events);
        $this->assertInstanceOf(entry_created::class, $event);
        $this->assertEquals(\context_course::instance($course->id), $event->get_context());
        $this->assertEquals($id, $event->objectid);
        $this->assertEquals($course->id, $event->courseid);
        $this->assertNotEmpty($event->get_description());
        $this->assertEquals(
            new \moodle_url('/admin/tool/sahak/index.php', ['id' => $course->id]),
            $event->get_url()
        );
    }

    /**
     * Test the entry_updated event.
     */
    public function test_entry_updated(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $id = api::insert((object)['courseid' => $course->id, 'name' => 'testname1']);

        $sink = $this->redirectEvents();
        api::update((object)['id' => $id, 'name' => 'testname2']);
        $events = $sink->get_events();
        $sink->close();

        $this->assertCount(1, $events);
        $event = reset($events);
        $this->assertInstanceOf(entry_updated::class, $event);
        $this->assertEquals($id, $event->objectid);
        $this->assertEquals('testname2', $event->get_record_snapshot('tool_sahak', $id)->name);
    }

    /**
     * Test the entry_deleted event.
     */
    public function test_entry_deleted(): void {
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $id = api::insert((object)['courseid' => $course->id, 'name' => 'testname1']);

        $sink = $this->redirectEvents();
        api::delete($id);
        $events = $sink->get_events();
        $sink->close();

        $this->assertCount(1, $events);
        $event = reset($events);
        $this->assertInstanceOf(entry_deleted::class, $event);
        $this->assertEquals($id, $event->objectid);
        $this->assertEquals('testname1', $event->get_record_snapshot('tool_sahak', $id)->name);
    }
}
