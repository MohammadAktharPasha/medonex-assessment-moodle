<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_medonex_report\pdf;

use local_medonex_report\proctoring;

/**
 * Draws the HSH-style competency report PDF for one stored result.
 *
 * Two versions:
 *  - candidate: wrong / unanswered questions with the candidate's answer only (no correct answers).
 *  - full (admin / agency): every question with the correct answer and standard reference.
 *
 * @package    local_medonex_report
 * @copyright  2026 Medonex
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class report {

    /** Page margins (mm). */
    const LEFT = 15;
    /** Usable width (mm) of an A4 page with 15 mm margins. */
    const WIDTH = 180;
    /** Bottom limit before a page break (mm). */
    const BOTTOM = 280;

    /** Brand colours (RGB). */
    const NAVY = [15, 76, 129];
    const TEAL = [20, 150, 140];
    const GREY = [110, 117, 128];
    const LIGHT = [243, 245, 248];
    const BORDER = [214, 219, 225];
    const TEXT = [33, 37, 41];

    /** Colours per band / outcome / status. */
    const COLOURS = [
        'proficient' => [46, 125, 50], 'competent' => [21, 101, 192],
        'needsreview' => [230, 145, 0], 'notcompetent' => [198, 40, 40],
        'pass' => [46, 125, 50], 'fail' => [198, 40, 40], 'nopassmark' => [110, 117, 128], 'pending' => [110, 117, 128],
        'correct' => [46, 125, 50], 'partial' => [230, 145, 0], 'wrong' => [198, 40, 40], 'blank' => [110, 117, 128],
    ];

    /** @var document */
    protected $pdf;
    /** @var \stdClass local_medonex_result row */
    protected $r;
    /** @var bool full (admin) version */
    protected $full;
    /** @var \stdClass */
    protected $user;
    /** @var \stdClass */
    protected $quiz;
    /** @var \stdClass */
    protected $course;

    /**
     * Build the PDF.
     *
     * @param int $resultid local_medonex_result.id
     * @param bool $full true for the admin version with correct answers
     * @return array [pdf content as a string, suggested file name]
     */
    public static function generate(int $resultid, bool $full = false): array {
        $report = new self($resultid, $full);
        return [$report->render(), $report->filename()];
    }

    /**
     * Constructor.
     *
     * @param int $resultid
     * @param bool $full
     */
    protected function __construct(int $resultid, bool $full) {
        global $DB;
        $this->r = $DB->get_record('local_medonex_result', ['id' => $resultid], '*', MUST_EXIST);
        $this->full = $full;
        $this->user = $DB->get_record('user', ['id' => $this->r->userid], '*', MUST_EXIST);
        $this->quiz = $DB->get_record('quiz', ['id' => $this->r->quizid], 'id, name', MUST_EXIST);
        $this->course = $DB->get_record('course', ['id' => $this->r->courseid], 'id, fullname, shortname', MUST_EXIST);
    }

    /**
     * Suggested file name, e.g. Medonex-Report-Smith-RN-Med-Surg-Telemetry-2026-12-14.pdf
     *
     * @return string
     */
    public function filename(): string {
        $parts = ['Medonex', $this->full ? 'Full-Report' : 'Report', $this->user->lastname . '-' . $this->user->firstname,
            \core_text::substr($this->text($this->quiz->name), 0, 40), date('Y-m-d', $this->r->timefinish)];
        $name = preg_replace('/[^A-Za-z0-9\-]+/', '-', implode('-', $parts));
        return trim(preg_replace('/-+/', '-', $name), '-') . '.pdf';
    }

    /**
     * Draw every section and return the PDF as a string.
     *
     * @return string
     */
    protected function render(): string {
        $this->pdf = new document('P', 'mm', 'A4');
        $pdf = $this->pdf;
        $pdf->SetCreator('Medonex Clinical Assessment Portal');
        $pdf->SetAuthor('Medonex');
        $pdf->SetTitle($this->text($this->quiz->name) . ' - ' . fullname($this->user));
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(true);
        $pdf->SetMargins(self::LEFT, 15, self::LEFT);
        $pdf->SetAutoPageBreak(true, 18);
        $pdf->footerleft = $this->r->certcode
                ? get_string('pdf:certificate', 'local_medonex_report') . ' ' . $this->r->certcode
                : 'Medonex Clinical Assessment Portal';
        $pdf->footercentre = $this->full
                ? get_string('pdf:confidential', 'local_medonex_report')
                : get_string('pdf:generated', 'local_medonex_report', userdate(time(), get_string('strftimedatefullshort', 'langconfig')));
        $pdf->AddPage();

        $this->header();
        $this->banner();
        $this->candidate_box();
        $this->tiles();
        foreach (['category' => 'bycategory', 'skill' => 'byskill', 'level' => 'bylevel'] as $type => $key) {
            $this->group_table($type, get_string($key, 'local_medonex_report'));
        }
        $this->proctoring();
        if ($this->full) {
            $this->all_questions();
        } else {
            $this->incorrect_responses();
        }
        $this->notes();

        return $pdf->Output('', 'S');
    }

    // Drawing helpers.

    /**
     * Set the fill, draw or text colour.
     *
     * @param string $what fill, draw or text
     * @param array $rgb
     */
    protected function colour(string $what, array $rgb): void {
        $method = 'Set' . ucfirst($what) . 'Color';
        $this->pdf->$method($rgb[0], $rgb[1], $rgb[2]);
    }

    /**
     * Font shortcut.
     *
     * @param float $size
     * @param string $style '', 'B', 'I'
     * @param array $rgb
     */
    protected function font(float $size, string $style = '', array $rgb = self::TEXT): void {
        $this->pdf->SetFont('freesans', $style, $size);
        $this->colour('text', $rgb);
    }

    /**
     * Start a new page if fewer than $needed mm are left.
     *
     * @param float $needed
     */
    protected function need(float $needed): void {
        if ($this->pdf->GetY() + $needed > self::BOTTOM) {
            $this->pdf->AddPage();
        }
    }

    /**
     * Section heading with a teal accent.
     *
     * @param string $text
     * @param float $after space needed after the heading (keeps the heading with its first row)
     */
    protected function section(string $text, float $after = 20): void {
        $pdf = $this->pdf;
        $pdf->Ln(5);
        $this->need(10 + $after);
        $y = $pdf->GetY();
        $this->colour('fill', self::TEAL);
        $pdf->Rect(self::LEFT, $y + 0.8, 1.6, 5, 'F');
        $this->font(12, 'B', self::NAVY);
        $pdf->SetXY(self::LEFT + 4, $y);
        $pdf->Cell(self::WIDTH - 4, 6.5, $text, 0, 1, 'L');
        $pdf->Ln(1.5);
    }

    /**
     * Small coloured label (badge).
     *
     * @param float $x
     * @param float $y
     * @param string $text
     * @param array $rgb
     * @param float $w width, 0 = fit text
     * @return float width used
     */
    protected function badge(float $x, float $y, string $text, array $rgb, float $w = 0): float {
        $pdf = $this->pdf;
        $this->font(7.5, 'B', [255, 255, 255]);
        $w = $w ?: $pdf->GetStringWidth($text) + 4;
        $this->colour('fill', $rgb);
        $pdf->RoundedRect($x, $y, $w, 4.6, 1.2, '1111', 'F');
        $pdf->SetXY($x, $y + 0.1);
        $pdf->Cell($w, 4.4, $text, 0, 0, 'C');
        return $w;
    }

    /**
     * Band / outcome / status text.
     *
     * @param string $prefix band, outcome or status
     * @param string $key
     * @return string
     */
    protected function label(string $prefix, string $key): string {
        return get_string($prefix . ':' . $key, 'local_medonex_report');
    }

    /**
     * Percentage rounded to a whole number.
     *
     * @param float $pct
     * @return string
     */
    protected function pct($pct): string {
        return round((float) $pct) . '%';
    }

    /**
     * Number without trailing zeros.
     *
     * @param float $n
     * @return string
     */
    protected function num($n): string {
        return rtrim(rtrim(number_format((float) $n, 2, '.', ''), '0'), '.');
    }

    /**
     * Date in the report's format, or a dash.
     *
     * @param int $time
     * @param bool $withtime
     * @return string
     */
    protected function date(int $time, bool $withtime = true): string {
        if (!$time) {
            return '-';
        }
        return userdate($time, get_string($withtime ? 'strftimedatetimeshort' : 'strftimedatefullshort', 'langconfig'));
    }

    /**
     * Stored question / answer text with single spaces. The stored text is already plain
     * text, so characters such as < and > are kept (e.g. "tags like <resume_A>").
     *
     * @param string|null $text
     * @return string
     */
    protected function plain(?string $text): string {
        return trim(preg_replace('/\s+/u', ' ', (string) $text));
    }

    /**
     * Course or exam name as plain text (no HTML escaping such as &amp;).
     *
     * @param string $text
     * @return string
     */
    protected function text(string $text): string {
        return html_entity_decode(format_string($text, true, ['escape' => false]), ENT_QUOTES, 'UTF-8');
    }

    // Sections.

    /**
     * Brand bar, Medonex name or logo, exam title and the score ring.
     */
    protected function header(): void {
        $pdf = $this->pdf;
        $this->colour('fill', self::NAVY);
        $pdf->Rect(0, 0, $pdf->getPageWidth(), 4, 'F');
        $this->colour('fill', self::TEAL);
        $pdf->Rect(0, 4, $pdf->getPageWidth(), 1, 'F');

        // Logo (Site administration > Appearance > Logos) or the Medonex name.
        $top = 11;
        $logo = $this->logo_file();
        if ($logo) {
            $pdf->Image($logo, self::LEFT, $top, 0, 12, '', '', '', true, 300);
        } else {
            $this->font(20, 'B', self::NAVY);
            $pdf->SetXY(self::LEFT, $top);
            $pdf->Cell(60, 9, 'MEDONEX', 0, 0, 'L');
        }
        $this->font(8, '', self::GREY);
        $pdf->SetXY(self::LEFT, $top + 12);
        $pdf->Cell(110, 4, get_string($this->full ? 'pdf:fulltitle' : 'pdf:title', 'local_medonex_report'), 0, 1, 'L');

        // Exam title (wraps, never runs into the score ring).
        $pdf->SetXY(self::LEFT, $top + 19);
        $this->font(15, 'B', self::TEXT);
        $pdf->MultiCell(122, 7, $this->text($this->quiz->name), 0, 'L', false, 1);
        $this->font(9, '', self::GREY);
        $pdf->SetX(self::LEFT);
        $pdf->MultiCell(122, 5, $this->text($this->course->fullname), 0, 'L', false, 1);
        $titlebottom = $pdf->GetY();

        // Score ring.
        $cx = 175;
        $cy = $top + 21;
        $radius = 17;
        $colour = self::COLOURS[$this->r->band] ?? self::NAVY;
        $this->colour('fill', [229, 233, 238]);
        $pdf->Circle($cx, $cy, $radius, 0, 360, 'F');
        $pct = max(0, min(100, (float) $this->r->scorepct));
        if ($pct > 0) {
            $this->colour('fill', $colour);
            if ($pct >= 99.95) {
                $pdf->Circle($cx, $cy, $radius, 0, 360, 'F');
            } else {
                $pdf->PieSector($cx, $cy, $radius, 0, $pct * 3.6, 'F', true, 90);
            }
        }
        $this->colour('fill', [255, 255, 255]);
        $pdf->Circle($cx, $cy, $radius - 4.5, 0, 360, 'F');
        $this->font(17, 'B', self::TEXT);
        $pdf->SetXY($cx - 15, $cy - 6);
        $pdf->Cell(30, 8, $this->pct($pct), 0, 0, 'C');
        $this->font(7, '', self::GREY);
        $pdf->SetXY($cx - 15, $cy + 1.5);
        $pdf->Cell(30, 4, get_string('score', 'local_medonex_report'), 0, 0, 'C');
        $this->font(8, '', self::GREY);
        $pdf->SetXY($cx - 25, $cy + $radius + 1.5);
        $passtext = $this->r->passpct > 0
                ? get_string('passmark', 'local_medonex_report') . ': ' . $this->pct($this->r->passpct)
                : get_string('outcome:nopassmark', 'local_medonex_report');
        $pdf->Cell(50, 4, $passtext, 0, 0, 'C');

        $pdf->SetY(max($titlebottom, $cy + $radius + 7) + 2);
    }

    /**
     * Pass / fail banner with the proficiency band.
     */
    protected function banner(): void {
        $pdf = $this->pdf;
        $outcome = $this->r->outcome;
        $rgb = self::COLOURS[$outcome] ?? self::GREY;
        $y = $pdf->GetY();
        $this->colour('fill', $rgb);
        $pdf->RoundedRect(self::LEFT, $y, self::WIDTH, 11, 2, '1111', 'F');
        $this->font(13, 'B', [255, 255, 255]);
        $pdf->SetXY(self::LEFT + 5, $y + 1.5);
        $pdf->Cell(90, 8, \core_text::strtoupper(get_string('pdf:outcome:' . $outcome, 'local_medonex_report')), 0, 0, 'L');
        $this->font(9.5, '', [255, 255, 255]);
        $pdf->SetXY(self::LEFT + 90, $y + 1.5);
        $pdf->Cell(self::WIDTH - 95, 8, get_string('band', 'local_medonex_report') . ': ' .
                $this->label('band', $this->r->band), 0, 0, 'R');
        $pdf->SetY($y + 15);
    }

    /**
     * Candidate and exam details in two columns.
     */
    protected function candidate_box(): void {
        $pdf = $this->pdf;
        $p = 'local_medonex_report';
        $validuntil = '-';
        if ($this->r->certcode) {
            $validuntil = $this->r->validuntil ? $this->date((int) $this->r->validuntil, false) : get_string('neverexpires', $p);
        }
        $left = [
            get_string('candidate', $p) => fullname($this->user),
            get_string('email') => $this->user->email,
            get_string('agency', $p) => $this->r->agency ?: '-',
            get_string('discipline', $p) => $this->r->discipline ?: '-',
            get_string('contacthours', $p) => $this->num($this->r->contacthours),
        ];
        $right = [
            get_string('assigned', $p) => $this->date((int) $this->r->timeassigned),
            get_string('started', $p) => $this->date((int) $this->r->timestart),
            get_string('finished', $p) => $this->date((int) $this->r->timefinish),
            get_string('certcode', $p) => $this->r->certcode ?: '-',
            get_string('validuntil', $p) => $validuntil,
        ];
        $rows = max(count($left), count($right));
        $h = $rows * 5.6 + 5;
        $this->need($h);
        $y = $pdf->GetY();
        $this->colour('fill', self::LIGHT);
        $this->colour('draw', self::BORDER);
        $pdf->SetLineWidth(0.2);
        $pdf->RoundedRect(self::LEFT, $y, self::WIDTH, $h, 2, '1111', 'DF');
        foreach ([[$left, self::LEFT + 4], [$right, self::LEFT + 94]] as [$items, $x]) {
            $yy = $y + 2.5;
            foreach ($items as $k => $v) {
                $this->font(8, '', self::GREY);
                $pdf->SetXY($x, $yy);
                $pdf->Cell(30, 5.6, $k, 0, 0, 'L');
                $this->font(9, 'B', self::TEXT);
                $pdf->SetXY($x + 30, $yy);
                $pdf->Cell(52, 5.6, $pdf->GetStringWidth((string) $v) > 52 ? shorten_text((string) $v, 34) : (string) $v,
                        0, 0, 'L');
                $yy += 5.6;
            }
        }
        $pdf->SetY($y + $h + 4);
    }

    /**
     * Four tiles: score, incorrect answers, not answered, time taken.
     */
    protected function tiles(): void {
        $pdf = $this->pdf;
        $p = 'local_medonex_report';
        $tiles = [
            [$this->r->numcorrect . ' / ' . $this->r->numquestions, get_string('pdf:tile:score', $p), self::COLOURS['correct']],
            [(string) ($this->r->numwrong + $this->r->numpartial), get_string('pdf:tile:incorrect', $p), self::COLOURS['wrong']],
            [(string) $this->r->numblank, get_string('notanswered', $p), self::GREY],
            [$this->duration((int) $this->r->timetaken), get_string('timetaken', $p), self::NAVY],
        ];
        $gap = 4;
        $w = (self::WIDTH - 3 * $gap) / 4;
        $h = 19;
        $this->need($h);
        $y = $pdf->GetY();
        foreach ($tiles as $i => [$value, $label, $rgb]) {
            $x = self::LEFT + $i * ($w + $gap);
            $this->colour('fill', [255, 255, 255]);
            $this->colour('draw', self::BORDER);
            $pdf->RoundedRect($x, $y, $w, $h, 2, '1111', 'DF');
            $this->colour('fill', $rgb);
            $pdf->RoundedRect($x, $y, 1.6, $h, 0.8, '1001', 'F');
            $this->font(15, 'B', $rgb);
            $pdf->SetXY($x + 3, $y + 3);
            $pdf->Cell($w - 5, 8, $value, 0, 0, 'C');
            $this->font(8, '', self::GREY);
            $pdf->SetXY($x + 3, $y + 12);
            $pdf->Cell($w - 5, 4, $label, 0, 0, 'C');
        }
        $pdf->SetY($y + $h + 1);
    }

    /**
     * "12 min 30 s".
     *
     * @param int $seconds
     * @return string
     */
    protected function duration(int $seconds): string {
        $h = intdiv($seconds, 3600);
        $m = intdiv($seconds % 3600, 60);
        $s = $seconds % 60;
        if ($h) {
            return "{$h} h {$m} min";
        }
        return $m ? "{$m} min {$s} s" : "{$s} s";
    }

    /**
     * Category / skill / level table with coloured bars.
     *
     * @param string $type category, skill or level
     * @param string $title
     */
    protected function group_table(string $type, string $title): void {
        global $DB;
        $groups = $DB->get_records('local_medonex_result_grp', ['resultid' => $this->r->id, 'grouptype' => $type], 'sortorder');
        if (!$groups) {
            return;
        }
        $pdf = $this->pdf;
        $p = 'local_medonex_report';
        $cols = [72, 22, 16, 42, 28]; // Name, correct, %, bar, band.
        $this->section($title, 16);

        $drawhead = function() use ($pdf, $cols, $p) {
            $this->colour('fill', self::NAVY);
            $this->font(8, 'B', [255, 255, 255]);
            $pdf->SetX(self::LEFT);
            $heads = [get_string('group', $p), get_string('correct', $p), get_string('percent', $p), '',
                get_string('band', $p)];
            foreach ($heads as $i => $text) {
                $pdf->Cell($cols[$i], 6.5, $text, 0, 0, $i === 0 ? 'L' : 'C', true);
            }
            $pdf->Ln();
        };
        $drawhead();

        $odd = false;
        foreach ($groups as $g) {
            $this->font(8.5, '', self::TEXT);
            $lines = max(1, $pdf->getNumLines($g->groupname, $cols[0] - 2));
            $h = max(7, $lines * 4.4 + 2.6);
            if ($pdf->GetY() + $h > self::BOTTOM) {
                $pdf->AddPage();
                $drawhead();
            }
            $y = $pdf->GetY();
            $odd = !$odd;
            $this->colour('fill', $odd ? [255, 255, 255] : self::LIGHT);
            $pdf->Rect(self::LEFT, $y, self::WIDTH, $h, 'F');

            $pdf->SetXY(self::LEFT + 1, $y + 1.3);
            $pdf->MultiCell($cols[0] - 2, 4.4, $g->groupname, 0, 'L', false, 0);
            $x = self::LEFT + $cols[0];
            $pdf->SetXY($x, $y);
            $pdf->Cell($cols[1], $h, $g->numcorrect . ' / ' . $g->numquestions, 0, 0, 'C');
            $this->font(8.5, 'B', self::TEXT);
            $pdf->Cell($cols[2], $h, $this->pct($g->pct), 0, 0, 'C');

            // Bar.
            $bx = $x + $cols[1] + $cols[2] + 2;
            $bw = $cols[3] - 4;
            $by = $y + $h / 2 - 1.6;
            $this->colour('fill', [229, 233, 238]);
            $pdf->RoundedRect($bx, $by, $bw, 3.2, 1.2, '1111', 'F');
            $fill = $bw * max(0, min(100, (float) $g->pct)) / 100;
            if ($fill > 0.5) {
                $this->colour('fill', self::COLOURS[$g->band] ?? self::NAVY);
                $pdf->RoundedRect($bx, $by, $fill, 3.2, 1.2, '1111', 'F');
            }

            // Band.
            $this->font(8, 'B', self::COLOURS[$g->band] ?? self::TEXT);
            $pdf->SetXY($x + $cols[1] + $cols[2] + $cols[3], $y);
            $pdf->Cell($cols[4], $h, $this->label('band', $g->band), 0, 0, 'C');
            $pdf->SetY($y + $h);
        }
    }

    /**
     * Proctoring summary.
     */
    protected function proctoring(): void {
        $s = proctoring::summary($this->r);
        $p = 'local_medonex_report';
        $yes = get_string('yes');
        $no = get_string('no');
        $rows = [];
        if (!$s->kopere && !$s->webcam) {
            $rows[] = [get_string('pdf:proctoring', $p), get_string('pdf:notproctored', $p), self::GREY];
        }
        if ($s->kopere) {
            $rows[] = [get_string('pdf:contract', $p), $s->contract === null ? '-' : ($s->contract ? $yes : $no),
                $s->contract ? self::COLOURS['pass'] : self::GREY];
            $rows[] = [get_string('pdf:fullscreenexits', $p), (string) $s->fullscreenexits,
                $s->fullscreenexits ? self::COLOURS['needsreview'] : self::COLOURS['pass']];
            $rows[] = [get_string('pdf:focuslosses', $p), (string) $s->focuslosses,
                $s->focuslosses ? self::COLOURS['needsreview'] : self::COLOURS['pass']];
            $blocked = $no;
            if ($s->blocked) {
                $blocked = $yes . ($s->blockedreason ? ' (' . $s->blockedreason . ')' : '') .
                        ($s->unlocked ? ' - ' . get_string('pdf:unlocked', $p) : '');
            }
            $rows[] = [get_string('pdf:blocked', $p), $blocked, $s->blocked ? self::COLOURS['fail'] : self::COLOURS['pass']];
        }
        if ($s->webcam) {
            $rows[] = [get_string('pdf:snapshots', $p), (string) $s->snapshots, self::NAVY];
        }

        $this->section(get_string('pdf:proctoringsummary', $p), count($rows) * 6);
        $pdf = $this->pdf;
        $odd = false;
        foreach ($rows as [$label, $value, $rgb]) {
            $this->need(6.5);
            $y = $pdf->GetY();
            $odd = !$odd;
            $this->colour('fill', $odd ? [255, 255, 255] : self::LIGHT);
            $pdf->Rect(self::LEFT, $y, self::WIDTH, 6.5, 'F');
            $this->font(8.5, '', self::TEXT);
            $pdf->SetXY(self::LEFT + 1, $y);
            $pdf->Cell(110, 6.5, $label, 0, 0, 'L');
            $this->font(8.5, 'B', $rgb);
            $pdf->Cell(69, 6.5, $value, 0, 1, 'R');
        }
    }

    /**
     * Candidate version: wrong and unanswered questions with the candidate's answer (no correct answers).
     */
    protected function incorrect_responses(): void {
        global $DB;
        $p = 'local_medonex_report';
        $questions = $DB->get_records_select('local_medonex_result_q', "resultid = :rid AND status <> 'correct'",
                ['rid' => $this->r->id], 'slot');
        $this->section(get_string('pdf:incorrectresponses', $p, count($questions)), 18);
        $pdf = $this->pdf;
        if (!$questions) {
            $this->font(9, 'I', self::GREY);
            $pdf->SetX(self::LEFT);
            $pdf->Cell(self::WIDTH, 6, get_string('pdf:allcorrect', $p), 0, 1, 'L');
            return;
        }
        $n = 0;
        $positions = $this->question_positions();
        foreach ($questions as $q) {
            $n++;
            $this->question_block($q, $positions[$q->slot] ?? $n, false);
        }
    }

    /**
     * Full version: every question with the correct answer and labels.
     */
    protected function all_questions(): void {
        global $DB;
        $questions = $DB->get_records('local_medonex_result_q', ['resultid' => $this->r->id], 'slot');
        $this->section(get_string('byquestion', 'local_medonex_report'), 18);
        $positions = $this->question_positions();
        foreach ($questions as $q) {
            $this->question_block($q, $positions[$q->slot] ?? 0, true);
        }
    }

    /**
     * Question number as the candidate saw it (1, 2, 3 ...), keyed by slot.
     *
     * @return array slot => number
     */
    protected function question_positions(): array {
        global $DB;
        $slots = $DB->get_fieldset_select('local_medonex_result_q', 'slot', 'resultid = :rid', ['rid' => $this->r->id]);
        sort($slots);
        $positions = [];
        foreach (array_values($slots) as $i => $slot) {
            $positions[$slot] = $i + 1;
        }
        return $positions;
    }

    /**
     * One question: number, labels, text, candidate answer (and correct answer in the full version).
     *
     * @param \stdClass $q local_medonex_result_q row
     * @param int $number
     * @param bool $full
     */
    protected function question_block(\stdClass $q, int $number, bool $full): void {
        $pdf = $this->pdf;
        $p = 'local_medonex_report';
        $text = $this->plain($q->questiontext);
        $response = $q->status === 'blank' ? get_string('status:blank', $p) : $this->plain($q->response);

        // Keep a question on one page when it fits.
        $this->font(9, '', self::TEXT);
        $needed = 10 + $pdf->getStringHeight(self::WIDTH - 10, $text);
        $this->font(8.5, 'B', self::TEXT);
        $needed += $pdf->getStringHeight(self::WIDTH - 42, $response) + 1;
        if ($full) {
            $needed += $pdf->getStringHeight(self::WIDTH - 42, $this->plain($q->rightanswer)) + 1;
        }
        $this->need(min($needed, 90));

        $y = $pdf->GetY() + 1.5;
        // Number and status.
        $this->colour('fill', self::NAVY);
        $pdf->RoundedRect(self::LEFT, $y, 8, 5, 1.2, '1111', 'F');
        $this->font(8, 'B', [255, 255, 255]);
        $pdf->SetXY(self::LEFT, $y + 0.2);
        $pdf->Cell(8, 4.6, (string) $number, 0, 0, 'C');
        $x = self::LEFT + 10;
        $x += $this->badge($x, $y + 0.2, $this->label('status', $q->status), self::COLOURS[$q->status] ?? self::GREY) + 2;

        // Labels line: category - skill - level (- code - standard in full version).
        $meta = [$q->categoryname];
        if ($q->skillarea !== '') {
            $meta[] = $q->skillarea;
        }
        if ($q->proficiencylevel !== '') {
            $meta[] = $q->proficiencylevel;
        }
        if ($full) {
            if ($q->idnumber !== '') {
                array_unshift($meta, $q->idnumber);
            }
            if ($q->standardref !== '') {
                $meta[] = $q->standardref;
            }
            $meta[] = get_string('marks', $p) . ' ' . $this->num($q->mark) . '/' . $this->num($q->maxmark);
        }
        $this->font(7.5, '', self::GREY);
        $pdf->SetXY($x, $y);
        $pdf->Cell(self::LEFT + self::WIDTH - $x, 5, shorten_text(implode('  ·  ', $meta), 140), 0, 1, 'L');

        // Question text.
        $this->font(9, '', self::TEXT);
        $pdf->SetXY(self::LEFT + 10, $y + 6);
        $pdf->MultiCell(self::WIDTH - 10, 4.6, $text, 0, 'L', false, 1);

        // Candidate answer.
        $this->answer_line(get_string('pdf:youranswer', $p), $response,
                $q->status === 'correct' ? self::COLOURS['correct'] : ($q->status === 'blank' ? self::GREY : self::COLOURS['wrong']));
        if ($full) {
            $this->answer_line(get_string('rightanswer', $p), $this->plain($q->rightanswer), self::COLOURS['correct']);
        }

        // Divider.
        $pdf->Ln(1.5);
        $this->colour('draw', self::BORDER);
        $pdf->SetLineWidth(0.15);
        $pdf->Line(self::LEFT, $pdf->GetY(), self::LEFT + self::WIDTH, $pdf->GetY());
    }

    /**
     * "Label: answer" line under a question.
     *
     * @param string $label
     * @param string $value
     * @param array $rgb
     */
    protected function answer_line(string $label, string $value, array $rgb): void {
        $pdf = $this->pdf;
        $pdf->Ln(0.8);
        $this->font(8.5, 'B', self::GREY);
        $pdf->SetX(self::LEFT + 10);
        $pdf->Cell(32, 4.6, $label . ':', 0, 0, 'L');
        $this->font(8.5, 'B', $rgb);
        $pdf->MultiCell(self::WIDTH - 42, 4.6, $value === '' ? '-' : $value, 0, 'L', false, 1);
    }

    /**
     * Notes: how the result was decided and what the bands mean.
     */
    protected function notes(): void {
        $p = 'local_medonex_report';
        $cfg = get_config('local_medonex_report');
        $a = (object) [
            'proficient' => $this->num($cfg->band_proficient ?? 90),
            'competent' => $this->num($cfg->band_competent ?? 80),
            'needsreview' => $this->num($cfg->band_needsreview ?? 60),
        ];
        $this->section(get_string('pdf:notes', $p), 14);
        $this->font(8, '', self::GREY);
        $this->pdf->SetX(self::LEFT);
        $this->pdf->MultiCell(self::WIDTH, 4.2, get_string('pdf:notestext', $p, $a), 0, 'L', false, 1);
    }

    /**
     * Site logo file path, if one has been uploaded (Site administration > Appearance > Logos).
     *
     * @return string|null
     */
    protected function logo_file(): ?string {
        $logo = get_config('core_admin', 'logo');
        if (empty($logo)) {
            return null;
        }
        $fs = get_file_storage();
        $files = $fs->get_area_files(\context_system::instance()->id, 'core_admin', 'logo', 0, 'itemid', false);
        $file = reset($files);
        if (!$file || !in_array($file->get_mimetype(), ['image/png', 'image/jpeg'])) {
            return null;
        }
        $dir = make_request_directory();
        $path = $dir . '/logo.' . ($file->get_mimetype() === 'image/png' ? 'png' : 'jpg');
        $file->copy_content_to($path);
        return $path;
    }
}
