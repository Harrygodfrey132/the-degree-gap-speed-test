<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="facebox-panel">
    <div class="facebox-panel__head padding-bottom-6">
        <h5><?php echo $course['course_title'] ?></h5>
    </div>
    <div class="facebox-panel__body padding-0">
        <div class="preview-video ratio ratio--16by9">
            <iframe src="<?php echo $videoUrl; ?>" style="border:0;width:100%;height:100%" allow="encrypted-media" allowfullscreen></iframe>
        </div>
    </div>
</div>