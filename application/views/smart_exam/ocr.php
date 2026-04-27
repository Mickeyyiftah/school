<section class="panel">
    <div class="tabs-custom">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#list" data-toggle="tab">OCR Sheets</a></li>
            <li><a href="#upload" data-toggle="tab">Upload OCR Sheet</a></li>
        </ul>
        <div class="tab-content">
            <div id="list" class="tab-pane active">
                <table class="table table-bordered table-hover table-export mb-none">
                    <thead><tr><th>#</th><th>Exam</th><th>Student</th><th>Register No</th><th>OCR Text</th><th>Review Note</th><th>Status</th></tr></thead>
                    <tbody><?php $i=1; foreach($sheets as $row): ?><tr><td><?=$i++?></td><td><?=html_escape($row['title'])?></td><td><?=html_escape(trim($row['first_name'].' '.$row['last_name']))?></td><td><?=html_escape($row['register_no'])?></td><td><?=nl2br(html_escape(character_limiter($row['ocr_text'], 120)))?></td><td><?=html_escape($row['review_note'])?></td><td><?=html_escape($row['review_status'])?></td></tr><?php endforeach; ?></tbody>
                </table>
            </div>
            <div id="upload" class="tab-pane">
                <?=form_open_multipart('smart_exam/upload_ocr', array('class' => 'form-horizontal form-bordered frm-submit'))?>
                <div class="alert alert-info">This page stores OCR answer sheets and extracted text for teacher review. It supports phone camera capture for normal answer sheets.</div>
                <div class="form-group"><label class="col-md-3 control-label">OCR Exam</label><div class="col-md-6"><?php $arr=array(''=>translate('select')); foreach($exams as $r){$arr[$r['id']]=$r['title'];} echo form_dropdown('exam_id',$arr,$exam_id,"class='form-control' data-plugin-selectTwo data-width='100%'"); ?><span class="error"></span></div></div>
                <div class="form-group"><label class="col-md-3 control-label">Student</label><div class="col-md-6"><?php $students=$this->db->select('id,CONCAT_WS(" ",first_name,last_name) as name,register_no')->get('student')->result(); $a=array(''=>translate('select')); foreach($students as $s){$a[$s->id]=$s->name.' ('.$s->register_no.')';} echo form_dropdown('student_id',$a,'',"class='form-control' data-plugin-selectTwo data-width='100%'"); ?><span class="error"></span></div></div>
                <div class="form-group"><label class="col-md-3 control-label">Sheet File</label><div class="col-md-6"><input type="file" name="sheet_file" accept="image/*,.pdf" capture="environment" class="form-control"></div></div>
                <div class="form-group"><label class="col-md-3 control-label">Extracted OCR Text</label><div class="col-md-6"><textarea rows="5" class="form-control" name="ocr_text" placeholder="Paste OCR text here or integrate OCR engine output"></textarea></div></div>
                <div class="form-group"><label class="col-md-3 control-label">Review Note</label><div class="col-md-6"><textarea rows="3" class="form-control" name="review_note"></textarea></div></div>
                <footer class="panel-footer"><div class="row"><div class="col-md-offset-3 col-md-2"><button type="submit" class="btn btn-default btn-block">Save OCR Sheet</button></div></div></footer>
                <?=form_close()?>
            </div>
        </div>
    </div>
</section>
