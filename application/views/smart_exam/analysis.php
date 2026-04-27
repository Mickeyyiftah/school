<section class="panel">
    <header class="panel-heading"><h4 class="panel-title">Exam Analysis</h4></header>
    <div class="panel-body">
        <?=form_open('smart_exam/analysis', array('method' => 'get', 'class' => 'form-inline mb-md'))?>
        <?php $arr=array(''=>translate('select')); foreach($exams as $r){$arr[$r['id']]=$r['title'].' ('.strtoupper($r['exam_mode']).')';} echo form_dropdown('exam_id',$arr,$exam_id,"class='form-control' data-plugin-selectTwo data-width='300px' onchange='window.location=".json_encode(base_url('smart_exam/analysis/'))." + this.value'"); ?>
        <?=form_close()?>
        <?php if (!empty($analysis)): ?>
        <div class="row">
            <div class="col-md-3"><div class="well well-sm"><h4 class="mt-none">Average Mark</h4><p class="mb-none"><?=number_format((float)$analysis['omr']['avg_mark'], 2)?></p></div></div>
            <div class="col-md-3"><div class="well well-sm"><h4 class="mt-none">Top / Lowest</h4><p class="mb-none"><?=number_format((float)$analysis['omr']['top_mark'],2)?> / <?=number_format((float)$analysis['omr']['low_mark'],2)?></p></div></div>
            <div class="col-md-3"><div class="well well-sm"><h4 class="mt-none">OMR Sheets</h4><p class="mb-none"><?=intval($analysis['omr']['total_scan'])?></p></div></div>
            <div class="col-md-3"><div class="well well-sm"><h4 class="mt-none">OCR Pending</h4><p class="mb-none"><?=intval($analysis['ocr']['pending_review'])?></p></div></div>
        </div>
        <table class="table table-bordered table-hover">
            <thead><tr><th>Question No</th><th>Attempts</th><th>Correct</th><th>Accuracy %</th></tr></thead>
            <tbody>
                <?php foreach($analysis['question_stats'] as $row): $acc = $row['total_attempt'] > 0 ? ($row['total_correct'] / $row['total_attempt']) * 100 : 0; ?>
                <tr><td><?=html_escape($row['question_no'])?></td><td><?=html_escape($row['total_attempt'])?></td><td><?=html_escape($row['total_correct'])?></td><td><?=number_format($acc,2)?>%</td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="alert alert-info mb-none">Choose an exam to view OMR/OCR analysis, item performance, and review workload.</div>
        <?php endif; ?>
    </div>
</section>
