<?php

/**
 * Video Cipher
 * 
 * @author Fatbit Technologies
 */
class VideoCipher extends FatModel
{
    private $apiKey;
    private $endpoint = '';
    private $folderId = '';
    public $params = [];
    private $hostUrl = "";

    const HOST_DEV = 'https://dev.vdocipher.com/api/';
    const HOST_LIVE = 'https://vdocipher.com/api/';
    const VIDEO_URL = 'https://player.vdocipher.com/v2/';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Initialize Translator Method
     * 
     * @return bool
     */
    public function init(): bool
    {
        $this->apiKey = FatApp::getConfig('CONF_VIDEO_CIPHER_API_KEY');
        if (empty($this->apiKey)) {
            $this->error = Label::getLabel("LBL_CIPHER_CONFIGURATION_NOT_SET");
            return false;
        }
        $this->folderId = FatApp::getConfig('CONF_VIDEO_CIPHER_FOLDER_ID'); 
        $isLive =  FatApp::getConfig('CONF_ENABLE_LIVE_VIDEO_CIPHER');
        $this->hostUrl = ($isLive) ? self::HOST_LIVE : self::HOST_DEV;

        return true;
    }

    public function getOtp(string $id)
    {
        if (!$this->init()) {
            return false;
        }
        if (empty($id)) {
            $this->error = Label::getLabel("LBL_INVALID_ID");
            return false;
        }
        $this->endpoint = $this->hostUrl . "videos/" . $id . "/otp";
        return $this->exeCurlRequest();
    }

    public function getCredentials()
    {
        if (!$this->init()) {
            return false;
        }
        $this->endpoint = $this->hostUrl . 'videos?title=CourseVideo';
        if (!empty($this->folderId)) {
            $this->endpoint .= '&folderId=' . $this->folderId;
        }

        if (!$response = $this->exeCurlRequest('PUT')) {
            return false;
        }
        return $response;
    }

    public function get(string $id)
    {
        if (!$this->init()) {
            return false;
        }
        $this->params = [];
        $this->endpoint = $this->hostUrl . 'videos/' . $id;
        if (!$response = $this->exeCurlRequest('GET')) {
            return false;
        }
        return $response;
    }

    public function remove(string $id)
    {
        if (!$this->init()) {
            return false;
        }
        $this->endpoint = $this->hostUrl . 'videos?videos=' . $id;

        if (!$this->exeCurlRequest('DELETE')) {
            return false;
        }
        return true;
    }

    public function upload($file)
    {
        if (!$this->init()) {
            return false;
        }
        if (!$this->exeCurlRequest('POST', $file)) {
            return false;
        }
        return true;
    }

    private function exeCurlRequest(string $method = 'POST', $file = false)
    {
        $headers = array(
            "Accept: application/json",
            "Authorization: Apisecret " . $this->apiKey,
            "Content-Type: application/json"
        );
        $params = !empty($this->params) ? json_encode($this->params) : [];
        if ($file) {
            $uploadCredentials = $this->params;
            $filePath = $file['tmp_name'];
            $filetype = $file['type'];
            $filename = $file['name'];
            $curl = curl_init($uploadCredentials['uploadLink']);
            unset($uploadCredentials['uploadLink']);
            curl_setopt($curl, CURLOPT_POST, 1);
            $uploadCredentials['file'] =  new \CurlFile($filePath, $filetype, $filename);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $uploadCredentials);
            curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1);
        } else {
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_POSTFIELDS, $params);
            curl_setopt($curl, CURLOPT_URL, $this->endpoint);
            curl_setopt($curl, CURLOPT_ENCODING, "");
            curl_setopt($curl, CURLOPT_MAXREDIRS, 10);
            curl_setopt($curl, CURLOPT_TIMEOUT, 30);
            curl_setopt($curl, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        }

        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);

        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $err = curl_error($curl);
        curl_close($curl);
        if ($file) {
            if (!$err && $httpcode === 201) {
                return true;
            } else {
                $this->error = "cURL Error #:" . (($err) ? $err : $response);
                return false;
            }
        } else {
            if ($err) {
                $this->error = "cURL Error #:" . $err;
                return false;
            } elseif (!empty($response['message'])) {
                $this->error = "Error :" . $response['message'];
                return false;
            }
            return (array)json_decode($response, true);
        }
    }
}
