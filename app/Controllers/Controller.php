<?php
namespace App\Controllers;
use League\Plates\Engine;
class Controller
{
    protected Engine $view;
    //Khởi tạo thư viện Plates 
    public function __construct()
    {
       $this->view = new Engine(dirname(__DIR__) . '/Views');
    }
    //Hàm hiển thị trang
    protected function sendPage(string $page, array $data = []) : void
    {
        echo $this->view->render($page, $data);
    }
}