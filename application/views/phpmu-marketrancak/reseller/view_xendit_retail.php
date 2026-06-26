<div class="ps-breadcrumb">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="index.html">Home</a></li>
            <li><a href="<?php echo base_url()."konfirmasi/tracking"; ?>">Tracking</a></li>
            <li><?php echo $judul; ?></li>
        </ul>
    </div>
</div>
<?php 
$cp = $this->db->query("SELECT * FROM rb_penjualan_otomatis where kode_transaksi='$judul'")->row_array();
$cek_pembayaran = $this->db->query("SELECT * FROM rb_penjualan_otomatis where kode_transaksi='$judul' AND nominal='$unik[nominal]' AND pembayaran='1'");
$xe = $this->db->query("SELECT * FROM rb_xendit where external_id='$judul'")->row_array();
    $kolom1 = 6;
    $kolom2 = '';
    $sidebar = 'd-none';
    $style = 'margin:0 auto; border:radius:10px; border:1px solid #e3e3e3; padding:30px; box-shadow: 0px 0px 2px 1px #e3e3e3;';

?>
<div class="ps-section--shopping ps-shopping-cart">
    <div class="container">
        <div class="ps-section__content" style='min-height:450px'>
            <div class="table-responsive">
                <div class="row">
                <div style='<?= $style; ?>' class="col-xl-<?= $kolom1; ?> col-lg-<?= $kolom1; ?> col-md-12 col-sm-12 col-12 ">
                    
                <?php 
                 echo $this->session->flashdata('message'); 
                  $this->session->unset_userdata('message');
                  
                echo "<table class='table table-sm'>
                <tbody>";
                if (!isset($_GET['deposit'])){
                    $header_text = "Pembayaran";
                    echo "<tr><td style='width:120px'><strong>No. Invoice</strong></td>  <td class='text-success'><b>$judul</b></td></tr>";
                        if ($rows['keterangan']!=''){
                            $exal = explode('|',$rows['keterangan']);
                            echo "<tr><td><strong>Data Pembeli</strong></td> <td><b>".$exal[5]."</b> (".substr($exal[6], 0, -2)."xx)<br>
                                                                            ".alamat($judul)."</td></tr>";
                        }else{
                            echo "<tr><td><strong>Data Pembeli</strong></td> <td><b>$rows[nama_lengkap]</b> (".substr($rows['no_hp'], 0, -2)."xx)<br>
                                                                            ".alamat($judul)."</td></tr>";
                        }
                    echo "</tbody>";
                }else{
                    $header_text = "Deposit";
                }
                echo "</table><hr>";

                        //echo "Bayar disini : https://tripay.co.id/checkout/$cp[catatan]";
                        echo "<p style='font-size:18px' class='text-center'>$header_text Dengan <b>".($createVA['retail_outlet_name'])."</b></p>
                        <div class='alert alert-danger text-center'><strong>PENTING</strong> - Pastikan anda melakukan pembayaran sebelum melewati batas
                                                                waktu dan dengan nominal yang tepat</div>";
                                                                
                        
                        if ($cpd['pay_url']!=''){
                            echo "<center><div class='col-12 mb-3' style='margin:30px 0px'>
                                    <label style='color:#878787; margin-bottom: 0px;'>Batas Pembayaran </label><br>
                                        <span style='color:#FF5A92; font-size:18px'>".jam_tgl_indo_day(date('Y-m-d H:i:s', $createVA['expiration_date']))."</span>
                            </div>
                            <br><br>
                            
                            <div class='row'>
                                <div class='col-12 col-md-6'>
                                    <a target='_BLANK' style='margin-bottom:10px' class='ps-btn ps-btn--fullwidth' href='$createVA[pay_url]'>Bayar Sekarang</a>
                                </div>";
                                if ($this->session->id_konsumen!=''){
                                    echo "<div class='col-12 col-md-6'>
                                        <a target='_BLANK' class='ps-btn ps-btn--outline ps-btn--fullwidth' href='#' data-toggle='modal' data-target='#pembayaran'>Ganti Channel Pembayaran</a>
                                    </div>";
                                }
                            echo "</div></center>";
                        }else{
                            echo "<form>
                            <div class='form-row align-items-center'>
                                <div class='col-12 mb-3'>
                                    <label style='color:#878787'>Account Name</label>
                                    <div class='input-group'>
                                    <input type='text' style='border-right:none;font-size:16px' class='form-control' value='$createVA[name]'>
                                    <div class='input-group-prepend'>
                                        <div class='input-group-text' style='background:transparent;border-left:none'><i style='font-size:22px;color: #bdbdbd;' class='fa fa-copy'></i></div>
                                    </div>
                                    </div>
                                </div>
    
                                <div class='col-12 mb-3'>
                                    <label style='color:#878787'>Kode Bayar (Show to the Cashier)</label>
                                    <div class='input-group'>
                                    <input type='text' style='border-right:none;font-size:16px' class='form-control' value='$createVA[payment_code]'>
                                    <div class='input-group-prepend'>
                                        <div class='input-group-text' style='background:transparent;border-left:none'><i style='font-size:22px;color: #bdbdbd;' class='fa fa-copy'></i></div>
                                    </div>
                                    </div>
                                </div>
    
                                <div class='col-12 mb-3'>
                                    <label style='color:#878787'>Jumlah Tagihan</label>
                                    <div class='input-group'>
                                    <div class='input-group-prepend'>
                                        <div class='input-group-text' style='background:transparent;border-left:none'><span style='font-size:20px;color: #bdbdbd;'>Rp</span></div>
                                    </div>
                                    <input type='text' style='border-right:none;font-size:16px' class='form-control' value='".rupiah($xe['amount'])."'>
                                    <div class='input-group-prepend'>
                                        <div class='input-group-text' style='background:transparent;border-left:none'><i style='font-size:22px;color: #bdbdbd;' class='fa fa-copy'></i></div>
                                    </div>
                                    </div>
                                </div>
    
                                <div class='col-12 mb-3'>
                                    <label style='color:#878787'>Batas Pembayaran </label>
                                    <div class='input-group'>
                                        <span style='color:#FF5A92; font-size:18px'>".jam_tgl_indo_day($xe['expiration_date'])."</span>
                                    </div>
                                </div>
                            </div><br>
                            
                            <div class='row'>
                                <div class='col-12 col-md-6'>
                                    <a target='_BLANK' style='margin-bottom:10px' class='ps-btn ps-btn--fullwidth' href='#' data-toggle='modal' data-target='#petunjuk'>Cara Pembayaran</a>
                                </div>";
                                if (!isset($_GET['deposit'])){
                                    if ($this->session->id_konsumen!=''){
                                        echo "<div class='col-12 col-md-6'>
                                            <a target='_BLANK' class='ps-btn ps-btn--outline ps-btn--fullwidth' href='#' data-toggle='modal' data-target='#pembayaran'>Ganti Channel Pembayaran</a>
                                        </div>";
                                    }
                                }else{
                                    echo "<div class='col-12 col-md-6'>
                                            <a class='ps-btn ps-btn--outline ps-btn--fullwidth' href='".base_url()."members/withdraw'>Ganti Channel Pembayaran</a>
                                        </div>";
                                }
                            echo "</div>";
                        
                        }

                        
                        //var_dump(json_decode($cpd['instructions'], true));
                        echo "<div style='z-index: 9999;' class='modal fade bd-example-modal-lg' id='petunjuk' tabindex='-1' role='dialog' aria-labelledby='myLargeModalLabel' aria-hidden='true'>
                            <div class='modal-dialog modal-dialog-centered' role='document'>
                                <div class='modal-content' style='padding:10px'>
                                    <div class='modal-header'>
                                        <h5 class='modal-title h4' style='font-size:1.7rem' id='myModalLabel'>Petunjuk Pembayaran ".($createVA['retail_outlet_name'])."</h5>
                                        <button type='button' class='close' data-dismiss='modal'><span aria-hidden='true'>&times;</span><span class='sr-only'>Close</span></button>
                                    </div>
                                    <div class='modal-body'>
                                            <div id='accordion'>";
                                            
                                                echo "<div class='card'>
                                                    <div class='card-header' id='heading1'>
                                                        <h5 class='mb-0'>
                                                        <a class='btn btn-link' data-toggle='collapse' data-target='#collapse1' aria-expanded='true' aria-controls='collapse1'>
                                                            $val[title]
                                                        </a>
                                                        </h5>
                                                    </div>";

                                                    echo "<div id='collapse1' class='collapse ".(1==1?'show':'')."' aria-labelledby='heading1' data-parent='#accordion'>
                                                    <div class='card-body'>
                                                        <ol>
                                                            <li><b>Find Nearest Branch</b></li>
                                                            <li>Visit the nearest $createVA[retail_outlet_name] branch before the time on the payment code/barcode runs out</li>
                                                            <li>Tell the cashier that you would like to make a payment to '$createVA[name]' via Xendit or let them scan the barcode above</li>
                                                            <li><b>Payment Details</b></li>
                                                            <li>Present the payment code/barcode to the cashier and confirm that the amount is correct</li>
                                                            <li>Inform the cashier if you want to pay using a Cash only, or mixed combination of Cash and Debit/Prepaid Card or E-wallet.</li>
                                                            <li>Maximum amount allowed pay by Cash is IDR 2,5 Million, the rest should be combined using Debit/Prepaid Card or E-wallet.</li>
                                                            <li>Proceed to make a payment with the amount on your payment code/barcode</li>
                                                            <li><b>Transaction Completed</b></li>
                                                            <li>Receive your proof of payment from the cashier</li>
                                                            <li>Your transaction is successful</li>
                                                        </ol>
                                                    </div></div>
                                                </div>";
                                            
                                            echo "</div>
                                            </div>
                                        <div class='modal-footer'>
                                            <button type='button' class='btn btn-secondary' data-dismiss='modal'>Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>";

                
                ?>
                
                </div>
                </div>
            </div>
        </div>
        <hr>
    </div>
</div>


    <div style='z-index: 9999;' class="modal bd-example-modal-lg" id="pembayaran" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style='padding:10px'>
                <div class="modal-header">
                    <h5 class="modal-title h4" style='font-size:1.7rem' id="myModalLabel">Pilih Metode Pembayaran</h5>
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                </div>
                <div class="modal-body">
                    <div style='padding:10px 10px'>
                    <dl style='border:1px solid #e3e3e3; padding:10px; background: #e7e7e7;'>
                        <dt>No Invoice</dt>
                        <dd style='color:green'><u><?= $judul; ?></u></dd>
                        <dt>Total Pembayaran</dt>
                        <dd style='color:red'>Rp <b style='font-size:18px'><?php echo rupiah($unik['nominal']); ?></b> </dd>
                    </dl>
                    <?php 
                    echo "<div class='opsiPembayaran'>";
                    
                    if (config('transfer_manual')=='Y'){
                        //if ($rows['proses']=='0'){
                            echo "<a class='ps-btn ps-btn--outline ps-btn--fullwidth pembayaran' style='margin-bottom:5px; text-align:left' href='#' data-id='1' data-id1='$kode' data-dismiss='modal'>Transfer Manual <i class='icon-arrow-right pull-right'></i></a><br>";  
                        //}
                    }
                    
                    if (config('ipaymu_aktif')=='Y'){
                        //if ($rows['proses']=='0'){
                            if ($cek_pembayaran->num_rows()<='0'){
                                $cp = $this->db->query("SELECT status_trx FROM rb_penjualan_otomatis where kode_transaksi='$judul' AND nominal='$unik[nominal]'")->row_array();
                                if ($cp['status_trx']=='pending'){
                                    echo "<a target='_BLANK' style='margin-bottom:5px; text-align:left' class='ps-btn ps-btn--outline ps-btn--fullwidth' href='".base_url()."konfirmasi/bayar?inv=$kode'>Proses Ulang Pembayaran <i class='icon-arrow-right pull-right'></i></a><br>";
                                }else{
                                    echo "<a target='_BLANK' style='margin-bottom:5px; text-align:left' class='ps-btn ps-btn--outline ps-btn--fullwidth' href='".base_url()."konfirmasi/bayar?inv=$kode'>Bayar via Ipaymu <small>(VA, Gopay, OVO, Alfamart dll)</small> <i class='icon-arrow-right pull-right'></i></a><br>";   
                                }
                            }
                        //}
                    }
                    
                    if (config('xendit_aktif')=='Y'){
                        //if ($rows['proses']=='0'){
                            if ($cek_pembayaran->num_rows()<='0'){
                                //echo "<a target='_BLANK' style='margin-bottom:5px; text-align:left' class='ps-btn ps-btn--outline ps-btn--fullwidth' href='".base_url()."konfirmasi/xendit?inv=$kode'>Bayar via Xendit <small>(VA, QR, CC/DC, Retail Outlets dll)</small> <i class='icon-arrow-right pull-right'></i></a><br>";
                                echo "<a style='margin-bottom:5px; text-align:left' class='ps-btn ps-btn--outline ps-btn--fullwidth pembayaran' href='#' data-id='4' data-id1='$kode' data-dismiss='modal'>Bayar via Xendit <small>(VA, QR, CC/DC, Retail Outlets dll)</small> <i class='icon-arrow-right pull-right'></i></a><br>";   
                            }
                        //}
                    }

                    if (config('tripay_aktif')=='Y'){
                        //if ($rows['proses']=='0'){
                            if ($cek_pembayaran->num_rows()<='0'){
                                echo "<a class='ps-btn ps-btn--outline ps-btn--fullwidth pembayaran' style='margin-bottom:5px; text-align:left' href='#' data-id='2' data-id1='$kode' data-dismiss='modal'>Bayar via Tripay <small>(VA, Gopay, OVO, Alfamart dll)</small> <i class='icon-arrow-right pull-right'></i></a><br>";   
                            }
                        //}
                    }
                    echo "</div>";

                    ?>
                    </div><br>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style='z-index: 9999;' class="modal bd-example-modal-lg" id="tripay" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style='padding:10px'>
                <div class="modal-header">
                    <h5 class="modal-title h4" style='font-size:1.7rem' id="myModalLabel">Pilih Metode Pembayaran</h5>
                    <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                </div>
                <div class="modal-body">
                
                </div>
            </div>
        </div>
    </div>

<div style='z-index: 9999;' class="modal bs-example-modal-lg" id="myModalDetail" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title h4" style='font-size:1.7rem' id="myModalLabel">Pilih Metode Pembayaran</h5>
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
            </div>
          <div class="modal-body">
            <div style='padding:10px 10px'>
                <dl style='border:1px solid #e3e3e3; padding:10px; background: #e7e7e7;'>
                    <dt>No Invoice</dt>
                    <dd style='color:green'><u><?= $judul; ?></u></dd>
                    <dt>Total Pembayaran</dt>
                    <dd style='color:red'>Rp <b style='font-size:18px'><?php echo rupiah($unik['nominal']); ?></b> </dd>
                </dl>
            </div>

            <div class="content-body"></div>

          </div>
      </div>
  </div>
</div>

<script type="text/javascript">
    $(function(){
        $(document).on('click','.pembayaran',function(e){
            e.preventDefault();
            $("#myModalDetail").modal('show');
            $.post("<?php echo site_url()?>konfirmasi/pembayaran",
                {id:$(this).attr('data-id'),trx:$(this).attr('data-id1')},
                function(html){
                    //console.log(html);
                    $(".content-body").html(html);
                }   
            );
        });
    });
</script>