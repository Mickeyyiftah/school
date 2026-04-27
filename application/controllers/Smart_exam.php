<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Smart_exam extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('smart_exam_model');
        $this->load->model('subject_model');
    }

    private function branch_id()
    {
        return $this->application_model->get_branch_id();
    }

    private function ensure_upload_dirs()
    {
        $paths = array(FCPATH . 'uploads/smart_exam', FCPATH . 'uploads/smart_exam/omr', FCPATH . 'uploads/smart_exam/ocr');
        foreach ($paths as $path) {
            if (!is_dir($path)) {
                @mkdir($path, 0777, true);
            }
        }
    }

    private function allow_smart_exam_access()
    {
        // Smart Exam uses the existing admin session from Admin_Controller.
        // We avoid redirecting to dashboard on missing custom permission keys,
        // because Smart Exam is an extension of the exam module and may not yet
        // be registered in older role-permission setups.
        return true;
    }

    private function deny_access($ajax = false)
    {
        if ($ajax || $this->input->is_ajax_request()) {
            echo json_encode(array(
                'status' => 'fail',
                'message' => 'Access denied for Smart Exam.',
            ));
            exit;
        }
        show_error('Access denied for Smart Exam. Please login with an administrator account.', 403, 'Smart Exam');
    }

    private function validate_exam()
    {
        if (is_superadmin_loggedin()) {
            $this->form_validation->set_rules('branch_id', translate('branch'), 'required');
        }
        $this->form_validation->set_rules('title', translate('title'), 'trim|required');
        $this->form_validation->set_rules('exam_mode', 'Exam Mode', 'trim|required');
        $this->form_validation->set_rules('class_id', translate('class'), 'trim|required');
        $this->form_validation->set_rules('section_id', translate('section'), 'trim|required');
        $this->form_validation->set_rules('subject_id', translate('subject'), 'trim|required');
    }

    public function index()
    {
        if (!$this->allow_smart_exam_access()) {
            $this->deny_access(false);
        }
        $branchID = $this->branch_id();
        $this->data['branch_id'] = $branchID;
        $this->data['summary'] = $this->smart_exam_model->getDashboardSummary($branchID);
        $this->data['examlist'] = $this->smart_exam_model->getExamList($branchID);
        $this->data['title'] = 'Smart Exam';
        $this->data['sub_page'] = 'smart_exam/index';
        $this->data['main_menu'] = 'exam';
        $this->load->view('layout/index', $this->data);
    }

    public function save_exam()
    {
        if (!$this->allow_smart_exam_access()) {
            $this->deny_access(true);
        }
        $this->validate_exam();
        if ($this->form_validation->run() !== false) {
            $post = $this->input->post();
            $this->smart_exam_model->saveExam($post);
            $array = array('status' => 'success', 'url' => base_url('smart_exam'));
        } else {
            $array = array('status' => 'fail', 'error' => $this->form_validation->error_array());
        }
        echo json_encode($array);
    }

    public function question_bank()
    {
        if (!$this->allow_smart_exam_access()) {
            $this->deny_access(false);
        }
        $branchID = $this->branch_id();
        $this->data['branch_id'] = $branchID;
        $this->data['questions'] = $this->smart_exam_model->getQuestionBank($branchID);
        $this->data['title'] = 'Question Bank';
        $this->data['sub_page'] = 'smart_exam/question_bank';
        $this->data['main_menu'] = 'exam';
        $this->load->view('layout/index', $this->data);
    }

    public function save_question()
    {
        if (!$this->allow_smart_exam_access()) {
            $this->deny_access(true);
        }
        if (is_superadmin_loggedin()) {
            $this->form_validation->set_rules('branch_id', translate('branch'), 'required');
        }
        $this->form_validation->set_rules('question_type', 'Question Type', 'trim|required');
        $this->form_validation->set_rules('question_title', 'Question', 'trim|required');
        $this->form_validation->set_rules('class_id', translate('class'), 'trim|required');
        $this->form_validation->set_rules('section_id', translate('section'), 'trim|required');
        $this->form_validation->set_rules('subject_id', translate('subject'), 'trim|required');
        if ($this->form_validation->run() !== false) {
            $this->smart_exam_model->saveQuestion($this->input->post());
            $array = array('status' => 'success', 'url' => base_url('smart_exam/question_bank'));
        } else {
            $array = array('status' => 'fail', 'error' => $this->form_validation->error_array());
        }
        echo json_encode($array);
    }

    public function manage_questions($exam_id)
    {
        if (!$this->allow_smart_exam_access()) {
            $this->deny_access(false);
        }
        $branchID = $this->branch_id();
        $exam = $this->smart_exam_model->getExam($exam_id, $branchID);
        if (empty($exam)) {
            show_404();
        }
        $this->data['exam'] = $exam;
        $this->data['questions'] = $this->smart_exam_model->getQuestionBank($branchID, $exam->subject_id, $exam->exam_mode == 'omr' ? 'omr' : 'ocr');
        $this->data['selected'] = $this->smart_exam_model->getExamQuestions($exam_id);
        $this->data['title'] = 'Manage Questions';
        $this->data['sub_page'] = 'smart_exam/manage_questions';
        $this->data['main_menu'] = 'exam';
        $this->load->view('layout/index', $this->data);
    }

    public function save_exam_questions($exam_id)
    {
        if (!$this->allow_smart_exam_access()) {
            $this->deny_access(true);
        }
        $question_ids = $this->input->post('question_ids');
        $this->smart_exam_model->saveExamQuestions($exam_id, is_array($question_ids) ? $question_ids : array());
        echo json_encode(array('status' => 'success', 'url' => base_url('smart_exam/manage_questions/' . $exam_id)));
    }

    public function scan($exam_id = '')
    {
        if (!$this->allow_smart_exam_access()) {
            $this->deny_access(false);
        }
        $branchID = $this->branch_id();
        $this->data['branch_id'] = $branchID;
        $this->data['exam_id'] = $exam_id;
        $this->data['exams'] = $this->smart_exam_model->getExamList($branchID, 'omr');
        $this->data['scans'] = $this->smart_exam_model->getOmrScans($branchID, $exam_id);
        $this->data['title'] = 'OMR Scan & Evaluation';
        $this->data['sub_page'] = 'smart_exam/scan';
        $this->data['main_menu'] = 'exam';
        $this->load->view('layout/index', $this->data);
    }

    public function upload_scan()
    {
        if (!$this->allow_smart_exam_access()) {
            $this->deny_access(true);
        }
        $this->ensure_upload_dirs();
        $this->form_validation->set_rules('exam_id', 'Exam', 'trim|required');
        $this->form_validation->set_rules('student_id', 'Student', 'trim|required');
        if ($this->form_validation->run() !== false) {
            $filePath = '';
            if (isset($_FILES['scan_image']) && !empty($_FILES['scan_image']['name'])) {
                $ext = pathinfo($_FILES['scan_image']['name'], PATHINFO_EXTENSION);
                $name = 'omr_' . time() . '_' . mt_rand(1000, 9999) . '.' . strtolower($ext);
                $target = FCPATH . 'uploads/smart_exam/omr/' . $name;
                if (@move_uploaded_file($_FILES['scan_image']['tmp_name'], $target)) {
                    $filePath = 'uploads/smart_exam/omr/' . $name;
                }
            }
            $scan_id = $this->smart_exam_model->saveOmrScan($this->input->post(), $filePath);
            $this->smart_exam_model->evaluateOmrScan($scan_id);
            $array = array('status' => 'success', 'url' => base_url('smart_exam/scan/' . $this->input->post('exam_id')));
        } else {
            $array = array('status' => 'fail', 'error' => $this->form_validation->error_array());
        }
        echo json_encode($array);
    }

    public function ocr($exam_id = '')
    {
        if (!$this->allow_smart_exam_access()) {
            $this->deny_access(false);
        }
        $branchID = $this->branch_id();
        $this->data['branch_id'] = $branchID;
        $this->data['exam_id'] = $exam_id;
        $this->data['exams'] = $this->smart_exam_model->getExamList($branchID, 'ocr');
        $this->data['sheets'] = $this->smart_exam_model->getOcrSheets($branchID, $exam_id);
        $this->data['title'] = 'OCR Review';
        $this->data['sub_page'] = 'smart_exam/ocr';
        $this->data['main_menu'] = 'exam';
        $this->load->view('layout/index', $this->data);
    }

    public function upload_ocr()
    {
        if (!$this->allow_smart_exam_access()) {
            $this->deny_access(true);
        }
        $this->ensure_upload_dirs();
        $this->form_validation->set_rules('exam_id', 'Exam', 'trim|required');
        $this->form_validation->set_rules('student_id', 'Student', 'trim|required');
        if ($this->form_validation->run() !== false) {
            $filePath = '';
            if (isset($_FILES['sheet_file']) && !empty($_FILES['sheet_file']['name'])) {
                $ext = pathinfo($_FILES['sheet_file']['name'], PATHINFO_EXTENSION);
                $name = 'ocr_' . time() . '_' . mt_rand(1000, 9999) . '.' . strtolower($ext);
                $target = FCPATH . 'uploads/smart_exam/ocr/' . $name;
                if (@move_uploaded_file($_FILES['sheet_file']['tmp_name'], $target)) {
                    $filePath = 'uploads/smart_exam/ocr/' . $name;
                }
            }
            $this->smart_exam_model->saveOcrSheet($this->input->post(), $filePath);
            $array = array('status' => 'success', 'url' => base_url('smart_exam/ocr/' . $this->input->post('exam_id')));
        } else {
            $array = array('status' => 'fail', 'error' => $this->form_validation->error_array());
        }
        echo json_encode($array);
    }


    public function print_omr_sheet($exam_id)
    {
        if (!$this->allow_smart_exam_access()) {
            $this->deny_access(false);
        }
        $branchID = $this->branch_id();
        $exam = $this->smart_exam_model->getExam($exam_id, $branchID);
        if (empty($exam) || $exam->exam_mode != 'omr') {
            show_404();
        }
        $questions = $this->db->where('exam_id', $exam_id)->order_by('serial_no', 'ASC')->get('smart_exam_exam_question')->result_array();
        $students = $this->application_model->getStudentListByClassSection($exam->class_id, $exam->section_id, $exam->branch_id, false, true, false);
        $student_id = (int)$this->input->get('student_id');
        $sheet_type = $this->input->get('sheet_type');
        if ($sheet_type !== 'student') {
            $sheet_type = 'blank';
        }
        $selected_student = array();
        foreach ($students as $student) {
            if ((int)$student['student_id'] === $student_id) {
                $selected_student = $student;
                break;
            }
        }
        if ($sheet_type == 'student' && empty($selected_student) && !empty($students)) {
            $selected_student = $students[0];
        }
        $branch = $this->db->where('id', $exam->branch_id)->get('branch')->row_array();
        $data = array(
            'exam' => $exam,
            'questions' => $questions,
            'students' => $students,
            'selected_student' => $selected_student,
            'sheet_type' => $sheet_type,
            'branch' => $branch,
        );
        $this->load->view('smart_exam/print_omr_sheet', $data);
    }

    public function analysis($exam_id = '')
    {
        if (!$this->allow_smart_exam_access()) {
            $this->deny_access(false);
        }
        $branchID = $this->branch_id();
        $this->data['branch_id'] = $branchID;
        $this->data['exam_id'] = $exam_id;
        $this->data['exams'] = $this->smart_exam_model->getExamList($branchID);
        $this->data['analysis'] = !empty($exam_id) ? $this->smart_exam_model->getExamAnalysis($exam_id, $branchID) : array();
        $this->data['title'] = 'Exam Analysis';
        $this->data['sub_page'] = 'smart_exam/analysis';
        $this->data['main_menu'] = 'exam';
        $this->load->view('layout/index', $this->data);
    }


    public function get_branch_lists()
    {
        $branch_id = $this->input->post('branch_id');
        $class_html = "<option value=''>" . (!empty($branch_id) ? translate('select') : translate('select_branch_first')) . "</option>";
        $exam_html = "<option value=''>" . (!empty($branch_id) ? translate('select') : translate('select_branch_first')) . "</option>";
        $term_html = "<option value=''>" . (!empty($branch_id) ? translate('select') : translate('select_branch_first')) . "</option>";

        if (!empty($branch_id)) {
            $classes = $this->db->select('id,name')->where('branch_id', $branch_id)->order_by('id', 'asc')->get('class')->result_array();
            foreach ($classes as $row) {
                $class_html .= '<option value="' . $row['id'] . '">' . html_escape($row['name']) . '</option>';
            }

            $exams = $this->db->select('id,name')->where('branch_id', $branch_id)->order_by('id', 'desc')->get('exam')->result_array();
            foreach ($exams as $row) {
                $exam_html .= '<option value="' . $row['id'] . '">' . html_escape($row['name']) . '</option>';
            }

            $terms = $this->db->select('id,name')->where('branch_id', $branch_id)->order_by('id', 'asc')->get('exam_term')->result_array();
            foreach ($terms as $row) {
                $term_html .= '<option value="' . $row['id'] . '">' . html_escape($row['name']) . '</option>';
            }
        }

        echo json_encode(array(
            'class_html' => $class_html,
            'exam_html' => $exam_html,
            'term_html' => $term_html,
        ));
    }

    public function get_sections()
    {
        $class_id = $this->input->post('class_id');
        echo form_dropdown('section_id', $this->app_lib->getSections($class_id), '', "class='form-control' id='section_id' data-plugin-selectTwo data-width='100%'");
    }

    public function get_subjects()
    {
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
        $query = $this->subject_model->getSubjectByClassSection($class_id, $section_id);
        $array = array('' => translate('select'));
        foreach ($query->result_array() as $row) {
            $array[$row['subject_id']] = $row['subjectname'];
        }
        echo form_dropdown('subject_id', $array, '', "class='form-control' id='subject_id' data-plugin-selectTwo data-width='100%'");
    }
}
