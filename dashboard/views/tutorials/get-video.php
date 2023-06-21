<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<?php
if ($lecture) {
    if (!empty($videoUrl)) { ?>
        <div class="course-video ratio ratio--2by1 ">
            <iframe src="<?php echo $videoUrl; ?>" style="border:0;width:100%;height:100%" allow="encrypted-media" allowfullscreen></iframe>
            <script>
                const iframe = document.querySelector("iframe");
                const player = VdoPlayer.getInstance(iframe);

                player.video.addEventListener("play", function() {
                    alert('Playing');
                    console.log("Video is playing");
                });
                // player.video.addEventListener("ended", function() {
                //     alert('complete');
                //     console.log("Video is complete");
                // });
                $(player.video).bind("ended", function() {
                    alert('Video ended!');
                });
                player.api.getTotalPlayed().then(function(data) {
                    alert('Video playback');
                    console.log("Video playback: ", data);
                });
            </script>
        </div>
        <div class="directions">
            <?php if ($previousLecture) { ?>
                <a href="javascript:void(0)" class="directions-prev getPrevJs">
                    <span class="directions-title">
                        <?php echo $previousLecture['lecture_order'] . '. ' . $previousLecture['lecture_title']; ?>
                    </span>
                    <span href="javascript:void(0)" class="directions-prev__control"></span>
                </a>
            <?php } ?>
            <?php if ($nextLecture) { ?>
                <a href="javascript:void(0)" class="directions-next getNextJs">
                    <span class="directions-title">
                        <?php echo $nextLecture['lecture_order'] . '. ' . $nextLecture['lecture_title']; ?>
                    </span>
                    <span href="javascript:void(0)" class="directions-next__control"></span>
                </a>
            <?php } ?>
        </div>
    <?php
    }
    ?>
    <script>
        $(document).ready(function() {
            var isLast = "<?php echo $lecture['lecture_order']; ?>";
            $('.getPrevJs, .getNextJs').attr('last-record', 0);
            if (isLast <= 1) {
                $('.getPrevJs').attr('last-record', 1);
            }
        });
    </script><?php
            } else { ?>
    <script>
        $(document).ready(function() {
            $('.getNextJs').attr('last-record', 1);
        });
    </script> <?php
            }
