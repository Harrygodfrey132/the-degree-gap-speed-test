<?php

class VideoStreamer extends FatModel
{
    private $streamer;
    private $videoId;

    const TYPE_VIDEO_CIPHER = 'VideoCipher';

    public function __construct(string $type)
    {
        $this->streamer = new $type();
    }

    public function getVideoId()
    {
        return $this->videoId;
    }

    public function getUrl(string $id, $autoPlay = false)
    {
        if (empty($id)) {
            return false;
        }
        if (!$result = $this->streamer->getOtp($id)) {
            return false;
        }
        /* returned this key in case of error */
        if (isset($result['message'])) {
            return false;
        }
        $params = ['otp' => $result['otp'], 'playbackInfo' => $result['playbackInfo'], 'loop' => false];
        if ($autoPlay) {
            $params['autoplay'] = true;
        }

        return VideoCipher::VIDEO_URL . '?' . http_build_query($params);
    }

    public static function convertDuration($duration, $seconds = false, $format = true)
    {
        $formattedTime = [];
        $time = [];

        /* hours */
        $hrs = floor($duration / 3600);
        if ($hrs > 0) {
            $formattedTime[] =  $hrs . strtolower(Label::getLabel('LBL_H'));
        }
        $time[] = $hrs;
    
        /* minutes */
        $min = gmdate("i", $duration);
        if ($min > 0) {
            $formattedTime[] = $min . strtolower(Label::getLabel('LBL_M'));
        }
        $time[] = $min;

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

        if (!$credentials = $this->streamer->getCredentials()) {
            $this->error = $this->streamer->getError();
            return false;
        }
        if (empty($credentials['videoId'])) {
            $this->error = Label::getLabel('LBL_UNBALE_TO_UPLOAD_THE_FILE');
            return false;
        }
        $this->videoId = $credentials['videoId'];
        $credentials = (array)$credentials['clientPayload'];

        $this->streamer->params = [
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
        if (!$this->streamer->upload($file)) {
            $this->error = $this->streamer->getError();
            return false;
        }
        return true;
    }

    public function remove(string $id)
    {
        if (empty($id)) {
            return true;
        }
        if (!$this->streamer->remove($id)) {
            $this->error = $this->streamer->getError();
            return false;
        }
        return true;
    }

    public function getDetails(string $id)
    {
        if (empty($id)) {
            return true;
        }
        if (!$response = $this->streamer->get($id)) {
            $this->error = $this->streamer->getError();
            return false;
        }
        return $response;
    }
}
