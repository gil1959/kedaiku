<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Forum extends CI_Controller {

    public function index() {
        // Mengalihkan ke halaman utama (home)
        redirect(base_url());
    }

    public function topic_baru() {
        redirect(base_url());
    }

    public function topic_edit() {
        redirect(base_url());
    }

    public function read() {
        redirect(base_url());
    }

    public function sendComment() {
        redirect(base_url());
    }

    public function topic_delete() {
        redirect(base_url());
    }

    public function deleteFile_forum() {
        redirect(base_url());
    }

    public function upload_forum() {
        redirect(base_url());
    }
}