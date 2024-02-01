<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class="modal-header padding-bottom-6">
    <h5><?php echo $course['course_title'] ?></h5>
    <button type="button" class="btn-close yocoachmodalJs" data-bs-dismiss="modal" aria-label=""></button>
</div>
<div class="modal-body padding-0">
<div class="preview-video ratio ratio--16by9">
            <?php $style = 'block;';
            if ($videoUrl) {
                $style = 'none;';
            }
            ?>
            <iframe width="100%" height="100%" src="<?php echo $videoUrl ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen="" allow="encrypted-media"></iframe>
            <div class="course-video-error ratio ratio--2by1 heading-4 color-danger" style="display:<?php echo $style; ?>">
                <div class="d-flex justify-content-center align-items-center direction-column">
                    <svg fill="var(--color-danger)">
                        <use xlink:href="<?php echo CONF_WEBROOT_DASHBOARD ?>images/sprite.svg#issue"></use>
                    </svg>
                    <span><?php echo Label::getLabel("LBL_VIDEO_NOT_FOUND"); ?></span>
                </div>
            </div>
        </div>
</div>