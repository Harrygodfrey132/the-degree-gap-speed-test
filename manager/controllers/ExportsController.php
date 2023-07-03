<?php

/**
 * Exports is used for CSV Exports handling
 *  
 * @package YoCoach
 * @author Fatbit Team
 */
class ExportsController extends AdminBaseController
{

    /**
     * Initialize GiftCard
     * 
     * @param string $action
     */
    public function __construct(string $action)
    {
        parent::__construct($action);
        $this->objPrivilege->canViewExportHistory();
    }

    /**
     * Render Search Form
     */
    public function index()
    {
        $this->set('frmSearch', ExportSearch::getSearchForm());
        $this->_template->render();
    }

    /**
     * Search & List
     */
    public function search()
    {
        $frm = ExportSearch::getSearchForm();
        if (!$post = $frm->getFormDataFromArray(FatApp::getPostedData())) {
            FatUtility::dieJsonError(current($frm->getValidationErrors()));
        }
        $srch = new ExportSearch();
        $srch->applySearchConditions($post);
        $srch->addOrder('export_id', 'DESC');
        $srch->setPageSize($post['pagesize']);
        $srch->setPageNumber($post['pageno']);
        if (FatApp::getPostedData('export')) {
            return ['post' => $post, 'srch' => $srch];
        }
        $this->set('rows', $srch->fetchAndFormat());
        $this->set('recordCount', $srch->recordCount());
        $this->set('post', $post);
        $this->_template->render(false, false);
    }

    public function download(int $id)
    {
        $row = Export::getAttributesById($id);
        if (empty($row)) {
            FatUtility::exitWithErrorCode(404);
        }
        $class = 'Export' . $row['export_type'];
        $export = new $class($this->siteLangId, $id);
        if ($export->download() === false) {
            FatUtility::exitWithErrorCode(404);
        }
    }

}
