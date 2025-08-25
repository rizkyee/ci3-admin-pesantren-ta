<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// application/libraries/Spreadsheet.php


use PhpOffice\PhpSpreadsheet\Spreadsheet as PhpSpreadsheet;

class CI_Spreadsheet extends PhpSpreadsheet
{
    public function __construct()
    {
        parent::__construct();
    }
}

