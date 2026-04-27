<section class="panel">
    <div class="tabs-custom">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#list" data-toggle="tab">Question Bank</a></li>
            <li><a href="#create" data-toggle="tab">Add Question</a></li>
        </ul>
        <div class="tab-content">
            <div id="list" class="tab-pane active">
                <table class="table table-bordered table-hover table-export mb-none">
                    <thead><tr><th>#</th><th>Type</th><th>Question</th><th>Class</th><th>Section</th><th>Subject</th><th>Difficulty</th><th>Answer</th><th>Mark</th></tr></thead>
                    <tbody>
                        <?php $i=1; foreach($questions as $row): $opt = json_decode($row['options_json'], true); ?>
                        <tr>
                            <td><?=$i++?></td>
                            <td><?=strtoupper($row['question_type'])?></td>
                            <td><strong><?=html_escape($row['question_title'])?></strong><?php if($row['question_type']=='omr'): ?><div class="mt-xs small text-muted">A. <?=html_escape($opt['A'])?> | B. <?=html_escape($opt['B'])?> | C. <?=html_escape($opt['C'])?> | D. <?=html_escape($opt['D'])?></div><?php endif; ?></td>
                            <td><?=html_escape($row['class_name'])?></td><td><?=html_escape($row['section_name'])?></td><td><?=html_escape($row['subject_name'])?></td><td><?=html_escape($row['difficulty_level'])?></td><td><?=html_escape($row['answer_key'])?></td><td><?=html_escape($row['mark'])?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div id="create" class="tab-pane">
                <?=form_open('smart_exam/save_question', array('class' => 'form-horizontal form-bordered frm-submit'))?>
                <?php if (is_superadmin_loggedin()): ?>
                <div class="form-group"><label class="col-md-3 control-label"><?=translate('branch')?> <span class="required">*</span></label><div class="col-md-6"><?=form_dropdown('branch_id', $this->app_lib->getSelectList('branch'), $branch_id, "class='form-control' id='qb_branch_id' onchange='smartQuestionBranchChanged(this.value)' data-plugin-selectTwo data-width='100%'")?><span class="error"></span></div></div>
                <?php endif; ?>
                <div class="form-group"><label class="col-md-3 control-label">Question Type</label><div class="col-md-6"><?=form_dropdown('question_type', array('omr' => 'OMR / MCQ', 'ocr' => 'OCR / Descriptive'), '', "class='form-control' data-plugin-selectTwo data-width='100%'")?><span class="error"></span></div></div>
                <div class="form-group"><label class="col-md-3 control-label"><?=translate('class')?></label><div class="col-md-6"><?=form_dropdown('class_id', $this->app_lib->getClass($branch_id), '', "class='form-control' id='qb_class_id' data-plugin-selectTwo data-width='100%'")?><span class="error"></span></div></div>
                <div class="form-group"><label class="col-md-3 control-label"><?=translate('section')?></label><div class="col-md-6"><div id="qb-section-holder"><?=form_dropdown('section_id', array('' => translate('select_class_first')), '', "class='form-control' id='qb_section_id' data-plugin-selectTwo data-width='100%'")?></div><span class="error"></span></div></div>
                <div class="form-group"><label class="col-md-3 control-label"><?=translate('subject')?></label><div class="col-md-6"><div id="qb-subject-holder"><?=form_dropdown('subject_id', array('' => translate('select')), '', "class='form-control' id='qb_subject_id' data-plugin-selectTwo data-width='100%'")?></div><span class="error"></span></div></div>
                <div class="form-group"><label class="col-md-3 control-label">Question</label><div class="col-md-6"><textarea class="form-control" rows="3" name="question_title"></textarea><span class="error"></span></div></div>
                <div class="form-group"><label class="col-md-3 control-label">OMR Options</label><div class="col-md-6"><div class="row"><div class="col-md-6"><input class="form-control mb-sm" name="option_a" placeholder="Option A"></div><div class="col-md-6"><input class="form-control mb-sm" name="option_b" placeholder="Option B"></div><div class="col-md-6"><input class="form-control mb-sm" name="option_c" placeholder="Option C"></div><div class="col-md-6"><input class="form-control mb-sm" name="option_d" placeholder="Option D"></div><div class="col-md-6"><input class="form-control" name="option_e" placeholder="Option E (optional)"></div></div></div></div>
                <div class="form-group"><label class="col-md-3 control-label">Answer / Model Answer</label><div class="col-md-3"><input class="form-control" name="answer_key" placeholder="A or model answer"></div><label class="col-md-1 control-label">Mark</label><div class="col-md-2"><input type="number" step="0.01" class="form-control" name="mark" value="1"></div></div>
                <div class="form-group"><label class="col-md-3 control-label">Chapter / Difficulty</label><div class="col-md-3"><input class="form-control" name="chapter_name" placeholder="Topic"></div><div class="col-md-3"><?=form_dropdown('difficulty_level', array('easy' => 'Easy', 'medium' => 'Medium', 'hard' => 'Hard'), 'medium', "class='form-control' data-plugin-selectTwo data-width='100%'")?></div></div>
                <div class="form-group"><label class="col-md-3 control-label">Explanation</label><div class="col-md-6"><textarea class="form-control" rows="3" name="explanation"></textarea></div></div>
                <footer class="panel-footer"><div class="row"><div class="col-md-offset-3 col-md-2"><button type="submit" class="btn btn-default btn-block">Save</button></div></div></footer>
                <?=form_close()?>
            </div>
        </div>
    </div>
</section>
<script>
function smartQuestionBranchChanged(branchID) {
    $.ajax({
        url: base_url + 'ajax/getClassByBranch',
        type: 'POST',
        data: {branch_id: branchID},
        success: function(html) {
            $('#qb_class_id').html(html).trigger('change.select2');
            $('#qb-section-holder').html('<select name="section_id" id="qb_section_id" class="form-control" data-plugin-selectTwo data-width="100%"><option value=""><?=translate('select_class_first')?></option></select>');
            $('#qb-subject-holder').html('<select name="subject_id" id="qb_subject_id" class="form-control" data-plugin-selectTwo data-width="100%"><option value=""><?=translate('select')?></option></select>');
        }
    });
}
$(function(){
    $(document).on('change', '#qb_class_id', function(){
        $.post('<?=base_url('smart_exam/get_sections')?>', {class_id: $(this).val()}, function(html){
            $('#qb-section-holder').html(html.replace(/id="section_id"/g,'id="qb_section_id"'));
        });
    });
    $(document).on('change', '#qb_section_id', function(){
        $.post('<?=base_url('smart_exam/get_subjects')?>', {class_id: $('#qb_class_id').val(), section_id: $(this).val()}, function(html){
            $('#qb-subject-holder').html(html.replace(/id="subject_id"/g,'id="qb_subject_id"'));
        });
    });
    <?php if (is_superadmin_loggedin()): ?>
    smartQuestionBranchChanged($('#qb_branch_id').val());
    <?php endif; ?>
});
</script>