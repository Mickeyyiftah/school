<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Smart_exam_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    private function branch_filter($branchID)
    {
        if (!is_superadmin_loggedin()) {
            $this->db->where('branch_id', get_loggedin_branch_id());
        } elseif (!empty($branchID)) {
            $this->db->where('branch_id', $branchID);
        }
    }

    public function getDashboardSummary($branchID)
    {
        $summary = array(
            'total_exam' => 0,
            'omr_exam' => 0,
            'ocr_exam' => 0,
            'question_bank' => 0,
            'omr_scan' => 0,
            'ocr_sheet' => 0,
        );
        $this->branch_filter($branchID);
        $summary['total_exam'] = $this->db->count_all_results('smart_exam_exam');
        $this->branch_filter($branchID);
        $summary['omr_exam'] = $this->db->where('exam_mode', 'omr')->count_all_results('smart_exam_exam');
        $this->branch_filter($branchID);
        $summary['ocr_exam'] = $this->db->where('exam_mode', 'ocr')->count_all_results('smart_exam_exam');
        $this->branch_filter($branchID);
        $summary['question_bank'] = $this->db->count_all_results('smart_exam_question_bank');
        $this->branch_filter($branchID);
        $summary['omr_scan'] = $this->db->count_all_results('smart_exam_omr_scan');
        $this->branch_filter($branchID);
        $summary['ocr_sheet'] = $this->db->count_all_results('smart_exam_ocr_sheet');
        return $summary;
    }

    public function saveExam($data)
    {
        $branchID = is_superadmin_loggedin() ? $data['branch_id'] : get_loggedin_branch_id();
        $payload = array(
            'branch_id' => $branchID,
            'session_id' => get_session_id(),
            'title' => $data['title'],
            'description' => isset($data['description']) ? $data['description'] : '',
            'exam_mode' => $data['exam_mode'],
            'class_id' => $data['class_id'],
            'section_id' => $data['section_id'],
            'subject_id' => $data['subject_id'],
            'term_id' => empty($data['term_id']) ? null : $data['term_id'],
            'existing_exam_id' => empty($data['existing_exam_id']) ? null : $data['existing_exam_id'],
            'total_questions' => empty($data['total_questions']) ? 0 : $data['total_questions'],
            'total_marks' => empty($data['total_marks']) ? 0 : $data['total_marks'],
            'pass_mark' => empty($data['pass_mark']) ? 0 : $data['pass_mark'],
            'negative_mark' => empty($data['negative_mark']) ? 0 : $data['negative_mark'],
            'template_code' => isset($data['template_code']) ? $data['template_code'] : '',
            'camera_enabled' => isset($data['camera_enabled']) ? 1 : 0,
            'status' => isset($data['status']) ? 1 : 0,
        );
        if (!empty($data['id'])) {
            $this->db->where('id', $data['id']);
            $this->db->update('smart_exam_exam', $payload);
            return $data['id'];
        }
        $payload['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('smart_exam_exam', $payload);
        return $this->db->insert_id();
    }

    public function getExamList($branchID, $mode = '')
    {
        $this->db->select('se.*, class.name as class_name, section.name as section_name, subject.name as subject_name, exam_term.name as term_name, branch.name as branch_name');
        $this->db->from('smart_exam_exam as se');
        $this->db->join('class', 'class.id = se.class_id', 'left');
        $this->db->join('section', 'section.id = se.section_id', 'left');
        $this->db->join('subject', 'subject.id = se.subject_id', 'left');
        $this->db->join('exam_term', 'exam_term.id = se.term_id', 'left');
        $this->db->join('branch', 'branch.id = se.branch_id', 'left');
        if (!empty($mode)) {
            $this->db->where('se.exam_mode', $mode);
        }
        $this->branch_filter($branchID);
        $this->db->order_by('se.id', 'DESC');
        return $this->db->get()->result_array();
    }

    public function getExam($exam_id, $branchID)
    {
        $this->db->select('se.*, class.name as class_name, section.name as section_name, subject.name as subject_name, exam_term.name as term_name, branch.name as branch_name, branch.school_name as school_name');
        $this->db->from('smart_exam_exam as se');
        $this->db->join('class', 'class.id = se.class_id', 'left');
        $this->db->join('section', 'section.id = se.section_id', 'left');
        $this->db->join('subject', 'subject.id = se.subject_id', 'left');
        $this->db->join('exam_term', 'exam_term.id = se.term_id', 'left');
        $this->db->join('branch', 'branch.id = se.branch_id', 'left');
        $this->db->where('se.id', $exam_id);
        $this->branch_filter($branchID);
        return $this->db->get()->row();
    }

    public function saveQuestion($data)
    {
        $branchID = is_superadmin_loggedin() ? $data['branch_id'] : get_loggedin_branch_id();
        $payload = array(
            'branch_id' => $branchID,
            'session_id' => get_session_id(),
            'question_type' => $data['question_type'],
            'class_id' => $data['class_id'],
            'section_id' => $data['section_id'],
            'subject_id' => $data['subject_id'],
            'question_title' => $data['question_title'],
            'chapter_name' => isset($data['chapter_name']) ? $data['chapter_name'] : '',
            'difficulty_level' => isset($data['difficulty_level']) ? $data['difficulty_level'] : 'medium',
            'mark' => empty($data['mark']) ? 1 : $data['mark'],
            'answer_key' => isset($data['answer_key']) ? trim($data['answer_key']) : '',
            'options_json' => json_encode(array(
                'A' => isset($data['option_a']) ? $data['option_a'] : '',
                'B' => isset($data['option_b']) ? $data['option_b'] : '',
                'C' => isset($data['option_c']) ? $data['option_c'] : '',
                'D' => isset($data['option_d']) ? $data['option_d'] : '',
                'E' => isset($data['option_e']) ? $data['option_e'] : '',
            )),
            'explanation' => isset($data['explanation']) ? $data['explanation'] : '',
            'created_at' => date('Y-m-d H:i:s'),
        );
        $this->db->insert('smart_exam_question_bank', $payload);
        return $this->db->insert_id();
    }

    public function getQuestionBank($branchID, $subject_id = '', $type = '')
    {
        $this->db->select('qb.*, class.name as class_name, section.name as section_name, subject.name as subject_name');
        $this->db->from('smart_exam_question_bank as qb');
        $this->db->join('class', 'class.id = qb.class_id', 'left');
        $this->db->join('section', 'section.id = qb.section_id', 'left');
        $this->db->join('subject', 'subject.id = qb.subject_id', 'left');
        if (!empty($subject_id)) {
            $this->db->where('qb.subject_id', $subject_id);
        }
        if (!empty($type)) {
            $this->db->where('qb.question_type', $type);
        }
        $this->branch_filter($branchID);
        $this->db->order_by('qb.id', 'DESC');
        return $this->db->get()->result_array();
    }

    public function getExamQuestions($exam_id)
    {
        $rows = $this->db->where('exam_id', $exam_id)->order_by('serial_no', 'ASC')->get('smart_exam_exam_question')->result_array();
        $result = array();
        foreach ($rows as $row) {
            $result[$row['question_bank_id']] = $row;
        }
        return $result;
    }

    public function saveExamQuestions($exam_id, $question_ids = array())
    {
        $this->db->where('exam_id', $exam_id)->delete('smart_exam_exam_question');
        $serial = 1;
        foreach ($question_ids as $question_id) {
            $question = $this->db->where('id', $question_id)->get('smart_exam_question_bank')->row();
            if (!$question) continue;
            $this->db->insert('smart_exam_exam_question', array(
                'exam_id' => $exam_id,
                'question_bank_id' => $question_id,
                'serial_no' => $serial++,
                'mark' => $question->mark,
                'answer_key' => $question->answer_key,
            ));
        }
        $this->db->where('id', $exam_id)->update('smart_exam_exam', array('total_questions' => count($question_ids)));
    }

    public function saveOmrScan($data, $filePath = '')
    {
        $answers = strtoupper(trim(isset($data['detected_answers']) ? $data['detected_answers'] : ''));
        $payload = array(
            'exam_id' => $data['exam_id'],
            'student_id' => $data['student_id'],
            'sheet_code' => isset($data['sheet_code']) ? $data['sheet_code'] : '',
            'scan_source' => isset($data['scan_source']) ? $data['scan_source'] : 'mobile_camera',
            'image_path' => $filePath,
            'detected_answers' => $answers,
            'status' => 'uploaded',
            'created_at' => date('Y-m-d H:i:s'),
        );
        $this->db->insert('smart_exam_omr_scan', $payload);
        return $this->db->insert_id();
    }

    public function evaluateOmrScan($scan_id)
    {
        $scan = $this->db->where('id', $scan_id)->get('smart_exam_omr_scan')->row();
        if (!$scan) return false;
        $exam = $this->db->where('id', $scan->exam_id)->get('smart_exam_exam')->row();
        $questions = $this->db->where('exam_id', $scan->exam_id)->order_by('serial_no', 'ASC')->get('smart_exam_exam_question')->result_array();
        $answers = preg_split('/\s*,\s*/', trim((string)$scan->detected_answers), -1, PREG_SPLIT_NO_EMPTY);
        $this->db->where('scan_id', $scan_id)->delete('smart_exam_omr_scan_answer');
        $correct = 0;
        $wrong = 0;
        $blank = 0;
        $obtained = 0;
        foreach ($questions as $i => $row) {
            $detected = isset($answers[$i]) ? strtoupper($answers[$i]) : '';
            $expected = strtoupper($row['answer_key']);
            $is_correct = ($detected !== '' && $detected === $expected) ? 1 : 0;
            if ($detected === '') {
                $blank++;
            } elseif ($is_correct) {
                $correct++;
                $obtained += (float)$row['mark'];
            } else {
                $wrong++;
                $obtained -= (float)$exam->negative_mark;
            }
            $this->db->insert('smart_exam_omr_scan_answer', array(
                'scan_id' => $scan_id,
                'question_no' => $row['serial_no'],
                'detected_option' => $detected,
                'expected_option' => $expected,
                'is_correct' => $is_correct,
                'confidence' => ($detected === '' ? 0 : 0.90),
                'review_status' => ($detected === '' ? 'blank' : ($is_correct ? 'confirmed' : 'needs_review')),
            ));
        }
        $this->db->where('id', $scan_id)->update('smart_exam_omr_scan', array(
            'status' => 'evaluated',
            'correct_count' => $correct,
            'wrong_count' => $wrong,
            'blank_count' => $blank,
            'obtained_mark' => max($obtained, 0),
            'updated_at' => date('Y-m-d H:i:s'),
        ));
        return true;
    }

    public function getOmrScans($branchID, $exam_id = '')
    {
        $this->db->select('sos.*, see.title, st.first_name, st.last_name, st.register_no');
        $this->db->from('smart_exam_omr_scan as sos');
        $this->db->join('smart_exam_exam as see', 'see.id = sos.exam_id', 'left');
        $this->db->join('student as st', 'st.id = sos.student_id', 'left');
        if (!empty($exam_id)) {
            $this->db->where('sos.exam_id', $exam_id);
        }
        $this->branch_filter($branchID);
        $this->db->order_by('sos.id', 'DESC');
        return $this->db->get()->result_array();
    }

    public function saveOcrSheet($data, $filePath = '')
    {
        $payload = array(
            'exam_id' => $data['exam_id'],
            'student_id' => $data['student_id'],
            'sheet_path' => $filePath,
            'ocr_text' => isset($data['ocr_text']) ? $data['ocr_text'] : '',
            'review_note' => isset($data['review_note']) ? $data['review_note'] : '',
            'review_status' => 'pending',
            'created_at' => date('Y-m-d H:i:s'),
        );
        $this->db->insert('smart_exam_ocr_sheet', $payload);
        return $this->db->insert_id();
    }

    public function getOcrSheets($branchID, $exam_id = '')
    {
        $this->db->select('sos.*, see.title, st.first_name, st.last_name, st.register_no');
        $this->db->from('smart_exam_ocr_sheet as sos');
        $this->db->join('smart_exam_exam as see', 'see.id = sos.exam_id', 'left');
        $this->db->join('student as st', 'st.id = sos.student_id', 'left');
        if (!empty($exam_id)) {
            $this->db->where('sos.exam_id', $exam_id);
        }
        $this->branch_filter($branchID);
        $this->db->order_by('sos.id', 'DESC');
        return $this->db->get()->result_array();
    }

    public function getExamAnalysis($exam_id, $branchID)
    {
        $exam = $this->getExam($exam_id, $branchID);
        if (!$exam) return array();
        $omr = $this->db->select('COUNT(*) as total_scan, SUM(correct_count) as total_correct, SUM(wrong_count) as total_wrong, SUM(blank_count) as total_blank, AVG(obtained_mark) as avg_mark, MAX(obtained_mark) as top_mark, MIN(obtained_mark) as low_mark', false)
                        ->where('exam_id', $exam_id)->get('smart_exam_omr_scan')->row_array();
        $ocr = $this->db->select('COUNT(*) as total_sheet, SUM(CASE WHEN review_status = "pending" THEN 1 ELSE 0 END) as pending_review', false)
                        ->where('exam_id', $exam_id)->get('smart_exam_ocr_sheet')->row_array();
        $questionStats = $this->db->select('question_no, COUNT(*) as total_attempt, SUM(is_correct) as total_correct', false)
                        ->where('scan_id IN (SELECT id FROM ' . $this->db->dbprefix('smart_exam_omr_scan') . ' WHERE exam_id=' . $this->db->escape($exam_id) . ')', null, false)
                        ->group_by('question_no')->order_by('question_no', 'ASC')->get('smart_exam_omr_scan_answer')->result_array();
        return array('exam' => $exam, 'omr' => $omr, 'ocr' => $ocr, 'question_stats' => $questionStats);
    }
}
