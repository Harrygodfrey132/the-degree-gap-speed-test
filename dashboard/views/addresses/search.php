<div class="content-panel__head">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h5><?php echo Label::getLabel('LBL_MANAGE_ADDRESSES'); ?></h5>
        </div>
        <div><a href="javascript:void(0);" onclick="addressForm(0);" class="btn btn--small btn--bordered color-secondary"><?php echo Label::getLabel('LBL_ADD_NEW'); ?></a></div>
    </div>
</div>
<div class="content-panel__body">
    <div class="form">
        <div class="form__body padding-0">
            <div class="table-scroll">
                <table class="table table--bordered table--responsive">
                    <tr class="title-row">
                        <th><?php echo $lblAddress = Label::getLabel('LBL_Street'); ?></th>
                        <th><?php echo $lblPhone = Label::getLabel('LBL_Phone'); ?></th>
                        <th><?php echo $lblZipCode = Label::getLabel('LBL_ZIPCODE'); ?></th>
                        <th><?php echo $lblCITY = Label::getLabel('LBL_CITY'); ?></th>
                        <th><?php echo $lblSTATE = Label::getLabel('LBL_STATE'); ?></th>
                        <th><?php echo $lblCOUNTRY = Label::getLabel('LBL_COUNTRY'); ?></th>
                        <th><?php echo $lblDefault = Label::getLabel('LBL_IS_DEFAULT'); ?></th>
                        <th width="15%"><?php echo $lblAction = Label::getLabel('LBL_ACTIONS'); ?></th>
                    </tr>
                    <?php foreach ($records as $address) { ?>
                        <tr id="address-<?php echo $address['usradd_id']; ?>">
                            <td>
                                <div class="flex-cell">
                                    <div class="flex-cell__label"><?php echo $lblAddress; ?></div>
                                    <div class="flex-cell__content">
                                        <div class="data-group">
                                            <?php echo $address['usradd_address']; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="flex-cell">
                                    <div class="flex-cell__label"><?php echo $lblPhone; ?></div>
                                    <div class="flex-cell__content">
                                        <div class="data-group">
                                            <?php echo $address['usradd_phone']; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="flex-cell">
                                    <div class="flex-cell__label"><?php echo $lblZipCode; ?></div>
                                    <div class="flex-cell__content">
                                        <div class="data-group">
                                            <?php echo $address['usradd_zipcode']; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="flex-cell">
                                    <div class="flex-cell__label"><?php echo $lblCITY; ?></div>
                                    <div class="flex-cell__content">
                                        <div class="data-group">
                                            <?php echo $address['usradd_city']; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="flex-cell">
                                    <div class="flex-cell__label"><?php echo $lblSTATE; ?></div>
                                    <div class="flex-cell__content">
                                        <div class="data-group">
                                            <?php echo $address['state_name']; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="flex-cell">
                                    <div class="flex-cell__label"><?php echo $lblCOUNTRY; ?></div>
                                    <div class="flex-cell__content">
                                        <div class="data-group">
                                            <?php echo $address['country_name']; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="flex-cell">
                                    <div class="flex-cell__label"><?php echo $lblDefault; ?></div>
                                    <div class="flex-cell__content">
                                        <div class="data-group">
                                            <?php echo AppConstant::getYesNoArr($address['usradd_default']); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="flex-cell">
                                    <div class="flex-cell__label"><?php echo $lblAction; ?></div>
                                    <div class="flex-cell__content">
                                        <div class="actions-group">
                                            <a href="javascript:void(0);" onclick="addressForm('<?php echo $address['usradd_id']; ?>');" class="btn btn--bordered btn--shadow btn--equal margin-1 is-hover">
                                                <svg class="icon icon--issue icon--small">
                                                    <use xlink:href="<?php echo CONF_WEBROOT_URL . 'images/sprite.svg#edit'; ?>"></use>
                                                </svg>
                                                <div class="tooltip tooltip--top bg-black"><?php echo Label::getLabel('LBL_EDIT'); ?></div>
                                            </a>
                                            <a href="javascript:void(0);" onclick="removeAddress('<?php echo $address['usradd_id']; ?>');" class="btn btn--bordered btn--shadow btn--equal margin-1 is-hover">
                                                <svg class="icon icon--issue icon--small">
                                                    <use xlink:href="<?php echo CONF_WEBROOT_URL . 'images/sprite.svg#trash'; ?>"></use>
                                                </svg>
                                                <div class="tooltip tooltip--top bg-black"><?php echo Label::getLabel('LBL_DELETE'); ?></div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if (count($records) < 1) { ?>
                        <tr>
                            <td colspan="8"><?php echo Label::getLabel('LBL_NO_RECORD_FOUND') ?></td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
        <div class="form__actions">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <input type="button" onclick="$('.teacher-preferences-js').trigger('click');" value="<?php echo label::getLabel('LBL_BACK'); ?>">
                </div>
                <div>
                    <input type="button" value="<?php echo label::getLabel('LBL_next'); ?>" onclick="$('.teacher-bankinfo-js').trigger('click');">
                </div>
            </div>
        </div>
    </div>
</div>