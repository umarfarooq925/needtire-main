<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Toastr;
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    private $message;

    private $call_back;

    private $data;

    protected function setResponse($status,$message,$data = [])
    {
        $this->call_back['status']  = $status;
        
        $this->call_back['message'] = $message;

        $this->call_back['data'] = $data;
    }

    protected function getResponse()
    {
        return $this->call_back;
    }

    protected function errorMessage($message,$status = 1)
    {

        $this->clearMessageLog($status);
        Toastr::error($message, 'Fail', ["positionClass" => "toast-top-right"]);
    }

    protected function clearMessageLog($status)
    {
        if($status == 1)
        {
            Toastr::clear();
        }

    }

    protected function successMessage($message,$log_message = "",$status = 1)
    {
        $this->clearMessageLog($status);


        Toastr::success($message, 'Success', ["positionClass" => "toast-top-right"]);
        
        // if(strlen(trim($log_message)) > 0)
        // {

        //     $this->createLogs($log_message);

        // }
        // else
        // {
        //     $this->createLogs($message);
        // }
    }

    
}
