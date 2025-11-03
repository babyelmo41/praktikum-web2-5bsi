<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Hello_model extends CI_Model
{
    public function hello_npm()
    {
        return "Hallo, perkenalkan nama saya Aulia Izza Fahlevi NPM 2310020002";
    }

    public function hello_mvc()
    {
        return "Ini menggunakan MVC buatan 2310020002";
    }

    public function kelas()
    {
        return "Kelas 5B SI Reg Banjarmasin";
    }
}
