<?php 
use Xendit\Xendit;
if ($this->input->post('id')=='1'){
    echo "<div id='transfer' style='padding:0px 10px 10px 10px'>
    <center><i><b style='color:red'>Catatan</b> : Transfer tepat hingga 3 digit terakhir.</i></center><br>
        <div class='alert alert-success' style='border-left:3px solid; margin-bottom:15px; background-color: #ffffff;'><b>Silahkan Transfer Langsung ke</b></div>
        <div class='alert alert-warning'><b>PENTING</b> - Jika sudah Transfer maka silahkan untuk melakukan Konfirmasi pembayaran <a target='_BLANK' style='font-weight:bold' href='".base_url()."konfirmasi/index?kode=$invoice'><u>Disini</u></a>.</div>
        <hr>
        <div style='height:250px; overflow:scroll'>
        <dl style='padding:0px 10px 10px 10px'>";
            $nooo = 1;
            $rekening = $this->model_app->view('rb_rekening');
            foreach ($rekening->result_array() as $row){
                echo "<img style='max-width: 100px; float: left; margin-right:7px; border: 1px solid #c1c1c1;' src='".base_url()."asset/images/$row[gambar]'>
                <dd>$row[nama_bank] a/n <b>$row[pemilik_rekening]</b></dd>
                    <dd style='border-bottom:1px dotted #cecece; margin-bottom:10px'><span class='rekening$nooo'>
                    <input class='rekeningx' style='border:none; padding:0px; margin:0px; height:20px' onClick=\"this.select();\" type='text' value='$row[no_rekening]' readonly='on'></span></dd>";
                $nooo++;
            }
        echo "</dl>
        </div>
        <br><a class='ps-btn ps-btn--outline ps-btn--fullwidth manual' style='margin-bottom:5px; padding:5px 10px' href='#' data-toggle='modal' data-target='#pembayaran' data-dismiss='modal'>Kembali</a>
    </div>";
}elseif ($this->input->post('id')=='2'){
    echo "<div id='tripay' style='padding:0px 10px 10px 10px'>
        <div class='alert alert-success' style='border-left:3px solid; margin-bottom:15px; background-color: #ffffff;'><b>Pilih Channel Pembayaran</b></div>
        <div style='height:250px; overflow:scroll'>
        <dl style='padding:0px 10px 10px 10px'>";
        $cek = $this->db->query("SELECT nominal FROM rb_penjualan_otomatis where kode_transaksi='$invoice'")->row_array();
        if($cek['nominal']>10000){
            foreach ($this->tripay->metode() as $key => $val) {
                echo "<a class='unlink' href='".base_url()."tripay/bayarpesanan/$invoice?metode=$val[kode]'>
                <div style='cursor:pointer'>
                    <img style='max-width: 100px; float: left; margin-right:7px; border: 1px solid #c1c1c1;' src='$val[logo]'>
                    <dt>$val[nama] <i class='fa fa-angle-right pull-right'></i></dt>
                    <span style='color:#8a8a8a'>+ Fee Trx. Rp ".rupiah($val['biaya'])."</span>
                </div></a>
                <div style='clear:both; padding:5px; margin-bottom:5px; border-bottom:1px dotted #e3e3e3'></div>";
            }
        }else{
            echo "<center style='padding:50px 0px; color:red'>Maaf, Minimal Tagihan Rp 10.000 Untuk menggunakan Payment via Tripay.</div>";
        }
        echo "</dl>
        </div>
        <br><a class='ps-btn ps-btn--outline ps-btn--fullwidth manual' style='margin-bottom:5px; padding:5px 10px' href='#' data-toggle='modal' data-target='#pembayaran' data-dismiss='modal'>Kembali</a>
    </div>";
}elseif ($this->input->post('id')=='3'){
    echo "<div id='tripay' style='padding:0px 10px 10px 10px'>";
    $cek = $this->db->query("SELECT nominal FROM rb_withdraw where id_withdraw='$invoice'")->row_array();
    
    // Deposit via Xendit
    echo "<dl style='border:1px solid #e3e3e3; padding:10px; background: #e7e7e7;'>
            <dt>ID Deposit</dt>
            <dd style='color:green'><u>DEPO-$invoice</u></dd>
            <dt>Total Tagihan</dt>
            <dd style='color:red'>Rp <b style='font-size:18px'>".rupiah($cek['nominal'])."</b> </dd>
        </dl>
        
        <div style='height:250px; overflow:scroll'>
        <dl style='padding:0px 10px 10px 10px'>";
        $cek = $this->db->query("SELECT nominal FROM rb_withdraw where id_withdraw='$invoice'")->row_array();
        if($cek['nominal']>10000){
            foreach ($this->tripay->metode() as $key => $val) {
                echo "<a class='unlink' href='".base_url()."tripay/deposit/$invoice?metode=$val[kode]'>
                <div style='cursor:pointer'>
                    <img style='max-width: 100px; float: left; margin-right:7px; border: 1px solid #c1c1c1;' src='$val[logo]'>
                    <dt>$val[nama] <i class='fa fa-angle-right pull-right'></i></dt>
                    <span style='color:#8a8a8a'>+ Fee Trx. Rp ".rupiah($val['biaya'])."</span>
                </div></a>
                <div style='clear:both; padding:5px; margin-bottom:5px; border-bottom:1px dotted #e3e3e3'></div>";
            }
        }else{
            echo "<center style='padding:50px 0px; color:red'>Maaf, Minimal Tagihan Rp 10.000 Untuk menggunakan Payment via Tripay.</div>";
        }
        echo "</dl>
        </div>
        <br><a class='ps-btn ps-btn--outline ps-btn--fullwidth manual' style='margin-bottom:5px; padding:5px 10px' href='#' data-toggle='modal' data-target='#pembayaran' data-dismiss='modal'>Kembali</a>
    </div>";
}elseif ($this->input->post('id')=='4'){
    echo "<div id='tripay' style='padding:0px 10px 10px 10px'>
        <div class='alert alert-success' style='border-left:3px solid; margin-bottom:15px; background-color: #ffffff;'><b>Pilih Channel Pembayaran</b></div>
        <div style='height:250px; overflow:scroll'>
        <dl style='padding:0px 10px 10px 10px'>";
        $cek = $this->db->query("SELECT nominal FROM rb_penjualan_otomatis where kode_transaksi='$invoice'")->row_array();
        $row = $this->db->query("SELECT id_pembeli, id_penjualan FROM rb_penjualan where kode_transaksi='$invoice'")->row_array();
        
        if($cek['nominal']>10000){
            Xendit::setApiKey(config('xendit_api'));
            
    		$extId = "$invoice";
    		$email = konsumen_data('email',$row['id_pembeli']);
    		$description = "Transaksi Pembayaran $invoice";
    		$amount = $cek['nominal'];
    		$key = md5($row['id_penjualan']);
    		
    		$params = [
    			"external_id" => $extId,
    			"payer_email" => $email,
    			"description" => $description,
    			"amount" => $amount,
    
    			// redirect url if the payment is successful
    			"success_redirect_url"=> base_url()."konfirmasi/xendit_success?key=$key",
    
    			// redirect url if the payment is failed
    			"failure_redirect_url"=> base_url()."konfirmasi/tracking/$extId?xendit=fail",
    		];
    		
    		$invoice = \Xendit\Invoice::create($params);
    		
    		$datax = array('id'=>$invoice['id'],
						  'external_id'=>$invoice['external_id'],
						  'user_id'=>$invoice['user_id'],
						  'status'=>$invoice['status'],
						  'merchant_name'=>$invoice['merchant_name'],
		        		  'merchant_profile_picture_url'=>$invoice['merchant_profile_picture_url'],
		        		  'amount'=>$invoice['amount'],
		        		  'payer_email'=>$invoice['payer_email'],
		        		  'description'=>$invoice['description'],
		        		  'expiry_date'=>$invoice['expiry_date'],
		        		  'invoice_url'=>$invoice['invoice_url'],
		        		  'success_redirect_url'=>$invoice['success_redirect_url'],
		        		  'failure_redirect_url'=>$invoice['failure_redirect_url'],
		        		  'waktu_xendit'=>date('Y-m-d H:i:s'));
		        		  
		    $cek_xendit = $this->db->query("SELECT * FROM rb_xendit where external_id='$invoice[external_id]'");    
		    if ($cek_xendit->num_rows()>=1){
		        $wherex = array('external_id' =>$invoice['external_id']);
				$this->model_app->update('rb_xendit', $datax, $wherex);
		    }else{
			    $this->model_app->insert('rb_xendit',$datax);
		    }
		    
		    //echo "<a class='btn btn-default btn-block btn-sm mb-3' style='border: 1px solid #cecece; background: #ffffff; color: blue' href='$invoice[invoice_url]'>Redirect Xendit</a>";
    		
		    foreach ($invoice['available_banks'] as $val){
                echo "<a class='unlink' href='".base_url()."konfirmasi/xendit_va/$invoice[external_id]?metode=$val[bank_code]'>
                <div style='cursor:pointer'>
                    <img style='max-width: 100px; float: left; margin-right:7px; border: 1px solid #c1c1c1;' src='".base_url()."asset/img_bank/$val[bank_code].png'>
                    <dt style='height: 21px; overflow: hidden;'>".nama_bank($val['bank_code'])." <i class='fa fa-angle-right pull-right'></i></dt>
                    <span style='color:#8a8a8a'>+ Fee Trx. Rp ".rupiah($val['identity_amount'])."</span>
                </div></a>
                <div style='clear:both; padding:5px; margin-bottom:5px; border-bottom:1px dotted #e3e3e3'></div>";
            }
            
            foreach ($invoice['available_retail_outlets'] as $val){
		        echo "<a class='unlink' href='".base_url()."konfirmasi/xendit_retail/$invoice[external_id]?metode=$val[retail_outlet_name]'>
                <div style='cursor:pointer'>
                    <img style='max-width: 100px; float: left; margin-right:7px; border: 1px solid #c1c1c1;' src='".base_url()."asset/img_bank/$val[retail_outlet_name].png'>
                    <dt>$val[retail_outlet_name] <i class='fa fa-angle-right pull-right'></i></dt>
                    <span style='color:#8a8a8a'>-</span>
                </div></a>
                <div style='clear:both; padding:5px; margin-bottom:5px; border-bottom:1px dotted #e3e3e3'></div>";
		    }
		    
		  //  foreach ($invoice['available_ewallets'] as $val){
		  //      echo "<a class='unlink' href='".base_url()."konfirmasi/xendit_ewallet/$invoice[external_id]?metode=$val[ewallet_type]'>
    //             <div style='cursor:pointer'>
    //                 <img style='max-width: 100px; float: left; margin-right:7px; border: 1px solid #c1c1c1;' src='".base_url()."asset/img_bank/$val[ewallet_type].png'>
    //                 <dt>$val[ewallet_type] <i class='fa fa-angle-right pull-right'></i></dt>
    //                 <span style='color:#8a8a8a'>-</span>
    //             </div></a>
    //             <div style='clear:both; padding:5px; margin-bottom:5px; border-bottom:1px dotted #e3e3e3'></div>";
		  //  }
		    
		    foreach ($invoice['available_qr_codes'] as $val){
		        echo "<a class='unlink' href='".base_url()."konfirmasi/xendit_qr/$invoice[external_id]?metode=$val[qr_code_type]'>
                <div style='cursor:pointer'>
                    <img style='max-width: 100px; float: left; margin-right:7px; border: 1px solid #c1c1c1;' src='".base_url()."asset/img_bank/$val[qr_code_type].png'>
                    <dt>$val[qr_code_type] <i class='fa fa-angle-right pull-right'></i></dt>
                    <span style='color:#8a8a8a'>-</span>
                </div></a>
                <div style='clear:both; padding:5px; margin-bottom:5px; border-bottom:1px dotted #e3e3e3'></div>";
		    }
        }else{
            echo "<center style='padding:50px 0px; color:red'>Maaf, Minimal Tagihan Rp 10.000 Untuk menggunakan Payment via Xendit.</div>";
        }
        echo "</dl>
        </div>
        <br><a class='ps-btn ps-btn--outline ps-btn--fullwidth manual' style='margin-bottom:5px; padding:5px 10px' href='#' data-toggle='modal' data-target='#pembayaran' data-dismiss='modal'>Kembali</a>
    </div>";
}elseif ($this->input->post('id')=='5'){
    $cek = $this->db->query("SELECT nominal FROM rb_withdraw where id_withdraw='$invoice'")->row_array();
    
    
    // Deposit via Xendit
    echo "<div id='tripay' style='padding:0px 10px 10px 10px'>
    
        <dl style='border:1px solid #e3e3e3; padding:10px; background: #e7e7e7;'>
            <dt>ID Deposit</dt>
            <dd style='color:green'><u>DEPO-$invoice</u></dd>
            <dt>Total Tagihan</dt>
            <dd style='color:red'>Rp <b style='font-size:18px'>".rupiah($cek['nominal'])."</b> </dd>
        </dl>
        
        <div style='height:250px; overflow:scroll'>
        <dl style='padding:0px 10px 10px 10px'>";
        
        if($cek['nominal']>10000){
            Xendit::setApiKey(config('xendit_api'));
            
    		$extId = "$invoice";
    		$email = konsumen_data('email',$this->session->id_konsumen);
    		$description = "Deposit $invoice";
    		$amount = $cek['nominal'];
    		$key = md5($invoice);
    		
    		$params = [
    			"external_id" => $extId,
    			"payer_email" => $email,
    			"description" => $description,
    			"amount" => $amount,
    
    			// redirect url if the payment is successful
    			"success_redirect_url"=> base_url()."members/withdraw?success=$extId",
    
    			// redirect url if the payment is failed
    			"failure_redirect_url"=> base_url()."members/withdraw/$extId?xendit=fail",
    		];
    		
    		$invoice = \Xendit\Invoice::create($params);
    		
    		$datax = array('id'=>$invoice['id'],
						  'external_id'=>$invoice['external_id'],
						  'user_id'=>$invoice['user_id'],
						  'status'=>$invoice['status'],
						  'merchant_name'=>$invoice['merchant_name'],
		        		  'merchant_profile_picture_url'=>$invoice['merchant_profile_picture_url'],
		        		  'amount'=>$invoice['amount'],
		        		  'payer_email'=>$invoice['payer_email'],
		        		  'description'=>$invoice['description'],
		        		  'expiry_date'=>$invoice['expiry_date'],
		        		  'invoice_url'=>$invoice['invoice_url'],
		        		  'success_redirect_url'=>$invoice['success_redirect_url'],
		        		  'failure_redirect_url'=>$invoice['failure_redirect_url'],
		        		  'waktu_xendit'=>date('Y-m-d H:i:s'));
		        		  
		    $cek_xendit = $this->db->query("SELECT * FROM rb_xendit where external_id='$invoice[external_id]'");    
		    if ($cek_xendit->num_rows()>=1){
		        $wherex = array('external_id' =>$invoice['external_id']);
				$this->model_app->update('rb_xendit', $datax, $wherex);
		    }else{
			    $this->model_app->insert('rb_xendit',$datax);
		    }
		    
		    //echo "<a class='btn btn-default btn-block btn-sm mb-3' style='border: 1px solid #cecece; background: #ffffff; color: blue' href='$invoice[invoice_url]'>Redirect Xendit</a>";
    		
		    foreach ($invoice['available_banks'] as $val){
                echo "<a class='unlink' href='".base_url()."konfirmasi/xendit_vad/$invoice[external_id]?metode=$val[bank_code]&deposit'>
                <div style='cursor:pointer'>
                    <img style='max-width: 100px; float: left; margin-right:7px; border: 1px solid #c1c1c1;' src='".base_url()."asset/img_bank/$val[bank_code].png'>
                    <dt style='height: 21px; overflow: hidden;'>".nama_bank($val['bank_code'])." <i class='fa fa-angle-right pull-right'></i></dt>
                    <span style='color:#8a8a8a'>+ Fee Trx. Rp ".rupiah($val['identity_amount'])."</span>
                </div></a>
                <div style='clear:both; padding:5px; margin-bottom:5px; border-bottom:1px dotted #e3e3e3'></div>";
            }
            
            foreach ($invoice['available_retail_outlets'] as $val){
		        echo "<a class='unlink' href='".base_url()."konfirmasi/xendit_retaild/$invoice[external_id]?metode=$val[retail_outlet_name]&deposit'>
                <div style='cursor:pointer'>
                    <img style='max-width: 100px; float: left; margin-right:7px; border: 1px solid #c1c1c1;' src='".base_url()."asset/img_bank/$val[retail_outlet_name].png'>
                    <dt>$val[retail_outlet_name] <i class='fa fa-angle-right pull-right'></i></dt>
                    <span style='color:#8a8a8a'>-</span>
                </div></a>
                <div style='clear:both; padding:5px; margin-bottom:5px; border-bottom:1px dotted #e3e3e3'></div>";
		    }
		    
		    foreach ($invoice['available_qr_codes'] as $val){
		        echo "<a class='unlink' href='".base_url()."konfirmasi/xendit_qrd/$invoice[external_id]?metode=$val[qr_code_type]&deposit'>
                <div style='cursor:pointer'>
                    <img style='max-width: 100px; float: left; margin-right:7px; border: 1px solid #c1c1c1;' src='".base_url()."asset/img_bank/$val[qr_code_type].png'>
                    <dt>$val[qr_code_type] <i class='fa fa-angle-right pull-right'></i></dt>
                    <span style='color:#8a8a8a'>-</span>
                </div></a>
                <div style='clear:both; padding:5px; margin-bottom:5px; border-bottom:1px dotted #e3e3e3'></div>";
		    }
        }else{
            echo "<center style='padding:50px 0px; color:red'>Maaf, Minimal Tagihan Rp 10.000 Untuk menggunakan Payment via Xendit.</div>";
        }
        echo "</dl>
        </div>
        <br><a class='ps-btn ps-btn--outline ps-btn--fullwidth manual' style='margin-bottom:5px; padding:5px 10px' href='#' data-toggle='modal' data-target='#pembayaran' data-dismiss='modal'>Kembali</a>
    </div>";
}
?>