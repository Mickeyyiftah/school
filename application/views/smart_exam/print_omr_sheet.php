<?php
$school_name = !empty($branch['school_name']) ? $branch['school_name'] : (!empty($branch['name']) ? $branch['name'] : 'School');
$logo_path = '';
$possible_logo = FCPATH . 'uploads/app_image/logo-small-' . $exam->branch_id . '.png';
if (file_exists($possible_logo)) {
    $logo_path = base_url('uploads/app_image/logo-small-' . $exam->branch_id . '.png');
}
$total_questions = (int)$exam->total_questions;
if ($total_questions <= 0) {
    $total_questions = count($questions);
}
if ($total_questions <= 0) {
    $total_questions = 50;
}
$options_count = 4;
$code = strtoupper(trim((string)$exam->template_code));
if (strpos($code, '5') !== false && strpos($code, '5OPT') !== false) {
    $options_count = 5;
}
$option_letters = array('A', 'B', 'C', 'D', 'E');
$sheet_type = isset($sheet_type) ? $sheet_type : 'blank';
$student_name = '';
$register_no = '';
$roll_no = '';
if (!empty($selected_student)) {
    $student_name = trim($selected_student['fullname']);
    $register_no = $selected_student['register_no'];
    $roll_no = isset($selected_student['roll']) ? $selected_student['roll'] : '';
}
$columns = ($total_questions > 60 ? 4 : ($total_questions > 30 ? 3 : 2));
$per_column = (int)ceil($total_questions / $columns);
?><!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>OMR Sheet - <?=html_escape($exam->title)?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        @page { size: A4 portrait; margin: 10mm; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; color: #111; background: #eef1f5; }
        .page-wrap { max-width: 1100px; margin: 20px auto; padding: 0 15px 30px; }
        .toolbar { background: #fff; border: 1px solid #dfe5ec; border-radius: 12px; padding: 18px; margin-bottom: 18px; box-shadow: 0 2px 10px rgba(0,0,0,.04); }
        .toolbar h2 { margin: 0 0 6px; font-size: 24px; }
        .toolbar p { margin: 0 0 15px; color: #5d6977; }
        .toolbar .row { display: flex; flex-wrap: wrap; gap: 12px; align-items: end; }
        .toolbar .field { min-width: 190px; flex: 1; }
        .toolbar label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px; color: #4b5563; text-transform: uppercase; letter-spacing: .03em; }
        .toolbar select, .toolbar .btn, .toolbar .meta { width: 100%; padding: 11px 12px; border-radius: 8px; border: 1px solid #ccd5df; font-size: 14px; background: #fff; }
        .toolbar .btn { cursor: pointer; text-align: center; text-decoration: none; display: inline-block; font-weight: 700; }
        .btn-primary { background: #111827; color: #fff !important; border-color: #111827 !important; }
        .btn-secondary { background: #fff; color: #111827 !important; }
        .sheet { background: #fff; width: 210mm; min-height: 297mm; margin: 0 auto; border: 1px solid #d7dde5; box-shadow: 0 8px 30px rgba(15, 23, 42, .08); padding: 10mm; position: relative; }
        .marker { width: 12px; height: 12px; background: #000; position: absolute; }
        .m-tl { top: 7mm; left: 7mm; }
        .m-tr { top: 7mm; right: 7mm; }
        .m-bl { bottom: 7mm; left: 7mm; }
        .m-br { bottom: 7mm; right: 7mm; }
        .sheet-header { border: 2px solid #111; border-radius: 14px; padding: 12px 14px; margin-bottom: 10px; }
        .sheet-brand { display: table; width: 100%; }
        .brand-left, .brand-right { display: table-cell; vertical-align: middle; }
        .brand-right { text-align: right; width: 160px; }
        .logo { width: 62px; height: 62px; object-fit: contain; border: 1px solid #d5d9e0; border-radius: 10px; padding: 4px; }
        .school-name { font-size: 22px; font-weight: 800; letter-spacing: .02em; }
        .exam-name { font-size: 15px; font-weight: 700; margin-top: 3px; }
        .sub-meta { font-size: 12px; color: #4b5563; margin-top: 6px; }
        .exam-code-box { border: 1.5px solid #111; border-radius: 10px; padding: 8px 12px; display: inline-block; min-width: 140px; text-align: center; }
        .exam-code-box .small { font-size: 11px; text-transform: uppercase; letter-spacing: .08em; color: #6b7280; }
        .exam-code-box .big { font-size: 16px; font-weight: 800; margin-top: 2px; }
        .section-boxes { display: grid; grid-template-columns: 1.2fr 1fr; gap: 10px; margin-bottom: 10px; }
        .box { border: 1px solid #cfd7e2; border-radius: 12px; padding: 10px 12px; }
        .box-title { font-size: 11px; text-transform: uppercase; letter-spacing: .08em; color: #6b7280; margin-bottom: 8px; font-weight: 700; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 8px 12px; }
        .line { border-bottom: 1px solid #333; min-height: 24px; padding: 4px 0 2px; font-size: 13px; font-weight: 700; }
        .line-label { font-size: 11px; color: #6b7280; text-transform: uppercase; margin-bottom: 2px; }
        .instructions { font-size: 11px; line-height: 1.5; color: #374151; }
        .instructions ul { margin: 0; padding-left: 18px; }
        .answer-area { border: 2px solid #111; border-radius: 14px; padding: 10px 10px 4px; }
        .answer-title { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .answer-title h3 { margin: 0; font-size: 15px; text-transform: uppercase; letter-spacing: .08em; }
        .legend { font-size: 11px; color: #6b7280; }
        .columns { display: grid; grid-template-columns: repeat(<?= (int)$columns ?>, 1fr); gap: 10px; }
        .answer-col { border: 1px solid #d8dee7; border-radius: 10px; overflow: hidden; }
        .answer-head, .answer-row { display: grid; grid-template-columns: 34px repeat(<?= (int)$options_count ?>, 1fr); align-items: center; }
        .answer-head { background: #f5f7fa; border-bottom: 1px solid #d8dee7; font-weight: 800; font-size: 12px; text-align: center; }
        .answer-head div, .answer-row div { padding: 7px 4px; }
        .answer-row { font-size: 12px; text-align: center; border-bottom: 1px solid #eef2f7; min-height: 29px; }
        .answer-row:last-child { border-bottom: 0; }
        .qno { font-weight: 700; color: #111827; background: #fbfcfd; }
        .bubble { width: 17px; height: 17px; border: 1.7px solid #111; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 9px; font-weight: 700; }
        .footer-grid { margin-top: 10px; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; }
        .sign-box { border: 1px solid #cfd7e2; border-radius: 10px; padding: 8px 10px; min-height: 52px; }
        .qr-box { border: 1px dashed #111; border-radius: 10px; width: 86px; height: 86px; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 700; text-align: center; margin-left: auto; }
        .office-note { font-size: 10px; color: #6b7280; text-align: right; margin-top: 8px; }
        .smallcaps { text-transform: uppercase; letter-spacing: .08em; }
        @media print {
            body { background: #fff; }
            .page-wrap { margin: 0; padding: 0; max-width: none; }
            .toolbar { display: none !important; }
            .sheet { border: 0; box-shadow: none; margin: 0; width: auto; min-height: auto; }
        }
    </style>
</head>
<body>
<div class="page-wrap">
    <div class="toolbar">
        <h2>OMR Answer Sheet Generator</h2>
        <p>Use this page to print a clean A4 OMR sheet. You can print a blank sheet or a student-wise prefilled sheet for <strong><?=html_escape($exam->title)?></strong>.</p>
        <form method="get" action="<?=base_url('smart_exam/print_omr_sheet/' . $exam->id)?>">
            <div class="row">
                <div class="field">
                    <label>Sheet Type</label>
                    <select name="sheet_type">
                        <option value="blank" <?=$sheet_type == 'blank' ? 'selected' : ''?>>Blank Sheet</option>
                        <option value="student" <?=$sheet_type == 'student' ? 'selected' : ''?>>Student Wise</option>
                    </select>
                </div>
                <div class="field">
                    <label>Select Student</label>
                    <select name="student_id">
                        <option value="">Select student</option>
                        <?php foreach ($students as $stu): ?>
                            <option value="<?=$stu['student_id']?>" <?=(!empty($selected_student) && $selected_student['student_id'] == $stu['student_id']) ? 'selected' : ''?>><?=html_escape($stu['fullname'])?><?=!empty($stu['register_no']) ? ' - ' . html_escape($stu['register_no']) : ''?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label>Template</label>
                    <div class="meta"><?=html_escape(!empty($exam->template_code) ? $exam->template_code : 'A4-OMR-CUSTOM')?></div>
                </div>
                <div class="field">
                    <button type="submit" class="btn btn-secondary">Load Sheet</button>
                </div>
                <div class="field">
                    <a href="javascript:void(0);" onclick="window.print();" class="btn btn-primary">Print OMR Sheet</a>
                </div>
            </div>
        </form>
    </div>

    <div class="sheet">
        <span class="marker m-tl"></span><span class="marker m-tr"></span><span class="marker m-bl"></span><span class="marker m-br"></span>

        <div class="sheet-header">
            <div class="sheet-brand">
                <div class="brand-left">
                    <div style="display:flex; gap:12px; align-items:center;">
                        <?php if (!empty($logo_path)): ?>
                            <img src="<?=$logo_path?>" alt="logo" class="logo">
                        <?php else: ?>
                            <div class="logo" style="display:flex;align-items:center;justify-content:center;font-weight:800;">LOGO</div>
                        <?php endif; ?>
                        <div>
                            <div class="school-name"><?=html_escape($school_name)?></div>
                            <div class="exam-name"><?=html_escape($exam->title)?></div>
                            <div class="sub-meta">
                                <?=html_escape($exam->class_name)?> &nbsp;•&nbsp; <?=html_escape($exam->section_name)?> &nbsp;•&nbsp; <?=html_escape($exam->subject_name)?>
                                <?php if (!empty($exam->term_name)): ?>&nbsp;•&nbsp; <?=html_escape($exam->term_name)?><?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="brand-right">
                    <div class="exam-code-box">
                        <div class="small">Template / Code</div>
                        <div class="big"><?=html_escape(!empty($exam->template_code) ? $exam->template_code : 'A4-OMR-CUSTOM')?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="section-boxes">
            <div class="box">
                <div class="box-title">Candidate Details</div>
                <div class="grid-2">
                    <div>
                        <div class="line-label">Student Name</div>
                        <div class="line"><?=html_escape($sheet_type == 'student' ? $student_name : '')?></div>
                    </div>
                    <div>
                        <div class="line-label">Register No</div>
                        <div class="line"><?=html_escape($sheet_type == 'student' ? $register_no : '')?></div>
                    </div>
                    <div>
                        <div class="line-label">Roll No</div>
                        <div class="line"><?=html_escape($sheet_type == 'student' ? $roll_no : '')?></div>
                    </div>
                    <div>
                        <div class="line-label">Exam Date</div>
                        <div class="line"></div>
                    </div>
                </div>
            </div>
            <div class="box">
                <div class="box-title">Instructions</div>
                <div class="instructions">
                    <ul>
                        <li>Use blue or black ballpoint pen only.</li>
                        <li>Fill one bubble completely for each question.</li>
                        <li>Do not tick, cross, or circle the options.</li>
                        <li>Do not fold, tear, or stain this sheet.</li>
                        <li>Leave the registration markers visible and clean.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="answer-area">
            <div class="answer-title">
                <h3>OMR Response Area</h3>
                <div class="legend"><?= (int)$total_questions ?> Questions &nbsp;•&nbsp; <?= (int)$options_count ?> Options per Question</div>
            </div>
            <div class="columns">
                <?php for ($col = 0; $col < $columns; $col++): ?>
                    <div class="answer-col">
                        <div class="answer-head">
                            <div>No.</div>
                            <?php for ($oi = 0; $oi < $options_count; $oi++): ?><div><?=$option_letters[$oi]?></div><?php endfor; ?>
                        </div>
                        <?php for ($idx = 1 + ($col * $per_column); $idx <= min($total_questions, ($col + 1) * $per_column); $idx++): ?>
                            <div class="answer-row">
                                <div class="qno"><?=$idx?></div>
                                <?php for ($oi = 0; $oi < $options_count; $oi++): ?><div><span class="bubble"><?=$option_letters[$oi]?></span></div><?php endfor; ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                <?php endfor; ?>
            </div>
        </div>

        <div class="footer-grid">
            <div class="sign-box">
                <div class="line-label smallcaps">Student Signature</div>
            </div>
            <div class="sign-box">
                <div class="line-label smallcaps">Invigilator Signature</div>
            </div>
            <div class="sign-box">
                <div class="line-label smallcaps">Verification / QR</div>
                <div class="qr-box">QR /<br>Barcode</div>
            </div>
        </div>
        <div class="office-note">For office use only • Sheet type: <?=html_escape(ucfirst($sheet_type))?> • Generated on <?=date('d M Y h:i A')?></div>
    </div>
</div>
</body>
</html>
