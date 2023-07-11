<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>

<?php
if ($lecture) {
    if (!empty($videoUrl)) { ?>
        <div class="course-video ratio ratio--2by1 ">
            <script>
                // var iframes = document.querySelectorAll('iframe');
                // if (iframes.length > 0) {

                //     for (var i = 0; i < iframes.length; i++) {
                //         if (iframes[i].dataset.id == 'vdocipher') {

                //             iframes[i].parentNode.removeChild(iframes[i]);
                //         }

                //     }
                // }
            </script>
            <iframe data-id="vdocipher" src="<?php echo $videoUrl; ?>" style="border:0;width:100%;height:100%" allow="encrypted-media" allowfullscreen></iframe>
            <script>
                var iframe = document.querySelector("iframe");
                var player = VdoPlayer.getInstance(iframe);

                const playvideo = () => {
                    player.video.play();
                };



                var endedHandler = () => {
                    getLecture(1, 1);
                    playvideo();
                };
                player.video.addEventListener("play", playvideo);

                player.video.addEventListener("ended", endedHandler);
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
