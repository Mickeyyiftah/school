<section class="panel">
    <header class="panel-heading"><h4 class="panel-title">Manage Questions - <?=html_escape($exam->title)?></h4></header>
    <div class="panel-body">
        <p class="text-muted">Select questions from the question bank to generate the OMR/OCR question list and answer key for this exam.</p>
        <?=form_open('smart_exam/save_exam_questions/' . $exam->id, array('class' => 'frm-submit'))?>
        <table class="table table-bordered table-hover">
            <thead><tr><th width="40"></th><th>Question</th><th>Answer Key</th><th>Mark</th><th>Difficulty</th></tr></thead>
            <tbody>
                <?php foreach($questions as $row): ?>
                <tr>
                    <td><input type="checkbox" name="question_ids[]" value="<?=$row['id']?>" <?=isset($selected[$row['id']]) ? 'checked' : ''?>></td>
                    <td><?=html_escape($row['question_title'])?></td>
                    <td><?=html_escape($row['answer_key'])?></td>
                    <td><?=html_escape($row['mark'])?></td>
                    <td><?=html_escape($row['difficulty_level'])?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <button type="submit" class="btn btn-default">Save Question List</button>
        <?=form_close()?>
    </div>
</section>
