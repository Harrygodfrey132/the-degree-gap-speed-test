<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<div class='page'>
    <div class='fixed_container'>
        <div class="row">
            <div class="space">
                <div class="page__title">
                    <div class="row">
                        <div class="col--first col-lg-auto">
                            <span class="page__icon"><i class="ion-android-star"></i></span>
                            <h5><?php echo Label::getLabel('LBL_Manage_Currencies'); ?> </h5>
                            <?php $this->includeTemplate('_partial/header/header-breadcrumb.php'); ?>
                        </div>
                        <?php if ($canEdit) { ?>
                            <div class="col-lg-auto">
                                <div class="buttons-group">
                                    <?php $lastSync = str_replace('{datetime}', MyDate::formatDate($fixerConfig['last_synced']), Label::getLabel('LBL_LAST_SYNCED_ON_{datetime}')); ?>
                                    <span id="last-sync" class="-color-secondary span-right sync-rates-js <?php echo ($fixerConfig['status'] == AppConstant::YES) ? 'show' : 'hide'; ?>"><?php echo $lastSync; ?></span>
                                    <a href="javascript:void(0);" id="sync-rates-btn" onclick="syncRates();" class="btn-primary sync-rates-js <?php echo ($fixerConfig['status'] == AppConstant::YES) ? 'show' : 'hide'; ?>"><?php echo Label::getLabel('LBL_SYNC_RATES'); ?></a>
                                    <a href="javascript:void(0);" onclick="getConfigurationForm();" class="btn-primary"><?php echo Label::getLabel('LBL_CONFIGURATION'); ?></a>
                                    <a href="javascript:void(0);" onclick="editCurrencyForm(0);" class="btn-primary"><?php echo Label::getLabel('LBL_ADD_NEW'); ?></a>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <section class="section">
                    <div class="sectionbody">
                        <div class="tablewrap">
                            <div id="listing">
                                <?php echo Label::getLabel('LBL_Processing...'); ?>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>