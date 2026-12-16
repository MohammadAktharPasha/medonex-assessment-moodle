<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_medonex_report\pdf;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/pdflib.php');

/**
 * Moodle PDF document with the Medonex footer on every page.
 *
 * @package    local_medonex_report
 * @copyright  2026 Medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class document extends \pdf {

    /** @var string text on the left of the footer */
    public $footerleft = '';

    /** @var string text in the middle of the footer */
    public $footercentre = '';

    /**
     * Constructor: as Moodle's pdf, without TCPDF's "Powered by" link on the last page.
     *
     * @param string $orientation
     * @param string $unit
     * @param string $format
     */
    public function __construct($orientation = 'P', $unit = 'mm', $format = 'A4') {
        parent::__construct($orientation, $unit, $format);
        $this->tcpdflink = false;
    }

    /**
     * Footer: thin line, left text, centre text, page x of y.
     */
    public function Footer() { // phpcs:ignore moodle.NamingConventions.ValidFunctionName.LowercaseMethod
        $y = $this->getPageHeight() - 12;
        $this->SetDrawColor(210, 214, 220);
        $this->SetLineWidth(0.2);
        $this->Line(15, $y, $this->getPageWidth() - 15, $y);
        $this->SetFont('freesans', '', 7.5);
        $this->SetTextColor(110, 117, 128);
        $this->SetXY(15, $y + 1.5);
        $this->Cell(80, 4, $this->footerleft, 0, 0, 'L');
        $this->SetXY(70, $y + 1.5);
        $this->Cell(70, 4, $this->footercentre, 0, 0, 'C');
        $this->SetXY($this->getPageWidth() - 55, $y + 1.5);
        $this->Cell(40, 4, get_string('page') . ' ' . $this->getAliasNumPage() . ' / ' . $this->getAliasNbPages(),
                0, 0, 'R');
    }
}
