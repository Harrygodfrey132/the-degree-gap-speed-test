<div class="modal-custom" id="modal-consultation">
    <div class="d-flex justify-content-between p-2">
        <figure class="logo"><?php echo MyUtility::getLogo($siteLangId) ?></figure>
        <button type="button" class="btn-close yocoachmodalJs" data-bs-dismiss="modal" aria-label=""></button>
    </div>
    <div class="modal-content-custom">
        <h2><?php echo Label::getLabel('LBL_Book_Your_Free_Consultation') ?></h2>
        <p><?php echo Label::getLabel('LBL_Expert_Solutions_For_Better_Grades._Limited_spots_available!') ?></p>
        <button class="cta-button" onclick="window.open('https://cal.com/thedegreegap/15min?date=2024-07-31&month=2024-07', '_blank')"><?php echo Label::getLabel('LBL_Schedule_Your_Call_Now') ?></button>
        <div class="decline-text"><?php echo Label::getLabel("No,_I_don't_like_FREE_stuff") ?></div>
    </div>
</div>