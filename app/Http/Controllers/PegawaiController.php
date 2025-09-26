<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index(){
            $data ['employee_name']    = 'NarumBella';
            $data ['age']              = 19;
            $data ['position']         = 'Buruh';
            $data ['skills']           = ['Dodos','Memupuk','Pruning','Memanjat','Mengutip'];
            $data ['join_date']        = date('Y-m-d H:i:s');
            $data ['working_duration'] = 731;
            $data ['salary']           = 'Rp.5.000.000';
            $data ['career_goal']      = 'Pendodos handal';
            return view('pegawai', $data );
    }
}

