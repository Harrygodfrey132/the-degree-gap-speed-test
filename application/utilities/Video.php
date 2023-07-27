<?php

class Video
{
    private $instance;
    private $error;
    private $videoId;

    public function __construct()
    {
        $this->instance = new VideoCipher();
        if (!$this->instance->init()) {
            MyUtility::dieJsonError($this->instance->getError());
            return false;
        }
    }

    public function getVideoId()
    {
        return $this->videoId;
    }

    public function getError()
    {
        return $this->error;
    }

    public function getUrl(string $id, $autoPlay = false)
    {
        if (empty($id)) {
            return false;
        }
        if (!$result = $this->instance->getOtp($id)) {
            return false;
        }
        /* returned this key in case of error */
        if (isset($result['message'])) {
            return false;
        }
        $autoplaystr = ($autoPlay) ? '&autoplay=true' : "";

        return VideoCipher::VIDEO_URL . '?otp=' . $result['otp'] . '&playbackInfo=' . $result['playbackInfo'] . '&loop=false' . $autoplaystr;
    }

    public static function convertDuration($duration, $hours = true, $minutes = true, $seconds = false, $format = true)
    {
        $formattedTime = [];
        $time = [];
        if ($hours) {
            $hrs = floor($duration / 3600);
            if ($hrs > 0) {
                $formattedTime[] =  $hrs . strtolower(Label::getLabel('LBL_H'));
            }
            $time[] = $hrs;
        }
        if ($minutes) {
            $min = gmdate("i", $duration);
            if ($min > 0) {
                $formattedTime[] = $min . strtolower(Label::getLabel('LBL_M'));
            }
            $time[] = $min;
        }
        if ($seconds) {
            $sec = gmdate("s", $duration);
            if ($sec > 0) {
                $formattedTime[] = $sec . strtolower(Label::getLabel('LBL_S'));
            }
            $time[] = $sec;
        }
        if ($format == true) {
            return (count($formattedTime) > 0) ? implode(' ', $formattedTime) : '';
        } else {
            return (count($time) > 0 && array_sum($time) > 0) ? implode(':', $time) : '';
        }
    }

    public function upload($file)
    {
        $VideoExtentions =  Afile::getAllowedExts(Afile::TYPE_COURSE_PREVIEW_VIDEO);

        $fileExtention = pathinfo($file['name'], PATHINFO_EXTENSION);

        if (!in_array($fileExtention, $VideoExtentions)) {
            $this->error = Label::getLabel('LBL_VIDEO_EXTENSION_IS_NOT_ALLOWED');
            return false;
        }

        if (!$credentials = $this->instance->getCredentials()) {
            $this->error = $this->instance->getError();
            return false;
        }
        if (empty($credentials['videoId'])) {
            $this->error = Label::getLabel('LBL_UNBALE_TO_UPLOAD_THE_FILE');
            return false;
        }
        $this->videoId = $credentials['videoId'];
        $credentials = (array)$credentials['clientPayload'];



        $this->instance->params = [
            'policy' => $credentials['policy'],
            'key' => $credentials['key'],
            'x-amz-signature' => $credentials['x-amz-signature'],
            'x-amz-credential' => $credentials['x-amz-credential'],
            'x-amz-algorithm' => $credentials['x-amz-algorithm'],
            'x-amz-date' => $credentials['x-amz-date'],
            'success_action_status' => 201,
            'success_action_redirect' => "",
            'uploadLink' => $credentials['uploadLink'],
        ];

        if (!$this->instance->upload($file)) {
            $this->error = $this->instance->getError();
            return false;
        }
        return true;
    }

    public function remove(string $id)
    {
        if (empty($id)) {
            return true;
        }
        if (!$this->instance->remove($id)) {
            $this->error = $this->instance->getError();
            return false;
        }
        return true;
    }

    public function getDetails(string $id)
    {
        if (empty($id)) {
            return true;
        }
        if (!$response = $this->instance->get($id)) {
            $this->error = $this->instance->getError();
            return false;
        }
        return $response;
    }
}
