<section class="panel">
    <div class="tabs-custom">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#list" data-toggle="tab">OMR Scan List</a></li>
            <li><a href="#upload" data-toggle="tab">Capture / Upload Sheet</a></li>
        </ul>
        <div class="tab-content">
            <div id="list" class="tab-pane active">
                <table class="table table-bordered table-hover table-export mb-none">
                    <thead><tr><th>#</th><th>Exam</th><th>Student</th><th>Register No</th><th>Detected Answers</th><th>Correct</th><th>Wrong</th><th>Blank</th><th>Mark</th><th>Status</th></tr></thead>
                    <tbody><?php $i=1; foreach($scans as $row): ?><tr><td><?=$i++?></td><td><?=html_escape($row['title'])?></td><td><?=html_escape(trim($row['first_name'].' '.$row['last_name']))?></td><td><?=html_escape($row['register_no'])?></td><td><?=html_escape($row['detected_answers'])?></td><td><?=html_escape($row['correct_count'])?></td><td><?=html_escape($row['wrong_count'])?></td><td><?=html_escape($row['blank_count'])?></td><td><?=html_escape($row['obtained_mark'])?></td><td><?=html_escape($row['status'])?></td></tr><?php endforeach; ?></tbody>
                </table>
            </div>
            <div id="upload" class="tab-pane">
                <?=form_open_multipart('smart_exam/upload_scan', array('class' => 'form-horizontal form-bordered frm-submit'))?>
                <div class="alert alert-info">For phone use, tap the camera field below. The sheet image is stored, and detected answers can be reviewed or entered manually in the answer string box.</div>
                <div class="form-group"><label class="col-md-3 control-label">OMR Exam</label><div class="col-md-6"><?php $arr=array(''=>translate('select')); foreach($exams as $r){$arr[$r['id']]=$r['title'];} echo form_dropdown('exam_id',$arr,$exam_id,"class='form-control' data-plugin-selectTwo data-width='100%'"); ?><span class="error"></span></div></div>
                <div class="form-group"><label class="col-md-3 control-label">Student</label><div class="col-md-6"><?php $students=$this->db->select('id,CONCAT_WS(" ",first_name,last_name) as name,register_no')->get('student')->result(); $a=array(''=>translate('select')); foreach($students as $s){$a[$s->id]=$s->name.' ('.$s->register_no.')';} echo form_dropdown('student_id',$a,'',"class='form-control' data-plugin-selectTwo data-width='100%'"); ?><span class="error"></span></div></div>
                <div class="form-group"><label class="col-md-3 control-label">Sheet Code</label><div class="col-md-6"><input type="text" name="sheet_code" class="form-control" placeholder="Optional barcode / QR / booklet code"></div></div>
                <div class="form-group"><label class="col-md-3 control-label">Camera / Image</label><div class="col-md-6"><input type="file" name="scan_image" accept="image/*" capture="environment" class="form-control"></div></div>
                <div class="form-group"><label class="col-md-3 control-label">Detected Answers</label><div class="col-md-6"><textarea rows="3" class="form-control" name="detected_answers" placeholder="Example: A,B,C,D,A,B"></textarea><span class="help-block">Use this after phone capture or during manual review. Evaluation runs automatically from this answer string.</span></div></div>
                <input type="hidden" name="scan_source" value="mobile_camera">
                <footer class="panel-footer"><div class="row"><div class="col-md-offset-3 col-md-2"><button type="submit" class="btn btn-default btn-block">Upload & Evaluate</button></div></div></footer>
                <?=form_close()?>
            </div>
        </div>
    </div>
</section>
