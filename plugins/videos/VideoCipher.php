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
    private $method = 'POST';
    private $folder = 'c3aa3ea38c3842ebadaf5d7ee96075b4';
    public $params = [];

    const HOST = 'https://dev.vdocipher.com/api/';
    const VIDEO_URL = 'https://player.vdocipher.com/v2/';

    public function __construct()
    {
        parent::__construct();
    }

    public function setEndpoint(string $endpoint)
    {
        $this->endpoint = $endpoint;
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
            $this->error = Label::getLabel("LBL_CONFIGURATION_NOT_SET");
            return false;
        }
        return true;
    }

    public function getOtp(string $id)
    {
        if (empty($id)) {
            $this->error = Label::getLabel("LBL_INVALID_ID");
            return false;
        }
        $this->setEndpoint(self::HOST . "videos/" . $id . "/otp");
        return $this->exeCurlRequest();
    }

    public function getCredentials()
    {
        $this->method = 'PUT';
        $this->endpoint = self::HOST . 'videos?title=CourseVideo&folderId=' . $this->folder;
        
        if (!$response = $this->exeCurlRequest()) {
            return false;
        }
        return $response;
    }

    public function get(string $id)
    {
        $this->method = 'GET';
        $this->endpoint = self::HOST . 'videos/' . $id;

        if (!$response = $this->exeCurlRequest()) {
            return false;
        }
        return $response;
    }

    public function remove(string $id)
    {
        $this->method = 'DELETE';
        $this->endpoint = self::HOST . 'videos?videos=' . $id;
        
        if (!$response = $this->exeCurlRequest()) {
            return false;
        }
        return true;
    }

    public function upload($file)
    {
        $uploadCredentials = $this->params;
        $url = $this->endpoint;

        $filePath = $file['tmp_name'];
        $ch = curl_init($uploadCredentials['uploadLink']);
        curl_setopt ($ch, CURLOPT_POST, 1);
        curl_setopt ($ch, CURLOPT_POSTFIELDS, [
            'policy' => $uploadCredentials['policy'],
            'key'    => $uploadCredentials['key'],
            'x-amz-signature' => $uploadCredentials['x-amz-signature'],
            'x-amz-algorithm' => $uploadCredentials['x-amz-algorithm'],
            'x-amz-date' => $uploadCredentials['x-amz-date'],
            'x-amz-credential' => $uploadCredentials['x-amz-credential'],
            'success_action_status' => 201,
            'success_action_redirect' => '',
            'file' => new \CurlFile($filePath, $file['type'], $file['name']),
        ]);
        curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt( $ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt( $ch, CURLOPT_SSL_VERIFYPEER, 0);

        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);

        curl_close($ch);

        if (!$err && $httpcode === 201) {
            return true;
        } else {
            $this->error = "cURL Error #:" . (($err) ? $err : $response);
            return false;
        }
    }

    private function exeCurlRequest()
    {
        $headers = array(
            "Accept: application/json",
            "Authorization: Apisecret " . $this->apiKey,
            "Content-Type: application/json"
        );
        $params = $this->params;
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $this->method,
            CURLOPT_POSTFIELDS => json_encode($params),
            CURLOPT_HTTPHEADER => $headers,
        ));

        $response = curl_exec($curl);
        // pr($response, 0);
        $err = curl_error($curl);
        curl_close($curl);
        if ($err) {
        // die('1');
            $this->error = "cURL Error #:" . $err;
            return false;
        } elseif (!empty($response['message'])) {
            // die('2');
            $this->error = "Error :" . $response['message'];
            return false;
        }
        return (array)json_decode($response, true);
    }
}
