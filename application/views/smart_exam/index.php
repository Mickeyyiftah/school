<section class="panel">
    <header class="panel-heading">
        <h4 class="panel-title"><i class="fas fa-magic"></i> Smart Exam Management</h4>
    </header>
    <div class="panel-body">
        <div class="row mb-md">
            <?php foreach ($summary as $label => $value): ?>
                <div class="col-md-2 col-sm-4 col-xs-6">
                    <div class="well well-sm text-center">
                        <h3 class="mt-none mb-xs"><?=html_escape($value)?></h3>
                        <p class="mb-none text-capitalize"><?=str_replace('_', ' ', html_escape($label))?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active"><a href="#list" data-toggle="tab"><i class="fas fa-list"></i> Exam List</a></li>
                <li><a href="#create" data-toggle="tab"><i class="fas fa-plus-circle"></i> Create Smart Exam</a></li>
            </ul>
            <div class="tab-content">
                <div id="list" class="tab-pane active">
                    <table class="table table-bordered table-hover table-export mb-none">
                        <thead>
                            <tr>
                                <th>#</th>
                                <?php if (is_superadmin_loggedin()): ?><th><?=translate('branch')?></th><?php endif; ?>
                                <th>Title</th><th>Mode</th><th>Class</th><th>Section</th><th>Subject</th><th>Questions</th><th>Camera</th><th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=1; foreach($examlist as $row): ?>
                            <tr>
                                <td><?=$i++?></td>
                                <?php if (is_superadmin_loggedin()): ?><td><?=html_escape($row['branch_name'])?></td><?php endif; ?>
                                <td><?=html_escape($row['title'])?></td>
                                <td><span class="label label-<?=($row['exam_mode'] == 'omr' ? 'success' : 'primary')?>"><?=strtoupper($row['exam_mode'])?></span></td>
                                <td><?=html_escape($row['class_name'])?></td>
                                <td><?=html_escape($row['section_name'])?></td>
                                <td><?=html_escape($row['subject_name'])?></td>
                                <td><?=html_escape($row['total_questions'])?></td>
                                <td><?=($row['camera_enabled'] ? 'Enabled' : 'Disabled')?></td>
                                <td>
                                    <a href="<?=base_url('smart_exam/manage_questions/' . $row['id'])?>" class="btn btn-default btn-circle icon" title="Manage Questions"><i class="fas fa-tasks"></i></a>
                                    <?php if ($row['exam_mode'] == 'omr'): ?>
                                    <a href="<?=base_url('smart_exam/print_omr_sheet/' . $row['id'])?>" target="_blank" class="btn btn-default btn-circle icon" title="Print OMR Sheet"><i class="fas fa-print"></i></a>
                                    <a href="<?=base_url('smart_exam/scan/' . $row['id'])?>" class="btn btn-default btn-circle icon" title="OMR Scan"><i class="fas fa-camera"></i></a>
                                    <?php else: ?>
                                    <a href="<?=base_url('smart_exam/ocr/' . $row['id'])?>" class="btn btn-default btn-circle icon"><i class="fas fa-file-alt"></i></a>
                                    <?php endif; ?>
                                    <a href="<?=base_url('smart_exam/analysis/' . $row['id'])?>" class="btn btn-default btn-circle icon"><i class="fas fa-chart-line"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div id="create" class="tab-pane">
                    <?=form_open('smart_exam/save_exam', array('class' => 'form-horizontal form-bordered frm-submit'))?>
                    <?php if (is_superadmin_loggedin()): ?>
                    <div class="form-group">
                        <label class="col-md-3 control-label"><?=translate('branch')?> <span class="required">*</span></label>
                        <div class="col-md-6"><?=form_dropdown('branch_id', $this->app_lib->getSelectList('branch'), $branch_id, "class='form-control' id='branch_id' onchange='smartExamBranchChanged(this.value)' data-plugin-selectTwo data-width='100%'")?><span class="error"></span></div>
                    </div>
                    <?php endif; ?>
                    <div class="form-group"><label class="col-md-3 control-label">Title <span class="required">*</span></label><div class="col-md-6"><input type="text" class="form-control" name="title"><span class="error"></span></div></div>
                    <div class="form-group"><label class="col-md-3 control-label">Exam Mode <span class="required">*</span></label><div class="col-md-6"><?=form_dropdown('exam_mode', array('' => translate('select'), 'omr' => 'OMR', 'ocr' => 'OCR'), '', "class='form-control' id='exam_mode' data-plugin-selectTwo data-width='100%'")?><span class="error"></span></div></div>
                    <div class="form-group"><label class="col-md-3 control-label">Link With Existing Exam</label><div class="col-md-6"><?=form_dropdown('existing_exam_id', $this->app_lib->getSelectByBranch('exam', $branch_id), '', "class='form-control' id='existing_exam_id' data-plugin-selectTwo data-width='100%'")?></div></div>
                    <div class="form-group"><label class="col-md-3 control-label"><?=translate('term')?></label><div class="col-md-6"><?=form_dropdown('term_id', $this->app_lib->getSelectByBranch('exam_term', $branch_id), '', "class='form-control' id='term_id' data-plugin-selectTwo data-width='100%'")?></div></div>
                    <div class="form-group"><label class="col-md-3 control-label"><?=translate('class')?> <span class="required">*</span></label><div class="col-md-6"><?=form_dropdown('class_id', $this->app_lib->getClass($branch_id), '', "class='form-control' id='class_id' data-plugin-selectTwo data-width='100%'")?><span class="error"></span></div></div>
                    <div class="form-group"><label class="col-md-3 control-label"><?=translate('section')?> <span class="required">*</span></label><div class="col-md-6"><div id="section-holder"><?=form_dropdown('section_id', array('' => translate('select_class_first')), '', "class='form-control' id='section_id' data-plugin-selectTwo data-width='100%'")?></div><span class="error"></span></div></div>
                    <div class="form-group"><label class="col-md-3 control-label"><?=translate('subject')?> <span class="required">*</span></label><div class="col-md-6"><div id="subject-holder"><?=form_dropdown('subject_id', array('' => translate('select')), '', "class='form-control' id='subject_id' data-plugin-selectTwo data-width='100%'")?></div><span class="error"></span></div></div>
                    <div class="form-group"><label class="col-md-3 control-label">Total Questions</label><div class="col-md-3"><input type="number" class="form-control" name="total_questions" value="0"></div><label class="col-md-1 control-label">Total Marks</label><div class="col-md-2"><input type="number" step="0.01" class="form-control" name="total_marks" value="0"></div></div>
                    <div class="form-group"><label class="col-md-3 control-label">Pass / Negative</label><div class="col-md-3"><input type="number" step="0.01" class="form-control" name="pass_mark" value="0"></div><div class="col-md-3"><input type="number" step="0.01" class="form-control" name="negative_mark" value="0"></div></div>
                    <div class="form-group"><label class="col-md-3 control-label">Template Code</label><div class="col-md-6"><input type="text" class="form-control" name="template_code" placeholder="A4-OMR-50Q or OCR-DESC-01"></div></div>
                    <div class="form-group"><label class="col-md-3 control-label">Description</label><div class="col-md-6"><textarea class="form-control" rows="3" name="description"></textarea></div></div>
                    <div class="form-group"><label class="col-md-3 control-label">Phone Camera Capture</label><div class="col-md-6"><div class="material-switch ml-xs"><input id="camera_enabled" name="camera_enabled" type="checkbox" checked><label for="camera_enabled" class="label-primary"></label></div></div></div>
                    <footer class="panel-footer"><div class="row"><div class="col-md-offset-3 col-md-2"><button type="submit" class="btn btn-default btn-block">Save</button></div></div></footer>
                    <?=form_close()?>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
function smartExamResetDependentFields() {
    $('#section-holder').html('<select name="section_id" id="section_id" class="form-control" data-plugin-selectTwo data-width="100%"><option value=""><?=translate('select_class_first')?></option></select>');
    $('#subject-holder').html('<select name="subject_id" id="subject_id" class="form-control" data-plugin-selectTwo data-width="100%"><option value=""><?=translate('select')?></option></select>');
}
function smartExamBranchChanged(branchID) {
    $.ajax({
        url: '<?=base_url('smart_exam/get_branch_lists')?>',
        type: 'POST',
        data: {branch_id: branchID},
        dataType: 'json',
        success: function(res) {
            $('#class_id').html(res.class_html).trigger('change.select2');
            $('#existing_exam_id').html(res.exam_html).trigger('change.select2');
            $('#term_id').html(res.term_html).trigger('change.select2');
            smartExamResetDependentFields();
        }
    });
}
$(function(){
    $(document).on('change', '#class_id', function(){
        var classID = $(this).val();
        $.post('<?=base_url('smart_exam/get_sections')?>', {class_id: classID}, function(html){ $('#section-holder').html(html); $('#section_id').trigger('change'); });
    });
    $(document).on('change', '#section_id', function(){
        $.post('<?=base_url('smart_exam/get_subjects')?>', {class_id: $('#class_id').val(), section_id: $(this).val()}, function(html){ $('#subject-holder').html(html); });
    });
    <?php if (is_superadmin_loggedin()): ?>
    smartExamBranchChanged($('#branch_id').val());
    <?php endif; ?>
});
</script>
