<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_medonex_report\output;

use html_writer;

/**
 * Small display helpers shared by the report pages.
 *
 * @package    local_medonex_report
 * @copyright  2026 Medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class helper {

    /** Badge colour per band / outcome / status. */
    const COLOURS = [
        'proficient' => 'bg-success', 'competent' => 'bg-primary',
        'needsreview' => 'bg-warning text-dark', 'notcompetent' => 'bg-danger',
        'pass' => 'bg-success', 'fail' => 'bg-danger', 'nopassmark' => 'bg-secondary', 'pending' => 'bg-secondary',
        'correct' => 'bg-success', 'partial' => 'bg-warning text-dark', 'wrong' => 'bg-danger', 'blank' => 'bg-secondary',
    ];

    /**
     * Coloured badge.
     *
     * @param string $prefix string prefix: band, outcome or status
     * @param string $key
     * @return string HTML
     */
    public static function badge(string $prefix, string $key): string {
        if ($key === '') {
            return '';
        }
        return html_writer::span(get_string($prefix . ':' . $key, 'local_medonex_report'),
                'badge ' . (self::COLOURS[$key] ?? 'bg-secondary'));
    }

    /**
     * Percentage rounded to a whole number, as on the HSH report.
     *
     * @param float $pct
     * @return string
     */
    public static function pct($pct): string {
        return round((float) $pct) . '%';
    }

    /**
     * Marks such as 5 or 2.5 without trailing zeros.
     *
     * @param float $value
     * @return string
     */
    public static function num($value): string {
        return rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
    }

    /**
     * Date or a dash.
     *
     * @param int $time
     * @return string
     */
    public static function date(int $time): string {
        return $time ? userdate($time, get_string('strftimedatetimeshort', 'langconfig')) : '-';
    }
}
