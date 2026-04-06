<?php
// This file is part of MuTMS suite of plugins for Moodle™ LMS.
//
// This program is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// This program is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with this program.  If not, see <https://www.gnu.org/licenses/>.

// phpcs:disable moodle.Files.BoilerplateComment.CommentEndedTooSoon

/**
 * CE Compliance block.
 *
 * @package    block_cesubmit
 * @copyright  2026 Petr Skoda
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_cesubmit extends block_base {
    /**
     * Block init.
     */
    public function init() {
        $this->title = get_string('pluginname', 'block_cesubmit');
    }

    #[\Override]
    public function get_content() {
        global $USER;

        if (isset($this->content)) {
            return $this->content;
        }

        $this->content = new stdClass();
        $this->content->text = '';
        $this->content->footer = '';

        if (!isloggedin() || isguestuser()) {
            return $this->content;
        }

        /** @var \local_cesubmit\output\my\renderer $renderer */
        $renderer = $this->page->get_renderer('local_cesubmit', 'my');
        $this->content->text = $renderer->render_block_content($USER->id);
        $this->content->footer = '';

        return $this->content;
    }

    #[\Override]
    public function applicable_formats() {
        return ['all' => true];
    }

    #[\Override]
    public function has_config() {
        return false;
    }
}
