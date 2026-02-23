<?php

namespace RTFF\ResumeEngine;

use Smalot\PdfParser\Parser;

class ResumeParser {

    private const ACTION_VERBS = [
        'achieved', 'managed', 'developed', 'led', 'created', 'improved', 'analyzed', 'designed',
        'coordinated', 'implemented', 'orchestrated', 'streamlined', 'optimized', 'negotiated',
        'spearheaded', 'pioneered', 'executed', 'resolved', 'supervised', 'trained', 'mentored',
        'forecasted', 'budgeted', 'audited', 'calculated', 'programmed', 'engineered', 'architected',
        'deployed', 'maintained', 'troubleshot', 'collaborated', 'communicated', 'presented',
        'negotiated', 'persuaded', 'influenced', 'facilitated', 'mediated', 'resolved', 'arbitrated',
        'chaired', 'moderated', 'administer', 'allocated', 'appraised', 'assembled', 'assessed',
        'assigned', 'attained', 'authored', 'balanced', 'briefed', 'built', 'catalogued', 'clarified',
        'classified', 'coached', 'compiled', 'completed', 'composed', 'computed', 'conceptualized',
        'condensed', 'conducted', 'consolidated', 'constructed', 'consulted', 'contracted', 'controlled',
        'converted', 'convinced', 'counseled', 'critiqued', 'customized', 'debugged', 'decided',
        'defined', 'delegated', 'delivered', 'demonstrated', 'detected', 'diagnosed', 'directed',
        'discovered', 'dispatched', 'displayed', 'distributed', 'diversified', 'documented', 'doubled',
        'drafted', 'edited', 'educated', 'effected', 'eliminated', 'encouraged', 'enforced', 'enlarged',
        'established', 'estimated', 'evaluated', 'examined', 'expanded', 'expedited', 'explained',
        'extracted', 'fabricated', 'formulated', 'founded', 'generated', 'guided', 'handled', 'headed',
        'identified', 'illustrated', 'indexed', 'influenced', 'initiated', 'inspected', 'installed',
        'instituted', 'instructed', 'integrated', 'interpreted', 'interviewed', 'introduced', 'invented',
        'investigated', 'launched', 'lectured', 'logged', 'marketed', 'measured', 'mediated', 'modeled',
        'modified', 'monitored', 'motivated', 'navigated', 'operated', 'organized', 'originated',
        'overhauled', 'oversaw', 'performed', 'planned', 'prepared', 'prioritized', 'processed',
        'produced', 'promoted', 'proposed', 'proved', 'provided', 'published', 'purchased', 'qualified',
        'quantified', 'quoted', 'rated', 'recognized', 'recommended', 'reconciled', 'recorded',
        'recruited', 'redesigned', 'reduced', 'referred', 'regained', 'regulated', 'rehabilitated',
        'reinforced', 'rejected', 'related', 'reorganized', 'reported', 'represented', 'researched',
        'responded', 'restored', 'restructured', 'reviewed', 'revised', 'revitalized', 'scheduled',
        'screened', 'selected', 'served', 'shaped', 'simplified', 'sold', 'solved', 'sorted', 'sparked',
        'specified', 'spoke', 'staffed', 'standardized', 'started', 'stimulated', 'strengthened',
        'structured', 'studied', 'suggested', 'summarized', 'supplied', 'supported', 'surpassed',
        'synthesized', 'systematized', 'targeted', 'taught', 'terminated', 'tested', 'tracked',
        'traded', 'trained', 'transcribed', 'transformed', 'translated', 'transmitted', 'tutored',
        'unified', 'united', 'updated', 'upgraded', 'utilized', 'validated', 'verified', 'visualized',
        'won', 'wrote'
    ];

    public function parse($filepath) {
        // Increase memory limit for PDF parsing
        ini_set('memory_limit', '512M');

        try {
            $parser = new Parser();
            $pdf = $parser->parseFile($filepath);
            $text = $pdf->getText();
        } catch (\Exception $e) {
            return ['error' => 'Failed to parse PDF: ' . $e->getMessage()];
        }

        return $this->process_text($text);
    }

    public function process_text($text) {
        $sections = $this->extract_sections($text);
        $contact_info = $this->extract_contact_info($text);
        $name = $this->extract_name($text);
        $score_data = $this->calculate_score($text, $sections, $contact_info);

        return [
            'name' => $name,
            'email' => $contact_info['email'],
            'phone' => $contact_info['phone'],
            'linkedin' => $contact_info['linkedin'],
            'score' => $score_data['total_score'],
            'score_details' => $score_data,
            'sections' => $sections, // Full text of sections
            'raw_text' => $text
        ];
    }

    private function extract_sections($text) {
        $sections = [
            'experience' => '',
            'education' => '',
            'skills' => ''
        ];

        // Normalized text for searching headers (lowercase)
        $lower_text = strtolower($text);

        // Define potential headers for each section
        $headers = [
            'experience' => ['experience', 'work experience', 'professional experience', 'employment history'],
            'education' => ['education', 'academic background', 'qualifications'],
            'skills' => ['skills', 'technical skills', 'core competencies', 'technologies']
        ];

        // Locate headers
        $positions = [];
        foreach ($headers as $section => $aliases) {
            foreach ($aliases as $alias) {
                $pos = strpos($lower_text, $alias);
                if ($pos !== false) {
                    // Check if it's likely a header (e.g., on a new line or start of line)
                    // For simplicity, we just take the first occurrence.
                    // A robust parser would check context.
                    if (!isset($positions[$section]) || $pos < $positions[$section]) {
                         $positions[$section] = $pos;
                    }
                }
            }
        }

        // Sort sections by position to extract content between them
        asort($positions);

        $keys = array_keys($positions);
        $values = array_values($positions);

        for ($i = 0; $i < count($keys); $i++) {
            $current_section = $keys[$i];
            $start_pos = $values[$i];

            // End position is the start of the next section, or end of text
            $end_pos = isset($values[$i+1]) ? $values[$i+1] : strlen($text);

            // Extract content, but skip the header itself (approximate length)
            // We'll just grab the substring and clean it up.
            $content = substr($text, $start_pos, $end_pos - $start_pos);

            // Remove the header line (first line usually)
            $lines = explode("\n", $content);
            if (count($lines) > 0) {
                array_shift($lines); // Remove header
            }
            $sections[$current_section] = trim(implode("\n", $lines));
        }

        return $sections;
    }

    private function extract_contact_info($text) {
        $info = [
            'email' => '',
            'phone' => '',
            'linkedin' => ''
        ];

        // Email Regex
        if (preg_match('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $text, $matches)) {
            $info['email'] = $matches[0];
        }

        // Phone Regex (supports various formats)
        // Heuristic: Look for patterns like (123) 456-7890, 123-456-7890, +1 123 456 7890
        if (preg_match('/(?:\+?\d{1,3}[-.\s]?)?\(?\d{3}\)?[-.\s]?\d{3}[-.\s]?\d{4}/', $text, $matches)) {
            $info['phone'] = $matches[0];
        }

        // LinkedIn Regex
        if (preg_match('/linkedin\.com\/in\/[a-zA-Z0-9-]+/', $text, $matches)) {
            $info['linkedin'] = $matches[0];
        }

        return $info;
    }

    private function extract_name($text) {
        // Heuristic: First non-empty line is often the name.
        // We can also check if it looks like a name (no numbers, reasonable length).
        $lines = explode("\n", $text);
        foreach ($lines as $line) {
            $line = trim($line);
            if (!empty($line) && strlen($line) < 50) {
                // Check if line contains common stop words or headers which imply it's NOT a name
                $lower_line = strtolower($line);
                if (strpos($lower_line, 'resume') === false &&
                    strpos($lower_line, 'curriculum vitae') === false &&
                    strpos($lower_line, 'page') === false) {
                    return $line;
                }
            }
        }
        return '';
    }

    private function calculate_score($text, $sections, $contact_info) {
        $score = 0;
        $details = [
            'section_score' => 0,
            'contact_score' => 0,
            'verb_score' => 0,
            'verb_count' => 0,
            'verbs_found' => []
        ];

        // Section Presence (+10 each, max 30)
        foreach ($sections as $key => $content) {
            if (!empty($content)) {
                $details['section_score'] += 10;
            }
        }
        $score += $details['section_score'];

        // Contact Info (+5 each, max 15)
        if (!empty($contact_info['email'])) $details['contact_score'] += 5;
        if (!empty($contact_info['phone'])) $details['contact_score'] += 5;
        if (!empty($contact_info['linkedin'])) $details['contact_score'] += 5;
        $score += $details['contact_score'];

        // Action Verbs (+1 each unique, max 55)
        $lower_text = strtolower($text);
        // Tokenize text to find whole words
        $words = str_word_count($lower_text, 1);
        $unique_words = array_unique($words);

        foreach ($unique_words as $word) {
            if (in_array($word, self::ACTION_VERBS)) {
                $details['verb_count']++;
                $details['verbs_found'][] = $word;
            }
        }

        $details['verb_score'] = min($details['verb_count'], 55);
        $score += $details['verb_score'];

        // Cap at 100
        $details['total_score'] = min($score, 100);

        return $details;
    }
}
